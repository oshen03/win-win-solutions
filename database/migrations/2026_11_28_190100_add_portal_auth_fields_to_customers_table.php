<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->boolean('portal_enabled')->default(false)->after('status')->index();
            $table->string('portal_password')->nullable()->after('portal_enabled');
            $table->timestamp('portal_last_login_at')->nullable()->after('portal_password');
        });

        Schema::table('brokerage_leads', function (Blueprint $table) {
            $table->string('service_vertical')->nullable()->after('preferred_property_type')->index();
        });
    }

    public function down(): void
    {
        Schema::table('brokerage_leads', function (Blueprint $table) {
            $table->dropColumn('service_vertical');
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn([
                'portal_enabled',
                'portal_password',
                'portal_last_login_at',
            ]);
        });
    }
};
