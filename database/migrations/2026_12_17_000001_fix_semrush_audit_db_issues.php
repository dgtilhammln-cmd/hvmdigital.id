<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /**
     * Perbaikan data audit Semrush:
     * 1. Bersihkan path photo/photo_thumb testimoni yang file lokalnya hilang (mencegah 404 internal image).
     * 2. Isi meta_title, meta_description, dan description unik untuk kategori artikel yang masih kosong.
     */
    public function up(): void
    {
        if (Schema::hasTable('testimonials')) {
            DB::table('testimonials')
                ->whereNotNull('photo')
                ->orderBy('id')
                ->get(['id', 'photo', 'photo_thumb'])
                ->each(function ($row): void {
                    $photo = trim((string) $row->photo);
                    $thumb = trim((string) ($row->photo_thumb ?? ''));

                    $photoMissing = $photo !== '' && !str_starts_with($photo, 'http') && !$this->localFileExists($photo);
                    $thumbMissing = $thumb !== '' && !str_starts_with($thumb, 'http') && !$this->localFileExists($thumb);

                    if ($photoMissing || $thumbMissing) {
                        $updates = [];
                        if ($photoMissing) {
                            $updates['photo'] = null;
                        }
                        if ($thumbMissing) {
                            $updates['photo_thumb'] = null;
                        }
                        if ($updates !== []) {
                            DB::table('testimonials')->where('id', $row->id)->update($updates);
                        }
                    }
                });
        }

        if (Schema::hasTable('article_categories')) {
            $customCategorySeo = [
                'properti-konstruksi' => [
                    'description'      => 'Strategi pemasaran digital, website company profile kontraktor, optimasi SEO lokal, dan sistem akuisisi leads untuk perusahaan properti dan konstruksi di Indonesia.',
                    'meta_title'       => 'Artikel Properti & Konstruksi: Strategi Digital & Leads | HVM Digital',
                    'meta_description' => 'Pelajari strategi website, SEO lokal, dan kampanye iklan digital untuk perusahaan properti serta konstruksi agar lebih kredibel dan banjir leads.',
                ],
                'developer-perumahan-apartemen' => [
                    'description'      => 'Panduan khusus developer perumahan, klaster, dan apartemen dalam mengubah trafik tanya brosur menjadi jadwal survei lokasi dan booking unit nyata melalui website dan iklan tertarget.',
                    'meta_title'       => 'Strategi Digital Developer Perumahan & Apartemen | HVM Digital',
                    'meta_description' => 'Panduan lengkap developer perumahan & apartemen dalam meningkatkan kunjungan survei lokasi lewat landing page konversi tinggi, CRM, dan iklan digital.',
                ],
            ];

            foreach ($customCategorySeo as $slug => $data) {
                $cat = DB::table('article_categories')->where('slug', $slug)->first();
                if ($cat) {
                    DB::table('article_categories')
                        ->where('id', $cat->id)
                        ->update([
                            'description'      => $cat->description ?: $data['description'],
                            'meta_title'       => $cat->meta_title ?: $data['meta_title'],
                            'meta_description' => $cat->meta_description ?: $data['meta_description'],
                        ]);
                }
            }

            DB::table('article_categories')
                ->where(function ($q) {
                    $q->whereNull('meta_title')
                      ->orWhere('meta_title', '')
                      ->orWhereNull('meta_description')
                      ->orWhere('meta_description', '')
                      ->orWhereNull('description')
                      ->orWhere('description', '');
                })
                ->orderBy('id')
                ->get(['id', 'name', 'description', 'meta_title', 'meta_description'])
                ->each(function ($cat): void {
                    $name = trim((string) $cat->name);
                    if ($name === '') {
                        return;
                    }

                    DB::table('article_categories')
                        ->where('id', $cat->id)
                        ->update([
                            'description'      => $cat->description ?: "Kumpulan panduan praktis, strategi pemasaran digital, dan wawasan pertumbuhan bisnis khusus topik {$name} dari tim HVM Digital.",
                            'meta_title'       => $cat->meta_title ?: "{$name} - Panduan & Artikel Bisnis | HVM Digital",
                            'meta_description' => $cat->meta_description ?: "Temukan artikel, strategi digital marketing, dan panduan terukur seputar {$name} untuk membantu bisnis Indonesia berkembang.",
                        ]);
                });
        }
    }

    private function localFileExists(string $path): bool
    {
        $clean = ltrim($path, '/');
        if (str_starts_with($clean, 'images/')) {
            return file_exists(public_path($clean));
        }

        return Storage::disk('public')->exists($clean);
    }

    public function down(): void
    {
        // Pembersihan path gambar yatim bersifat non-destruktif untuk integritas aset.
    }
};
