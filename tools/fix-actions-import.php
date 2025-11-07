<?php

$basePath = __DIR__.'/..';
$resourcePath = $basePath.'/app/Filament';

echo "Fixing Actions references - using correct Filament\Actions namespace...\n\n";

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
        $changed = false;

        // Fix 1: Change "use Filament\Tables\Actions;" to "use Filament\Actions;"
        if (str_contains($content, 'use Filament\Tables\Actions;')) {
            $content = str_replace('use Filament\Tables\Actions;', 'use Filament\Actions;', $content);
            $changed = true;
        }

        // Fix 2: Change Tables\Actions\ back to Actions\ (since we're now importing Filament\Actions directly)
        if (preg_match('/Tables\\\\Actions\\\\(CreateAction|EditAction|DeleteAction|ViewAction|BulkActionGroup|DeleteBulkAction|RestoreAction|ForceDeleteAction|RestoreBulkAction|ForceDeleteBulkAction)/', $content)) {
            $content = preg_replace('/Tables\\\\Actions\\\\(CreateAction|EditAction|DeleteAction|ViewAction|BulkActionGroup|DeleteBulkAction|RestoreAction|ForceDeleteAction|RestoreBulkAction|ForceDeleteBulkAction)/', 'Actions\\$1', $content);
            $changed = true;
        }

        if ($changed && $content !== $originalContent) {
            file_put_contents($filePath, $content);
            echo '✓ Fixed: '.basename($filePath)."\n";
            $count++;
        }
    }
}

echo "\n✅ Fixed $count files\n";
echo "Actions are now using Filament\\Actions namespace\n";
