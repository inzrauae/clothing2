<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Support\Audit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** Customer sign-in, sign-up and sign-out for the storefront. */
class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('store.account.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'login' => ['required', 'string', 'max:190'],
            'password' => ['required', 'string', 'max:200'],
        ], [], ['login' => 'phone number or email']);

        $login = trim($data['login']);
        $isEmail = str_contains($login, '@');
        $credentials = $isEmail
            ? ['email' => Str::lower($login)]
            : ['phone' => Customer::normalisePhone($login)];

        $key = 'customer-login:'.Str::lower(reset($credentials)).'|'.$request->ip();
        $max = config('security.login_max_attempts', 5);
        if (RateLimiter::tooManyAttempts($key, $max)) {
            $minutes = (int) ceil(RateLimiter::availableIn($key) / 60);
            throw ValidationException::withMessages([
                'login' => "Too many attempts. Please try again in {$minutes} ".Str::plural('minute', $minutes).'.',
            ]);
        }

        if (! Auth::guard('customer')->attempt($credentials + ['password' => $data['password']], $request->boolean('remember'))) {
            RateLimiter::hit($key, config('security.login_lockout_minutes', 15) * 60);
            Audit::log('customer.login_failed', ['login' => $login]);
            throw ValidationException::withMessages(['login' => 'That phone number / email and password do not match.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        Auth::guard('customer')->user()->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended(route('account.index'));
    }

    public function showRegister(Request $request): View
    {
        return view('store.account.register', [
            'prefill' => [
                'phone' => (string) $request->query('phone', ''),
                'order_ref' => (string) $request->query('ref', ''),
            ],
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        if (filled($request->input('website'))) {
            return back();
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:190'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'order_ref' => ['nullable', 'string', 'max:20'],
        ], [], ['order_ref' => 'order number']);

        $digits = preg_replace('/\D/', '', $data['phone']);
        if (! preg_match('/^(0\d{9}|94\d{9})$/', $digits)) {
            throw ValidationException::withMessages(['phone' => 'Enter a valid Sri Lankan number, e.g. 0771234567']);
        }
        $phone = Customer::normalisePhone($data['phone']);
        $email = filled($data['email'] ?? null) ? Str::lower($data['email']) : null;

        if ($email && Customer::query()->where('email', $email)->where('phone', '!=', $phone)->exists()) {
            throw ValidationException::withMessages(['email' => 'This email is already used by another account.']);
        }

        $customer = Customer::query()->where('phone', $phone)->first();
        if ($customer?->hasAccount()) {
            throw ValidationException::withMessages(['phone' => 'An account already exists for this number. Please sign in instead.']);
        }

        // This number has ordered before: linking that history needs proof, i.e. one of its order numbers
        $ref = strtoupper(preg_replace('/\s+/', '', (string) ($data['order_ref'] ?? '')));
        $claim = false;
        if ($customer && $customer->orders()->exists()) {
            if ($ref === '') {
                throw ValidationException::withMessages([
                    'order_ref' => 'This number has ordered with us before. Enter one of your order numbers (e.g. DOAB12CD) to link your past orders.',
                ]);
            }
            if (! $customer->orders()->where('ref', $ref)->exists()) {
                throw ValidationException::withMessages(['order_ref' => 'That order number does not match this phone number.']);
            }
            $claim = true;
        }

        $customer = DB::transaction(function () use ($customer, $data, $phone, $email, $claim) {
            $customer ??= new Customer(['phone' => $phone]);
            $customer->fill(['name' => $data['name']]);
            $customer->forceFill([
                'phone' => $phone,
                'email' => $email,
                'password' => $data['password'],
                'registered_at' => now(),
                'last_login_at' => now(),
            ])->save();
            if ($claim) {
                $customer->orders()->update(['in_account' => true]);
            }

            return $customer;
        });

        Auth::guard('customer')->login($customer, true);
        $request->session()->regenerate();
        Audit::log('customer.registered', ['customer' => $customer->id, 'linked_orders' => $claim]);

        return redirect()->route('account.index')->with('ok', 'Welcome to dooo, '.Str::before($customer->name, ' ').'! Your account is ready.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('account.login')->with('ok', 'You have been signed out.');
    }
}
