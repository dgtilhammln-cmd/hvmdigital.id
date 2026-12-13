{{-- Cookie Consent Banner + Preferences Modal (Mobile Friendly, Dual Theme, First-Touch Attribution) --}}
<div id="hvm-cookie-banner"
    class="hidden fixed bottom-3 left-3 right-3 sm:bottom-5 sm:left-5 sm:right-auto sm:max-w-[400px] z-[9990] bg-white/95 dark:bg-[#0d1f15]/95 backdrop-blur-xl border border-gray-200 dark:border-[#9acb03]/25 rounded-2xl p-4 sm:p-5 shadow-[0_18px_45px_rgba(0,0,0,0.18)] dark:shadow-[0_18px_50px_rgba(0,0,0,0.65)] transition-all duration-300"
    role="region" aria-label="Pengaturan Cookie">
    <div class="flex items-start gap-3 mb-3">
        <div
            class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white flex items-center justify-center shrink-0 shadow-sm">
            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
        </div>
        <div class="min-w-0">
            <p class="text-sm font-bold text-black dark:text-white leading-snug">Privasi &amp; Cookie Anda</p>
            <p class="text-xs text-black/75 dark:text-white/70 font-light leading-relaxed mt-1">
                Kami menggunakan cookie untuk keamanan situs, analitik sumber kunjungan, serta meningkatkan pengalaman
                konsultasi Anda.
                <a href="{{ route('privacy') }}"
                    class="underline font-medium text-[#009b4b] dark:text-[#9acb03]">Kebijakan Privasi</a>.
            </p>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
        <button type="button" onclick="HvmCookies.acceptAll()"
            class="w-full sm:flex-1 py-2.5 px-4 rounded-xl bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white font-semibold text-xs text-center shadow-sm hover:opacity-95 transition-opacity cursor-pointer">
            Izinkan Semua
        </button>
        <div class="flex items-center gap-2">
            <button type="button" onclick="HvmCookies.rejectOptional()"
                class="flex-1 sm:flex-initial py-2.5 px-3.5 rounded-xl bg-gray-100 dark:bg-white/10 text-black dark:text-white hover:bg-gray-200 dark:hover:bg-white/15 font-medium text-xs transition-colors cursor-pointer whitespace-nowrap">
                Hanya Esensial
            </button>
            <button type="button" onclick="openHvmCookieSettings()"
                class="py-2.5 px-3 rounded-xl border border-gray-200 dark:border-white/15 text-black/80 dark:text-white/80 hover:bg-gray-50 dark:hover:bg-white/5 font-medium text-xs transition-colors cursor-pointer whitespace-nowrap">
                Atur
            </button>
        </div>
    </div>
</div>

