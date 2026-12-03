<!-- Contact & CTA Section (Light Mode, Matching Footer Design) -->
<section id="contatti" class="relative bg-white py-20 lg:py-28 overflow-hidden text-ink">
  
  <!-- Subtle Ambient Brand Glow -->
  <div class="absolute inset-0 pointer-events-none select-none overflow-hidden z-0 bg-[radial-gradient(ellipse_at_60%_45%,rgba(230,57,70,0.04),transparent_60%)]"></div>

  <div class="max-w-7xl mx-auto px-5 lg:px-8 relative z-10">
    
    <!-- CTA Content -->
    <div class="grid lg:grid-cols-2 gap-10 items-center mb-16 lg:mb-20" data-speed="0.95" data-lag="0.12">
      <div>
        <div class="inline-flex items-center gap-2 mb-4">
          <span class="w-2 h-2 rounded-full bg-brand animate-pulse"></span>
          <span class="text-xs font-black text-ink/70 tracking-[0.2em] uppercase font-display">PRONTO A PARTIRE?</span>
        </div>
        <h2 class="font-display font-black text-ink text-4xl lg:text-6xl leading-[1] tracking-tight mb-4">
          Prenota il tuo<br />
          intervento <span class="text-brand">oggi</span>
        </h2>
        <p class="text-ink/70 text-base leading-relaxed max-w-md font-normal">
          Preventivo gratuito, garanzia 12 mesi. Ti ricontattiamo entro 24 ore per confermare l'appuntamento.
        </p>
      </div>
      <div class="flex flex-col sm:flex-row gap-4 lg:justify-end">
        <button onclick="openBookingModal()" class="h-12 sm:h-14 px-7 sm:px-8 rounded-full bg-brand hover:bg-brand-dark text-white font-bold text-sm sm:text-base shadow-lg shadow-brand/25 transition-all hover:scale-105 active:scale-95 flex items-center justify-center gap-2 cursor-pointer">
          <i class="fa-solid fa-calendar-check text-sm"></i>
          <span>Prenota adesso</span>
        </button>
        <a href="tel:+393202819584" class="h-12 sm:h-14 px-7 sm:px-8 rounded-full bg-white hover:bg-ink/5 border border-ink/15 text-ink font-bold text-sm sm:text-base shadow-sm inline-flex items-center justify-center gap-2 transition-all hover:scale-105">
          <i class="fa-solid fa-phone text-sm text-brand"></i>
          <span>Chiamaci</span>
        </a>
      </div>
    </div>

    <!-- Info Details (Minimal Borderless 4-Column Strip) -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8 pt-6">
      
      <!-- Address -->
      <div data-lag="0.08">
        <div class="w-10 h-10 rounded-xl bg-neutral-50 border border-ink/10 text-brand flex items-center justify-center mb-4 text-base">
          <i class="fa-solid fa-location-dot"></i>
        </div>
        <div class="text-[11px] font-black text-ink tracking-[0.15em] uppercase mb-1.5 font-display">INDIRIZZO</div>
        <div class="text-ink font-bold text-sm leading-relaxed">
          Via dei Livelli di Sopra, 3A<br>24060 Villa Landri (BG)
        </div>
      </div>

      <!-- Phone & WhatsApp -->
      <div data-lag="0.14">
        <div class="w-10 h-10 rounded-xl bg-neutral-50 border border-ink/10 text-brand flex items-center justify-center mb-4 text-base">
          <i class="fa-solid fa-phone"></i>
        </div>
        <div class="text-[11px] font-black text-ink tracking-[0.15em] uppercase mb-1.5 font-display">TELEFONO &amp; WHATSAPP</div>
        <div class="flex flex-col gap-2 mt-1">
          <div>
            <a href="tel:+393202819584" class="text-ink font-bold text-sm hover:text-brand transition-colors">320 281 9584</a>
          </div>
          <div>
            <a href="https://wa.me/393202819584" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-xs font-bold text-ink/70 hover:text-brand transition-colors">
              <i class="fa-brands fa-whatsapp text-sm text-brand"></i> Chat su WhatsApp
            </a>
          </div>
        </div>
      </div>

      <!-- Email -->
      <div data-lag="0.20">
        <div class="w-10 h-10 rounded-xl bg-neutral-50 border border-ink/10 text-brand flex items-center justify-center mb-4 text-base">
          <i class="fa-solid fa-envelope"></i>
        </div>
        <div class="text-[11px] font-black text-ink tracking-[0.15em] uppercase mb-1.5 font-display">EMAIL</div>
        <a href="mailto:hkgarage24@gmail.com" class="text-ink font-bold text-sm hover:text-brand transition-colors">hkgarage24@gmail.com</a>
      </div>

      <!-- Opening Hours -->
      <div data-lag="0.26">
        <div class="w-10 h-10 rounded-xl bg-neutral-50 border border-ink/10 text-brand flex items-center justify-center mb-4 text-base">
          <i class="fa-solid fa-clock"></i>
        </div>
        <div class="text-[11px] font-black text-ink tracking-[0.15em] uppercase mb-1.5 font-display">ORARI APERTURA</div>
        <div class="text-xs text-ink/75 leading-relaxed space-y-1 font-medium">
          <div><strong class="text-ink">Lun - Ven:</strong> 08:00 - 12:30 / 14:00 - 19:00</div>
          <div><strong class="text-ink">Sabato:</strong> 08:00 - 12:00 <span class="text-ink/60 text-[11px]">(su appuntamento)</span></div>
          <div><strong class="text-brand font-bold">Domenica:</strong> Chiuso</div>
        </div>
      </div>

    </div>

  </div>
</section>
