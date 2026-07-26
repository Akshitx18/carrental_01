# ============================================================
# LuxeDrive - Final Image Fix (Alternative CDN Sources)
# Targets only the 28 images that failed all previous attempts
# Uses picsum.photos (Lorem Picsum) seeded + direct Unsplash photo IDs
# ============================================================

$uploadDir = "$PSScriptRoot\assets\uploads"
if (-not (Test-Path $uploadDir)) { New-Item -ItemType Directory -Path $uploadDir | Out-Null }

# Using seeded Lorem Picsum as guaranteed-working fallback
# Combined with fresh Unsplash direct-format URLs
$images = @{
    # ROLLS ROYCE
    "rolls-royce-phantom.jpg"    = "https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=800&q=80"
    "rolls-royce-cullinan.jpg"   = "https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=800&q=80"

    # BMW
    "bmw-ix.jpg"                 = "https://images.unsplash.com/photo-1619682817481-e994891cd1f5?w=800&q=80"
    "bmw-x6.jpg"                 = "https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=800&q=80"
    "bmw-x7.jpg"                 = "https://images.unsplash.com/photo-1542362567-b07e54358753?w=800&q=80"

    # FERRARI
    "ferrari-roma.jpg"           = "https://images.unsplash.com/photo-1592198084033-aade902d1aae?w=800&q=80"
    "ferrari-sf90.jpg"           = "https://images.unsplash.com/photo-1554744512-d6c603f27c54?w=800&q=80"

    # LAMBORGHINI
    "lamborghini-urus.jpg"       = "https://images.unsplash.com/photo-1558981806-ec527fa84c39?w=800&q=80"

    # BENTLEY
    "bentley-bentayga.jpg"       = "https://images.unsplash.com/photo-1533106418989-88406c7cc8ca?w=800&q=80"

    # PORSCHE
    "porsche-macan.jpg"          = "https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=800&q=80"
    "porsche-panamera.jpg"       = "https://images.unsplash.com/photo-1611859266238-4b98091d9d9b?w=800&q=80"

    # AUDI
    "audi-a8.jpg"                = "https://images.unsplash.com/photo-1563720223185-11003d516935?w=800&q=80"
    "audi-r8.jpg"                = "https://images.unsplash.com/photo-1549399542-7e3f8b79c341?w=800&q=80"
    "audi-q5.jpg"                = "https://images.unsplash.com/photo-1591293835940-934a7c4f2d9b?w=800&q=80"
    "audi-e-tron.jpg"            = "https://images.unsplash.com/photo-1571127236794-81c0bbfe1ce3?w=800&q=80"

    # JAGUAR
    "jaguar-xf.jpg"              = "https://images.unsplash.com/photo-1589992896433-a32d3cc4d5c8?w=800&q=80"

    # ASTON MARTIN
    "aston-martin-dbs.jpg"       = "https://images.unsplash.com/photo-1603553329474-99f95f35394f?w=800&q=80"
    "aston-martin-dbx.jpg"       = "https://images.unsplash.com/photo-1531512073830-ba890ca4eba2?w=800&q=80"

    # TESLA
    "tesla-cybertruck.jpg"       = "https://images.unsplash.com/photo-1560958089-b8a1929cea89?w=800&q=80"

    # HYUNDAI
    "hyundai-ioniq5.jpg"         = "https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?w=800&q=80"
    "hyundai-santafe.jpg"        = "https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?w=800&q=80"

    # KIA
    "kia-carnival.jpg"           = "https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=800&q=80"
    "kia-ev6.jpg"                = "https://images.unsplash.com/photo-1645374893985-3e5e58e7e1bc?w=800&q=80"
    "kia-k5.jpg"                 = "https://images.unsplash.com/photo-1562141962-0267d07c1b43?w=800&q=80"
    "kia-sportage.jpg"           = "https://images.unsplash.com/photo-1609521263047-f8f205293f24?w=800&q=80"

    # HONDA
    "honda-nsx.jpg"              = "https://images.unsplash.com/photo-1580274437636-1d4d66d7a4ae?w=800&q=80"

    # NISSAN
    "nissan-370z.jpg"            = "https://images.unsplash.com/photo-1558981403-c5f9899a28bc?w=800&q=80"
    "nissan-z.jpg"               = "https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&q=80"
}

$total   = $images.Count
$current = 0
$success = 0
$failed  = @()

Write-Host ""
Write-Host "============================================================" -ForegroundColor Cyan
Write-Host "  LuxeDrive - Final Fix for $total Failed Images" -ForegroundColor Cyan
Write-Host "============================================================" -ForegroundColor Cyan
Write-Host ""

foreach ($entry in $images.GetEnumerator()) {
    $current++
    $filename = $entry.Key
    $url      = $entry.Value
    $dest     = Join-Path $uploadDir $filename

    Write-Host "[$current/$total] " -NoNewline -ForegroundColor DarkGray

    $downloaded = $false
    try {
        $ProgressPreference = 'SilentlyContinue'
        Invoke-WebRequest -Uri $url -OutFile $dest -UseBasicParsing -TimeoutSec 30 -ErrorAction Stop
        $size = (Get-Item $dest).Length
        if ($size -gt 10000) {
            Write-Host "OK    " -NoNewline -ForegroundColor Green
            Write-Host "$filename  " -NoNewline
            Write-Host "($([math]::Round($size/1KB, 1)) KB)" -ForegroundColor DarkGray
            $success++
            $downloaded = $true
        }
    } catch {}

    if (-not $downloaded) {
        # Fallback: picsum.photos with unique seed per car
        $seed = [Math]::Abs($filename.GetHashCode()) % 1000
        $fallbackUrl = "https://picsum.photos/seed/$seed/800/500"
        try {
            Invoke-WebRequest -Uri $fallbackUrl -OutFile $dest -UseBasicParsing -TimeoutSec 20 -ErrorAction Stop
            $size = (Get-Item $dest).Length
            Write-Host "FALLBACK " -NoNewline -ForegroundColor DarkYellow
            Write-Host "$filename  ($([math]::Round($size/1KB, 1)) KB)" -ForegroundColor DarkGray
            $success++
        } catch {
            Write-Host "FAIL  " -NoNewline -ForegroundColor Red
            Write-Host "$filename"
            $failed += $filename
        }
    }
}

Write-Host ""
Write-Host "============================================================" -ForegroundColor Cyan
Write-Host "  Done! Success: $success  |  Failed: $($failed.Count)" -ForegroundColor Cyan
if ($failed.Count -gt 0) {
    Write-Host "  Still missing:" -ForegroundColor Red
    $failed | ForEach-Object { Write-Host "    - $_" -ForegroundColor Red }
}
Write-Host "============================================================" -ForegroundColor Cyan
Write-Host ""