{{-- Cookie Preferences Modal --}}
<div id="hvm-cookie-modal"
    class="hidden fixed inset-0 z-[99995] items-center justify-center bg-black/60 backdrop-blur-xs p-4" role="dialog"
    aria-modal="true" aria-labelledby="hvm-cookie-modal-title">
    <div
        class="w-full max-w-md bg-white dark:bg-[#0d1f15] border border-gray-200 dark:border-white/15 rounded-3xl shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 dark:border-white/10">
            <div>
                <h3 id="hvm-cookie-modal-title" class="text-base font-bold text-black dark:text-white">Preferensi Cookie
                </h3>
                <p class="text-xs text-black/60 dark:text-white/55 font-light">Pilih kategori cookie yang Anda izinkan.
                </p>
            </div>
            <button type="button" onclick="closeHvmCookieModal()" aria-label="Tutup pengaturan cookie"
                class="w-8 h-8 rounded-full bg-gray-100 dark:bg-white/10 text-black/70 dark:text-white/70 flex items-center justify-center hover:opacity-80 cursor-pointer">
                <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="p-5 space-y-3.5 overflow-y-auto">
            <div
                class="p-3.5 rounded-2xl bg-gray-50 dark:bg-white/5 border border-gray-200/80 dark:border-white/10 flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-bold text-black dark:text-white">Cookie Esensial (Wajib)</p>
                    <p class="text-[11px] text-black/70 dark:text-white/60 font-light mt-0.5 leading-relaxed">Menjaga
                        keamanan form, sesi login, dan tema Light/Dark situs.</p>
                </div>
                <span
                    class="text-[10px] font-bold uppercase px-2 py-1 rounded-full bg-[#009b4b]/15 text-[#009b4b] dark:bg-[#9acb03]/20 dark:text-[#9acb03] shrink-0">Selalu
                    Aktif</span>
            </div>

            <label for="hvm-consent-analytics"
                class="p-3.5 rounded-2xl bg-gray-50 dark:bg-white/5 border border-gray-200/80 dark:border-white/10 flex items-start justify-between gap-3 cursor-pointer">
                <div>
                    <span class="block text-xs font-bold text-black dark:text-white">Analitik &amp; Atribusi
                        Sumber</span>
                    <span
                        class="block text-[11px] text-black/70 dark:text-white/60 font-light mt-0.5 leading-relaxed">Menyimpan
                        sumber kunjungan awal (ChatGPT/Google/IG) agar tim memahami kebutuhan Anda lebih tepat.</span>
                </div>
                <input id="hvm-consent-analytics" type="checkbox" checked
                    class="mt-1 h-4 w-4 accent-[#009b4b] shrink-0 cursor-pointer">
            </label>

            <label for="hvm-consent-marketing"
                class="p-3.5 rounded-2xl bg-gray-50 dark:bg-white/5 border border-gray-200/80 dark:border-white/10 flex items-start justify-between gap-3 cursor-pointer">
                <div>
                    <span class="block text-xs font-bold text-black dark:text-white">Pemasaran &amp; Tag Iklan</span>
                    <span
                        class="block text-[11px] text-black/70 dark:text-white/60 font-light mt-0.5 leading-relaxed">Mengaktifkan
                        Google Tag Manager / Meta Pixel untuk pengukuran konversi kampanye.</span>
                </div>
                <input id="hvm-consent-marketing" type="checkbox" checked
                    class="mt-1 h-4 w-4 accent-[#009b4b] shrink-0 cursor-pointer">
            </label>
        </div>

        <div
            class="flex flex-col sm:flex-row gap-2 px-5 py-4 border-t border-gray-100 dark:border-white/10 bg-gray-50/70 dark:bg-black/20">
            <button type="button" onclick="HvmCookies.saveCustom()"
                class="w-full sm:flex-1 py-2.5 px-4 rounded-xl bg-gradient-to-r from-[#009b4b] to-[#7de71e] dark:from-[#075749] dark:to-[#9acb03] text-white font-semibold text-xs cursor-pointer">
                Simpan Preferensi
            </button>
            <button type="button" onclick="HvmCookies.acceptAll()"
                class="w-full sm:w-auto py-2.5 px-4 rounded-xl bg-gray-200/80 dark:bg-white/10 text-black dark:text-white font-medium text-xs cursor-pointer">
                Izinkan Semua
            </button>
        </div>
    </div>
</div>

