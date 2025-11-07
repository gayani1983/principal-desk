<?php

$directory = __DIR__.'/../app/Filament';

function fixFormsComponents($dir)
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

            // Fix Forms\Components to Schemas\Components for schema builder components
            $componentsToFix = [
                'Section',
                'Grid',
                'Fieldset',
                'Group',
                'Placeholder',
                'View',
                'Component',
            ];

            foreach ($componentsToFix as $component) {
                // Fix use statements
                $content = str_replace(
                    "use Filament\Forms\Components\\{$component};",
                    "use Filament\Schemas\Components\\{$component};",
                    $content
                );

                // Fix inline usage
                $content = str_replace(
                    "Forms\Components\\{$component}::",
                    "Schemas\Components\\{$component}::",
                    $content
                );
            }

            // Also check if Forms\Components is used without specific imports
            $content = preg_replace(
                '/Forms\\\\Components\\\\(Section|Grid|Fieldset|Group|Placeholder|View|Component)::/',
                'Schemas\\Components\\$1::',
                $content
            );

            if ($content !== $originalContent) {
                file_put_contents($filePath, $content);
                $fixed++;
                echo 'Fixed: '.basename($filePath)."\n";
            }
        }
    }

    return $fixed;
}

echo "Fixing Forms\Components to Schemas\Components...\n\n";
$count = fixFormsComponents($directory);
echo "\n✓ Fixed $count files\n";
