<?php

namespace App\Reports\Renderers;

use App\Models\Report\ReportDefinition;
use App\Reports\Renderers\Concerns\PreparesReportView;
use App\Reports\Renderers\Concerns\StoresReportOutput;
use App\Reports\Renderers\Contracts\ReportRendererContract;
use Illuminate\Contracts\View\Factory as ViewFactory;
use InvalidArgumentException;
use Knp\Snappy\Pdf;
use Throwable;

class SnappyPdfRenderer extends AbstractPdfRenderer implements ReportRendererContract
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

        $snappy = $this->makeSnappy();
        $options = $this->resolveSnappyOptions($definition);
        $snappy->setOptions($options);

        $binary = $snappy->getOutputFromHtml($html);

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
        return $format === 'snappy';
    }

    protected function makeSnappy(): Pdf
    {
        $binary = config('reporting.snappy.binary');
        $timeout = (int) config('reporting.snappy.timeout', 60);

        $snappy = new Pdf($binary ?: 'wkhtmltopdf');

        if ($binary) {
            $snappy->setBinary($binary);
        }

        if ($timeout > 0) {
            $snappy->setTimeout($timeout);
        }

        return $snappy;
    }

    protected function resolveSnappyOptions(ReportDefinition $definition): array
    {
        $template = $definition->template;

        $baseOptions = array_filter(
            config('reporting.snappy.options', []),
            static fn ($value) => $value !== null && $value !== ''
        );

        $templateOptions = array_filter([
            'margin-top' => $this->formatMillimetres($template?->margin_top_mm),
            'margin-bottom' => $this->formatMillimetres($template?->margin_bottom_mm),
            'margin-left' => $this->formatMillimetres($template?->margin_left_mm),
            'margin-right' => $this->formatMillimetres($template?->margin_right_mm),
            'page-width' => $this->formatMillimetres($template?->page_width_mm),
            'page-height' => $this->formatMillimetres($template?->page_height_mm),
            'page-size' => $template?->page_size,
            'orientation' => $template?->orientation,
        ], static fn ($value) => $value !== null && $value !== '');

        if (isset($templateOptions['orientation'])) {
            $orientation = strtolower((string) $templateOptions['orientation']);
            $templateOptions['orientation'] = in_array($orientation, ['portrait', 'landscape'], true)
                ? ucfirst($orientation)
                : 'Portrait';
        }

        if (isset($templateOptions['page-size'])) {
            $templateOptions['page-size'] = strtoupper((string) $templateOptions['page-size']);
        }

        $templateExtras = is_array($template?->options_json) ? $template->options_json : [];

        return array_merge($baseOptions, $templateOptions, $templateExtras);
    }

    protected function formatMillimetres(?float $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $normalized = rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');

        return $normalized !== '' ? $normalized.'mm' : null;
    }
}
