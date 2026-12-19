<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Support\Audit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** The signed-in customer's area: order history, order details, cancelling, profile. */
class AccountController extends Controller
{
    private function customer(Request $request): Customer
    {
        return $request->user('customer');
    }

    public function index(Request $request): View
    {
        $customer = $this->customer($request);
        $orders = $customer->accountOrders()->with('items')->latest()->paginate(10);
        $counts = [
            'all' => $customer->accountOrders()->count(),
            'open' => $customer->accountOrders()->whereIn('status', ['pending', 'confirmed', 'processing', 'shipped'])->count(),
        ];

        return view('store.account.index', compact('customer', 'orders', 'counts'));
    }

    public function show(Request $request, string $ref): View
    {
        $order = $this->findOrder($request, $ref);
        $order->load('items.product');

        return view('store.account.order', ['customer' => $this->customer($request), 'order' => $order]);
    }

    public function cancel(Request $request, string $ref): RedirectResponse
    {
        $order = $this->findOrder($request, $ref);
        if (! $order->canBeCancelledByCustomer()) {
            return back()->with('error', 'This order has already been confirmed. Please message us on WhatsApp to change it.');
        }

        $reason = Str::limit(trim((string) $request->input('reason', '')), 300, '');
        $order->status = 'cancelled';
        $order->admin_notes = trim(($order->admin_notes ? $order->admin_notes."\n" : '')
            .'Cancelled online by the customer on '.now()->format('j M Y g:i A').($reason !== '' ? ". Reason: {$reason}" : '.'));
        $order->save();
        Audit::log('customer.order_cancelled', ['order' => $order->ref, 'customer' => $order->customer_id]);

        return redirect()->route('account.orders.show', $order->ref)->with('ok', 'Your order has been cancelled.');
    }

    /** Add a guest order (placed while signed out) to the account by its order number. */
    public function link(Request $request): RedirectResponse
    {
        $ref = strtoupper(preg_replace('/\s+/', '', (string) $request->validate([
            'ref' => ['required', 'string', 'max:20'],
        ], [], ['ref' => 'order number'])['ref']));

        $order = $this->customer($request)->orders()->where('ref', $ref)->first();
        if (! $order) {
            throw ValidationException::withMessages(['ref' => 'We could not find that order for your phone number.']);
        }
        $order->update(['in_account' => true]);

        return back()->with('ok', "Order {$ref} has been added to your account.");
    }

    public function profile(Request $request): View
    {
        return view('store.account.profile', ['customer' => $this->customer($request)]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $customer = $this->customer($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['nullable', 'email', 'max:190', Rule::unique('customers', 'email')->ignore($customer->id)],
            'alt_phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:80'],
            'district' => ['nullable', Rule::in(config('store.districts'))],
        ], ['email.unique' => 'This email is already used by another account.']);

        $customer->fill(collect($data)->except('email')->all());
        $customer->forceFill(['email' => filled($data['email'] ?? null) ? Str::lower($data['email']) : null])->save();

        return back()->with('ok', 'Your details have been saved.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $customer = $this->customer($request);
        $data = $request->validate([
            'current_password' => ['required', 'current_password:customer'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], ['current_password.current_password' => 'Your current password is not correct.']);

        $customer->forceFill(['password' => $data['password']])->save();
        Audit::log('customer.password_changed', ['customer' => $customer->id]);

        return back()->with('ok', 'Your password has been changed.');
    }

    private function findOrder(Request $request, string $ref): Order
    {
        return $this->customer($request)->accountOrders()->where('ref', strtoupper($ref))->firstOrFail();
    }
}
