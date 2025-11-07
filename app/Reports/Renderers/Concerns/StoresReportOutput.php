<?php

namespace App\Reports\Renderers\Concerns;

use App\Models\Report\ReportDefinition;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait StoresReportOutput
{
    protected function resolveDisk(): Filesystem
    {
        return Storage::disk($this->resolveDiskName());
    }

    protected function resolveDiskName(): string
    {
        return config('reporting.storage_disk', config('filesystems.default', 'local'));
    }

    protected function resolveStoragePath(ReportDefinition $definition, array $context, string $extension): string
    {
        $basePath = trim(config('reporting.storage_path', 'reports/exports'), '/');
        $timestamp = now()->format('Ymd_His');
        $defaultFilename = "report_{$timestamp}_".Str::random(6).".{$extension}";

        $filename = $this->buildFilename($definition, $context, $extension) ?? $defaultFilename;

        return trim($basePath.'/'.$definition->definition_code.'/'.$filename, '/');
    }

    protected function buildFilename(ReportDefinition $definition, array $context, string $extension): ?string
    {
        $pattern = $definition->output_filename_pattern;

        if (! $pattern) {
            return null;
        }

        $replacements = array_merge(
            [
                'code' => $definition->definition_code,
                'date' => now()->format('Y-m-d'),
                'datetime' => now()->format('Y-m-d_His'),
            ],
            Arr::get($context, 'request_params', [])
        );

        $filename = preg_replace_callback('/\{([^}]+)\}/', function (array $matches) use ($replacements) {
            $key = $matches[1];

            $value = Arr::get($replacements, $key);

            if (is_scalar($value) && $value !== null && $value !== '') {
                return (string) $value;
            }

            return $matches[0];
        }, $pattern ?? '') ?? '';

        $filename = $this->sanitizeFilename($filename);

        if ($filename === '') {
            return null;
        }

        if (! Str::endsWith(Str::lower($filename), '.'.Str::lower($extension))) {
            $filename .= '.'.$extension;
        }

        return $filename;
    }

    protected function sanitizeFilename(string $filename): string
    {
        $filename = preg_replace('/[^A-Za-z0-9_\-\.]+/u', '_', $filename) ?? '';
        $filename = preg_replace('/_+/', '_', $filename) ?? '';

        return trim($filename, '_.');
    }
}