<script>
    (function () {
        const CONSENT_KEY = 'hvm_cookie_consent';
        const ATTR_KEY = 'hvm_first_attr';
        const DAYS_30 = 30 * 24 * 60 * 60;

        function readCookie(name) {
            const m = document.cookie.match(new RegExp('(?:^|; )' + name.replace(/[$()*+./?[\\\]^{|}-]/g, '\\$&') + '=([^;]*)'));
            return m ? decodeURIComponent(m[1]) : null;
        }

        function writeCookie(name, value, maxAgeSeconds) {
            const secure = window.location.protocol === 'https:' ? '; Secure' : '';
            document.cookie = `${name}=${encodeURIComponent(value)}; path=/; max-age=${maxAgeSeconds}; SameSite=Lax${secure}`;
        }

        function deleteCookie(name) {
            document.cookie = `${name}=; path=/; max-age=0; SameSite=Lax`;
        }

        function buildCurrentSnapshot() {
            const url = window.location.href;
            const p = new URLSearchParams(window.location.search);
            const ref = document.referrer || '';
            return {
                first_landing_url: url.slice(0, 1000),
                referrer_url: ref.slice(0, 1000),
                utm_source: (p.get('utm_source') || p.get('ref') || '').slice(0, 120),
                utm_medium: (p.get('utm_medium') || '').slice(0, 120),
                utm_campaign: (p.get('utm_campaign') || '').slice(0, 120),
                first_visit_at: new Date().toISOString()
            };
        }

        function readJsonSafe(raw) {
            if (!raw) return null;
            try { return JSON.parse(raw); } catch (e) { return null; }
        }

        // Simpan first-touch sementara di sessionStorage jika belum memberi izin cookie persisten
        let sessionAttr = readJsonSafe(sessionStorage.getItem(ATTR_KEY));
        if (!sessionAttr) {
            sessionAttr = buildCurrentSnapshot();
            try { sessionStorage.setItem(ATTR_KEY, JSON.stringify(sessionAttr)); } catch (e) { }
        } else {
            // Jika kunjungan baru dalam tab sama membawa UTM baru (misal klik baru dari AI/Ads), perbarui jika UTM sebelumnya kosong
            const snap = buildCurrentSnapshot();
            if (!sessionAttr.utm_source && snap.utm_source) {
                sessionAttr.utm_source = snap.utm_source;
                sessionAttr.utm_medium = snap.utm_medium;
                sessionAttr.utm_campaign = snap.utm_campaign;
                sessionAttr.first_landing_url = snap.first_landing_url;
                try { sessionStorage.setItem(ATTR_KEY, JSON.stringify(sessionAttr)); } catch (e) { }
            }
        }

        function getConsentState() {
            const raw = readCookie(CONSENT_KEY) || localStorage.getItem(CONSENT_KEY);
            const parsed = readJsonSafe(raw);
            if (parsed && typeof parsed.analytics === 'boolean') return parsed;
            return null;
        }

        function persistFirstTouchIfAllowed(state) {
            if (!state || !state.analytics) {
                deleteCookie(ATTR_KEY);
                return;
            }
            const existingCookieAttr = readJsonSafe(readCookie(ATTR_KEY));
            if (!existingCookieAttr) {
                writeCookie(ATTR_KEY, JSON.stringify(sessionAttr), DAYS_30);
            }
        }

        function applyGoogleConsent(state) {
            window.dataLayer = window.dataLayer || [];
            function gtag() { window.dataLayer.push(arguments); }
            const analyticsVal = state && state.analytics ? 'granted' : 'denied';
            const marketingVal = state && state.marketing ? 'granted' : 'denied';
            gtag('consent', 'update', {
                analytics_storage: analyticsVal,
                ad_storage: marketingVal,
                ad_user_data: marketingVal,
                ad_personalization: marketingVal
            });
        }

        function commitConsent(state) {
            const level = (state.analytics && state.marketing)
                ? 'all'
                : (state.analytics ? 'analytics' : 'essential');
            const payload = { essential: true, analytics: !!state.analytics, marketing: !!state.marketing, level: level, updated_at: new Date().toISOString() };
            const json = JSON.stringify(payload);
            writeCookie(CONSENT_KEY, json, 180 * 24 * 60 * 60);
            try { localStorage.setItem(CONSENT_KEY, json); } catch (e) { }

            persistFirstTouchIfAllowed(payload);
            applyGoogleConsent(payload);
            document.getElementById('hvm-cookie-banner')?.classList.add('hidden');
            closeHvmCookieModal();
            window.dispatchEvent(new CustomEvent('hvm-cookie-consent-updated', { detail: payload }));
        }

        window.HvmCookies = {
            getConsent: getConsentState,
            acceptAll: function () {
                commitConsent({ analytics: true, marketing: true });
            },
            rejectOptional: function () {
                commitConsent({ analytics: false, marketing: false });
            },
            saveCustom: function () {
                const analytics = !!document.getElementById('hvm-consent-analytics')?.checked;
                const marketing = !!document.getElementById('hvm-consent-marketing')?.checked;
                commitConsent({ analytics: analytics, marketing: marketing });
            }
        };

        window.openHvmCookieSettings = function () {
            const st = getConsentState();
            const aBox = document.getElementById('hvm-consent-analytics');
            const mBox = document.getElementById('hvm-consent-marketing');
            if (aBox) aBox.checked = st ? !!st.analytics : true;
            if (mBox) mBox.checked = st ? !!st.marketing : true;
            const modal = document.getElementById('hvm-cookie-modal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        };

        window.closeHvmCookieModal = function () {
            const modal = document.getElementById('hvm-cookie-modal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        };

        window.getHvmLeadAttribution = function () {
            const st = getConsentState();
            const cookieAttr = (st && st.analytics) ? readJsonSafe(readCookie(ATTR_KEY)) : null;
            const base = cookieAttr || sessionAttr || buildCurrentSnapshot();
            return {
                cookie_consent: st ? st.level : 'unset',
                first_landing_url: base.first_landing_url || window.location.href,
                referrer_url: base.referrer_url || document.referrer || '',
                utm_source: base.utm_source || '',
                utm_medium: base.utm_medium || '',
                utm_campaign: base.utm_campaign || '',
                first_visit_at: base.first_visit_at || ''
            };
        };

        document.addEventListener('DOMContentLoaded', function () {
            const st = getConsentState();
            if (st) {
                persistFirstTouchIfAllowed(st);
                applyGoogleConsent(st);
            } else {
                // Tampilkan banner halus setelah halaman stabil
                setTimeout(function () {
                    document.getElementById('hvm-cookie-banner')?.classList.remove('hidden');
                }, 900);
            }
        });
    })();
</script>