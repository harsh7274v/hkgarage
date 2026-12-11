<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = "Contattaci | HK Garage";

require_once __DIR__ . '/includes/header.php';
?>

<!-- Contact Page Container (Synced with Homepage & News Pure White Theme) -->
<div class="bg-white min-h-screen">

  <!-- Hero Header Section -->
  <section class="pt-32 sm:pt-36 lg:pt-40 pb-8 lg:pb-10">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
      <div class="max-w-3xl">
        <div class="inline-flex items-center gap-2 mb-3.5">
          <span class="w-8 h-1 bg-brand rounded-full"></span>
          <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">CONTATTI &amp; INFORMAZIONI</span>
        </div>

        <h1 class="font-display font-black text-ink text-4xl sm:text-5xl lg:text-[56px] leading-[1.05] tracking-tight mb-4">
          Mettiti in contatto con noi
        </h1>

        <p class="text-ink/70 text-base sm:text-lg leading-relaxed font-normal">
          Siamo a Villa Landri per offrirti preventivi gratuiti, consulenza tecnica trasparente e assistenza meccanica completa su misura per la tua vettura.
        </p>
      </div>
    </div>
  </section>

  <!-- Main Content Grid (Clean Editorial Layout — Zero AI Slop) -->
  <main class="py-6 lg:py-10 pb-20">
    <div class="max-w-7xl mx-auto px-5 lg:px-8 space-y-16 lg:space-y-20">

      <!-- Top 2-Column Open Editorial Split -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start pt-8 border-t border-ink/10">

        <!-- Column 1: Direct Contact & Hours (7 cols) -->
        <div class="lg:col-span-7">
          <div class="mb-8">
            <h2 class="font-display font-black text-2xl sm:text-3xl text-ink tracking-tight mb-2">
              Informazioni &amp; Recapiti
            </h2>
            <p class="text-ink/60 text-sm leading-relaxed max-w-lg">
              Contatta direttamente Harshit &amp; Karan per consulenze tecniche o preventivi su misura.
            </p>
          </div>

          <div class="divide-y divide-ink/10 border-t border-b border-ink/10">
            <!-- Address -->
            <div class="py-6 grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-6 items-baseline">
              <div class="sm:col-span-4 text-[11px] font-extrabold uppercase tracking-[0.16em] text-ink/45 font-display">
                Sede operativa
              </div>
              <div class="sm:col-span-8">
                <p class="font-display font-bold text-ink text-base">Via dei Livelli di Sopra, 3A</p>
                <p class="text-ink/60 text-sm">24060 Villa Landri (BG)</p>
                <a href="https://maps.google.com/?q=Via+dei+Livelli+di+Sopra+3A+24060+Villa+Landri+BG" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand hover:underline mt-2">
                  <span>Apri in Google Maps</span>
                  <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </a>
              </div>
            </div>

            <!-- Phone & WhatsApp -->
            <div class="py-6 grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-6 items-center">
              <div class="sm:col-span-4 text-[11px] font-extrabold uppercase tracking-[0.16em] text-ink/45 font-display">
                Telefono &amp; WhatsApp
              </div>
              <div class="sm:col-span-8 flex flex-wrap items-center justify-between gap-3">
                <a href="tel:+393202819584" class="font-display font-black text-ink hover:text-brand text-2xl sm:text-[26px] transition-colors tracking-tight">
                  320 281 9584
                </a>
                <a href="https://wa.me/393202819584" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#FAF9F7] hover:bg-ink text-ink hover:text-white border border-ink/10 text-xs font-bold transition-all">
                  <i class="fa-brands fa-whatsapp text-sm text-brand"></i>
                  <span>Scrivi su WhatsApp</span>
                </a>
              </div>
            </div>

            <!-- Hours -->
            <div class="py-6 grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-6 items-baseline">
              <div class="sm:col-span-4 text-[11px] font-extrabold uppercase tracking-[0.16em] text-ink/45 font-display">
                Orari di officina
              </div>
              <div class="sm:col-span-8 space-y-2 text-sm">
                <div class="flex justify-between gap-4">
                  <span class="text-ink/65 font-medium">Lunedì – Venerdì</span>
                  <span class="font-bold text-ink tabular-nums">08:00 – 12:30 / 14:00 – 19:00</span>
                </div>
                <div class="flex justify-between gap-4">
                  <span class="text-ink/65 font-medium">Sabato</span>
                  <span class="font-bold text-ink tabular-nums">08:00 – 12:00 <span class="text-xs font-normal text-ink/45">(su appuntamento)</span></span>
                </div>
                <div class="flex justify-between gap-4">
                  <span class="text-ink/65 font-medium">Domenica</span>
                  <span class="font-bold text-brand">Chiuso</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Column 2: Direct Booking (5 cols) -->
        <div class="lg:col-span-5 lg:border-l lg:border-ink/10 lg:pl-12 flex flex-col justify-between">
          <div>
            <div class="text-[11px] font-extrabold text-brand tracking-[0.2em] uppercase font-display mb-3">
              PRENOTAZIONE ONLINE
            </div>

            <h2 class="font-display font-black text-2xl sm:text-3xl text-ink mb-3 tracking-tight">
              Prenota il tuo intervento
            </h2>
            <p class="text-ink/65 text-sm leading-relaxed mb-7 font-normal">
              Scegli il servizio, seleziona data e ora e ricevi la conferma immediata via email.
            </p>

            <!-- Compact Key Guarantees -->
            <div class="grid grid-cols-3 gap-3 py-5 border-t border-b border-ink/10 mb-7 text-center sm:text-left">
              <div>
                <div class="font-display font-black text-base text-ink">Gratuito</div>
                <div class="text-[11px] text-ink/55 font-medium">Preventivo chiaro</div>
              </div>
              <div>
                <div class="font-display font-black text-base text-ink">OEM</div>
                <div class="text-[11px] text-ink/55 font-medium">Ricambi certificati</div>
              </div>
              <div>
                <div class="font-display font-black text-base text-brand">12 Mesi</div>
                <div class="text-[11px] text-ink/55 font-medium">Garanzia scritta</div>
              </div>
            </div>
          </div>

          <div class="space-y-4">
            <button
              type="button"
              onclick="openBookingModal()"
              class="w-full py-3.5 px-7 rounded-full bg-brand hover:bg-brand-dark text-white font-bold text-sm sm:text-base shadow-lg shadow-brand/20 transition-all hover:scale-[1.01] active:scale-[0.99] flex items-center justify-center gap-3 cursor-pointer group"
            >
              <span>Prenota appuntamento</span>
              <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
            </button>

            <p class="text-xs text-ink/55 text-center font-medium">
              Urgenza o soccorso stradale? Chiama il
              <a href="tel:+393202819584" class="font-bold text-ink hover:text-brand underline">320 281 9584</a>
            </p>
          </div>
        </div>

      </div>

      <!-- Interactive Google Maps Section (Boxless) -->
      <div class="pt-12 border-t border-ink/10">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
          <div>
            <div class="inline-flex items-center gap-2 mb-2">
              <span class="w-6 h-1 bg-brand rounded-full"></span>
              <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">COME RAGGIUNGERCI</span>
            </div>
            <h2 class="font-display font-black text-2xl sm:text-3xl text-ink tracking-tight">
              Mappa &amp; Indicazioni Stradali
            </h2>
          </div>

          <a
            href="https://maps.google.com/?q=Via+dei+Livelli+di+Sopra+3A+24060+Villa+Landri+BG"
            target="_blank"
            rel="noopener"
            class="inline-flex items-center justify-center gap-2.5 px-6 py-3 rounded-full bg-[#FAF9F7] hover:bg-ink text-ink hover:text-white border border-ink/10 font-bold text-sm shadow-sm transition-all hover:scale-105 active:scale-95"
          >
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
              <path fill="#1A73E8" d="M12 2C8.13 2 5 5.13 5 9c0 1.74.5 3.37 1.41 4.84.95 1.54 2.2 2.86 3.16 4.4.47.75.81 1.45 1.17 2.26.26.55.47 1.5 1.26 1.5s1-.95 1.25-1.5c.37-.81.7-1.51 1.17-2.26.96-1.53 2.21-2.85 3.16-4.4C18.5 12.37 19 10.74 19 9c0-3.87-3.13-7-7-7z"/>
              <path fill="#EA4335" d="M12 2C9.64 2 7.56 3.17 6.29 4.96l3.92 3.29L15.17 2.75A6.96 6.96 0 0 0 12 2z"/>
              <path fill="#4285F4" d="M15.17 2.75l-4.96 5.5 3.69 3.1L18.42 6.08A7.01 7.01 0 0 0 15.17 2.75z"/>
              <path fill="#FBBC04" d="M6.29 4.96A6.96 6.96 0 0 0 5 9c0 1.74.5 3.37 1.41 4.84l3.8-5.59-3.92-3.29z"/>
              <path fill="#34A853" d="M10.21 8.25l-3.8 5.59c.95 1.54 2.2 2.86 3.16 4.4.47.75.81 1.45 1.17 2.26.26.55.47 1.5 1.26 1.5s1-.95 1.25-1.5c.37-.81.7-1.51 1.17-2.26.96-1.53 2.21-2.85 3.16-4.4.91-1.47 1.42-3.1 1.42-4.84 0-1.05-.21-2.05-.58-2.92L13.9 11.35l-3.69-3.1z"/>
              <circle fill="#FFFFFF" cx="12" cy="9" r="2.6"/>
            </svg>
            <span>Naviga con Google Maps</span>
          </a>
        </div>

        <!-- Google Maps Embed Container -->
        <div class="w-full h-80 sm:h-96 lg:h-[440px] rounded-2xl overflow-hidden border border-ink/10 relative bg-neutral-100">
          <iframe
            src="https://maps.google.com/maps?q=Via+dei+Livelli+di+Sopra+3A+24060+Villa+Landri+BG&t=&z=15&ie=UTF8&iwloc=&output=embed"
            width="100%"
            height="100%"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            class="w-full h-full"
            title="Posizione HK Garage su Google Maps"
          ></iframe>
        </div>
      </div>

      <!-- Quick FAQs Grid (3 Matching #FAF9F7 Cards) -->
      <div class="pt-4">
        <div class="text-center max-w-xl mx-auto mb-8 sm:mb-10">
          <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display block mb-2">SUPPORTO RAPIDO</span>
          <h3 class="font-display font-black text-2xl sm:text-3xl text-ink tracking-tight">
            Domande Frequenti sui Contatti
          </h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

          <div class="bg-[#FAF9F7] hover:bg-[#F3F1ED] rounded-2xl p-6 border border-ink/[0.06] hover:-translate-y-1 transition-all duration-300">
            <div class="w-10 h-10 rounded-xl bg-white border border-ink/10 text-brand flex items-center justify-center text-base font-bold mb-4">
              <i class="fa-solid fa-calendar-day"></i>
            </div>
            <h4 class="font-display font-bold text-ink text-[17px] mb-2">È obbligatorio prenotare?</h4>
            <p class="text-ink/65 text-[13.5px] leading-relaxed">
              Consigliamo di prenotare online per assicurarti zero attese. Per controlli rapidi o urgenze puoi comunque contattarci telefonicamente.
            </p>
          </div>

          <div class="bg-[#FAF9F7] hover:bg-[#F3F1ED] rounded-2xl p-6 border border-ink/[0.06] hover:-translate-y-1 transition-all duration-300">
            <div class="w-10 h-10 rounded-xl bg-white border border-ink/10 text-brand flex items-center justify-center text-base font-bold mb-4">
              <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
            <h4 class="font-display font-bold text-ink text-[17px] mb-2">Il preventivo è gratuito?</h4>
            <p class="text-ink/65 text-[13.5px] leading-relaxed">
              Sì, eseguiamo diagnosi preliminari e preventivi chiari senza alcun impegno né costi nascosti prima di intervenire sul veicolo.
            </p>
          </div>

          <div class="bg-[#FAF9F7] hover:bg-[#F3F1ED] rounded-2xl p-6 border border-ink/[0.06] hover:-translate-y-1 transition-all duration-300">
            <div class="w-10 h-10 rounded-xl bg-white border border-ink/10 text-brand flex items-center justify-center text-base font-bold mb-4">
              <i class="fa-solid fa-car-burst"></i>
            </div>
            <h4 class="font-display font-bold text-ink text-[17px] mb-2">Offrite soccorso stradale?</h4>
            <p class="text-ink/65 text-[13.5px] leading-relaxed">
              Sì, disponiamo di convenzioni per il recupero del veicolo fermo e assistenza su strada in tutta la zona di Bergamo e provincia.
            </p>
          </div>

        </div>
      </div>

    </div>
  </main>
</div>

<!-- Home Page CTA & Contact Section -->

<?php require_once __DIR__ . '/includes/cta-section.php'; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
