<?php

$basePath = __DIR__.'/..';
$resourcePath = $basePath.'/app/Filament';

echo "Removing BOM from PHP files...\n\n";

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($resourcePath),
    RecursiveIteratorIterator::SELF_FIRST
);

$count = 0;

foreach ($iterator as $file) {
    if ($file->isFile() && str_ends_with($file->getFilename(), '.php')) {
        $filePath = $file->getPathname();
        $content = file_get_contents($filePath);

        // Check for BOM
        if (substr($content, 0, 3) === "\xEF\xBB\xBF") {
            // Remove BOM
            $content = substr($content, 3);
            file_put_contents($filePath, $content);
            echo '✓ Removed BOM from: '.basename($filePath)."\n";
            $count++;
        }
    }
}

echo "\n✅ Removed BOM from $count files\n";
