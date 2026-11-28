<?php

namespace App\Actions\FieldIntake;

use App\Models\DailySiteLog;
use App\Models\ServiceContract;
use App\Models\User;

class SubmitDailySiteLogAction
{
    /**
     * Record a site engineer's daily site log and update ServiceContract progress percentage.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data, User $actor): DailySiteLog
    {
        $reportedPct = isset($data['reported_progress_pct']) ? (float) $data['reported_progress_pct'] : null;

        $log = DailySiteLog::create([
            'service_contract_id' => $data['service_contract_id'] ?? null,
            'project_id' => $data['project_id'] ?? null,
            'logged_by_id' => $actor->id,
            'log_date' => $data['log_date'] ?? now()->toDateString(),
            'weather' => $data['weather'] ?? 'Clear',
            'skilled_labour_count' => (int) ($data['skilled_labour_count'] ?? 0),
            'unskilled_labour_count' => (int) ($data['unskilled_labour_count'] ?? 0),
            'machinery_used' => $data['machinery_used'] ?? null,
            'work_completed' => (string) $data['work_completed'],
            'issues_or_delays' => $data['issues_or_delays'] ?? null,
            'reported_progress_pct' => $reportedPct,
            'photo_paths' => $data['photo_paths'] ?? [],
        ]);

        if (! empty($data['service_contract_id']) && $reportedPct !== null) {
            $contract = ServiceContract::find($data['service_contract_id']);
            if ($contract && $reportedPct > (float) $contract->progress_pct) {
                $contract->update([
                    'progress_pct' => min(100.0, $reportedPct),
                    'status' => $contract->status === 'Mobilizing' ? 'In_Progress' : $contract->status,
                ]);
            }
        }

        return $log->fresh(['serviceContract', 'project']);
    }
}
