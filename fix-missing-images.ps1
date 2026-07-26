# ============================================================
# LuxeDrive - Fix Missing Car Images (Replacement URLs)
# Downloads only the images that failed with 404 errors
# ============================================================

$uploadDir = "$PSScriptRoot\assets\uploads"
if (-not (Test-Path $uploadDir)) { New-Item -ItemType Directory -Path $uploadDir | Out-Null }

# All images that failed or are missing - with fresh working URLs
$images = @{
    # ROLLS ROYCE
    "rolls-royce-phantom.jpg"       = "https://images.unsplash.com/photo-1631214548473-cb094895689c?w=800&q=80"
    "rolls-royce-dawn.jpg"          = "https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=800&q=80"
    "rolls-royce-cullinan.jpg"      = "https://images.unsplash.com/photo-1617550523898-4ab9ab38c2f5?w=800&q=80"

    # BENTLEY
    "bentley-mulsanne.jpg"          = "https://images.unsplash.com/photo-1594502184342-2e12f877aa73?w=800&q=80"
    "bentley-bentayga.jpg"          = "https://images.unsplash.com/photo-1566274360959-1e6d6d1f48b5?w=800&q=80"

    # MERCEDES-BENZ
    "mercedes-amg-gt.jpg"           = "https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=800&q=80"
    "mercedes-gle.jpg"              = "https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?w=800&q=80"
    "mercedes-eqs.jpg"              = "https://images.unsplash.com/photo-1617531653332-bd46c24f2068?w=800&q=80"

    # BMW
    "bmw-x6.jpg"                    = "https://images.unsplash.com/photo-1580274437636-1d4d66d7a4ae?w=800&q=80"
    "bmw-x7.jpg"                    = "https://images.unsplash.com/photo-1622185135505-2d795b710b17?w=800&q=80"
    "bmw-i4.jpg"                    = "https://images.unsplash.com/photo-1616422285623-13ff0162193c?w=800&q=80"
    "bmw-ix.jpg"                    = "https://images.unsplash.com/photo-1651680085525-0b1a8eb2d5b7?w=800&q=80"

    # PORSCHE
    "porsche-panamera.jpg"          = "https://images.unsplash.com/photo-1580414477279-93f5f17d4c68?w=800&q=80"
    "porsche-macan.jpg"             = "https://images.unsplash.com/photo-1548539867-72a25a82e7d4?w=800&q=80"

    # AUDI
    "audi-a8.jpg"                   = "https://images.unsplash.com/photo-1551830820-3bf8c8e8d00c?w=800&q=80"
    "audi-r8.jpg"                   = "https://images.unsplash.com/photo-1503736334956-4c8f8e4dc39e?w=800&q=80"
    "audi-q5.jpg"                   = "https://images.unsplash.com/photo-1617815943038-c618e5a61aba?w=800&q=80"
    "audi-e-tron.jpg"               = "https://images.unsplash.com/photo-1635515259528-df2a789be19d?w=800&q=80"

    # JAGUAR
    "jaguar-xf.jpg"                 = "https://images.unsplash.com/photo-1625655780000-4682b0282b43?w=800&q=80"
    "jaguar-xe.jpg"                 = "https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=800&q=80"

    # FERRARI
    "ferrari-sf90.jpg"              = "https://images.unsplash.com/photo-1671518164648-c0cb4bf5c9b3?w=800&q=80"
    "ferrari-roma.jpg"              = "https://images.unsplash.com/photo-1676472278611-4df7e72cf3c1?w=800&q=80"
    "ferrari-portofino.jpg"         = "https://images.unsplash.com/photo-1554744512-d6c603f27c54?w=800&q=80"

    # LAMBORGHINI
    "lamborghini-aventador.jpg"     = "https://images.unsplash.com/photo-1558981403-c5f9899a28bc?w=800&q=80"

    # ASTON MARTIN
    "aston-martin-vantage.jpg"      = "https://images.unsplash.com/photo-1603553329474-99f95f35394f?w=800&q=80"
    "aston-martin-dbs.jpg"          = "https://images.unsplash.com/photo-1658428402695-a7266de0e7cf?w=800&q=80"
    "aston-martin-dbx.jpg"          = "https://images.unsplash.com/photo-1617810016956-63671c2ee2d4?w=800&q=80"

    # MCLAREN
    "mclaren-artura.jpg"            = "https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=800&q=80"

    # TESLA
    "tesla-cybertruck.jpg"          = "https://images.unsplash.com/photo-1644503861304-3e0f0f4e32c3?w=800&q=80"

    # HYUNDAI
    "hyundai-ioniq5.jpg"            = "https://images.unsplash.com/photo-1650277560891-d2c61a064d07?w=800&q=80"
    "hyundai-santafe.jpg"           = "https://images.unsplash.com/photo-1527167616673-6cf5af74cbc8?w=800&q=80"

    # KIA
    "kia-carnival.jpg"              = "https://images.unsplash.com/photo-1631256088078-dbf49d5e7c38?w=800&q=80"
    "kia-ev6.jpg"                   = "https://images.unsplash.com/photo-1645374893985-3e5e58e7e1bc?w=800&q=80"
    "kia-k5.jpg"                    = "https://images.unsplash.com/photo-1637858894434-2cd9b3f89eed?w=800&q=80"
    "kia-sportage.jpg"              = "https://images.unsplash.com/photo-1652105564627-8803bf93c785?w=800&q=80"

    # HONDA
    "honda-nsx.jpg"                 = "https://images.unsplash.com/photo-1585011664923-ce2e6a77a0a8?w=800&q=80"
    "honda-hrv.jpg"                 = "https://images.unsplash.com/photo-1609521263047-f8f205293f24?w=800&q=80"

    # NISSAN
    "nissan-370z.jpg"               = "https://images.unsplash.com/photo-1526413519671-a85fa6287cf8?w=800&q=80"
    "nissan-z.jpg"                  = "https://images.unsplash.com/photo-1619067085673-5e03f0e82c14?w=800&q=80"

    # LAND ROVER
    "land-rover-discovery.jpg"      = "https://images.unsplash.com/photo-1613061527119-56ad37b8a581?w=800&q=80"
}

