<?php

/**
 * Bulk-fix Filament v4 breaking changes in resource files
 */
$basePath = __DIR__.'/..';
$resourcePath = $basePath.'/app/Filament/Admin/Clusters';

echo "Starting Filament v4 bulk fix...\n";
echo "==================================\n\n";

// Find all Resource.php files (including RelationManagers, excluding Pages)
$resourceFiles = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($resourcePath),
    RecursiveIteratorIterator::SELF_FIRST
);

$files = [];
foreach ($resourceFiles as $file) {
    if ($file->isFile() &&
        (str_ends_with($file->getFilename(), 'Resource.php') ||
         str_ends_with($file->getFilename(), 'RelationManager.php')) &&
        ! str_contains($file->getPath(), 'Pages')) {
        $files[] = $file->getPathname();
    }
}echo 'Found '.count($files)." resource files to process\n\n";

$totalChanges = 0;

foreach ($files as $filePath) {
    $fileName = basename($filePath);
    echo "Processing: $fileName\n";

    $content = file_get_contents($filePath);
    $originalContent = $content;
    $changes = 0;

    // Fix 1: Replace double-backslash in use statements
    if (str_contains($content, 'use Filament\\\\')) {
        $content = str_replace('use Filament\\\\Tables;', 'use Filament\Tables;', $content);
        $content = str_replace('use Filament\\\\Actions;', 'use Filament\Tables\Actions;', $content);
        $content = str_replace('use Filament\\\\Forms;', 'use Filament\Forms;', $content);
        $changes++;
        echo "  ✓ Fixed double-backslash escaping\n";
    }

    // Fix 2: Replace Filament\Schemas\Schema with Filament\Forms\Form
    if (str_contains($content, 'use Filament\Schemas\Schema;')) {
        $content = str_replace('use Filament\Schemas\Schema;', 'use Filament\Forms\Form;', $content);
        $changes++;
        echo "  ✓ Replaced Schema with Form import\n";
    }

    // Fix 3: Replace form(Schema $schema): Schema with form(Form $form): Form
    if (str_contains($content, 'function form(Schema $schema): Schema')) {
        $content = str_replace('function form(Schema $schema): Schema', 'function form(Form $form): Form', $content);
        $content = preg_replace('/\$schema(\s*->)/', '$form$1', $content);
        $changes++;
        echo "  ✓ Migrated form() method from Schema to Form\n";
    }

    // Fix 4: Replace table() actions from Actions\ to Tables\Actions\
    $actionsToFix = [
        'Actions\ViewAction' => 'Tables\Actions\ViewAction',
        'Actions\EditAction' => 'Tables\Actions\EditAction',
        'Actions\DeleteAction' => 'Tables\Actions\DeleteAction',
        'Actions\BulkActionGroup' => 'Tables\Actions\BulkActionGroup',
        'Actions\DeleteBulkAction' => 'Tables\Actions\DeleteBulkAction',
        'Actions\RestoreAction' => 'Tables\Actions\RestoreAction',
        'Actions\ForceDeleteAction' => 'Tables\Actions\ForceDeleteAction',
        'Actions\RestoreBulkAction' => 'Tables\Actions\RestoreBulkAction',
        'Actions\ForceDeleteBulkAction' => 'Tables\Actions\ForceDeleteBulkAction',
    ];

    $actionFixed = false;
    foreach ($actionsToFix as $old => $new) {
        if (str_contains($content, $old) && ! str_contains($content, $new)) {
            $content = str_replace($old, $new, $content);
            $actionFixed = true;
        }
    }

    if ($actionFixed) {
        $changes++;
        echo "  ✓ Fixed table Actions namespace\n";
    }

    // Save only if changes were made
    if ($changes > 0 && $content !== $originalContent) {
        file_put_contents($filePath, $content);
        echo "  ✅ Saved $changes change(s)\n";
        $totalChanges++;
    } else {
        echo "  ⏭️  No changes needed\n";
    }
    echo "\n";
}

echo "==================================\n";
echo "✅ Bulk fix complete!\n";
echo "📊 Updated $totalChanges out of ".count($files)." files\n";
echo "Please review the changes and test your application.\n";
