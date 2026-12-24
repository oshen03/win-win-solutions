<?php

namespace App\Filament\Pages;

use App\Actions\FieldIntake\SubmitDailySiteLogAction;
use App\Filament\Clusters\FieldIntake;
use App\Models\DailySiteLog;
use App\Models\Project;
use App\Models\ServiceContract;
use App\Support\RoleAccess;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class FieldDailySiteLogPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $cluster = FieldIntake::class;

    protected static ?string $slug = 'daily-site-log';

    protected static ?string $navigationIcon = 'heroicon-o-table-cells';

    protected static ?string $navigationLabel = 'Daily Site Log';

    protected static ?string $title = 'Daily Site Log';

    protected static ?int $navigationSort = 3;

    protected static string $view = 'filament.pages.field-intake-form';

    public static function canAccess(): bool
    {
        return RoleAccess::hasAny(auth()->user(), RoleAccess::PROJECTS);
    }

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'log_date' => now()->toDateString(),
            'weather' => 'Clear',
            'skilled_labour_count' => 0,
            'unskilled_labour_count' => 0,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Site Identification & Conditions')
                    ->columns(1)
                    ->schema([
                        Forms\Components\Select::make('service_contract_id')
                            ->label('Service Contract (Construction / Solar)')
                            ->options(fn (): array => ServiceContract::query()->get()->mapWithKeys(fn ($c) => [$c->id => "{$c->contract_no} — {$c->title}"])->all())
                            ->searchable(),
                        Forms\Components\Select::make('project_id')
                            ->label('Or Land Development Project')
                            ->options(fn (): array => Project::query()->get()->mapWithKeys(fn ($p) => [$p->id => "{$p->code} — {$p->name}"])->all())
                            ->searchable(),
                        Forms\Components\DatePicker::make('log_date')->required(),
                        Forms\Components\Select::make('weather')->options(DailySiteLog::WEATHERS)->required(),
                        Forms\Components\TextInput::make('skilled_labour_count')->label('Skilled Labour Headcount')->numeric()->default(0),
                        Forms\Components\TextInput::make('unskilled_labour_count')->label('Unskilled Labour Headcount')->numeric()->default(0),
                        Forms\Components\TextInput::make('machinery_used')->label('Machinery / Equipment Used'),
                        Forms\Components\Textarea::make('work_completed')->label('Work Completed Today')->required()->rows(3),
                        Forms\Components\Textarea::make('issues_or_delays')->label('Site Delays / Material Shortages')->rows(2),
                        Forms\Components\TextInput::make('reported_progress_pct')->label('Overall Completion (%)')->numeric()->suffix('%'),
                        Forms\Components\FileUpload::make('photo_paths')->label('Site Progress Photos')->multiple()->image()->disk('public')->directory('field-intake/site-logs'),
                    ]),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        app(SubmitDailySiteLogAction::class)->execute($this->form->getState(), auth()->user());
        Notification::make()->title('Daily Site Log Recorded')->success()->send();
        $this->mount();
    }
}
