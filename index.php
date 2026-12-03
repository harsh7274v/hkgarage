<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';

$pageTitle = "Officina Meccanica & Diagnosi Elettronica Villa Landri";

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
            'id' => 3,
            'title' => 'Auto Elettriche e Ibride',
            'description' => 'Come cambia la manutenzione periodica per i veicoli di nuova generazione. La nostra officina è aggiornata per le nuove tecnologie.',
            'published_date' => '2026-07-28'
        ],
        [
            'id' => 2,
            'title' => 'Aria Condizionata: Quando ricaricare?',
            'description' => 'L\'estate è alle porte. L\'importanza di igienizzare l\'impianto e ricaricare il gas prima che inizino i veri caldi stagionali.',
            'published_date' => '2026-07-20'
        ],
        [
            'id' => 1,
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
            'description' => 'Vendita, montaggio, equilibratura, convergenza 3D e cambio gomme stagionale.'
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
  <section id="home" aria-label="HK Garage Store & Workshop" class="relative min-h-[88vh] lg:min-h-screen flex items-center overflow-hidden bg-white">
    <img
      src="assets/store/store-exterior-wide.webp"
      alt="Sede esterna HK Garage a Villa Landri con insegna ufficiale"
      class="hk-bg-plate"
      data-speed="clamp(0.75)"
      fetchpriority="high"
    />
    <div class="hk-stage-vignette"></div>

    <div class="relative z-10 w-full max-w-7xl mx-auto px-5 lg:px-8 pt-28 pb-16 flex items-center">
      <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-center w-full">

        <!-- Left Copy -->
        <div class="lg:col-span-6">
          <div class="inline-flex items-center gap-2.5 mb-6">
            <span class="w-2 h-2 rounded-full bg-brand animate-pulse"></span>
            <span class="text-[11px] font-extrabold text-ink tracking-[0.18em] uppercase font-display">
              Officina Multimarca · Villa Landri (BG)
            </span>
          </div>

          <h1 class="font-display font-black text-ink text-[38px] sm:text-5xl md:text-6xl lg:text-[60px] xl:text-[68px] leading-[0.96] tracking-tight">
            <span class="block">La tua auto,</span>
            <span class="block">nelle mani <span class="text-brand">giuste</span></span>
          </h1>

          <p class="mt-5 text-base sm:text-lg text-ink/80 max-w-xl leading-relaxed font-medium">
            Scopri la nostra sede operativa: meccanica di precisione, diagnosi elettronica 4.0,
            centro revisioni e gommista sotto un unico tetto.
          </p>

          <div class="mt-7 flex flex-wrap items-center gap-4">
            <button onclick="openBookingModal()" class="h-12 sm:h-14 px-7 sm:px-8 rounded-full bg-brand hover:bg-brand-dark text-white font-bold text-sm sm:text-base shadow-xl shadow-brand/25 transition-all hover:scale-105 active:scale-95 flex items-center gap-3 group cursor-pointer">
              <span>Prenota un intervento</span>
              <i class="fa-solid fa-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
            </button>
            <a href="#servizi" class="h-12 sm:h-14 px-7 sm:px-8 rounded-full border-2 border-ink/20 bg-white/80 hover:bg-white hover:border-ink backdrop-blur-md text-ink font-bold text-sm sm:text-base inline-flex items-center transition-all shadow-sm">
              Scopri i servizi
            </a>
          </div>

          <!-- Trust Badges -->
          <div class="mt-8 flex flex-wrap items-center gap-6">
            <div class="flex items-center gap-3">
              <div class="flex -space-x-2">
                <div class="w-9 h-9 rounded-full border-2 border-white bg-brand text-white flex items-center justify-center font-bold text-xs font-display shadow-sm">HK</div>
                <div class="w-9 h-9 rounded-full border-2 border-white bg-ink text-white flex items-center justify-center font-bold text-xs font-display shadow-sm">BG</div>
                <div class="w-9 h-9 rounded-full border-2 border-white bg-brand text-white flex items-center justify-center font-bold text-xs shadow-sm"><i class="fa-solid fa-star"></i></div>
              </div>
              <div>
                <div class="flex items-center gap-1 text-brand text-xs font-bold">
                  <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                  <span class="ml-1 text-sm font-black text-ink font-display">4.9</span>
                </div>
                <div class="text-xs font-semibold text-ink/70">+2000 clienti soddisfatti</div>
              </div>
            </div>
            <div class="h-7 w-px bg-ink/15 hidden sm:block"></div>
            <div class="flex items-center gap-2 text-sm text-ink font-semibold">
              <i class="fa-solid fa-shield-halved text-brand text-base"></i>
              <span>Garanzia 12 mesi</span>
            </div>
          </div>
        </div>

        <!-- Right 3D Floating Storefront Signage Plate (Frosted Frame + Auto-Cycling) -->
        <div class="lg:col-span-6 hidden lg:block" style="transform: translateZ(55px);" data-speed="clamp(1.1)" data-lag="0.16">
          <div class="hk-float-plate relative rounded-[28px] overflow-hidden bg-white/15 backdrop-blur-xl p-2 border-0">
            <div class="relative rounded-[22px] overflow-hidden bg-black/10 aspect-[11/10]">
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
                <div>
                  <div id="heroRightTag" class="text-[10px] font-black tracking-[0.22em] text-brand uppercase font-display transition-opacity duration-300">01 / LA SEDE</div>
                  <div class="text-white font-display font-black text-lg leading-tight mt-0.5">Via dei Livelli di Sopra, 3A</div>
                </div>
                <div class="flex items-center gap-2">
                  <span class="px-3 py-1.5 rounded-full bg-white/90 text-ink text-[11px] font-bold shadow-sm">
                    Villa Landri (BG)
                  </span>
                  <button
                    type="button"
                    id="heroRightNextBtn"
                    aria-label="Cambia foto sede"
                    class="w-8 h-8 rounded-full bg-white/90 hover:bg-brand text-ink hover:text-white shadow-sm flex items-center justify-center transition-all hover:scale-105 active:scale-95 cursor-pointer"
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
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand opacity-75"></span>
            <span class="relative inline-flex rounded-full h-3 w-3 bg-brand"></span>
          </span>
          <span class="font-display font-black tracking-wider text-brand">OFFICINA APERTA:</span>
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
          <i class="fa-solid fa-shield-halved text-brand"></i>
          <span>Garanzia Riparazione: <strong class="text-white font-bold">12 Mesi</strong></span>
        </div>
      </div>

      <button onclick="openBookingModal()" class="inline-flex items-center gap-2 text-brand hover:text-white font-extrabold transition-colors cursor-pointer">
        <span>Prenota un check-up rapido</span>
        <i class="fa-solid fa-arrow-right text-[10px]"></i>
      </button>
    </div>
  </div>

  <!-- Brand Logos Marquee Section -->
  <section class="py-12 bg-white overflow-hidden relative">
    <div class="max-w-7xl mx-auto px-5 lg:px-8" data-scroll-card="0">
      <div class="text-center text-xs font-black text-brand tracking-[0.2em] uppercase mb-10 font-display">
        LAVORIAMO SU TUTTE LE PRINCIPALI MARCHE
      </div>

      <div class="absolute left-0 top-20 bottom-0 w-24 bg-gradient-to-r from-white to-transparent z-10 pointer-events-none"></div>
      <div class="absolute right-0 top-20 bottom-0 w-24 bg-gradient-to-l from-white to-transparent z-10 pointer-events-none"></div>

      <div class="w-full space-y-10">
        <!-- Subsection 1: Premium & Luxury Cars -->
        <div>
          <div class="flex items-center gap-2 mb-4 px-2">
            <span class="w-2 h-2 rounded-full bg-brand animate-pulse"></span>
            <span class="text-xs font-black text-ink tracking-widest uppercase font-display">
              MARCHI DI LUSSO, SPORTIVE &amp; PREMIUM
            </span>
          </div>

          <div class="animate-marquee flex items-center gap-16 py-2">
            <?php 
            $premiumLuxuryBrands = [
              ['name' => 'Ferrari', 'logo' => 'https://cdn.jsdelivr.net/gh/diegojasso/car-logos-SVG/logos/ferrari.svg'],
              ['name' => 'Lamborghini', 'logo' => 'https://cdn.jsdelivr.net/gh/diegojasso/car-logos-SVG/logos/lamborghini.svg'],
              ['name' => 'Maserati', 'logo' => 'https://cdn.jsdelivr.net/gh/diegojasso/car-logos-SVG/logos/maserati.svg'],
              ['name' => 'Porsche', 'logo' => 'https://cdn.jsdelivr.net/gh/diegojasso/car-logos-SVG/logos/porsche.svg'],
              ['name' => 'Alfa Romeo', 'logo' => 'https://cdn.jsdelivr.net/gh/diegojasso/car-logos-SVG/logos/alfa-romeo.svg'],
              ['name' => 'Audi', 'logo' => 'https://cdn.jsdelivr.net/gh/diegojasso/car-logos-SVG/logos/audi.svg'],
              ['name' => 'BMW', 'logo' => 'https://cdn.jsdelivr.net/gh/diegojasso/car-logos-SVG/logos/bmw.svg'],
              ['name' => 'Mercedes', 'logo' => 'https://cdn.jsdelivr.net/gh/diegojasso/car-logos-SVG/logos/mercedes-benz.svg'],
              ['name' => 'Bentley', 'logo' => 'https://cdn.jsdelivr.net/gh/diegojasso/car-logos-SVG/logos/bentley.svg'],
              ['name' => 'Aston Martin', 'logo' => 'https://cdn.jsdelivr.net/gh/diegojasso/car-logos-SVG/logos/aston-martin.svg']
            ];
            $premiumLoop = array_merge($premiumLuxuryBrands, $premiumLuxuryBrands, $premiumLuxuryBrands);
            foreach ($premiumLoop as $b):
            ?>
              <div class="group flex flex-col items-center justify-center text-center cursor-pointer flex-shrink-0 transition-transform hover:-translate-y-1">
                <div class="w-16 h-10 flex items-center justify-center mb-2.5">
                  <img src="<?php echo $b['logo']; ?>" alt="<?php echo $b['name']; ?> Logo" class="max-w-full max-h-full w-auto h-auto object-contain transition-transform duration-300 group-hover:scale-110 opacity-80 group-hover:opacity-100" loading="lazy" />
                </div>
                <span class="font-display font-black text-sm text-ink/70 group-hover:text-brand tracking-tight transition-colors">
                  <?php echo $b['name']; ?>
                </span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Subsection 2: Commercial & Everyday Cars -->
        <div class="pt-6 border-t border-ink/5">
          <div class="flex items-center gap-2 mb-4 px-2">
            <span class="w-2 h-2 rounded-full bg-brand animate-pulse"></span>
            <span class="text-xs font-black text-brand tracking-widest uppercase font-display">
              MARCHI COMMERCIALI &amp; AUTO DI TUTTI I GIORNI
            </span>
          </div>

          <div class="animate-marquee-reverse flex items-center gap-16 py-2">
            <?php 
            $everydayBrands = [
              ['name' => 'Fiat', 'logo' => 'https://cdn.jsdelivr.net/gh/diegojasso/car-logos-SVG/logos/fiat.svg'],
              ['name' => 'Volkswagen', 'logo' => 'https://cdn.jsdelivr.net/gh/diegojasso/car-logos-SVG/logos/volkswagen.svg'],
              ['name' => 'Peugeot', 'logo' => 'https://cdn.simpleicons.org/peugeot/0B1B2B'],
              ['name' => 'Renault', 'logo' => 'https://cdn.simpleicons.org/renault/0B1B2B'],
              ['name' => 'Ford', 'logo' => 'https://cdn.jsdelivr.net/gh/diegojasso/car-logos-SVG/logos/ford.svg'],
              ['name' => 'Toyota', 'logo' => 'https://cdn.jsdelivr.net/gh/diegojasso/car-logos-SVG/logos/toyota.svg'],
              ['name' => 'BYD', 'logo' => 'assets/logos/byd.svg'],
              ['name' => 'Omoda', 'logo' => 'assets/logos/omoda.svg'],
              ['name' => 'Jaecoo', 'logo' => 'assets/logos/jaecoo.svg'],
              ['name' => 'XPeng', 'logo' => 'assets/logos/xpeng.svg'],
              ['name' => 'MG', 'logo' => 'assets/logos/mg.svg'],
              ['name' => 'DR', 'logo' => 'assets/logos/dr.webp'],
              ['name' => 'Citroën', 'logo' => 'https://cdn.simpleicons.org/citroen/0B1B2B'],
              ['name' => 'Opel', 'logo' => 'https://cdn.simpleicons.org/opel/0B1B2B'],
              ['name' => 'SEAT', 'logo' => 'https://cdn.simpleicons.org/seat/0B1B2B'],
              ['name' => 'Škoda', 'logo' => 'https://cdn.simpleicons.org/skoda/0B1B2B'],
              ['name' => 'Volvo', 'logo' => 'https://cdn.jsdelivr.net/gh/diegojasso/car-logos-SVG/logos/volvo.svg'],
              ['name' => 'Hyundai', 'logo' => 'https://cdn.simpleicons.org/hyundai/0B1B2B'],
              ['name' => 'Kia', 'logo' => 'https://cdn.simpleicons.org/kia/0B1B2B'],
              ['name' => 'Nissan', 'logo' => 'https://cdn.simpleicons.org/nissan/0B1B2B'],
              ['name' => 'Jeep', 'logo' => 'https://cdn.jsdelivr.net/gh/diegojasso/car-logos-SVG/logos/jeep.svg'],
              ['name' => 'MINI', 'logo' => 'https://cdn.simpleicons.org/mini/0B1B2B']
            ];
            $everydayLoop = array_merge($everydayBrands, $everydayBrands, $everydayBrands);
            foreach ($everydayLoop as $b):
            ?>
              <div class="group flex flex-col items-center justify-center text-center cursor-pointer flex-shrink-0 transition-transform hover:-translate-y-1">
                <div class="w-16 h-10 flex items-center justify-center mb-2.5">
                  <img src="<?php echo $b['logo']; ?>" alt="<?php echo $b['name']; ?> Logo" class="max-w-full max-h-full w-auto h-auto object-contain transition-transform duration-300 group-hover:scale-110 opacity-75 group-hover:opacity-100" loading="lazy" />
                </div>
                <span class="font-display font-black text-sm text-ink/70 group-hover:text-brand tracking-tight transition-colors">
                  <?php echo $b['name']; ?>
                </span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================
       3. SERVICES SECTION (3D Interactive Tilt Cards, Light Mode)
       ========================================================= -->
  <section id="servizi" class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">

      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 lg:mb-12" data-scroll-depth="-20">
        <div>
          <div class="inline-flex items-center gap-2 mb-3">
            <span class="w-8 h-1 bg-brand rounded-full"></span>
            <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">I NOSTRI SERVIZI</span>
          </div>
          <h2 class="font-display font-black text-ink text-4xl sm:text-5xl lg:text-[56px] leading-[1.05] tracking-tight">
            Tutto per la tua auto<br>
            sotto un unico tetto
          </h2>
        </div>
        <button
          type="button"
          onclick="openBookingModal()"
          class="inline-flex items-center gap-2.5 px-6 py-3 rounded-full bg-white hover:bg-ink text-ink hover:text-white border border-ink/15 font-bold text-sm shadow-sm transition-all hover:scale-105 active:scale-95 group cursor-pointer self-start md:self-auto"
        >
          <span>Richiedi preventivo</span>
          <i class="fa-solid fa-arrow-right text-xs text-brand group-hover:text-white group-hover:translate-x-1 transition-all"></i>
        </button>
      </div>

      <?php
      $curatedServices = [
        [
          'num' => '01',
          'name' => 'Autoriparazioni',
          'image' => 'assets/services/service-01.webp',
          'features' => ['Motore, cambio e frizione', 'Riparazioni meccaniche complete', 'Ricambi di qualità certificata'],
          'hex' => '#E63946',
          'bullet_bg' => 'bg-brand',
          'arrow' => 'text-brand'
        ],
        [
          'num' => '02',
          'name' => 'Tagliandi e Manutenzione',
          'image' => 'assets/services/service-02.webp',
          'features' => ['Cambio olio e filtri', 'Sostituzione cinghie', 'Controlli completi di sicurezza'],
          'hex' => '#E63946',
          'bullet_bg' => 'bg-brand',
          'arrow' => 'text-brand'
        ],
        [
          'num' => '03',
          'name' => 'Elettrauto',
          'image' => 'assets/services/service-03.webp',
          'features' => ['Diagnosi computerizzata ECU', 'Azzeramento spie e anomalie', 'Batterie, alternatori e impianti'],
          'hex' => '#E63946',
          'bullet_bg' => 'bg-brand',
          'arrow' => 'text-brand'
        ],
        [
          'num' => '04',
          'name' => 'Centro Revisioni',
          'image' => 'assets/services/service-04.webp',
          'features' => ['Revisioni ministeriali periodiche', 'Controlli pre-revisione', 'Test emissioni e sicurezza'],
          'hex' => '#E63946',
          'bullet_bg' => 'bg-brand',
          'arrow' => 'text-brand'
        ],
        [
          'num' => '05',
          'name' => 'Gommista',
          'image' => 'assets/services/service-05.webp',
          'features' => ['Cambio gomme stagionale', 'Convergenza & assetto 3D', 'Equilibratura laser'],
          'hex' => '#E63946',
          'bullet_bg' => 'bg-brand',
          'arrow' => 'text-brand'
        ],
        [
          'num' => '06',
          'name' => 'Recupero Stradale',
          'image' => 'assets/services/service-06.webp',
          'features' => ['Assistenza rapida H24', 'Recupero veicolo fermo', 'Trasporto in totale sicurezza'],
          'hex' => '#E63946',
          'bullet_bg' => 'bg-brand',
          'arrow' => 'text-brand'
        ]
      ];
      $serviceFrames = array_chunk($curatedServices, 4);
      $totalServiceFrames = count($serviceFrames);
      ?>

      <div id="servicesViewport" class="relative w-full min-h-[380px] overflow-hidden" data-lag="0.12">
        <?php foreach ($serviceFrames as $frameIdx => $frameItems):
          $isActiveFrame = ($frameIdx === 0);
          $frameClasses = $isActiveFrame
            ? 'opacity-100 translate-y-0 pointer-events-auto z-10 relative'
            : 'opacity-0 translate-y-3 pointer-events-none z-0 absolute inset-0';
        ?>
          <div
            data-service-frame="<?php echo $frameIdx; ?>"
            aria-hidden="<?php echo $isActiveFrame ? 'false' : 'true'; ?>"
            class="w-full transition-all duration-700 ease-out <?php echo $frameClasses; ?>"
          >
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-5 items-stretch">

              <?php foreach ($frameItems as $s): ?>
                <div
                  onclick="openBookingModal('<?php echo htmlspecialchars($s['name'], ENT_QUOTES); ?>')"
                  class="group bg-white rounded-[24px] p-3.5 border border-ink/10 shadow-[0_8px_24px_rgba(0,0,0,0.04)] hover:shadow-[0_16px_40px_rgba(0,0,0,0.09)] transition-all duration-300 hover:-translate-y-1 flex flex-col cursor-pointer"
                >
                  <!-- Compact Service Photo -->
                  <div class="relative w-full h-44 rounded-[18px] overflow-hidden bg-neutral-100 mb-4">
                    <img
                      src="<?php echo htmlspecialchars($s['image']); ?>"
                      alt="<?php echo htmlspecialchars($s['name']); ?>"
                      class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                      decoding="async"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-black/10 pointer-events-none"></div>
                    <div class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full bg-white/90 backdrop-blur-md text-ink font-display font-black text-[11px] tracking-wider shadow-sm">
                      <?php echo $s['num']; ?>
                    </div>
                  </div>

                  <!-- Compact Service Content -->
                  <div class="px-1.5 pb-1.5 flex-1 flex flex-col">
                    <div class="text-[10px] font-black tracking-[0.18em] uppercase font-display text-brand mb-1">
                      SERVIZIO <?php echo $s['num']; ?>
                    </div>
                    <h3 class="font-display font-black text-lg text-ink leading-snug tracking-tight mb-3 group-hover:text-brand transition-colors">
                      <?php echo htmlspecialchars($s['name']); ?>
                    </h3>
                    <ul class="space-y-1.5 italic">
                      <?php foreach ($s['features'] as $f): ?>
                        <li class="flex items-center gap-2 text-xs font-medium text-ink/75">
                          <span class="w-1.5 h-1.5 rounded-full bg-brand flex-shrink-0"></span>
                          <span><?php echo htmlspecialchars($f); ?></span>
                        </li>
                      <?php endforeach; ?>
                    </ul>
                  </div>
                </div>
              <?php endforeach; ?>

            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <?php if ($totalServiceFrames > 1): ?>
        <div class="mt-10 flex items-center justify-center gap-4">
          <button
            type="button"
            id="servicesPrevBtn"
            aria-label="Servizi precedenti"
            class="w-11 h-11 rounded-full border border-ink/15 bg-white hover:bg-brand hover:border-brand text-ink hover:text-white shadow-sm flex items-center justify-center transition-all hover:scale-105 active:scale-95 cursor-pointer"
          >
            <i class="fa-solid fa-arrow-left text-sm"></i>
          </button>

          <div id="servicesDots" class="flex items-center gap-2 px-2" role="tablist" aria-label="Pagine servizi">
            <?php for ($f = 0; $f < $totalServiceFrames; $f++): ?>
              <button
                type="button"
                data-service-dot="<?php echo $f; ?>"
                aria-label="Vai alla pagina servizi <?php echo $f + 1; ?>"
                aria-selected="<?php echo $f === 0 ? 'true' : 'false'; ?>"
                class="h-2.5 rounded-full transition-all duration-300 cursor-pointer <?php echo $f === 0 ? 'w-7 bg-brand' : 'w-2.5 bg-ink/20 hover:bg-ink/40'; ?>"
              ></button>
            <?php endfor; ?>
          </div>

          <button
            type="button"
            id="servicesNextBtn"
            aria-label="Servizi successivi"
            class="w-11 h-11 rounded-full border border-ink/15 bg-white hover:bg-brand hover:border-brand text-ink hover:text-white shadow-sm flex items-center justify-center transition-all hover:scale-105 active:scale-95 cursor-pointer"
          >
            <i class="fa-solid fa-arrow-right text-sm"></i>
          </button>
        </div>
      <?php endif; ?>

    </div>
  </section>

  <!-- Interactive Diagnostic & Service Calculator Widget -->
  <section class="py-16 lg:py-20 bg-white text-ink relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-5 lg:px-8 relative z-10" data-scroll-card="0">
      <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-center relative z-10">
        <div class="lg:col-span-5">
          <div class="inline-flex items-center gap-2 mb-3">
            <span class="w-8 h-1 bg-brand rounded-full"></span>
            <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">CALCOLATORE SERVIZIO</span>
          </div>
          <h3 class="font-display font-black text-ink text-3xl lg:text-4xl leading-[1.06] tracking-tight mb-3">
            Calcola tempo &amp; garanzia per la tua auto
          </h3>
          <p class="text-ink/70 text-sm leading-relaxed font-normal">
            Seleziona la marca e il servizio desiderato per scoprire la stima di consegna e richiedere direttamente la prenotazione.
          </p>
        </div>

        <div class="lg:col-span-7 space-y-6">
          <div class="grid sm:grid-cols-2 gap-4">
            <div>
              <label for="estimatorBrand" class="text-[11px] font-black uppercase tracking-[0.16em] text-ink/60 mb-2 block font-display">1. Marca Veicolo</label>
              <div class="relative group">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-brand text-sm pointer-events-none">
                  <i class="fa-solid fa-car-side"></i>
                </span>
                <select id="estimatorBrand" onchange="updateEstimatorResult()" class="w-full h-14 pl-11 pr-10 rounded-2xl bg-neutral-50 hover:bg-white border border-ink/15 text-ink font-bold text-sm outline-none focus:bg-white focus:border-brand focus:ring-4 focus:ring-brand/10 shadow-sm transition-all appearance-none cursor-pointer">
                  <option value="Audi">Audi</option>
                  <option value="BMW">BMW</option>
                  <option value="Mercedes">Mercedes-Benz</option>
                  <option value="Volkswagen">Volkswagen</option>
                  <option value="Fiat">Fiat / Alfa Romeo</option>
                  <option value="Porsche">Porsche / Ferrari / Maserati</option>
                  <option value="Altro">Altra Marca Multimarca</option>
                </select>
                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-ink/50 group-hover:text-brand text-xs pointer-events-none transition-colors">
                  <i class="fa-solid fa-chevron-down"></i>
                </span>
              </div>
            </div>

            <div>
              <label for="estimatorService" class="text-[11px] font-black uppercase tracking-[0.16em] text-ink/60 mb-2 block font-display">2. Tipo di Intervento</label>
              <div class="relative group">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-brand text-sm pointer-events-none">
                  <i class="fa-solid fa-screwdriver-wrench"></i>
                </span>
                <select id="estimatorService" onchange="updateEstimatorResult()" class="w-full h-14 pl-11 pr-10 rounded-2xl bg-neutral-50 hover:bg-white border border-ink/15 text-ink font-bold text-sm outline-none focus:bg-white focus:border-brand focus:ring-4 focus:ring-brand/10 shadow-sm transition-all appearance-none cursor-pointer">
                  <option value="tagliando">Tagliando &amp; Cambio Olio</option>
                  <option value="diagnosi">Diagnosi Spia / Centralina ECU</option>
                  <option value="freni">Controllo Freni &amp; Sospensioni</option>
                  <option value="meccanica">Riparazione Meccanica / Motore</option>
                  <option value="clima">Ricarica Clima &amp; Filtri</option>
                </select>
                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-ink/50 group-hover:text-brand text-xs pointer-events-none transition-colors">
                  <i class="fa-solid fa-chevron-down"></i>
                </span>
              </div>
            </div>
          </div>

          <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <div class="text-xs font-bold text-brand uppercase tracking-wider flex items-center gap-2 mb-1 font-display">
                <span class="relative flex h-2.5 w-2.5">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-brand"></span>
                </span>
                <span>STIMA CONSEGNA: <strong id="estimatorTime" class="text-ink">Consegna in 24 ore</strong></span>
              </div>
              <div class="text-xs text-ink/65 font-medium">
                Incluso: <span class="text-ink font-semibold">Diagnosi OBD2 + Garanzia 12 Mesi</span>
              </div>
            </div>

            <button onclick="triggerEstimatedBooking()" class="h-12 px-7 rounded-full bg-brand hover:bg-brand-dark text-white font-bold text-xs shadow-lg shadow-brand/20 transition-all hover:scale-105 active:scale-95 flex items-center justify-center gap-2 flex-shrink-0 cursor-pointer">
              <span>Prenota questo intervento</span>
              <i class="fa-solid fa-arrow-right text-xs"></i>
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script>
    function updateEstimatorResult() {
      const service = document.getElementById('estimatorService').value;
      const timeElem = document.getElementById('estimatorTime');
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
    }
    function triggerEstimatedBooking() {
      const sel = document.getElementById('estimatorService');
      const label = sel ? sel.options[sel.selectedIndex].text : '';
      openBookingModal(label);
    }
  </script>

  <!-- =========================================================
       4. ABOUT SECTION (Real Store Photos + Parallax Depth)
       ========================================================= -->
  <section id="chi-siamo" class="py-24 lg:py-32 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
      <div class="grid lg:grid-cols-2 gap-16 items-center">

        <!-- Real Store Image Grid with Parallax -->
        <div class="relative">
          <div class="grid grid-cols-2 gap-4">
            <div class="space-y-4" data-speed="0.92" data-lag="0.12">
              <div class="aspect-[3/4] rounded-3xl overflow-hidden shadow-lg border border-ink/10 hk-tilt-card">
                <img
                  src="assets/store/workshop-audi-porsche.webp"
                  alt="Interno officina HK Garage con Audi e Porsche"
                  class="w-full h-full object-cover hover:scale-105 transition-transform duration-700"
                  decoding="async"
                />
              </div>
              <div class="aspect-square rounded-3xl bg-ink text-white p-6 flex flex-col justify-between shadow-lg">
                <div class="text-6xl font-display font-black text-brand tabular-nums stat-counter" data-target="10" data-suffix="+" data-decimals="0">10+</div>
                <div class="text-sm font-medium text-white/80 leading-snug">Anni di esperienza sul campo, tra passione e tecnologia.</div>
              </div>
            </div>
            <div class="space-y-4 mt-10" data-speed="1.08" data-lag="0.24">
              <div class="aspect-square rounded-3xl bg-brand text-white p-6 flex flex-col justify-between shadow-lg">
                <div class="text-xs font-bold uppercase tracking-wider text-white/80">Fondatori</div>
                <div>
                  <div class="text-2xl font-display font-black leading-tight">Harshit<br />&amp; Karan</div>
                  <div class="text-xs font-semibold text-white/80 mt-1">Meccanici certificati</div>
                </div>
              </div>
              <div class="aspect-[3/4] rounded-3xl overflow-hidden shadow-lg border border-ink/10 hk-tilt-card">
                <img
                  src="assets/store/store-signage-corner.webp"
                  alt="Sede HK Garage Villa Landri insegna ufficiale"
                  class="w-full h-full object-cover hover:scale-105 transition-transform duration-700"
                  decoding="async"
                />
              </div>
            </div>
          </div>
        </div>

        <!-- Text Side -->
        <div data-scroll-depth="-18">
          <div class="inline-flex items-center gap-2 mb-4">
            <span class="w-8 h-1 bg-brand rounded-full"></span>
            <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">CHI SIAMO</span>
          </div>
          <h2 class="font-display font-black text-ink text-4xl lg:text-5xl leading-[1.05] tracking-tight mb-6">
            Un'officina fatta da meccanici, per automobilisti
          </h2>
          <p class="text-ink/75 text-base leading-relaxed mb-8 font-normal italic">
            HK Garage nasce dalla passione di Harshit e Karan per il mondo dell'auto.
            Dal 2024 ci prendiamo cura dei veicoli dei nostri clienti, con un approccio che unisce competenza tecnica, tecnologia diagnostica
            di ultima generazione e un rapporto umano diretto.
          </p>

          <ul class="space-y-4 mb-10 services-perspective">
            <li class="flex items-start gap-3.5 group/item reveal-envelope delay-100">
              <div class="relative flex items-center justify-center w-6 h-6 flex-shrink-0 mt-0.5">
                <span class="absolute inline-flex h-full w-full rounded-full bg-brand/35 live-tick-pulse-1 pointer-events-none"></span>
                <div class="relative w-6 h-6 rounded-full bg-brand text-white flex items-center justify-center shadow-sm live-tick-badge transition-transform duration-200 group-hover/item:scale-110">
                  <svg class="w-3.5 h-3.5 stroke-white fill-none stroke-[3]" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                  </svg>
                </div>
              </div>
              <span class="text-ink font-semibold text-base italic leading-tight mt-0.5 group-hover/item:text-brand transition-colors">Meccanici certificati e continuamente formati</span>
            </li>
            <li class="flex items-start gap-3.5 group/item reveal-envelope delay-200">
              <div class="relative flex items-center justify-center w-6 h-6 flex-shrink-0 mt-0.5">
                <span class="absolute inline-flex h-full w-full rounded-full bg-brand/35 live-tick-pulse-2 pointer-events-none"></span>
                <div class="relative w-6 h-6 rounded-full bg-brand text-white flex items-center justify-center shadow-sm live-tick-badge transition-transform duration-200 group-hover/item:scale-110">
                  <svg class="w-3.5 h-3.5 stroke-white fill-none stroke-[3]" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                  </svg>
                </div>
              </div>
              <span class="text-ink font-semibold text-base italic leading-tight mt-0.5 group-hover/item:text-brand transition-colors">Preventivi trasparenti prima di ogni intervento</span>
            </li>
            <li class="flex items-start gap-3.5 group/item reveal-envelope delay-300">
              <div class="relative flex items-center justify-center w-6 h-6 flex-shrink-0 mt-0.5">
                <span class="absolute inline-flex h-full w-full rounded-full bg-brand/35 live-tick-pulse-3 pointer-events-none"></span>
                <div class="relative w-6 h-6 rounded-full bg-brand text-white flex items-center justify-center shadow-sm live-tick-badge transition-transform duration-200 group-hover/item:scale-110">
                  <svg class="w-3.5 h-3.5 stroke-white fill-none stroke-[3]" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                  </svg>
                </div>
              </div>
              <span class="text-ink font-semibold text-base italic leading-tight mt-0.5 group-hover/item:text-brand transition-colors">Ricambi originali o equivalenti di qualità OEM</span>
            </li>
            <li class="flex items-start gap-3.5 group/item reveal-envelope delay-400">
              <div class="relative flex items-center justify-center w-6 h-6 flex-shrink-0 mt-0.5">
                <span class="absolute inline-flex h-full w-full rounded-full bg-brand/35 live-tick-pulse-4 pointer-events-none"></span>
                <div class="relative w-6 h-6 rounded-full bg-brand text-white flex items-center justify-center shadow-sm live-tick-badge transition-transform duration-200 group-hover/item:scale-110">
                  <svg class="w-3.5 h-3.5 stroke-white fill-none stroke-[3]" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                  </svg>
                </div>
              </div>
              <span class="text-ink font-semibold text-base italic leading-tight mt-0.5 group-hover/item:text-brand transition-colors">Garanzia scritta 12 mesi su ogni riparazione</span>
            </li>
          </ul>

          <div id="chiSiamoStats" class="grid grid-cols-2 sm:grid-cols-4 gap-6 pt-8 border-t border-ink/10">
            <div>
              <div class="font-display font-black text-3xl text-ink tabular-nums stat-counter" data-target="10" data-suffix="+" data-decimals="0">10+</div>
              <div class="text-xs font-semibold text-ink/60 mt-1">Anni esperienza</div>
            </div>
            <div>
              <div class="font-display font-black text-3xl text-ink tabular-nums stat-counter" data-target="2000" data-suffix="+" data-decimals="0">2000+</div>
              <div class="text-xs font-semibold text-ink/60 mt-1">Clienti felici</div>
            </div>
            <div>
              <div class="font-display font-black text-3xl text-ink tabular-nums stat-counter" data-target="48" data-suffix="h" data-decimals="0">48h</div>
              <div class="text-xs font-semibold text-ink/60 mt-1">Media consegna</div>
            </div>
            <div>
              <div class="font-display font-black text-3xl text-brand tabular-nums stat-counter" data-target="4.9" data-suffix="" data-decimals="1">4.9</div>
              <div class="text-xs font-semibold text-ink/60 mt-1">Stelle Google</div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- =========================================================
       5. STORE & WORKSHOP GALLERY (100% Real Client Photos)
       ========================================================= -->
  <section id="galleria" class="py-24 lg:py-32 bg-white">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">

      <div class="text-center mb-14" data-scroll-depth="-20">
        <div class="inline-flex items-center gap-2 mb-4 justify-center">
          <span class="w-8 h-1 bg-brand rounded-full"></span>
          <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">LA NOSTRA OFFICINA</span>
          <span class="w-8 h-1 bg-brand rounded-full"></span>
        </div>
        <h2 class="font-display font-black text-ink text-4xl lg:text-6xl leading-[1] tracking-tight max-w-3xl mx-auto">
          Uno spazio pensato per il lavoro fatto bene
        </h2>
      </div>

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

      $galleryFiles = array_merge($featuredGalleryFiles, $folderGalleryFiles);
      $perPage = 8;
      $galleryPages = !empty($galleryFiles) ? array_chunk($galleryFiles, $perPage) : [];
      $totalGalleryPages = count($galleryPages);

      // Fixed-size frame bento layouts so every frame has identical outer dimensions
      // while each photo inside has a distinct width & height.
      $bentoLayouts8A = [
        'col-span-3 row-span-2 lg:col-start-1 lg:col-span-5 lg:row-start-1 lg:row-span-4',
        'col-span-3 row-span-1 lg:col-start-6 lg:col-span-4 lg:row-start-1 lg:row-span-2',
        'col-span-3 row-span-1 lg:col-start-10 lg:col-span-3 lg:row-start-1 lg:row-span-3',
        'col-span-2 row-span-1 lg:col-start-6 lg:col-span-4 lg:row-start-3 lg:row-span-2',
        'col-span-2 row-span-1 lg:col-start-10 lg:col-span-3 lg:row-start-4 lg:row-span-3',
        'col-span-2 row-span-2 lg:col-start-1 lg:col-span-2 lg:row-start-5 lg:row-span-2',
        'col-span-2 row-span-1 lg:col-start-3 lg:col-span-3 lg:row-start-5 lg:row-span-2',
        'col-span-2 row-span-1 lg:col-start-6 lg:col-span-4 lg:row-start-5 lg:row-span-2',
      ];
      $bentoLayouts8B = [
        'col-span-3 row-span-2 lg:col-start-8 lg:col-span-5 lg:row-start-1 lg:row-span-4',
        'col-span-3 row-span-1 lg:col-start-4 lg:col-span-4 lg:row-start-1 lg:row-span-2',
        'col-span-3 row-span-1 lg:col-start-1 lg:col-span-3 lg:row-start-1 lg:row-span-3',
        'col-span-2 row-span-1 lg:col-start-4 lg:col-span-4 lg:row-start-3 lg:row-span-2',
        'col-span-2 row-span-1 lg:col-start-1 lg:col-span-3 lg:row-start-4 lg:row-span-3',
        'col-span-2 row-span-2 lg:col-start-4 lg:col-span-3 lg:row-start-5 lg:row-span-2',
        'col-span-2 row-span-1 lg:col-start-7 lg:col-span-4 lg:row-start-5 lg:row-span-2',
        'col-span-2 row-span-1 lg:col-start-11 lg:col-span-2 lg:row-start-5 lg:row-span-2',
      ];
      $bentoLayoutsByCount = [
        1 => ['col-span-6 row-span-4 lg:col-start-1 lg:col-span-12 lg:row-start-1 lg:row-span-6'],
        2 => [
          'col-span-6 row-span-2 lg:col-start-1 lg:col-span-7 lg:row-start-1 lg:row-span-6',
          'col-span-6 row-span-2 lg:col-start-8 lg:col-span-5 lg:row-start-1 lg:row-span-6',
        ],
        3 => [
          'col-span-6 row-span-2 lg:col-start-1 lg:col-span-6 lg:row-start-1 lg:row-span-6',
          'col-span-3 row-span-2 lg:col-start-7 lg:col-span-6 lg:row-start-1 lg:row-span-3',
          'col-span-3 row-span-2 lg:col-start-7 lg:col-span-6 lg:row-start-4 lg:row-span-3',
        ],
        4 => [
          'col-span-3 row-span-2 lg:col-start-1 lg:col-span-5 lg:row-start-1 lg:row-span-6',
          'col-span-3 row-span-2 lg:col-start-6 lg:col-span-7 lg:row-start-1 lg:row-span-3',
          'col-span-3 row-span-2 lg:col-start-6 lg:col-span-3 lg:row-start-4 lg:row-span-3',
          'col-span-3 row-span-2 lg:col-start-9 lg:col-span-4 lg:row-start-4 lg:row-span-3',
        ],
        5 => [
          'col-span-3 row-span-2 lg:col-start-1 lg:col-span-5 lg:row-start-1 lg:row-span-4',
          'col-span-3 row-span-2 lg:col-start-6 lg:col-span-4 lg:row-start-1 lg:row-span-3',
          'col-span-2 row-span-2 lg:col-start-10 lg:col-span-3 lg:row-start-1 lg:row-span-6',
          'col-span-2 row-span-2 lg:col-start-1 lg:col-span-5 lg:row-start-5 lg:row-span-2',
          'col-span-2 row-span-2 lg:col-start-6 lg:col-span-4 lg:row-start-4 lg:row-span-3',
        ],
        6 => [
          'col-span-3 row-span-2 lg:col-start-1 lg:col-span-5 lg:row-start-1 lg:row-span-4',
          'col-span-3 row-span-1 lg:col-start-6 lg:col-span-4 lg:row-start-1 lg:row-span-3',
          'col-span-3 row-span-1 lg:col-start-10 lg:col-span-3 lg:row-start-1 lg:row-span-3',
          'col-span-2 row-span-2 lg:col-start-1 lg:col-span-5 lg:row-start-5 lg:row-span-2',
          'col-span-2 row-span-2 lg:col-start-6 lg:col-span-3 lg:row-start-4 lg:row-span-3',
          'col-span-2 row-span-2 lg:col-start-9 lg:col-span-4 lg:row-start-4 lg:row-span-3',
        ],
        7 => [
          'col-span-3 row-span-2 lg:col-start-1 lg:col-span-5 lg:row-start-1 lg:row-span-4',
          'col-span-3 row-span-1 lg:col-start-6 lg:col-span-4 lg:row-start-1 lg:row-span-2',
          'col-span-3 row-span-1 lg:col-start-10 lg:col-span-3 lg:row-start-1 lg:row-span-3',
          'col-span-2 row-span-1 lg:col-start-6 lg:col-span-4 lg:row-start-3 lg:row-span-2',
          'col-span-2 row-span-1 lg:col-start-10 lg:col-span-3 lg:row-start-4 lg:row-span-3',
          'col-span-2 row-span-2 lg:col-start-1 lg:col-span-5 lg:row-start-5 lg:row-span-2',
          'col-span-4 row-span-1 lg:col-start-6 lg:col-span-4 lg:row-start-5 lg:row-span-2',
        ],
      ];
      ?>

      <div id="galleryViewport" class="relative w-full h-[520px] sm:h-[580px] lg:h-[640px] overflow-hidden" data-lag="0.14">
        <?php foreach ($galleryPages as $pageIdx => $pageFiles):
          $pageCount = count($pageFiles);
          if ($pageCount === 8) {
            $slotClasses = ($pageIdx % 2 === 0) ? $bentoLayouts8A : $bentoLayouts8B;
          } else {
            $slotClasses = $bentoLayoutsByCount[$pageCount] ?? $bentoLayouts8A;
          }
          $activeClasses = $pageIdx === 0
            ? 'opacity-100 scale-100 translate-y-0 pointer-events-auto z-10'
            : 'opacity-0 scale-[0.98] translate-y-2 pointer-events-none z-0';
        ?>
          <div
            data-gallery-page="<?php echo $pageIdx; ?>"
            aria-hidden="<?php echo $pageIdx === 0 ? 'false' : 'true'; ?>"
            class="absolute inset-0 grid grid-cols-6 grid-rows-4 lg:grid-cols-12 lg:grid-rows-6 gap-3 sm:gap-4 w-full h-full transition-all duration-700 ease-out <?php echo $activeClasses; ?>"
          >
            <?php foreach ($pageFiles as $localIdx => $filePath):
              $globalIdx = ($pageIdx * $perPage) + $localIdx;
              $dims = @getimagesize($filePath);
              $wAttr = $dims ? (int)$dims[0] : 1200;
              $hAttr = $dims ? (int)$dims[1] : 900;
              $relUrl = ltrim(str_replace(__DIR__, '', $filePath), '/');
              $title = 'HK Garage Officina · Foto ' . str_pad((string)($globalIdx + 1), 2, '0', STR_PAD_LEFT);
              $slotClass = $slotClasses[$localIdx] ?? 'col-span-2 row-span-1 lg:col-span-3 lg:row-span-2';
            ?>
              <button
                type="button"
                onclick="openLightbox('<?php echo htmlspecialchars($relUrl, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($title, ENT_QUOTES); ?>')"
                class="hk-tilt-card relative group block w-full h-full <?php echo $slotClass; ?> overflow-hidden rounded-2xl bg-neutral-100 border border-ink/10 shadow-sm hover:shadow-xl focus:outline-none cursor-pointer"
                data-scroll-card="<?php echo $localIdx % 4; ?>"
              >
                <img
                  src="<?php echo htmlspecialchars($relUrl); ?>"
                  alt="<?php echo htmlspecialchars($title); ?>"
                  width="<?php echo $wAttr; ?>"
                  height="<?php echo $hAttr; ?>"
                  class="w-full h-full block object-cover group-hover:scale-105 transition-transform duration-700"
                  decoding="async"
                />
              </button>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>
      </div>

      <?php if ($totalGalleryPages > 1): ?>
        <div class="mt-10 flex items-center justify-center gap-4">
          <button
            type="button"
            id="galleryPrevBtn"
            aria-label="Foto precedenti"
            class="w-11 h-11 rounded-full border border-ink/15 bg-white hover:bg-brand hover:border-brand text-ink hover:text-white shadow-sm flex items-center justify-center transition-all hover:scale-105 active:scale-95 cursor-pointer"
          >
            <i class="fa-solid fa-arrow-left text-sm"></i>
          </button>

          <div id="galleryDots" class="flex items-center gap-2 px-2" role="tablist" aria-label="Pagine galleria">
            <?php for ($p = 0; $p < $totalGalleryPages; $p++): ?>
              <button
                type="button"
                data-gallery-dot="<?php echo $p; ?>"
                aria-label="Vai alla pagina <?php echo $p + 1; ?> della galleria"
                aria-selected="<?php echo $p === 0 ? 'true' : 'false'; ?>"
                class="h-2.5 rounded-full transition-all duration-300 cursor-pointer <?php echo $p === 0 ? 'w-7 bg-brand' : 'w-2.5 bg-ink/20 hover:bg-ink/40'; ?>"
              ></button>
            <?php endfor; ?>
          </div>

          <button
            type="button"
            id="galleryNextBtn"
            aria-label="Foto successive"
            class="w-11 h-11 rounded-full border border-ink/15 bg-white hover:bg-brand hover:border-brand text-ink hover:text-white shadow-sm flex items-center justify-center transition-all hover:scale-105 active:scale-95 cursor-pointer"
          >
            <i class="fa-solid fa-arrow-right text-sm"></i>
          </button>
        </div>
      <?php endif; ?>

    </div>
  </section>

  <!-- =========================================================
       6. TESTIMONIALS SECTION
       ========================================================= -->
  <section id="recensioni" class="py-24 lg:py-32 bg-white">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">

      <div class="grid lg:grid-cols-12 gap-8 mb-10 items-end" data-scroll-depth="-18">
        <div class="lg:col-span-6">
          <div class="inline-flex items-center gap-2 mb-4">
            <span class="w-8 h-1 bg-brand rounded-full"></span>
            <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">RECENSIONI VERIFICATE</span>
          </div>
          <h2 class="font-display font-black text-ink text-4xl lg:text-6xl leading-[1] tracking-tight">
            Chi ci prova,<br />
            torna sempre da noi
          </h2>
        </div>
        <div class="lg:col-span-6 flex items-center justify-start lg:justify-end">
          <div class="flex items-center gap-4">
            <div class="text-5xl sm:text-6xl font-display font-black text-brand leading-none tracking-tight">4.9</div>
            <div class="border-l border-ink/10 pl-4">
              <div class="flex gap-1 text-brand text-sm mb-1">
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              </div>
              <div class="text-sm sm:text-base font-bold font-display text-ink">Recensioni Google</div>
              <div class="text-xs text-ink/60 font-medium">100% recensioni autentiche a 5 stelle</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Testimonials JS Ticker -->
      <div id="reviewsWrapper" class="overflow-hidden w-full py-4" style="cursor:default" data-lag="0.16">
        <div id="reviewsCarousel" class="flex items-stretch gap-6" style="width:max-content;will-change:transform;">
          <?php
          $testimonials = [
            [
              'name' => "Jimmy Jansen van 't Land",
              'detail' => '3 recensioni · 3 foto',
              'date' => '2 mesi fa',
              'rating' => 5,
              'text' => "Abbiamo avuto problemi con il nostro camper a noleggio per l'usura di alcune parti del motore. Siamo arrivati senza preavviso e ci hanno aiutato subito. Parlano benissimo inglese e ci hanno dedicato tutto il tempo necessario, anche dopo le 17:00 e di sabato! Ci hanno persino offerto la pizza e un passaggio gratuito a Bergamo. Hanno preso sul serio le nostre preoccupazioni, con prezzi onesti per il lavoro svolto. Grazie mille per averci rimesso in viaggio!",
              'initial' => 'JJ'
            ],
            [
              'name' => 'Giuseppe Mangiola',
              'detail' => '1 recensione',
              'date' => '5 mesi fa',
              'rating' => 5,
              'text' => 'Conosco da anni questi meccanici, seri e professionali ma sopratutto BRAVI in quello che fanno, super consigliati se cercate competenza e qualità.',
              'initial' => 'GM'
            ],
            [
              'name' => 'Parminder Singh',
              'detail' => '1 recensione',
              'date' => '1 anno fa',
              'rating' => 5,
              'text' => 'Ho avuto un’ottima esperienza con questi meccanici: professionali, veloci e sempre disponibili a spiegare con chiarezza il lavoro svolto. Hanno individuato subito il problema e lo hanno risolto in tempi brevi, con costi onesti e senza sorprese. L’officina è ben organizzata e trasmette fiducia già dal primo contatto. Consiglio vivamente a chi cerca serietà, competenza e cortesia: finalmente dei meccanici di cui ci si può fidare!',
              'initial' => 'PS'
            ],
            [
              'name' => 'Navkaranjot Singh',
              'detail' => '2 recensioni · 1 foto',
              'date' => '1 anno fa',
              'rating' => 5,
              'text' => "Officina super consigliata! Lavorano in modo impeccabile, sono seri, onesti e trasparenti, soprattutto quando si tratta di costi. Ti spiegano sempre bene cosa c'è da fare e perché, senza mai cercare di 'allungare il conto'. Si vede che ci tengono al cliente e alla qualità del lavoro. Mi sono sempre trovato benissimo, sia per interventi piccoli che per riparazioni più importanti. Bravi davvero!",
              'initial' => 'NS'
            ],
            [
              'name' => 'Mirko Fontana',
              'detail' => '16 recensioni',
              'date' => '4 mesi fa',
              'rating' => 5,
              'text' => 'Provata x caso con buone aspettative, risultato ottima esperienza oltre le aspettative, bravi competenti e ONESTI. Bravi.',
              'initial' => 'MF'
            ],
            [
              'name' => 'Monica Chamba',
              'detail' => 'Local Guide · 20 recensioni',
              'date' => '1 anno fa',
              'rating' => 5,
              'text' => 'Officina aperta da poco, ma con tanti servizi che non offrono nemmeno officine aperte da molto tempo. Fanno tutti i lavori di meccatronica, gomme, revisioni, manutenzioni ordinarie e straordinarie in modo preciso e veloce. Inoltre ho fatto lavare la mia macchina internamente ed esternamente, servizio più che ottimo!! Danno la macchina di cortesia e offrono anche il ritiro e consegna a domicilio! Sempre disponibili, gentili, educati e professionali! Li consiglio ad occhi chiusi!',
              'initial' => 'MC'
            ],
            [
              'name' => 'Chiara Costanzo',
              'detail' => '6 recensioni',
              'date' => '1 anno fa',
              'rating' => 5,
              'text' => "Bravissimi!!!! Era un anno che cercavo un buon meccanico per l'Aixam di mia mamma, e tramite una mia amica mi ha consigliato loro! Finalmente ho trovato delle persone competenti e oneste e mi hanno risolto il problema che nessuno c'era riuscito prima dopo i milioni di meccanici che avevo consultato! Consigliatissimi! Grazie!!!",
              'initial' => 'CC'
            ],
            [
              'name' => 'Amardeep Singh',
              'detail' => '1 recensione',
              'date' => '2 anni fa',
              'rating' => 5,
              'text' => 'Bravissimi ragazzi, con tanta voglia di lavorare con esperienza e sono molto affidabili. Prezzi bassi. Ho una Audi A3 e una Matiz che ormai porto giù per fare tutto: tagliando, revisione, gomme, parte elettrica ecc. Mi danno pure la macchina di cortesia quindi top. 👍👍💪💪',
              'initial' => 'AS'
            ],
            [
              'name' => 'Harnek Lal',
              'detail' => '2 recensioni',
              'date' => '11 mesi fa',
              'rating' => 5,
              'text' => 'Ottima esperienza con i ragazzi, sono molto in gamba. Bravi.',
              'initial' => 'HL'
            ],
            [
              'name' => 'Petru Moraru',
              'detail' => '2 recensioni',
              'date' => '1 anno fa',
              'rating' => 5,
              'text' => 'Consiglio vivamente HK GARAGE: il miglior meccanico mai conosciuto, sempre serio, preciso e con prezzi onesti. 🤯🤯🤯🥳🥳🥳',
              'initial' => 'PM'
            ],
            [
              'name' => 'Graziano Andriani',
              'detail' => '6 recensioni · 6 foto',
              'date' => '1 anno fa',
              'rating' => 5,
              'text' => 'Ottimo meccanico, personale gentile e pronto a risolvere ogni problematica nel breve tempo possibile. Consigliatissimo!!!',
              'initial' => 'GA'
            ],
            [
              'name' => 'Yawo Teti',
              'detail' => '1 recensione',
              'date' => '1 anno fa',
              'rating' => 5,
              'text' => 'Persone competenti e oneste, sempre disponibili. Complimenti davvero! Posto consigliatissimo!',
              'initial' => 'YT'
            ],
            [
              'name' => 'Calogero Marotta',
              'detail' => '7 recensioni · 2 foto',
              'date' => '2 anni fa',
              'rating' => 5,
              'text' => "Ragazzi affidabili professionalmente preparati, e con tanta voglia di lavorare, onesti e molto educati, con equilibrio di responso prima di sostituire l'inconveniente che presenta il veicolo. Continuate così!",
              'initial' => 'CM'
            ],
            [
              'name' => 'Muhammad Ali',
              'detail' => '1 recensione',
              'date' => '1 anno fa',
              'rating' => 5,
              'text' => 'Veloci sui tempi e disponibili, bravi sulla qualità e soprattutto la chiarezza sui lavori fatti. Grazie, siete stati veloci e gentili.',
              'initial' => 'MA'
            ],
            [
              'name' => 'Houda Ben Ahmed',
              'detail' => '1 recensione · 2 foto',
              'date' => '1 anno fa',
              'rating' => 5,
              'text' => 'Bravissimi nel loro lavoro, gentili e disponibili. Consiglio vivamente questa officina per un servizio eccellente!',
              'initial' => 'HB'
            ]
          ];
          $loopTestimonials = array_merge($testimonials, $testimonials, $testimonials);
          foreach ($loopTestimonials as $tIdx => $t):
          ?>
            <div class="w-[340px] sm:w-[390px] flex-shrink-0 p-7 rounded-[28px] bg-white border border-ink/10 shadow-[0_8px_30px_rgba(0,0,0,0.05)] hover:shadow-[0_20px_50px_rgba(0,0,0,0.10)] flex flex-col justify-between transition-all duration-300 hover:-translate-y-1 relative overflow-hidden group">
              <div>
                <div class="flex items-center justify-between gap-2 mb-5">
                  <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-neutral-50 border border-ink/10">
                    <i class="fa-brands fa-google text-brand text-xs"></i>
                    <div class="flex gap-0.5 text-brand text-[11px]">
                      <?php for($i=0;$i<$t['rating'];$i++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
                    </div>
                  </div>
                  <span class="text-[11px] font-semibold text-ink/55 bg-ink/5 px-2.5 py-1 rounded-full"><?php echo htmlspecialchars($t['date']); ?></span>
                </div>

                <p class="text-ink/80 text-[13.5px] leading-relaxed mb-6 font-normal relative z-10">
                  “<?php echo htmlspecialchars($t['text']); ?>”
                </p>
              </div>

              <div class="flex items-center justify-between gap-3 pt-4 border-t border-ink/10">
                <div class="flex items-center gap-3 min-w-0">
                  <div class="w-10 h-10 rounded-full bg-brand/10 border border-brand/20 text-brand flex items-center justify-center font-black text-xs font-display flex-shrink-0">
                    <?php echo htmlspecialchars($t['initial']); ?>
                  </div>
                  <div class="overflow-hidden">
                    <div class="font-bold text-ink text-sm font-display truncate"><?php echo htmlspecialchars($t['name']); ?></div>
                    <div class="text-[11.5px] text-ink/55 font-medium truncate"><?php echo htmlspecialchars($t['detail']); ?></div>
                  </div>
                </div>
                <span class="w-7 h-7 rounded-full bg-ink/5 text-ink flex items-center justify-center flex-shrink-0 text-[11px]" title="Recensione verificata">
                  <i class="fa-solid fa-check"></i>
                </span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Carousel Controls & Google Review CTA -->
      <div class="flex flex-col sm:flex-row items-center justify-center gap-5 mt-10">
        <div class="flex items-center gap-3">
          <button id="prevReviewBtn" class="w-12 h-12 rounded-full bg-white border border-ink/15 text-ink hover:bg-brand hover:text-white hover:border-brand transition-all flex items-center justify-center shadow-md active:scale-95 cursor-pointer" aria-label="Recensione precedente">
            <i class="fa-solid fa-chevron-left text-sm"></i>
          </button>
          <button id="nextReviewBtn" class="w-12 h-12 rounded-full bg-white border border-ink/15 text-ink hover:bg-brand hover:text-white hover:border-brand transition-all flex items-center justify-center shadow-md active:scale-95 cursor-pointer" aria-label="Recensione successiva">
            <i class="fa-solid fa-chevron-right text-sm"></i>
          </button>
        </div>
        <a
          href="https://www.google.com/maps/place/HK+Garage/@45.6554684,9.7971691,695m/data=!3m1!1e3!4m8!3m7!1s0x47815b00124fe8af:0xbef1c6b9e3902cb4!8m2!3d45.6554647!4d9.799744!9m1!1b1!16s%2Fg%2F11v_4tctdn?entry=ttu&g_ep=EgoyMDI2MTAxOS4wIKXMDSoASAFQAw%3D%3D"
          target="_blank"
          rel="noopener noreferrer"
          class="h-12 px-7 rounded-full bg-ink hover:bg-black text-white font-bold text-sm shadow-lg flex items-center gap-3 transition-all hover:scale-105 active:scale-95 group"
        >
          <i class="fa-brands fa-google text-brand group-hover:scale-110 transition-transform"></i>
          <span>Scrivi la tua recensione su Google</span>
          <i class="fa-solid fa-arrow-up-right-from-square text-xs text-white/60 group-hover:text-white transition-colors"></i>
        </a>
      </div>

    </div>
  </section>

  <!-- =========================================================
       7. NEWS SECTION
       ========================================================= -->
  <section id="news" class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">

      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 lg:mb-14" data-scroll-depth="-18">
        <div>
          <div class="inline-flex items-center gap-2 mb-3">
            <span class="w-8 h-1 bg-brand rounded-full"></span>
            <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">NEWS &amp; AGGIORNAMENTI</span>
          </div>
          <h2 class="font-display font-black text-ink text-4xl sm:text-5xl lg:text-[54px] leading-[1.05] tracking-tight">
            Notizie dall'officina
          </h2>
        </div>
        <a href="news" class="inline-flex items-center gap-2.5 px-6 py-3 rounded-full bg-white hover:bg-ink text-ink hover:text-white border border-ink/15 font-bold text-sm shadow-sm transition-all hover:scale-105 active:scale-95 group">
          <span>Vedi tutte le notizie</span>
          <i class="fa-solid fa-arrow-right text-xs text-brand group-hover:text-white group-hover:translate-x-1 transition-all"></i>
        </a>
      </div>

      <?php
      $categories = [
        ['tag' => 'Tecnologia', 'icon' => 'fa-bolt-lightning', 'pill' => 'bg-ink text-white border-ink', 'fallback_img' => 'assets/services/service-03.webp'],
        ['tag' => 'Manutenzione', 'icon' => 'fa-snowflake', 'pill' => 'bg-brand/10 text-brand border-brand/20', 'fallback_img' => 'assets/services/service-02.webp'],
        ['tag' => 'Normative', 'icon' => 'fa-shield-halved', 'pill' => 'bg-neutral-100 text-ink border-ink/15', 'fallback_img' => 'assets/services/service-04.webp']
      ];
      $newsFrames = !empty($latestNews) ? array_chunk($latestNews, 3) : [];
      $totalNewsFrames = count($newsFrames);
      ?>

      <div id="newsViewport" class="relative w-full overflow-hidden" data-lag="0.12">
        <?php foreach ($newsFrames as $frameIdx => $frameItems):
          $isActiveFrame = ($frameIdx === 0);
          $frameClasses = $isActiveFrame
            ? 'opacity-100 translate-y-0 pointer-events-auto z-10 relative'
            : 'opacity-0 translate-y-3 pointer-events-none z-0 absolute inset-0';
          $featuredItem = $frameItems[0] ?? null;
          $secondaryItems = array_slice($frameItems, 1, 2);
        ?>
          <div
            data-news-frame="<?php echo $frameIdx; ?>"
            aria-hidden="<?php echo $isActiveFrame ? 'false' : 'true'; ?>"
            class="w-full transition-all duration-700 ease-out <?php echo $frameClasses; ?>"
          >
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-7 items-stretch">

              <?php if ($featuredItem):
                $cat0 = $categories[($frameIdx * 3) % count($categories)];
                $img0 = !empty($featuredItem['image']) ? $featuredItem['image'] : $cat0['fallback_img'];
              ?>
                <!-- Featured News Article -->
                <div
                  class="<?php echo empty($secondaryItems) ? 'lg:col-span-12' : 'lg:col-span-6'; ?> hk-tilt-card group bg-white rounded-[28px] p-4 sm:p-5 border border-ink/10 shadow-[0_8px_30px_rgba(0,0,0,0.05)] hover:shadow-[0_20px_50px_rgba(0,0,0,0.10)] flex flex-col justify-between cursor-pointer transition-all duration-300"
                  onclick="openNewsModal(<?php echo htmlspecialchars(json_encode($featuredItem), ENT_QUOTES, 'UTF-8'); ?>)"
                >
                  <div>
                    <div class="relative h-60 sm:h-72 rounded-[20px] overflow-hidden bg-neutral-100 mb-6">
                      <img
                        src="<?php echo htmlspecialchars($img0); ?>"
                        alt="<?php echo htmlspecialchars($featuredItem['title']); ?>"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                        decoding="async"
                      />
                      <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-black/15 pointer-events-none"></div>
                      <div class="absolute top-4 left-4 flex items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/90 backdrop-blur-md text-ink text-xs font-bold font-display shadow-sm">
                          <i class="fa-regular fa-calendar text-brand text-[11px]"></i>
                          <?php echo date('d/m/Y', strtotime($featuredItem['published_date'])); ?>
                        </span>
                      </div>
                      <div class="absolute bottom-4 left-4">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-[11px] font-black uppercase tracking-wider font-display shadow-sm <?php echo $cat0['pill']; ?>">
                          <i class="fa-solid <?php echo $cat0['icon']; ?> text-[10px]"></i>
                          <span><?php echo $cat0['tag']; ?></span>
                        </span>
                      </div>
                    </div>

                    <div class="px-2">
                      <h3 class="font-display font-black text-2xl sm:text-[28px] text-ink mb-3 leading-tight tracking-tight group-hover:text-brand transition-colors">
                        <?php echo htmlspecialchars($featuredItem['title']); ?>
                      </h3>
                      <p class="text-ink/70 text-sm sm:text-[15px] leading-relaxed mb-6 font-normal">
                        <?php echo htmlspecialchars($featuredItem['description']); ?>
                      </p>
                    </div>
                  </div>

                  <div class="flex items-center justify-between w-full pt-4 px-2 mt-auto border-t border-ink/10">
                    <span class="font-bold text-sm text-ink group-hover:text-brand transition-colors">
                      Leggi l'articolo
                    </span>
                    <span class="w-9 h-9 rounded-full bg-ink/5 group-hover:bg-brand text-ink group-hover:text-white flex items-center justify-center transition-all duration-200 group-hover:translate-x-1">
                      <i class="fa-solid fa-arrow-right text-xs"></i>
                    </span>
                  </div>
                </div>
              <?php endif; ?>

              <?php if (!empty($secondaryItems)): ?>
                <!-- Secondary News Stack -->
                <div class="lg:col-span-6 flex flex-col gap-6 lg:gap-7 justify-between">
                  <?php foreach ($secondaryItems as $sIdx => $item):
                    $cat = $categories[(($frameIdx * 3) + $sIdx + 1) % count($categories)];
                    $img = !empty($item['image']) ? $item['image'] : $cat['fallback_img'];
                  ?>
                    <div
                      class="hk-tilt-card group bg-white rounded-[28px] p-4 sm:p-5 border border-ink/10 shadow-[0_8px_30px_rgba(0,0,0,0.05)] hover:shadow-[0_20px_50px_rgba(0,0,0,0.10)] flex flex-col sm:flex-row items-stretch gap-5 flex-1 cursor-pointer transition-all duration-300"
                      onclick="openNewsModal(<?php echo htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8'); ?>)"
                    >
                      <div class="relative w-full sm:w-44 h-48 sm:h-auto flex-shrink-0 rounded-[20px] overflow-hidden bg-neutral-100">
                        <img
                          src="<?php echo htmlspecialchars($img); ?>"
                          alt="<?php echo htmlspecialchars($item['title']); ?>"
                          class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                          decoding="async"
                        />
                        <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent pointer-events-none"></div>
                      </div>

                      <div class="flex flex-col justify-between flex-1 py-1 pr-1">
                        <div>
                          <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <span class="inline-flex items-center gap-1.5 text-ink/60 text-xs font-bold font-display">
                              <i class="fa-regular fa-calendar text-brand text-[11px]"></i>
                              <?php echo date('d/m/Y', strtotime($item['published_date'])); ?>
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border text-[10px] font-black uppercase tracking-wider font-display <?php echo $cat['pill']; ?>">
                              <i class="fa-solid <?php echo $cat['icon']; ?> text-[9px]"></i>
                              <span><?php echo $cat['tag']; ?></span>
                            </span>
                          </div>

                          <h3 class="font-display font-black text-xl text-ink mb-2 leading-snug tracking-tight group-hover:text-brand transition-colors">
                            <?php echo htmlspecialchars($item['title']); ?>
                          </h3>
                          <p class="text-ink/70 text-[13.5px] leading-relaxed mb-4 font-normal">
                            <?php echo htmlspecialchars($item['description']); ?>
                          </p>
                        </div>

                        <div class="flex items-center justify-between w-full pt-3 mt-auto border-t border-ink/10">
                          <span class="font-bold text-xs sm:text-[13px] text-ink group-hover:text-brand transition-colors">
                            Leggi l'articolo
                          </span>
                          <span class="w-8 h-8 rounded-full bg-ink/5 group-hover:bg-brand text-ink group-hover:text-white flex items-center justify-center transition-all duration-200 group-hover:translate-x-1">
                            <i class="fa-solid fa-arrow-right text-[11px]"></i>
                          </span>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>

            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <?php if ($totalNewsFrames > 1): ?>
        <div class="mt-10 flex items-center justify-center gap-4">
          <button
            type="button"
            id="newsPrevBtn"
            aria-label="Notizie precedenti"
            class="w-11 h-11 rounded-full border border-ink/15 bg-white hover:bg-brand hover:border-brand text-ink hover:text-white shadow-sm flex items-center justify-center transition-all hover:scale-105 active:scale-95 cursor-pointer"
          >
            <i class="fa-solid fa-arrow-left text-sm"></i>
          </button>

          <div id="newsDots" class="flex items-center gap-2 px-2" role="tablist" aria-label="Pagine notizie">
            <?php for ($nf = 0; $nf < $totalNewsFrames; $nf++): ?>
              <button
                type="button"
                data-news-dot="<?php echo $nf; ?>"
                aria-label="Vai alla pagina notizie <?php echo $nf + 1; ?>"
                aria-selected="<?php echo $nf === 0 ? 'true' : 'false'; ?>"
                class="h-2.5 rounded-full transition-all duration-300 cursor-pointer <?php echo $nf === 0 ? 'w-7 bg-brand' : 'w-2.5 bg-ink/20 hover:bg-ink/40'; ?>"
              ></button>
            <?php endfor; ?>
          </div>

          <button
            type="button"
            id="newsNextBtn"
            aria-label="Notizie successive"
            class="w-11 h-11 rounded-full border border-ink/15 bg-white hover:bg-brand hover:border-brand text-ink hover:text-white shadow-sm flex items-center justify-center transition-all hover:scale-105 active:scale-95 cursor-pointer"
          >
            <i class="fa-solid fa-arrow-right text-sm"></i>
          </button>
        </div>
      <?php endif; ?>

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

  <!-- News Article Reader Modal -->
  <div id="newsModal" class="fixed inset-0 z-[110] bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 lg:p-6 hidden animate-fade-in" onclick="closeNewsModal()">
    <div class="bg-white max-w-2xl w-full rounded-3xl overflow-hidden shadow-2xl border border-ink/10 relative max-h-[90vh] flex flex-col overscroll-contain" onclick="event.stopPropagation()">
      <button type="button" onclick="closeNewsModal()" class="absolute top-4 right-4 w-10 h-10 rounded-full bg-black/60 hover:bg-black text-white flex items-center justify-center z-30 transition-colors shadow-lg cursor-pointer">
        <i class="fa-solid fa-xmark text-lg"></i>
      </button>

      <div class="overflow-y-auto custom-scrollbar">
        <div id="newsModalImgContainer" class="w-full h-64 sm:h-72 overflow-hidden relative bg-slate-100 hidden">
          <img id="newsModalImg" src="" alt="" class="w-full h-full object-cover" />
          <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
          <div class="absolute bottom-4 left-6 right-6">
            <span id="newsModalBadge" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand text-white text-xs font-bold font-display shadow-md">
              <i class="fa-regular fa-calendar"></i>
              <span id="newsModalDateBanner"></span>
            </span>
          </div>
        </div>

        <div class="p-6 sm:p-8">
          <div id="newsModalDateOnly" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-ink/5 text-ink/70 text-xs font-bold font-display mb-3">
            <i class="fa-regular fa-calendar text-brand text-xs"></i>
            <span id="newsModalDate"></span>
          </div>

          <h2 id="newsModalTitle" class="font-display font-black text-2xl sm:text-3xl text-ink leading-snug tracking-tight mb-6"></h2>
          <div id="newsModalContent" class="text-ink/80 text-base leading-relaxed space-y-4 font-normal whitespace-pre-line border-t border-ink/10 pt-6"></div>

          <div class="mt-8 pt-6 border-t border-ink/10 flex flex-col sm:flex-row items-center justify-between gap-4">
            <button onclick="closeNewsModal(); openBookingModal();" class="w-full sm:w-auto h-12 px-7 rounded-full bg-brand hover:bg-brand-dark text-white font-bold text-sm shadow-lg transition-transform hover:scale-105 flex items-center justify-center gap-2 cursor-pointer">
              <i class="fa-solid fa-calendar-check text-xs"></i>
              <span>Prenota per questa assistenza</span>
            </button>
            <button onclick="closeNewsModal()" class="w-full sm:w-auto h-12 px-6 rounded-full border border-ink/15 hover:bg-ink/5 text-ink font-bold text-sm transition-colors cursor-pointer">
              Chiudi articolo
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- 3D Scroll-Stage & Interactive Tilt Engine -->
  <script>
    function openNewsModal(item) {
      if (!item) return;
      document.getElementById('newsModalTitle').textContent = item.title || '';
      const formattedDate = item.published_date ? new Date(item.published_date).toLocaleDateString('it-IT', { day: '2-digit', month: 'long', year: 'numeric' }) : '';
      document.getElementById('newsModalDate').textContent = formattedDate;
      document.getElementById('newsModalDateBanner').textContent = formattedDate;
      document.getElementById('newsModalContent').textContent = item.description || '';

      const imgContainer = document.getElementById('newsModalImgContainer');
      const imgElem = document.getElementById('newsModalImg');
      const dateOnlyBadge = document.getElementById('newsModalDateOnly');

      if (item.image && item.image.trim() !== '') {
        imgElem.src = item.image;
        imgContainer.classList.remove('hidden');
        dateOnlyBadge.classList.add('hidden');
      } else {
        imgContainer.classList.add('hidden');
        dateOnlyBadge.classList.remove('hidden');
      }

      const modal = document.getElementById('newsModal');
      modal.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
    }

    function closeNewsModal() {
      const modal = document.getElementById('newsModal');
      modal.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
    }

    (function() {
      const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const track = document.getElementById('hk-scroll-track');
      const world = document.getElementById('hk3dWorld');
      const layers = Array.from(document.querySelectorAll('.hk-chapter-layer'));
      const dots = Array.from(document.querySelectorAll('.hk-rail-dot'));
      const scrollCue = document.getElementById('hkScrollCue');

      if (track && layers.length && !prefersReducedMotion) {
        const chapterRanges = [
          [0.00, 0.27],
          [0.24, 0.54],
          [0.51, 0.80],
          [0.77, 1.00]
        ];

        function clamp(v, min, max) {
          return Math.max(min, Math.min(max, v));
        }

        function updateScrollStage() {
          const rect = track.getBoundingClientRect();
          const maxScroll = Math.max(1, track.offsetHeight - window.innerHeight);
          const p = clamp(-rect.top / maxScroll, 0, 1);

          if (scrollCue) {
            scrollCue.style.opacity = p < 0.06 ? '1' : '0';
          }

          let activeIndex = 0;
          layers.forEach((layer, idx) => {
            const [start, end] = chapterRanges[idx];
            const span = end - start;
            let op = 0;

            if (idx === 0 && p < end) {
              op = p < end - 0.08 ? 1 : clamp((end - p) / 0.08, 0, 1);
            } else if (idx === layers.length - 1 && p >= start) {
              op = p > start + 0.08 ? 1 : clamp((p - start) / 0.08, 0, 1);
            } else if (p >= start && p <= end) {
              const fadeIn = clamp((p - start) / 0.07, 0, 1);
              const fadeOut = clamp((end - p) / 0.07, 0, 1);
              op = Math.min(fadeIn, fadeOut);
            }

            layer.style.opacity = op.toFixed(3);
            layer.classList.toggle('is-active', op > 0.35);

            const localP = clamp((p - start) / span, 0, 1);
            const bgPlate = layer.querySelector('.hk-bg-plate');
            if (bgPlate) {
              const scale = 1.0 + localP * 0.09;
              const ty = (0.5 - localP) * 26;
              bgPlate.style.transform = `scale(${scale.toFixed(4)}) translateY(${ty.toFixed(1)}px)`;
            }

            if (op > 0.45) activeIndex = idx;
          });

          dots.forEach((dot, i) => dot.classList.toggle('active', i === activeIndex));
        }

        window.addEventListener('scroll', updateScrollStage, { passive: true });
        window.addEventListener('resize', updateScrollStage, { passive: true });
        updateScrollStage();

        // Clickable chapter rail dots
        dots.forEach((dot, idx) => {
          dot.addEventListener('click', () => {
            const targetFractions = [0.0, 0.36, 0.64, 0.90];
            const maxScroll = Math.max(1, track.offsetHeight - window.innerHeight);
            const destY = track.offsetTop + maxScroll * targetFractions[idx];
            if (window.smoother) {
              window.smoother.scrollTo(destY, true);
            } else {
              window.scrollTo({ top: destY, behavior: 'smooth' });
            }
          });
        });

        // Subtle 3D mouse perspective on desktop
        if (world && window.matchMedia('(pointer: fine)').matches) {
          const stage = document.getElementById('hk-scroll-stage');
          stage.addEventListener('mousemove', (e) => {
            const rx = ((e.clientY / window.innerHeight) - 0.5) * -3.5;
            const ry = ((e.clientX / window.innerWidth) - 0.5) * 4.5;
            world.style.transform = `rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg)`;
          });
          stage.addEventListener('mouseleave', () => {
            world.style.transform = 'rotateX(0deg) rotateY(0deg)';
          });
        }
      }

      // 3D Interactive Tilt Cards for Services & Gallery
      if (!prefersReducedMotion && window.matchMedia('(pointer: fine)').matches) {
        document.querySelectorAll('.hk-tilt-card').forEach((card) => {
          card.addEventListener('mousemove', (e) => {
            const r = card.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width - 0.5;
            const y = (e.clientY - r.top) / r.height - 0.5;
            card.style.transform = `perspective(1000px) rotateX(${(-y * 6).toFixed(2)}deg) rotateY(${(x * 6).toFixed(2)}deg) translateY(-4px)`;
          });
          card.addEventListener('mouseleave', () => {
            card.style.transform = '';
          });
        });
      }

      // Auto-cycle + manual arrow button for the 3 store photos on the right side of the hero section
      const heroSlides = Array.from(document.querySelectorAll('[data-hero-slide]'));
      const heroRightTag = document.getElementById('heroRightTag');
      const heroRightNextBtn = document.getElementById('heroRightNextBtn');
      if (heroSlides.length > 0 && heroRightTag) {
        const heroSlideTags = [
          '01 / LA SEDE',
          '02 / PIAZZALE & BAIA',
          '03 / INSEGNA & OFFICINA'
        ];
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

          heroRightTag.style.opacity = '0';
          setTimeout(() => {
            heroRightTag.textContent = heroSlideTags[heroSlideIndex] || '';
            heroRightTag.style.opacity = '1';
          }, 180);
        }

        function startHeroAutoCycle() {
          if (prefersReducedMotion) return;
          if (heroAutoTimer) clearInterval(heroAutoTimer);
          heroAutoTimer = setInterval(goToNextHeroSlide, 5000);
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

      // GSAP ScrollSmoother + ScrollTrigger section effects
      window.addEventListener('DOMContentLoaded', () => {
        if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;
        gsap.registerPlugin(ScrollTrigger);

        // Apply ScrollSmoother speed/lag to ALL sections & cards for consistent site-wide motion
        if (window.smoother && typeof window.smoother.effects === 'function') {
          window.smoother.effects('[data-scroll-depth]', { speed: 0.92, lag: 0.14 });
          document.querySelectorAll('[data-scroll-card]').forEach((el) => {
            if (el.closest('[data-gallery-page]')) return;
            const col = parseInt(el.getAttribute('data-scroll-card') || '0', 10);
            window.smoother.effects(el, { lag: 0.08 + col * 0.1 });
          });
        }

        // Smooth ScrollTrigger reveal for manifesto/scale statements
        document.querySelectorAll('[data-scroll-scale]').forEach((el) => {
          gsap.fromTo(el,
            { opacity: 0.15, y: 40, scale: 0.92 },
            {
              opacity: 1,
              y: 0,
              scale: 1,
              ease: 'power2.out',
              scrollTrigger: {
                trigger: el,
                start: 'top 88%',
                end: 'top 40%',
                scrub: true
              }
            }
          );
        });

        // Accelerated upward glide as each section passes on scroll
        document.querySelectorAll('#smooth-content section').forEach((sec) => {
          gsap.fromTo(sec,
            { y: 0 },
            {
              y: -90,
              ease: 'none',
              scrollTrigger: {
                trigger: sec,
                start: 'top top',
                end: 'bottom top',
                scrub: true
              }
            }
          );
        });

        // Smooth ScrollTrigger entry for visible cards (Services, Calculator, News)
        document.querySelectorAll('[data-scroll-card]').forEach((el) => {
          if (el.closest('[data-gallery-page]')) return;
          const col = parseInt(el.getAttribute('data-scroll-card') || '0', 10);
          gsap.fromTo(el,
            { opacity: 0, y: 36 + col * 10, scale: 0.96 },
            {
              opacity: 1,
              y: 0,
              scale: 1,
              duration: 0.8,
              delay: col * 0.08,
              ease: 'power3.out',
              clearProps: 'transform',
              scrollTrigger: {
                trigger: el,
                start: 'top 90%',
                once: true
              }
            }
          );
        });

        ScrollTrigger.refresh();
      });

      window.addEventListener('load', () => {
        if (typeof ScrollTrigger !== 'undefined') {
          ScrollTrigger.refresh();
        }
      });

      // Services Pagination (2 services per frame + bottom arrows, dots & auto-cycle)
      const serviceFrames = Array.from(document.querySelectorAll('[data-service-frame]'));
      if (serviceFrames.length > 1) {
        const serviceDots = Array.from(document.querySelectorAll('[data-service-dot]'));
        const servicesPrevBtn = document.getElementById('servicesPrevBtn');
        const servicesNextBtn = document.getElementById('servicesNextBtn');
        const servicesViewport = document.getElementById('servicesViewport');
        let currentServiceFrame = 0;
        let serviceAutoTimer = null;

        function setServiceFrame(targetIdx) {
          const total = serviceFrames.length;
          currentServiceFrame = ((targetIdx % total) + total) % total;

          serviceFrames.forEach((frameEl, idx) => {
            const isActive = idx === currentServiceFrame;
            frameEl.setAttribute('aria-hidden', isActive ? 'false' : 'true');
            frameEl.classList.remove(
              'opacity-100', 'translate-y-0', 'pointer-events-auto', 'z-10', 'relative',
              'opacity-0', 'translate-y-3', 'pointer-events-none', 'z-0', 'absolute', 'inset-0'
            );
            if (isActive) {
              frameEl.classList.add('opacity-100', 'translate-y-0', 'pointer-events-auto', 'z-10', 'relative');
            } else {
              frameEl.classList.add('opacity-0', 'translate-y-3', 'pointer-events-none', 'z-0', 'absolute', 'inset-0');
            }
          });

          serviceDots.forEach((dotEl, idx) => {
            const isActive = idx === currentServiceFrame;
            dotEl.setAttribute('aria-selected', isActive ? 'true' : 'false');
            dotEl.className = 'h-2.5 rounded-full transition-all duration-300 cursor-pointer ' +
              (isActive ? 'w-7 bg-brand' : 'w-2.5 bg-ink/20 hover:bg-ink/40');
          });
        }

        function startServiceAutoCycle() {
          if (serviceAutoTimer) clearInterval(serviceAutoTimer);
          serviceAutoTimer = setInterval(() => {
            setServiceFrame(currentServiceFrame + 1);
          }, 4000);
        }

        if (servicesPrevBtn) {
          servicesPrevBtn.addEventListener('click', () => {
            setServiceFrame(currentServiceFrame - 1);
            startServiceAutoCycle();
          });
        }
        if (servicesNextBtn) {
          servicesNextBtn.addEventListener('click', () => {
            setServiceFrame(currentServiceFrame + 1);
            startServiceAutoCycle();
          });
        }
        serviceDots.forEach((dotEl) => {
          dotEl.addEventListener('click', () => {
            const idx = parseInt(dotEl.getAttribute('data-service-dot') || '0', 10);
            setServiceFrame(idx);
            startServiceAutoCycle();
          });
        });

        startServiceAutoCycle();
      }

      // News Pagination (3 news per frame + bottom arrows & dots)
      const newsFrames = Array.from(document.querySelectorAll('[data-news-frame]'));
      if (newsFrames.length > 1) {
        const newsDots = Array.from(document.querySelectorAll('[data-news-dot]'));
        const newsPrevBtn = document.getElementById('newsPrevBtn');
        const newsNextBtn = document.getElementById('newsNextBtn');
        let currentNewsFrame = 0;

        function setNewsFrame(targetIdx) {
          const total = newsFrames.length;
          currentNewsFrame = ((targetIdx % total) + total) % total;

          newsFrames.forEach((frameEl, idx) => {
            const isActive = idx === currentNewsFrame;
            frameEl.setAttribute('aria-hidden', isActive ? 'false' : 'true');
            frameEl.classList.remove(
              'opacity-100', 'translate-y-0', 'pointer-events-auto', 'z-10', 'relative',
              'opacity-0', 'translate-y-3', 'pointer-events-none', 'z-0', 'absolute', 'inset-0'
            );
            if (isActive) {
              frameEl.classList.add('opacity-100', 'translate-y-0', 'pointer-events-auto', 'z-10', 'relative');
            } else {
              frameEl.classList.add('opacity-0', 'translate-y-3', 'pointer-events-none', 'z-0', 'absolute', 'inset-0');
            }
          });

          newsDots.forEach((dotEl, idx) => {
            const isActive = idx === currentNewsFrame;
            dotEl.setAttribute('aria-selected', isActive ? 'true' : 'false');
            dotEl.className = 'h-2.5 rounded-full transition-all duration-300 cursor-pointer ' +
              (isActive ? 'w-7 bg-brand' : 'w-2.5 bg-ink/20 hover:bg-ink/40');
          });
        }

        if (newsPrevBtn) {
          newsPrevBtn.addEventListener('click', () => setNewsFrame(currentNewsFrame - 1));
        }
        if (newsNextBtn) {
          newsNextBtn.addEventListener('click', () => setNewsFrame(currentNewsFrame + 1));
        }
        newsDots.forEach((dotEl) => {
          dotEl.addEventListener('click', () => {
            const idx = parseInt(dotEl.getAttribute('data-news-dot') || '0', 10);
            setNewsFrame(idx);
          });
        });
      }

      // Gallery Pagination (8 images per page + bottom arrows, dots & auto-cycle)
      const galleryPages = Array.from(document.querySelectorAll('[data-gallery-page]'));
      if (galleryPages.length > 1) {
        const galleryDots = Array.from(document.querySelectorAll('[data-gallery-dot]'));
        const galleryPrevBtn = document.getElementById('galleryPrevBtn');
        const galleryNextBtn = document.getElementById('galleryNextBtn');
        const galleryViewport = document.getElementById('galleryViewport');
        let currentGalleryPage = 0;
        let galleryAutoTimer = null;

        function setGalleryPage(targetIdx) {
          const total = galleryPages.length;
          currentGalleryPage = ((targetIdx % total) + total) % total;

          galleryPages.forEach((pageEl, idx) => {
            const isActive = idx === currentGalleryPage;
            pageEl.setAttribute('aria-hidden', isActive ? 'false' : 'true');
            pageEl.classList.remove(
              'opacity-100', 'scale-100', 'translate-y-0', 'pointer-events-auto', 'z-10',
              'opacity-0', 'scale-[0.98]', 'translate-y-2', 'pointer-events-none', 'z-0'
            );
            if (isActive) {
              pageEl.classList.add('opacity-100', 'scale-100', 'translate-y-0', 'pointer-events-auto', 'z-10');
              pageEl.querySelectorAll('[data-scroll-card]').forEach((card) => {
                card.style.opacity = '1';
                card.style.transform = 'translate3d(0, 0, 0) scale(1)';
              });
            } else {
              pageEl.classList.add('opacity-0', 'scale-[0.98]', 'translate-y-2', 'pointer-events-none', 'z-0');
            }
          });

          galleryDots.forEach((dotEl, idx) => {
            const isActive = idx === currentGalleryPage;
            dotEl.setAttribute('aria-selected', isActive ? 'true' : 'false');
            dotEl.className = 'h-2.5 rounded-full transition-all duration-300 cursor-pointer ' +
              (isActive ? 'w-7 bg-brand' : 'w-2.5 bg-ink/20 hover:bg-ink/40');
          });
        }

        function startGalleryAutoCycle() {
          if (prefersReducedMotion) return;
          if (galleryAutoTimer) clearInterval(galleryAutoTimer);
          galleryAutoTimer = setInterval(() => {
            setGalleryPage(currentGalleryPage + 1);
          }, 3500);
        }

        function stopGalleryAutoCycle() {
          if (galleryAutoTimer) {
            clearInterval(galleryAutoTimer);
            galleryAutoTimer = null;
          }
        }

        if (galleryPrevBtn) {
          galleryPrevBtn.addEventListener('click', () => {
            setGalleryPage(currentGalleryPage - 1);
            startGalleryAutoCycle();
          });
        }
        if (galleryNextBtn) {
          galleryNextBtn.addEventListener('click', () => {
            setGalleryPage(currentGalleryPage + 1);
            startGalleryAutoCycle();
          });
        }
        galleryDots.forEach((dotEl) => {
          dotEl.addEventListener('click', () => {
            const idx = parseInt(dotEl.getAttribute('data-gallery-dot') || '0', 10);
            setGalleryPage(idx);
            startGalleryAutoCycle();
          });
        });

        if (galleryViewport) {
          galleryViewport.addEventListener('mouseenter', stopGalleryAutoCycle);
          galleryViewport.addEventListener('mouseleave', startGalleryAutoCycle);
        }

        startGalleryAutoCycle();
      }
    })();
  </script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
