<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PropertyAdResource\Pages;
use App\Models\PropertyAd;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PropertyAdResource extends Resource
{
    protected static ?string $model = PropertyAd::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationGroup = 'Other Services';

    protected static ?string $navigationLabel = 'Artwork & Property Ads';

    protected static ?string $modelLabel = 'Artwork Ad';

    protected static ?string $pluralModelLabel = 'Artwork & Property Ads';

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'title';

    /**
     * @return list<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['title', 'location', 'category', 'badge', 'price_text'];
    }

    public static function getGlobalSearchResultTitle(Model $record): string
    {
        /** @var PropertyAd $record */
        return (string) $record->title;
    }

    /**
     * @return array<string, string>
     */
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        /** @var PropertyAd $record */
        return array_filter([
            'Location' => $record->location,
            'Category' => $record->category,
            'Price' => $record->price_text,
        ]);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Flyer Artwork & Visual Layout')
                            ->description('Standalone marketing artwork shown publicly on the Verified Properties page and homepage. Completely independent from Brokerage Properties.')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Artwork / Listing Title')
                                    ->placeholder('e.g. Modern 3-Bedroom House in Kotiyakumbura')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state) . '-' . rand(100, 999))),

                                Forms\Components\TextInput::make('slug')
                                    ->label('Slug')
                                    ->required()
                                    ->unique(ignoreRecord: true),

                                Forms\Components\Grid::make(2)
                                    ->schema([
                                        Forms\Components\Select::make('aspect_ratio')
                                            ->label('Artwork Aspect Ratio')
                                            ->options([
                                                'portrait' => '4:3 / 3:4 Portrait Flyer (Fills artwork container)',
                                                'square' => '1:1 Square Flyer (Centered with balanced letterboxing)',
                                            ])
                                            ->default('portrait')
                                            ->required()
                                            ->helperText('Portrait fills the uniform 480px container. Square is centered horizontally & vertically.'),

                                        Forms\Components\Select::make('category')
                                            ->label('Category')
                                            ->options([
                                                'Land Sale' => 'Land Sale',
                                                'House for Sale' => 'House for Sale',
                                                'Commercial' => 'Commercial Property',
                                                'Hotel / Resort' => 'Hotel / Resort',
                                                'Featured' => 'Featured Highlight',
                                            ])
                                            ->default('Land Sale')
                                            ->required(),
                                    ]),

                                Forms\Components\FileUpload::make('image_path')
                                    ->label('Flyer Artwork Image')
                                    ->disk('public')
                                    ->directory('property-ads')
                                    ->image()
                                    ->imageEditor()
                                    ->openable()
                                    ->downloadable()
                                    ->previewable(true)
                                    ->helperText('Upload the Facebook / Instagram flyer artwork. Stored in public storage.')
                                    ->required(),

                                Forms\Components\TextInput::make('badge')
                                    ->label('Badge / Promotional Tag')
                                    ->placeholder('e.g. Hot Deal, Clear Sinnakkara Deed, Prime Location')
                                    ->datalist([
                                        'Hot Deal',
                                        'Prime Location',
                                        'Clear Sinnakkara Deed',
                                        'Urgent Sale',
                                        'Easy Payment Available',
                                        'Commercial Opportunity',
                                        'Near Railway Station',
                                    ]),
                            ]),

                        Forms\Components\Section::make('Property Specifications & Details')
                            ->schema([
                                Forms\Components\Grid::make(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('price_text')
                                            ->label('Price Tag')
                                            ->placeholder('e.g. Rs. 13.5M or Rs. 295,000 / Perch')
                                            ->required(),

                                        Forms\Components\TextInput::make('perches')
                                            ->label('Extent (Perches)')
                                            ->numeric()
                                            ->suffix('Pcs'),

                                        Forms\Components\TextInput::make('location')
                                            ->label('Location / City')
                                            ->placeholder('e.g. Kotiyakumbura, Kegalle')
                                            ->required(),
                                    ]),

                                Forms\Components\Grid::make(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('beds')
                                            ->label('Bedrooms')
                                            ->numeric()
                                            ->placeholder('e.g. 3 (leave blank for bare land)'),

                                        Forms\Components\TextInput::make('baths')
                                            ->label('Bathrooms')
                                            ->numeric()
                                            ->placeholder('e.g. 2'),
                                    ]),

                                Forms\Components\TextInput::make('google_maps_url')
                                    ->label('Google Maps URL / Coordinates')
                                    ->placeholder('https://maps.google.com/?q=...'),

                                Forms\Components\Textarea::make('description')
                                    ->label('Marketing Description & Details')
                                    ->rows(4)
                                    ->placeholder('Details about road access, deed status, water, electricity, neighborhood amenities...'),
                            ]),
                    ])
                    ->columnSpan(['lg' => 2]),

                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Contact & Inquiries')
                            ->schema([
                                Forms\Components\TextInput::make('whatsapp_number')
                                    ->label('WhatsApp Number')
                                    ->default('94742586690')
                                    ->helperText('Format: 94742586690 (without + or spaces)')
                                    ->required(),

                                Forms\Components\TextInput::make('contact_phone')
                                    ->label('Direct Call Phone')
                                    ->default('+94742586690')
                                    ->required(),
                            ]),

                        Forms\Components\Section::make('Publishing & Ordering')
                            ->schema([
                                Forms\Components\Toggle::make('is_active')
                                    ->label('Published on Website')
                                    ->default(true),

                                Forms\Components\Toggle::make('is_featured')
                                    ->label('Highlight as Featured')
                                    ->default(true),

                                Forms\Components\TextInput::make('sort_order')
                                    ->label('Display Order')
                                    ->numeric()
                                    ->default(0)
                                    ->helperText('Lower numbers appear first on the landing page.'),
                            ]),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_url')
                    ->label('Artwork')
                    ->square()
                    ->size(60),

                Tables\Columns\TextColumn::make('title')
                    ->label('Listing & Location')
                    ->description(fn (PropertyAd $record): string => ($record->location ?? '') . ' • ' . ($record->specs_summary ?? ''))
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('category')
                    ->label('Category')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'House for Sale' => 'success',
                        'Land Sale' => 'primary',
                        'Commercial' => 'warning',
                        'Hotel / Resort' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('aspect_ratio')
                    ->label('Ratio')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'square' ? '1:1 Square' : '4:3 Portrait')
                    ->color(fn (string $state): string => $state === 'square' ? 'warning' : 'info'),

                Tables\Columns\TextColumn::make('price_text')
                    ->label('Price')
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Active'),

                Tables\Columns\ToggleColumn::make('is_featured')
                    ->label('Featured'),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable(),
            ])
            ->defaultSort('sort_order', 'asc')
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'Land Sale' => 'Land Sale',
                        'House for Sale' => 'House for Sale',
                        'Commercial' => 'Commercial Property',
                        'Hotel / Resort' => 'Hotel / Resort',
                    ]),

                Tables\Filters\SelectFilter::make('aspect_ratio')
                    ->options([
                        'portrait' => '4:3 Portrait',
                        'square' => '1:1 Square',
                    ]),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),

                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Featured Status'),
            ])
            ->actions([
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
            'index' => Pages\ListPropertyAds::route('/'),
            'create' => Pages\CreatePropertyAd::route('/create'),
            'edit' => Pages\EditPropertyAd::route('/{record}/edit'),
        ];
    }
}
