$ErrorActionPreference = 'Stop'

$files = Get-ChildItem -Path 'app/Filament/Admin' -Filter '*.php' -Recurse |
    Where-Object { Select-String -Path $_.FullName -Pattern 'Filament\\Actions|Actions\\\\' -Quiet }

foreach ($file in $files) {
    $content = Get-Content -Path $file.FullName -Raw

    $updated = $content
    $updated = $updated -replace 'use Filament\\\\Tables;', 'use Filament\\Tables;'
    $updated = $updated -replace 'use Filament\\\\Actions;', 'use Filament\\Actions;'
    $updated = $updated -replace 'Actions\\\\', 'Actions\\'

    if ($updated -ne $content) {
        Set-Content -Path $file.FullName -Value $updated -Encoding UTF8
    }
}
