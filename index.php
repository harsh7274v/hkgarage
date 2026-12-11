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
  <section id="home" aria-label="HK Garage Store & Workshop" class="relative min-h-[82vh] lg:min-h-screen flex items-center overflow-hidden bg-white">
    <img
      src="assets/store/store-exterior-wide.webp"
      alt="Sede esterna HK Garage a Villa Landri con insegna ufficiale"
      class="hk-bg-plate"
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

          <h1 class="font-display font-black text-ink text-[38px] sm:text-5xl md:text-6xl lg:text-[60px] xl:text-[68px] leading-[0.96] tracking-tight">
            <span class="block">La tua auto,</span>
            <span class="block">nelle mani <span class="text-brand">giuste</span></span>
          </h1>

          <p class="mt-5 text-base sm:text-lg text-ink/80 max-w-xl leading-relaxed font-medium">
             Scopri la nostra sede operativa: riparazioni meccaniche, diagnosi elettronica 4.0,
            centro revisioni e gommista sotto un unico tetto.
          </p>

          <div class="mt-7 flex flex-wrap items-center gap-6 sm:gap-8">
            <button onclick="openBookingModal()" class="h-12 sm:h-14 pl-7 sm:pl-8 pr-2.5 sm:pr-3 rounded-full bg-brand hover:bg-brand-dark text-white font-bold text-sm sm:text-base shadow-xl shadow-brand/25 transition-all hover:scale-105 active:scale-95 flex items-center gap-3 group cursor-pointer">
              <span>Prenota un intervento</span>
              <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white text-brand flex items-center justify-center shrink-0 transition-transform group-hover:scale-110">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <rect x="3" y="4" width="18" height="18" rx="3" ry="3"></rect>
                  <line x1="16" y1="2" x2="16" y2="6"></line>
                  <line x1="8" y1="2" x2="8" y2="6"></line>
                  <line x1="3" y1="10" x2="21" y2="10"></line>
                  <path d="M9 16l2 2 4-4"></path>
                </svg>
              </span>
            </button>
            <a href="https://maps.app.goo.gl/d8gHEsysJmSSSq6r6" target="_blank" rel="noopener noreferrer" class="h-12 sm:h-14 pl-7 sm:pl-8 pr-2.5 sm:pr-3 rounded-full bg-[#34A853] hover:bg-[#2A8E45] text-white font-bold text-sm sm:text-base shadow-xl shadow-[#34A853]/25 transition-all hover:scale-105 active:scale-95 inline-flex items-center gap-3 group">
              <span>Portami qui</span>
              <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white flex items-center justify-center shrink-0 transition-transform group-hover:scale-110">
                <svg class="w-6 h-6 sm:w-7 sm:h-7" viewBox="0 0 24 24" aria-hidden="true">
                  <path fill="#1A73E8" d="M12 2C8.13 2 5 5.13 5 9c0 1.74.5 3.37 1.41 4.84.95 1.54 2.2 2.86 3.16 4.4.47.75.81 1.45 1.17 2.26.26.55.47 1.5 1.26 1.5s1-.95 1.25-1.5c.37-.81.7-1.51 1.17-2.26.96-1.53 2.21-2.85 3.16-4.4C18.5 12.37 19 10.74 19 9c0-3.87-3.13-7-7-7z"/>
                  <path fill="#EA4335" d="M12 2C9.64 2 7.56 3.17 6.29 4.96l3.92 3.29L15.17 2.75A6.96 6.96 0 0 0 12 2z"/>
                  <path fill="#4285F4" d="M15.17 2.75l-4.96 5.5 3.69 3.1L18.42 6.08A7.01 7.01 0 0 0 15.17 2.75z"/>
                  <path fill="#FBBC04" d="M6.29 4.96A6.96 6.96 0 0 0 5 9c0 1.74.5 3.37 1.41 4.84l3.8-5.59-3.92-3.29z"/>
                  <path fill="#34A853" d="M10.21 8.25l-3.8 5.59c.95 1.54 2.2 2.86 3.16 4.4.47.75.81 1.45 1.17 2.26.26.55.47 1.5 1.26 1.5s1-.95 1.25-1.5c.37-.81.7-1.51 1.17-2.26.96-1.53 2.21-2.85 3.16-4.4.91-1.47 1.42-3.1 1.42-4.84 0-1.05-.21-2.05-.58-2.92L13.9 11.35l-3.69-3.1z"/>
                  <circle fill="#FFFFFF" cx="12" cy="9" r="2.6"/>
                </svg>
              </span>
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
              <div class="text-white font-display font-black text-lg leading-tight mt-0.5">Via dei Livelli di Sopra 3A, Villa Landri (BG)</div>
                <div class="flex items-center gap-2">
                  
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

  <!-- Brand Logos Marquee Section -->
  <section class="py-12 bg-white overflow-hidden relative">
    <div class="max-w-7xl mx-auto px-5 lg:px-8" data-scroll-card="0">
      <div class="text-center text-xs font-black text-brand tracking-[0.2em] uppercase mb-10 font-display">
        LAVORIAMO SU TUTTE LE PRINCIPALI MARCHE
      </div>

      <div class="w-full space-y-10">
        <!-- Subsection 1: Premium & Luxury Cars -->
        <div>
          <div class="flex items-center gap-2 mb-4 px-2">
            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
            <span class="text-xs font-black text-amber-600 tracking-widest uppercase font-display">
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
                <span class="font-display font-black text-sm text-ink/70 group-hover:text-amber-600 tracking-tight transition-colors">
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
                <span class="font-display font-black text-sm text-ink/70 group-hover:text-amber-600 tracking-tight transition-colors">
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
          <h2 class="font-display font-bold text-ink text-3xl sm:text-4xl lg:text-[42px] leading-[1.08] tracking-tight">
            Ogni servizio per la tua auto

          </h2>
        </div>
      </div>

      <?php
      $curatedServices = [
        [
          'num' => '01',
          'name' => 'Autoriparazioni',
          'image' => 'assets/services/service-01.webp',
          'features' => ['Motore, cambio e frizione', 'Riparazioni meccaniche complete', 'Ricambi di qualità certificata'],
          'hex' => '#EF4444',
          'bullet_bg' => 'bg-[#EF4444]',
          'arrow' => 'text-[#EF4444]'
        ],
        [
          'num' => '02',
          'name' => 'Tagliandi e Manutenzione',
          'image' => 'assets/services/service-02.webp',
          'features' => ['Cambio olio e filtri', 'Sostituzione cinghie', 'Controlli completi di sicurezza'],
          'hex' => '#F59E0B',
          'bullet_bg' => 'bg-[#F59E0B]',
          'arrow' => 'text-[#F59E0B]'
        ],
        [
          'num' => '03',
          'name' => 'Elettrauto',
          'image' => 'assets/services/service-03.webp',
          'features' => ['Diagnosi computerizzata ECU', 'Azzeramento spie e anomalie', 'Batterie, alternatori e impianti'],
          'hex' => '#0EA5E9',
          'bullet_bg' => 'bg-[#0EA5E9]',
          'arrow' => 'text-[#0EA5E9]'
        ],
        [
          'num' => '04',
          'name' => 'Centro Revisioni',
          'image' => 'assets/services/service-04.webp',
          'features' => ['Revisioni ministeriali periodiche', 'Controlli pre-revisione', 'Test emissioni e sicurezza'],
          'hex' => '#10B981',
          'bullet_bg' => 'bg-[#10B981]',
          'arrow' => 'text-[#10B981]'
        ],
        [
          'num' => '05',
          'name' => 'Gommista',
          'image' => 'assets/services/service-05.webp',
          'features' => ['Cambio gomme stagionale', 'Convergenza & assetto 3D', 'Equilibratura laser'],
          'hex' => '#8B5CF6',
          'bullet_bg' => 'bg-[#8B5CF6]',
          'arrow' => 'text-[#8B5CF6]'
        ],
        [
          'num' => '06',
          'name' => 'Recupero Stradale',
          'image' => 'assets/services/service-06.webp',
          'features' => ['Assistenza rapida H24', 'Recupero veicolo fermo', 'Trasporto in totale sicurezza'],
          'hex' => '#F97316',
          'bullet_bg' => 'bg-[#F97316]',
          'arrow' => 'text-[#F97316]'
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
            class="w-full transition-all duration-1000 ease-out <?php echo $frameClasses; ?>"
          >
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-5 items-stretch">

              <?php foreach ($frameItems as $s): ?>
                <div
                  class="group bg-[#FAF9F7] hover:bg-[#F3F1ED] rounded-[24px] p-3.5 border border-ink/[0.06] shadow-[0_8px_24px_rgba(0,0,0,0.03)] hover:shadow-[0_16px_40px_rgba(0,0,0,0.08)] transition-all duration-300 hover:-translate-y-1 flex flex-col"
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
                    <h3 class="font-display font-black text-lg text-ink leading-snug tracking-tight mb-3 group-hover:text-brand transition-colors">
                      <?php echo htmlspecialchars($s['name']); ?>
                    </h3>
                    <ul class="space-y-1.5 italic">
                      <?php foreach ($s['features'] as $f): ?>
                        <li class="flex items-center gap-2 text-xs font-medium text-ink/75">
                          <span class="w-1.5 h-1.5 rounded-full <?php echo $s['bullet_bg']; ?> flex-shrink-0"></span>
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
            class="w-11 h-11 rounded-full border border-ink/10 bg-[#FAF9F7] hover:bg-brand hover:border-brand text-ink hover:text-white shadow-sm flex items-center justify-center transition-all hover:scale-105 active:scale-95 cursor-pointer"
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
            class="w-11 h-11 rounded-full border border-ink/10 bg-[#FAF9F7] hover:bg-brand hover:border-brand text-ink hover:text-white shadow-sm flex items-center justify-center transition-all hover:scale-105 active:scale-95 cursor-pointer"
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
            <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">PRENOTA IL TUO INTERVENTO</span>
          </div>
          <h3 class="font-display font-bold text-ink text-2xl lg:text-3xl leading-[1.08] tracking-tight mb-3">
           Il tuo appuntamento in pochi click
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
                <span class="absolute left-2 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white border border-ink/10 shadow-sm text-brand text-base flex items-center justify-center pointer-events-none">
                  <i class="fa-solid fa-car-side"></i>
                </span>
                <select id="estimatorBrand" onchange="updateEstimatorResult()" class="w-full h-14 pl-[60px] pr-11 rounded-full bg-neutral-50 hover:bg-white border border-ink/15 text-ink font-bold text-sm outline-none focus:bg-white focus:border-ink/25 focus:ring-0 shadow-sm transition-all appearance-none cursor-pointer">
                  <option value="Audi">Audi</option>
                  <option value="BMW">BMW</option>
                  <option value="Mercedes">Mercedes-Benz</option>
                  <option value="Volkswagen">Volkswagen</option>
                  <option value="Fiat">Fiat / Alfa Romeo</option>
                  <option value="Porsche">Porsche / Ferrari / Maserati</option>
                  <option value="Altro">Altra Marca Multimarca</option>
                </select>
                <span class="absolute right-5 top-1/2 -translate-y-1/2 text-ink/50 group-hover:text-brand text-xs pointer-events-none transition-colors">
                  <i class="fa-solid fa-chevron-down"></i>
                </span>
              </div>
            </div>

            <div>
              <label for="estimatorService" class="text-[11px] font-black uppercase tracking-[0.16em] text-ink/60 mb-2 block font-display">2. Tipo di Intervento</label>
              <div class="relative group">
                <span class="absolute left-2 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white border border-ink/10 shadow-sm text-brand text-base flex items-center justify-center pointer-events-none">
                  <i class="fa-solid fa-screwdriver-wrench"></i>
                </span>
                <select id="estimatorService" onchange="updateEstimatorResult()" class="w-full h-14 pl-[60px] pr-11 rounded-full bg-neutral-50 hover:bg-white border border-ink/15 text-ink font-bold text-sm outline-none focus:bg-white focus:border-ink/25 focus:ring-0 shadow-sm transition-all appearance-none cursor-pointer">
                  <option value="tagliando">Tagliando &amp; Cambio Olio</option>
                  <option value="diagnosi">Diagnosi Spia / Centralina ECU</option>
                  <option value="freni">Controllo Freni &amp; Sospensioni</option>
                  <option value="meccanica">Riparazione Meccanica / Motore</option>
                  <option value="clima">Ricarica Clima &amp; Filtri</option>
                </select>
                <span class="absolute right-5 top-1/2 -translate-y-1/2 text-ink/50 group-hover:text-brand text-xs pointer-events-none transition-colors">
                  <i class="fa-solid fa-chevron-down"></i>
                </span>
              </div>
            </div>
          </div>

          <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <div class="text-xs font-bold text-emerald-600 uppercase tracking-wider flex items-center gap-2 mb-1 font-display">
                <span class="relative flex h-2.5 w-2.5">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                </span>
                <span>STIMA CONSEGNA: <strong id="estimatorTime" class="text-ink">Consegna in 48 ore</strong></span>
              </div>
              <div class="text-xs text-ink/65 font-medium">
                Incluso: <span class="text-ink font-semibold">Diagnosi OBD2 + Garanzia 6 Mesi</span>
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
      const timeElem = document.getElementById('estimatorTime');
      if (timeElem) {
        timeElem.textContent = 'Consegna in 48 ore';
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
                  src="assets/profile.webp"
                  alt="Harshit e Karan - HK Garage Villa Landri"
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
          <h2 class="font-display font-bold text-ink text-3xl lg:text-[40px] leading-[1.08] tracking-tight mb-6">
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
              <div class="flex items-center gap-2">
                <div class="font-display font-black text-3xl text-brand tabular-nums stat-counter" data-target="4.9" data-suffix="" data-decimals="1">4.9</div>
                <i class="fa-solid fa-star text-amber-400 text-2xl" aria-hidden="true"></i>
              </div>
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
        <h2 class="font-display font-bold text-ink text-3xl lg:text-[42px] leading-[1.08] tracking-tight max-w-3xl mx-auto">
           La nostra officina da vicino
        </h2>
      </div>

      <?php
      $priorityGalleryFiles = array_values(array_filter([
        __DIR__ . '/assets/gallery/new_1.webp',
        __DIR__ . '/assets/gallery/gallery-24.webp',
        __DIR__ . '/assets/gallery/gallery-04.webp',
      ], 'file_exists'));

      $lastFrameGalleryFiles = array_values(array_filter([
        __DIR__ . '/assets/gallery/new_2.webp',
        __DIR__ . '/assets/gallery/new_3.webp',
        __DIR__ . '/assets/gallery/new_4.webp',
        __DIR__ . '/assets/gallery/new_5.webp',
        __DIR__ . '/assets/gallery/new_6.webp',
      ], 'file_exists'));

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
        $folderGalleryFiles = array_values(array_diff($folderGalleryFiles, $priorityGalleryFiles, $lastFrameGalleryFiles));
      } else {
        $folderGalleryFiles = [];
      }

      $galleryFiles = array_merge($priorityGalleryFiles, $folderGalleryFiles, $featuredGalleryFiles, $lastFrameGalleryFiles);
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

      <div id="galleryViewport" class="relative w-full h-[460px] sm:h-[560px] lg:h-[640px] overflow-hidden" data-lag="0.14">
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
            class="w-11 h-11 rounded-full border border-ink/10 bg-[#FAF9F7] hover:bg-brand hover:border-brand text-ink hover:text-white shadow-sm flex items-center justify-center transition-all hover:scale-105 active:scale-95 cursor-pointer"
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
            class="w-11 h-11 rounded-full border border-ink/10 bg-[#FAF9F7] hover:bg-brand hover:border-brand text-ink hover:text-white shadow-sm flex items-center justify-center transition-all hover:scale-105 active:scale-95 cursor-pointer"
          >
            <i class="fa-solid fa-arrow-right text-sm"></i>
          </button>
        </div>
      <?php endif; ?>

    </div>
  </section>

  <!-- =========================================================
       6. TESTIMONIALS SECTION
       ========================================================= -->å
  <section id="recensioni" class="py-24 lg:py-32 bg-white">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">

      <div class="grid lg:grid-cols-12 gap-8 mb-10 items-end" data-scroll-depth="-18">
        <div class="lg:col-span-6">
          <div class="inline-flex items-center gap-2 mb-4">
            <span class="w-8 h-1 bg-brand ~rounded-full"></span>
            <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">RECENSIONI VERIFICATE</span>
          </div>
          <h2 class="font-display font-bold text-ink text-3xl lg:text-[42px] leading-[1.08] tracking-tight">
          I clienti tornano, e portano anche gli amici
          </h2>
        </div>
        <div class="lg:col-span-6 flex items-center justify-start lg:justify-end">
          <div class="flex items-center gap-4">
            <div class="text-5xl sm:text-6xl font-display font-black text-brand leading-none tracking-tight">4.9</div>
            <div class="border-l border-ink/10 pl-4">
              <div class="flex gap-1 text-amber-400 text-sm mb-1">
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              </div>
              <div class="text-sm sm:text-base font-bold font-display text-ink">Recensioni Google</div>
              <div class="text-xs text-ink/60 font-medium">100% recensioni autentiche a 5 stelle</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Testimonials JS Ticker (Smooth Left & Right Edge Fade) -->
      <div
        id="reviewsWrapper"
        class="overflow-hidden w-full py-10 -my-6"
        style="cursor:default; -webkit-mask-image: linear-gradient(to right, transparent 0%, black 7%, black 93%, transparent 100%); mask-image: linear-gradient(to right, transparent 0%, black 7%, black 93%, transparent 100%);"
        data-lag="0.16"
      >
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
            <div class="w-[300px] sm:w-[390px] flex-shrink-0 p-6 sm:p-7 rounded-[28px] bg-[#FAF9F7] hover:bg-[#F3F1ED] border border-ink/[0.06] shadow-sm hover:shadow-md flex flex-col justify-between transition-all duration-300 hover:-translate-y-1 relative overflow-hidden group">
              <div>
                <div class="flex items-center justify-between gap-2 mb-5">
                  <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-ink/10">
                    <i class="fa-brands fa-google text-brand text-xs"></i>
                    <div class="flex gap-0.5 text-amber-400 text-[11px]">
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
                <span class="w-7 h-7 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 text-[11px]" title="Recensione verificata">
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
          <button id="prevReviewBtn" class="w-12 h-12 rounded-full bg-[#FAF9F7] border border-ink/10 text-ink hover:bg-brand hover:text-white hover:border-brand transition-all flex items-center justify-center shadow-sm active:scale-95 cursor-pointer" aria-label="Recensione precedente">
            <i class="fa-solid fa-chevron-left text-sm"></i>
          </button>
          <button id="nextReviewBtn" class="w-12 h-12 rounded-full bg-[#FAF9F7] border border-ink/10 text-ink hover:bg-brand hover:text-white hover:border-brand transition-all flex items-center justify-center shadow-sm active:scale-95 cursor-pointer" aria-label="Recensione successiva">
            <i class="fa-solid fa-chevron-right text-sm"></i>
          </button>
        </div>
        <a
          href="https://www.google.com/maps/place/HK+Garage/@45.6554684,9.7971691,695m/data=!3m1!1e3!4m8!3m7!1s0x47815b00124fe8af:0xbef1c6b9e3902cb4!8m2!3d45.6554647!4d9.799744!9m1!1b1!16s%2Fg%2F11v_4tctdn?entry=ttu&g_ep=EgoyMDI2MTAxOS4wIKXMDSoASAFQAw%3D%3D"
          target="_blank"
          rel="noopener noreferrer"
          class="h-12 pl-2.5 pr-6 rounded-full bg-ink hover:bg-black text-white font-bold text-sm shadow-lg flex items-center gap-3 transition-all hover:scale-105 active:scale-95 group"
        >
          <span class="w-8 h-8 rounded-full bg-white flex items-center justify-center shrink-0 transition-transform group-hover:scale-110">
            <svg class="w-4 h-4" viewBox="0 0 24 24" aria-hidden="true">
              <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
              <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/>
              <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
              <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
            </svg>
          </span>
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
          <h2 class="font-display font-bold text-ink text-3xl sm:text-4xl lg:text-[42px] leading-[1.08] tracking-tight">
            Notizie dall'officina
          </h2>
        </div>
        <a href="news.php" class="inline-flex items-center gap-2.5 px-6 py-3 rounded-full bg-[#FAF9F7] hover:bg-ink text-ink hover:text-white border border-ink/10 font-bold text-sm shadow-sm transition-all hover:scale-105 active:scale-95 group">
          <span>Vedi tutte le notizie</span>
          <i class="fa-solid fa-arrow-right text-xs text-brand group-hover:text-white group-hover:translate-x-1 transition-all"></i>
        </a>
      </div>

      <?php
      $categories = [
        ['tag' => 'Tecnologia', 'dot' => 'bg-amber-500', 'fallback_img' => 'assets/services/service-03.webp'],
        ['tag' => 'Manutenzione', 'dot' => 'bg-sky-500', 'fallback_img' => 'assets/services/service-02.webp'],
        ['tag' => 'Normative', 'dot' => 'bg-emerald-500', 'fallback_img' => 'assets/services/service-04.webp']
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
        ?>
          <div
            data-news-frame="<?php echo $frameIdx; ?>"
            aria-hidden="<?php echo $isActiveFrame ? 'false' : 'true'; ?>"
            class="w-full transition-all duration-700 ease-out <?php echo $frameClasses; ?>"
          >
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              <?php foreach ($frameItems as $cIdx => $item):
                $globalIdx = ($frameIdx * 3) + $cIdx;
                $cat = $categories[$globalIdx % count($categories)];
                $img = !empty($item['image']) ? $item['image'] : $cat['fallback_img'];
              ?>
                <a
                  href="news.php?id=<?php echo (int)$item['id']; ?>"
                  class="group bg-[#FAF9F7] hover:bg-[#F3F1ED] rounded-2xl overflow-hidden border border-ink/[0.06] hover:-translate-y-1 transition-all duration-300 flex flex-col cursor-pointer"
                >
                  <div class="relative h-48 w-full overflow-hidden bg-neutral-100">
                    <img
                      src="<?php echo htmlspecialchars($img); ?>"
                      alt="<?php echo htmlspecialchars($item['title']); ?>"
                      class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                      decoding="async"
                    />
                  </div>

                  <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                      <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white border border-ink/10 text-[11px] font-semibold text-ink/80 mb-3">
                        <span class="w-2 h-2 rounded-full <?php echo $cat['dot']; ?>"></span>
                        <span><?php echo htmlspecialchars($cat['tag']); ?></span>
                      </div>

                      <h3 class="font-display font-bold text-[17px] text-ink mb-2 leading-snug tracking-tight group-hover:text-brand transition-colors">
                        <?php echo htmlspecialchars($item['title']); ?>
                      </h3>

                      <p class="text-ink/60 text-[13px] leading-relaxed mb-4 font-normal line-clamp-3">
                        <?php echo htmlspecialchars($item['description']); ?>
                      </p>
                    </div>

                    <div class="text-[11px] font-medium text-ink/45 pt-1">
                      <?php echo date('d/m/Y', strtotime($item['published_date'])); ?> · HK Garage
                    </div>
                  </div>
                </a>
              <?php endforeach; ?>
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
            class="w-11 h-11 rounded-full border border-ink/10 bg-[#FAF9F7] hover:bg-brand hover:border-brand text-ink hover:text-white shadow-sm flex items-center justify-center transition-all hover:scale-105 active:scale-95 cursor-pointer"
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
            class="w-11 h-11 rounded-full border border-ink/10 bg-[#FAF9F7] hover:bg-brand hover:border-brand text-ink hover:text-white shadow-sm flex items-center justify-center transition-all hover:scale-105 active:scale-95 cursor-pointer"
          >
            <i class="fa-solid fa-arrow-right text-sm"></i>
          </button>
        </div>
      <?php endif; ?>

    </div>
  </section>


  <!-- 8. Contact & CTA Section -->
  <?php require_once __DIR__ . '/includes/cta-section.php'; ?>

  <!-- 9. Google Maps Location Section (Above Footer) -->
  <section id="mappa" class="bg-white pb-16 lg:pb-20 text-ink">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
          <div class="inline-flex items-center gap-2 mb-2">
            <span class="w-6 h-1 bg-brand rounded-full"></span>
            <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">COME RAGGIUNGERCI</span>
          </div>
          <h2 class="font-display font-bold text-2xl sm:text-3xl text-ink tracking-tight">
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

      <div class="w-full h-80 sm:h-96 lg:h-[400px] rounded-2xl overflow-hidden border border-ink/10 relative bg-neutral-100">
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
  </section>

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

  <!-- 3D Scroll-Stage & Interactive Tilt Engine -->
  <script>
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

      // GSAP ScrollSmoother + ScrollTrigger section effects (Desktop parallax + lag-free mobile reveals)
      window.addEventListener('DOMContentLoaded', () => {
        if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;
        gsap.registerPlugin(ScrollTrigger);

        const isDesktopFine = window.matchMedia('(min-width: 1024px) and (pointer: fine)').matches;

        if (isDesktopFine && !prefersReducedMotion) {
          // Apply ScrollSmoother speed/lag to ALL sections & cards on desktop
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

          // Accelerated upward glide as each section passes on scroll (desktop only to avoid mobile scroll jank)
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
        }

        // Lightweight one-shot ScrollTrigger entry for visible cards (smooth on both mobile & desktop)
        document.querySelectorAll('[data-scroll-card]').forEach((el) => {
          if (el.closest('[data-gallery-page]')) return;
          const col = parseInt(el.getAttribute('data-scroll-card') || '0', 10);
          gsap.fromTo(el,
            { opacity: 0, y: isDesktopFine ? (36 + col * 10) : 18, scale: isDesktopFine ? 0.96 : 1 },
            {
              opacity: 1,
              y: 0,
              scale: 1,
              duration: isDesktopFine ? 0.8 : 0.45,
              delay: isDesktopFine ? (col * 0.08) : 0,
              ease: 'power3.out',
              clearProps: 'transform,opacity',
              scrollTrigger: {
                trigger: el,
                start: 'top 92%',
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
          }, 7500);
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
          }, 2000);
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
