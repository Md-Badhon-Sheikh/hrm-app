<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * One row per installed copy of the mobile app. The app makes a random
 * install id on first start and reports it (with phone model, Android and
 * app version) every time it opens; user_id is the employee last logged in.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('app_devices')) {
            return;
        }
        Schema::create('app_devices', function (Blueprint $t) {
            $t->id();
            $t->string('install_id', 64)->unique();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('platform', 20)->nullable();
            $t->string('brand', 60)->nullable();
            $t->string('model', 100)->nullable();
            $t->string('os_version', 40)->nullable();
            $t->string('app_version', 40)->nullable();
            $t->string('ip', 45)->nullable();
            $t->timestamp('first_seen_at')->nullable();
            $t->timestamp('last_seen_at')->nullable()->index();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_devices');
    }
};
