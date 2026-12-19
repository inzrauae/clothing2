<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\User;
use App\Notifications\CustomerResetPassword;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['store.install_lock' => sys_get_temp_dir().'/dooo-test-'.uniqid().'.lock']);
        $this->seed(CatalogSeeder::class);
        User::create(['name' => 'Seed Owner', 'email' => 'seed@test.lk', 'password' => 'password', 'role' => 'owner']);
    }

    protected function tearDown(): void
    {
        @unlink(config('store.install_lock'));
        parent::tearDown();
    }

    private function order(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Nadeesha Perera', 'phone' => '077 123 4567', 'address' => '12 Temple Road',
            'city' => 'Maharagama', 'district' => 'Colombo',
            'items' => [['id' => '02', 'size' => '32', 'colour' => 'Navy', 'qty' => 1]],
            'password' => 'secret123',
        ], $overrides);
    }

    private function register(array $overrides = [])
    {
        return $this->post('/account/register', array_merge([
            'name' => 'Nadeesha Perera', 'phone' => '0771234567', 'email' => 'nadee@example.lk',
            'password' => 'secret123', 'password_confirmation' => 'secret123',
        ], $overrides));
    }

    public function test_account_pages_need_sign_in_and_admin_still_goes_to_admin_login(): void
    {
        $this->get('/account')->assertRedirect(route('account.login'));
        $this->get('/account/profile')->assertRedirect(route('account.login'));
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/account/login')->assertOk()->assertSee('Sign in');
        $this->get('/account/register')->assertOk()->assertSee('Create your account');
    }

    public function test_new_customer_registers_orders_and_sees_the_order(): void
    {
        $this->register()->assertRedirect(route('account.index'));
        $this->assertAuthenticated('customer');
        $this->assertGuest('web'); // never an admin session

        $ref = $this->postJson('/orders', $this->order(['address' => '99 New Lane']))->assertCreated()->json('ref');

        $order = Order::where('ref', $ref)->first();
        $this->assertTrue($order->in_account);
        $this->assertSame('99 New Lane', Customer::where('phone', '0771234567')->value('address'));

        $this->get('/account')->assertOk()->assertSee($ref);
        $this->get('/account/orders/'.$ref)->assertOk()->assertSee('Design No 02')->assertSee('Cancel this order');
        // the storefront pre-fills checkout from the account, and is never cached
        $this->get('/checkout')->assertOk()->assertSee('"signed_in":true', false)->assertHeader('Cache-Control', 'no-store, private');
    }

    /** An order placed before customer accounts existed (no password on the customer). */
    private function legacyOrder(string $phone = '0771234567'): string
    {
        $customer = Customer::firstOrCreate(['phone' => $phone], ['name' => 'Nadeesha Perera']);

        return Order::create([
            'ref' => Order::newRef(), 'customer_id' => $customer->id, 'name' => 'Nadeesha Perera', 'phone' => $phone,
            'address' => '12 Temple Road', 'city' => 'Maharagama', 'district' => 'Colombo',
        ])->ref;
    }

    public function test_checkout_creates_the_account_and_signs_the_shopper_in(): void
    {
        $this->postJson('/orders', $this->order(['password' => '']))->assertStatus(422)->assertJsonValidationErrors('password');
        $this->postJson('/orders', $this->order(['password' => 'short']))->assertStatus(422)->assertJsonValidationErrors('password');
        $this->assertSame(0, Order::count());

        $res = $this->postJson('/orders', $this->order())->assertCreated()->assertJson(['account_created' => true]);
        $this->assertAuthenticated('customer');
        $this->assertTrue(Customer::first()->hasAccount());
        $this->assertTrue(Order::first()->in_account);
        $this->get($res->json('account_url'))->assertOk()->assertSee($res->json('ref'));

        // signed in: the next order needs no password
        $this->postJson('/orders', $this->order(['password' => null]))->assertCreated()->assertJson(['account_created' => false]);
        $this->assertSame(2, Customer::first()->accountOrders()->count());
    }

    public function test_checkout_with_a_registered_number_needs_that_accounts_password(): void
    {
        $this->register();
        $this->post('/account/logout');

        $this->postJson('/orders', $this->order(['name' => 'Someone Else', 'password' => 'guess1234']))
            ->assertStatus(422)->assertJsonValidationErrors('password');
        $this->assertGuest('customer');
        $this->assertSame(0, Order::count());
        $this->assertSame('Nadeesha Perera', Customer::first()->name);

        $this->postJson('/orders', $this->order())->assertCreated()->assertJson(['account_created' => false]);
        $this->assertAuthenticated('customer');
        $this->assertTrue(Order::first()->in_account);
    }

    public function test_orders_from_before_accounts_stay_private_until_linked(): void
    {
        $old = $this->legacyOrder();
        // first checkout with that number creates the account, but does not reveal the old order
        $this->postJson('/orders', $this->order())->assertCreated()->assertJson(['account_created' => true]);
        $this->assertSame(1, Customer::count());
        $this->get('/account')->assertDontSee($old);
        $this->get('/account/orders/'.$old)->assertNotFound();

        $this->post('/account/orders/link', ['ref' => $old])->assertSessionHasNoErrors();
        $this->get('/account')->assertSee($old);
    }

    public function test_past_guest_orders_need_an_order_number_to_be_linked(): void
    {
        $ref = $this->legacyOrder();

        $this->register()->assertSessionHasErrors('order_ref');
        $this->register(['order_ref' => 'DOWRONG1'])->assertSessionHasErrors('order_ref');
        $this->assertGuest('customer');

        $this->register(['order_ref' => strtolower($ref)])->assertRedirect(route('account.index'));
        $this->get('/account')->assertOk()->assertSee($ref);
        $this->assertSame(1, Customer::count());
    }

    public function test_sign_in_by_phone_or_email_and_wrong_password_fails(): void
    {
        $this->register();
        $this->post('/account/logout');

        $this->post('/account/login', ['login' => 'nadee@example.lk', 'password' => 'nope'])->assertSessionHasErrors('login');
        $this->assertGuest('customer');
        $this->post('/account/login', ['login' => 'NADEE@example.lk', 'password' => 'secret123'])->assertRedirect(route('account.index'));
        $this->assertAuthenticated('customer');
        $this->post('/account/logout');
        $this->post('/account/login', ['login' => '+94 77 123 4567', 'password' => 'secret123'])->assertRedirect(route('account.index'));
    }

    public function test_cannot_register_twice_or_see_another_customers_order(): void
    {
        $this->register();
        $mine = $this->postJson('/orders', $this->order())->json('ref');
        $this->post('/account/logout');

        $this->register(['email' => 'other@example.lk'])->assertSessionHasErrors('phone');

        $this->register(['phone' => '0712223333', 'email' => 'other@example.lk']);
        $this->get('/account/orders/'.$mine)->assertNotFound();
        $this->post('/account/orders/'.$mine.'/cancel')->assertNotFound();
        $this->post('/account/orders/link', ['ref' => $mine])->assertSessionHasErrors('ref');
    }

    public function test_customer_can_cancel_only_before_confirmation(): void
    {
        $this->register();
        $ref = $this->postJson('/orders', $this->order())->json('ref');

        $this->post("/account/orders/{$ref}/cancel", ['reason' => 'Ordered wrong size'])->assertRedirect();
        $order = Order::where('ref', $ref)->first();
        $this->assertSame('cancelled', $order->status);
        $this->assertStringContainsString('Ordered wrong size', $order->admin_notes);

        $ref2 = $this->postJson('/orders', $this->order())->json('ref');
        Order::where('ref', $ref2)->update(['status' => 'confirmed', 'tracking_no' => 'TRK-778']);
        $this->post("/account/orders/{$ref2}/cancel")->assertSessionHas('error');
        $this->assertSame('confirmed', Order::where('ref', $ref2)->value('status'));
        $this->get("/account/orders/{$ref2}")->assertSee('TRK-778')->assertDontSee('Cancel this order');
    }

    public function test_profile_and_password_can_be_changed(): void
    {
        $this->register();
        $this->put('/account/profile', ['name' => 'Nadee P', 'email' => 'new@example.lk', 'city' => 'Kandy', 'district' => 'Kandy'])->assertSessionHasNoErrors();
        $this->assertSame('Kandy', Customer::first()->city);

        $this->put('/account/password', ['current_password' => 'wrong', 'password' => 'newpass99', 'password_confirmation' => 'newpass99'])->assertSessionHasErrors('current_password');
        $this->put('/account/password', ['current_password' => 'secret123', 'password' => 'newpass99', 'password_confirmation' => 'newpass99'])->assertSessionHasNoErrors();
        $this->post('/account/logout');
        $this->post('/account/login', ['login' => 'new@example.lk', 'password' => 'newpass99'])->assertRedirect(route('account.index'));
    }

    public function test_staff_can_reset_a_forgotten_password(): void
    {
        $this->register();
        $this->post('/account/logout');
        $customer = Customer::first();

        $this->actingAs(User::first())->put("/admin/customers/{$customer->id}/account", ['new_password' => 'reset1234'])->assertSessionHasNoErrors();
        $this->actingAs(User::first())->get("/admin/customers/{$customer->id}")->assertOk()->assertSee('Online account');
        auth('web')->logout();

        $this->post('/account/login', ['login' => '0771234567', 'password' => 'reset1234'])->assertRedirect(route('account.index'));
    }

    public function test_forgotten_password_is_reset_from_an_emailed_link(): void
    {
        Notification::fake();
        $this->register();
        $this->post('/account/logout');
        $customer = Customer::first();

        $this->get('/account/login')->assertSee(route('account.password.request'), false);
        $this->get('/account/forgot-password')->assertOk()->assertSee('Email me a reset link');

        // unknown emails get the same answer, and nothing is sent
        $this->post('/account/forgot-password', ['email' => 'nobody@example.lk'])->assertSessionHas('ok');
        Notification::assertNothingSent();

        $this->post('/account/forgot-password', ['email' => 'NADEE@example.lk'])->assertSessionHas('ok');
        $token = null;
        Notification::assertSentTo($customer, CustomerResetPassword::class, function ($n) use (&$token, $customer) {
            $token = $n->token;
            $this->assertStringContainsString('/account/reset-password/', $n->toMail($customer)->actionUrl);

            return true;
        });

        $this->get('/account/reset-password/'.$token.'?email=nadee@example.lk')->assertOk()->assertSee('Choose a new');
        $this->post('/account/reset-password', ['token' => 'wrong', 'email' => 'nadee@example.lk', 'password' => 'brandnew9', 'password_confirmation' => 'brandnew9'])
            ->assertSessionHasErrors('email');
        $this->post('/account/reset-password', ['token' => $token, 'email' => 'nadee@example.lk', 'password' => 'brandnew9', 'password_confirmation' => 'brandnew9'])
            ->assertRedirect(route('account.index'));
        $this->assertAuthenticated('customer');

        // the link works once; the new password signs in, the old one no longer does
        $this->post('/account/logout');
        $this->post('/account/reset-password', ['token' => $token, 'email' => 'nadee@example.lk', 'password' => 'another99', 'password_confirmation' => 'another99'])
            ->assertSessionHasErrors('email');
        $this->post('/account/login', ['login' => '0771234567', 'password' => 'secret123'])->assertSessionHasErrors('login');
        $this->post('/account/login', ['login' => '0771234567', 'password' => 'brandnew9'])->assertRedirect(route('account.index'));
    }

    public function test_checkout_saves_an_optional_email_for_password_resets(): void
    {
        $this->register(['phone' => '0712223333', 'email' => 'taken@example.lk']);
        $this->post('/account/logout');

        $this->postJson('/orders', $this->order(['email' => 'taken@example.lk']))->assertStatus(422)->assertJsonValidationErrors('email');
        $this->postJson('/orders', $this->order(['email' => 'Nadee@Example.lk']))->assertCreated();
        $this->assertSame('nadee@example.lk', Customer::where('phone', '0771234567')->value('email'));
    }
}
