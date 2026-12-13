{{-- Pop-up form untuk Leads WA --}}
<div x-data="leadPopup()" 
     x-show="isOpen" 
     class="fixed inset-0 flex items-center justify-center p-4 sm:p-6"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 backdrop-blur-none"
     x-transition:enter-end="opacity-100 backdrop-blur-sm"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 backdrop-blur-sm"
     x-transition:leave-end="opacity-0 backdrop-blur-none"
     style="display: none; background: rgba(0, 0, 0, 0.6); z-index: 99999;">

    <div class="bg-white dark:bg-[#0d1f15] rounded-3xl w-full max-w-md shadow-2xl overflow-hidden relative border border-gray-100 dark:border-white/10"
         @click.away="closePopup()"
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="opacity-0 translate-y-8 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-8 scale-95">

        {{-- Header Modal --}}
        <div class="relative bg-gradient-to-br from-[#009b4b] to-[#7de71e] dark:from-[#053d33] dark:to-[#075749] p-6 text-center">
            <button @click="closePopup()" type="button" class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center rounded-full bg-white/20 hover:bg-white/30 text-white transition-colors" aria-label="Tutup">
                <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="w-16 h-16 mx-auto bg-white/20 dark:bg-white/10 rounded-2xl flex items-center justify-center mb-3 backdrop-blur-md border border-white/25 dark:border-white/20">
                <svg class="w-8 h-8 text-white dark:text-[#9acb03]" aria-hidden="true" fill="currentColor"><use href="#icon-whatsapp"/></svg>
            </div>
            <h3 class="text-xl font-bold text-white mb-1">Mulai Konsultasi</h3>
            <p class="text-white/90 dark:text-white/60 text-sm font-light">Isi form singkat ini untuk terhubung dengan spesialis kami di WhatsApp.</p>
        </div>

        {{-- Form Body --}}
        <div class="p-6">
            <form id="lead-popup-form" @submit.prevent="submitForm" class="space-y-4">
                <div>
                    <label for="lead-popup-name" class="block text-xs font-semibold text-black dark:text-gray-400 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input id="lead-popup-name" name="name" type="text" autocomplete="name" x-model="formData.name" required placeholder="Budi Santoso" 
                           class="w-full bg-gray-50 dark:bg-[#061009] border border-gray-200 dark:border-white/10 rounded-xl px-4 py-3 text-sm text-black dark:text-white focus:outline-none focus:border-[#009b4b] dark:focus:border-[#9acb03] focus:ring-1 focus:ring-[#009b4b] dark:focus:ring-[#9acb03] transition-all">
                </div>
                
                <div>
                    <label for="lead-popup-phone" class="block text-xs font-semibold text-black dark:text-gray-400 mb-1">No. Telepon / WhatsApp <span class="text-red-500">*</span></label>
                    <input id="lead-popup-phone" name="phone" type="tel" autocomplete="tel" x-model="formData.phone" required placeholder="081234567890" 
                           class="w-full bg-gray-50 dark:bg-[#061009] border border-gray-200 dark:border-white/10 rounded-xl px-4 py-3 text-sm text-black dark:text-white focus:outline-none focus:border-[#009b4b] dark:focus:border-[#9acb03] focus:ring-1 focus:ring-[#009b4b] dark:focus:ring-[#9acb03] transition-all">
                </div>

                <div>
                    <label for="lead-popup-company" class="block text-xs font-semibold text-black dark:text-gray-400 mb-1">Nama Perusahaan/Bisnis <span class="text-red-500">*</span></label>
                    <input id="lead-popup-company" name="company" type="text" autocomplete="organization" x-model="formData.company" required placeholder="PT Maju Bersama" 
                           class="w-full bg-gray-50 dark:bg-[#061009] border border-gray-200 dark:border-white/10 rounded-xl px-4 py-3 text-sm text-black dark:text-white focus:outline-none focus:border-[#009b4b] dark:focus:border-[#9acb03] focus:ring-1 focus:ring-[#009b4b] dark:focus:ring-[#9acb03] transition-all">
                </div>

                <div>
                    <label for="lead-popup-needs" class="block text-xs font-semibold text-black dark:text-gray-400 mb-1">Kebutuhan Layanan <span class="text-red-500">*</span></label>
                    <textarea id="lead-popup-needs" name="needs" x-model="formData.needs" required placeholder="Saya butuh jasa pembuatan website untuk bisnis saya..." rows="2"
                              class="w-full bg-gray-50 dark:bg-[#061009] border border-gray-200 dark:border-white/10 rounded-xl px-4 py-3 text-sm text-black dark:text-white focus:outline-none focus:border-[#009b4b] dark:focus:border-[#9acb03] focus:ring-1 focus:ring-[#009b4b] dark:focus:ring-[#9acb03] transition-all resize-none"></textarea>
                </div>

                <div x-show="error" style="display: none;" class="bg-red-50 dark:bg-red-500/10 text-black dark:text-red-400 p-3 rounded-lg text-sm mb-4" x-text="errorMsg"></div>

                <button type="submit" :disabled="isLoading" 
                        class="w-full mt-2 flex items-center justify-center gap-2 font-bold px-6 py-4 rounded-xl text-white transition-all shadow-lg hover:shadow-xl disabled:opacity-70 disabled:cursor-not-allowed bg-gradient-to-br from-[#009b4b] to-[#7de71e]">
                    <span x-show="!isLoading">Lanjut ke WhatsApp</span>
                    <svg x-show="!isLoading" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    
                    {{-- Spinner --}}
                    <svg x-show="isLoading" style="display: none;" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span x-show="isLoading" style="display: none;">Memproses...</span>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('leadPopup', () => ({
            isOpen: false,
            isLoading: false,
            error: false,
            errorMsg: '',
            formData: {
                name: '',
                phone: '',
                company: '',
                needs: '',
                source_url: window.location.href
            },

            init() {
                // Listen for custom event to open popup
                window.addEventListener('open-lead-popup', (e) => {
                    if(e.detail && e.detail.needs) {
                        this.formData.needs = e.detail.needs;
                    }
                    this.isOpen = true;
                });
            },

            closePopup() {
                this.isOpen = false;
                this.error = false;
            },

            async submitForm() {
                this.isLoading = true;
                this.error = false;

                try {
                    const attr = window.getHvmLeadAttribution ? window.getHvmLeadAttribution() : {};
                    const csrfToken = window.getHvmCsrfToken ? await window.getHvmCsrfToken() : '';
                    const payload = Object.assign({}, this.formData, {
                        source_url: window.location.href,
                        page_url: window.location.href,
                        cookie_consent: attr.cookie_consent || 'unset',
                        first_landing_url: attr.first_landing_url || '',
                        referrer_url: attr.referrer_url || '',
                        utm_source: attr.utm_source || '',
                        utm_medium: attr.utm_medium || '',
                        utm_campaign: attr.utm_campaign || '',
                        first_visit_at: attr.first_visit_at || ''
                    });
                    const response = await fetch('{{ route("track.lead") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });
                    const data = await response.json();
                    this.isLoading = false;
                    if (data.status === 'success') {
                        try { sessionStorage.setItem('hvm_lead_submitted', '1'); } catch (e) {}
                        this.closePopup();
                        window.open(data.redirect_url, '_blank');
                    } else {
                        this.error = true;
                        if (data.errors) {
                            const firstErr = Object.values(data.errors).flat()[0];
                            this.errorMsg = firstErr || data.message || 'Mohon lengkapi seluruh data yang wajib diisi.';
                        } else {
                            this.errorMsg = data.message || 'Terjadi kesalahan, silakan coba lagi.';
                        }
                    }
                } catch (error) {
                    this.isLoading = false;
                    this.error = true;
                    this.errorMsg = 'Terjadi kesalahan koneksi. Silakan coba lagi.';
                }
            }
        }));
    });

    // Helper to trigger Lead CRM Popup
    function triggerLeadPopup(needsText) {
        window.dispatchEvent(new CustomEvent('open-lead-popup', { detail: { needs: needsText } }));
    }

    // Intercept clicks on wa.me links with a target phone (keeps crawlable https://wa.me/... URLs, opens Lead Popup on click)
    document.addEventListener('click', function(e) {
        const link = e.target.closest('a');
        if (!link) return;
        const href = link.getAttribute('href') || '';
        if (link.hasAttribute('data-direct-wa')) return;

        if (/^https:\/\/wa\.me\/\d+/i.test(href)) {
            e.preventDefault();
            let msg = '';
            try {
                msg = new URL(href).searchParams.get('text') || '';
            } catch (err) {}
            triggerLeadPopup(msg);
        }
    });
</script>
