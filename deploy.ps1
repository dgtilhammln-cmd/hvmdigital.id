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

# 3. Deteksi folder aplikasi hvmdigital.id di Hostinger, cek/pull commit terbaru, clear cache, lalu upload public/build
$SshTarget = "u664715641@46.202.186.86"
$SshPort = 65002
$localHead = (& git rev-parse HEAD).Trim()

$remoteScript = @"
LOCAL_HEAD="$localHead"
APP_DIR=""
echo "--- DAFTAR FOLDER DOMAIN DI SERVER ---"
for d in ~/domains/*/public_html ~/domains/* ~/public_html; do
  if [ -d "`$d" ] && [ -f "`$d/artisan" ]; then
    REAL_D=`$(cd "`$d" && pwd -P)
    CUR_COMMIT=`$(git -C "`$d" log -1 --oneline 2>/dev/null || echo "no-git")
    echo "FOUND: `$REAL_D [`$CUR_COMMIT]"
  fi
done

for d in ~/domains/hvm-digital.id/public_html ~/domains/hvm-digital.id ~/domains/hvmdigital.id/public_html ~/domains/hvmdigital.id ~/public_html ~/domains/*hvm*digital*/public_html; do
  if [ -d "`$d" ] && [ -f "`$d/artisan" ]; then
    REAL_D=`$(cd "`$d" && pwd -P)
    if echo "`$REAL_D" | grep -qiE "/hvm-?digital\.id(/|$)"; then
      APP_DIR="`$REAL_D"
      break
    fi
    REMOTE_URL=`$(git -C "`$d" remote get-url origin 2>/dev/null || true)
    if [ -z "`$APP_DIR" ] && echo "`$REMOTE_URL" | grep -qiE "hvm-?digital"; then
      APP_DIR="`$REAL_D"
    fi
  fi
done

if [ -z "`$APP_DIR" ]; then
  echo "APP_DIR_NOT_FOUND"
  ls -la ~
  [ -d ~/domains ] && ls -la ~/domains
  exit 2
fi

echo "APP_DIR=`$APP_DIR"
cd "`$APP_DIR" || exit 1

if [ -d ".git" ]; then
  SERVER_HEAD=`$(git rev-parse HEAD 2>/dev/null || echo "")
  if [ "`$SERVER_HEAD" = "`$LOCAL_HEAD" ]; then
    echo "Git server sudah sinkron dengan commit terbaru (`$SERVER_HEAD)."
  else
    echo "Menjalankan git pull origin main..."
    if ! GIT_TERMINAL_PROMPT=0 git pull origin main; then
      echo "WARN_PULL_FAILED"
    fi
  fi
fi

php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
mkdir -p "`$APP_DIR/public/build"
"@ -replace "`r", ""

$remoteB64 = [Convert]::ToBase64String([System.Text.Encoding]::UTF8.GetBytes($remoteScript))

Write-Host "`n[4/5] Cek/pull & clear cache di server Hostinger..." -ForegroundColor Cyan
& ssh -p $SshPort $SshTarget "echo $remoteB64 | base64 -d | bash" | Tee-Object -Variable sshOutput
if ($LASTEXITCODE -ne 0) {
    Write-Warning "SSH deploy gagal (exit code $LASTEXITCODE)."
    exit $LASTEXITCODE
}

if ($sshOutput -contains "WARN_PULL_FAILED") {
    Write-Warning "git pull di server butuh autentikasi GitHub (repo private HTTPS). Jika Anda memakai Auto-Deploy Git di hPanel Hostinger, pastikan status deploy di hPanel sudah sinkron."
}

$appDirLine = $sshOutput | Where-Object { $_ -match '^APP_DIR=(.+)$' } | Select-Object -First 1
if ($appDirLine -match '^APP_DIR=(.+)$') {
    $remoteAppDir = $Matches[1].Trim()
} else {
    Write-Warning "Tidak bisa membaca APP_DIR dari output SSH."
    exit 1
}

if (Test-Path ".\public\build") {
    Write-Host "`n[5/5] Mengunggah public/build ke ${remoteAppDir}/public..." -ForegroundColor Cyan
    & scp -P $SshPort -r ".\public\build" "${SshTarget}:${remoteAppDir}/public"
    if ($LASTEXITCODE -ne 0) {
        Write-Warning "Upload SCP public/build gagal. Pastikan koneksi SSH/SCP ke Hostinger aktif atau upload public/build secara manual."
        exit $LASTEXITCODE
    }
}

Write-Host "`nSelesai! Website sudah di-deploy ke Hostinger." -ForegroundColor Green
