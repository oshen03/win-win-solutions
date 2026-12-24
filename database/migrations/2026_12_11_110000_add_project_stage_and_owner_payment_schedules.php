<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('projects', 'lifecycle_stage')) {
            Schema::table('projects', function (Blueprint $table): void {
                $table->string('lifecycle_stage', 40)->default('Land_Found')->after('status')->index();
                $table->boolean('publish_to_website')->default(true)->after('lifecycle_stage');
            });

            // Cleanly map every legacy project status into the 7 canonical lifecycle stages
            $map = [
                'Draft' => 'Land_Found',
                'Feasibility_Pending' => 'Feasibility',
                'Pending Approval' => 'Approval',
                'Approved' => 'Buying_Land',
                'In Development' => 'Developing',
                'Selling' => 'Selling',
                'Completed' => 'Closed',
                'Archived' => 'Closed',
            ];

            foreach ($map as $legacyStatus => $stage) {
                DB::table('projects')
                    ->where('status', $legacyStatus)
                    ->update(['lifecycle_stage' => $stage]);
            }
        }

        if (! Schema::hasTable('project_owner_payments')) {
            Schema::create('project_owner_payments', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
                $table->foreignId('land_owner_id')->nullable()->constrained('land_owners')->nullOnDelete();
                $table->unsignedSmallInteger('tranche_number')->default(1);
                $table->string('tranche_name');
                $table->string('owner_name');
                $table->decimal('share_pct', 5, 2)->default(100.00);
                $table->date('due_date')->nullable();
                $table->decimal('amount', 15, 2);
                $table->string('status', 30)->default('Scheduled')->index(); // Scheduled, Disbursed, Cancelled
                $table->string('payment_method', 30)->default('Bank_Transfer');
                $table->string('payment_reference')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->foreignId('paid_by_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('expense_voucher_id')->nullable()->constrained('expense_vouchers')->nullOnDelete();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('project_owner_payments');

        if (Schema::hasColumn('projects', 'lifecycle_stage')) {
            Schema::table('projects', function (Blueprint $table): void {
                $table->dropColumn(['lifecycle_stage', 'publish_to_website']);
            });
        }
    }
};
