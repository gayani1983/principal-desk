# PowerShell script to bulk-fix Filament v4 breaking changes in resource files

$basePath = "c:\laragon\www\Principal-desk-filament-laravel - Copy\principal-desk-filament-laravel"
$resourcePath = "$basePath\app\Filament\Admin\Clusters"

Write-Host "Starting Filament v4 bulk fix..."  -ForegroundColor Green

# Find all Resource.php files (excluding Pages, RelationManagers)
$resourceFiles = Get-ChildItem -Path $resourcePath -Filter "*Resource.php" -Recurse |
    Where-Object { $_.FullName -notmatch "\\Pages\\" -and $_.FullName -notmatch "\\RelationManagers\\" }

Write-Host "Found $($resourceFiles.Count) resource files to process" -ForegroundColor Cyan

foreach ($file in $resourceFiles) {
    Write-Host "`nProcessing: $($file.Name)" -ForegroundColor Yellow

    $content = Get-Content $file.FullName -Raw -Encoding UTF8
    $changes = 0

    # Fix 1: Replace double-backslash in use statements
    if ($content -match "use Filament\\\\") {
        $content = $content -replace "use Filament\\\\Tables;", "use Filament\Tables;"
        $content = $content -replace "use Filament\\\\Actions;", "use Filament\Tables\Actions;"
        $content = $content -replace "use Filament\\\\Forms;", "use Filament\Forms;"
        $changes++
        Write-Host "  - Fixed double-backslash escaping" -ForegroundColor Gray
    }

    # Fix 2: Replace Filament\Schemas\Schema with Filament\Forms\Form
    if ($content -match "use Filament\\Schemas\\Schema;") {
        $content = $content -replace "use Filament\\Schemas\\Schema;", "use Filament\Forms\Form;"
        $changes++
        Write-Host "  - Replaced Schema with Form import" -ForegroundColor Gray
    }

    # Fix 3: Replace form(Schema $schema): Schema with form(Form $form): Form
    if ($content -match "function form\(Schema ") {
        $content = $content -replace "function form\(Schema \`$schema\): Schema", "function form(Form `$form): Form"
        $content = $content -replace '\$schema\s*->', '$form->'
        $changes++
        Write-Host "  - Migrated form() method from Schema to Form" -ForegroundColor Gray
    }

    # Fix 4: Replace table() actions from Actions\ to Tables\Actions\
    # This is more complex, needs careful regex to avoid false positives
    if ($content -match "Actions\\(ViewAction|EditAction|DeleteAction|BulkActionGroup)" -and $content -notmatch "Tables\\Actions\\") {
        $content = $content -replace "Actions\\ViewAction", "Tables\Actions\ViewAction"
        $content = $content -replace "Actions\\EditAction", "Tables\Actions\EditAction"
        $content = $content -replace "Actions\\DeleteAction", "Tables\Actions\DeleteAction"
        $content = $content -replace "Actions\\BulkActionGroup", "Tables\Actions\BulkActionGroup"
        $content = $content -replace "Actions\\DeleteBulkAction", "Tables\Actions\DeleteBulkAction"
        $content = $content -replace "Actions\\RestoreAction", "Tables\Actions\RestoreAction"
        $content = $content -replace "Actions\\ForceDeleteAction", "Tables\Actions\ForceDeleteAction"
        $changes++
        Write-Host "  - Fixed table Actions namespace" -ForegroundColor Gray
    }

    # Save only if changes were made
    if ($changes -gt 0) {
        # Remove BOM if present and save with UTF-8 no BOM
        $utf8NoBom = New-Object System.Text.UTF8Encoding $false
        [System.IO.File]::WriteAllText($file.FullName, $content, $utf8NoBom)
        Write-Host "  ✓ Saved $changes change(s)" -ForegroundColor Green
    } else {
        Write-Host "  - No changes needed" -ForegroundColor DarkGray
    }
}

Write-Host "`n✓ Bulk fix complete!" -ForegroundColor Green
Write-Host "Please review the changes and test your application." -ForegroundColor Cyan
