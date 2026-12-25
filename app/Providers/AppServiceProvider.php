<?php

namespace App\Providers;

use App\Models\BlockOutPlan;
use App\Models\BoqRateItem;
use App\Models\Branch;
use App\Models\BrokerageCommission;
use App\Models\BrokerageInspection;
use App\Models\BrokerageLead;
use App\Models\BrokerageProperty;
use App\Models\ChequeRegister;
use App\Models\Customer;
use App\Models\CustomerLetter;
use App\Models\DeedTransfer;
use App\Models\DeedType;
use App\Models\ExpenseVoucher;
use App\Models\LocalAuthority;
use App\Models\NotificationLog;
use App\Models\PaymentReceipt;
use App\Models\PayrollRun;
use App\Models\Project;
use App\Models\ProjectCostCategory;
use App\Models\ProjectReservation;
use App\Models\PropertyAd;
use App\Models\Quotation;
use App\Models\RegulatoryApproval;
use App\Models\ServiceContract;
use App\Models\StaffLeave;
use App\Models\StaffProfile;
use App\Models\StaffSalaryAdvance;
use App\Models\StaffSalesTarget;
use App\Models\User;
use App\Policies\AdminOnlyPolicy;
use App\Policies\BlockOutPlanPolicy;
use App\Policies\BoqRateItemPolicy;
use App\Policies\BrokerageCommissionPolicy;
use App\Policies\BrokerageInspectionPolicy;
use App\Policies\BrokerageLeadPolicy;
use App\Policies\BrokeragePropertyPolicy;
use App\Policies\ChequeRegisterPolicy;
use App\Policies\CustomerLetterPolicy;
use App\Policies\CustomerPolicy;
use App\Policies\DeedTransferPolicy;
use App\Policies\ExpenseVoucherPolicy;
use App\Policies\PaymentReceiptPolicy;
use App\Policies\PayrollRunPolicy;
use App\Policies\ProjectPolicy;
use App\Policies\ProjectReservationPolicy;
use App\Policies\PropertyAdPolicy;
use App\Policies\QuotationPolicy;
use App\Policies\ReadOnlyAdminPolicy;
use App\Policies\RegulatoryApprovalPolicy;
use App\Policies\ServiceContractPolicy;
use App\Policies\StaffLeavePolicy;
use App\Policies\StaffProfilePolicy;
use App\Policies\StaffSalaryAdvancePolicy;
use App\Policies\StaffSalesTargetPolicy;
use App\Policies\UserPolicy;
use App\Services\SystemSettingsService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Spatie\Activitylog\Models\Activity;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(SystemSettingsService::class, static fn () => new SystemSettingsService());
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        RateLimiter::for('api', static function (Request $request): Limit {
            return Limit::perMinute(120)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('inquiries', static function (Request $request): Limit {
            return Limit::perMinute(5)
                ->by($request->ip())
                ->response(static function (Request $request, array $headers) {
                    return response()->json([
                        'message' => 'Too many inquiry submissions. Please wait a minute before trying again.',
                    ], 429, $headers);
                });
        });

        RateLimiter::for('auth', static function (Request $request): Limit {
            $key = strtolower((string) $request->input('email', 'guest')) . '|' . $request->ip();

            return Limit::perMinute(10)->by($key);
        });
    }

    protected function registerPolicies(): void
    {
        $policies = [
            // Sell & CRM
            Customer::class => CustomerPolicy::class,
            ProjectReservation::class => ProjectReservationPolicy::class,

            // Collect & Accounts
            PaymentReceipt::class => PaymentReceiptPolicy::class,
            ChequeRegister::class => ChequeRegisterPolicy::class,
            ExpenseVoucher::class => ExpenseVoucherPolicy::class,

            // Projects
            Project::class => ProjectPolicy::class,
            BlockOutPlan::class => BlockOutPlanPolicy::class,

            // After Sale
            DeedTransfer::class => DeedTransferPolicy::class,
            CustomerLetter::class => CustomerLetterPolicy::class,

            // Brokerage
            BrokerageProperty::class => BrokeragePropertyPolicy::class,
            BrokerageLead::class => BrokerageLeadPolicy::class,
            BrokerageInspection::class => BrokerageInspectionPolicy::class,
            BrokerageCommission::class => BrokerageCommissionPolicy::class,
            PropertyAd::class => PropertyAdPolicy::class,

            // Construction
            BoqRateItem::class => BoqRateItemPolicy::class,
            Quotation::class => QuotationPolicy::class,
            ServiceContract::class => ServiceContractPolicy::class,
            RegulatoryApproval::class => RegulatoryApprovalPolicy::class,

            // HR & Team
            StaffProfile::class => StaffProfilePolicy::class,
            StaffLeave::class => StaffLeavePolicy::class,
            StaffSalaryAdvance::class => StaffSalaryAdvancePolicy::class,
            PayrollRun::class => PayrollRunPolicy::class,
            StaffSalesTarget::class => StaffSalesTargetPolicy::class,

            // Settings & Admin Only
            User::class => UserPolicy::class,
            Branch::class => AdminOnlyPolicy::class,
            LocalAuthority::class => AdminOnlyPolicy::class,
            DeedType::class => AdminOnlyPolicy::class,
            ProjectCostCategory::class => AdminOnlyPolicy::class,

            // Read-Only Logs (Admin Only)
            NotificationLog::class => ReadOnlyAdminPolicy::class,
            Activity::class => ReadOnlyAdminPolicy::class,
        ];

        foreach ($policies as $model => $policy) {
            Gate::policy($model, $policy);
        }
    }
}
