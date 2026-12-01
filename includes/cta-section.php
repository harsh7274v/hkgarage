<!-- Contact & CTA Section (Modern White + macOS Glassmorphic Architecture) -->
<section id="contatti" class="relative bg-white py-20 lg:py-28 overflow-hidden text-ink">

  <!-- Subtle Ambient Mesh behind Glass Info Cards -->
  <div class="absolute inset-0 pointer-events-none select-none overflow-hidden z-0">
    <div class="absolute top-10 right-1/4 w-[460px] h-[460px] rounded-full bg-brand/10 blur-[120px]"></div>
    <div class="absolute bottom-0 left-1/5 w-[420px] h-[420px] rounded-full bg-sky-400/10 blur-[120px]"></div>
  </div>

  <div class="max-w-7xl mx-auto px-5 lg:px-8 relative z-10">

    <!-- Top CTA Header -->
    <div class="grid lg:grid-cols-12 gap-10 items-center mb-14 lg:mb-16">
      <div class="lg:col-span-7">
        <div class="inline-flex items-center gap-2.5 mb-4">
          <span class="relative flex h-2.5 w-2.5">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
          </span>
          <span class="text-xs font-extrabold text-brand tracking-[0.22em] uppercase font-display">PRONTO A PARTIRE?</span>
        </div>
        <h2 class="font-display font-black text-ink text-4xl sm:text-5xl lg:text-6xl leading-[0.98] tracking-tight mb-4">
          Prenota il tuo intervento <span class="text-brand">oggi</span>
        </h2>
        <p class="text-ink text-base sm:text-lg leading-relaxed max-w-xl font-normal">
          Preventivo gratuito, garanzia 12 mesi. Ti ricontattiamo entro 24 ore per confermare l'appuntamento.
        </p>
      </div>

      <div class="lg:col-span-5 flex flex-col sm:flex-row gap-4 lg:justify-end">
        <button onclick="openBookingModal()" class="mp-magnetic h-14 px-8 rounded-full bg-brand hover:bg-brand-dark text-white font-bold text-base shadow-xl shadow-brand/25 transition-all hover:scale-105 active:scale-95 flex items-center justify-center gap-2.5 cursor-pointer">
          <i class="fa-solid fa-calendar-check text-sm"></i>
          <span>Prenota adesso</span>
        </button>
        <a href="tel:+393202819584" class="mp-magnetic h-14 px-8 rounded-full bg-white/75 backdrop-blur-xl border border-white/90 ring-1 ring-black/10 hover:bg-white text-ink font-bold text-base shadow-[0_10px_30px_-10px_rgba(0,0,0,0.08),inset_0_1px_1px_rgba(255,255,255,0.95)] inline-flex items-center justify-center gap-2.5 transition-all hover:scale-105">
          <i class="fa-solid fa-phone text-sm text-brand"></i>
          <span>Chiamaci</span>
        </a>
      </div>
    </div>

    <!-- 4 macOS Glassmorphic Contact Cards -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">

      <!-- Address -->
      <div class="macos-glass-card mp-spotlight p-6 rounded-3xl flex flex-col justify-between">
        <div>
          <div class="w-11 h-11 rounded-2xl flex items-center justify-center text-base mb-5" style="background: linear-gradient(135deg, rgba(230,57,70,0.16) 0%, rgba(255,255,255,0.95) 100%); box-shadow: 0 6px 16px -4px rgba(0,0,0,0.08), inset 0 1px 1px rgba(255,255,255,0.9); border: 1px solid rgba(230,57,70,0.3); color: #E63946;">
            <i class="fa-solid fa-location-dot"></i>
          </div>
          <div class="text-[11px] font-black text-ink tracking-[0.18em] uppercase mb-1.5 font-display">INDIRIZZO</div>
          <div class="text-ink font-bold text-sm leading-relaxed">
            Via dei Livelli di Sopra, 3A<br>24060 Villa Landri (BG)
          </div>
        </div>
      </div>

      <!-- Phone & WhatsApp -->
      <div class="macos-glass-card mp-spotlight p-6 rounded-3xl flex flex-col justify-between">
        <div>
          <div class="w-11 h-11 rounded-2xl flex items-center justify-center text-base mb-5" style="background: linear-gradient(135deg, rgba(16,185,129,0.16) 0%, rgba(255,255,255,0.95) 100%); box-shadow: 0 6px 16px -4px rgba(0,0,0,0.08), inset 0 1px 1px rgba(255,255,255,0.9); border: 1px solid rgba(16,185,129,0.3); color: #10B981;">
            <i class="fa-solid fa-phone"></i>
          </div>
          <div class="text-[11px] font-black text-ink tracking-[0.18em] uppercase mb-1.5 font-display">TELEFONO &amp; WHATSAPP</div>
          <div class="flex flex-col gap-2">
            <a href="tel:+393202819584" class="text-ink font-bold text-sm hover:text-brand transition-colors">320 281 9584</a>
            <a href="https://wa.me/393202819584" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 hover:text-emerald-700 transition-colors">
              <i class="fa-brands fa-whatsapp text-sm"></i> Chat su WhatsApp
            </a>
          </div>
        </div>
      </div>

      <!-- Email -->
      <div class="macos-glass-card mp-spotlight p-6 rounded-3xl flex flex-col justify-between">
        <div>
          <div class="w-11 h-11 rounded-2xl flex items-center justify-center text-base mb-5" style="background: linear-gradient(135deg, rgba(14,165,233,0.16) 0%, rgba(255,255,255,0.95) 100%); box-shadow: 0 6px 16px -4px rgba(0,0,0,0.08), inset 0 1px 1px rgba(255,255,255,0.9); border: 1px solid rgba(14,165,233,0.3); color: #0EA5E9;">
            <i class="fa-solid fa-envelope"></i>
          </div>
          <div class="text-[11px] font-black text-ink tracking-[0.18em] uppercase mb-1.5 font-display">EMAIL</div>
          <a href="mailto:hkgarage24@gmail.com" class="text-ink font-bold text-sm hover:text-brand transition-colors break-all">hkgarage24@gmail.com</a>
        </div>
      </div>

      <!-- Opening Hours -->
      <div class="macos-glass-card mp-spotlight p-6 rounded-3xl flex flex-col justify-between">
        <div>
          <div class="w-11 h-11 rounded-2xl flex items-center justify-center text-base mb-5" style="background: linear-gradient(135deg, rgba(245,158,11,0.16) 0%, rgba(255,255,255,0.95) 100%); box-shadow: 0 6px 16px -4px rgba(0,0,0,0.08), inset 0 1px 1px rgba(255,255,255,0.9); border: 1px solid rgba(245,158,11,0.3); color: #F59E0B;">
            <i class="fa-solid fa-clock"></i>
          </div>
          <div class="text-[11px] font-black text-ink tracking-[0.18em] uppercase mb-2 font-display">ORARI APERTURA</div>
          <div class="text-xs text-ink leading-relaxed space-y-1 font-medium">
            <div><strong class="text-ink">Lun - Ven:</strong> 08:00 - 12:30 / 14:00 - 19:00</div>
            <div><strong class="text-ink">Sabato:</strong> 08:00 - 12:00 <span class="text-ink text-[10px]">(su appuntamento)</span></div>
            <div><strong class="text-brand font-bold">Domenica:</strong> Chiuso</div>
          </div>
        </div>
      </div>

    </div>

  </div>
</section>
