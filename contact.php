<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = "Contattaci | HK Garage";

require_once __DIR__ . '/includes/header.php';
?>

<!-- Contact Page with Homepage Editorial Canvas -->
<div class="bg-[#F8F6F2] min-h-screen">

  <!-- Hero Header Section -->
  <section class="pt-32 sm:pt-36 lg:pt-40 pb-12 lg:pb-16 border-b border-black/10">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
      <div class="max-w-3xl">
        <!-- Section Tag Badge -->
        <div class="inline-flex items-center gap-2 mb-3.5 reveal">
          <span class="w-8 h-1 bg-brand rounded-full"></span>
          <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">CONTATTI & INFORMAZIONI</span>
        </div>
        
        <!-- Main Headline -->
        <h1 class="font-display font-black text-ink text-4xl sm:text-5xl lg:text-[56px] leading-[1.05] tracking-tight mb-4 reveal delay-100">
          Mettiti in contatto con noi.
        </h1>
        
        <!-- Subtitle -->
        <p class="text-[#555B66] text-base sm:text-lg leading-relaxed font-normal reveal delay-200">
          Siamo a Villa Landri per offrirti preventivi gratuiti, consulenza tecnica trasparente e assistenza meccanica completa su misura per la tua vettura.
        </p>
      </div>
    </div>
  </section>

  <!-- Main Content Grid -->
  <main class="py-14 lg:py-20">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
      
      <!-- Top 2-Column Cards Grid (Dusky White Theme #F0ECE5) -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-8 items-stretch mb-12">
        
        <!-- Column 1: Workshop Info & Direct Channels (7 cols) -->
        <div class="lg:col-span-7 bg-[#F0ECE5] hover:bg-[#F5F2EC] rounded-[26px] p-7 sm:p-9 lg:p-10 border border-black shadow-[0_0_22px_rgba(0,0,0,0.08)] hover:shadow-[0_0_32px_rgba(0,0,0,0.18)] transition-all duration-300 flex flex-col justify-between reveal delay-100">
          <div>
            <!-- Badge & Header -->
            <div class="flex items-center justify-between gap-3 mb-6">
              <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-black/5 text-ink/75 text-xs font-bold font-display">
                <i class="fa-solid fa-wrench text-brand text-xs"></i>
                <span>HK GARAGE HEADQUARTERS</span>
              </div>
              <div class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 font-display">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Officina Aperta</span>
              </div>
            </div>

            <h2 class="font-display font-black text-2xl sm:text-3xl text-ink mb-2 tracking-tight">
              Informazioni & Recapiti
            </h2>
            <p class="text-[#555B66] text-sm leading-relaxed mb-8 font-normal">
              Contatta direttamente i titolari e tecnici Harshit & Karan per qualsiasi esigenza o preventivo personalizzato.
            </p>

            <!-- Info Rows -->
            <div class="space-y-6">
              
              <!-- Address Tile -->
              <div class="flex items-start gap-4 p-4 rounded-2xl bg-black/[0.03] border border-black/5">
                <div class="w-12 h-12 rounded-2xl bg-black/5 text-brand flex items-center justify-center flex-shrink-0 text-xl font-bold">
                  <i class="fa-solid fa-location-dot"></i>
                </div>
                <div class="flex-1 min-w-0">
                  <span class="text-[11px] uppercase tracking-wider font-extrabold text-ink/50 font-display block mb-0.5">DOVE SIAMO</span>
                  <p class="font-display font-black text-ink text-base">HK Garage</p>
                  <p class="text-[#555B66] text-sm leading-relaxed">
                    Via dei Livelli di Sopra, 3A &bull; 24060 Villa Landri (BG)
                  </p>
                  <a href="https://maps.google.com/?q=Via+dei+Livelli+di+Sopra+3A+24060+Villa+Landri+BG" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand hover:underline mt-1.5">
                    <span>Apri in Google Maps</span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                  </a>
                </div>
              </div>

              <!-- Phone & WhatsApp Tile -->
              <div class="flex items-start gap-4 p-4 rounded-2xl bg-black/[0.03] border border-black/5">
                <div class="w-12 h-12 rounded-2xl bg-black/5 text-brand flex items-center justify-center flex-shrink-0 text-xl font-bold">
                  <i class="fa-solid fa-phone"></i>
                </div>
                <div class="flex-1 min-w-0">
                  <span class="text-[11px] uppercase tracking-wider font-extrabold text-ink/50 font-display block mb-0.5">TELEFONO DIRETTO</span>
                  <div class="flex flex-wrap items-center gap-3">
                    <a href="tel:+393202819584" class="font-display font-black text-ink hover:text-brand text-xl sm:text-2xl transition-colors tracking-tight">
                      320 281 9584
                    </a>
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">
                      <i class="fa-brands fa-whatsapp"></i> WhatsApp attivo
                    </span>
                  </div>
                  <p class="text-[#555B66] text-xs mt-1">
                    Assistenza diretta &bull; Rispondono Harshit & Karan
                  </p>
                </div>
              </div>

              <!-- Opening Hours Tile -->
              <div class="flex items-start gap-4 p-4 rounded-2xl bg-black/[0.03] border border-black/5">
                <div class="w-12 h-12 rounded-2xl bg-black/5 text-brand flex items-center justify-center flex-shrink-0 text-xl font-bold">
                  <i class="fa-regular fa-clock"></i>
                </div>
                <div class="flex-1 min-w-0">
                  <span class="text-[11px] uppercase tracking-wider font-extrabold text-ink/50 font-display block mb-0.5">ORARI DI OFFICINA</span>
                  <div class="space-y-1 text-sm text-[#444850]">
                    <div class="flex justify-between items-center border-b border-black/5 pb-1">
                      <span class="font-semibold text-ink">Lunedì – Venerdì:</span>
                      <span class="font-bold text-ink">08:00 – 12:30 / 14:00 – 19:00</span>
                    </div>
                    <div class="flex justify-between items-center border-b border-black/5 pb-1 pt-1">
                      <span class="font-semibold text-ink">Sabato:</span>
                      <span class="font-bold text-ink">08:00 – 12:00 <span class="font-normal text-xs text-ink/50">(su appuntamento)</span></span>
                    </div>
                    <div class="flex justify-between items-center pt-1">
                      <span class="font-semibold text-ink">Domenica:</span>
                      <span class="font-bold text-brand">Chiuso</span>
                    </div>
                  </div>
                </div>
              </div>

            </div>
          </div>

          <!-- Bottom Direct WhatsApp CTA Button -->
          <div class="pt-6 mt-6 border-t border-black/10">
            <a href="https://wa.me/393202819584" target="_blank" rel="noopener" class="w-full h-12 px-6 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-md transition-all hover:scale-[1.01] active:scale-[0.99] flex items-center justify-center gap-2.5">
              <i class="fa-brands fa-whatsapp text-lg"></i>
              <span>Scrivi subito su WhatsApp al 320 281 9584</span>
            </a>
          </div>
        </div>

        <!-- Column 2: Booking Option Card (5 cols) -->
        <div class="lg:col-span-5 bg-[#F0ECE5] hover:bg-[#F5F2EC] rounded-[26px] p-7 sm:p-9 lg:p-10 border border-black shadow-[0_0_22px_rgba(0,0,0,0.08)] hover:shadow-[0_0_32px_rgba(0,0,0,0.18)] transition-all duration-300 flex flex-col justify-between reveal delay-200">
          <div>
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-black/5 text-ink/75 text-xs font-bold font-display mb-6">
              <i class="fa-regular fa-calendar-check text-brand text-xs"></i>
              <span>PRENOTAZIONE DIRETTA</span>
            </div>

            <h2 class="font-display font-black text-2xl sm:text-3xl text-ink mb-3 tracking-tight">
              Prenota il tuo intervento.
            </h2>
            <p class="text-[#555B66] text-sm leading-relaxed mb-6 font-normal">
              Scegli il servizio desiderato, seleziona data e ora e blocca il tuo slot in tempo reale con conferma immediata via email.
            </p>

            <!-- Feature Card Inside -->
            <div class="p-5 rounded-2xl bg-black/[0.04] border border-black/10 mb-6">
              <div class="flex items-center gap-2 mb-3 text-xs font-extrabold uppercase tracking-wider text-brand font-display">
                <i class="fa-solid fa-shield-halved"></i>
                <span>GARANZIA & QUALITÀ HK GARAGE</span>
              </div>
              
              <ul class="space-y-3 text-sm text-[#444850]">
                <li class="flex items-center gap-2.5">
                  <i class="fa-solid fa-check text-brand text-xs"></i>
                  <span>Preventivo gratuito e trasparente</span>
                </li>
                <li class="flex items-center gap-2.5">
                  <i class="fa-solid fa-check text-brand text-xs"></i>
                  <span>Ricambi originali o equivalenti OEM</span>
                </li>
                <li class="flex items-center gap-2.5">
                  <i class="fa-solid fa-check text-brand text-xs"></i>
                  <span>Garanzia scritta 12 mesi su ogni lavoro</span>
                </li>
                <li class="flex items-center gap-2.5">
                  <i class="fa-solid fa-check text-brand text-xs"></i>
                  <span>Aggiornamenti in tempo reale via email e telefono</span>
                </li>
              </ul>
            </div>

            <!-- Emergency / Fast Note -->
            <div class="p-4 rounded-xl bg-amber-500/10 border border-amber-600/20 text-xs text-amber-900 leading-relaxed mb-6">
              <span class="font-bold"><i class="fa-solid fa-triangle-exclamation mr-1 text-amber-600"></i> Auto in panne o urgenza immediata?</span>
              <p class="mt-0.5 text-amber-950/80">Chiamaci subito al <a href="tel:+393202819584" class="font-bold underline">320 281 9584</a> per assistenza tempestiva e servizio recupero.</p>
            </div>
          </div>

          <!-- Open Booking Modal Button -->
          <div class="pt-6 border-t border-black/10">
            <button
              type="button"
              onclick="openBookingModal()"
              class="w-full h-14 rounded-full bg-brand hover:bg-brand-dark text-white font-bold text-base shadow-lg shadow-brand/20 transition-all hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-3 cursor-pointer group"
            >
              <i class="fa-regular fa-calendar-check text-base group-hover:scale-110 transition-transform"></i>
              <span>Apri Menu Prenotazione</span>
              <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
            </button>
            <p class="text-center text-[11px] text-[#555B66] mt-2.5 font-medium">
              Verifica istantanea degli slot disponibili per la tua vettura
            </p>
          </div>
        </div>

      </div>

      <!-- Interactive Google Maps Section (Full-width Dusky Card) -->
      <div class="bg-[#F0ECE5] rounded-[26px] p-7 sm:p-9 lg:p-10 border border-black shadow-[0_0_22px_rgba(0,0,0,0.08)] reveal delay-300">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
          <div>
            <div class="inline-flex items-center gap-2 mb-2">
              <span class="w-6 h-1 bg-brand rounded-full"></span>
              <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">COME RAGGIUNGERCI</span>
            </div>
            <h2 class="font-display font-black text-2xl sm:text-3xl text-ink tracking-tight">
              Mappa & Indicazioni Stradali
            </h2>
          </div>
          
          <a
            href="https://maps.google.com/?q=Via+dei+Livelli+di+Sopra+3A+24060+Villa+Landri+BG"
            target="_blank"
            rel="noopener"
            class="inline-flex items-center justify-center gap-2.5 px-6 py-3 rounded-full bg-black text-white hover:bg-brand font-bold text-sm shadow-sm transition-all hover:scale-105 active:scale-95"
          >
            <i class="fa-solid fa-diamond-turn-right text-xs"></i>
            <span>Naviga con Google Maps</span>
          </a>
        </div>

        <!-- Google Maps Embed Container -->
        <div class="w-full h-80 sm:h-96 lg:h-[420px] rounded-2xl overflow-hidden border border-black/15 shadow-inner relative bg-black/5">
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

      <!-- Quick FAQs Grid (3 Dusky White Cards) -->
      <div class="mt-12 sm:mt-16">
        <div class="text-center max-w-xl mx-auto mb-8 sm:mb-10 reveal">
          <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display block mb-2">SUPPORTO RAPIDO</span>
          <h3 class="font-display font-black text-2xl sm:text-3xl text-ink tracking-tight">
            Domande Frequenti sui Contatti
          </h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          
          <div class="bg-[#F0ECE5] hover:bg-[#F5F2EC] rounded-[22px] p-6 border border-black shadow-[0_0_18px_rgba(0,0,0,0.06)] transition-all reveal delay-100">
            <div class="w-10 h-10 rounded-xl bg-black/5 text-brand flex items-center justify-center text-lg font-bold mb-4">
              <i class="fa-solid fa-calendar-day"></i>
            </div>
            <h4 class="font-display font-bold text-ink text-lg mb-2">È obbligatorio prenotare?</h4>
            <p class="text-[#555B66] text-sm leading-relaxed">
              Consigliamo di prenotare online per assicurarti zero attese. Per controlli rapidi o urgenze puoi comunque contattarci telefonicamente.
            </p>
          </div>

          <div class="bg-[#F0ECE5] hover:bg-[#F5F2EC] rounded-[22px] p-6 border border-black shadow-[0_0_18px_rgba(0,0,0,0.06)] transition-all reveal delay-200">
            <div class="w-10 h-10 rounded-xl bg-black/5 text-brand flex items-center justify-center text-lg font-bold mb-4">
              <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
            <h4 class="font-display font-bold text-ink text-lg mb-2">Il preventivo è gratuito?</h4>
            <p class="text-[#555B66] text-sm leading-relaxed">
              Sì, eseguiamo diagnosi preliminari e preventivi chiari senza alcun impegno né costi nascosti prima di intervenire sul veicolo.
            </p>
          </div>

          <div class="bg-[#F0ECE5] hover:bg-[#F5F2EC] rounded-[22px] p-6 border border-black shadow-[0_0_18px_rgba(0,0,0,0.06)] transition-all reveal delay-300">
            <div class="w-10 h-10 rounded-xl bg-black/5 text-brand flex items-center justify-center text-lg font-bold mb-4">
              <i class="fa-solid fa-car-burst"></i>
            </div>
            <h4 class="font-display font-bold text-ink text-lg mb-2">Offrite soccorso stradale?</h4>
            <p class="text-[#555B66] text-sm leading-relaxed">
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
