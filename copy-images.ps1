$dest = 'c:\Users\Akshat Rajput\OneDrive\Desktop\Car rental\assets\uploads'
$music = 'c:\Users\Akshat Rajput\Music'

$copies = @(
    @{From='Rolls Royce phantom viii.jpg'; To='rolls-royce-phantom.jpg'},
    @{From='2023-bentley-continental-gt-s.jpg'; To='bentley-continental.jpg'},
    @{From='2023_Lexus_LC500_in_Atomic_Silver,_front_left.jpg'; To='lexus-lc500.jpg'},
    @{From='images (1).jpg'; To='toyota-supra.jpg'},
    @{From='images (2).jpg'; To='bmw-ix.jpg'},
    @{From='images.jpg'; To='land-rover-defender.jpg'},
    @{From='s580-ogi.jpg'; To='mercedes-s-class.jpg'},
    @{From='ei4xru97cznqaovhhylc.jpg'; To='maserati-quattroporte.jpg'},
    @{From='a8-l-exterior-right-front-three-quarter-3.jpg'; To='audi-a8.jpg'},
    @{From='new-range-rover-exterior-left-front-three-quarter.jpg'; To='range-rover-autobiography.jpg'},
    @{From='f-type-exterior-right-front-three-quarter-3.jpg'; To='jaguar-f-type-r.jpg'},
    @{From='2025-lamborghini-urus-se-phev-127-6700549c98ba0.jpg'; To='lamborghini-urus.jpg'},
    @{From='2025_rolls-royce_ghost_f34_ot_31925_1280.jpg'; To='rolls-royce-ghost.jpg'}
)

$ok = 0
$fail = 0
foreach ($item in $copies) {
    $src = Join-Path $music $item.From
    $dst = Join-Path $dest $item.To
    if (Test-Path $src) {
        Copy-Item $src $dst -Force
        $kb = [math]::Round((Get-Item $dst).Length / 1024)
        Write-Host "OK   $($item.To) (${kb}KB)"
        $ok++
    } else {
        Write-Host "MISS $($item.From)"
        $fail++
    }
}

# Verify file headers to check if they're real JPEG
Write-Host "`n--- Checking file headers ---"
foreach ($item in $copies) {
    $f = Join-Path $dest $item.To
    if (Test-Path $f) {
        $bytes = [System.IO.File]::ReadAllBytes($f)
        $hex = '{0:X2}{1:X2}' -f $bytes[0], $bytes[1]
        $type = switch ($hex) {
            'FFD8' { 'JPEG' }
            '8950' { 'PNG' }
            '5249' { 'WEBP' }
            '0000' { 'AVIF/MP4' }
            default { "UNKNOWN ($hex)" }
        }
        Write-Host "$($item.To): $type"
    }
}

Write-Host "`nDone: $ok copied, $fail missing"
