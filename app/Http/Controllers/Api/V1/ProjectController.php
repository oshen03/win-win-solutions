<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\V1\GetProjectDetailAction;
use App\Actions\V1\ListProjectsAction;
use App\Exports\ProjectFeasibilityExport;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ProjectResource;
use App\Services\ProjectFinancialCalculator;
use App\Services\ProjectPdfReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProjectController extends Controller
{
    public function index(Request $request, ListProjectsAction $action): JsonResponse
    {
        $status = $request->query('status');
        $branch = $request->query('branch');

        $projects = $action->execute(
            is_string($status) ? $status : null,
            is_string($branch) ? $branch : null
        );

        return response()->json([
            'data' => ProjectResource::collection($projects)->resolve($request),
            'meta' => [
                'total' => $projects->count(),
            ],
        ]);
    }

    public function show(Request $request, string $code, GetProjectDetailAction $action): JsonResponse
    {
        $project = $action->execute($code);

        return response()->json([
            'data' => (new ProjectResource($project))->resolve($request),
        ]);
    }

    public function downloadPdf(string $code, GetProjectDetailAction $action): Response
    {
        $project = $action->execute($code);
        ProjectFinancialCalculator::calculateCumulativeAndPerPerch($project);

        return ProjectPdfReportService::download($project);
    }

    public function downloadExcel(string $code, GetProjectDetailAction $action): BinaryFileResponse
    {
        $project = $action->execute($code);
        ProjectFinancialCalculator::calculateCumulativeAndPerPerch($project);

        $export = new ProjectFeasibilityExport($project);
        $filePath = $export->exportToTempFile();

        return response()->download($filePath, 'WinWin_Feasibility_' . $project->code . '.xlsx');
    }
}
