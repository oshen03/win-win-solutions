<?php

namespace App\Actions\V1;

use App\Models\Project;

class GetProjectDetailAction
{
    private const PUBLIC_STATUSES = ['Approved', 'Selling', 'In Development', 'Completed'];

    public function execute(string $code): Project
    {
        return Project::query()
            ->where('code', $code)
            ->whereIn('status', self::PUBLIC_STATUSES)
            ->with([
                'reservations',
                'lots',
                'valuableItems',
                'media',
                'assistantManager',
                'accountsManager',
                'branchManager',
                'director',
            ])
            ->firstOrFail();
    }
}
