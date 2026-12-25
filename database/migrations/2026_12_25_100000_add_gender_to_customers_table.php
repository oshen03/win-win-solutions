<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('customers', 'gender')) {
            return;
        }

        Schema::table('customers', function (Blueprint $table) {
            $table->string('gender', 10)->nullable()->after('date_of_birth');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('customers', 'gender')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->dropColumn('gender');
            });
        }
    }
};
