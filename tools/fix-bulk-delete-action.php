<?php

$basePath = __DIR__.'/..';
$resourcePath = $basePath.'/app/Filament';

echo "Fixing Actions inside BulkActionGroup...\n\n";

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($resourcePath),
    RecursiveIteratorIterator::SELF_FIRST
);

$count = 0;

foreach ($iterator as $file) {
    if ($file->isFile() && str_ends_with($file->getFilename(), '.php')) {
        $filePath = $file->getPathname();
        $content = file_get_contents($filePath);

        $originalContent = $content;

        // Fix: Inside BulkActionGroup, ViewAction should be DeleteBulkAction
        // Pattern: BulkActionGroup::make([\n                    Actions\ViewAction::make()
        $content = preg_replace(
            '/(BulkActionGroup::make\(\[\s+)Actions\\\\ViewAction::make\(\)/',
            '$1Actions\\DeleteBulkAction::make()',
            $content
        );

        if ($content !== $originalContent) {
            file_put_contents($filePath, $content);
            echo '✓ Fixed: '.basename($filePath)."\n";
            $count++;
        }
    }
}

echo "\n✅ Fixed $count files\n";
