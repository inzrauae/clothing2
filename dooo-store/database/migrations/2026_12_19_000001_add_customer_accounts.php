<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Customer accounts: a customer (matched by phone) can set a password and sign in
 * to see their orders. Orders only appear in an account when they were placed while
 * signed in, or the customer proved they placed them by entering the order ref.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('email', 190)->nullable()->unique()->after('phone');
            $table->string('password')->nullable()->after('email');
            $table->rememberToken();
            $table->timestamp('registered_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->boolean('in_account')->default(false)->after('customer_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', fn (Blueprint $table) => $table->dropColumn('in_account'));
        Schema::table('customers', function (Blueprint $table) {
            $table->dropUnique(['email']);
            $table->dropColumn(['email', 'password', 'remember_token', 'registered_at', 'last_login_at']);
        });
    }
};
