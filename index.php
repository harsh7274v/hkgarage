<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';

$pageTitle = "HK Garage di Harshit e Karan - Officina Meccanica";

// Fetch latest news from Database (most recent first)
$latestNews = [];
try {
    $db = getDBConnection();
    $stmt = $db->query("SELECT * FROM news ORDER BY published_date DESC, id DESC LIMIT 30");
    $latestNews = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Homepage news fetch error: " . $e->getMessage());
}

if (empty($latestNews)) {
    $latestNews = [
        [
            'id' => 4,
            'title' => 'Auto Elettriche e Ibride',
            'description' => 'Come cambia la manutenzione periodica per i veicoli di nuova generazione. La nostra officina è aggiornata per le nuove tecnologie.',
            'published_date' => '2026-07-28'
        ],
        [
            'id' => 3,
            'title' => 'Aria Condizionata: Quando ricaricare?',
            'description' => 'L\'estate è alle porte. L\'importanza di igienizzare l\'impianto e ricaricare il gas prima che inizino i veri caldi stagionali.',
            'published_date' => '2026-07-20'
        ],
        [
            'id' => 2,
            'title' => 'Novità Revisioni Auto 2026',
            'description' => 'Scopri cosa cambia con le nuove normative sui controlli delle emissioni. Mettiti in regola prima della scadenza per evitare sanzioni.',
            'published_date' => '2026-07-15'
        ]
    ];
}

// Fetch active services
$servicesList = [];
try {
    $db = getDBConnection();
    $stmt = $db->query("SELECT * FROM services WHERE active = 1 ORDER BY id ASC");
    $servicesList = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Homepage services fetch error: " . $e->getMessage());
}

if (empty($servicesList)) {
    $servicesList = [
        [
            'id' => 1,
            'name' => 'Autoriparazioni',
            'description' => 'Riparazioni complete su motore, cambio, frizione e componenti meccaniche con ricambi di qualità.'
        ],
        [
            'id' => 2,
            'name' => 'Tagliandi e Manutenzione',
            'description' => 'Sostituzione olio, filtri e cinghie, oltre a controlli completi di sicurezza.'
        ],
        [
            'id' => 3,
            'name' => 'Elettrauto',
            'description' => 'Diagnosi computerizzata, azzeramento spie, centraline, batterie, alternatori e impianti elettrici.'
        ],
        [
            'id' => 4,
            'name' => 'Centro Revisioni',
            'description' => 'Revisioni ministeriali periodiche, controlli pre-revisione, test emissioni e sicurezza.'
        ],
        [
            'id' => 5,
            'name' => 'Gommista',
            'description' => 'Vendita, montaggio, equilibratura, convergenza e cambio gomme stagionale.'
        ],
        [
            'id' => 6,
            'name' => 'Recupero Stradale',
            'description' => 'Assistenza rapida H24 in caso di guasto, incidente o veicolo fermo, con recupero e trasporto in sicurezza.'
        ]
    ];
}

require_once __DIR__ . '/includes/header.php';
?>

<style>
  :root {
    --hk-bg: #FFFFFF;
    --hk-brand: #E63946;
    --hk-ink: #0F0F10;
  }

  /* ── 3D Pinned Scroll-Story Stage (Light Mode, Store Images Priority #1) ── */
  #hk-scroll-track {
    position: relative;
    height: 440vh;
    background: var(--hk-bg);
  }

  #hk-scroll-stage {
    position: sticky;
    top: 0;
    height: 100vh;
    width: 100%;
    overflow: hidden;
    perspective: 1400px;
    background: var(--hk-bg);
  }

  .hk-3d-world {
    position: absolute;
    inset: 0;
    transform-style: preserve-3d;
    transition: transform 0.18s cubic-bezier(0.22, 1, 0.36, 1);
    will-change: transform;
  }

  .hk-chapter-layer {
    position: absolute;
    inset: 0;
    opacity: 0;
    pointer-events: none;
    transform-style: preserve-3d;
    will-change: opacity, transform;
  }

  .hk-chapter-layer.is-active {
    pointer-events: auto;
  }

  .hk-bg-plate {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    max-width: none;
    object-fit: cover;
    object-position: center;
    transform-origin: center center;
    filter: brightness(0.98) contrast(1.03);
  }

  /* Light Editorial Scrim: high-contrast readable left side, bright clear store photo on right */
  .hk-stage-vignette {
    position: absolute;
    inset: 0;
    z-index: 4;
    pointer-events: none;
    background:
      linear-gradient(to right, rgba(255, 255, 255, 0.96) 0%, rgba(255, 255, 255, 0.84) 40%, rgba(255, 255, 255, 0.25) 75%, rgba(255, 255, 255, 0.12) 100%),
      linear-gradient(to bottom, rgba(255, 255, 255, 0.72) 0%, transparent 22%, transparent 78%, #FFFFFF 100%);
  }

  /* Floating 3D Storefront Card */
  .hk-float-plate {
    transform-style: preserve-3d;
    box-shadow: 0 28px 65px rgba(15, 15, 16, 0.24);
    will-change: transform, opacity;
  }

  /* Chapter Rail */
  .hk-chapter-rail {
    position: absolute;
    right: 1.5rem;
    top: 50%;
    transform: translateY(-50%);
    z-index: 30;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
  }

  .hk-rail-dot {
    width: 10px;
    height: 10px;
    border-radius: 9999px;
    background: rgba(15, 15, 16, 0.22);
    border: 1px solid rgba(15, 15, 16, 0.35);
    transition: all 0.35s ease;
    cursor: pointer;
  }

  .hk-rail-dot.active {
    height: 30px;
    background: var(--hk-brand);
    border-color: var(--hk-brand);
    box-shadow: 0 0 14px rgba(230, 57, 70, 0.45);
  }

  /* Scroll cue */
  .hk-scroll-cue {
    position: absolute;
    bottom: 24px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 25;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    color: rgba(15, 15, 16, 0.65);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.26em;
    text-transform: uppercase;
    transition: opacity 0.4s ease;
    pointer-events: none;
  }

  .hk-scroll-cue::after {
    content: "";
    width: 1px;
    height: 28px;
    background: linear-gradient(to bottom, var(--hk-brand), transparent);
    animation: hkCue 1.8s ease-in-out infinite;
  }

  @keyframes hkCue {
    0%, 100% { transform: translateY(0); opacity: 1; }
    50% { transform: translateY(7px); opacity: 0.35; }
  }

  /* ── 3D Interactive Service & Gallery Cards (Light Mode) ── */
  .hk-tilt-card {
    transform-style: preserve-3d;
    transition: box-shadow 0.3s ease, border-color 0.3s ease;
    will-change: transform;
  }

  .hk-tilt-card:hover {
    box-shadow: 0 22px 45px rgba(15, 15, 16, 0.14);
  }

  @media (prefers-reduced-motion: reduce) {
    #hk-scroll-track {
      height: auto;
    }
    #hk-scroll-stage {
      position: relative;
      height: auto;
      min-height: 90vh;
    }
    .hk-chapter-layer {
      position: relative;
      opacity: 1 !important;
      transform: none !important;
      min-height: 75vh;
    }
    .hk-chapter-rail,
    .hk-scroll-cue {
      display: none;
    }
    .hk-sd-parallax,
    .hk-sd-reveal {
      animation: none !important;
      opacity: 1 !important;
      transform: none !important;
    }
  }

  @media (max-width: 768px) {
    #hk-scroll-track {
      height: 360vh;
    }
    .hk-chapter-rail {
      right: 0.75rem;
    }
    .hk-stage-vignette {
      background:
        linear-gradient(to bottom, rgba(255, 255, 255, 0.90) 0%, rgba(255, 255, 255, 0.72) 55%, rgba(255, 255, 255, 0.94) 100%);
    }
  }
