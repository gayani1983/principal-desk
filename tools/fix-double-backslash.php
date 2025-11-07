<?php

$basePath = __DIR__.'/..';
$resourcePath = $basePath.'/app/Filament';

echo "Fixing double-backslash Actions references...\n\n";

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($resourcePath),
    RecursiveIteratorIterator::SELF_FIRST
);

$count = 0;

foreach ($iterator as $file) {
    if ($file->isFile() && str_ends_with($file->getFilename(), '.php')) {
        $filePath = $file->getPathname();
        $content = file_get_contents($filePath);

        if (str_contains($content, 'Actions\\\\')) {
            $originalContent = $content;

            // Fix double-backslash in Actions references
            $content = str_replace('Actions\\\\CreateAction', 'Actions\CreateAction', $content);
            $content = str_replace('Actions\\\\EditAction', 'Actions\EditAction', $content);
            $content = str_replace('Actions\\\\DeleteAction', 'Actions\DeleteAction', $content);
            $content = str_replace('Actions\\\\ViewAction', 'Actions\ViewAction', $content);
            $content = str_replace('Actions\\\\BulkActionGroup', 'Actions\BulkActionGroup', $content);
            $content = str_replace('Actions\\\\DeleteBulkAction', 'Actions\DeleteBulkAction', $content);
            $content = str_replace('Actions\\\\RestoreAction', 'Actions\RestoreAction', $content);
            $content = str_replace('Actions\\\\ForceDeleteAction', 'Actions\ForceDeleteAction', $content);
            $content = str_replace('Actions\\\\RestoreBulkAction', 'Actions\RestoreBulkAction', $content);
            $content = str_replace('Actions\\\\ForceDeleteBulkAction', 'Actions\ForceDeleteBulkAction', $content);

            if ($content !== $originalContent) {
                file_put_contents($filePath, $content);
                echo '✓ Fixed: '.basename($filePath)."\n";
                $count++;
            }
        }
    }
}

echo "\n✅ Fixed $count files\n";
