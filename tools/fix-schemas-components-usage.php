<?php

$directory = __DIR__.'/../app/Filament';

function fixSchemasComponentsUsage($dir)
{
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );

    $fixed = 0;
    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $filePath = $file->getPathname();
            $content = file_get_contents($filePath);
            $originalContent = $content;

            // If file has "use Filament\Schemas\Components;" import
            if (strpos($content, 'use Filament\Schemas\Components;') !== false) {
                // Replace Schemas\Components\ with Components\
                $content = str_replace('Schemas\Components\\', 'Components\\', $content);

                if ($content !== $originalContent) {
                    file_put_contents($filePath, $content);
                    $fixed++;
                    echo 'Fixed: '.basename($filePath)."\n";
                }
            }
        }
    }

    return $fixed;
}

echo "Fixing Schemas\Components\ to Components\...\n\n";
$count = fixSchemasComponentsUsage($directory);
echo "\n✓ Fixed $count files\n";
