<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Laravel\Passport\Contracts\OAuthenticatable;
use Laravel\Passport\HasApiTokens;

#[Fillable(['name', 'email', 'avatar', 'password', 'admin_pin_hash', 'role', 'username', 'is_admin', 'allowed_pages'])]
#[Hidden(['password', 'admin_pin_hash', 'remember_token'])]
class User extends Authenticatable implements OAuthenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'allowed_pages'     => 'array',
        ];
    }

    /**
     * Pastikan kolom allowed_pages pada tabel users tersedia otomatis.
     */
    public static function ensurePermissionsSchema(): void
    {
        $cacheKey = 'hvm_users_allowed_pages_schema_v1';
        if (Cache::has($cacheKey)) {
            return;
        }

        try {
            if (!Schema::hasTable('users')) {
                return;
            }

            if (!Schema::hasColumn('users', 'allowed_pages')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->json('allowed_pages')->nullable()->after('role');
                });
            }

            Cache::put($cacheKey, true, now()->addHours(12));
        } catch (\Throwable) {
            // Abaikan error sementara saat koneksi database belum siap
        }
    }

    /**
     * Pastikan kolom avatar pada tabel users tersedia otomatis.
     */
    public static function ensureAvatarSchema(): void
    {
        $cacheKey = 'hvm_users_avatar_schema_v1';
        if (Cache::has($cacheKey)) {
            return;
        }

        try {
            if (!Schema::hasTable('users')) {
                return;
            }
            if (!Schema::hasColumn('users', 'avatar')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('avatar', 255)->nullable()->after('email');
                });
            }
            Cache::put($cacheKey, true, now()->addHours(12));
        } catch (\Throwable) {
            // Abaikan error sementara
        }
    }

    /**
     * Pastikan kolom admin_pin_hash tersedia otomatis agar PIN tersinkron di browser & PWA.
     */
    public static function ensurePinSchema(): void
    {
        $cacheKey = 'hvm_users_pin_schema_v1';
        if (Cache::has($cacheKey)) {
            return;
        }

        try {
            if (!Schema::hasTable('users')) {
                return;
            }
            if (!Schema::hasColumn('users', 'admin_pin_hash')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('admin_pin_hash', 255)->nullable()->after('password');
                });
            }
            Cache::put($cacheKey, true, now()->addHours(12));
        } catch (\Throwable) {
            // Abaikan error sementara
        }
    }

    /**
     * Daftar resmi seluruh halaman Admin beserta label, grup, route, dan prefix matching.
     *
     * @return array<string, array{label: string, group: string, route: string, prefixes: array<int, string>}>
     */
    public static function adminPermissionCatalog(): array
    {
        return [
            'dashboard' => [
                'label'    => 'Dashboard',
                'group'    => 'Navigasi Utama',
                'route'    => 'admin.dashboard',
                'prefixes' => ['admin.dashboard'],
            ],
            'analytics' => [
                'label'    => 'Analytics & Cookie Log',
                'group'    => 'Navigasi Utama',
                'route'    => 'admin.analytics.index',
                'prefixes' => ['admin.analytics.'],
            ],
            'leads' => [
                'label'    => 'Leads CRM',
                'group'    => 'Navigasi Utama',
                'route'    => 'admin.leads.index',
                'prefixes' => ['admin.leads.'],
            ],
            'users' => [
                'label'    => 'Akses Admin & Role',
                'group'    => 'Navigasi Utama',
                'route'    => 'admin.users.index',
                'prefixes' => ['admin.users.'],
            ],
            'articles' => [
                'label'    => 'Artikel',
                'group'    => 'Konten & Blog',
                'route'    => 'admin.articles.index',
                'prefixes' => ['admin.articles.'],
            ],
            'article-categories' => [
                'label'    => 'Kategori Artikel',
                'group'    => 'Konten & Blog',
                'route'    => 'admin.article-categories.index',
                'prefixes' => ['admin.article-categories.'],
            ],
            'services' => [
                'label'    => 'Layanan',
                'group'    => 'Website & Penawaran',
                'route'    => 'admin.services.index',
                'prefixes' => ['admin.services.'],
            ],
            'portfolios' => [
                'label'    => 'Portfolio',
                'group'    => 'Website & Penawaran',
                'route'    => 'admin.portfolios.index',
                'prefixes' => ['admin.portfolios.'],
            ],
            'testimonials' => [
                'label'    => 'Testimoni',
                'group'    => 'Website & Penawaran',
                'route'    => 'admin.testimonials.index',
                'prefixes' => ['admin.testimonials.'],
            ],
            'pricing_packages' => [
                'label'    => 'Paket Harga',
                'group'    => 'Website & Penawaran',
                'route'    => 'admin.pricing_packages.index',
                'prefixes' => ['admin.pricing_packages.'],
            ],
            'faqs' => [
                'label'    => 'FAQ',
                'group'    => 'Website & Penawaran',
                'route'    => 'admin.faqs.index',
                'prefixes' => ['admin.faqs.'],
            ],
            'page-management' => [
                'label'    => 'Page Management',
                'group'    => 'Website & Penawaran',
                'route'    => 'admin.page-management.index',
                'prefixes' => ['admin.page-management.'],
            ],
            'landing-pages' => [
                'label'    => 'Landing Pages Kota',
                'group'    => 'Website & Penawaran',
                'route'    => 'admin.landing-pages.index',
                'prefixes' => ['admin.landing-pages.'],
            ],
            'seo' => [
                'label'    => 'SEO Settings',
                'group'    => 'Website & Penawaran',
                'route'    => 'admin.seo.index',
                'prefixes' => ['admin.seo.'],
            ],
            'hero-slides' => [
                'label'    => 'Hero Slider',
                'group'    => 'Website & Penawaran',
                'route'    => 'admin.hero-slides.index',
                'prefixes' => ['admin.hero-slides.'],
            ],
            'internships' => [
                'label'    => 'Internships',
                'group'    => 'Program & Rekrutmen',
                'route'    => 'admin.internships.index',
                'prefixes' => ['admin.internships.'],
            ],
            'careers' => [
                'label'    => 'Karir',
                'group'    => 'Program & Rekrutmen',
                'route'    => 'admin.careers.index',
                'prefixes' => ['admin.careers.'],
            ],
            'megpreneur' => [
                'label'    => 'Megpreneur 2026',
                'group'    => 'Program & Rekrutmen',
                'route'    => 'admin.megpreneur.index',
                'prefixes' => ['admin.megpreneur.'],
            ],
            'accounts' => [
                'label'    => 'Data Akun (Self Service)',
                'group'    => 'Self Service & Sistem',
                'route'    => 'admin.accounts.index',
                'prefixes' => ['admin.accounts.'],
            ],
            'orders' => [
                'label'    => 'Riwayat Order (Self Service)',
                'group'    => 'Self Service & Sistem',
                'route'    => 'admin.orders.index',
                'prefixes' => ['admin.orders.'],
            ],
            'settings' => [
                'label'    => 'Pengaturan Sistem',
                'group'    => 'Self Service & Sistem',
                'route'    => 'admin.settings.index',
                'prefixes' => ['admin.settings.'],
            ],
        ];
    }

    /**
     * Daftar default halaman yang aktif saat admin membuat user baru per role.
     *
     * @return array<int, string>
     */
    public static function defaultPagesForRole(string $role): array
    {
        if ($role === 'admin') {
            return array_keys(self::adminPermissionCatalog());
        }

        if (in_array($role, ['copywriter', 'magang'], true)) {
            return ['dashboard', 'articles', 'article-categories'];
        }

        return [];
    }

    /**
     * Daftar halaman yang diizinkan untuk user ini.
     *
     * @return array<int, string>
     */
    public function resolvedAllowedPages(): array
    {
        if (is_array($this->allowed_pages)) {
            $validKeys = array_keys(self::adminPermissionCatalog());
            return array_values(array_intersect($validKeys, $this->allowed_pages));
        }

        return self::defaultPagesForRole((string) $this->role);
    }

    public function canAccessPage(string $pageKey): bool
    {
        if (!$this->isAdmin()) {
            return false;
        }

        return in_array($pageKey, $this->resolvedAllowedPages(), true);
    }

    public static function pageKeyForRouteName(?string $routeName): ?string
    {
        if (!$routeName) {
            return null;
        }

        foreach (self::adminPermissionCatalog() as $key => $meta) {
            foreach ($meta['prefixes'] as $prefix) {
                if ($routeName === $prefix || str_starts_with($routeName, $prefix)) {
                    return $key;
                }
            }
        }

        return null;
    }

    public function tenant(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Tenant::class);
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'copywriter', 'magang'], true);
    }

    public function isFullAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function canPublishArticles(): bool
    {
        return in_array($this->role, ['admin', 'copywriter'], true);
    }

    public function isIntern(): bool
    {
        return $this->role === 'magang';
    }

    public function isTenant(): bool
    {
        return $this->role === 'user';
    }
}
