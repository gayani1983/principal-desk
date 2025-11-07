<?php

$directory = __DIR__.'/../app/Filament';

function replaceInFiles($dir)
{
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );

    $replacements = [
        // method calls
        ')->actions([' => ')->recordActions([',
        '->actions([' => '->recordActions([',
        ')->bulkActions([' => ')->toolbarActions([',
        '->bulkActions([' => '->toolbarActions([',
        // push variants
        'pushActions(' => 'pushRecordActions(',
        'pushBulkActions(' => 'pushToolbarActions(',
        // get variants (less common, but handle)
        'getActions()' => 'getRecordActions()',
        'getBulkActions()' => 'getToolbarActions()',
        // column/position helpers
        'actionsColumnLabel(' => 'recordActionsColumnLabel(',
        'actionsAlignment(' => 'recordActionsAlignment(',
        'actionsPosition(' => 'recordActionsPosition(',
        'actionsColumnLabel(' => 'recordActionsColumnLabel(',
    ];

    $changedFiles = [];

    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $filePath = $file->getPathname();
            $content = file_get_contents($filePath);
            $original = $content;

            foreach ($replacements as $from => $to) {
                $content = str_replace($from, $to, $content);
            }

            if ($content !== $original) {
                file_put_contents($filePath, $content);
                $changedFiles[] = $filePath;
                echo 'Updated: '.basename($filePath)."\n";
            }
        }
    }

    return $changedFiles;
}

echo "Replacing deprecated actions/bulkActions...\n\n";
$changed = replaceInFiles($directory);

echo "\nDone. Updated ".count($changed)." files.\n";
