<?php

namespace App\Reports\Renderers;

use App\Models\Report\ReportDefinition;
use App\Reports\Renderers\Concerns\PreparesReportView;
use App\Reports\Renderers\Concerns\StoresReportOutput;
use App\Reports\Renderers\Contracts\ReportRendererContract;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Contracts\View\Factory as ViewFactory;
use InvalidArgumentException;
use Throwable;

class DompdfRenderer extends AbstractPdfRenderer implements ReportRendererContract
{
    use PreparesReportView;
    use StoresReportOutput;

    public function __construct(ViewFactory $viewFactory)
    {
        parent::__construct($viewFactory);
    }

    public function render(ReportDefinition $definition, iterable $data, array $context = []): ReportRenderResult
    {
        $viewPath = $definition->view_path_override ?: $definition->template?->view_path;

        if (! $viewPath) {
            throw new InvalidArgumentException('Report view path is not defined.');
        }

        $viewData = $this->buildViewData($definition, $data, $context);
        $html = $this->renderView($viewPath, $viewData);

        $dompdf = new Dompdf($this->createOptions($definition));
        $dompdf->loadHtml($html, 'UTF-8');

        [$paper, $orientation] = $this->resolvePaperSettings($definition);

        if (is_array($paper)) {
            $dompdf->setPaper($paper);
        } else {
            $dompdf->setPaper($paper, $orientation);
        }

        $dompdf->render();

        $binary = $dompdf->output();

        $disk = $this->resolveDisk();
        $storagePath = $this->resolveStoragePath($definition, $context, 'pdf');
        $disk->put($storagePath, $binary);

        $fileSize = null;

        try {
            $fileSize = $disk->size($storagePath);
        } catch (Throwable $exception) {
            $fileSize = strlen($binary);
        }

        return new ReportRenderResult(
            disk: $this->resolveDiskName(),
            path: $storagePath,
            filename: basename($storagePath),
            fileSizeBytes: $fileSize,
        );
    }

    public function supports(string $format): bool
    {
        return $format === 'dompdf';
    }

    protected function createOptions(ReportDefinition $definition): Options
    {
        $options = new Options;

        $this->applyOptions($options, config('reporting.dompdf.options', []));

        $templateOptions = is_array($definition->template?->options_json)
            ? $definition->template->options_json
            : [];

        $this->applyOptions($options, $templateOptions);

        return $options;
    }

    protected function applyOptions(Options $options, array $values): void
    {
        $map = [
            'isRemoteEnabled' => 'setIsRemoteEnabled',
            'isHtml5ParserEnabled' => 'setIsHtml5ParserEnabled',
            'isPhpEnabled' => 'setIsPhpEnabled',
            'isFontSubsettingEnabled' => 'setIsFontSubsettingEnabled',
            'defaultFont' => 'setDefaultFont',
            'dpi' => 'setDpi',
            'fontDir' => 'setFontDir',
            'fontCache' => 'setFontCache',
            'tempDir' => 'setTempDir',
            'chroot' => 'setChroot',
            'logOutputFile' => 'setLogOutputFile',
        ];

        foreach ($values as $key => $value) {
            if ($value === null || ! array_key_exists($key, $map)) {
                continue;
            }

            $method = $map[$key];

            if (method_exists($options, $method)) {
                $options->{$method}($value);
            }
        }
    }

    /**
     * @return array{0: string|array<int, float>, 1: string}
     */
    protected function resolvePaperSettings(ReportDefinition $definition): array
    {
        $template = $definition->template;

        $orientation = strtolower($template?->orientation ?? config('reporting.dompdf.orientation', 'portrait'));
        $orientation = in_array($orientation, ['portrait', 'landscape'], true) ? $orientation : 'portrait';

        $paper = strtolower($template?->page_size ?? config('reporting.dompdf.paper', 'a4'));

        if ($template?->page_width_mm && $template?->page_height_mm) {
            return [[0.0, 0.0, $this->convertMmToPoints($template->page_width_mm), $this->convertMmToPoints($template->page_height_mm)], $orientation];
        }

        return [$paper, $orientation];
    }

    protected function convertMmToPoints(float $value): float
    {
        return round($value * 72 / 25.4, 2);
    }
}
