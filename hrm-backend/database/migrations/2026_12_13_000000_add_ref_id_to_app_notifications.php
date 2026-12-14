<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ref_id = id of the notice / task / leave … a notification is about, so the
 * app can open that exact item when the notification is tapped.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('app_notifications', 'ref_id')) {
            Schema::table('app_notifications', function (Blueprint $t) {
                $t->unsignedBigInteger('ref_id')->nullable()->after('slug');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('app_notifications', 'ref_id')) {
            Schema::table('app_notifications', function (Blueprint $t) {
                $t->dropColumn('ref_id');
            });
        }
    }
};
