<?php

namespace App\Filament\Resources\ServiceContractResource\Pages;

use App\Filament\Resources\ServiceContractResource;
use App\Models\ServiceContract;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewServiceContract extends ViewRecord
{
    protected static string $resource = ServiceContractResource::class;

    protected function getHeaderActions(): array
    {
        $flow = ['Mobilizing', 'In_Progress', 'Handed_Over', 'Defects_Liability', 'Completed'];

        return [
            Actions\Action::make('advance_contract_stage')
                ->label(function () use ($flow): string {
                    /** @var ServiceContract $record */
                    $record = $this->getRecord();
                    $idx = array_search((string) $record->status, $flow, true);
                    $next = ($idx !== false && isset($flow[$idx + 1])) ? $flow[$idx + 1] : null;

                    return $next ? ('Move to ' . (ServiceContract::STATUSES[$next] ?? $next)) : 'Completed';
                })
                ->icon('heroicon-o-arrow-right')
                ->color('success')
                ->visible(function () use ($flow): bool {
                    /** @var ServiceContract $record */
                    $record = $this->getRecord();
                    $idx = array_search((string) $record->status, $flow, true);

                    return ServiceContractResource::canEdit($record) && $idx !== false && isset($flow[$idx + 1]);
                })
                ->requiresConfirmation()
                ->action(function () use ($flow): void {
                    /** @var ServiceContract $record */
                    $record = $this->getRecord();
                    $idx = array_search((string) $record->status, $flow, true);
                    if ($idx === false || ! isset($flow[$idx + 1])) {
                        return;
                    }
                    $next = $flow[$idx + 1];
                    $updates = ['status' => $next];
                    if ($next === 'Completed') {
                        $updates['progress_pct'] = 100;
                        $updates['actual_completion_date'] = $record->actual_completion_date ?? now()->toDateString();
                    }
                    $record->update($updates);
                    $this->refreshFormData(['status', 'progress_pct', 'actual_completion_date']);

                    Notification::make()
                        ->title('Contract moved to ' . (ServiceContract::STATUSES[$next] ?? $next))
                        ->success()
                        ->send();
                }),
            Actions\EditAction::make(),
        ];
    }
}
