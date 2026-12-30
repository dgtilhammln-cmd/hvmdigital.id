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

# 3. Upload public/build terkompresi (anti-disconnect) ke Hostinger lalu pull git, sync vendor & clear cache
$SshTarget = "u664715641@46.202.186.86"
$SshPort = 65002
$localHead = (& git rev-parse HEAD).Trim()

if (Test-Path ".\public\build") {
    Write-Host "`n[4/5] Mengemas & mengunggah public/build + public/game ke Hostinger..." -ForegroundColor Cyan
    $tmpBuildTar = Join-Path $env:TEMP "hvm-build-$(Get-Date -Format 'yyyyMMddHHmmss').tar.gz"
    if (Test-Path ".\public\game") {
        & tar -czf $tmpBuildTar -C public build game
    } else {
        & tar -czf $tmpBuildTar -C public build
    }
    if ($LASTEXITCODE -ne 0) {
        Write-Warning "Gagal membuat arsip build."
        exit $LASTEXITCODE
    }
    & scp -P $SshPort $tmpBuildTar "${SshTarget}:domains/hvm-digital.id/public_html/public/build.tar.gz"
    $scpExit = $LASTEXITCODE
    Remove-Item -Path $tmpBuildTar -Force -ErrorAction SilentlyContinue
    if ($scpExit -ne 0) {
        Write-Warning "Upload SCP build.tar.gz ke Hostinger gagal."
        exit $scpExit
    }
}

$remoteScript = @"
LOCAL_HEAD="$localHead"
APP_DIR=""
for d in ~/domains/hvm-digital.id/public_html ~/domains/hvm-digital.id ~/domains/hvmdigital.id/public_html ~/public_html; do
  if [ -d "`$d" ] && [ -f "`$d/artisan" ]; then
    APP_DIR=`$(cd "`$d" && pwd -P)
    break
  fi
done

if [ -z "`$APP_DIR" ]; then
  echo "APP_DIR_NOT_FOUND"
  exit 2
fi

echo "APP_DIR=`$APP_DIR"
cd "`$APP_DIR" || exit 1

[ -f ~/.bash_profile ] && . ~/.bash_profile >/dev/null 2>&1 || true
[ -f ~/.bashrc ] && . ~/.bashrc >/dev/null 2>&1 || true

PHP_BIN="php"
for cand in /opt/alt/php83/usr/bin/php /opt/alt/php84/usr/bin/php /usr/bin/php83 /usr/local/bin/php83; do
  if [ -x "`$cand" ]; then
    PHP_BIN="`$cand"
    export PATH="`$(dirname "`$cand"):`$PATH"
    break
  fi
done
echo "PHP_BIN=`$PHP_BIN (`$(`$PHP_BIN -r 'echo PHP_VERSION;'))"

COMPOSER_BIN=""
for cc in "`$(command -v composer 2>/dev/null)" /usr/local/bin/composer /usr/bin/composer /opt/cpanel/composer/bin/composer ~/bin/composer ~/composer.phar; do
  if [ -n "`$cc" ] && [ -f "`$cc" ]; then
    COMPOSER_BIN="`$cc"
    break
  fi
done
echo "COMPOSER_BIN=`${COMPOSER_BIN:-NOT_FOUND}"

if [ -f "`$APP_DIR/public/build.tar.gz" ]; then
  tar -xzf "`$APP_DIR/public/build.tar.gz" -C "`$APP_DIR/public"
  rm -f "`$APP_DIR/public/build.tar.gz"
fi

if [ -f "`$APP_DIR/public/build/build/manifest.json" ]; then
  cp -rf "`$APP_DIR/public/build/build/"* "`$APP_DIR/public/build/"
  rm -rf "`$APP_DIR/public/build/build"
fi

if [ -d "`$APP_DIR/public/build" ]; then
  find "`$APP_DIR/public/build" -type d -exec chmod 755 {} +
  find "`$APP_DIR/public/build" -type f -exec chmod 644 {} +
  echo "--- PUBLIC BUILD CHECK ---"
  ls -la "`$APP_DIR/public/build"
fi

if [ -d "`$APP_DIR/public/game" ]; then
  find "`$APP_DIR/public/game" -type d -exec chmod 755 {} +
  find "`$APP_DIR/public/game" -type f -exec chmod 644 {} +
  echo "--- PUBLIC GAME PROPS CHECK ---"
  ls -la "`$APP_DIR/public/game/props" 2>/dev/null || true
fi

if [ -d ".git" ]; then
  SERVER_HEAD=`$(git rev-parse HEAD 2>/dev/null || echo "")
  if [ "`$SERVER_HEAD" = "`$LOCAL_HEAD" ]; then
    echo "Git server sudah sinkron (`$SERVER_HEAD)."
  else
    echo "Menjalankan git fetch & reset --hard origin/main..."
    if ! (GIT_TERMINAL_PROMPT=0 git fetch origin main && git reset --hard origin/main); then
      echo "WARN_PULL_FAILED"
    fi
  fi
fi

if [ ! -d "`$APP_DIR/vendor/laravel/mcp" ] || [ ! -d "`$APP_DIR/vendor/laravel/passport" ]; then
  if [ -n "`$COMPOSER_BIN" ]; then
    echo "Menginstall dependency Composer terbaru..."
    "`$PHP_BIN" "`$COMPOSER_BIN" install --no-dev --optimize-autoloader --ignore-platform-req=ext-sodium --no-interaction || exit 1
  else
    echo "ERROR: composer tidak ditemukan dan vendor/laravel/passport belum terpasang."
    exit 1
  fi
fi

if [ ! -f "`$APP_DIR/storage/oauth-private.key" ]; then
  echo "Membuat Passport OAuth encryption keys..."
  "`$PHP_BIN" artisan passport:keys --no-interaction
  chmod 600 "`$APP_DIR/storage/oauth-private.key" "`$APP_DIR/storage/oauth-public.key" 2>/dev/null || true
fi

"`$PHP_BIN" artisan migrate --force --no-interaction

"`$PHP_BIN" artisan config:clear
"`$PHP_BIN" artisan cache:clear
"`$PHP_BIN" artisan view:clear
"`$PHP_BIN" artisan route:clear
"@ -replace "`r", ""

$remoteB64 = [Convert]::ToBase64String([System.Text.Encoding]::UTF8.GetBytes($remoteScript))

Write-Host "`n[5/5] Memperbaiki permission build, sync git & clear cache di Hostinger..." -ForegroundColor Cyan
& ssh -p $SshPort $SshTarget "echo $remoteB64 | base64 -d | bash" | Tee-Object -Variable sshOutput
if ($LASTEXITCODE -ne 0) {
    Write-Warning "SSH deploy gagal (exit code $LASTEXITCODE)."
    exit $LASTEXITCODE
}

if ($sshOutput -contains "WARN_PULL_FAILED") {
    Write-Warning "git pull di server butuh autentikasi GitHub (repo private HTTPS). Pastikan Anda juga klik Deploy di hPanel Hostinger -> Git jika belum Auto-Deploy."
}

Write-Host "`nSelesai! Website sudah di-deploy ke Hostinger." -ForegroundColor Green
