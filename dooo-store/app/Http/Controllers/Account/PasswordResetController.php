<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Support\Audit;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** "Forgot password?" for customers: an emailed, single-use link valid for 60 minutes. */
class PasswordResetController extends Controller
{
    public function request(): View
    {
        return view('store.account.forgot-password');
    }

    public function email(Request $request): RedirectResponse
    {
        $email = Str::lower(trim((string) $request->validate([
            'email' => ['required', 'email', 'max:190'],
        ])['email']));

        // Only accounts with a password can be reset; guest customer records are skipped
        $customer = Customer::query()->where('email', $email)->whereNotNull('password')->first();
        if ($customer) {
            $status = Password::broker('customers')->sendResetLink(['email' => $email]);
            if ($status === Password::RESET_THROTTLED) {
                throw ValidationException::withMessages(['email' => 'We just sent you a link. Please check your inbox, or wait a minute before asking again.']);
            }
            Audit::log('customer.reset_link_sent', ['customer' => $customer->id]);
        }

        // Same answer whether or not the email is registered, so the form cannot be used to find accounts
        return back()->with('ok', "If {$email} belongs to a dooo account, we've emailed a link to reset your password. It works for 60 minutes. Check your spam folder if you don't see it.");
    }

    public function edit(Request $request, string $token): View
    {
        return view('store.account.reset-password', ['token' => $token, 'email' => (string) $request->query('email', '')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'max:190'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
        ]);
        $data['email'] = Str::lower(trim($data['email']));

        $customer = null;
        $status = Password::broker('customers')->reset($data, function (Customer $c, string $password) use (&$customer) {
            $c->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            event(new PasswordReset($c));
            $customer = $c;
        });

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => 'This reset link is invalid or has expired. Please ask for a new one.',
            ]);
        }

        Auth::guard('customer')->login($customer);
        $request->session()->regenerate();
        $customer->forceFill(['last_login_at' => now()])->save();
        Audit::log('customer.password_reset', ['customer' => $customer->id]);

        return redirect()->route('account.index')->with('ok', 'Your password has been changed and you are signed in.');
    }
}
