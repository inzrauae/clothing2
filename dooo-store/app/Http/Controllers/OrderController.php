<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

/**
 * Receives orders from the storefront checkout. Prices are always taken from the database.
 * Every order belongs to a customer account: shoppers who are not signed in get an account
 * created at checkout (phone + the password they choose), or sign in with the password of
 * the account that already uses their number.
 */
class OrderController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        // Honeypot: the hidden "website" field is invisible to people, so only bots fill it in
        if (filled($request->input('website'))) {
            \App\Support\Audit::log('spam.order_blocked');

            return response()->json(['message' => 'Sorry, we could not place your order. Please order on WhatsApp.'], 422);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[\d\s\-]{9,16}$/'],
            'alt' => ['nullable', 'string', 'max:20'],
            'address' => ['required', 'string', 'min:5', 'max:255'],
            'city' => ['required', 'string', 'min:2', 'max:80'],
            'district' => ['required', Rule::in(config('store.districts'))],
            'notes' => ['nullable', 'string', 'max:1000'],
            'password' => ['nullable', 'string', 'max:200'],
            'email' => ['nullable', 'email', 'max:190'],
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.id' => ['required', 'string', 'max:20'],
            'items.*.size' => ['required', 'string', 'max:10'],
            'items.*.colour' => ['nullable', 'string', 'max:40'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:20'],
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
            'items.required' => 'Your bag is empty.',
        ]);

        $digits = preg_replace('/\D/', '', $data['phone']);
        if (! preg_match('/^(0\d{9}|94\d{9})$/', $digits)) {
            throw ValidationException::withMessages(['phone' => 'Enter a valid Sri Lankan number, e.g. 0771234567']);
        }

        $products = Product::query()->active()
            ->whereIn('design_no', collect($data['items'])->pluck('id')->unique())
            ->get()->keyBy('design_no');

        $lines = [];
        foreach ($data['items'] as $i => $item) {
            $product = $products->get($item['id']);
            if (! $product) {
                throw ValidationException::withMessages(["items.$i.id" => "Design No {$item['id']} is no longer available. Please remove it from your bag."]);
            }
            if (! in_array($item['size'], $product->sizes(), true)) {
                throw ValidationException::withMessages(["items.$i.size" => "Size {$item['size']} is not available for Design No {$product->design_no}."]);
            }
            $colour = trim((string) ($item['colour'] ?? ''));
            if ($product->colours && $colour !== '' && ! in_array($colour, $product->colours, true)) {
                throw ValidationException::withMessages(["items.$i.colour" => "Colour {$colour} is not available for Design No {$product->design_no}."]);
            }
            $unit = $product->priceFor($item['size']);
            $lines[] = [
                'product_id' => $product->id,
                'design_no' => $product->design_no,
                'name' => $product->name,
                'size' => $item['size'],
                'colour' => $colour ?: null,
                'qty' => (int) $item['qty'],
                'unit_price' => $unit,
                'line_total' => $unit === null ? null : $unit * (int) $item['qty'],
            ];
        }

        // Optional email on a new account: used for "Forgot password?" links
        $email = filled($data['email'] ?? null) ? Str::lower(trim($data['email'])) : null;

        // Who does this order belong to?
        $account = $request->user('customer');
        $signedInNow = ! $account;
        $newAccount = false;
        if (! $account) {
            $phone = Customer::normalisePhone($data['phone']);
            $existing = Customer::query()->where('phone', $phone)->first();
            if ($existing?->hasAccount()) {
                // The number already has an account: the password signs them in
                $key = 'customer-login:'.$phone.'|'.$request->ip();
                if (RateLimiter::tooManyAttempts($key, config('security.login_max_attempts', 5))) {
                    throw ValidationException::withMessages(['password' => 'Too many attempts. Please wait a few minutes, or message us on WhatsApp.']);
                }
                if (! filled($data['password'] ?? null) || ! Hash::check($data['password'], $existing->password)) {
                    RateLimiter::hit($key, config('security.login_lockout_minutes', 15) * 60);
                    throw ValidationException::withMessages([
                        'password' => 'This number already has a dooo account. Enter that account\'s password to place your order.',
                    ]);
                }
                RateLimiter::clear($key);
                $account = $existing;
            } else {
                Validator::make(['password' => $data['password'] ?? null], [
                    'password' => ['required', Password::min(8)->letters()->numbers()],
                ], [
                    'password.required' => 'Choose a password for your dooo account, so you can track this order.',
                ])->validate();
                if ($email && Customer::query()->where('email', $email)->where('phone', '!=', $phone)->exists()) {
                    throw ValidationException::withMessages(['email' => 'This email is already used by another account.']);
                }
                $newAccount = true;
            }
        }

        $order = DB::transaction(function () use ($data, $lines, $request, &$account, $email) {
            $phone = Customer::normalisePhone($data['phone']);
            $details = [
                'alt_phone' => $data['alt'] ?? null,
                'address' => $data['address'],
                'city' => $data['city'],
                'district' => $data['district'],
            ];
            if ($account) {
                // Remember the latest delivery address on the account
                $customer = $account;
                $customer->update($details);
            } else {
                // Create the account (or give an existing guest customer record a password)
                $customer = Customer::query()->firstOrNew(['phone' => $phone]);
                $customer->fill($details + ['name' => $data['name']]);
                $customer->forceFill([
                    'phone' => $phone,
                    'password' => $data['password'],
                    'email' => $email,
                    'registered_at' => now(),
                ])->save();
                $account = $customer;
            }

            $order = Order::query()->create([
                'ref' => Order::newRef(),
                'customer_id' => $customer->id,
                'in_account' => true,
                'name' => $data['name'],
                'phone' => $phone,
                'alt_phone' => $data['alt'] ?? null,
                'address' => $data['address'],
                'city' => $data['city'],
                'district' => $data['district'],
                'notes' => $data['notes'] ?? null,
                'delivery_fee' => max(0, (int) setting('delivery_fee', 0)),
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'payment_method' => 'cod',
                'source' => 'website',
                'ip' => $request->ip(),
            ]);
            $order->items()->createMany($lines);
            $order->recalculate();
            $order->save();

            return $order;
        });

        if ($signedInNow) {
            Auth::guard('customer')->login($account, true);
            $request->session()->regenerate();
            $account->forceFill(['last_login_at' => now()])->save();
            \App\Support\Audit::log($newAccount ? 'customer.registered_at_checkout' : 'customer.checkout_sign_in', ['customer' => $account->id, 'order' => $order->ref]);
        }

        return response()->json([
            'ref' => $order->ref,
            'subtotal' => $order->subtotal,
            'total' => $order->total,
            'items_tbc' => $order->items_tbc,
            'whatsapp_url' => wa_link($order->whatsappText()),
            'account_url' => route('account.orders.show', $order->ref),
            'account_created' => $newAccount,
        ], 201);
    }
}
