<?php

namespace App\Reports\Renderers;

use App\Reports\Renderers\Contracts\ReportRendererContract;
use InvalidArgumentException;

class ReportRendererResolver
{
    /**
     * @param  iterable<int, ReportRendererContract>  $renderers
     */
    public function __construct(private iterable $renderers = []) {}

    public function resolve(string $engine): ReportRendererContract
    {
        foreach ($this->renderers as $renderer) {
            if ($renderer->supports($engine)) {
                return $renderer;
            }
        }

        throw new InvalidArgumentException("No renderer registered for [{$engine}] engine.");
    }
}
