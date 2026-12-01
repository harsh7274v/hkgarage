<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = "Privacy & Cookie Policy | HK Garage";

require_once __DIR__ . '/includes/header.php';
?>

<!-- Privacy & Cookie Policy Page (Pure White, Box-Free Editorial Layout) -->
<div class="bg-white min-h-screen">

  <!-- Hero Header Section -->
  <section class="pt-32 sm:pt-36 lg:pt-40 pb-10 lg:pb-14">
    <div class="max-w-5xl mx-auto px-5 lg:px-8">
      <div class="max-w-3xl">
        <div class="inline-flex items-center gap-2 mb-3.5 reveal">
          <span class="w-8 h-1 bg-brand rounded-full"></span>
          <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">INFORMATIVA PRIVACY &amp; COOKIE</span>
        </div>

        <h1 class="font-display font-black text-ink text-4xl sm:text-5xl lg:text-[54px] leading-[1.03] tracking-tight mb-4 reveal delay-100">
          Trasparenza e tutela dei tuoi dati
        </h1>

        <p class="text-ink text-base sm:text-lg leading-relaxed font-normal reveal delay-200">
          Informativa estesa sul trattamento dei dati personali e sull'utilizzo di cookie e archiviazione locale ai sensi del Regolamento UE 2016/679 (GDPR) e delle Linee Guida del Garante Privacy.
        </p>
      </div>
    </div>
  </section>

  <!-- Main Policy Content (Box-Free Editorial Stack) -->
  <main class="pb-20 lg:pb-28">
    <div class="max-w-5xl mx-auto px-5 lg:px-8">

      <!-- Interactive Consent Manager (Open, No Box) -->
      <div class="pb-12 mb-12 border-b border-ink/10 reveal">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
          <div>
            <div class="inline-flex items-center gap-2 mb-2">
              <span class="w-2 h-2 rounded-full bg-brand animate-pulse"></span>
              <span class="text-xs font-black text-brand tracking-[0.18em] uppercase font-display">IL TUO CONSENSO ATTUALE</span>
            </div>
            <h2 class="font-display font-black text-2xl sm:text-3xl text-ink tracking-tight mb-2">
              Gestione Preferenze Cookie &amp; Cache
            </h2>
            <p class="text-ink text-sm max-w-xl">
              Puoi modificare o revocare la tua scelta in qualsiasi momento. Lo stato attuale del tuo consenso memorizzato nel browser è:
            </p>
            <div class="mt-3" id="currentConsentStatus">
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-neutral-100 text-ink font-bold text-xs">
                <i class="fa-solid fa-clock"></i> In caricamento...
              </span>
            </div>
          </div>

          <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
            <button
              type="button"
              onclick="acceptAllCookies()"
              class="h-11 px-6 rounded-full bg-brand hover:bg-brand-dark text-white font-bold text-xs sm:text-sm shadow-lg shadow-brand/20 transition-all hover:scale-105 active:scale-95 flex items-center justify-center gap-2 cursor-pointer"
            >
              <i class="fa-solid fa-check text-xs"></i>
              <span>Accetta tutti</span>
            </button>
            <button
              type="button"
              onclick="rejectNonEssentialCookies()"
              class="h-11 px-5 rounded-full bg-neutral-100 hover:bg-neutral-200 text-ink font-bold text-xs sm:text-sm transition-colors flex items-center justify-center gap-2 cursor-pointer"
            >
              <i class="fa-solid fa-xmark text-xs"></i>
              <span>Rifiuta non necessari</span>
            </button>
            <button
              type="button"
              onclick="openCookieBanner()"
              class="h-11 px-5 rounded-full border border-ink/15 bg-white text-ink hover:bg-ink hover:text-white font-bold text-xs sm:text-sm transition-all flex items-center justify-center gap-2 cursor-pointer"
            >
              <i class="fa-solid fa-gear text-xs"></i>
              <span>Riapri banner</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Policy Sections Stack (Zero Boxes) -->
      <div class="divide-y divide-ink/10">

        <!-- 1. Titolare del Trattamento -->
        <article class="py-10 first:pt-0 reveal">
          <div class="flex items-center gap-3.5 mb-5">
            <div class="w-10 h-10 rounded-2xl bg-brand/10 text-brand flex items-center justify-center font-bold text-base flex-shrink-0">
              <i class="fa-solid fa-building-user"></i>
            </div>
            <div>
              <span class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-ink font-display block">SEZIONE 1</span>
              <h2 class="font-display font-black text-2xl sm:text-3xl text-ink tracking-tight">Titolare del Trattamento dei Dati</h2>
            </div>
          </div>
          <div class="text-ink text-sm sm:text-base leading-relaxed space-y-4 font-normal">
            <p>
              Il Titolare del trattamento dei dati raccolti tramite questo sito web è:
            </p>
            <div class="border-l-2 border-brand pl-5 py-1 text-ink">
              <p class="font-bold font-display text-lg text-ink mb-1">HK Garage di Harshit &amp; Karan</p>
              <p class="text-sm text-ink leading-relaxed">
                <strong>Sede Operativa:</strong> Via dei Livelli di Sopra, 3A &bull; 24060 Villa Landri (BG) - Italia<br>
                <strong>Partita IVA:</strong> IT01234567890<br>
                <strong>Telefono &amp; WhatsApp:</strong> <a href="tel:+393202819584" class="text-brand hover:underline font-bold">+39 320 281 9584</a><br>
                <strong>Email Titolare:</strong> <a href="mailto:info@hkgarage.it" class="text-brand hover:underline font-bold">info@hkgarage.it</a> / <a href="mailto:hkgarage24@gmail.com" class="text-brand hover:underline font-bold">hkgarage24@gmail.com</a>
              </p>
            </div>
          </div>
        </article>

        <!-- 2. Dati Raccolti e Finalità -->
        <article class="py-12 reveal">
          <div class="flex items-center gap-3.5 mb-5">
            <div class="w-10 h-10 rounded-2xl bg-brand/10 text-brand flex items-center justify-center font-bold text-base flex-shrink-0">
              <i class="fa-solid fa-database"></i>
            </div>
            <div>
              <span class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-ink font-display block">SEZIONE 2</span>
              <h2 class="font-display font-black text-2xl sm:text-3xl text-ink tracking-tight">Dati Personali Trattati e Finalità</h2>
            </div>
          </div>
          <div class="text-ink text-sm sm:text-base leading-relaxed space-y-6 font-normal">
            <p>
              I dati personali trattati tramite questo sito web sono raccolti per finalità determinate, esplicite e legittime:
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-2">
              <div>
                <h4 class="font-display font-bold text-ink text-base mb-1.5 flex items-center gap-2">
                  <i class="fa-solid fa-calendar-check text-brand text-sm"></i>
                  <span>Prenotazione Appuntamenti</span>
                </h4>
                <p class="text-sm text-ink leading-relaxed">
                  Nome, cognome, telefono, email, marca, modello e targa del veicolo. Questi dati sono necessari per gestire la prenotazione, verificare la disponibilità in officina e confermare lo slot.
                  <span class="block mt-1.5 font-semibold text-ink text-xs">Base giuridica: Esecuzione di misure precontrattuali o contrattuali (Art. 6.1.b GDPR).</span>
                </p>
              </div>

              <div>
                <h4 class="font-display font-bold text-ink text-base mb-1.5 flex items-center gap-2">
                  <i class="fa-solid fa-envelope-circle-check text-brand text-sm"></i>
                  <span>Notifiche e Conferme via Email</span>
                </h4>
                <p class="text-sm text-ink leading-relaxed">
                  Invio della ricevuta di conferma della prenotazione con data, orario e dettagli dell'intervento, tramite server di posta sicuro Aruba SMTP.
                  <span class="block mt-1.5 font-semibold text-ink text-xs">Base giuridica: Adempimento del servizio richiesto (Art. 6.1.b GDPR).</span>
                </p>
              </div>

              <div>
                <h4 class="font-display font-bold text-ink text-base mb-1.5 flex items-center gap-2">
                  <i class="fa-solid fa-file-shield text-brand text-sm"></i>
                  <span>Obblighi di Legge e Fiscali</span>
                </h4>
                <p class="text-sm text-ink leading-relaxed">
                  Conservazione dei dati di fatturazione e scheda intervento per adempiere a normative fiscali e tributarie italiane.
                  <span class="block mt-1.5 font-semibold text-ink text-xs">Base giuridica: Obbligo legale al quale è soggetto il Titolare (Art. 6.1.c GDPR).</span>
                </p>
              </div>

              <div>
                <h4 class="font-display font-bold text-ink text-base mb-1.5 flex items-center gap-2">
                  <i class="fa-solid fa-shield-halved text-brand text-sm"></i>
                  <span>Sicurezza del Sito e Server</span>
                </h4>
                <p class="text-sm text-ink leading-relaxed">
                  Indirizzi IP e log tecnici generati automaticamente dai server web Aruba per prevenire attacchi informatici o abusi.
                  <span class="block mt-1.5 font-semibold text-ink text-xs">Base giuridica: Legittimo interesse alla sicurezza informatica (Art. 6.1.f GDPR).</span>
                </p>
              </div>
            </div>
          </div>
        </article>

        <!-- 3. Cookie Policy & LocalStorage / Cache -->
        <article class="py-12 reveal">
          <div class="flex items-center gap-3.5 mb-5">
            <div class="w-10 h-10 rounded-2xl bg-brand/10 text-brand flex items-center justify-center font-bold text-base flex-shrink-0">
              <i class="fa-solid fa-cookie-bite"></i>
            </div>
            <div>
              <span class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-brand font-display block">SEZIONE 3</span>
              <h2 class="font-display font-black text-2xl sm:text-3xl text-ink tracking-tight">Informativa Cookie e Archiviazione Locale (Cache &amp; LocalStorage)</h2>
            </div>
          </div>
          <div class="text-ink text-sm sm:text-base leading-relaxed space-y-5 font-normal">
            <p>
              I cookie sono piccoli file di testo inviati dal sito al browser dell'utente. Il Web Storage (HTML5 LocalStorage) è una tecnologia che permette di memorizzare informazioni direttamente sul dispositivo dell'utente, migliorando sensibilmente velocità e stabilità di navigazione.
            </p>
            <p>
              In ottemperanza alle <strong>Linee Guida del Garante per la Protezione dei Dati Personali</strong> del 10 giugno 2021, questo sito web adotta il principio di <em>Privacy by Design and by Default</em>: nessun cookie di profilazione o tracciamento commerciale invasivo viene installato.
            </p>

            <!-- Clean Borderless Table (Mobile Scroll-Safe) -->
            <div class="overflow-x-auto pt-2 -mx-5 px-5 sm:mx-0 sm:px-0">
              <table class="w-full min-w-[600px] text-left text-xs sm:text-sm border-collapse">
                <thead>
                  <tr class="border-b border-ink/15 font-display font-bold text-ink text-xs uppercase tracking-wider">
                    <th class="py-3.5 pr-4">Nome Strumento</th>
                    <th class="py-3.5 pr-4">Tipologia</th>
                    <th class="py-3.5 pr-4">Fornitore</th>
                    <th class="py-3.5 pr-4">Durata</th>
                    <th class="py-3.5">Finalità</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-ink/10 text-ink">
                  <tr>
                    <td class="py-4 pr-4 font-mono font-bold text-ink">hk_cookie_consent</td>
                    <td class="py-4 pr-4"><span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold">Tecnico Essenziale</span></td>
                    <td class="py-4 pr-4">HK Garage (Prima parte)</td>
                    <td class="py-4 pr-4">6 Mesi</td>
                    <td class="py-4">Memorizza la scelta dell'utente sul banner di consenso (Accettato / Rifiutato).</td>
                  </tr>
                  <tr>
                    <td class="py-4 pr-4 font-mono font-bold text-ink">hk_slots_[data]</td>
                    <td class="py-4 pr-4"><span class="px-2.5 py-1 rounded-full bg-sky-50 text-sky-700 text-[11px] font-bold">Cache / LocalStorage</span></td>
                    <td class="py-4 pr-4">HK Garage (Prima parte)</td>
                    <td class="py-4 pr-4">5 Minuti (TTL)</td>
                    <td class="py-4">Cache temporanea degli orari liberi per non sovraccaricare il database durante la compilazione della prenotazione.</td>
                  </tr>
                  <tr>
                    <td class="py-4 pr-4 font-mono font-bold text-ink">PHPSESSID</td>
                    <td class="py-4 pr-4"><span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold">Tecnico Essenziale</span></td>
                    <td class="py-4 pr-4">HK Garage (Prima parte)</td>
                    <td class="py-4 pr-4">Sessione</td>
                    <td class="py-4">Identificatore di sessione PHP standard per garantire la sicurezza del modulo e la protezione CSRF.</td>
                  </tr>
                  <tr>
                    <td class="py-4 pr-4 font-mono font-bold text-ink">Google Maps Embed</td>
                    <td class="py-4 pr-4"><span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[11px] font-bold">Terza Parte</span></td>
                    <td class="py-4 pr-4">Google Ireland Ltd.</td>
                    <td class="py-4 pr-4">Variabile</td>
                    <td class="py-4">Visualizzazione della mappa geografica interattiva per raggiungere l'officina a Villa Landri.</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <p class="text-xs sm:text-sm text-ink pt-2">
              <strong>Come disabilitare i cookie dal browser:</strong> Puoi configurare il tuo browser per bloccare o cancellare i cookie in qualsiasi momento tramite le impostazioni di Chrome, Firefox, Safari, Edge o Opera. Tieni presente che la disabilitazione totale dei cookie tecnici potrebbe compromettere il funzionamento del sistema di prenotazione online.
            </p>
          </div>
        </article>

        <!-- 4. Diritti dell'Interessato -->
        <article class="py-12 reveal">
          <div class="flex items-center gap-3.5 mb-5">
            <div class="w-10 h-10 rounded-2xl bg-brand/10 text-brand flex items-center justify-center font-bold text-base flex-shrink-0">
              <i class="fa-solid fa-user-check"></i>
            </div>
            <div>
              <span class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-ink font-display block">SEZIONE 4</span>
              <h2 class="font-display font-black text-2xl sm:text-3xl text-ink tracking-tight">Diritti dell'Interessato (Artt. 15-22 GDPR)</h2>
            </div>
          </div>
          <div class="text-ink text-sm sm:text-base leading-relaxed space-y-5 font-normal">
            <p>
              In qualità di interessato, il Regolamento UE 2016/679 ti conferisce i seguenti diritti esercitabili in ogni momento senza formalità:
            </p>
            <ul class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4 text-sm pt-1">
              <li class="flex items-start gap-2.5">
                <i class="fa-solid fa-check text-brand text-xs mt-1.5 flex-shrink-0"></i>
                <span><strong class="text-ink">Diritto di accesso (Art. 15):</strong> Ottenere conferma dell'esistenza dei tuoi dati e riceverne copia.</span>
              </li>
              <li class="flex items-start gap-2.5">
                <i class="fa-solid fa-check text-brand text-xs mt-1.5 flex-shrink-0"></i>
                <span><strong class="text-ink">Diritto di rettifica (Art. 16):</strong> Richiedere l'aggiornamento o la correzione dei dati inesatti.</span>
              </li>
              <li class="flex items-start gap-2.5">
                <i class="fa-solid fa-check text-brand text-xs mt-1.5 flex-shrink-0"></i>
                <span><strong class="text-ink">Diritto alla cancellazione (Art. 17):</strong> Richiedere la cancellazione dei dati non più necessari (diritto all'oblio).</span>
              </li>
              <li class="flex items-start gap-2.5">
                <i class="fa-solid fa-check text-brand text-xs mt-1.5 flex-shrink-0"></i>
                <span><strong class="text-ink">Diritto di limitazione (Art. 18):</strong> Richiedere la limitazione del trattamento in casi specifici.</span>
              </li>
              <li class="flex items-start gap-2.5">
                <i class="fa-solid fa-check text-brand text-xs mt-1.5 flex-shrink-0"></i>
                <span><strong class="text-ink">Diritto alla portabilità (Art. 20):</strong> Ricevere i tuoi dati in un formato strutturato e leggibile da dispositivo automatico.</span>
              </li>
              <li class="flex items-start gap-2.5">
                <i class="fa-solid fa-check text-brand text-xs mt-1.5 flex-shrink-0"></i>
                <span><strong class="text-ink">Diritto di opposizione e reclamo:</strong> Opporsi al trattamento o proporre reclamo all'Autorità Garante per la Protezione dei Dati Personali (<a href="https://www.garanteprivacy.it" target="_blank" rel="noopener" class="text-brand underline font-bold">www.garanteprivacy.it</a>).</span>
              </li>
            </ul>

            <p class="text-xs sm:text-sm text-ink pt-2">
              Per esercitare i tuoi diritti, puoi inviare una comunicazione scritta a <strong class="text-ink">HK Garage</strong> tramite email a <a href="mailto:info@hkgarage.it" class="text-brand font-bold underline">info@hkgarage.it</a> oppure via raccomandata A/R all'indirizzo dell'officina: <em>Via dei Livelli di Sopra, 3A - 24060 Villa Landri (BG)</em>.
            </p>
          </div>
        </article>

      </div>

    </div>
  </main>

</div>

<!-- Home Page CTA & Contact Section -->
<?php require_once __DIR__ . '/includes/cta-section.php'; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