</style>

  <!-- =========================================================
       1. HERO SECTION (1st Slide Only — Store Exterior & Signage)
       ========================================================= -->
  <section id="home" aria-label="HK Garage Store & Workshop" class="relative min-h-[82vh] lg:min-h-screen flex items-center overflow-hidden bg-paper">
    <img
      src="assets/store/store-exterior-wide.webp"
      alt="Sede esterna HK Garage a Villa Landri con insegna ufficiale"
      class="hk-bg-plate"
      data-speed="clamp(0.75)"
      fetchpriority="high"
    />
    <div class="hk-stage-vignette"></div>

    <div class="relative z-10 w-full max-w-7xl mx-auto px-5 lg:px-8 pt-24 pb-12 lg:pt-28 lg:pb-16 flex items-center">
      <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-center w-full">

        <!-- Left Copy -->
        <div class="lg:col-span-6">
          <div class="inline-flex items-center gap-2.5 mb-6">
            <span class="w-2 h-2 rounded-full bg-brand animate-pulse"></span>
            <span class="text-[11px] font-extrabold text-ink tracking-[0.18em] uppercase font-display">
       HK Garage - Officina meccanica a Villa Landri (BG)
            </span>
          </div>

          <h1 class="font-display font-black uppercase text-ink text-[42px] sm:text-5xl md:text-6xl lg:text-[64px] xl:text-[74px] leading-[0.94] tracking-tight">
            <span class="block">La tua auto,</span>
            <span class="block">nelle mani <span class="text-brand">giuste</span></span>
          </h1>

          <p class="mt-5 text-base sm:text-lg text-ink/80 max-w-xl leading-relaxed font-medium">
             Scopri la nostra sede operativa: riparazioni meccaniche, diagnosi elettronica 4.0,
            centro revisioni e gommista sotto un unico tetto.
          </p>

          <div class="mt-7 flex flex-wrap items-center gap-4">
            <button onclick="openBookingModal()" class="h-12 sm:h-14 px-7 sm:px-8 rounded-none bg-brand hover:bg-brand-dark text-white mono-label font-bold text-xs sm:text-sm shadow-xl shadow-brand/25 transition-all hover:scale-[1.02] active:scale-95 flex items-center gap-3 group cursor-pointer">
              <span>Prenota un intervento</span>
              <i class="fa-solid fa-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
            </button>
            <a href="#servizi" class="h-12 sm:h-14 px-7 sm:px-8 rounded-none border border-ink/25 bg-paper/90 hover:bg-white hover:border-ink text-ink mono-label font-bold text-xs sm:text-sm inline-flex items-center transition-all">
              Scopri i servizi
            </a>
          </div>

          <!-- Trust Badges -->
          <div class="mt-8 flex flex-wrap items-center gap-6">
            <div class="flex items-center gap-3">
              <div class="flex -space-x-2">
                <div class="w-9 h-9 rounded-full border-2 border-white bg-brand text-white flex items-center justify-center font-bold text-xs font-display shadow-sm">HK</div>
                <div class="w-9 h-9 rounded-full border-2 border-white bg-ink text-white flex items-center justify-center font-bold text-xs font-display shadow-sm">BG</div>
                <div class="w-9 h-9 rounded-full border-2 border-white bg-amber-400 text-ink flex items-center justify-center font-bold text-xs shadow-sm"><i class="fa-solid fa-star"></i></div>
              </div>
              <div>
                <div class="flex items-center gap-1 text-amber-500 text-xs font-bold">
                  <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                  <span class="ml-1 text-sm font-black text-ink font-display">4.9</span>
                </div>
                <div class="text-xs font-semibold text-ink/70">+2000 clienti soddisfatti</div>
              </div>
            </div>
            <div class="h-7 w-px bg-ink/15 hidden sm:block"></div>
            <div class="flex items-center gap-2 text-sm text-ink font-semibold">
              <i class="fa-solid fa-shield-halved text-emerald-600 text-base"></i>
                  <span>Garanzia 6 mesi</span>
            </div>
          </div>
        </div>

        <!-- Right 3D Floating Storefront Signage Plate (Blueprint Frame + Auto-Cycling) -->
        <div class="lg:col-span-6 hidden lg:block" style="transform: translateZ(55px);" data-speed="clamp(1.1)" data-lag="0.16">
          <div class="hk-float-plate relative rounded-none overflow-hidden bg-paper/90 backdrop-blur-xl p-2 border border-techline shadow-2xl">
            <span class="absolute top-0 left-0 w-4 h-4 border-l-2 border-t-2 border-brand z-30 pointer-events-none"></span>
            <span class="absolute bottom-0 right-0 w-4 h-4 border-r-2 border-b-2 border-brand z-30 pointer-events-none"></span>
            <div class="relative rounded-none overflow-hidden bg-black/10 aspect-[11/10]">
              <img
                data-hero-slide="0"
                src="assets/store/store-signage-corner.webp"
                alt="HK Garage Villa Landri - Sede & Officina"
                class="absolute inset-0 w-full h-full object-cover transition-all duration-1000 ease-out opacity-100 scale-100 z-10"
              />
              <img
                data-hero-slide="1"
                src="assets/store/hero_2.webp"
                alt="HK Garage Villa Landri - Piazzale & Baia"
                class="absolute inset-0 w-full h-full object-cover transition-all duration-1000 ease-out opacity-0 scale-105 z-0"
              />
              <img
                data-hero-slide="2"
                src="assets/store/hero_3.webp"
                alt="HK Garage Villa Landri - Insegna & Officina"
                class="absolute inset-0 w-full h-full object-cover transition-all duration-1000 ease-out opacity-0 scale-105 z-0"
              />
              <div class="absolute inset-0 z-20 bg-gradient-to-t from-black/80 via-black/15 to-transparent pointer-events-none"></div>
              <div class="absolute bottom-5 left-5 right-5 z-20 flex items-end justify-between gap-4">
              <div class="text-white font-display font-black text-lg leading-tight mt-0.5">Via dei Livelli di Sopra 3A, Villa Landri (BG)</div>
                <div class="flex items-center gap-2">
                  
                  <button
                    type="button"
                    id="heroRightNextBtn"
                    aria-label="Cambia foto sede"
                    class="w-8 h-8 rounded-none bg-paper hover:bg-brand text-ink hover:text-white border border-techline flex items-center justify-center transition-all hover:scale-105 active:scale-95 cursor-pointer"
                  >
                    <i class="fa-solid fa-arrow-right text-[11px]"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Live Workshop Telemetry Status Bar -->
  <?php
    $tz = new DateTimeZone('Europe/Rome');
    $now = new DateTime('now', $tz);
    $dayOfWeek = (int)$now->format('w');
    $timeNum = (int)$now->format('Hi');
    
    $isShopOpen = false;
    if ($dayOfWeek >= 1 && $dayOfWeek <= 5) {
      if (($timeNum >= 800 && $timeNum < 1230) || ($timeNum >= 1400 && $timeNum < 1900)) {
        $isShopOpen = true;
      }
    } elseif ($dayOfWeek === 6) {
      if ($timeNum >= 800 && $timeNum < 1200) {
        $isShopOpen = true;
      }
    }
  ?>
  <div class="bg-metallic-dark text-white py-3.5 relative z-20 shadow-lg">
    <div class="max-w-7xl mx-auto px-5 lg:px-8 flex flex-wrap items-center justify-between gap-4 text-xs font-semibold">
      <div class="flex items-center gap-3">
        <?php if ($isShopOpen): ?>
          <span class="relative flex h-3 w-3">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
          </span>
          <span class="font-display font-black tracking-wider text-emerald-400">OFFICINA APERTA:</span>
        <?php else: ?>
          <span class="relative flex h-3 w-3">
            <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
          </span>
          <span class="font-display font-black tracking-wider text-red-400">OFFICINA CHIUSA:</span>
        <?php endif; ?>
        <span class="text-white/70 font-medium">Villa Landri (BG)</span>
      </div>

      <div class="hidden md:flex items-center gap-8 text-white/75">
        <div class="flex items-center gap-2">
          <i class="fa-solid fa-microchip text-brand"></i>
          <span>Diagnosi ECU 4.0: <strong class="text-white font-bold">Multimarca</strong></span>
        </div>
        <div class="flex items-center gap-2">
          <i class="fa-solid fa-shield-halved text-emerald-400"></i>
          <span>Garanzia Riparazione: <strong class="text-white font-bold">12 Mesi</strong></span>
        </div>
      </div>

      <button onclick="openBookingModal()" class="inline-flex items-center gap-2 text-brand hover:text-white font-extrabold transition-colors cursor-pointer">
        <span>Prenota un check-up rapido</span>
        <i class="fa-solid fa-arrow-right text-[10px]"></i>
      </button>
    </div>
  </div>

  <!-- =========================================================
       1. BRAND MARQUEE (Exact Provided Industrial Typography)
       ========================================================= -->
  <section data-testid="brands-marquee-section" class="relative py-10 sm:py-14 bg-paper border-b border-ink/10">
    <?php
    $brandsLuxury = ["Ferrari", "Lamborghini", "Maserati", "Porsche", "Alfa Romeo", "Audi", "BMW", "Mercedes", "Bentley", "Aston Martin"];
    $brandsDaily = ["Fiat", "Volkswagen", "Peugeot", "Renault", "Ford", "Toyota", "BYD", "Omoda", "Jaecoo", "XPeng", "MG", "DR", "Citroën", "Opel", "SEAT", "Škoda", "Volvo", "Hyundai", "Kia", "Nissan", "Jeep", "MINI"];
    ?>
    <div class="py-6 sm:py-8">
      <p class="mono-label text-[10px] text-inkmut px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto mb-4">
        Lavoriamo su tutte le principali marche — marchi di lusso, sportive &amp; premium
      </p>
      <div class="hk-marquee overflow-hidden border-y border-ink/10 py-4 sm:py-5">
        <div class="hk-marquee-track items-center" style="--dur: 44s;">
          <?php for ($rep = 0; $rep < 2; $rep++): ?>
            <?php foreach ($brandsLuxury as $b): ?>
              <span class="flex items-center shrink-0">
                <span class="font-display font-extrabold uppercase text-ink/80 hover:text-orange transition-colors px-6 sm:px-8 text-3xl sm:text-5xl tracking-tight">
                  <?php echo htmlspecialchars($b); ?>
                </span>
                <span class="bg-orange w-2 h-2"></span>
              </span>
            <?php endforeach; ?>
          <?php endfor; ?>
        </div>
      </div>
    </div>

    <div class="py-6 sm:py-8">
      <p class="mono-label text-[10px] text-inkmut px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto mb-4">
        Marchi commerciali &amp; auto di tutti i giorni
      </p>
      <div class="hk-marquee overflow-hidden border-y border-ink/10 py-4 sm:py-5">
        <div class="hk-marquee-track reverse items-center" style="--dur: 52s;">
          <?php for ($rep = 0; $rep < 2; $rep++): ?>
            <?php foreach ($brandsDaily as $b): ?>
              <span class="flex items-center shrink-0">
                <span class="font-display font-extrabold uppercase text-ink/80 hover:text-orange transition-colors px-6 sm:px-8 text-xl sm:text-2xl tracking-wide">
                  <?php echo htmlspecialchars($b); ?>
                </span>
                <span class="bg-orange w-1.5 h-1.5"></span>
              </span>
            <?php endforeach; ?>
          <?php endfor; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       2. SERVICES SECTION (01 / I NOSTRI SERVIZI)
       ========================================================= -->
  <section id="servizi" data-testid="services-section" class="scroll-mt-20 py-20 sm:py-28 lg:py-32 bg-paper">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-12 sm:mb-16">
        <div class="mb-4 flex items-center gap-4">
          <span class="mono-label text-[11px] text-orange">01 / I nostri servizi</span>
          <span class="h-px flex-1 bg-ink/15"></span>
        </div>
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
          <h2 class="font-display font-extrabold uppercase tracking-tight leading-[0.95] text-4xl sm:text-5xl lg:text-6xl">
            Ogni servizio<br />per la tua auto
          </h2>
          <a
            href="#contatti"
            data-testid="services-general-cta"
            class="mono-label text-[10px] text-orange hover:text-orange-deep transition-colors whitespace-nowrap"
          >
            Richiedi preventivo →
          </a>
        </div>
      </div>
    </div>

    <?php
    $curatedServices = [
      [
        'id' => 'autoriparazioni',
        'num' => '01',
        'name' => 'Autoriparazioni',
        'estimate' => 'Consegna in 24-48 ore',
        'image' => 'assets/services/service-01.webp',
        'features' => ['Motore, cambio e frizione', 'Riparazioni meccaniche complete', 'Ricambi di qualità certificata'],
      ],
      [
        'id' => 'tagliandi',
        'num' => '02',
        'name' => 'Tagliandi e Manutenzione',
        'estimate' => 'Consegna in 24 ore',
        'image' => 'assets/services/service-02.webp',
        'features' => ['Cambio olio e filtri', 'Sostituzione cinghie', 'Controlli completi di sicurezza'],
      ],
      [
        'id' => 'elettrauto',
        'num' => '03',
        'name' => 'Elettrauto',
        'estimate' => 'Esito in giornata (30 min)',
        'image' => 'assets/services/service-03.webp',
        'features' => ['Diagnosi computerizzata ECU', 'Azzeramento spie e anomalie', 'Batterie, alternatori e impianti'],
      ],
      [
        'id' => 'revisioni',
        'num' => '04',
        'name' => 'Centro Revisioni',
        'estimate' => 'Appuntamento rapido',
        'image' => 'assets/services/service-04.webp',
        'features' => ['Revisioni ministeriali periodiche', 'Controlli pre-revisione', 'Test emissioni e sicurezza'],
      ],
      [
        'id' => 'gommista',
        'num' => '05',
        'name' => 'Gommista',
        'estimate' => 'Intervento in 1 ora',
        'image' => 'assets/services/service-05.webp',
        'features' => ['Cambio gomme stagionale', 'Convergenza & assetto 3D', 'Equilibratura laser'],
      ],
      [
        'id' => 'recupero',
        'num' => '06',
        'name' => 'Recupero Stradale',
        'estimate' => 'Assistenza H24',
        'image' => 'assets/services/service-06.webp',
        'features' => ['Assistenza rapida H24', 'Recupero veicolo fermo', 'Trasporto in totale sicurezza'],
      ]
    ];
    ?>

    <div>
      <?php foreach ($curatedServices as $s): ?>
        <article
          data-testid="service-card-<?php echo htmlspecialchars($s['id']); ?>"
          onclick="openBookingModal('<?php echo htmlspecialchars($s['name'], ENT_QUOTES); ?>')"
          class="group relative border-t border-ink/15 last:border-b overflow-hidden cursor-pointer"
        >
          <!-- Hover Sweep -->
          <div class="absolute inset-0 bg-ink origin-bottom scale-y-0 group-hover:scale-y-100 transition-transform duration-500 ease-out pointer-events-none"></div>

          <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 grid grid-cols-[64px_1fr_auto] md:grid-cols-[110px_1.1fr_1.4fr_64px] items-start gap-4 md:gap-8 group-hover:text-paper transition-colors duration-300">
            <span class="font-mono text-orange text-sm pt-2"><?php echo $s['num']; ?></span>
            <div>
              <h3 class="font-display font-extrabold uppercase tracking-tight text-3xl sm:text-4xl leading-none">
                <?php echo htmlspecialchars($s['name']); ?>
              </h3>
              <p class="md:hidden mt-3 text-xs mono-label text-inkmut group-hover:text-paper/60">
                <?php echo htmlspecialchars($s['estimate']); ?>
              </p>
            </div>
            <ul class="hidden md:flex flex-col gap-2 pt-1">
              <?php foreach ($s['features'] as $f): ?>
                <li class="flex items-center gap-3 text-sm text-inkmut group-hover:text-paper/75 transition-colors">
                  <span class="w-1.5 h-1.5 bg-orange shrink-0"></span>
                  <span><?php echo htmlspecialchars($f); ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
            <span class="hidden md:flex w-12 h-12 border border-ink/20 group-hover:border-orange items-center justify-center text-xl transition-colors group-hover:text-orange">
              →
            </span>
          </div>

          <!-- Hover Floating Image -->
          <img
            src="<?php echo htmlspecialchars($s['image']); ?>"
            alt="<?php echo htmlspecialchars($s['name']); ?>"
            loading="lazy"
            decoding="async"
            class="hidden md:block absolute right-40 bottom-4 w-52 xl:w-60 aspect-[4/3] object-cover border-4 border-paper shadow-2xl pointer-events-none opacity-0 translate-y-5 -rotate-4 group-hover:opacity-100 group-hover:translate-y-0 group-hover:-rotate-3 transition-all duration-500 ease-out"
          />

          <!-- Mobile Bullets -->
          <div class="md:hidden relative px-4 sm:px-6 pb-8 -mt-2">
            <ul class="flex flex-col gap-1.5">
              <?php foreach ($s['features'] as $f): ?>
                <li class="flex items-center gap-3 text-sm text-inkmut group-hover:text-paper/75 transition-colors">
                  <span class="w-1.5 h-1.5 bg-orange shrink-0"></span>
                  <span><?php echo htmlspecialchars($f); ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- =========================================================
       3. SERVICE CALCULATOR (02 / CALCOLATORE SERVIZIO)
       ========================================================= -->
  <section id="calcolatore" data-testid="service-calculator-section" class="scroll-mt-20 py-20 sm:py-28 bg-papercard/60 border-y border-ink/10 bg-blueprint">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-12 sm:mb-16">
        <div class="mb-4 flex items-center gap-4">
          <span class="mono-label text-[11px] text-orange">02 / Calcolatore servizio</span>
          <span class="h-px flex-1 bg-ink/15"></span>
        </div>
        <h2 class="font-display font-extrabold uppercase tracking-tight leading-[0.95] text-4xl sm:text-5xl lg:text-6xl">
          Il tuo appuntamento<br />in pochi click
        </h2>
        <p class="mt-4 text-sm sm:text-base text-inkmid max-w-xl">
          Seleziona la marca e il servizio desiderato per scoprire la stima di consegna e richiedere direttamente la prenotazione.
        </p>
      </div>

      <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-stretch">
        <div class="bg-white border border-techline p-6 sm:p-10 h-full flex flex-col justify-between gap-10">
          <div class="space-y-8">
            <div>
              <label for="estimatorBrand" class="mono-label text-[11px] text-ink flex items-center gap-3 mb-3">
                <span class="text-orange">1.</span> Marca veicolo
              </label>
              <select
                id="estimatorBrand"
                data-testid="calc-brand-select"
                onchange="updateEstimatorResult()"
                class="hk-select w-full h-14 border border-ink/25 bg-white px-4 pr-12 text-base font-semibold text-ink focus:outline-none focus:border-orange transition-colors cursor-pointer"
              >
                <option value="">Seleziona una marca…</option>
                <optgroup label="Lusso, sportive &amp; premium">
                  <?php foreach ($brandsLuxury as $b): ?>
                    <option value="<?php echo htmlspecialchars($b); ?>"><?php echo htmlspecialchars($b); ?></option>
                  <?php endforeach; ?>
                </optgroup>
                <optgroup label="Commerciali &amp; auto di tutti i giorni">
                  <?php foreach ($brandsDaily as $b): ?>
                    <option value="<?php echo htmlspecialchars($b); ?>"><?php echo htmlspecialchars($b); ?></option>
                  <?php endforeach; ?>
                </optgroup>
              </select>
            </div>

            <div>
              <label for="estimatorService" class="mono-label text-[11px] text-ink flex items-center gap-3 mb-3">
                <span class="text-orange">2.</span> Tipo di intervento
              </label>
              <select
                id="estimatorService"
                data-testid="calc-service-select"
                onchange="updateEstimatorResult()"
                class="hk-select w-full h-14 border border-ink/25 bg-white px-4 pr-12 text-base font-semibold text-ink focus:outline-none focus:border-orange transition-colors cursor-pointer"
              >
                <option value="tagliando">Tagliando &amp; Cambio Olio</option>
                <option value="diagnosi">Diagnosi Spia / Centralina ECU</option>
                <option value="freni">Controllo Freni &amp; Sospensioni</option>
                <option value="meccanica">Riparazione Meccanica / Motore</option>
                <option value="clima">Ricarica Clima &amp; Filtri</option>
              </select>
            </div>
          </div>

          <figure class="relative">
            <img
              src="assets/store/workshop-audi-porsche.webp"
              alt="Interno officina HK Garage con Audi e Porsche"
              loading="lazy"
              class="w-full h-44 sm:h-56 object-cover border border-techline"
            />
            <figcaption class="mono-label text-[9px] text-inkmut mt-3">
              Interno officina HK Garage con Audi e Porsche
            </figcaption>
          </figure>
        </div>

        <div data-testid="calc-estimate-result-box" class="relative bg-ink text-paper p-6 sm:p-10 h-full flex flex-col justify-between gap-10 overflow-hidden">
          <span class="absolute top-0 right-0 w-16 h-16 border-l border-b border-orange/60 pointer-events-none"></span>
          <span class="absolute bottom-0 left-0 w-16 h-16 border-r border-t border-orange/60 pointer-events-none"></span>
          <div>
            <p class="mono-label text-[11px] text-orange mb-4" id="estimatorBrandLabel">
              Stima consegna
            </p>
            <p id="estimatorTime" class="font-display font-black uppercase tracking-tight leading-none text-4xl sm:text-6xl">
              Consegna in 24 ore
            </p>
            <p id="estimatorSub" class="mt-6 text-sm text-paper/70">
              Seleziona marca e intervento per una stima dedicata alla tua auto.
            </p>
            <div class="mt-8 border-t border-paper/15 pt-6 flex items-start gap-3">
              <span class="mt-0.5 w-5 h-5 bg-orange flex items-center justify-center text-white text-[11px] font-black">✓</span>
              <p class="text-sm text-paper/85">
                <span class="font-bold text-paper">Incluso:</span> Diagnosi OBD2 + Garanzia 12 Mesi
              </p>
            </div>
          </div>
          <button
            data-testid="calc-book-action-button"
            onclick="triggerEstimatedBooking()"
            class="group w-full bg-orange hover:bg-orange-deep text-white font-bold px-7 py-5 text-sm uppercase tracking-widest transition-colors flex items-center justify-center gap-3 cursor-pointer"
          >
            <span>Prenota questo intervento</span>
            <span class="inline-block transition-transform group-hover:translate-x-1">→</span>
          </button>
        </div>
      </div>
    </div>
  </section>

  <script>
    function updateEstimatorResult() {
      const brand = document.getElementById('estimatorBrand').value;
      const serviceEl = document.getElementById('estimatorService');
      const service = serviceEl.value;
      const serviceText = serviceEl.options[serviceEl.selectedIndex].text;
      const timeElem = document.getElementById('estimatorTime');
      const brandLabel = document.getElementById('estimatorBrandLabel');
      const subElem = document.getElementById('estimatorSub');

      brandLabel.textContent = brand ? 'Stima consegna · ' + brand : 'Stima consegna';

      if (service === 'tagliando') {
        timeElem.textContent = 'Consegna in 24 ore';
      } else if (service === 'diagnosi') {
        timeElem.textContent = 'Esito in giornata (30 min)';
      } else if (service === 'freni') {
        timeElem.textContent = 'Consegna in 24-48 ore';
      } else if (service === 'clima') {
        timeElem.textContent = 'Intervento rapido in 1 ora';
      } else {
        timeElem.textContent = 'Consegna in 24-48 ore';
      }

      subElem.textContent = brand
        ? 'Per la tua ' + brand + ': ' + serviceText.toLowerCase() + '.'
        : 'Seleziona marca e intervento per una stima dedicata alla tua auto.';
    }
    function triggerEstimatedBooking() {
      const sel = document.getElementById('estimatorService');
      const label = sel ? sel.options[sel.selectedIndex].text : '';
      openBookingModal(label);
    }
  </script>

  <!-- =========================================================
       4. ABOUT SECTION (03 / CHI SIAMO)
       ========================================================= -->
  <section id="chi-siamo" data-testid="about-us-section" class="scroll-mt-20 py-20 sm:py-28 lg:py-32 bg-paper">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid lg:grid-cols-12 gap-12 lg:gap-16 items-start">
        <div class="lg:col-span-5 relative">
          <div class="relative">
            <img
              src="assets/store/workshop-audi-porsche.webp"
              alt="Interno officina HK Garage con Audi e Porsche"
              loading="lazy"
              class="w-full h-[340px] sm:h-[460px] object-cover border border-techline"
            />
            <img
              src="assets/store/store-signage-corner.webp"
              alt="Sede HK Garage Villa Landri insegna ufficiale"
              loading="lazy"
              class="absolute -bottom-10 -right-4 sm:-right-8 w-40 sm:w-56 aspect-[4/3] object-cover border-4 border-paper shadow-xl"
            />
            <span class="absolute top-3 left-3 w-5 h-5 border-l border-t border-orange pointer-events-none"></span>
            <span class="absolute top-3 right-3 w-5 h-5 border-r border-t border-orange pointer-events-none"></span>
          </div>

          <div class="mt-16 flex gap-6 sm:gap-10">
            <div class="flex items-center gap-4">
              <span class="w-14 h-14 bg-ink text-orange font-display font-black text-2xl flex items-center justify-center">H</span>
              <div>
                <p class="font-display font-extrabold uppercase text-xl leading-none">Harshit</p>
                <p class="mono-label text-[9px] text-inkmut mt-1.5">Meccanico certificato</p>
              </div>
            </div>
            <div class="flex items-center gap-4">
              <span class="w-14 h-14 bg-ink text-orange font-display font-black text-2xl flex items-center justify-center">K</span>
              <div>
                <p class="font-display font-extrabold uppercase text-xl leading-none">Karan</p>
                <p class="mono-label text-[9px] text-inkmut mt-1.5">Meccanico certificato</p>
              </div>
            </div>
          </div>
        </div>

        <div class="lg:col-span-7">
          <div class="mb-8">
            <div class="mb-4 flex items-center gap-4">
              <span class="mono-label text-[11px] text-orange">03 / Chi siamo</span>
              <span class="h-px flex-1 bg-ink/15"></span>
            </div>
            <h2 class="font-display font-extrabold uppercase tracking-tight leading-[0.95] text-4xl sm:text-5xl lg:text-6xl">
              Un'officina fatta da meccanici, per automobilisti
            </h2>
          </div>

          <p class="text-base sm:text-lg leading-relaxed text-inkmid max-w-2xl">
            HK Garage nasce dalla passione di Harshit e Karan per il mondo dell'auto. Dal 2024 ci
            prendiamo cura dei veicoli dei nostri clienti, con un approccio che unisce competenza
            tecnica, tecnologia diagnostica di ultima generazione e un rapporto umano diretto.
          </p>

          <div class="mt-10 grid sm:grid-cols-2 gap-5">
            <div class="flex items-start gap-4 bg-white border border-techline p-5 h-full">
              <i class="fa-solid fa-shield-halved text-orange mt-0.5 text-lg shrink-0"></i>
              <p class="text-sm font-semibold text-ink leading-snug">Meccanici certificati e continuamente formati</p>
            </div>
            <div class="flex items-start gap-4 bg-white border border-techline p-5 h-full">
              <i class="fa-solid fa-file-invoice text-orange mt-0.5 text-lg shrink-0"></i>
              <p class="text-sm font-semibold text-ink leading-snug">Preventivi trasparenti prima di ogni intervento</p>
            </div>
            <div class="flex items-start gap-4 bg-white border border-techline p-5 h-full">
              <i class="fa-solid fa-gears text-orange mt-0.5 text-lg shrink-0"></i>
              <p class="text-sm font-semibold text-ink leading-snug">Ricambi originali o equivalenti di qualità OEM</p>
            </div>
            <div class="flex items-start gap-4 bg-white border border-techline p-5 h-full">
              <i class="fa-solid fa-award text-orange mt-0.5 text-lg shrink-0"></i>
              <p class="text-sm font-semibold text-ink leading-snug">Garanzia scritta 12 mesi su ogni riparazione</p>
            </div>
          </div>
        </div>
      </div>

      <div class="mt-20 sm:mt-28 border-y border-ink/15 grid grid-cols-2 lg:grid-cols-4">
        <div class="px-6 py-10 sm:py-14">
          <p class="font-display font-black text-5xl sm:text-6xl text-ink leading-none tabular-nums stat-counter" data-target="2000" data-suffix="+" data-decimals="0">2000+</p>
          <p class="mono-label text-[10px] text-inkmut mt-3">Clienti felici</p>
        </div>
        <div class="px-6 py-10 sm:py-14 border-l border-ink/15">
          <p class="font-display font-black text-5xl sm:text-6xl text-ink leading-none tabular-nums stat-counter" data-target="12" data-suffix="" data-decimals="0">12</p>
          <p class="mono-label text-[10px] text-inkmut mt-3">Mesi di garanzia scritta</p>
        </div>
        <div class="px-6 py-10 sm:py-14 border-t lg:border-t-0 lg:border-l border-ink/15">
          <p class="font-display font-black text-5xl sm:text-6xl text-ink leading-none tabular-nums stat-counter" data-target="24" data-suffix="h" data-decimals="0">24h</p>
          <p class="mono-label text-[10px] text-inkmut mt-3">Media consegna</p>
        </div>
        <div class="px-6 py-10 sm:py-14 border-l border-t lg:border-t-0 border-ink/15">
          <p class="font-display font-black text-5xl sm:text-6xl text-ink leading-none tabular-nums stat-counter" data-target="4.9" data-suffix="" data-decimals="1">4.9</p>
          <p class="mono-label text-[10px] text-inkmut mt-3">Stelle Google</p>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       5. GALLERY SECTION (04 / LA NOSTRA OFFICINA)
       ========================================================= -->
  <section id="galleria" data-testid="workshop-gallery-section" class="scroll-mt-20 py-20 sm:py-28 bg-papercard/60 border-y border-ink/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-12 sm:mb-16 flex items-center gap-4">
        <span class="mono-label text-[11px] text-orange">04 / La nostra officina</span>
        <span class="h-px flex-1 bg-ink/15"></span>
      </div>
      <h2 class="font-display font-extrabold uppercase tracking-tight leading-[0.95] text-4xl sm:text-5xl lg:text-6xl mb-12 sm:mb-16">
        La nostra officina<br />da vicino
      </h2>

      <?php
      $featuredGalleryFiles = array_values(array_filter([
        __DIR__ . '/assets/store/workshop-lift-detail.webp',
        __DIR__ . '/assets/store/workshop-porsche-bay.webp',
        __DIR__ . '/assets/store/workshop-audi-porsche.webp',
        __DIR__ . '/assets/store/store-bay-action.webp',
        __DIR__ . '/assets/store/hero_3.webp',
      ], 'file_exists'));

      $folderGalleryFiles = glob(__DIR__ . '/assets/gallery/*.{webp,jpg,jpeg,png,WEBP,JPG,JPEG,PNG}', GLOB_BRACE);
      if ($folderGalleryFiles) {
        sort($folderGalleryFiles);
      } else {
        $folderGalleryFiles = [];
      }

      $galleryFiles = array_slice(array_merge($featuredGalleryFiles, $folderGalleryFiles), 0, 12);
      $spans = [
        'col-span-2 row-span-2', '', '', 'row-span-2', '', 'col-span-2',
        '', '', 'row-span-2', '', '', 'col-span-2'
      ];
      ?>

      <div class="grid grid-cols-2 md:grid-cols-4 auto-rows-[150px] sm:auto-rows-[190px] lg:auto-rows-[210px] gap-3">
        <?php foreach ($galleryFiles as $gi => $filePath):
          $relPath = str_replace(__DIR__ . '/', '', $filePath);
          $spanCls = $spans[$gi % count($spans)];
          $numLabel = str_pad((string)($gi + 1), 2, '0', STR_PAD_LEFT);
          $caption = 'HK Garage Villa Landri · Area Operativa ' . $numLabel;
        ?>
          <figure
            onclick="openLightbox('<?php echo htmlspecialchars($relPath, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($caption, ENT_QUOTES); ?>')"
            class="group relative overflow-hidden border border-techline bg-white cursor-pointer <?php echo $spanCls; ?>"
          >
            <img
              src="<?php echo htmlspecialchars($relPath); ?>"
              alt="<?php echo htmlspecialchars($caption); ?>"
              loading="lazy"
              decoding="async"
              class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.06]"
            />
            <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink/85 to-transparent pt-10 pb-3 px-3 translate-y-2 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
              <p class="mono-label text-[9px] text-paper/90">HK Garage Officina · Foto <?php echo $numLabel; ?></p>
              <p class="text-paper text-xs font-semibold mt-1"><?php echo htmlspecialchars($caption); ?></p>
            </figcaption>
            <span class="absolute top-2 left-2 mono-label text-[8px] text-paper bg-ink/70 px-2 py-1">
              <?php echo $numLabel; ?>
            </span>
          </figure>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- =========================================================
       6. REVIEWS SECTION (05 / RECENSIONI VERIFICATE - 3-Col Vertical Scroll)
       ========================================================= -->
  <section id="recensioni" data-testid="google-reviews-section" class="scroll-mt-20 py-20 sm:py-28 lg:py-32 bg-paper">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid lg:grid-cols-[1fr_auto] gap-10 items-end mb-12 sm:mb-16">
        <div>
          <div class="mb-4 flex items-center gap-4">
            <span class="mono-label text-[11px] text-orange">05 / Recensioni verificate</span>
            <span class="h-px flex-1 bg-ink/15"></span>
          </div>
          <h2 class="font-display font-extrabold uppercase tracking-tight leading-[0.95] text-4xl sm:text-5xl lg:text-6xl">
            I clienti tornano,<br />e portano anche gli amici
          </h2>
        </div>

        <div class="pb-2">
          <div data-testid="google-rating-score-badge" class="flex items-center gap-6 border border-techline bg-white p-6">
            <p class="font-display font-black text-6xl leading-none text-ink">4.9</p>
            <div>
              <div class="flex gap-0.5 text-orange text-xs">
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              </div>
              <p class="mono-label text-[9px] text-inkmut mt-2">Recensioni Google</p>
              <p class="text-[11px] text-inkmut mt-1">100% recensioni autentiche a 5 stelle</p>
            </div>
          </div>
        </div>
      </div>

      <?php
      $allReviews = [
        [
          'name' => "Jimmy Jansen van 't Land",
          'meta' => '3 recensioni · 3 foto',
          'when' => '2 mesi fa',
          'text' => "“Abbiamo avuto problemi con il nostro camper a noleggio per l'usura di alcune parti del motore. Siamo arrivati senza preavviso e ci hanno aiutato subito. Parlano benissimo inglese e ci hanno dedicato tutto il tempo necessario, anche dopo le 17:00 e di sabato! Ci hanno persino offerto la pizza e un passaggio gratuito a Bergamo. Hanno preso sul serio le nostre preoccupazioni, con prezzi onesti per il lavoro svolto. Grazie mille per averci rimesso in viaggio!”",
          'initials' => 'JJ'
        ],
        [
          'name' => 'Giuseppe Mangiola',
          'meta' => '1 recensione',
          'when' => '5 mesi fa',
          'text' => '“Conosco da anni questi meccanici, seri e professionali ma sopratutto BRAVI in quello che fanno, super consigliati se cercate competenza e qualità.”',
          'initials' => 'GM'
        ],
        [
          'name' => 'Parminder Singh',
          'meta' => '1 recensione',
          'when' => '1 anno fa',
          'text' => '“Ho avuto un’ottima esperienza con questi meccanici: professionali, veloci e sempre disponibili a spiegare con chiarezza il lavoro svolto. Hanno individuato subito il problema e lo hanno risolto in tempi brevi, con costi onesti e senza sorprese.”',
          'initials' => 'PS'
        ],
        [
          'name' => 'Navkaranjot Singh',
          'meta' => '2 recensioni · 1 foto',
          'when' => '1 anno fa',
          'text' => "“Officina super consigliata! Lavorano in modo impeccabile, sono seri, onesti e trasparenti, soprattutto quando si tratta di costi. Ti spiegano sempre bene cosa c'è da fare e perché, senza mai cercare di 'allungare il conto'. Bravi davvero!”",
          'initials' => 'NS'
        ],
        [
          'name' => 'Mirko Fontana',
          'meta' => '16 recensioni',
          'when' => '4 mesi fa',
          'text' => '“Provata x caso con buone aspettative, risultato ottima esperienza oltre le aspettative, bravi competenti e ONESTI. Bravi.”',
          'initials' => 'MF'
        ],
        [
          'name' => 'Monica Chamba',
          'meta' => 'Local Guide · 20 recensioni',
          'when' => '1 anno fa',
          'text' => '“Officina aperta da poco, ma con tanti servizi che non offrono nemmeno officine aperte da molto tempo. Fanno tutti i lavori di meccatronica, gomme, revisioni, manutenzioni ordinarie e straordinarie in modo preciso e veloce. Li consiglio ad occhi chiusi!”',
          'initials' => 'MC'
        ],
        [
          'name' => 'Chiara Costanzo',
          'meta' => '6 recensioni',
          'when' => '1 anno fa',
          'text' => "“Bravissimi!!!! Era un anno che cercavo un buon meccanico per l'Aixam di mia mamma! Finalmente ho trovato delle persone competenti e oneste e mi hanno risolto il problema che nessuno c'era riuscito prima! Consigliatissimi! Grazie!!!”",
          'initials' => 'CC'
        ],
        [
          'name' => 'Amardeep Singh',
          'meta' => '1 recensione',
          'when' => '2 anni fa',
          'text' => '“Bravissimi ragazzi, con tanta voglia di lavorare con esperienza e sono molto affidabili. Prezzi bassi. Ho una Audi A3 e una Matiz che ormai porto giù per fare tutto: tagliando, revisione, gomme, parte elettrica ecc.”',
          'initials' => 'AS'
        ],
        [
          'name' => 'Harnek Lal',
          'meta' => '2 recensioni',
          'when' => '11 mesi fa',
          'text' => '“Ottima esperienza con i ragazzi, sono molto in gamba. Bravi.”',
          'initials' => 'HL'
        ],
        [
          'name' => 'Petru Moraru',
          'meta' => '2 recensioni',
          'when' => '1 anno fa',
          'text' => '“Consiglio vivamente HK GARAGE: il miglior meccanico mai conosciuto, sempre serio, preciso e con prezzi onesti. 🤯🤯🤯🥳🥳🥳”',
          'initials' => 'PM'
        ],
        [
          'name' => 'Graziano Andriani',
          'meta' => '6 recensioni · 6 foto',
          'when' => '1 anno fa',
          'text' => '“Ottimo meccanico, personale gentile e pronto a risolvere ogni problematica nel breve tempo possibile. Consigliatissimo!!!”',
          'initials' => 'GA'
        ],
        [
          'name' => 'Yawo Teti',
          'meta' => '1 recensione',
          'when' => '1 anno fa',
          'text' => '“Persone competenti e oneste, sempre disponibili. Complimenti davvero! Posto consigliatissimo!”',
          'initials' => 'YT'
        ],
        [
          'name' => 'Calogero Marotta',
          'meta' => '7 recensioni · 2 foto',
          'when' => '2 anni fa',
          'text' => "“Ragazzi affidabili professionalmente preparati, e con tanta voglia di lavorare, onesti e molto educati, con equilibrio di responso prima di sostituire l'inconveniente che presenta il veicolo. Continuate così!”",
          'initials' => 'CM'
        ],
        [
          'name' => 'Muhammad Ali',
          'meta' => '1 recensione',
          'when' => '1 anno fa',
          'text' => '“Veloci sui tempi e disponibili, bravi sulla qualità e soprattutto la chiarezza sui lavori fatti. Grazie, siete stati veloci e gentili.”',
          'initials' => 'MA'
        ],
        [
          'name' => 'Houda Ben Ahmed',
          'meta' => '1 recensione · 2 foto',
          'when' => '1 anno fa',
          'text' => '“Bravissimi nel loro lavoro, gentili e disponibili. Consiglio vivamente questa officina per un servizio eccellente!”',
          'initials' => 'HB'
        ],
      ];

      $reviewCols = [
        ['idx' => [0, 4, 6, 8, 13], 'dur' => '56s'],
        ['idx' => [1, 3, 5, 9, 11], 'dur' => '70s'],
        ['idx' => [2, 7, 10, 12, 14], 'dur' => '62s'],
      ];
      ?>

      <div class="grid md:grid-cols-3 gap-5">
        <?php foreach ($reviewCols as $col): ?>
          <div class="hk-col hk-col-mask h-[520px] sm:h-[560px] overflow-hidden">
            <div class="hk-col-track flex flex-col gap-5" style="--dur: <?php echo $col['dur']; ?>;">
              <?php for ($rep = 0; $rep < 2; $rep++): ?>
                <?php foreach ($col['idx'] as $rIdx):
                  $r = $allReviews[$rIdx];
                ?>
                  <article class="bg-white border border-techline p-5 sm:p-6">
                    <div class="flex items-center justify-between gap-3">
                      <div class="flex gap-0.5 text-orange text-xs">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                      </div>
                      <span class="mono-label text-[9px] text-inkmut"><?php echo htmlspecialchars($r['when']); ?></span>
                    </div>
                    <p class="mt-4 text-sm leading-relaxed text-inkmid"><?php echo htmlspecialchars($r['text']); ?></p>
                    <div class="mt-5 flex items-center gap-3">
                      <span class="w-9 h-9 bg-ink text-orange font-mono font-bold text-xs flex items-center justify-center shrink-0">
                        <?php echo htmlspecialchars($r['initials']); ?>
                      </span>
                      <div>
                        <p class="text-sm font-bold text-ink leading-tight"><?php echo htmlspecialchars($r['name']); ?></p>
                        <p class="mono-label text-[9px] text-inkmut mt-1"><?php echo htmlspecialchars($r['meta']); ?></p>
                      </div>
                    </div>
                  </article>
                <?php endforeach; ?>
              <?php endfor; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="mt-12 flex justify-center">
        <a
          href="https://www.google.com/maps/place/HK+Garage/@45.6554684,9.7971691,695m/data=!3m1!1e3!4m8!3m7!1s0x47815b00124fe8af:0xbef1c6b9e3902cb4!8m2!3d45.6554647!4d9.799744!9m1!1b1!16s%2Fg%2F11v_4tctdn?entry=ttu&g_ep=EgoyMDI2MTAxOS4wIKXMDSoASAFQAw%3D%3D"
          target="_blank"
          rel="noopener noreferrer"
          data-testid="write-google-review-button"
          class="inline-flex items-center gap-3 border border-ink text-ink hover:bg-ink hover:text-paper font-bold px-7 py-4 text-sm uppercase tracking-widest transition-colors"
        >
          <i class="fa-solid fa-star text-xs"></i>
          Scrivi la tua recensione su Google
        </a>
      </div>
    </div>
  </section>

  <!-- =========================================================
       7. NEWS SECTION (06 / NEWS & AGGIORNAMENTI)
       ========================================================= -->
  <section id="news" class="scroll-mt-20 py-20 sm:py-28 bg-papercard/60 border-t border-ink/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-12 sm:mb-16">
        <div class="mb-4 flex items-center gap-4">
          <span class="mono-label text-[11px] text-orange">06 / News &amp; Aggiornamenti</span>
          <span class="h-px flex-1 bg-ink/15"></span>
        </div>
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
          <h2 class="font-display font-extrabold uppercase tracking-tight leading-[0.95] text-4xl sm:text-5xl lg:text-6xl">
            Notizie dall'officina
          </h2>
          <a href="news.php" class="inline-flex items-center gap-3 border border-ink/25 bg-white hover:bg-ink hover:text-paper text-ink px-6 py-3.5 mono-label text-[11px] font-bold transition-colors">
            <span>Vedi tutte le notizie</span>
            <span>→</span>
          </a>
        </div>
      </div>

      <?php
      $categories = [
        ['tag' => 'Tecnologia', 'fallback_img' => 'assets/services/service-03.webp'],
        ['tag' => 'Manutenzione', 'fallback_img' => 'assets/services/service-02.webp'],
        ['tag' => 'Normative', 'fallback_img' => 'assets/services/service-04.webp']
      ];
      $newsSlice = !empty($latestNews) ? array_slice($latestNews, 0, 3) : [];
      ?>

      <div class="grid md:grid-cols-3 gap-6">
        <?php foreach ($newsSlice as $idx => $item):
          $cat = $categories[$idx % count($categories)];
          $imgSrc = !empty($item['image_url']) ? $item['image_url'] : $cat['fallback_img'];
          $dateStr = !empty($item['published_at']) ? date('d M Y', strtotime($item['published_at'])) : 'Recente';
          $newsId = (int)$item['id'];
        ?>
          <a href="news.php?id=<?php echo $newsId; ?>" class="group bg-white border border-techline hover:border-ink/40 transition-colors flex flex-col justify-between overflow-hidden">
            <div>
              <div class="relative h-52 overflow-hidden bg-papercard border-b border-techline">
                <img
                  src="<?php echo htmlspecialchars($imgSrc); ?>"
                  alt="<?php echo htmlspecialchars($item['title']); ?>"
                  loading="lazy"
                  class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                />
                <span class="absolute top-3 left-3 mono-label text-[9px] text-paper bg-ink/80 px-2.5 py-1">
                  <?php echo htmlspecialchars($cat['tag']); ?>
                </span>
              </div>
              <div class="p-6">
                <p class="mono-label text-[9px] text-inkmut mb-2"><?php echo htmlspecialchars($dateStr); ?></p>
                <h3 class="font-display font-extrabold uppercase text-xl text-ink leading-snug tracking-tight mb-3 group-hover:text-orange transition-colors">
                  <?php echo htmlspecialchars($item['title']); ?>
                </h3>
                <p class="text-sm text-inkmid leading-relaxed line-clamp-3">
                  <?php echo htmlspecialchars(strip_tags($item['content'])); ?>
                </p>
              </div>
            </div>
            <div class="px-6 py-4 border-t border-techline flex items-center justify-between mono-label text-[10px] text-ink group-hover:text-orange transition-colors">
              <span>Leggi articolo</span>
              <span class="transition-transform group-hover:translate-x-1">→</span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 8. Contact & CTA Section -->
  <?php require_once __DIR__ . '/includes/cta-section.php'; ?>

  <!-- Lightbox Modal for Gallery -->
  <div id="lightboxModal" class="fixed inset-0 z-[120] bg-ink/90 backdrop-blur-md flex items-center justify-center p-6 hidden animate-fade-in" onclick="closeLightbox()">
    <button type="button" onclick="closeLightbox()" class="absolute top-6 right-6 w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors cursor-pointer">
      <i class="fa-solid fa-xmark text-xl"></i>
    </button>
    <div class="max-w-4xl max-h-[85vh] text-center" onclick="event.stopPropagation()">
      <img id="lightboxImg" src="" alt="" class="max-w-full max-h-[75vh] rounded-2xl shadow-2xl object-contain mx-auto" />
      <div id="lightboxCaption" class="mt-4 text-white text-lg font-bold font-display"></div>
    </div>
  </div>

  <!-- Hero 2s Auto-Cycle & Manual Slide Control -->
  <script>
    (function() {
      const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const heroSlides = Array.from(document.querySelectorAll('[data-hero-slide]'));
      const heroRightNextBtn = document.getElementById('heroRightNextBtn');

      if (heroSlides.length > 0) {
        let heroSlideIndex = 0;
        let heroAutoTimer = null;

        function goToNextHeroSlide() {
          heroSlideIndex = (heroSlideIndex + 1) % heroSlides.length;

          heroSlides.forEach((imgEl, idx) => {
            const isActive = idx === heroSlideIndex;
            imgEl.classList.remove('opacity-100', 'scale-100', 'z-10', 'opacity-0', 'scale-105', 'z-0');
            if (isActive) {
              imgEl.classList.add('opacity-100', 'scale-100', 'z-10');
            } else {
              imgEl.classList.add('opacity-0', 'scale-105', 'z-0');
            }
          });
        }

        function startHeroAutoCycle() {
          if (prefersReducedMotion) return;
          if (heroAutoTimer) clearInterval(heroAutoTimer);
          heroAutoTimer = setInterval(goToNextHeroSlide, 2000);
        }

        if (heroRightNextBtn) {
          heroRightNextBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            goToNextHeroSlide();
            startHeroAutoCycle();
          });
        }

        startHeroAutoCycle();
      }
    })();
  </script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
