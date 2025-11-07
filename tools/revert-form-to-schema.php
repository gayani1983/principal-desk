<?php

/**
 * REVERT Filament v4 changes - Form back to Schema
 * Filament v4 still uses Schemas, not Forms!
 */
$basePath = __DIR__.'/..';
$resourcePath = $basePath.'/app/Filament/Admin/Clusters';

echo "REVERTING incorrect Form to Schema changes...\n";
echo "==================================\n\n";

// Find all Resource.php and RelationManager.php files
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
}

echo 'Found '.count($files)." files to revert\n\n";

$totalChanges = 0;

foreach ($files as $filePath) {
    $fileName = basename($filePath);
    echo "Processing: $fileName\n";

    $content = file_get_contents($filePath);
    $originalContent = $content;
    $changes = 0;

    // Revert: Replace Filament\Forms\Form with Filament\Schemas\Schema
    if (str_contains($content, 'use Filament\Forms\Form;')) {
        $content = str_replace('use Filament\Forms\Form;', 'use Filament\Schemas\Schema;', $content);
        $changes++;
        echo "  ✓ Reverted Form to Schema import\n";
    }

    // Revert: Replace form(Form $form): Form with form(Schema $schema): Schema
    if (str_contains($content, 'function form(Form $form): Form')) {
        $content = str_replace('function form(Form $form): Form', 'function form(Schema $schema): Schema', $content);
        $content = preg_replace('/\$form(\s*->)/', '$schema$1', $content);
        $changes++;
        echo "  ✓ Reverted form() method from Form to Schema\n";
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
echo "✅ Revert complete!\n";
echo "📊 Reverted $totalChanges out of ".count($files)." files\n";
echo "Filament v4 uses Schemas\, not Forms!\n";
