<?php

namespace App\Reports\Renderers;

class ReportRenderResult
{
    public function __construct(
        public string $disk,
        public string $path,
        public ?string $filename = null,
        public ?int $fileSizeBytes = null,
    ) {}
}
