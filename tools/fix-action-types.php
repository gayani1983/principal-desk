<?php

$basePath = __DIR__.'/..';
$resourcePath = $basePath.'/app/Filament';

echo "Fixing all incorrectly replaced Actions...\n\n";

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

        // Pattern 1: header headerActions - should be CreateAction
        $content = preg_replace(
            '/(->headerActions\(\[\s+)Actions\\\\ViewAction::make\(\),/',
            '$1Actions\\CreateAction::make(),',
            $content
        );

        // Pattern 2: ->actions([ first item - should be EditAction
        $content = preg_replace(
            '/(->actions\(\[\s+)Actions\\\\ViewAction::make\(\),/',
            '$1Actions\\EditAction::make(),',
            $content
        );

        // Pattern 3: Second item in actions with ->requiresConfirmation() - should be DeleteAction
        $content = preg_replace(
            '/(Actions\\\\ViewAction::make\(\)\s+->requiresConfirmation\(\))/',
            'Actions\\DeleteAction::make()'.PHP_EOL.'                    ->requiresConfirmation()',
            $content
        );

        // Pattern 4: Inside BulkActionGroup - should be DeleteBulkAction
        $content = preg_replace(
            '/(BulkActionGroup::make\(\[\s+)Actions\\\\ViewAction::make\(\),/',
            '$1Actions\\DeleteBulkAction::make(),',
            $content
        );

        // Pattern 5: Standalone ViewAction with ->requiresConfirmation -> probably should be DeleteAction
        $content = preg_replace(
            '/Actions\\\\ViewAction::make\(\)(\s+->requiresConfirmation)/',
            'Actions\\DeleteAction::make()$1',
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
