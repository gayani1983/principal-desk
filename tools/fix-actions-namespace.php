<?php

$basePath = __DIR__.'/..';
$resourcePath = $basePath.'/app/Filament';

echo "Fixing Actions references to Tables\Actions...\n\n";

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($resourcePath),
    RecursiveIteratorIterator::SELF_FIRST
);

$count = 0;

foreach ($iterator as $file) {
    if ($file->isFile() && str_ends_with($file->getFilename(), '.php')) {
        $filePath = $file->getPathname();
        $content = file_get_contents($filePath);

        // Check if file has the problematic pattern
        if (str_contains($content, 'use Filament\Tables\Actions;') &&
            preg_match('/\bActions\\\\(CreateAction|EditAction|DeleteAction|ViewAction|BulkActionGroup|DeleteBulkAction|RestoreAction|ForceDeleteAction|RestoreBulkAction|ForceDeleteBulkAction)\b/', $content)) {

            $originalContent = $content;

            // Replace Actions\SomeAction with Tables\Actions\SomeAction
            $content = preg_replace('/\bActions\\\\(CreateAction|EditAction|DeleteAction|ViewAction|BulkActionGroup|DeleteBulkAction|RestoreAction|ForceDeleteAction|RestoreBulkAction|ForceDeleteBulkAction)\b/', 'Tables\\Actions\\\\$1', $content);

            if ($content !== $originalContent) {
                file_put_contents($filePath, $content);
                echo '✓ Fixed: '.basename($filePath)."\n";
                $count++;
            }
        }
    }
}

echo "\n✅ Fixed $count files\n";
