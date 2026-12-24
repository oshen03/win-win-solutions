<?php

namespace App\Filament\Resources\ProjectResource\Pages;

use App\Exports\ProjectFeasibilityExport;
use App\Filament\Resources\BlockOutPlanResource;
use App\Filament\Resources\ProjectResource;
use App\Models\Project;
use App\Models\ProjectOwnerPayment;
use App\Services\OwnerPaymentService;
use App\Services\ProjectFinancialCalculator;
use App\Services\ProjectPdfReportService;
use App\Services\ProjectWorkflowService;
use DomainException;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewProject extends ViewRecord
{
    protected static string $resource = ProjectResource::class;

    protected static string $view = 'filament.resources.project-resource.pages.project-workspace';

    public string $activeStage = 'Land_Found';

    public function mount(int|string $record): void
    {
        parent::mount($record);

        /** @var Project $project */
        $project = $this->getRecord();
        $this->activeStage = (string) ($project->lifecycle_stage ?: Project::stageFromLegacyStatus($project->status));
    }

    public function selectStage(string $stage): void
    {
        if (array_key_exists($stage, Project::STAGES)) {
            $this->activeStage = $stage;
        }
    }

    public function loadCostTemplate(): void
    {
        /** @var Project $project */
        $project = $this->getRecord();
        ProjectFinancialCalculator::loadCostTemplateForProject($project);
        $this->record = $project->fresh();

        Notification::make()
            ->title('21-Section Cost Template Loaded')
            ->success()
            ->send();
    }

    public function advanceStage(): void
    {
        /** @var Project $project */
        $project = $this->getRecord();

        try {
            $updated = app(ProjectWorkflowService::class)->advanceStage($project, auth()->user());
            $this->record = $updated;
            $this->activeStage = (string) $updated->lifecycle_stage;

            Notification::make()
                ->title('Moved to ' . (Project::STAGES[$updated->lifecycle_stage] ?? $updated->lifecycle_stage))
                ->success()
                ->send();
        } catch (DomainException $e) {
            Notification::make()
                ->title('Cannot Advance Stage Yet')
                ->body($e->getMessage())
                ->warning()
                ->send();
        }
    }

    public function approveCurrentTier(): void
    {
        /** @var Project $project */
        $project = $this->getRecord();

        try {
            $updated = app(ProjectWorkflowService::class)->recordApprovalSignOff($project, 'approve', null, auth()->user());
            $this->record = $updated;
            $this->activeStage = (string) $updated->lifecycle_stage;

            Notification::make()
                ->title('Approval Recorded: ' . $updated->approval_stage)
                ->success()
                ->send();
        } catch (DomainException $e) {
            Notification::make()
                ->title('Approval Blocked')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function grantDirectorApproval(): void
    {
        /** @var Project $project */
        $project = $this->getRecord();

        try {
            $updated = app(ProjectWorkflowService::class)->grantDirectorFinalApproval($project, null, auth()->user());
            $this->record = $updated;
            $this->activeStage = (string) $updated->lifecycle_stage;

            Notification::make()
                ->title('Director Final Approval Granted')
                ->body('Project moved to Stage 4: Buy the Land.')
                ->success()
                ->send();
        } catch (DomainException $e) {
            Notification::make()
                ->title('Permission Denied')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function togglePublishToWebsite(): void
    {
        /** @var Project $project */
        $project = $this->getRecord();
        $project->update(['publish_to_website' => ! $project->publish_to_website]);
        $this->record = $project->fresh();

        Notification::make()
            ->title($project->publish_to_website ? 'Published to Website' : 'Hidden from Website')
            ->success()
            ->send();
    }

    public function addOwnerTrancheAction(): Actions\Action
    {
        return Actions\Action::make('addOwnerTranche')
            ->label('Add Payment Tranche')
            ->icon('heroicon-o-plus-circle')
            ->color('primary')
            ->modalHeading('Add Staged Owner Payment Tranche')
            ->modalDescription('Automatically splits the tranche across all registered co-owners by their share %.')
            ->form([
                Forms\Components\TextInput::make('tranche_name')
                    ->label('Tranche Name')
                    ->placeholder('e.g., Agreement Advance / Title Clearance / Final Balance')
                    ->required(),
                Forms\Components\TextInput::make('total_amount')
                    ->label('Total Tranche Amount (Rs.)')
                    ->numeric()
                    ->prefix('Rs.')
                    ->minValue(1)
                    ->required(),
                Forms\Components\DatePicker::make('due_date')
                    ->label('Target Payment Date')
                    ->default(now()),
                Forms\Components\Textarea::make('notes')
                    ->label('Notes')
                    ->rows(2),
            ])
            ->action(function (array $data): void {
                /** @var Project $project */
                $project = $this->getRecord();
                $created = app(OwnerPaymentService::class)->createStagedTranche(
                    $project,
                    (string) $data['tranche_name'],
                    (float) $data['total_amount'],
                    $data['due_date'] ?? null,
                    $data['notes'] ?? null
                );

                $this->record = $project->fresh();

                Notification::make()
                    ->title("Tranche Scheduled ({$created->count()} owner split(s))")
                    ->success()
                    ->send();
            });
    }

    public function disburseOwnerPaymentAction(): Actions\Action
    {
        return Actions\Action::make('disburseOwnerPayment')
            ->label('Disburse & Create Voucher')
            ->icon('heroicon-o-banknotes')
            ->color('success')
            ->modalHeading('Disburse Owner Payment')
            ->modalDescription('Marks this tranche as Disbursed and automatically creates a linked Paid Expense Voucher for Accounts Payable.')
            ->form([
                Forms\Components\Select::make('payment_method')
                    ->label('Payment Method')
                    ->options([
                        'Bank_Transfer' => 'Bank Transfer',
                        'Cheque' => 'Cheque',
                        'Cash' => 'Cash',
                    ])
                    ->default('Bank_Transfer')
                    ->required(),
                Forms\Components\TextInput::make('payment_reference')
                    ->label('Bank Slip / Cheque Reference')
                    ->placeholder('e.g., SLIP-99812 / CHQ-44102'),
                Forms\Components\DatePicker::make('paid_date')
                    ->label('Disbursement Date')
                    ->default(now())
                    ->required(),
            ])
            ->action(function (array $data, array $arguments): void {
                $payment = ProjectOwnerPayment::findOrFail((int) ($arguments['payment'] ?? 0));
                $voucher = app(OwnerPaymentService::class)->disburse(
                    $payment,
                    auth()->user(),
                    (string) $data['payment_method'],
                    $data['payment_reference'] ?? null,
                    $data['paid_date'] ?? null
                );

                $this->record = $this->getRecord()->fresh();

                Notification::make()
                    ->title('Owner Payment Disbursed')
                    ->body("Expense Voucher {$voucher->voucher_no} automatically created and linked to this project.")
                    ->success()
                    ->send();
            });
    }

    public function rejectApprovalAction(): Actions\Action
    {
        return Actions\Action::make('rejectApproval')
            ->label('Reject & Return to Feasibility')
            ->icon('heroicon-o-x-circle')
            ->color('danger')
            ->form([
                Forms\Components\Textarea::make('comment')
                    ->label('Rejection Reason')
                    ->required(),
            ])
            ->action(function (array $data): void {
                /** @var Project $project */
                $project = $this->getRecord();
                $updated = app(ProjectWorkflowService::class)->recordApprovalSignOff(
                    $project,
                    'reject',
                    (string) $data['comment'],
                    auth()->user()
                );
                $this->record = $updated;
                $this->activeStage = (string) $updated->lifecycle_stage;

                Notification::make()
                    ->title('Returned to Feasibility')
                    ->warning()
                    ->send();
            });
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('feasibility')
                ->label('Feasibility')
                ->icon('heroicon-o-chart-bar')
                ->color('primary')
                ->url(fn (): string => ProjectResource::getUrl('feasibility', ['record' => $this->record])),
            Actions\Action::make('export_excel')
                ->label('Excel')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->action(function () {
                    $export = new ProjectFeasibilityExport($this->record);
                    $filePath = $export->exportToTempFile();

                    return response()->download($filePath, 'WinWin_Feasibility_' . $this->record->code . '.xlsx');
                }),
            Actions\Action::make('export_pdf')
                ->label('PDF Summary')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->action(function () {
                    return ProjectPdfReportService::download($this->record);
                }),
            Actions\Action::make('manage_lots')
                ->label('Block-Out Plan')
                ->icon('heroicon-o-squares-plus')
                ->color('gray')
                ->visible(fn (): bool => BlockOutPlanResource::canViewAny())
                ->url(function (): string {
                    $plan = $this->record->blockOutPlans()->latest('id')->first();

                    return $plan
                        ? BlockOutPlanResource::getUrl('edit', ['record' => $plan->id])
                        : BlockOutPlanResource::getUrl('create', ['project_id' => $this->record->id]);
                }),
            Actions\EditAction::make()->label('Full Details'),
        ];
    }

    public function getChecklistProperty(): array
    {
        return app(ProjectWorkflowService::class)->stageChecklist($this->getRecord());
    }
}
