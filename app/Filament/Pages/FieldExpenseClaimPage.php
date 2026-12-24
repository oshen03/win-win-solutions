<?php

namespace App\Filament\Pages;

use App\Actions\FieldIntake\SubmitFieldExpenseClaimAction;
use App\Filament\Clusters\FieldIntake;
use App\Models\Project;
use App\Models\ProjectCostCategory;
use App\Models\ServiceContract;
use App\Support\RoleAccess;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class FieldExpenseClaimPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $cluster = FieldIntake::class;

    protected static ?string $slug = 'expense-claim';

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Petty Cash Claim';

    protected static ?string $title = 'Petty Cash & Expense Claim';

    protected static ?int $navigationSort = 4;

    protected static string $view = 'filament.pages.field-intake-form';

    public static function canAccess(): bool
    {
        return RoleAccess::hasAny(auth()->user(), RoleAccess::ALL_STAFF);
    }

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'expense_date' => now()->toDateString(),
            'payment_method' => 'Petty_Cash',
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Site Allocation & Receipt Proof')
                    ->columns(1)
                    ->schema([
                        Forms\Components\DatePicker::make('expense_date')->required(),
                        Forms\Components\Select::make('project_id')
                            ->label('Project (Optional)')
                            ->options(fn (): array => Project::query()->pluck('name', 'id')->all())
                            ->searchable(),
                        Forms\Components\Select::make('service_contract_id')
                            ->label('Or Service Contract (Optional)')
                            ->options(fn (): array => ServiceContract::query()->get()->mapWithKeys(fn ($c) => [$c->id => "{$c->contract_no} — {$c->title}"])->all())
                            ->searchable(),
                        Forms\Components\Select::make('cost_category_id')
                            ->label('Cost Category')
                            ->options(fn (): array => ProjectCostCategory::query()->pluck('name', 'id')->all())
                            ->searchable(),
                        Forms\Components\TextInput::make('vendor_name')->label('Supplier / Vendor Name')->required(),
                        Forms\Components\TextInput::make('amount')->label('Amount Spent (LKR)')->numeric()->prefix('Rs.')->required(),
                        Forms\Components\Select::make('payment_method')
                            ->options(['Petty_Cash' => 'Petty Cash', 'Cash' => 'Cash Paid by Officer'])
                            ->required(),
                        Forms\Components\Textarea::make('description')->label('Work / Item Description')->required()->rows(2),
                        Forms\Components\FileUpload::make('receipt_file_path')
                            ->label('Bill / Receipt Photo')
                            ->disk('public')
                            ->directory('expense-vouchers')
                            ->required(),
                    ]),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $voucher = app(SubmitFieldExpenseClaimAction::class)->execute($this->form->getState(), auth()->user());
        Notification::make()
            ->title("Claim {$voucher->voucher_no} Submitted")
            ->body('Routed to Accounts for Pending_Approval review.')
            ->success()
            ->send();
        $this->mount();
    }
}
