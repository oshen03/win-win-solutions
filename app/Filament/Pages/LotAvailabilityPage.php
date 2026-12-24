<?php

namespace App\Filament\Pages;

use App\Filament\Resources\ProjectReservationResource;
use App\Models\Project;
use App\Support\RoleAccess;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class LotAvailabilityPage extends Page
{
    protected static ?string $navigationGroup = 'Sell';

    protected static ?string $slug = 'lot-availability';

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?string $navigationLabel = 'Lot Availability';

    protected static ?string $title = 'Lot Availability Board';

    protected static ?int $navigationSort = 3;

    protected static string $view = 'filament.pages.lot-availability-page';

    public ?int $selectedProjectId = null;

    public string $statusFilter = 'all';

    public static function canAccess(): bool
    {
        return RoleAccess::hasAny(
            auth()->user(),
            RoleAccess::combine(RoleAccess::MANAGEMENT, RoleAccess::SALES, RoleAccess::PROJECTS)
        );
    }

    public function mount(): void
    {
        $firstSelling = Project::query()
            ->where('lifecycle_stage', 'Selling')
            ->orderBy('name')
            ->first() ?? Project::query()->orderBy('name')->first();

        $this->selectedProjectId = $firstSelling?->id;
    }

    /**
     * @return Collection<int, Project>
     */
    public function getProjectsProperty(): Collection
    {
        return Project::query()
            ->withCount('lots')
            ->having('lots_count', '>', 0)
            ->orderBy('name')
            ->get();
    }

    public function getSelectedProjectProperty(): ?Project
    {
        if (! $this->selectedProjectId) {
            return null;
        }

        return Project::with(['lots.salesReservations'])->find($this->selectedProjectId);
    }

    public function canCreateSale(): bool
    {
        return ProjectReservationResource::canCreate();
    }
}
