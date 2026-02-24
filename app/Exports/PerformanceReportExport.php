<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PerformanceReportExport implements WithMultipleSheets
{
    protected $performance;
    protected $byDinas;
    protected $byTemplate;
    protected $period;

    public function __construct($performance, $byDinas, $byTemplate, $period)
    {
        $this->performance = $performance;
        $this->byDinas = $byDinas;
        $this->byTemplate = $byTemplate;
        $this->period = $period;
    }

    public function sheets(): array
    {
        return [
            new PerformanceSheet($this->performance),
            new ByDinasSheet($this->byDinas),
            new ByTemplateSheet($this->byTemplate),
        ];
    }
}
