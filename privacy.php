<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = "Privacy & Cookie Policy | HK Garage";

require_once __DIR__ . '/includes/header.php';
?>

<!-- Privacy & Cookie Policy Page (Italian GDPR & Garante Privacy Compliant) -->
<div class="bg-[#F8F6F2] min-h-screen">

  <!-- Hero Header Section -->
  <section class="pt-32 sm:pt-36 lg:pt-40 pb-12 lg:pb-16 border-b border-black/10">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
      <div class="max-w-3xl">
        <!-- Tag Badge -->
        <div class="inline-flex items-center gap-2 mb-3.5 reveal">
          <span class="w-8 h-1 bg-brand rounded-full"></span>
          <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">INFORMATIVA PRIVACY & COOKIE</span>
        </div>
        
        <!-- Main Headline -->
        <h1 class="font-display font-black text-ink text-4xl sm:text-5xl lg:text-[54px] leading-[1.05] tracking-tight mb-4 reveal delay-100">
          Trasparenza e tutela dei tuoi dati.
        </h1>
        
        <!-- Subtitle -->
        <p class="text-[#555B66] text-base sm:text-lg leading-relaxed font-normal reveal delay-200">
          Informativa estesa sul trattamento dei dati personali e sull'utilizzo di cookie e archiviazione locale ai sensi del Regolamento UE 2016/679 (GDPR) e delle Linee Guida del Garante Privacy.
        </p>
      </div>
    </div>
  </section>

  <!-- Main Policy Content -->
  <main class="py-14 lg:py-20">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
      
      <!-- Interactive Consent Manager Card (Dusky White) -->
      <div class="bg-[#F0ECE5] rounded-[26px] p-6 sm:p-8 lg:p-10 border border-black shadow-[0_0_22px_rgba(0,0,0,0.08)] mb-12 reveal">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
          <div>
            <div class="inline-flex items-center gap-2 mb-2">
              <span class="w-2 h-2 rounded-full bg-brand animate-pulse"></span>
              <span class="text-xs font-black text-brand tracking-wider uppercase font-display">IL TUO CONSENSO ATTUALE</span>
            </div>
            <h3 class="font-display font-black text-2xl text-ink tracking-tight mb-2">
              Gestione Preferenze Cookie & Cache
            </h3>
            <p class="text-[#555B66] text-sm max-w-xl">
              Puoi modificare o revocare la tua scelta in qualsiasi momento. Lo stato attuale del tuo consenso memorizzato nel browser è:
            </p>
            <div class="mt-3" id="currentConsentStatus">
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-200 text-slate-800 font-bold text-xs">
                <i class="fa-solid fa-clock"></i> In caricamento...
              </span>
            </div>
          </div>

          <!-- Controls -->
          <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
            <button
              type="button"
              onclick="acceptAllCookies()"
              class="h-11 px-6 rounded-full bg-brand hover:bg-brand-dark text-white font-bold text-xs sm:text-sm shadow-md transition-all hover:scale-105 active:scale-95 flex items-center justify-center gap-2 cursor-pointer"
            >
              <i class="fa-solid fa-check text-xs"></i>
              <span>Accetta tutti</span>
            </button>
            <button
              type="button"
              onclick="rejectNonEssentialCookies()"
              class="h-11 px-5 rounded-full bg-black/5 hover:bg-black/10 text-ink border border-black/20 font-bold text-xs sm:text-sm transition-colors flex items-center justify-center gap-2 cursor-pointer"
            >
              <i class="fa-solid fa-xmark text-xs"></i>
              <span>Rifiuta non necessari</span>
            </button>
            <button
              type="button"
              onclick="openCookieBanner()"
              class="h-11 px-5 rounded-full border border-black/15 bg-white text-ink hover:bg-black hover:text-white font-bold text-xs sm:text-sm transition-all flex items-center justify-center gap-2 cursor-pointer"
            >
              <i class="fa-solid fa-gear text-xs"></i>
              <span>Riapri banner</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Policy Sections Grid (Dusky White Cards #F0ECE5) -->
      <div class="space-y-8">
        
        <!-- 1. Titolare del Trattamento -->
        <article class="bg-[#F0ECE5] rounded-[26px] p-7 sm:p-9 border border-black shadow-[0_0_20px_rgba(0,0,0,0.06)] reveal">
          <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-black/5 text-brand flex items-center justify-center font-bold text-lg">
              <i class="fa-solid fa-building-user"></i>
            </div>
            <div>
              <span class="text-[11px] font-extrabold uppercase tracking-widest text-ink/50 font-display block">SEZIONE 1</span>
              <h2 class="font-display font-black text-xl sm:text-2xl text-ink">Titolare del Trattamento dei Dati</h2>
            </div>
          </div>
          <div class="text-[#444850] text-sm sm:text-[15px] leading-relaxed space-y-3 font-normal pt-2 border-t border-black/10">
            <p>
              Il Titolare del trattamento dei dati raccolti tramite questo sito web è:
            </p>
            <div class="p-4 rounded-2xl bg-black/[0.03] border border-black/5 font-medium text-ink">
              <p class="font-bold font-display text-base text-ink mb-1">HK Garage di Harshit & Karan</p>
              <p class="text-xs sm:text-sm text-[#555B66] leading-relaxed">
                <strong>Sede Operativa:</strong> Via dei Livelli di Sopra, 3A &bull; 24060 Villa Landri (BG) - Italia<br>
                <strong>Partita IVA:</strong> IT01234567890<br>
                <strong>Telefono & WhatsApp:</strong> <a href="tel:+393202819584" class="text-brand hover:underline font-bold">+39 320 281 9584</a><br>
                <strong>Email Titolare:</strong> <a href="mailto:info@hkgarage.it" class="text-brand hover:underline font-bold">info@hkgarage.it</a> / <a href="mailto:hkgarage24@gmail.com" class="text-brand hover:underline font-bold">hkgarage24@gmail.com</a>
              </p>
            </div>
          </div>
        </article>

        <!-- 2. Dati Raccolti e Finalità -->
        <article class="bg-[#F0ECE5] rounded-[26px] p-7 sm:p-9 border border-black shadow-[0_0_20px_rgba(0,0,0,0.06)] reveal">
          <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-black/5 text-brand flex items-center justify-center font-bold text-lg">
              <i class="fa-solid fa-database"></i>
            </div>
            <div>
              <span class="text-[11px] font-extrabold uppercase tracking-widest text-ink/50 font-display block">SEZIONE 2</span>
              <h2 class="font-display font-black text-xl sm:text-2xl text-ink">Dati Personali Trattati e Finalità</h2>
            </div>
          </div>
          <div class="text-[#444850] text-sm sm:text-[15px] leading-relaxed space-y-4 font-normal pt-2 border-t border-black/10">
            <p>
              I dati personali trattati tramite questo sito web sono raccolti per finalità determinate, esplicite e legittime:
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
              <div class="p-4 rounded-xl bg-black/[0.03] border border-black/5">
                <h4 class="font-display font-bold text-ink text-sm mb-1">
                  <i class="fa-solid fa-calendar-check text-brand mr-1.5"></i> Prenotazione Appuntamenti
                </h4>
                <p class="text-xs text-[#555B66] leading-relaxed">
                  Nome, cognome, telefono, email, marca, modello e targa del veicolo. Questi dati sono necessari per gestire la prenotazione, verificare la disponibilità in officina e confermare lo slot.
                  <span class="block mt-1 font-semibold text-ink/70">Base giuridica: Esecuzione di misure precontrattuali o contrattuali (Art. 6.1.b GDPR).</span>
                </p>
              </div>

              <div class="p-4 rounded-xl bg-black/[0.03] border border-black/5">
                <h4 class="font-display font-bold text-ink text-sm mb-1">
                  <i class="fa-solid fa-envelope-circle-check text-brand mr-1.5"></i> Notifiche e Conferme via Email
                </h4>
                <p class="text-xs text-[#555B66] leading-relaxed">
                  Invio della ricevuta di conferma della prenotazione con data, orario e dettagli dell'intervento, tramite server di posta sicuro Aruba SMTP.
                  <span class="block mt-1 font-semibold text-ink/70">Base giuridica: Adempimento del servizio richiesto (Art. 6.1.b GDPR).</span>
                </p>
              </div>

              <div class="p-4 rounded-xl bg-black/[0.03] border border-black/5">
                <h4 class="font-display font-bold text-ink text-sm mb-1">
                  <i class="fa-solid fa-file-shield text-brand mr-1.5"></i> Obblighi di Legge e Fiscali
                </h4>
                <p class="text-xs text-[#555B66] leading-relaxed">
                  Conservazione dei dati di fatturazione e scheda intervento per adempiere a normative fiscali e tributarie italiane.
                  <span class="block mt-1 font-semibold text-ink/70">Base giuridica: Obbligo legale al quale è soggetto il Titolare (Art. 6.1.c GDPR).</span>
                </p>
              </div>

              <div class="p-4 rounded-xl bg-black/[0.03] border border-black/5">
                <h4 class="font-display font-bold text-ink text-sm mb-1">
                  <i class="fa-solid fa-shield-halved text-brand mr-1.5"></i> Sicurezza del Sito e Server
                </h4>
                <p class="text-xs text-[#555B66] leading-relaxed">
                  Indirizzi IP e log tecnici generati automaticamente dai server web Aruba per prevenire attacchi informatici o abusi.
                  <span class="block mt-1 font-semibold text-ink/70">Base giuridica: Legittimo interesse alla sicurezza informatica (Art. 6.1.f GDPR).</span>
                </p>
              </div>
            </div>
          </div>
        </article>

        <!-- 3. Cookie Policy & LocalStorage / Cache -->
        <article class="bg-[#F0ECE5] rounded-[26px] p-7 sm:p-9 border border-black shadow-[0_0_20px_rgba(0,0,0,0.06)] reveal">
          <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-brand/10 text-brand flex items-center justify-center font-bold text-lg">
              <i class="fa-solid fa-cookie-bite"></i>
            </div>
            <div>
              <span class="text-[11px] font-extrabold uppercase tracking-widest text-brand font-display block">SEZIONE 3</span>
              <h2 class="font-display font-black text-xl sm:text-2xl text-ink">Informativa Cookie e Archiviazione Locale (Cache & LocalStorage)</h2>
            </div>
          </div>
          <div class="text-[#444850] text-sm sm:text-[15px] leading-relaxed space-y-4 font-normal pt-2 border-t border-black/10">
            <p>
              I cookie sono piccoli file di testo inviati dal sito al browser dell'utente. Il Web Storage (HTML5 LocalStorage) è una tecnologia che permette di memorizzare informazioni direttamente sul dispositivo dell'utente, migliorando sensibilmente velocità e stabilità di navigazione.
            </p>
            <p>
              In ottemperanza alle <strong>Linee Guida del Garante per la Protezione dei Dati Personali</strong> del 10 giugno 2021, questo sito web adotta il principio di <em>Privacy by Design and by Default</em>: nessun cookie di profilazione o tracciamento commerciale invasivo viene installato.
            </p>

            <!-- Table of Cookies & Local Storage -->
            <div class="overflow-x-auto rounded-2xl border border-black/10 bg-white/60 backdrop-blur-sm mt-4">
              <table class="w-full text-left text-xs sm:text-sm">
                <thead>
                  <tr class="bg-black/5 border-b border-black/10 font-display font-bold text-ink">
                    <th class="p-3.5">Nome Strumento</th>
                    <th class="p-3.5">Tipologia</th>
                    <th class="p-3.5">Fornitore</th>
                    <th class="p-3.5">Durata</th>
                    <th class="p-3.5">Finalità</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-black/5 text-[#444850]">
                  <tr>
                    <td class="p-3.5 font-mono font-bold text-ink">hk_cookie_consent</td>
                    <td class="p-3.5"><span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[11px] font-bold">Tecnico Essenziale</span></td>
                    <td class="p-3.5">HK Garage (Prima parte)</td>
                    <td class="p-3.5">6 Mesi</td>
                    <td class="p-3.5">Memorizza la scelta dell'utente sul banner di consenso (Accettato / Rifiutato).</td>
                  </tr>
                  <tr>
                    <td class="p-3.5 font-mono font-bold text-ink">hk_slots_[data]</td>
                    <td class="p-3.5"><span class="px-2 py-0.5 rounded bg-sky-100 text-sky-800 text-[11px] font-bold">Cache / LocalStorage</span></td>
                    <td class="p-3.5">HK Garage (Prima parte)</td>
                    <td class="p-3.5">5 Minuti (TTL)</td>
                    <td class="p-3.5">Cache temporanea degli orari liberi per non sovraccaricare il database durante la compilazione della prenotazione.</td>
                  </tr>
                  <tr>
                    <td class="p-3.5 font-mono font-bold text-ink">PHPSESSID</td>
                    <td class="p-3.5"><span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[11px] font-bold">Tecnico Essenziale</span></td>
                    <td class="p-3.5">HK Garage (Prima parte)</td>
                    <td class="p-3.5">Sessione</td>
                    <td class="p-3.5">Identificatore di sessione PHP standard per garantire la sicurezza del modulo e la protezione CSRF.</td>
                  </tr>
                  <tr>
                    <td class="p-3.5 font-mono font-bold text-ink">Google Maps Embed</td>
                    <td class="p-3.5"><span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-[11px] font-bold">Terza Parte</span></td>
                    <td class="p-3.5">Google Ireland Ltd.</td>
                    <td class="p-3.5">Variabile</td>
                    <td class="p-3.5">Visualizzazione della mappa geografica interattiva per raggiungere l'officina a Villa Landri.</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <p class="text-xs text-[#555B66] pt-1">
              <strong>Come disabilitare i cookie dal browser:</strong> Puoi configurare il tuo browser per bloccare o cancellare i cookie in qualsiasi momento tramite le impostazioni di Chrome, Firefox, Safari, Edge o Opera. Tieni presente che la disabilitazione totale dei cookie tecnici potrebbe compromettere il funzionamento del sistema di prenotazione online.
            </p>
          </div>
        </article>

        <!-- 4. Diritti dell'Interessato -->
        <article class="bg-[#F0ECE5] rounded-[26px] p-7 sm:p-9 border border-black shadow-[0_0_20px_rgba(0,0,0,0.06)] reveal">
          <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-black/5 text-brand flex items-center justify-center font-bold text-lg">
              <i class="fa-solid fa-user-check"></i>
            </div>
            <div>
              <span class="text-[11px] font-extrabold uppercase tracking-widest text-ink/50 font-display block">SEZIONE 4</span>
              <h2 class="font-display font-black text-xl sm:text-2xl text-ink">Diritti dell'Interessato (Artt. 15-22 GDPR)</h2>
            </div>
          </div>
          <div class="text-[#444850] text-sm sm:text-[15px] leading-relaxed space-y-3 font-normal pt-2 border-t border-black/10">
            <p>
              In qualità di interessato, il Regolamento UE 2016/679 ti conferisce i seguenti diritti esercitabili in ogni momento senza formalità:
            </p>
            <ul class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs sm:text-sm pt-1">
              <li class="p-3 rounded-xl bg-black/[0.02] border border-black/5 flex items-start gap-2">
                <i class="fa-solid fa-check text-brand text-xs mt-1"></i>
                <span><strong>Diritto di accesso (Art. 15):</strong> Ottenere conferma dell'esistenza dei tuoi dati e riceverne copia.</span>
              </li>
              <li class="p-3 rounded-xl bg-black/[0.02] border border-black/5 flex items-start gap-2">
                <i class="fa-solid fa-check text-brand text-xs mt-1"></i>
                <span><strong>Diritto di rettifica (Art. 16):</strong> Richiedere l'aggiornamento o la correzione dei dati inesatti.</span>
              </li>
              <li class="p-3 rounded-xl bg-black/[0.02] border border-black/5 flex items-start gap-2">
                <i class="fa-solid fa-check text-brand text-xs mt-1"></i>
                <span><strong>Diritto alla cancellazione (Art. 17):</strong> Richiedere la cancellazione dei dati non più necessari (diritto all'oblio).</span>
              </li>
              <li class="p-3 rounded-xl bg-black/[0.02] border border-black/5 flex items-start gap-2">
                <i class="fa-solid fa-check text-brand text-xs mt-1"></i>
                <span><strong>Diritto di limitazione (Art. 18):</strong> Richiedere la limitazione del trattamento in casi specifici.</span>
              </li>
              <li class="p-3 rounded-xl bg-black/[0.02] border border-black/5 flex items-start gap-2">
                <i class="fa-solid fa-check text-brand text-xs mt-1"></i>
                <span><strong>Diritto alla portabilità (Art. 20):</strong> Ricevere i tuoi dati in un formato strutturato e leggibile da dispositivo automatico.</span>
              </li>
              <li class="p-3 rounded-xl bg-black/[0.02] border border-black/5 flex items-start gap-2">
                <i class="fa-solid fa-check text-brand text-xs mt-1"></i>
                <span><strong>Diritto di opposizione e reclamo:</strong> Opporsi al trattamento o proporre reclamo all'Autorità Garante per la Protezione dei Dati Personali (<a href="https://www.garanteprivacy.it" target="_blank" rel="noopener" class="text-brand underline font-bold">www.garanteprivacy.it</a>).</span>
              </li>
            </ul>

            <div class="mt-4 pt-3 border-t border-black/10">
              <p class="text-xs text-[#555B66]">
                Per esercitare i tuoi diritti, puoi inviare una comunicazione scritta a <strong>HK Garage</strong> tramite email a <a href="mailto:info@hkgarage.it" class="text-brand font-bold underline">info@hkgarage.it</a> oppure via raccomandata A/R all'indirizzo dell'officina: <em>Via dei Livelli di Sopra, 3A - 24060 Villa Landri (BG)</em>.
              </p>
            </div>
          </div>
        </article>

      </div>

    </div>
  </main>

</div>

<!-- Home Page CTA & Contact Section -->

<?php require_once __DIR__ . '/includes/cta-section.php'; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
