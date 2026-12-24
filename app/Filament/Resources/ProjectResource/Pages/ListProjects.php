<?php

namespace App\Filament\Resources\ProjectResource\Pages;

use App\Filament\Resources\ProjectResource;
use App\Models\Project;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListProjects extends ListRecords
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('New Project'),
        ];
    }

    public function getTabs(): array
    {
        $counts = Project::query()
            ->selectRaw('lifecycle_stage, COUNT(*) as total')
            ->groupBy('lifecycle_stage')
            ->pluck('total', 'lifecycle_stage')
            ->all();

        $tabs = [
            'all' => Tab::make('All')
                ->badge(array_sum($counts)),
        ];

        foreach (Project::STAGES as $key => $label) {
            $short = preg_replace('/^\d+\.\s*/', '', $label);
            $tabs[$key] = Tab::make((string) $short)
                ->badge((int) ($counts[$key] ?? 0))
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('lifecycle_stage', $key));
        }

        return $tabs;
    }
}
