<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';

$pageTitle = "Officina Meccanica & Diagnosi Elettronica Villa Landri";

// Fetch 3 latest news from Database
$latestNews = [];
try {
    $db = getDBConnection();
    $stmt = $db->query("SELECT * FROM news ORDER BY published_date DESC, id DESC LIMIT 3");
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
    inset: -4%;
    width: 108%;
    height: 108%;
    object-fit: cover;
    transform-origin: center center;
    will-change: transform;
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

  /* Top-of-page premium fade veil (activates below hero so hero stays 100% crisp) */
  .hk-top-fade-veil {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 112px;
    z-index: 40;
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.35s ease;
    background: linear-gradient(to bottom, rgba(255, 255, 255, 0.94) 0%, rgba(255, 255, 255, 0.6) 45%, transparent 100%);
  }
  .hk-top-fade-veil.is-visible {
    opacity: 1;
  }

  /* ── Motion Primitives (Spotlight, Magnetic, Blur-Fade, Shimmer) ── */
  .mp-spotlight {
    position: relative;
    overflow: hidden;
  }
  .mp-spotlight::after {
    content: "";
    position: absolute;
    inset: 0;
    pointer-events: none;
    border-radius: inherit;
    opacity: 0;
    transition: opacity 0.35s ease;
    background: radial-gradient(
      360px circle at var(--mp-x, 50%) var(--mp-y, 50%),
      rgba(230, 57, 70, 0.10),
      rgba(255, 255, 255, 0.45) 40%,
      transparent 75%
    );
    z-index: 1;
  }
  .mp-spotlight:hover::after {
    opacity: 1;
  }
  .mp-spotlight > * {
    position: relative;
    z-index: 2;
  }

  .mp-magnetic {
    transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
    will-change: transform;
  }

  .mp-blur-fade {
    opacity: 1;
    filter: none;
    transform: translate3d(0, 0, 0);
  }

  .mp-shimmer {
    background: linear-gradient(110deg, currentColor 35%, rgba(230, 57, 70, 0.9) 50%, currentColor 65%);
    background-size: 220% 100%;
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: mpShimmer 4.5s linear infinite;
  }
  @keyframes mpShimmer {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
  }

  @media (prefers-reduced-motion: reduce) {
    .mp-blur-fade {
      opacity: 1 !important;
      filter: none !important;
      transform: none !important;
    }
    .mp-shimmer {
      animation: none !important;
      -webkit-text-fill-color: currentColor;
    }
    .mp-spotlight::after {
      display: none;
    }
  }

  /* ── macOS Sequoia / Sonoma Glassmorphic Cards ── */
  .macos-glass-card {
    background: rgba(255, 255, 255, 0.65);
    backdrop-filter: blur(28px) saturate(190%);
    -webkit-backdrop-filter: blur(28px) saturate(190%);
    border-radius: 24px;
    border: 1px solid rgba(255, 255, 255, 0.9);
    box-shadow:
      inset 0 1.5px 1px 0 rgba(255, 255, 255, 1),
      0 0 0 1px rgba(15, 15, 16, 0.07),
      0 14px 36px -12px rgba(15, 15, 16, 0.10);
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease, background-color 0.3s ease;
  }

  .macos-glass-card:hover {
    background: rgba(255, 255, 255, 0.84);
    transform: translateY(-3px);
    box-shadow:
      inset 0 1.5px 2px 0 rgba(255, 255, 255, 1),
      0 0 0 1px rgba(15, 15, 16, 0.09),
      0 22px 46px -14px rgba(15, 15, 16, 0.15);
  }

  /* ── 3D Interactive Service & Gallery Cards (Light Mode) ── */
  .hk-tilt-card {
    transform-style: preserve-3d;
    transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease, border-color 0.3s ease, background-color 0.3s ease;
    will-change: transform;
  }

  /* ── Modern CSS Scroll-Driven Parallax & Entry Effects ── */
  @media (prefers-reduced-motion: no-preference) {
    @supports ((animation-timeline: view()) and (animation-range: entry)) {
      @keyframes hkScrollParallaxSlow {
        from { transform: translateY(44px) scale(1.04); }
        to { transform: translateY(-44px) scale(1); }
      }

      @keyframes hkScrollEntryRise {
        entry 0% {
          opacity: 0;
          transform: translateY(36px) scale(0.97);
        }
        entry 100%, exit 0% {
          opacity: 1;
          transform: translateY(0) scale(1);
        }
      }

      .hk-sd-parallax {
        animation: hkScrollParallaxSlow linear both;
        animation-timeline: view();
        animation-range: entry 0% exit 100%;
      }

      .hk-sd-reveal {
        animation: hkScrollEntryRise linear both;
        animation-timeline: view();
        animation-range: entry 5% entry 65%;
      }
    }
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
    .macos-glass-card {
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
    }
    #hk-scroll-track {
      height: 320vh;
    }
    .hk-chapter-rail {
      right: 0.65rem;
      gap: 0.55rem;
    }
    .hk-rail-dot {
      width: 8px;
      height: 8px;
    }
    .hk-rail-dot.active {
      height: 22px;
    }
    .hk-stage-vignette {
      background:
        linear-gradient(to bottom, rgba(255, 255, 255, 0.88) 0%, rgba(255, 255, 255, 0.62) 48%, rgba(255, 255, 255, 0.94) 100%);
    }
  }
