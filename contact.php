<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = "Contattaci | HK Garage";

require_once __DIR__ . '/includes/header.php';
?>

<!-- Contact Page (Pure White, Box-Free Editorial Layout) -->
<div class="bg-white min-h-screen">

  <!-- Hero Header Section -->
  <section class="pt-32 sm:pt-36 lg:pt-40 pb-10 lg:pb-14">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
      <div class="max-w-3xl">
        <div class="inline-flex items-center gap-2 mb-3.5 reveal">
          <span class="w-8 h-1 bg-brand rounded-full"></span>
          <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">CONTATTI &amp; INFORMAZIONI</span>
        </div>

        <h1 class="font-display font-black text-ink text-4xl sm:text-5xl lg:text-[56px] leading-[1.03] tracking-tight mb-4 reveal delay-100">
          Mettiti in contatto con noi
        </h1>

        <p class="text-ink text-base sm:text-lg leading-relaxed font-normal reveal delay-200">
          Siamo a Villa Landri per offrirti preventivi gratuiti, consulenza tecnica trasparente e assistenza meccanica completa su misura per la tua vettura.
        </p>
      </div>
    </div>
  </section>

  <!-- Main Content (Box-Free Editorial Layout) -->
  <main class="py-10 lg:py-16">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">

      <!-- Top 2-Column Open Split (Zero Outer Boxes, Zero Nested Boxes) -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start mb-20">

        <!-- Column 1: Workshop Info & Direct Channels (7 cols) -->
        <div class="lg:col-span-7 reveal delay-100">
          <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div class="inline-flex items-center gap-2 text-xs font-extrabold text-ink tracking-[0.18em] uppercase font-display">
              <i class="fa-solid fa-wrench text-brand text-xs"></i>
              <span>HK GARAGE HEADQUARTERS</span>
            </div>
            <div class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 font-display">
              <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
              <span>Officina Aperta</span>
            </div>
          </div>

          <h2 class="font-display font-black text-3xl sm:text-4xl text-ink mb-2 tracking-tight">
            Informazioni &amp; Recapiti
          </h2>
          <p class="text-ink text-sm sm:text-base leading-relaxed mb-8 font-normal">
            Contatta direttamente i titolari e tecnici Harshit &amp; Karan per qualsiasi esigenza o preventivo personalizzato.
          </p>

          <!-- Clean Divided List (No Boxes) -->
          <div class="divide-y divide-ink/10">

            <!-- Address -->
            <div class="py-6 first:pt-0 flex items-start gap-4">
              <div class="w-10 h-10 rounded-2xl bg-brand/10 text-brand flex items-center justify-center flex-shrink-0 text-base mt-0.5">
                <i class="fa-solid fa-location-dot"></i>
              </div>
              <div class="flex-1 min-w-0">
                <span class="text-[11px] uppercase tracking-[0.18em] font-extrabold text-ink font-display block mb-1">DOVE SIAMO</span>
                <p class="font-display font-black text-ink text-base">HK Garage</p>
                <p class="text-ink text-sm leading-relaxed">
                  Via dei Livelli di Sopra, 3A &bull; 24060 Villa Landri (BG)
                </p>
                <a href="https://maps.google.com/?q=Via+dei+Livelli+di+Sopra+3A+24060+Villa+Landri+BG" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand hover:underline mt-2">
                  <span>Apri in Google Maps</span>
                  <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </a>
              </div>
            </div>

            <!-- Phone & WhatsApp -->
            <div class="py-6 flex items-start gap-4">
              <div class="w-10 h-10 rounded-2xl bg-brand/10 text-brand flex items-center justify-center flex-shrink-0 text-base mt-0.5">
                <i class="fa-solid fa-phone"></i>
              </div>
              <div class="flex-1 min-w-0">
                <span class="text-[11px] uppercase tracking-[0.18em] font-extrabold text-ink font-display block mb-1">TELEFONO DIRETTO</span>
                <div class="flex flex-wrap items-center gap-3">
                  <a href="tel:+393202819584" class="font-display font-black text-ink hover:text-brand text-2xl transition-colors tracking-tight">
                    320 281 9584
                  </a>
                  <span class="inline-flex items-center gap-1 text-emerald-600 text-xs font-bold">
                    <i class="fa-brands fa-whatsapp"></i> WhatsApp attivo
                  </span>
                </div>
                <p class="text-ink text-xs mt-1">
                  Assistenza diretta &bull; Rispondono Harshit &amp; Karan
                </p>
              </div>
            </div>

            <!-- Opening Hours -->
            <div class="py-6 flex items-start gap-4">
              <div class="w-10 h-10 rounded-2xl bg-brand/10 text-brand flex items-center justify-center flex-shrink-0 text-base mt-0.5">
                <i class="fa-regular fa-clock"></i>
              </div>
              <div class="flex-1 min-w-0">
                <span class="text-[11px] uppercase tracking-[0.18em] font-extrabold text-ink font-display block mb-2">ORARI DI OFFICINA</span>
                <div class="space-y-2.5 text-sm text-ink max-w-md">
                  <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-0.5 sm:gap-4">
                    <span class="font-semibold text-ink">Lunedì – Venerdì:</span>
                    <span class="font-bold text-ink">08:00 – 12:30 / 14:00 – 19:00</span>
                  </div>
                  <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-0.5 sm:gap-4">
                    <span class="font-semibold text-ink">Sabato:</span>
                    <span class="font-bold text-ink">08:00 – 12:00 <span class="font-normal text-xs text-ink">(su appuntamento)</span></span>
                  </div>
                  <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-0.5 sm:gap-4">
                    <span class="font-semibold text-ink">Domenica:</span>
                    <span class="font-bold text-brand">Chiuso</span>
                  </div>
                </div>
              </div>
            </div>

          </div>

          <div class="pt-6">
            <a href="https://wa.me/393202819584" target="_blank" rel="noopener" class="w-full sm:w-auto inline-flex h-12 px-6 sm:px-7 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm shadow-lg shadow-emerald-600/20 transition-all hover:scale-105 active:scale-95 items-center justify-center gap-2.5">
              <i class="fa-brands fa-whatsapp text-lg"></i>
              <span>Scrivi subito su WhatsApp al 320 281 9584</span>
            </a>
          </div>
        </div>

        <!-- Column 2: Direct Booking (5 cols, Box-Free) -->
        <div class="lg:col-span-5 reveal delay-200">
          <div class="inline-flex items-center gap-2 text-xs font-extrabold text-brand tracking-[0.18em] uppercase font-display mb-4">
            <i class="fa-regular fa-calendar-check text-xs"></i>
            <span>PRENOTAZIONE DIRETTA</span>
          </div>

          <h2 class="font-display font-black text-3xl sm:text-4xl text-ink mb-3 tracking-tight">
            Prenota il tuo intervento
          </h2>
          <p class="text-ink text-sm sm:text-base leading-relaxed mb-8 font-normal">
            Scegli il servizio desiderato, seleziona data e ora e blocca il tuo slot in tempo reale con conferma immediata via email.
          </p>

          <!-- Clean Feature List (No Inner Box) -->
          <div class="mb-8">
            <div class="flex items-center gap-2 mb-4 text-xs font-extrabold uppercase tracking-[0.16em] text-brand font-display">
              <i class="fa-solid fa-shield-halved"></i>
              <span>GARANZIA &amp; QUALITÀ HK GARAGE</span>
            </div>

            <ul class="space-y-3 text-sm text-ink font-medium">
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check text-brand text-xs"></i>
                <span>Preventivo gratuito e trasparente</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check text-brand text-xs"></i>
                <span>Ricambi originali o equivalenti OEM</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check text-brand text-xs"></i>
                <span>Garanzia scritta 12 mesi su ogni lavoro</span>
              </li>
              <li class="flex items-center gap-3">
                <i class="fa-solid fa-check text-brand text-xs"></i>
                <span>Aggiornamenti in tempo reale via email e telefono</span>
              </li>
            </ul>
          </div>

          <!-- Clean Left-Accented Emergency Note (No Box) -->
          <div class="border-l-2 border-amber-500 pl-4 py-1 text-xs text-ink leading-relaxed mb-8">
            <span class="font-bold text-ink block"><i class="fa-solid fa-triangle-exclamation mr-1 text-amber-500"></i> Auto in panne o urgenza immediata?</span>
            <p class="mt-1">Chiamaci subito al <a href="tel:+393202819584" class="font-bold text-ink underline hover:text-brand">320 281 9584</a> per assistenza tempestiva e servizio recupero.</p>
          </div>

          <!-- Open Booking Modal Button -->
          <div>
            <button
              type="button"
              onclick="openBookingModal()"
              class="w-full sm:w-auto h-14 px-8 rounded-full bg-brand hover:bg-brand-dark text-white font-bold text-base shadow-xl shadow-brand/25 transition-all hover:scale-105 active:scale-95 flex items-center justify-center gap-3 cursor-pointer group"
            >
              <i class="fa-regular fa-calendar-check text-base group-hover:scale-110 transition-transform"></i>
              <span>Apri Menu Prenotazione</span>
              <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
            </button>
            <p class="text-xs text-ink mt-3 font-medium">
              Verifica istantanea degli slot disponibili per la tua vettura
            </p>
          </div>
        </div>

      </div>

      <!-- Interactive Google Maps Section (Open, No Wrapper Box) -->
      <div class="mb-20 reveal delay-300">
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
            class="inline-flex items-center justify-center gap-2.5 px-6 py-3 rounded-full bg-ink text-white hover:bg-brand font-bold text-sm shadow-md transition-all hover:scale-105 active:scale-95"
          >
            <i class="fa-solid fa-diamond-turn-right text-xs"></i>
            <span>Naviga con Google Maps</span>
          </a>
        </div>

        <div class="w-full h-80 sm:h-96 lg:h-[420px] rounded-3xl overflow-hidden shadow-lg relative bg-neutral-100">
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

      <!-- Quick FAQs (Box-Free Editorial Columns) -->
      <div class="pt-4">
        <div class="max-w-xl mb-10 reveal">
          <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display block mb-2">SUPPORTO RAPIDO</span>
          <h3 class="font-display font-black text-2xl sm:text-3xl text-ink tracking-tight">
            Domande Frequenti sui Contatti
          </h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
          <div class="reveal delay-100">
            <div class="w-10 h-10 rounded-2xl bg-brand/10 text-brand flex items-center justify-center text-base mb-4">
              <i class="fa-solid fa-calendar-day"></i>
            </div>
            <h4 class="font-display font-bold text-ink text-lg mb-2">È obbligatorio prenotare?</h4>
            <p class="text-ink text-sm leading-relaxed">
              Consigliamo di prenotare online per assicurarti zero attese. Per controlli rapidi o urgenze puoi comunque contattarci telefonicamente.
            </p>
          </div>

          <div class="reveal delay-200">
            <div class="w-10 h-10 rounded-2xl bg-brand/10 text-brand flex items-center justify-center text-base mb-4">
              <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
            <h4 class="font-display font-bold text-ink text-lg mb-2">Il preventivo è gratuito?</h4>
            <p class="text-ink text-sm leading-relaxed">
              Sì, eseguiamo diagnosi preliminari e preventivi chiari senza alcun impegno né costi nascosti prima di intervenire sul veicolo.
            </p>
          </div>

          <div class="reveal delay-300">
            <div class="w-10 h-10 rounded-2xl bg-brand/10 text-brand flex items-center justify-center text-base mb-4">
              <i class="fa-solid fa-car-burst"></i>
            </div>
            <h4 class="font-display font-bold text-ink text-lg mb-2">Offrite soccorso stradale?</h4>
            <p class="text-ink text-sm leading-relaxed">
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
