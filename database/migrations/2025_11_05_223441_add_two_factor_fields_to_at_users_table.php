<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('at_users', function (Blueprint $table) {
            $table->string('google2fa_secret')->nullable()->after('password');
            $table->boolean('is_two_factor_enabled')->default(false)->after('google2fa_secret');
            $table->timestamp('two_factor_confirmed_at')->nullable()->after('is_two_factor_enabled');
        });
    }

    public function down(): void
    {
        Schema::table('at_users', function (Blueprint $table) {
            $table->dropColumn(['google2fa_secret', 'is_two_factor_enabled', 'two_factor_confirmed_at']);
        });
    }
};
