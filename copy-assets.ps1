# Script untuk copy assets ke public folder
Write-Host "Copying assets to public folder..." -ForegroundColor Green

# Buat folder jika belum ada
$folders = @("public\css", "public\js", "public\icon", "public\logo")
foreach ($folder in $folders) {
    if (-not (Test-Path $folder)) {
        New-Item -ItemType Directory -Path $folder -Force | Out-Null
        Write-Host "Created folder: $folder" -ForegroundColor Yellow
    }
}

# Copy files
$assets = @(
    @{Source = "..\css"; Destination = "public\css"},
    @{Source = "..\js"; Destination = "public\js"},
    @{Source = "..\icon"; Destination = "public\icon"},
    @{Source = "..\logo"; Destination = "public\logo"}
)

foreach ($asset in $assets) {
    $source = $asset.Source
    $dest = $asset.Destination
    
    if (Test-Path $source) {
        Copy-Item -Path "$source\*" -Destination $dest -Recurse -Force
        Write-Host "Copied: $source -> $dest" -ForegroundColor Green
    } else {
        Write-Host "Warning: $source not found!" -ForegroundColor Red
    }
}

Write-Host "`nDone! Assets copied successfully." -ForegroundColor Green

