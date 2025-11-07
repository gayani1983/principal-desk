<?php

$basePath = __DIR__.'/..';
$resourcePath = $basePath.'/app/Filament';

echo "Fixing BulkActionGroup patterns...\n\n";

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

        // Fix: Actions\ViewAction::make([ should be Actions\BulkActionGroup::make([
        if (str_contains($content, 'Actions\ViewAction::make([')) {
            $content = str_replace('Actions\ViewAction::make([', 'Actions\BulkActionGroup::make([', $content);

            file_put_contents($filePath, $content);
            echo '✓ Fixed: '.basename($filePath)."\n";
            $count++;
        }
    }
}

echo "\n✅ Fixed $count files\n";
