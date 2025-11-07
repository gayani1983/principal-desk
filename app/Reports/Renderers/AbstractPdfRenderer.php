<?php

namespace App\Reports\Renderers;

use Illuminate\Contracts\View\Factory as ViewFactory;

abstract class AbstractPdfRenderer
{
    public function __construct(protected ViewFactory $viewFactory) {}

    protected function renderView(string $viewPath, array $data = []): string
    {
        return $this->viewFactory->make($viewPath, $data)->render();
    }
}
