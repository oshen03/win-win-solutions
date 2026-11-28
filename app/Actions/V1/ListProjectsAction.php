<?php

namespace App\Actions\V1;

use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;

class ListProjectsAction
{
    private const PUBLIC_STATUSES = ['Approved', 'Selling', 'In Development', 'Completed'];

    /**
     * @return Collection<int, Project>
     */
    public function execute(?string $status = null, ?string $branch = null): Collection
    {
        $query = Project::query()
            ->whereIn('status', self::PUBLIC_STATUSES)
            ->with([
                'reservations',
                'lots',
                'media',
                'assistantManager',
                'accountsManager',
                'branchManager',
                'director',
            ])
            ->latest();

        if ($status !== null && in_array($status, self::PUBLIC_STATUSES, true)) {
            $query->where('status', $status);
        }

        if ($branch !== null && trim($branch) !== '') {
            $query->where('branch', trim($branch));
        }

        return $query->get();
    }
}