</style>

  <!-- =========================================================
       1. STATIC HERO SECTION (Editorial Full-Bleed Design)
       ========================================================= -->
  <section id="home" class="relative min-h-[90vh] lg:min-h-screen flex flex-col justify-between pt-24 pb-10 sm:pb-14 overflow-hidden bg-white">
    <!-- Full-Bleed Clear Store Photo Background with GSAP data-speed="auto" Parallax -->
    <img
      src="assets/store/hero-hk-building.webp"
      alt="Sede HK Garage a Villa Landri - Revisioni Ministeriali, Meccanico, Elettrauto, Gommista, Concessionaria"
      data-speed="auto"
      class="absolute inset-0 w-full h-[118%] -top-[9%] object-cover object-center select-none pointer-events-none"
      fetchpriority="high"
    />

    <!-- Bottom-only soft contrast gradient for stats & CTA legibility (keeps sky & HK building 100% clear) -->
    <div
      class="absolute inset-0 z-[1] pointer-events-none"
      style="background: linear-gradient(to top, rgba(10, 10, 14, 0.80) 0%, rgba(10, 10, 14, 0.38) 34%, transparent 64%);"
    ></div>

    <!-- Giant Translucent Display Wordmark Across Upper Sky -->
    <div class="relative z-[2] w-full max-w-7xl mx-auto px-4 sm:px-8 pt-6 sm:pt-10 text-center select-none pointer-events-none" data-speed="clamp(0.60)">
      <div class="font-display font-black uppercase text-[14vw] sm:text-[12vw] lg:text-[152px] leading-[0.85] tracking-[-0.04em] text-white/35 drop-shadow-[0_4px_24px_rgba(0,0,0,0.12)]">
        HK GARAGE
      </div>
    </div>

    <!-- Bottom Editorial Row: Stats + Pill CTA + Tagline (Left) & Mini Glass Preview Card (Right) -->
    <div class="relative z-10 w-full max-w-7xl mx-auto px-5 lg:px-8 mt-auto pt-16">
      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8">

        <!-- Left Block: 3 Stats + Pill CTA + Short Copy -->
        <div class="max-w-2xl">
          <!-- 3 Bold Stat Columns (More spacing between numbers & labels) -->
          <div class="grid grid-cols-3 gap-8 sm:gap-14 mb-8 max-w-xl">
            <div>
              <div class="font-display font-black text-3xl sm:text-4xl lg:text-[42px] text-white tracking-tight leading-none drop-shadow">2000+</div>
              <div class="text-xs sm:text-[13px] font-medium text-white/80 mt-2.5 leading-snug">Clienti Soddisfatti</div>
            </div>
            <div>
              <div class="font-display font-black text-3xl sm:text-4xl lg:text-[42px] text-white tracking-tight leading-none drop-shadow">10+</div>
              <div class="text-xs sm:text-[13px] font-medium text-white/80 mt-2.5 leading-snug">Anni Esperienza</div>
            </div>
            <div>
              <div class="font-display font-black text-3xl sm:text-4xl lg:text-[42px] text-white tracking-tight leading-none drop-shadow">4.9<span class="text-amber-400">★</span></div>
              <div class="text-xs sm:text-[13px] font-medium text-white/80 mt-2.5 leading-snug">Recensioni Google</div>
            </div>
          </div>

          <!-- Bottom Pill CTA + Circular Arrow + Description -->
          <div class="flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-6">
            <div class="inline-flex items-center gap-2 flex-shrink-0">
              <button
                type="button"
                onclick="openBookingModal()"
                class="mp-magnetic h-11 sm:h-12 px-6 rounded-full bg-white hover:bg-neutral-100 text-ink font-bold text-xs sm:text-sm shadow-xl transition-all hover:scale-105 active:scale-95 cursor-pointer"
              >
                Prenota Ora
              </button>
              <button
                type="button"
                onclick="openBookingModal()"
                aria-label="Prenota un intervento"
                class="mp-magnetic w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-white hover:bg-brand text-ink hover:text-white shadow-xl flex items-center justify-center transition-all hover:scale-105 active:scale-95 cursor-pointer"
              >
                <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
              </button>
            </div>

            <p class="text-xs sm:text-[13px] text-white/85 leading-relaxed max-w-xs font-normal drop-shadow">
              Meccanica di precisione, diagnosi elettronica 4.0 e revisioni a Villa Landri — la tua auto nelle mani giuste.
            </p>
          </div>
        </div>

        <!-- Bottom-Right Larger Glassmorphic Auto-Cycling Gallery Card (GSAP data-lag) -->
        <a
          href="#galleria"
          data-lag="0.40"
          class="hidden sm:block group relative w-72 md:w-80 lg:w-[400px] xl:w-[440px] rounded-2xl p-2 bg-white/15 backdrop-blur-xl shadow-2xl transition-all duration-300 hover:-translate-y-1 hover:bg-white/25 flex-shrink-0"
        >
          <div class="relative rounded-xl overflow-hidden aspect-[16/11] bg-black/30">
            <img
              id="heroMiniImg"
              src="assets/store/workshop-porsche-bay.webp"
              alt="Interno officina HK Garage"
              class="w-full h-full object-cover transition-opacity duration-500 group-hover:scale-105"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
            <div class="absolute bottom-2.5 left-3 right-3 flex items-center justify-between text-[11px] font-bold text-white/95 font-display">
              <span id="heroMiniLabel">01/07 · Officina</span>
              <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-0.5 transition-transform"></i>
            </div>
          </div>
        </a>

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
       2. MANIFESTO & MARQUEE (Light Mode Editorial)
       ========================================================= -->
  <section class="py-20 lg:py-28 bg-white text-center px-5 lg:px-8 overflow-hidden">
    <div class="max-w-5xl mx-auto gs-text" data-lag="0.32">
      <p class="text-[11px] font-black tracking-[0.35em] text-brand uppercase font-display mb-4">HK GARAGE · PHILOSOPHY</p>
      <h2 class="font-display font-black text-ink text-4xl sm:text-5xl lg:text-7xl leading-[0.98] tracking-tight">
        Precisione meccanica.<br>
        <span class="text-ink/35">Nessuna sorpresa.</span>
      </h2>
    </div>
  </section>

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
              ['name' => 'DR', 'logo' => 'assets/logos/dr.png'],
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
  <section id="servizi" class="py-16 lg:py-24 bg-white relative overflow-hidden">
    <!-- Subtle macOS Ambient Mesh behind Glass Cards -->
    <div class="absolute inset-0 pointer-events-none select-none overflow-hidden z-0">
      <div class="absolute top-12 left-1/4 w-[420px] h-[420px] rounded-full bg-brand/10 blur-[110px]"></div>
      <div class="absolute bottom-8 right-1/5 w-[460px] h-[460px] rounded-full bg-sky-400/10 blur-[120px]"></div>
      <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[520px] h-[320px] rounded-full bg-amber-400/10 blur-[120px]"></div>
    </div>
    <div class="max-w-7xl mx-auto px-5 lg:px-8 relative z-10">

      <div class="mb-10 lg:mb-12 gs-text" data-lag="0.26">
        <div class="inline-flex items-center gap-2 mb-3">
          <span class="w-8 h-1 bg-brand rounded-full"></span>
          <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">I NOSTRI SERVIZI</span>
        </div>
        <h2 class="font-display font-black text-ink text-4xl sm:text-5xl lg:text-[56px] leading-[1.05] tracking-tight">
          Tutto per la tua auto<br>
          sotto un unico tetto
        </h2>
      </div>

      <?php
      $curatedServices = [
        [
          'name' => 'Autoriparazioni',
          'description' => 'Riparazioni complete su motore, cambio, frizione e componenti meccaniche con ricambi di qualità.',
          'features' => ['Motore, cambio e frizione', 'Riparazioni meccaniche complete', 'Ricambi di qualità certificata'],
          'type' => 'tools',
          'hex' => '#EF4444',
          'bg_tint' => 'rgba(239, 68, 68, 0.14)',
          'border_tint' => 'rgba(239, 68, 68, 0.45)',
          'bullet_bg' => 'bg-[#EF4444]',
          'arrow' => 'text-[#EF4444]'
        ],
        [
          'name' => 'Tagliandi e Manutenzione',
          'description' => 'Sostituzione olio, filtri e cinghie, oltre a controlli completi di sicurezza.',
          'features' => ['Cambio olio e filtri', 'Sostituzione cinghie', 'Controlli completi di sicurezza'],
          'type' => 'oil',
          'hex' => '#F59E0B',
          'bg_tint' => 'rgba(245, 158, 11, 0.14)',
          'border_tint' => 'rgba(245, 158, 11, 0.45)',
          'bullet_bg' => 'bg-[#F59E0B]',
          'arrow' => 'text-[#F59E0B]'
        ],
        [
          'name' => 'Elettrauto',
          'description' => 'Diagnosi computerizzata, azzeramento spie, centraline, batterie, alternatori e impianti elettrici.',
          'features' => ['Diagnosi computerizzata ECU', 'Azzeramento spie e anomalie', 'Batterie, alternatori e impianti'],
          'type' => 'battery',
          'hex' => '#0EA5E9',
          'bg_tint' => 'rgba(14, 165, 233, 0.14)',
          'border_tint' => 'rgba(14, 165, 233, 0.45)',
          'bullet_bg' => 'bg-[#0EA5E9]',
          'arrow' => 'text-[#0EA5E9]'
        ],
        [
          'name' => 'Centro Revisioni',
          'description' => 'Revisioni ministeriali periodiche, controlli pre-revisione, test emissioni e sicurezza.',
          'features' => ['Revisioni ministeriali periodiche', 'Controlli pre-revisione', 'Test emissioni e sicurezza'],
          'type' => 'inspection',
          'hex' => '#10B981',
          'bg_tint' => 'rgba(16, 185, 129, 0.14)',
          'border_tint' => 'rgba(16, 185, 129, 0.45)',
          'bullet_bg' => 'bg-[#10B981]',
          'arrow' => 'text-[#10B981]'
        ],
        [
          'name' => 'Gommista',
          'description' => 'Vendita, montaggio, equilibratura, convergenza 3D e cambio gomme stagionale.',
          'features' => ['Cambio gomme stagionale', 'Convergenza & assetto 3D', 'Equilibratura laser'],
          'type' => 'tyre',
          'hex' => '#8B5CF6',
          'bg_tint' => 'rgba(139, 92, 246, 0.14)',
          'border_tint' => 'rgba(139, 92, 246, 0.45)',
          'bullet_bg' => 'bg-[#8B5CF6]',
          'arrow' => 'text-[#8B5CF6]'
        ],
        [
          'name' => 'Recupero Stradale',
          'description' => 'Assistenza rapida H24 in caso di guasto, incidente o veicolo fermo, con recupero e trasporto in sicurezza.',
          'features' => ['Assistenza rapida H24', 'Recupero veicolo fermo', 'Trasporto in totale sicurezza'],
          'type' => 'tow',
          'hex' => '#F97316',
          'bg_tint' => 'rgba(249, 115, 22, 0.14)',
          'border_tint' => 'rgba(249, 115, 22, 0.45)',
          'bullet_bg' => 'bg-[#F97316]',
          'arrow' => 'text-[#F97316]'
        ]
      ];
      $delays = ['delay-100', 'delay-200', 'delay-300', 'delay-400', 'delay-500', 'delay-600'];
      ?>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7 services-perspective">
        <?php foreach ($curatedServices as $idx => $s): 
          $delayClass = isset($delays[$idx]) ? $delays[$idx] : '';
          $colLag = number_format(0.15 + ($idx % 3) * 0.18, 2);
        ?>
          <div data-lag="<?php echo $colLag; ?>" class="h-full">
          <div class="hk-tilt-card macos-glass-card mp-spotlight group rounded-3xl p-7 sm:p-8 flex flex-col justify-between h-full">
            <div>
              <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-lg mb-6 transition-all duration-300 group-hover:scale-110" style="background: linear-gradient(135deg, <?php echo $s['bg_tint']; ?> 0%, rgba(255,255,255,0.9) 100%); box-shadow: 0 6px 16px -4px rgba(0,0,0,0.08), inset 0 1px 1px rgba(255,255,255,0.9); border: 1px solid <?php echo $s['border_tint']; ?>; color: <?php echo $s['hex']; ?> !important;">
                <?php if ($s['type'] === 'tools'): ?>
                  <i class="fa-solid fa-screwdriver-wrench text-base" style="color: <?php echo $s['hex']; ?> !important;"></i>
                <?php elseif ($s['type'] === 'oil'): ?>
                  <i class="fa-solid fa-oil-can text-base" style="color: <?php echo $s['hex']; ?> !important;"></i>
                <?php elseif ($s['type'] === 'battery'): ?>
                  <i class="fa-solid fa-car-battery text-base" style="color: <?php echo $s['hex']; ?> !important;"></i>
                <?php elseif ($s['type'] === 'inspection'): ?>
                  <i class="fa-solid fa-clipboard-check text-base" style="color: <?php echo $s['hex']; ?> !important;"></i>
                <?php elseif ($s['type'] === 'tyre'): ?>
                  <svg class="w-5 h-5" viewBox="0 0 24 24" style="color: <?php echo $s['hex']; ?> !important; fill: <?php echo $s['hex']; ?> !important;">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm0-14c-3.31 0-6 2.69-6 6s2.69 6 6 6 6-2.69 6-6-2.69-6-6-6zm0 10c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4z"/>
                    <circle cx="12" cy="12" r="2.4"/>
                  </svg>
                <?php elseif ($s['type'] === 'tow'): ?>
                  <svg class="w-6 h-6" viewBox="0 0 24 24" style="color: <?php echo $s['hex']; ?> !important; fill: <?php echo $s['hex']; ?> !important;">
                    <path d="M22.5 13.5l-2.2-3.3c-.4-.6-1-1-1.7-1.1L16 9V7c0-.6-.4-1-1-1H9.8l4.4-4.4c.4-.4.4-1 0-1.4s-1-.4-1.4 0L7.1 5.9C6.8 6.2 6.5 6.6 6.3 7H4c-1.1 0-2 .9-2 2v6c0 .6.4 1 1 1h.2c.4 1.2 1.5 2 2.8 2s2.4-.8 2.8-2h6.4c.4 1.2 1.5 2 2.8 2s2.4-.8 2.8-2h1.2c.6 0 1-.4 1-1v-1.5c0-.6-.4-1-1-1zM6 16.5c-.8 0-1.5-.7-1.5-1.5s.7-1.5 1.5-1.5 1.5.7 1.5 1.5-.7 1.5-1.5 1.5zm12 0c-.8 0-1.5-.7-1.5-1.5s.7-1.5 1.5-1.5 1.5.7 1.5 1.5-.7 1.5-1.5 1.5zm-3.5-5.5V10.5h2.8l1.4 2H14.5v-1.5z"/>
                  </svg>
                <?php endif; ?>
              </div>

              <h3 class="font-display font-black text-xl lg:text-[22px] text-[#0F0F10] tracking-tight mb-3">
                <?php echo htmlspecialchars($s['name']); ?>
              </h3>

              <p class="text-[#555B66] text-[14px] leading-relaxed mb-4 font-normal">
                <?php echo htmlspecialchars($s['description']); ?>
              </p>

              <div class="max-h-0 opacity-0 overflow-hidden pointer-events-none translate-y-2 group-hover:max-h-48 group-hover:opacity-100 group-hover:translate-y-0 group-hover:pointer-events-auto transition-all duration-300 ease-out mb-0 group-hover:mb-5">
                <ul class="space-y-2 pt-3 border-t border-black/10">
                  <?php foreach ($s['features'] as $f): ?>
                    <li class="flex items-center gap-2 text-xs font-bold text-ink/80">
                      <span class="w-1.5 h-1.5 rounded-full <?php echo $s['bullet_bg']; ?> flex-shrink-0"></span>
                      <span><?php echo htmlspecialchars($f); ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </div>
            </div>

            <button onclick="openBookingModal('<?php echo htmlspecialchars($s['name'], ENT_QUOTES); ?>')" class="flex items-center justify-between w-full pt-4 border-t border-black/10 group/btn cursor-pointer text-left">
              <span class="font-bold text-[13.5px] text-[#0F0F10] tracking-tight">Richiedi preventivo</span>
              <span class="<?php echo $s['arrow']; ?> text-base font-bold transition-transform duration-200 group-hover/btn:translate-x-1.5 flex items-center">
                &rarr;
              </span>
            </button>
          </div>
          </div>
        <?php endforeach; ?>
      </div>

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
            Calcola tempo &amp; garanzia per la tua auto.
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
              <div class="text-xs font-bold text-emerald-600 uppercase tracking-wider flex items-center gap-2 mb-1 font-display">
                <span class="relative flex h-2.5 w-2.5">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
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

        <!-- Real Store Image Grid with GSAP Parallax -->
        <div class="relative">
          <div class="grid grid-cols-2 gap-4">
            <div class="space-y-4" data-speed="0.78">
              <div class="aspect-[3/4] rounded-3xl overflow-hidden shadow-lg border border-ink/10 hk-tilt-card">
                <img
                  src="assets/store/workshop-audi-porsche.webp"
                  alt="Interno officina HK Garage con Audi e Porsche"
                  class="w-full h-full object-cover hover:scale-105 transition-transform duration-700"
                  loading="lazy"
                />
              </div>
              <div class="aspect-square rounded-3xl bg-ink text-white p-6 flex flex-col justify-between shadow-lg">
                <div class="text-6xl font-display font-black text-brand tabular-nums stat-counter" data-target="10" data-suffix="+" data-decimals="0">10+</div>
                <div class="text-sm font-medium text-white/80 leading-snug">Anni di esperienza sul campo, tra passione e tecnologia.</div>
              </div>
            </div>
            <div class="space-y-4 mt-10" data-speed="1.22">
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
                  loading="lazy"
                />
              </div>
            </div>
          </div>
        </div>

        <!-- Text Side -->
        <div class="gs-text" data-lag="0.30">
          <div class="inline-flex items-center gap-2 mb-4">
            <span class="w-8 h-1 bg-brand rounded-full"></span>
            <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">CHI SIAMO</span>
          </div>
          <h2 class="font-display font-black text-ink text-4xl lg:text-5xl leading-[1.05] tracking-tight mb-6">
            Un'officina fatta da meccanici, per automobilisti.
          </h2>
          <p class="text-ink/75 text-base leading-relaxed mb-8 font-normal italic">
            HK Garage nasce dalla passione di Harshit e Karan per il mondo dell'auto.
            Dal 2024 ci prendiamo cura dei veicoli dei nostri clienti, con un approccio che unisce competenza tecnica, tecnologia diagnostica
            di ultima generazione e un rapporto umano diretto.
          </p>

          <ul class="space-y-4 mb-10">
            <li class="flex items-start gap-3.5 group/item">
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
            <li class="flex items-start gap-3.5 group/item">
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
            <li class="flex items-start gap-3.5 group/item">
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
            <li class="flex items-start gap-3.5 group/item">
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

      <div class="text-center mb-14 gs-text" data-lag="0.26">
        <div class="inline-flex items-center gap-2 mb-4 justify-center">
          <span class="w-8 h-1 bg-brand rounded-full"></span>
          <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">LA NOSTRA OFFICINA</span>
          <span class="w-8 h-1 bg-brand rounded-full"></span>
        </div>
        <h2 class="font-display font-black text-ink text-4xl lg:text-6xl leading-[1] tracking-tight max-w-3xl mx-auto">
          Uno spazio pensato per il lavoro fatto bene.
        </h2>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4">
        <?php
        $galleryImages = [
          ['url' => 'assets/store/store-exterior-wide.webp', 'title' => 'Sede Esterna HK Garage · Villa Landri', 'span' => 'lg:col-span-7 aspect-[16/10]'],
          ['url' => 'assets/store/store-signage-corner.webp', 'title' => 'Insegna Ufficiale & Revisioni Ministeriali', 'span' => 'lg:col-span-5 aspect-[16/10]'],
          ['url' => 'assets/store/workshop-porsche-bay.webp', 'title' => 'Baia Interna · Porsche Cayenne & Audi', 'span' => 'lg:col-span-4 aspect-[4/3]'],
          ['url' => 'assets/store/store-front-bay.webp', 'title' => 'Ingresso Principale & Piazzale Clienti', 'span' => 'lg:col-span-4 aspect-[4/3]'],
          ['url' => 'assets/store/workshop-audi-porsche.webp', 'title' => 'Postazione Multimarca & Ferrari Racing', 'span' => 'lg:col-span-4 aspect-[4/3]'],
          ['url' => 'assets/store/store-bay-action.webp', 'title' => 'Accettazione & Riparazioni Rapide', 'span' => 'lg:col-span-6 aspect-[16/10]'],
          ['url' => 'assets/store/workshop-lift-detail.webp', 'title' => 'Ponte Sollevatore & Stazione Diagnosi', 'span' => 'lg:col-span-6 aspect-[16/10]'],
        ];
        foreach ($galleryImages as $idx => $img):
        ?>
          <button
            type="button"
            onclick="openLightbox('<?php echo htmlspecialchars($img['url'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($img['title'], ENT_QUOTES); ?>')"
            class="hk-tilt-card relative group overflow-hidden rounded-3xl bg-white/75 backdrop-blur-xl border border-white/80 ring-1 ring-black/5 <?php echo $img['span']; ?> text-left shadow-[0_10px_30px_-10px_rgba(0,0,0,0.08)] hover:shadow-[0_16px_36px_-12px_rgba(0,0,0,0.14)] focus:outline-none cursor-pointer"
            data-scroll-card="<?php echo $idx % 3; ?>"
          >
            <img
              src="<?php echo htmlspecialchars($img['url']); ?>"
              alt="<?php echo htmlspecialchars($img['title']); ?>"
              data-speed="auto"
              class="w-full h-[118%] -mt-[9%] object-cover group-hover:scale-105 transition-transform duration-700"
              loading="lazy"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-ink/85 via-ink/10 to-transparent opacity-75 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="absolute bottom-4 left-4 right-4 text-white flex items-center justify-between gap-2">
              <div class="text-sm font-bold font-display"><?php echo htmlspecialchars($img['title']); ?></div>
              <span class="w-8 h-8 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                <i class="fa-solid fa-expand"></i>
              </span>
            </div>
          </button>
        <?php endforeach; ?>
      </div>

    </div>
  </section>

  <!-- =========================================================
       6. TESTIMONIALS SECTION
       ========================================================= -->
  <section id="recensioni" class="py-24 lg:py-32 bg-white relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none select-none overflow-hidden z-0">
      <div class="absolute top-16 right-1/4 w-[420px] h-[420px] rounded-full bg-amber-400/10 blur-[120px]"></div>
      <div class="absolute bottom-10 left-1/5 w-[420px] h-[420px] rounded-full bg-brand/10 blur-[120px]"></div>
    </div>
    <div class="max-w-7xl mx-auto px-5 lg:px-8 relative z-10">

      <div class="grid lg:grid-cols-12 gap-8 mb-10 items-end gs-text" data-lag="0.26">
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
          <!-- Box-Free Modern Editorial Rating Display -->
          <div class="flex items-center gap-5 sm:gap-6">
            <div class="flex items-baseline gap-1">
              <span class="text-6xl sm:text-7xl font-display font-black tracking-tighter text-ink leading-none tabular-nums mp-shimmer">4.9</span>
              <span class="text-sm font-bold text-ink/35 font-display">/ 5</span>
            </div>
            <div class="w-px h-12 bg-ink/10"></div>
            <div>
              <div class="flex items-center gap-2 mb-1.5">
                <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-brand/10 text-brand text-[11px]">
                  <i class="fa-brands fa-google"></i>
                </span>
                <div class="flex gap-1 text-amber-400 text-sm">
                  <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
              </div>
              <div class="text-sm sm:text-base font-bold text-ink font-display tracking-tight">Recensioni Google</div>
              <div class="text-xs text-ink/60 font-medium flex items-center gap-1.5 mt-0.5">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                <span>100% recensioni autentiche a 5 stelle</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Testimonials JS Ticker -->
      <div id="reviewsWrapper" class="overflow-hidden w-full py-4" style="cursor:default">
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
            <div class="w-[300px] sm:w-[390px] flex-shrink-0 p-6 rounded-3xl macos-glass-card mp-spotlight flex flex-col justify-between">
              <div>
                <div class="flex items-center justify-between mb-4">
                  <div class="flex items-center gap-2">
                    <i class="fa-brands fa-google text-brand text-base"></i>
                    <div class="flex gap-0.5 text-amber-400 text-xs">
                      <?php for($i=0;$i<$t['rating'];$i++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
                    </div>
                  </div>
                  <span class="text-[11px] font-semibold text-ink/70 bg-neutral-100/80 border border-black/5 px-3 py-1 rounded-full"><?php echo htmlspecialchars($t['date']); ?></span>
                </div>
                <p class="text-ink/85 text-[13.5px] leading-relaxed mb-6 font-normal">
                  “<?php echo htmlspecialchars($t['text']); ?>”
                </p>
              </div>

              <div class="flex items-center gap-3 pt-4 border-t border-black/10">
                <div class="w-10 h-10 rounded-full bg-ink text-white flex items-center justify-center font-bold text-xs font-display flex-shrink-0 shadow-sm">
                  <?php echo htmlspecialchars($t['initial']); ?>
                </div>
                <div class="overflow-hidden">
                  <div class="font-bold text-ink text-sm font-display truncate"><?php echo htmlspecialchars($t['name']); ?></div>
                  <div class="text-xs text-ink/60 font-medium truncate"><?php echo htmlspecialchars($t['detail']); ?></div>
                </div>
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
  <section id="news" class="py-20 lg:py-28 bg-white relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none select-none overflow-hidden z-0">
      <div class="absolute top-12 left-1/5 w-[400px] h-[400px] rounded-full bg-sky-400/10 blur-[120px]"></div>
      <div class="absolute bottom-10 right-1/4 w-[420px] h-[420px] rounded-full bg-emerald-400/10 blur-[120px]"></div>
    </div>
    <div class="max-w-7xl mx-auto px-5 lg:px-8 relative z-10">

      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 lg:mb-14 gs-text" data-lag="0.26">
        <div>
          <div class="inline-flex items-center gap-2 mb-3">
            <span class="w-8 h-1 bg-brand rounded-full"></span>
            <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">NEWS &amp; AGGIORNAMENTI</span>
          </div>
          <h2 class="font-display font-black text-ink text-4xl sm:text-5xl lg:text-[54px] leading-[1.05] tracking-tight">
            Notizie dall'officina.
          </h2>
        </div>
        <a href="news.php" class="inline-flex items-center gap-2.5 px-6 py-3 rounded-full bg-white/75 backdrop-blur-xl hover:bg-black text-ink hover:text-white border border-white/80 ring-1 ring-black/5 font-bold text-sm shadow-[0_10px_30px_-10px_rgba(0,0,0,0.06),inset_0_1px_1px_0_rgba(255,255,255,0.95)] transition-all hover:scale-105 active:scale-95 group">
          <span>Vedi tutte le notizie</span>
          <i class="fa-solid fa-arrow-right text-xs text-brand group-hover:text-white group-hover:translate-x-1 transition-all"></i>
        </a>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7">
        <?php 
        $newsDelays = ['delay-100', 'delay-200', 'delay-300'];
        $categories = [
          ['tag' => 'Tecnologia', 'icon' => 'fa-bolt-lightning', 'color' => 'text-amber-600', 'arrow' => 'text-[#D94E4E]'],
          ['tag' => 'Manutenzione', 'icon' => 'fa-snowflake', 'color' => 'text-sky-600', 'arrow' => 'text-[#2E7A75]'],
          ['tag' => 'Normative', 'icon' => 'fa-shield-halved', 'color' => 'text-emerald-600', 'arrow' => 'text-[#D94E4E]']
        ];
        foreach ($latestNews as $nIdx => $item): 
          $nDelay = isset($newsDelays[$nIdx]) ? $newsDelays[$nIdx] : 'delay-100';
          $cat = isset($categories[$nIdx % count($categories)]) ? $categories[$nIdx % count($categories)] : $categories[0];
          $newsLag = number_format(0.15 + ($nIdx % 3) * 0.18, 2);
        ?>
          <div data-lag="<?php echo $newsLag; ?>" class="h-full">
          <div
            class="hk-tilt-card macos-glass-card mp-spotlight group rounded-3xl p-7 sm:p-8 flex flex-col justify-between cursor-pointer h-full"
            onclick="openNewsModal(<?php echo htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8'); ?>)"
          >
            <div>
              <div class="flex items-center justify-between gap-3 mb-6">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-neutral-100/80 border border-black/5 text-ink/75 text-xs font-bold font-display">
                  <i class="fa-regular fa-calendar text-brand text-xs"></i>
                  <span><?php echo date('d/m/Y', strtotime($item['published_date'])); ?></span>
                </div>
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-neutral-100/80 border border-black/5 text-[11px] font-black uppercase tracking-wider <?php echo $cat['color']; ?> font-display">
                  <i class="fa-solid <?php echo $cat['icon']; ?> text-xs"></i>
                  <span><?php echo $cat['tag']; ?></span>
                </div>
              </div>

              <h3 class="font-display font-black text-xl lg:text-[22px] text-ink mb-3 leading-snug tracking-tight group-hover:text-brand transition-colors">
                <?php echo htmlspecialchars($item['title']); ?>
              </h3>

              <p class="text-[#555B66] text-[14px] leading-relaxed mb-6 font-normal">
                <?php echo htmlspecialchars($item['description']); ?>
              </p>
            </div>

            <div class="flex items-center justify-between w-full pt-4 mt-auto border-t border-black/10 group-hover:border-black/20 transition-colors">
              <span class="font-bold text-[13.5px] text-ink group-hover:text-brand transition-colors">
                Leggi l'articolo
              </span>
              <span class="<?php echo $cat['arrow']; ?> text-base font-bold transition-transform duration-200 group-hover:translate-x-1.5 flex items-center">
                &rarr;
              </span>
            </div>
          </div>
          </div>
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
      const homeEl = document.getElementById('home');

      // Auto-cycle store & workshop photos in the bottom-right hero preview card
      const heroMiniImg = document.getElementById('heroMiniImg');
      const heroMiniLabel = document.getElementById('heroMiniLabel');
      if (heroMiniImg && heroMiniLabel) {
        const heroSlides = [
          { src: 'assets/store/workshop-porsche-bay.webp', label: '01/07 · Officina' },
          { src: 'assets/store/store-exterior-wide.webp', label: '02/07 · La Sede' },
          { src: 'assets/store/workshop-audi-porsche.webp', label: '03/07 · Multimarca' },
          { src: 'assets/store/store-front-bay.webp', label: '04/07 · Accettazione' },
          { src: 'assets/store/workshop-lift-detail.webp', label: '05/07 · Diagnosi 4.0' },
          { src: 'assets/store/store-bay-action.webp', label: '06/07 · Riparazioni' },
          { src: 'assets/store/store-signage-corner.webp', label: '07/07 · Revisioni' }
        ];
        let slideIdx = 0;
        if (!prefersReducedMotion) {
          setInterval(() => {
            slideIdx = (slideIdx + 1) % heroSlides.length;
            heroMiniImg.style.opacity = '0.25';
            setTimeout(() => {
              heroMiniImg.src = heroSlides[slideIdx].src;
              heroMiniLabel.textContent = heroSlides[slideIdx].label;
              heroMiniImg.style.opacity = '1';
            }, 250);
          }, 3500);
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

      // Top fade veil + Modal fixed-layer helper (all scroll parallax & animations handled by GSAP ScrollSmoother + ScrollTrigger)
      if (!prefersReducedMotion) {
        const topFadeVeil = document.getElementById('hkTopFadeVeil');
        if (topFadeVeil && homeEl) {
          const updateTopVeil = () => {
            const vh = window.innerHeight || 800;
            const heroBottom = homeEl.getBoundingClientRect().bottom;
            topFadeVeil.classList.toggle('is-visible', heroBottom < vh * 0.45);
          };
          window.addEventListener('scroll', updateTopVeil, { passive: true });
          window.addEventListener('hk:scroll', updateTopVeil, { passive: true });
          updateTopVeil();
        }

        // Keep fixed modals outside #smooth-content per GSAP ScrollSmoother caveat
        ['lightboxModal', 'newsModal'].forEach((id) => {
          const m = document.getElementById(id);
          if (m && m.parentElement !== document.body) {
            document.body.appendChild(m);
          }
        });
      }

      // Motion Primitives Controller (Spotlight, Magnetic CTA, Blur-Fade Headings)
      if (!prefersReducedMotion) {
        if (window.matchMedia('(pointer: fine)').matches) {
          document.querySelectorAll('.mp-spotlight').forEach((el) => {
            el.addEventListener('mousemove', (e) => {
              const rect = el.getBoundingClientRect();
              el.style.setProperty('--mp-x', `${e.clientX - rect.left}px`);
              el.style.setProperty('--mp-y', `${e.clientY - rect.top}px`);
            });
          });

          document.querySelectorAll('.mp-magnetic').forEach((btn) => {
            btn.addEventListener('mousemove', (e) => {
              const r = btn.getBoundingClientRect();
              const dx = (e.clientX - (r.left + r.width / 2)) * 0.18;
              const dy = (e.clientY - (r.top + r.height / 2)) * 0.18;
              btn.style.transform = `translate3d(${dx.toFixed(1)}px, ${dy.toFixed(1)}px, 0) scale(1.03)`;
            });
            btn.addEventListener('mouseleave', () => {
              btn.style.transform = '';
            });
          });
        }

        // Blur-Fade entrance on section headings
        const headingTargets = document.querySelectorAll('section:not(#home) h2, section:not(#home) h3');
        if (headingTargets.length) {
          const mpIo = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
              if (entry.isIntersecting) {
                entry.target.classList.add('mp-in');
                mpIo.unobserve(entry.target);
              }
            });
          }, { threshold: 0.15 });
          headingTargets.forEach((el) => {
            el.classList.add('mp-blur-fade');
            mpIo.observe(el);
          });
        }
      }
    })();
  </script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
