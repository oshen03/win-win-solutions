<?php

namespace App\Filament\Resources\ServiceContractResource\RelationManagers;

use App\Models\ContractVariation;
use App\Services\ConstructionCostingService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class VariationsRelationManager extends RelationManager
{
    protected static string $relationship = 'variations';

    protected static ?string $title = 'Contract Variations / Change Orders';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('variation_no')->default(fn () => 'VO-' . random_int(100, 999))->required(),
                Forms\Components\TextInput::make('title')->required(),
                Forms\Components\TextInput::make('amount')->numeric()->prefix('Rs.')->required(),
                Forms\Components\Hidden::make('requested_by_id')->default(fn () => auth()->id()),
                Forms\Components\Textarea::make('description')->rows(2)->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('variation_no')->weight('bold'),
                Tables\Columns\TextColumn::make('title'),
                Tables\Columns\TextColumn::make('amount')->money('LKR'),
                Tables\Columns\TextColumn::make('status')->badge(),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([
                Tables\Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (ContractVariation $r): bool => $r->status === 'Pending_Approval'
                        && (auth()->user()?->hasAnyRole(['Super Admin', 'Director', 'Branch Manager']) ?? false))
                    ->action(function (ContractVariation $r): void {
                        app(ConstructionCostingService::class)->approveVariation($r, auth()->user());
                        Notification::make()->title("Variation {$r->variation_no} Approved")->success()->send();
                    }),
                Tables\Actions\Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (ContractVariation $r): bool => $r->status === 'Pending_Approval')
                    ->action(fn (ContractVariation $r) => $r->update(['status' => 'Rejected'])),
            ]);
    }
}
