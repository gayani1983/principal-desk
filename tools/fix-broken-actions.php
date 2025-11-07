<?php

$basePath = __DIR__.'/..';
$resourcePath = $basePath.'/app/Filament';

echo "Fixing broken Actions references...\n\n";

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

        // Fix the broken $1 references
        $content = str_replace('Actions$1', 'Actions\ViewAction', $content);

        // Now fix each action type individually
        $replacements = [
            'Tables\\Actions\\CreateAction' => 'Actions\\CreateAction',
            'Tables\\Actions\\EditAction' => 'Actions\\EditAction',
            'Tables\\Actions\\DeleteAction' => 'Actions\\DeleteAction',
            'Tables\\Actions\\ViewAction' => 'Actions\\ViewAction',
            'Tables\\Actions\\BulkActionGroup' => 'Actions\\BulkActionGroup',
            'Tables\\Actions\\DeleteBulkAction' => 'Actions\\DeleteBulkAction',
            'Tables\\Actions\\RestoreAction' => 'Actions\\RestoreAction',
            'Tables\\Actions\\ForceDeleteAction' => 'Actions\\ForceDeleteAction',
            'Tables\\Actions\\RestoreBulkAction' => 'Actions\\RestoreBulkAction',
            'Tables\\Actions\\ForceDeleteBulkAction' => 'Actions\\ForceDeleteBulkAction',
        ];

        foreach ($replacements as $old => $new) {
            $content = str_replace($old, $new, $content);
        }

        if ($content !== $originalContent) {
            file_put_contents($filePath, $content);
            echo '✓ Fixed: '.basename($filePath)."\n";
            $count++;
        }
    }
}

echo "\n✅ Fixed $count files\n";
