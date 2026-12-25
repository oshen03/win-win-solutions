<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerLetterResource\Pages;
use App\Models\CustomerLetter;
use App\Models\ProjectReservation;
use App\Services\CustomerLetterPdfService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CustomerLetterResource extends Resource
{
    protected static ?string $model = CustomerLetter::class;

    protected static ?string $slug = 'customer-letters';

    protected static ?string $navigationIcon = 'heroicon-o-envelope-open';

    protected static ?string $navigationGroup = 'After Sale';

    protected static ?string $navigationLabel = 'Letters';

    protected static ?string $modelLabel = 'Customer Letter';

    protected static ?string $pluralModelLabel = 'Letters';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'reference_no';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Notice & Letter Metadata')
                    ->columns(3)
                    ->schema([
                        Forms\Components\Select::make('reservation_id')
                            ->label('Reservation / Customer Contract')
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
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn (Get $get, Set $set) => self::populateDefaultContent($get, $set))
                            ->columnSpan(2),
                        Forms\Components\Select::make('letter_type')
                            ->label('Letter Type')
                            ->options(CustomerLetter::LETTER_TYPES)
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state): void {
                                if (! $get('id')) {
                                    $set('reference_no', CustomerLetter::generateReferenceNo($state));
                                }
                                self::populateDefaultContent($get, $set);
                            }),
                        Forms\Components\TextInput::make('reference_no')
                            ->label('Reference Number')
                            ->default(fn () => CustomerLetter::generateReferenceNo())
                            ->required()
                            ->unique(ignoreRecord: true),
                        Forms\Components\DateTimePicker::make('generated_at')
                            ->label('Generated At')
                            ->default(now()),
                        Forms\Components\Select::make('issued_by_id')
                            ->label('Issued By Staff')
                            ->relationship('issuedBy', 'name')
                            ->default(fn () => auth()->id())
                            ->searchable()
                            ->preload(),
                    ]),

                Forms\Components\Section::make('Letter Content (Editable Before PDF Export)')
                    ->schema([
                        Forms\Components\TextInput::make('content_payload.subject')
                            ->label('Letter Subject')
                            ->required()
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('content_payload.body')
                            ->label('Letter Body')
                            ->rows(7)
                            ->required()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reference_no')
                    ->label('Reference No')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->color('primary')
                    ->copyable(),
                Tables\Columns\BadgeColumn::make('letter_type')
                    ->label('Letter Type')
                    ->formatStateUsing(fn (?string $state): string => CustomerLetter::LETTER_TYPES[$state] ?? (string) $state)
                    ->colors([
                        'success' => fn ($state) => in_array($state, ['Advance_1st', 'EP_1st', 'Fence_Letter']),
                        'warning' => fn ($state) => in_array($state, ['1st_Reminder', '2nd_Reminder']),
                        'danger' => fn ($state) => in_array($state, ['Notice_Of_Termination', 'Termination_Letter']),
                        'info' => 'Resale_Letter',
                    ]),
                Tables\Columns\TextColumn::make('reservation.reservation_code')
                    ->label('Reservation')
                    ->searchable()
                    ->copyable()
                    ->description(fn (CustomerLetter $record): string => $record->reservation?->customer_name ?? ''),
                Tables\Columns\TextColumn::make('reservation.project.name')
                    ->label('Project')
                    ->description(fn (CustomerLetter $record): string => $record->reservation?->lot?->lot_number ?? ''),
                Tables\Columns\TextColumn::make('generated_at')
                    ->label('Generated')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('printed_at')
                    ->label('Printed At')
                    ->dateTime('d M Y H:i')
                    ->placeholder('Pending Print')
                    ->sortable(),
                Tables\Columns\TextColumn::make('issuedBy.name')
                    ->label('Issued By')
                    ->default('System'),
            ])
            ->defaultSort('id', 'desc')
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->filters([
                Tables\Filters\SelectFilter::make('letter_type')
                    ->label('Letter Type')
                    ->options(CustomerLetter::LETTER_TYPES),
            ])
            ->actions([
                Tables\Actions\Action::make('open_sale')
                    ->label('Sale File')
                    ->icon('heroicon-o-folder-open')
                    ->visible(fn (CustomerLetter $record): bool => (bool) $record->reservation_id && ProjectReservationResource::canViewAny())
                    ->url(fn (CustomerLetter $record): string => ProjectReservationResource::getUrl('view', ['record' => $record->reservation_id])),
                Tables\Actions\Action::make('preview_print_pdf')
                    ->label('Preview & Print PDF')
                    ->icon('heroicon-o-printer')
                    ->color('danger')
                    ->action(fn (CustomerLetter $record) => CustomerLetterPdfService::streamDownload($record)),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCustomerLetters::route('/'),
            'create' => Pages\CreateCustomerLetter::route('/create'),
            'edit' => Pages\EditCustomerLetter::route('/{record}/edit'),
        ];
    }

    protected static function populateDefaultContent(Get $get, Set $set): void
    {
        $reservationId = $get('reservation_id');
        $letterType = $get('letter_type');
        if (! $reservationId || ! $letterType) {
            return;
        }

        $temp = new CustomerLetter([
            'reservation_id' => $reservationId,
            'letter_type' => $letterType,
        ]);
        $payload = CustomerLetterPdfService::buildDefaultPayload($temp);

        $set('content_payload.subject', $payload['subject'] ?? '');
        $set('content_payload.body', $payload['body'] ?? '');
    }
}
