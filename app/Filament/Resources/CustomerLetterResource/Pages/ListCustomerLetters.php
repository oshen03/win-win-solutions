<?php

namespace App\Filament\Resources\CustomerLetterResource\Pages;

use App\Filament\Resources\CustomerLetterResource;
use App\Models\CustomerLetter;
use App\Models\ProjectReservation;
use App\Services\CustomerLetterPdfService;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListCustomerLetters extends ListRecords
{
    protected static string $resource = CustomerLetterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('generate_letter')
                ->label('Generate Letter')
                ->icon('heroicon-o-document-plus')
                ->color('primary')
                ->form([
                    Forms\Components\Select::make('reservation_id')
                        ->label('Select Reservation / Customer')
                        ->options(function (): array {
                            return ProjectReservation::query()
                                ->salesContracts()
                                ->with(['project', 'lot'])
                                ->latest('id')
                                ->get()
                                ->mapWithKeys(fn (ProjectReservation $r): array => [
                                    $r->id => sprintf(
                                        '%s — %s (%s • %s)',
                                        $r->reservation_code,
                                        $r->customer_name,
                                        $r->project?->name ?? 'Project',
                                        $r->lot?->lot_number ?? 'Lot'
                                    ),
                                ])
                                ->all();
                        })
                        ->searchable()
                        ->required(),
                    Forms\Components\Select::make('letter_type')
                        ->label('Letter Type')
                        ->options(CustomerLetter::LETTER_TYPES)
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $letter = new CustomerLetter([
                        'reservation_id' => $data['reservation_id'],
                        'letter_type' => $data['letter_type'],
                        'reference_no' => CustomerLetter::generateReferenceNo($data['letter_type']),
                        'generated_at' => now(),
                        'issued_by_id' => auth()->id(),
                    ]);
                    $letter->content_payload = CustomerLetterPdfService::buildDefaultPayload($letter);
                    $letter->save();

                    Notification::make()
                        ->title('Customer Letter Queued')
                        ->body("Reference {$letter->reference_no} added to Letter List. Click 'Preview & Print PDF' to generate PDF.")
                        ->success()
                        ->send();
                }),
            Actions\CreateAction::make()->label('Manual Entry'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'letter_list' => Tab::make('Letter List')
                ->badge(fn (): int => CustomerLetter::whereNull('printed_at')->count())
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->whereNull('printed_at')),
            'printed_list' => Tab::make('Printed List')
                ->badge(fn (): int => CustomerLetter::whereNotNull('printed_at')->count())
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->whereNotNull('printed_at')),
            'all' => Tab::make('All Letters'),
        ];
    }
}
