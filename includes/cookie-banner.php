<!-- Floating macOS Glassmorphic Cookie & Cache Consent Bar (GDPR & Italian Garante Privacy Compliant) -->
<div
  id="hkCookieBanner"
  class="fixed bottom-3 left-3 right-3 sm:bottom-4 sm:left-4 sm:right-4 max-w-5xl mx-auto z-[150] bg-white/88 backdrop-blur-2xl rounded-2xl sm:rounded-3xl border border-white/90 ring-1 ring-black/10 shadow-[0_20px_50px_-12px_rgba(0,0,0,0.20),inset_0_1px_1px_rgba(255,255,255,0.95)] hidden animate-fade-in"
  role="region"
  aria-label="Informativa Cookie e Consenso"
>
  <div class="px-5 sm:px-6 py-3.5 sm:py-4 flex flex-col md:flex-row items-start md:items-center justify-between gap-3 md:gap-6">
    
    <!-- Text Content (Slim & Compact) -->
    <div class="flex-1 text-ink text-xs sm:text-[13px] leading-snug font-normal">
      <span class="inline-flex items-center gap-1.5 font-display font-black text-xs uppercase tracking-wider text-brand mr-2">
        <i class="fa-solid fa-cookie-bite"></i>
        <span>COOKIE &amp; CACHE:</span>
      </span>
      Utilizziamo cookie tecnici essenziali e archiviazione locale (cache temporanea 5 min per verificare la disponibilità degli appuntamenti) per offrirti un servizio rapido ed efficiente. 
      <a href="privacy.php" class="text-brand font-bold underline hover:text-brand-dark ml-1 whitespace-nowrap">Leggi l'Informativa</a>
    </div>

    <!-- Buttons Row (Compact & Inline) -->
    <div class="flex items-center gap-2 w-full md:w-auto flex-shrink-0 justify-end">
      <button
        type="button"
        onclick="acceptAllCookies()"
        class="flex-1 md:flex-none h-9 px-5 rounded-full bg-brand hover:bg-brand-dark text-white font-bold text-xs shadow-sm transition-all hover:scale-105 active:scale-95 flex items-center justify-center gap-1.5 cursor-pointer whitespace-nowrap"
      >
        <i class="fa-solid fa-check text-[11px]"></i>
        <span>Accetta tutti</span>
      </button>

      <button
        type="button"
        onclick="rejectNonEssentialCookies()"
        class="flex-1 md:flex-none h-9 px-4 rounded-full bg-black/5 hover:bg-black/10 text-ink border border-black/20 font-bold text-xs transition-colors flex items-center justify-center gap-1.5 cursor-pointer whitespace-nowrap"
      >
        <i class="fa-solid fa-xmark text-[11px]"></i>
        <span>Rifiuta</span>
      </button>
    </div>

  </div>
</div>

<script>
  // Cookie & LocalStorage Consent Management Logic (Italian Garante Privacy Guidelines)
  const HK_COOKIE_CONSENT_KEY = 'hk_cookie_consent';
  const HK_COOKIE_CONSENT_EXPIRY_DAYS = 180; // 6 months per Garante Privacy

  function getCookieConsent() {
    try {
      const local = localStorage.getItem(HK_COOKIE_CONSENT_KEY);
      if (local) return local;
    } catch (e) {}

    const name = HK_COOKIE_CONSENT_KEY + "=";
    const decoded = decodeURIComponent(document.cookie);
    const ca = decoded.split(';');
    for (let i = 0; i < ca.length; i++) {
      let c = ca[i].trim();
      if (c.indexOf(name) === 0) {
        return c.substring(name.length, c.length);
      }
    }
    return null;
  }

  function setConsentValue(value) {
    const d = new Date();
    d.setTime(d.getTime() + (HK_COOKIE_CONSENT_EXPIRY_DAYS * 24 * 60 * 60 * 1000));
    const expires = "expires=" + d.toUTCString();
    document.cookie = `${HK_COOKIE_CONSENT_KEY}=${value}; ${expires}; path=/; SameSite=Lax`;

    try {
      localStorage.setItem(HK_COOKIE_CONSENT_KEY, value);
    } catch (e) {}
  }

  function acceptAllCookies() {
    setConsentValue('accepted');
    hideCookieBanner();
    updateConsentStatusUI('accepted');
  }

  function rejectNonEssentialCookies() {
    setConsentValue('rejected');
    // Clear non-essential storage / slots cache if any
    try {
      const keys = Object.keys(localStorage);
      keys.forEach(k => {
        if (k.startsWith('hk_slots_')) {
          localStorage.removeItem(k);
        }
      });
    } catch (e) {}

    hideCookieBanner();
    updateConsentStatusUI('rejected');
  }

  function openCookieBanner() {
    const banner = document.getElementById('hkCookieBanner');
    if (banner) {
      banner.classList.remove('hidden');
    }
  }

  function hideCookieBanner() {
    const banner = document.getElementById('hkCookieBanner');
    if (banner) {
      banner.classList.add('hidden');
    }
  }

  function updateConsentStatusUI(status) {
    const statusText = document.getElementById('currentConsentStatus');
    if (statusText) {
      if (status === 'accepted') {
        statusText.innerHTML = '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold text-xs"><i class="fa-solid fa-circle-check"></i> Tutti i cookie e cache abilitati</span>';
      } else if (status === 'rejected') {
        statusText.innerHTML = '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100 text-amber-800 font-bold text-xs"><i class="fa-solid fa-shield-halved"></i> Solo cookie tecnici essenziali</span>';
      } else {
        statusText.innerHTML = '<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-200 text-slate-800 font-bold text-xs"><i class="fa-solid fa-clock"></i> In attesa di scelta</span>';
      }
    }
  }

  // Check consent status on initial page load
  document.addEventListener('DOMContentLoaded', () => {
    const consent = getCookieConsent();
    if (!consent) {
      // Delay slightly for smooth page entrance
      setTimeout(() => {
        openCookieBanner();
      }, 700);
    }
    updateConsentStatusUI(consent);
  });
</script>