# Also force re-download small/broken files from existing uploads
$smallFiles = @{
    "range-rover-autobiography.jpg" = "https://images.unsplash.com/photo-1519748771451-a94c596fad67?w=800&q=80"
    "jaguar-f-type-r.jpg"           = "https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=800&q=80"
    "lamborghini-urus.jpg"          = "https://images.unsplash.com/photo-1624873516579-0f35e4c2c1fd?w=800&q=80"
}

# Merge both maps
foreach ($k in $smallFiles.Keys) { $images[$k] = $smallFiles[$k] }

$total   = $images.Count
$current = 0
$success = 0
$failed  = 0

Write-Host ""
Write-Host "============================================================" -ForegroundColor Cyan
Write-Host "  LuxeDrive - Fixing $total Missing/Broken Car Images" -ForegroundColor Cyan
Write-Host "============================================================" -ForegroundColor Cyan
Write-Host ""

foreach ($entry in $images.GetEnumerator()) {
    $current++
    $filename = $entry.Key
    $url      = $entry.Value
    $dest     = Join-Path $uploadDir $filename

    Write-Host "[$current/$total] " -NoNewline -ForegroundColor DarkGray

    try {
        $ProgressPreference = 'SilentlyContinue'
        Invoke-WebRequest -Uri $url -OutFile $dest -UseBasicParsing -TimeoutSec 30 -ErrorAction Stop
        $size = (Get-Item $dest).Length
        Write-Host "OK    " -NoNewline -ForegroundColor Green
        Write-Host "$filename  " -NoNewline
        Write-Host "($([math]::Round($size/1KB, 1)) KB)" -ForegroundColor DarkGray
        $success++
    } catch {
        # Try alternate URL format
        $altUrl = $url -replace "\?w=800&q=80", "?w=800&h=500&fit=crop"
        try {
            Invoke-WebRequest -Uri $altUrl -OutFile $dest -UseBasicParsing -TimeoutSec 30 -ErrorAction Stop
            $size = (Get-Item $dest).Length
            Write-Host "OK*   " -NoNewline -ForegroundColor DarkYellow
            Write-Host "$filename  (alt)" -NoNewline
            Write-Host " ($([math]::Round($size/1KB, 1)) KB)" -ForegroundColor DarkGray
            $success++
        } catch {
            Write-Host "FAIL  " -NoNewline -ForegroundColor Red
            Write-Host "$filename - $($_.Exception.Message)"
            $failed++
        }
    }
}

Write-Host ""
Write-Host "============================================================" -ForegroundColor Cyan
Write-Host "  Done! Success: $success  |  Failed: $failed" -ForegroundColor Cyan
Write-Host "  Images saved to: $uploadDir" -ForegroundColor Cyan
Write-Host "============================================================" -ForegroundColor Cyan
Write-Host ""
