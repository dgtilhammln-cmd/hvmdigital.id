param(
    [string]$Message = ""
)

$ErrorActionPreference = "Stop"
$ProjectDir = $PSScriptRoot
Set-Location $ProjectDir

Write-Host "==========================================" -ForegroundColor Green
Write-Host "  HVM Digital Deploy (hvmdigital.id)" -ForegroundColor Green
Write-Host "==========================================" -ForegroundColor Green

# 1. Build aset Vite (langsung via node agar aman terhadap karakter '&' di path)
if (Test-Path ".\node_modules\vite\bin\vite.js") {
    Write-Host "`n[1/5] Building Vite assets..." -ForegroundColor Cyan
    & node ".\node_modules\vite\bin\vite.js" build
    if ($LASTEXITCODE -ne 0) {
        Write-Error "Vite build gagal dengan exit code $LASTEXITCODE"
        exit $LASTEXITCODE
    }
} else {
    Write-Warning "node_modules\vite tidak ditemukan, melewati step Vite build."
}

# 2. Stage, commit & push ke GitHub
Write-Host "`n[2/5] Memeriksa perubahan Git..." -ForegroundColor Cyan
& git add --all -- ":(exclude)storage/framework/lsp-*.php"
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

& git diff --cached --quiet
if ($LASTEXITCODE -ne 0) {
    if ([string]::IsNullOrWhiteSpace($Message)) {
        $inputMsg = Read-Host "Masukkan pesan commit (Enter untuk default)"
        if ([string]::IsNullOrWhiteSpace($inputMsg)) {
            $Message = "deploy: update $(Get-Date -Format 'yyyy-MM-dd HH:mm')"
        } else {
            $Message = $inputMsg
        }
    }

    & git commit -m $Message
    if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }
} else {
    Write-Host "Tidak ada perubahan baru untuk di-commit." -ForegroundColor Yellow
}

Write-Host "`n[3/5] Push ke GitHub (origin/main)..." -ForegroundColor Cyan
& git push origin main
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

# 3. Pull di Hostinger (via scripts/deploy.sh), pastikan folder tujuan ada, lalu upload public/build
$SshTarget = "u664715641@46.202.186.86"
$SshPort = 65002

Write-Host "`n[4/5] Menjalankan deploy.sh di server Hostinger & menyiapkan folder build..." -ForegroundColor Cyan
& ssh -p $SshPort $SshTarget "bash ~/public_html/scripts/deploy.sh && mkdir -p ~/public_html/public/build"
if ($LASTEXITCODE -ne 0) {
    Write-Warning "SSH deploy.sh gagal."
    exit $LASTEXITCODE
}

if (Test-Path ".\public\build") {
    Write-Host "`n[5/5] Mengunggah public/build ke Hostinger..." -ForegroundColor Cyan
    & scp -P $SshPort -r ".\public\build" "${SshTarget}:public_html/public"
    if ($LASTEXITCODE -ne 0) {
        Write-Warning "Upload SCP public/build gagal. Pastikan koneksi SSH/SCP ke Hostinger aktif atau upload public/build secara manual."
        exit $LASTEXITCODE
    }
}

Write-Host "`nSelesai! Website sudah di-deploy ke Hostinger." -ForegroundColor Green
