<?php

$directory = __DIR__.'/../app/Filament';

function addSchemasComponentsImport($dir)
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

            // Check if file uses Schemas\Components\
            if (strpos($content, 'Schemas\Components\\') !== false) {
                // Check if import already exists
                if (strpos($content, 'use Filament\Schemas\Components;') === false) {
                    // Find the position after "use Filament\Forms;"
                    if (preg_match('/(use Filament\\\\Forms;)/m', $content, $matches, PREG_OFFSET_CAPTURE)) {
                        $insertPosition = $matches[0][1] + strlen($matches[0][0]);
                        $content = substr_replace($content, "\nuse Filament\Schemas\Components;", $insertPosition, 0);
                        file_put_contents($filePath, $content);
                        $fixed++;
                        echo 'Added import to: '.basename($filePath)."\n";
                    }
                }
            }
        }
    }

    return $fixed;
}

echo "Adding Schemas\Components import statements...\n\n";
$count = addSchemasComponentsImport($directory);
echo "\n✓ Added imports to $count files\n";
