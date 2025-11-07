$ErrorActionPreference = 'Stop'

$files = Get-ChildItem -Path 'app/Filament/Admin' -Filter '*.php' -Recurse |
    Where-Object { Select-String -Path $_.FullName -Pattern 'Tables\\Actions\\' -Quiet }

foreach ($file in $files) {
    $content = Get-Content -Path $file.FullName -Raw

    $updated = $content -replace 'Tables\\Actions\\', 'Actions\\'

    if ($updated -notmatch 'use Filament\\Actions;') {
        if ($updated -match 'use Filament\\Tables;') {
            $updated = $updated -replace 'use Filament\\Tables;', "use Filament\\Tables;`r`nuse Filament\\Actions;"
        } else {
            $updated = $updated -replace "namespace ([^\r\n]+)\r?\n", "namespace `$1`r`nuse Filament\\Actions;`r`n"
        }
    }

    if ($updated -ne $content) {
        Set-Content -Path $file.FullName -Value $updated -Encoding UTF8
    }
}
