<!-- Contact & CTA Section (Cinematic Visual Background, No Box Border) -->
<section id="contatti" class="relative bg-metallic-dark py-20 lg:py-28 overflow-hidden text-white">
  
  <!-- High-Impact Car & Road Cinematic Visual Background with Corner & Edge Fades -->
  <div class="absolute inset-0 pointer-events-none select-none overflow-hidden z-0">
    <!-- Full-Width Car on Open Road Image (Masked to fade smoothly at all corners and edges) -->
    <img
      src="https://images.unsplash.com/photo-1502877338535-766e1452684a?crop=entropy&cs=srgb&fm=jpg&w=1920&q=85"
      alt="Car on the road"
      class="absolute inset-0 w-full h-full object-cover object-[center_60%] opacity-90"
      style="-webkit-mask-image: radial-gradient(ellipse 82% 72% at 55% 45%, rgba(0,0,0,1) 25%, rgba(0,0,0,0.85) 50%, rgba(0,0,0,0.25) 75%, transparent 100%); mask-image: radial-gradient(ellipse 82% 72% at 55% 45%, rgba(0,0,0,1) 25%, rgba(0,0,0,0.85) 50%, rgba(0,0,0,0.25) 75%, transparent 100%);"
    />

    <!-- Left-to-Right Ambient Fade -->
    <div class="absolute inset-0 bg-gradient-to-r from-[#070708] via-[#070708]/30 to-[#070708]/80 pointer-events-none"></div>

    <!-- Top & Bottom Edge Soft Fade -->
    <div class="absolute inset-0 bg-gradient-to-b from-[#070708] via-transparent to-[#070708] pointer-events-none"></div>

    <!-- All-Corner Soft Vignette Fade -->
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,transparent_30%,rgba(7,7,8,0.5)_65%,#070708_95%)] pointer-events-none"></div>

    <!-- Delicate Tech Radial Grid Highlight -->
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_1px_1px,rgba(255,255,255,0.06)_1px,transparent_0)] [background-size:24px_24px] opacity-25"></div>
  </div>

  <div class="max-w-7xl mx-auto px-5 lg:px-8 relative z-10">
    
    <!-- CTA Content (Full-width cinematic, NO BOX, NO BORDER) -->
    <div class="grid lg:grid-cols-2 gap-10 items-center mb-16 lg:mb-20 reveal">
      <div>
        <div class="inline-flex items-center gap-2 mb-4 px-3 py-1 rounded-full bg-white/10 border border-white/15 backdrop-blur-sm">
          <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
          <span class="text-xs font-black text-white/90 tracking-[0.2em] uppercase font-display">PRONTO A PARTIRE?</span>
        </div>
        <h2 class="font-display font-black text-white text-4xl lg:text-6xl leading-[1] tracking-tight mb-4 drop-shadow-[0_2px_14px_rgba(0,0,0,0.8)]">
          Prenota il tuo intervento oggi.
        </h2>
        <p class="text-white/90 text-base leading-relaxed max-w-md font-medium drop-shadow-[0_1px_8px_rgba(0,0,0,0.8)]">
          Preventivo gratuito, garanzia 12 mesi. Ti ricontattiamo entro 24 ore per confermare l'appuntamento.
        </p>
      </div>
      <div class="flex flex-col sm:flex-row gap-4 lg:justify-end">
        <button onclick="openBookingModal()" class="h-14 px-8 rounded-full bg-white hover:bg-white/90 text-ink font-black text-base shadow-xl transition-all hover:scale-105 active:scale-95 flex items-center justify-center gap-2 cursor-pointer">
          <i class="fa-solid fa-calendar-check text-sm text-ink"></i>
          <span>Prenota adesso</span>
        </button>
        <a href="tel:+393202819584" class="h-14 px-8 rounded-full bg-white/10 hover:bg-white/20 border border-white/15 text-white font-bold text-base inline-flex items-center justify-center gap-2 transition-all hover:scale-105">
          <i class="fa-solid fa-phone text-sm"></i>
          <span>Chiamaci</span>
        </a>
      </div>
    </div>

    <!-- Info Details (Minimal Borderless Divided Strip on Dark Metallic Background) -->
    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 divide-y md:divide-y-0 md:divide-x divide-white/10 pt-10 border-t border-white/15">
      
      <!-- Address -->
      <div class="pt-4 md:pt-0 md:px-4 reveal delay-100">
        <div class="text-brand text-xl font-bold mb-2">
          <i class="fa-solid fa-location-dot"></i>
        </div>
        <div class="text-xs font-black text-white/40 tracking-wider uppercase mb-1 font-display">INDIRIZZO</div>
        <div class="text-white font-bold text-sm leading-relaxed">
          Via dei Livelli di Sopra, 3A<br>24060 Villa Landri (BG)
        </div>
      </div>

      <!-- Phone & WhatsApp -->
      <div class="pt-4 md:pt-0 md:px-4 reveal delay-200">
        <div class="text-brand text-xl font-bold mb-2">
          <i class="fa-solid fa-phone"></i>
        </div>
        <div class="text-xs font-black text-white/40 tracking-wider uppercase mb-1 font-display">TELEFONO & WHATSAPP</div>
        <div class="flex flex-col gap-3 mt-1">
          <div>
            <a href="tel:+393202819584" class="text-white font-bold text-sm hover:text-brand transition-colors">320 281 9584</a>
          </div>
          <div>
            <a href="https://wa.me/393202819584" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-400 hover:text-emerald-300 transition-colors">
              <i class="fa-brands fa-whatsapp text-sm"></i> Chat su WhatsApp
            </a>
          </div>
        </div>
      </div>

      <!-- Email -->
      <div class="pt-4 md:pt-0 md:px-4 reveal delay-300">
        <div class="text-brand text-xl font-bold mb-2">
          <i class="fa-solid fa-envelope"></i>
        </div>
        <div class="text-xs font-black text-white/40 tracking-wider uppercase mb-1 font-display">EMAIL</div>
        <a href="mailto:hkgarage24@gmail.com" class="text-white font-bold text-sm hover:text-brand transition-colors">hkgarage24@gmail.com</a>
      </div>

      <!-- Opening Hours -->
      <div class="pt-4 md:pt-0 md:px-4 reveal delay-400">
        <div class="text-brand text-xl font-bold mb-2">
          <i class="fa-solid fa-clock"></i>
        </div>
        <div class="text-xs font-black text-white/40 tracking-wider uppercase mb-2 font-display">ORARI APERTURA</div>
        <div class="text-xs text-white/80 leading-relaxed space-y-0.5 font-medium">
          <div><strong class="text-white">Lun - Ven:</strong> 08:00 - 12:30 / 14:00 - 19:00</div>
          <div><strong class="text-white">Sabato:</strong> 08:00 - 12:00 <span class="text-white/60 text-[10px]">(su appuntamento)</span></div>
          <div><strong class="text-brand font-bold">Domenica:</strong> Chiuso</div>
        </div>
      </div>

    </div>

  </div>
</section>
