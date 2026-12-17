import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

Alpine.plugin(collapse);
window.Alpine = Alpine;

// Apply theme immediately before Alpine starts (avoid FOUC; default light)
const applyTheme = () => {
    const stored = localStorage.getItem('hvm-theme');
    if (stored === 'dark') {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
};

// Run immediately
applyTheme();

// Expose toggle globally - called via onclick="toggleTheme()"
window.toggleTheme = () => {
    const isDark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('hvm-theme', isDark ? 'dark' : 'light');
};

/* =========================================================
   COOKIE CONSENT + FIRST-TOUCH ATTRIBUTION (Externalized)
   ========================================================= */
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

    let sessionAttr = readJsonSafe(sessionStorage.getItem(ATTR_KEY));
    if (!sessionAttr) {
        sessionAttr = buildCurrentSnapshot();
        try { sessionStorage.setItem(ATTR_KEY, JSON.stringify(sessionAttr)); } catch (e) {}
    } else {
        const snap = buildCurrentSnapshot();
        if (!sessionAttr.utm_source && snap.utm_source) {
            sessionAttr.utm_source = snap.utm_source;
            sessionAttr.utm_medium = snap.utm_medium;
            sessionAttr.utm_campaign = snap.utm_campaign;
            sessionAttr.first_landing_url = snap.first_landing_url;
            try { sessionStorage.setItem(ATTR_KEY, JSON.stringify(sessionAttr)); } catch (e) {}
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
        try { localStorage.setItem(CONSENT_KEY, json); } catch (e) {}

        persistFirstTouchIfAllowed(payload);
        applyGoogleConsent(payload);
        document.getElementById('hvm-cookie-banner')?.classList.add('hidden');
        window.closeHvmCookieModal();
        window.dispatchEvent(new CustomEvent('hvm-cookie-consent-updated', { detail: payload }));
    }

    window.HvmCookies = {
        getConsent: getConsentState,
        acceptAll: () => commitConsent({ analytics: true, marketing: true }),
        rejectOptional: () => commitConsent({ analytics: false, marketing: false }),
        saveCustom: () => {
            const analytics = !!document.getElementById('hvm-consent-analytics')?.checked;
            const marketing = !!document.getElementById('hvm-consent-marketing')?.checked;
            commitConsent({ analytics, marketing });
        }
    };

    window.openHvmCookieSettings = () => {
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

    window.closeHvmCookieModal = () => {
        const modal = document.getElementById('hvm-cookie-modal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    };

    window.getHvmLeadAttribution = () => {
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

    const initCookieUi = () => {
        const st = getConsentState();
        if (st) {
            persistFirstTouchIfAllowed(st);
            applyGoogleConsent(st);
        } else {
            setTimeout(() => {
                document.getElementById('hvm-cookie-banner')?.classList.remove('hidden');
            }, 900);
        }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initCookieUi);
    } else {
        initCookieUi();
    }
})();

/* =========================================================
   CSRF, VISITOR TRACKING & WHATSAPP CTA HANDLER
   ========================================================= */
window.__hvmCsrfToken = null;
window.getHvmCsrfToken = async function () {
    if (window.__hvmCsrfToken) return window.__hvmCsrfToken;
    const meta = document.querySelector('meta[name="csrf-token"]');
    if (meta && meta.content) {
        window.__hvmCsrfToken = meta.content;
        return window.__hvmCsrfToken;
    }
    try {
        const res = await fetch('/csrf-token', { credentials: 'same-origin' });
        if (res.ok) {
            const data = await res.json();
            window.__hvmCsrfToken = data.token || '';
        }
    } catch (e) {}
    return window.__hvmCsrfToken || '';
};

window.trackWaClick = async function (source) {
    try {
        const attr = window.getHvmLeadAttribution ? window.getHvmLeadAttribution() : {};
        const token = await window.getHvmCsrfToken();
        await fetch('/track/wa-click', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({
                page_url: window.location.href,
                page_title: document.title,
                source: source || 'unknown',
                first_landing_url: attr.first_landing_url || '',
                referrer_url: attr.referrer_url || document.referrer || '',
                utm_source: attr.utm_source || '',
                utm_medium: attr.utm_medium || '',
                utm_campaign: attr.utm_campaign || '',
                cookie_consent: attr.cookie_consent || 'unset'
            })
        });
    } catch (e) {}
};

window.toggleWaPanel = function () {
    const panel = document.getElementById('hvm-wa-panel');
    const label = document.getElementById('wa-btn-label');
    if (!panel || !label) return;
    const isOpen = panel.classList.contains('open');
    panel.classList.toggle('open', !isOpen);
    label.textContent = isOpen ? 'Konsultasi Gratis' : 'Tutup';
};

document.addEventListener('click', function (e) {
    const widget = document.getElementById('hvm-wa-widget');
    if (widget && !widget.contains(e.target)) {
        document.getElementById('hvm-wa-panel')?.classList.remove('open');
        const lbl = document.getElementById('wa-btn-label');
        if (lbl) lbl.textContent = 'Konsultasi Gratis';
    }

    const triggerEl = e.target.closest('[data-wa-url], a');
    if (!triggerEl) return;

    const url = triggerEl.getAttribute('data-wa-url') || triggerEl.getAttribute('href') || '';
    const isWaUrl = /^https:\/\/wa\.me\//i.test(url);
    if (!isWaUrl && !triggerEl.hasAttribute('data-wa-url')) return;

    if (triggerEl.hasAttribute('data-direct-wa')) {
        if (triggerEl.hasAttribute('data-wa-url')) {
            e.preventDefault();
            window.open(url, '_blank', 'noopener,noreferrer');
        }
        return;
    }

    if (/^https:\/\/wa\.me\/\d+/i.test(url)) {
        e.preventDefault();
        let msg = '';
        try {
            msg = new URL(url).searchParams.get('text') || '';
        } catch (err) {}
        if (typeof window.triggerLeadPopup === 'function') {
            window.triggerLeadPopup(msg);
        } else {
            window.open(url, '_blank', 'noopener,noreferrer');
        }
    }
});

(function () {
    let visitorSent = false;
    async function sendTrackingData() {
        try {
            const attr = window.getHvmLeadAttribution ? window.getHvmLeadAttribution() : {};
            const params = new URLSearchParams(window.location.search);
            const token = await window.getHvmCsrfToken();
            await fetch('/track/visitor', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({
                    page_url: window.location.href,
                    page_title: document.title,
                    referer: document.referrer || attr.referrer_url || '',
                    utm_source: params.get('utm_source') || params.get('ref') || attr.utm_source || '',
                    utm_medium: params.get('utm_medium') || attr.utm_medium || '',
                    utm_campaign: params.get('utm_campaign') || attr.utm_campaign || '',
                    cookie_consent: attr.cookie_consent || 'unset'
                })
            });
        } catch (e) {}
    }

    function triggerVisitorTrack() {
        if (visitorSent) return;
        visitorSent = true;
        ['scroll', 'mousemove', 'touchstart', 'click', 'keydown'].forEach(ev => {
            window.removeEventListener(ev, triggerVisitorTrack, { passive: true });
        });
        if (typeof window.requestIdleCallback === 'function') {
            window.requestIdleCallback(sendTrackingData, { timeout: 2000 });
        } else {
            sendTrackingData();
        }
    }

    const bindVisitor = () => {
        ['scroll', 'mousemove', 'touchstart', 'click', 'keydown'].forEach(ev => {
            window.addEventListener(ev, triggerVisitorTrack, { passive: true, once: true });
        });
        setTimeout(triggerVisitorTrack, 1800);
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bindVisitor);
    } else {
        bindVisitor();
    }
})();

Alpine.start();
