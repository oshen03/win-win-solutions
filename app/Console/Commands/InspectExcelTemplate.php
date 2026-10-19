<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpOffice\PhpSpreadsheet\IOFactory;

class InspectExcelTemplate extends Command
{
    protected $signature = 'excel:inspect';
    protected $description = 'Inspect sheets in the Excel templates';

    public function handle()
    {
        $filePath = 'G:\\PROJECTS\\Win Win Solutions\\Mailapitiya (1).xlsx';
        if (!file_exists($filePath)) {
            $this->error("File not found: $filePath");
            return 1;
        }

        $spreadsheet = IOFactory::load($filePath);
        $sheetNames = $spreadsheet->getSheetNames();
        $this->info("Found " . count($sheetNames) . " sheets:");
        foreach ($sheetNames as $idx => $name) {
            $this->line("[$idx] $name");
        }

        return 0;
    }
}
