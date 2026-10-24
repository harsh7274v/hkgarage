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

  <!-- 1. Hero Section -->
  <section id="home" class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden bg-[#FDFCFA]">
    <!-- Decorative background glow, Ferrari supercar watermark, and dots grid -->
    <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden select-none">
      <!-- Translucent Ferrari Supercar Background Watermark (Fixed in section) -->
      <div class="absolute right-0 top-0 bottom-0 w-full lg:w-[65%] h-full opacity-30 lg:opacity-35 pointer-events-none flex items-center justify-end">
        <img
          src="https://images.unsplash.com/photo-1592198084033-aade902d1aae?crop=entropy&cs=srgb&fm=jpg&w=1920&q=85"
          alt="Ferrari Supercar Background"
          class="w-full h-full object-cover object-right-center filter drop-shadow-2xl"
          style="-webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0,0,0,0.6) 30%, rgba(0,0,0,1) 100%); mask-image: linear-gradient(to right, transparent 0%, rgba(0,0,0,0.6) 30%, rgba(0,0,0,1) 100%);"
        />
      </div>

      <!-- Red Brand Radial Glow & Dot Pattern -->
      <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[900px] h-[900px] rounded-full bg-gradient-to-br from-brand/15 via-brand/5 to-transparent blur-3xl opacity-80"></div>
      <div class="absolute inset-0 bg-[radial-gradient(circle_at_1px_1px,rgba(11,27,43,0.06)_1px,transparent_0)] [background-size:24px_24px]"></div>
    </div>

    <div class="max-w-7xl mx-auto px-5 lg:px-8 relative z-10">
      <div class="grid lg:grid-cols-12 gap-12 items-center">
        
        <!-- Left Hero Content -->
        <div class="lg:col-span-7">
          <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-ink/10 shadow-sm mb-6">
            <i class="fa-solid fa-wand-magic-sparkles text-brand text-xs"></i>
            <span class="text-xs font-extrabold text-ink tracking-wide uppercase">Officina Multimarca a Villa Landri</span>
          </div>

          <h1 class="font-display font-black text-ink text-[36px] sm:text-5xl md:text-6xl lg:text-[68px] xl:text-[76px] leading-[0.98] tracking-tight">
            <span class="block whitespace-nowrap">La tua auto,</span>
            <span class="block whitespace-nowrap">nelle mani <span class="text-brand">giuste</span>.</span>
          </h1>

          <p class="mt-6 text-lg text-ink/70 max-w-xl leading-relaxed font-normal">
            Manutenzione, riparazioni e diagnosi elettronica multimarca.
            Interventi precisi, preventivi chiari e nessuna sorpresa in fattura.
          </p>

          <div class="mt-8 flex flex-wrap items-center gap-4">
            <button onclick="openBookingModal()" class="h-14 px-8 rounded-full bg-brand hover:bg-brand-dark text-white font-bold text-base shadow-lg shadow-brand/20 transition-all hover:scale-105 active:scale-95 flex items-center gap-3 group">
              Prenota un intervento
              <i class="fa-solid fa-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
            </button>
            <a href="#servizi" class="h-14 px-8 rounded-full border-2 border-ink/15 hover:border-ink text-ink font-bold text-base inline-flex items-center transition-colors">
              Scopri i servizi
            </a>
          </div>

          <!-- Trust Badges -->
          <div class="mt-10 flex flex-wrap items-center gap-6">
            <div class="flex items-center gap-3">
              <div class="flex -space-x-2">
                <div class="w-9 h-9 rounded-full border-2 border-white bg-brand text-white flex items-center justify-center font-bold text-xs font-display">HK</div>
                <div class="w-9 h-9 rounded-full border-2 border-white bg-ink text-white flex items-center justify-center font-bold text-xs font-display">HK</div>
                <div class="w-9 h-9 rounded-full border-2 border-white bg-amber-400 text-ink flex items-center justify-center font-bold text-xs"><i class="fa-solid fa-star"></i></div>
                <div class="w-9 h-9 rounded-full border-2 border-white bg-emerald-500 text-white flex items-center justify-center font-bold text-xs"><i class="fa-solid fa-check"></i></div>
              </div>
              <div>
                <div class="flex items-center gap-1 text-amber-400 text-xs font-bold">
                  <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                  <span class="ml-1 text-sm font-black text-ink font-display">4.9</span>
                </div>
                <div class="text-xs font-medium text-ink/60">+2000 clienti soddisfatti</div>
              </div>
            </div>
            <div class="h-8 w-px bg-ink/10 hidden sm:block"></div>
            <div class="flex items-center gap-2 text-sm text-ink/80 font-semibold">
              <i class="fa-solid fa-shield-halved text-emerald-600 text-base"></i>
              <span>Garanzia 12 mesi</span>
            </div>
          </div>
        </div>

        <!-- Right Hero Visual -->
        <div class="lg:col-span-5 relative">
          <div class="relative aspect-[4/5] rounded-[32px] overflow-hidden shadow-2xl shadow-ink/10 border border-ink/10">
            <img
              src="https://images.unsplash.com/photo-1615906655593-ad0386982a0f?crop=entropy&cs=srgb&fm=jpg&w=1000&q=85"
              alt="Meccanico HK Garage al lavoro"
              class="w-full h-full object-cover"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-ink/50 via-transparent to-transparent"></div>
          </div>

          <!-- Floating Badges -->
          <div class="absolute -left-6 top-10 bg-white rounded-2xl shadow-xl shadow-ink/10 p-4 border border-ink/5 hidden md:flex items-center gap-3 animate-float">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl font-bold">
              <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
            <div>
              <div class="text-sm font-bold text-ink">Preventivo</div>
              <div class="text-xs text-ink/60">Sempre gratuito</div>
            </div>
          </div>

          <div class="absolute -right-4 bottom-16 bg-white rounded-2xl shadow-xl shadow-ink/10 p-4 border border-ink/5 hidden md:flex items-center gap-3 animate-float-slow">
            <div class="w-11 h-11 rounded-xl bg-brand/10 text-brand flex items-center justify-center text-xl font-bold">
              <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
            <div>
              <div class="text-sm font-bold text-ink">Consegna 48h</div>
              <div class="text-xs text-ink/60">Sui tagliandi</div>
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
    $dayOfWeek = (int)$now->format('w'); // 0 = Sun, 1 = Mon, ..., 6 = Sat
    $timeNum = (int)$now->format('Hi');   // e.g. 0830, 1415, 1900
    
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
  <div class="bg-metallic-dark border-y border-white/10 text-white py-3.5 relative z-20 shadow-lg">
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

      <button onclick="openBookingModal()" class="inline-flex items-center gap-2 text-brand hover:text-white font-extrabold transition-colors">
        <span>Prenota un check-up rapido</span>
        <i class="fa-solid fa-arrow-right text-[10px]"></i>
      </button>
    </div>
  </div>

  <!-- Brand Logos Marquee Section (2 Distinct Subsections: Luxury/Premium & Everyday Commercial) -->
  <section class="py-12 bg-[#F0ECE5] border-b border-ink/10 overflow-hidden relative">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
      
      <!-- Main Title -->
      <div class="text-center text-xs font-black text-brand tracking-[0.2em] uppercase mb-10 font-display">
        LAVORIAMO SU TUTTE LE PRINCIPALI MARCHE
      </div>
      
      <!-- Gradient Fades on edges -->
      <div class="absolute left-0 top-20 bottom-0 w-24 bg-gradient-to-r from-[#F0ECE5] to-transparent z-10 pointer-events-none"></div>
      <div class="absolute right-0 top-20 bottom-0 w-24 bg-gradient-to-l from-[#F0ECE5] to-transparent z-10 pointer-events-none"></div>

      <div class="w-full space-y-10">
        
        <!-- Subsection 1: Premium & Luxury Cars -->
        <div>
          <div class="flex items-center gap-2 mb-4 px-2">
            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
            <span class="text-xs font-black text-amber-600 tracking-widest uppercase font-display">
              MARCHI DI LUSSO, SPORTIVE & PREMIUM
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

        <!-- Subsection 2: Day to Day & Everyday Commercial Cars -->
        <div class="pt-6 border-t border-ink/5">
          <div class="flex items-center gap-2 mb-4 px-2">
            <span class="w-2 h-2 rounded-full bg-brand animate-pulse"></span>
            <span class="text-xs font-black text-brand tracking-widest uppercase font-display">
              MARCHI COMMERCIALI & AUTO DI TUTTI I GIORNI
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

  <!-- 2. Services Section -->
  <section id="servizi" class="py-16 lg:py-24 bg-[#F8F6F2]">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
      
      <!-- Section Header -->
      <div class="mb-10 lg:mb-12 reveal">
        <h2 class="font-display font-black text-ink text-4xl sm:text-5xl lg:text-[56px] leading-[1.05] tracking-tight">
          Tutto per la tua auto<br>
          sotto un unico tetto
        </h2>
      </div>

      <!-- Services Grid (Exact match to requested box design with hover subpoints) -->
      <?php
      $curatedServices = [
        [
          'name' => 'Autoriparazioni',
          'description' => 'Riparazioni complete su motore, cambio, frizione e componenti meccaniche con ricambi di qualità.',
          'features' => [
            'Motore, cambio e frizione',
            'Riparazioni meccaniche complete',
            'Ricambi di qualità certificata'
          ],
          'type' => 'tools',
          'hex' => '#EF4444',
          'bg_tint' => 'rgba(239, 68, 68, 0.14)',
          'border_tint' => 'rgba(239, 68, 68, 0.45)',
          'icon_color' => 'text-[#EF4444]',
          'bullet_bg' => 'bg-[#EF4444]',
          'arrow' => 'text-[#EF4444]'
        ],
        [
          'name' => 'Tagliandi e Manutenzione',
          'description' => 'Sostituzione olio, filtri e cinghie, oltre a controlli completi di sicurezza.',
          'features' => [
            'Cambio olio e filtri',
            'Sostituzione cinghie',
            'Controlli completi di sicurezza'
          ],
          'type' => 'oil',
          'hex' => '#F59E0B',
          'bg_tint' => 'rgba(245, 158, 11, 0.14)',
          'border_tint' => 'rgba(245, 158, 11, 0.45)',
          'icon_color' => 'text-[#F59E0B]',
          'bullet_bg' => 'bg-[#F59E0B]',
          'arrow' => 'text-[#F59E0B]'
        ],
        [
          'name' => 'Elettrauto',
          'description' => 'Diagnosi computerizzata, azzeramento spie, centraline, batterie, alternatori e impianti elettrici.',
          'features' => [
            'Diagnosi computerizzata ECU',
            'Azzeramento spie e anomalie',
            'Batterie, alternatori e impianti'
          ],
          'type' => 'battery',
          'hex' => '#0EA5E9',
          'bg_tint' => 'rgba(14, 165, 233, 0.14)',
          'border_tint' => 'rgba(14, 165, 233, 0.45)',
          'icon_color' => 'text-[#0EA5E9]',
          'bullet_bg' => 'bg-[#0EA5E9]',
          'arrow' => 'text-[#0EA5E9]'
        ],
        [
          'name' => 'Centro Revisioni',
          'description' => 'Revisioni ministeriali periodiche, controlli pre-revisione, test emissioni e sicurezza.',
          'features' => [
            'Revisioni ministeriali periodiche',
            'Controlli pre-revisione',
            'Test emissioni e sicurezza'
          ],
          'type' => 'inspection',
          'hex' => '#10B981',
          'bg_tint' => 'rgba(16, 185, 129, 0.14)',
          'border_tint' => 'rgba(16, 185, 129, 0.45)',
          'icon_color' => 'text-[#10B981]',
          'bullet_bg' => 'bg-[#10B981]',
          'arrow' => 'text-[#10B981]'
        ],
        [
          'name' => 'Gommista',
          'description' => 'Vendita, montaggio, equilibratura, convergenza 3D e cambio gomme stagionale.',
          'features' => [
            'Cambio gomme stagionale',
            'Convergenza & assetto 3D',
            'Equilibratura laser'
          ],
          'type' => 'tyre',
          'hex' => '#8B5CF6',
          'bg_tint' => 'rgba(139, 92, 246, 0.14)',
          'border_tint' => 'rgba(139, 92, 246, 0.45)',
          'icon_color' => 'text-[#8B5CF6]',
          'bullet_bg' => 'bg-[#8B5CF6]',
          'arrow' => 'text-[#8B5CF6]'
        ],
        [
          'name' => 'Recupero Stradale',
          'description' => 'Assistenza rapida H24 in caso di guasto, incidente o veicolo fermo, con recupero e trasporto in sicurezza.',
          'features' => [
            'Assistenza rapida H24',
            'Recupero veicolo fermo',
            'Trasporto in totale sicurezza'
          ],
          'type' => 'tow',
          'hex' => '#F97316',
          'bg_tint' => 'rgba(249, 115, 22, 0.14)',
          'border_tint' => 'rgba(249, 115, 22, 0.45)',
          'icon_color' => 'text-[#F97316]',
          'bullet_bg' => 'bg-[#F97316]',
          'arrow' => 'text-[#F97316]'
        ]
      ];
      $delays = ['delay-100', 'delay-200', 'delay-300', 'delay-400', 'delay-500', 'delay-600'];
      ?>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7 services-perspective">
        <?php foreach ($curatedServices as $idx => $s): 
          $delayClass = isset($delays[$idx]) ? $delays[$idx] : '';
        ?>
          <div class="group bg-[#F0ECE5] hover:bg-[#F5F2EC] rounded-[26px] p-7 sm:p-8 border border-black shadow-[0_0_22px_rgba(0,0,0,0.12)] hover:shadow-[0_0_32px_rgba(0,0,0,0.20)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between reveal-envelope <?php echo $delayClass; ?>">
            <div>
              <!-- Contextual Colored Squircle Icon Badge -->
              <div class="w-12 h-12 rounded-[16px] flex items-center justify-center text-lg mb-6 shadow-sm transition-all duration-300 group-hover:scale-110" style="background-color: <?php echo $s['bg_tint']; ?>; border: 1.5px solid <?php echo $s['border_tint']; ?>; color: <?php echo $s['hex']; ?> !important;">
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
                    <circle cx="12" cy="5.5" r="1.1"/>
                    <circle cx="12" cy="18.5" r="1.1"/>
                    <circle cx="5.5" cy="12" r="1.1"/>
                    <circle cx="18.5" cy="12" r="1.1"/>
                    <circle cx="7.4" cy="7.4" r="1.1"/>
                    <circle cx="16.6" cy="16.6" r="1.1"/>
                    <circle cx="7.4" cy="16.6" r="1.1"/>
                    <circle cx="16.6" cy="7.4" r="1.1"/>
                  </svg>
                <?php elseif ($s['type'] === 'tow'): ?>
                  <svg class="w-6 h-6" viewBox="0 0 24 24" style="color: <?php echo $s['hex']; ?> !important; fill: <?php echo $s['hex']; ?> !important;">
                    <path d="M22.5 13.5l-2.2-3.3c-.4-.6-1-1-1.7-1.1L16 9V7c0-.6-.4-1-1-1H9.8l4.4-4.4c.4-.4.4-1 0-1.4s-1-.4-1.4 0L7.1 5.9C6.8 6.2 6.5 6.6 6.3 7H4c-1.1 0-2 .9-2 2v6c0 .6.4 1 1 1h.2c.4 1.2 1.5 2 2.8 2s2.4-.8 2.8-2h6.4c.4 1.2 1.5 2 2.8 2s2.4-.8 2.8-2h1.2c.6 0 1-.4 1-1v-1.5c0-.6-.4-1-1-1zM6 16.5c-.8 0-1.5-.7-1.5-1.5s.7-1.5 1.5-1.5 1.5.7 1.5 1.5-.7 1.5-1.5 1.5zm12 0c-.8 0-1.5-.7-1.5-1.5s.7-1.5 1.5-1.5 1.5.7 1.5 1.5-.7 1.5-1.5 1.5zm-3.5-5.5V10.5h2.8l1.4 2H14.5v-1.5z"/>
                  </svg>
                <?php endif; ?>
              </div>

              <!-- Title -->
              <h3 class="font-display font-black text-xl lg:text-[22px] text-[#0F0F10] tracking-tight mb-3">
                <?php echo htmlspecialchars($s['name']); ?>
              </h3>

              <!-- Description -->
              <p class="text-[#555B66] text-[14px] leading-relaxed mb-4 font-normal">
                <?php echo htmlspecialchars($s['description']); ?>
              </p>

              <!-- Revealable Subpoint Field (Shows smoothly on hover) -->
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

            <!-- Bottom Divider & Action Link -->
            <button onclick="openBookingModal('<?php echo htmlspecialchars($s['name'], ENT_QUOTES); ?>')" class="flex items-center justify-between w-full pt-4 border-t border-black/10 group/btn cursor-pointer text-left">
              <span class="font-bold text-[13.5px] text-[#0F0F10] tracking-tight">Richiedi preventivo</span>
              <span class="<?php echo $s['arrow']; ?> text-base font-bold transition-transform duration-200 group-hover/btn:translate-x-1.5 flex items-center">
                &rarr;
              </span>
            </button>
          </div>
        <?php endforeach; ?>
      </div>

    </div>
  </section>

  <!-- Interactive Diagnostic & Service Calculator Widget (Box-Free Seamless Editorial Bar) -->
  <section class="py-16 bg-cream text-ink border-y border-ink/10 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-5 lg:px-8 relative z-10 reveal">
      
      <!-- Box-Free Layout -->
      <div class="grid lg:grid-cols-12 gap-10 items-center">
        
        <!-- Left Title & Header -->
        <div class="lg:col-span-5">
          <div class="inline-flex items-center gap-2 mb-3">
            <span class="w-8 h-1 bg-brand rounded-full"></span>
            <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">CALCOLATORE SERVIZIO</span>
          </div>
          <h3 class="font-display font-black text-ink text-3xl lg:text-4xl tracking-tight mb-3">
            Calcola tempo & garanzia per la tua auto.
          </h3>
          <p class="text-ink/70 text-sm leading-relaxed font-normal">
            Seleziona la marca e il servizio desiderato per scoprire la stima di consegna e richiedere direttamente la prenotazione.
          </p>
        </div>

        <!-- Right Controls & Status Strip -->
        <div class="lg:col-span-7 space-y-5">
          <div class="grid md:grid-cols-2 gap-4">
            <div>
              <label class="text-xs font-bold uppercase tracking-wider text-ink/60 mb-2 block font-display">1. Marca Veicolo</label>
              <select id="estimatorBrand" onchange="updateEstimatorResult()" class="w-full h-12 px-4 rounded-full bg-white border border-ink/15 text-ink font-semibold text-sm outline-none focus:border-brand shadow-sm">
                <option value="Audi">Audi</option>
                <option value="BMW">BMW</option>
                <option value="Mercedes">Mercedes-Benz</option>
                <option value="Volkswagen">Volkswagen</option>
                <option value="Fiat">Fiat / Alfa Romeo</option>
                <option value="Porsche">Porsche / Ferrari / Maserati</option>
                <option value="Altro">Altra Marca Multimarca</option>
              </select>
            </div>

            <div>
              <label class="text-xs font-bold uppercase tracking-wider text-ink/60 mb-2 block font-display">2. Tipo di Intervento</label>
              <select id="estimatorService" onchange="updateEstimatorResult()" class="w-full h-12 px-4 rounded-full bg-white border border-ink/15 text-ink font-semibold text-sm outline-none focus:border-brand shadow-sm">
                <option value="tagliando">Tagliando & Cambio Olio</option>
                <option value="diagnosi">Diagnosi Spia / Centralina ECU</option>
                <option value="freni">Controllo Freni & Sospensioni</option>
                <option value="meccanica">Riparazione Meccanica / Motore</option>
                <option value="clima">Ricarica Clima & Filtri</option>
              </select>
            </div>
          </div>

          <!-- Seamless Horizontal Estimator Result Bar (No Card Box) -->
          <div class="pt-5 border-t border-ink/10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <div class="text-xs font-bold text-emerald-600 uppercase tracking-wider flex items-center gap-1.5 mb-1 font-display">
                <i class="fa-solid fa-circle-check text-sm"></i>
                <span>STIMA CONSEGNA: <strong id="estimatorTime" class="text-ink">Consegna in 24 ore</strong></span>
              </div>
              <div class="text-xs text-ink/60 font-medium">
                Incluso: <span class="text-ink font-semibold">Diagnosi OBD2 + Garanzia 12 Mesi</span>
              </div>
            </div>

            <button onclick="triggerEstimatedBooking()" class="h-12 px-7 rounded-full bg-brand hover:bg-brand-dark text-white font-bold text-xs shadow-lg transition-transform hover:scale-105 active:scale-95 flex items-center justify-center gap-2 flex-shrink-0">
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
      openBookingModal();
    }
  </script>

  <!-- 3. About Section -->
  <section id="chi-siamo" class="py-24 lg:py-32 bg-[#FDFCFA]">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
      <div class="grid lg:grid-cols-2 gap-16 items-center">
        
        <!-- Image Side Grid -->
        <div class="relative reveal-left">
          <div class="grid grid-cols-2 gap-4">
            <div class="space-y-4">
              <div class="aspect-[3/4] rounded-3xl overflow-hidden shadow-lg">
                <img
                  src="https://images.unsplash.com/photo-1625047509248-ec889cbff17f?crop=entropy&cs=srgb&fm=jpg&w=800&q=85"
                  alt="Team HK Garage"
                  class="w-full h-full object-cover hover:scale-105 transition-transform duration-700"
                />
              </div>
              <div class="aspect-square rounded-3xl bg-ink text-white p-6 flex flex-col justify-between shadow-lg">
                <div class="text-6xl font-display font-black text-brand tabular-nums stat-counter" data-target="10" data-suffix="+" data-decimals="0">10+</div>
                <div class="text-sm font-medium text-white/80 leading-snug">Anni di esperienza sul campo, tra passione e tecnologia.</div>
              </div>
            </div>
            <div class="space-y-4 mt-10">
              <div class="aspect-square rounded-3xl bg-brand text-white p-6 flex flex-col justify-between shadow-lg">
                <div class="text-xs font-bold uppercase tracking-wider text-white/80">Fondatori</div>
                <div>
                  <div class="text-2xl font-display font-black leading-tight">Harshit<br />& Karan</div>
                  <div class="text-xs font-semibold text-white/80 mt-1">Meccanici certificati</div>
                </div>
              </div>
              <div class="aspect-[3/4] rounded-3xl overflow-hidden shadow-lg">
                <img
                  src="https://images.unsplash.com/photo-1676018366904-c083ed678e60?crop=entropy&cs=srgb&fm=jpg&w=800&q=85"
                  alt="Officina HK Garage"
                  class="w-full h-full object-cover hover:scale-105 transition-transform duration-700"
                />
              </div>
            </div>
          </div>
        </div>

        <!-- Text Side -->
        <div class="reveal-right">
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

          <!-- Stats Grid -->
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
              <div class="font-display font-black text-3xl text-ink tabular-nums stat-counter" data-target="4.9" data-suffix="" data-decimals="1">4.9</div>
              <div class="text-xs font-semibold text-ink/60 mt-1">Stelle Google</div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>



  <!-- 4. Gallery Section -->
  <section id="galleria" class="py-24 lg:py-32 bg-cream">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
      
      <!-- Header -->
      <div class="text-center mb-14 reveal">
        <div class="inline-flex items-center gap-2 mb-4 justify-center">
          <span class="w-8 h-1 bg-brand rounded-full"></span>
          <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">LA NOSTRA OFFICINA</span>
          <span class="w-8 h-1 bg-brand rounded-full"></span>
        </div>
        <h2 class="font-display font-black text-ink text-4xl lg:text-6xl leading-[1] tracking-tight max-w-3xl mx-auto">
          Uno spazio pensato per il lavoro fatto bene.
        </h2>
      </div>

      <!-- Masonry Gallery -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4">
        <?php
        $galleryImages = [
          ['url' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?crop=entropy&cs=srgb&fm=jpg&w=800&q=85', 'title' => 'Officina moderna'],
          ['url' => 'https://images.unsplash.com/photo-1615906655593-ad0386982a0f?crop=entropy&cs=srgb&fm=jpg&w=800&q=85', 'title' => 'Meccanico al lavoro'],
          ['url' => 'https://images.unsplash.com/photo-1625047509248-ec889cbff17f?crop=entropy&cs=srgb&fm=jpg&w=800&q=85', 'title' => 'Diagnostica avanzata'],
          ['url' => 'https://images.unsplash.com/photo-1676018366904-c083ed678e60?crop=entropy&cs=srgb&fm=jpg&w=800&q=85', 'title' => 'Sollevatore idraulico'],
          ['url' => 'https://images.unsplash.com/photo-1643701079732-3b1c7a797e3d?crop=entropy&cs=srgb&fm=jpg&w=800&q=85', 'title' => 'Motore in revisione'],
          ['url' => 'https://images.pexels.com/photos/8986132/pexels-photo-8986132.jpeg?auto=compress&cs=tinysrgb&w=800', 'title' => 'Controllo qualità'],
          ['url' => 'https://images.pexels.com/photos/8478259/pexels-photo-8478259.jpeg?auto=compress&cs=tinysrgb&w=800', 'title' => 'Interventi tecnici'],
          ['url' => 'https://images.pexels.com/photos/34337558/pexels-photo-34337558.jpeg?auto=compress&cs=tinysrgb&w=800', 'title' => 'Attrezzatura professionale']
        ];
        $galleryDelays = ['delay-100', 'delay-200', 'delay-300', 'delay-400', 'delay-100', 'delay-200', 'delay-300', 'delay-400'];
        foreach ($galleryImages as $idx => $img):
          $spanClass = ($idx === 0 || $idx === 3 || $idx === 5) ? 'aspect-[3/4]' : 'aspect-square';
          $gDelay = isset($galleryDelays[$idx]) ? $galleryDelays[$idx] : '';
        ?>
          <button
            type="button"
            onclick="openLightbox('<?php echo htmlspecialchars($img['url'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($img['title'], ENT_QUOTES); ?>')"
            class="relative group overflow-hidden rounded-2xl bg-ink <?php echo $spanClass; ?> text-left shadow-sm focus:outline-none reveal-scale <?php echo $gDelay; ?>"
          >
            <img
              src="<?php echo htmlspecialchars($img['url']); ?>"
              alt="<?php echo htmlspecialchars($img['title']); ?>"
              class="w-full h-full object-cover group-hover:scale-110 group-hover:opacity-90 transition-all duration-500"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-ink/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="absolute bottom-4 left-4 right-4 text-white opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all duration-300">
              <div class="text-sm font-bold font-display"><?php echo htmlspecialchars($img['title']); ?></div>
            </div>
          </button>
        <?php endforeach; ?>
      </div>

    </div>
  </section>

  <!-- 5. Testimonials Section -->
  <section id="recensioni" class="py-24 lg:py-32 bg-[#FDFCFA]">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
      
      <div class="grid lg:grid-cols-12 gap-8 mb-10 items-end reveal">
        <div class="lg:col-span-6">
          <div class="inline-flex items-center gap-2 mb-4">
            <span class="w-8 h-1 bg-brand rounded-full"></span>
            <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">RECENSIONI VERIFICATE</span>
          </div>
          <h2 class="font-display font-black text-ink text-4xl lg:text-6xl leading-[1] tracking-tight">
            Chi ci prova,<br />
            torna sempre da noi.
          </h2>
        </div>
        <div class="lg:col-span-6 flex flex-wrap items-center justify-between lg:justify-end gap-4">
          <div class="bg-ink text-white rounded-3xl p-5 sm:p-6 flex items-center gap-4 shadow-xl">
            <div class="text-5xl sm:text-6xl font-display font-black text-brand">4.9</div>
            <div>
              <div class="flex gap-1 text-amber-400 text-sm mb-1">
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
              </div>
              <div class="text-sm sm:text-base font-bold font-display">Recensioni Google</div>
              <div class="text-xs text-white/60 font-medium">100% recensioni autentiche a 5 stelle</div>
            </div>
          </div>
          <a
            href="https://www.google.com/maps/place/HK+Garage/@45.6554684,9.7971691,695m/data=!3m1!1e3!4m8!3m7!1s0x47815b00124fe8af:0xbef1c6b9e3902cb4!8m2!3d45.6554647!4d9.799744!9m1!1b1!16s%2Fg%2F11v_4tctdn?entry=ttu&g_ep=EgoyMDI2MTAxOS4wIKXMDSoASAFQAw%3D%3D"
            target="_blank"
            rel="noopener noreferrer"
            class="h-14 px-6 rounded-2xl bg-ink hover:bg-black text-white font-bold text-sm shadow-xl flex items-center gap-3 transition-all hover:scale-105 active:scale-95 border border-white/10 group"
          >
            <i class="fa-brands fa-google text-brand text-lg group-hover:scale-110 transition-transform"></i>
            <span>Lascia una recensione</span>
            <i class="fa-solid fa-arrow-up-right-from-square text-xs text-white/60 group-hover:text-white transition-colors"></i>
          </a>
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
          // Duplicate 3x for seamless infinite ticker loop
          $loopTestimonials = array_merge($testimonials, $testimonials, $testimonials);
          foreach ($loopTestimonials as $tIdx => $t):
          ?>
            <div class="w-[360px] sm:w-[400px] flex-shrink-0 p-6 rounded-[24px] bg-[#F0ECE5] border border-black shadow-[0_0_18px_rgba(0,0,0,0.06)] flex flex-col justify-between transition-all hover:-translate-y-1">
              <div>
                <div class="flex items-center justify-between mb-4">
                  <div class="flex items-center gap-2">
                    <i class="fa-brands fa-google text-brand text-base"></i>
                    <div class="flex gap-0.5 text-amber-400 text-xs">
                      <?php for($i=0;$i<$t['rating'];$i++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
                    </div>
                  </div>
                  <span class="text-[11px] font-semibold text-ink/60 bg-black/5 px-2.5 py-1 rounded-full"><?php echo htmlspecialchars($t['date']); ?></span>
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
          <button id="prevReviewBtn" class="w-12 h-12 rounded-full bg-white border border-ink/15 text-ink hover:bg-brand hover:text-white hover:border-brand transition-all flex items-center justify-center shadow-md active:scale-95" aria-label="Recensione precedente">
            <i class="fa-solid fa-chevron-left text-sm"></i>
          </button>
          <button id="nextReviewBtn" class="w-12 h-12 rounded-full bg-white border border-ink/15 text-ink hover:bg-brand hover:text-white hover:border-brand transition-all flex items-center justify-center shadow-md active:scale-95" aria-label="Recensione successiva">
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

  <!-- 6. News Section -->
  <section id="news" class="py-20 lg:py-28 bg-[#F8F6F2]">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
      
      <!-- Section Header -->
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 lg:mb-14 reveal">
        <div>
          <div class="inline-flex items-center gap-2 mb-3">
            <span class="w-8 h-1 bg-brand rounded-full"></span>
            <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">NEWS & AGGIORNAMENTI</span>
          </div>
          <h2 class="font-display font-black text-ink text-4xl sm:text-5xl lg:text-[54px] leading-[1.05] tracking-tight">
            Notizie dall'officina.
          </h2>
        </div>
        <a href="news.php" class="inline-flex items-center gap-2.5 px-6 py-3 rounded-full bg-[#F0ECE5] hover:bg-black text-ink hover:text-white border border-black font-bold text-sm shadow-sm transition-all hover:scale-105 active:scale-95 group">
          <span>Vedi tutte le notizie</span>
          <i class="fa-solid fa-arrow-right text-xs text-brand group-hover:text-white group-hover:translate-x-1 transition-all"></i>
        </a>
      </div>

      <!-- News Cards Grid (Modern Imageless Editorial Cards) -->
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
        ?>
          <div
            class="group bg-[#F0ECE5] hover:bg-[#F5F2EC] rounded-[26px] p-7 sm:p-8 border border-black shadow-[0_0_22px_rgba(0,0,0,0.08)] hover:shadow-[0_0_32px_rgba(0,0,0,0.18)] hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between cursor-pointer reveal <?php echo $nDelay; ?>"
            onclick="openNewsModal(<?php echo htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8'); ?>)"
          >
            <div>
              <!-- Top Row: Date Pill & Category Tag -->
              <div class="flex items-center justify-between gap-3 mb-6">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-black/5 text-ink/75 text-xs font-bold font-display">
                  <i class="fa-regular fa-calendar text-brand text-xs"></i>
                  <span><?php echo date('d/m/Y', strtotime($item['published_date'])); ?></span>
                </div>
                <div class="inline-flex items-center gap-1.5 text-[11px] font-black uppercase tracking-wider <?php echo $cat['color']; ?> font-display">
                  <i class="fa-solid <?php echo $cat['icon']; ?> text-xs"></i>
                  <span><?php echo $cat['tag']; ?></span>
                </div>
              </div>

              <!-- Title -->
              <h3 class="font-display font-black text-xl lg:text-[22px] text-ink mb-3 leading-snug tracking-tight group-hover:text-brand transition-colors">
                <?php echo htmlspecialchars($item['title']); ?>
              </h3>

              <!-- Description -->
              <p class="text-[#555B66] text-[14px] leading-relaxed mb-6 font-normal">
                <?php echo htmlspecialchars($item['description']); ?>
              </p>
            </div>

            <!-- Bottom Row: Action Link & Right Arrow -->
            <div class="flex items-center justify-between w-full pt-4 mt-auto border-t border-black/10 group-hover:border-black/20 transition-colors">
              <span class="font-bold text-[13.5px] text-ink group-hover:text-brand transition-colors">
                Leggi l'articolo
              </span>
              <span class="<?php echo $cat['arrow']; ?> text-base font-bold transition-transform duration-200 group-hover:translate-x-1.5 flex items-center">
                &rarr;
              </span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

    </div>
  </section>

  <!-- 7. Contact & CTA Section (Full-bleed cinematic background, no box border) -->
  <section id="contatti" class="relative bg-metallic-dark py-20 lg:py-28 overflow-hidden text-white border-t border-black/10">
    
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
          <button onclick="openBookingModal()" class="h-14 px-8 rounded-full bg-white hover:bg-white/90 text-ink font-black text-base shadow-xl transition-all hover:scale-105 active:scale-95 flex items-center justify-center gap-2">
            <i class="fa-solid fa-calendar-check text-sm text-ink"></i>
            Prenota adesso
          </button>
          <a href="tel:+393202819584" class="h-14 px-8 rounded-full bg-white/10 hover:bg-white/20 border border-white/15 text-white font-bold text-base inline-flex items-center justify-center gap-2 transition-all hover:scale-105">
            <i class="fa-solid fa-phone text-sm"></i>
            Chiamaci
          </a>
        </div>
      </div>

      <!-- Info Details (Minimal Borderless Divided Strip on Dark Metallic Background) -->
      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 divide-y md:divide-y-0 md:divide-x divide-white/10 pt-10 border-t border-white/15">
        <div class="pt-4 md:pt-0 md:px-4 reveal delay-100">
          <div class="text-brand text-xl font-bold mb-2">
            <i class="fa-solid fa-location-dot"></i>
          </div>
          <div class="text-xs font-black text-white/40 tracking-wider uppercase mb-1 font-display">INDIRIZZO</div>
          <div class="text-white font-bold text-sm leading-relaxed">
            Via dei Livelli di Sopra, 3A<br>24060 Villa Landri (BG)
          </div>
        </div>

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

        <div class="pt-4 md:pt-0 md:px-4 reveal delay-300">
          <div class="text-brand text-xl font-bold mb-2">
            <i class="fa-solid fa-envelope"></i>
          </div>
          <div class="text-xs font-black text-white/40 tracking-wider uppercase mb-1 font-display">EMAIL</div>
          <a href="mailto:hkgarage24@gmail.com" class="text-white font-bold text-sm hover:text-brand transition-colors">hkgarage24@gmail.com</a>
        </div>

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

  <!-- 8. Interactive Booking Modal -->
  <!-- Modern Booking Modal -->
  <style>
    /* Modern Booking Modal Styles */
    .modal-input-modern {
      width: 100%;
      height: 44px;
      padding: 0 14px 0 40px;
      border-radius: 14px;
      border: 1.5px solid rgba(15,15,16,0.08);
      background: rgba(255,255,255,0.7);
      backdrop-filter: blur(6px);
      font-size: 13.5px;
      color: #0F0F10;
      outline: none;
      transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
      font-family: 'Inter', sans-serif;
    }
    .modal-input-modern::placeholder {
      color: rgba(15,15,16,0.35);
      font-weight: 400;
    }
    .modal-input-modern:focus {
      border-color: #E63946;
      box-shadow: 0 0 0 3px rgba(230,57,70,0.1), 0 4px 16px rgba(230,57,70,0.06);
      background: rgba(255,255,255,0.95);
    }
    .modal-input-modern:hover:not(:focus) {
      border-color: rgba(15,15,16,0.18);
      background: rgba(255,255,255,0.85);
    }
    .modal-select-modern {
      width: 100%;
      height: 44px;
      padding: 0 14px 0 40px;
      border-radius: 14px;
      border: 1.5px solid rgba(15,15,16,0.08);
      background: rgba(255,255,255,0.7);
      backdrop-filter: blur(6px);
      font-size: 13.5px;
      color: #0F0F10;
      outline: none;
      appearance: none;
      -webkit-appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%230F0F10' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 14px center;
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
      font-family: 'Inter', sans-serif;
    }
    .modal-select-modern:focus {
      border-color: #E63946;
      box-shadow: 0 0 0 3px rgba(230,57,70,0.1), 0 4px 16px rgba(230,57,70,0.06);
      background-color: rgba(255,255,255,0.95);
    }
    .modal-select-modern:hover:not(:focus) {
      border-color: rgba(15,15,16,0.18);
      background-color: rgba(255,255,255,0.85);
    }
    .modal-textarea-modern {
      width: 100%;
      padding: 12px 14px 12px 40px;
      border-radius: 14px;
      border: 1.5px solid rgba(15,15,16,0.08);
      background: rgba(255,255,255,0.7);
      backdrop-filter: blur(6px);
      font-size: 13.5px;
      color: #0F0F10;
      outline: none;
      resize: none;
      transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
      font-family: 'Inter', sans-serif;
    }
    .modal-textarea-modern::placeholder {
      color: rgba(15,15,16,0.35);
      font-weight: 400;
    }
    .modal-textarea-modern:focus {
      border-color: #E63946;
      box-shadow: 0 0 0 3px rgba(230,57,70,0.1), 0 4px 16px rgba(230,57,70,0.06);
      background: rgba(255,255,255,0.95);
    }
    .modal-field-icon {
      position: absolute;
      left: 13px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 14px;
      color: rgba(15,15,16,0.3);
      pointer-events: none;
      transition: color 0.3s ease;
    }
    .modal-field-group:focus-within .modal-field-icon {
      color: #E63946;
    }
    .modal-field-label {
      display: block;
      font-size: 11px;
      font-weight: 700;
      color: rgba(15,15,16,0.55);
      text-transform: uppercase;
      letter-spacing: 0.06em;
      margin-bottom: 6px;
      font-family: 'Outfit', sans-serif;
    }
    .modal-submit-btn {
      width: 100%;
      height: 48px;
      border: none;
      border-radius: 14px;
      background: linear-gradient(135deg, #E63946 0%, #c0212e 100%);
      color: white;
      font-weight: 800;
      font-size: 14px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: all 0.35s cubic-bezier(0.4,0,0.2,1);
      box-shadow: 0 4px 20px rgba(230,57,70,0.3), 0 1px 3px rgba(0,0,0,0.1);
      font-family: 'Outfit', sans-serif;
      letter-spacing: 0.02em;
      position: relative;
      overflow: hidden;
    }
    .modal-submit-btn::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, transparent 50%);
      border-radius: inherit;
    }
    .modal-submit-btn:hover {
      transform: translateY(-1px);
      box-shadow: 0 8px 30px rgba(230,57,70,0.4), 0 2px 6px rgba(0,0,0,0.15);
    }
    .modal-submit-btn:active {
      transform: translateY(0);
    }
    @keyframes modalSlideUp {
      from { opacity: 0; transform: translateY(30px) scale(0.97); }
      to { opacity: 1; transform: translateY(0) scale(1); }
    }
    .modal-card-animate {
      animation: modalSlideUp 0.45s cubic-bezier(0.22,1,0.36,1) forwards;
    }
    /* Custom thin scrollbar for modal form */
    .modal-form-scroll::-webkit-scrollbar {
      width: 5px;
    }
    .modal-form-scroll::-webkit-scrollbar-track {
      background: transparent;
      margin: 8px 0;
    }
    .modal-form-scroll::-webkit-scrollbar-thumb {
      background: rgba(15,15,16,0.12);
      border-radius: 10px;
    }
    .modal-form-scroll::-webkit-scrollbar-thumb:hover {
      background: rgba(15,15,16,0.25);
    }
    .modal-form-scroll {
      scrollbar-width: thin;
      scrollbar-color: rgba(15,15,16,0.12) transparent;
    }
    /* Composite input wrapper (input with inline prefix select) */
    .modal-composite-input {
      position: relative;
      width: 100%;
      height: 44px;
      border-radius: 14px;
      border: 1.5px solid rgba(15,15,16,0.08);
      background: rgba(255,255,255,0.7);
      backdrop-filter: blur(6px);
      display: flex;
      align-items: center;
      overflow: hidden;
      transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
    }
    .modal-composite-input:focus-within {
      border-color: #E63946;
      box-shadow: 0 0 0 3px rgba(230,57,70,0.1), 0 4px 16px rgba(230,57,70,0.06);
      background: rgba(255,255,255,0.95);
    }
    .modal-composite-input:hover:not(:focus-within) {
      border-color: rgba(15,15,16,0.18);
      background: rgba(255,255,255,0.85);
    }
    .modal-inline-prefix {
      height: 100%;
      display: flex;
      align-items: center;
      padding: 0 2px 0 12px;
      border-right: 1px solid rgba(15,15,16,0.08);
      background: rgba(15,15,16,0.025);
      flex-shrink: 0;
      cursor: pointer;
    }
    .modal-inline-prefix select {
      appearance: none;
      -webkit-appearance: none;
      border: none;
      background: transparent;
      outline: none;
      font-size: 12.5px;
      font-weight: 600;
      color: #0F0F10;
      cursor: pointer;
      font-family: 'Inter', sans-serif;
      padding-right: 14px;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8' viewBox='0 0 24 24' fill='none' stroke='%230F0F10' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 2px center;
    }
    .modal-composite-input input {
      flex: 1;
      height: 100%;
      border: none;
      background: transparent;
      outline: none;
      font-size: 13.5px;
      color: #0F0F10;
      padding: 0 14px;
      font-family: 'Inter', sans-serif;
    }
    .modal-composite-input input::placeholder {
      color: rgba(15,15,16,0.35);
      font-weight: 400;
    }
  </style>

  <div id="bookingModal" class="fixed inset-0 z-[100] bg-[#070708]/80 backdrop-blur-lg flex items-center justify-center p-4 hidden animate-fade-in" onclick="closeBookingModal()" onwheel="event.stopPropagation()">
    <div class="modal-card-animate max-w-lg w-full rounded-[28px] overflow-hidden relative max-h-[88vh] flex flex-col" style="background: #F0ECE5; box-shadow: 0 25px 80px rgba(0,0,0,0.35), 0 8px 32px rgba(0,0,0,0.2), inset 0 1px 0 rgba(255,255,255,0.5);" onclick="event.stopPropagation()">
      
      <!-- Close Button -->
      <button type="button" onclick="closeBookingModal()" class="absolute top-4 right-4 w-9 h-9 rounded-full flex items-center justify-center z-30 transition-all duration-300 hover:rotate-90" style="background: rgba(15,15,16,0.06); color: rgba(15,15,16,0.5);" onmouseover="this.style.background='rgba(230,57,70,0.1)'; this.style.color='#E63946';" onmouseout="this.style.background='rgba(15,15,16,0.06)'; this.style.color='rgba(15,15,16,0.5)';">
        <i class="fa-solid fa-xmark text-sm"></i>
      </button>

      <!-- Modal Header -->
      <div class="p-6 pb-4 flex-shrink-0" style="border-bottom: 1px solid rgba(15,15,16,0.06);">
        <div class="flex items-center gap-2.5 mb-2">
          <div class="w-8 h-8 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #E63946, #c0212e); box-shadow: 0 3px 12px rgba(230,57,70,0.25);">
            <i class="fa-solid fa-calendar-check text-white text-xs"></i>
          </div>
          <span class="text-[11px] font-black tracking-[0.2em] uppercase font-display" style="color: #E63946;">PRENOTA UN INTERVENTO</span>
        </div>
        <h3 class="font-display font-black text-[22px] leading-tight" style="color: #0F0F10;">
          Fissa il tuo appuntamento
        </h3>
        <p class="text-xs mt-1 font-medium" style="color: rgba(15,15,16,0.45);">
          Ti inviamo la conferma via email e ti contattiamo per ogni dettaglio.
        </p>
      </div>

      <!-- Booking Form (Scrollable Container) -->
      <form id="modalBookingForm" action="api/book-appointment.php" method="POST" class="p-6 pt-4 space-y-3.5 flex-1 overflow-y-auto modal-form-scroll" style="background: #F0ECE5;">

        <!-- Name & Phone Row (side by side, inline prefix selects) -->
        <div class="grid grid-cols-2 gap-3">
          <div class="modal-field-group">
            <label class="modal-field-label">Nome e cognome *</label>
            <div class="modal-composite-input">
              <div class="modal-inline-prefix">
                <select name="customer_title">
                  <option value="Sig.">Sig.</option>
                  <option value="Sig.ra">Sig.ra</option>
                  <option value="Sig.na">Sig.na</option>
                </select>
              </div>
              <input type="text" name="customer_name" required placeholder="Mario Rossi" />
            </div>
          </div>
          <div class="modal-field-group">
            <label class="modal-field-label">Telefono *</label>
            <div class="modal-composite-input">
              <div class="modal-inline-prefix">
                <select name="phone_country_code">
                  <option value="+39" selected>🇮🇹 +39</option>
                  <option value="+44">🇬🇧 +44</option>
                  <option value="+49">🇩🇪 +49</option>
                  <option value="+33">🇫🇷 +33</option>
                  <option value="+34">🇪🇸 +34</option>
                  <option value="+41">🇨🇭 +41</option>
                  <option value="+43">🇦🇹 +43</option>
                  <option value="+31">🇳🇱 +31</option>
                  <option value="+32">🇧🇪 +32</option>
                  <option value="+351">🇵🇹 +351</option>
                  <option value="+48">🇵🇱 +48</option>
                  <option value="+420">🇨🇿 +420</option>
                  <option value="+385">🇭🇷 +385</option>
                  <option value="+386">🇸🇮 +386</option>
                  <option value="+40">🇷🇴 +40</option>
                  <option value="+30">🇬🇷 +30</option>
                  <option value="+46">🇸🇪 +46</option>
                  <option value="+47">🇳🇴 +47</option>
                  <option value="+45">🇩🇰 +45</option>
                  <option value="+358">🇫🇮 +358</option>
                  <option value="+1">🇺🇸 +1</option>
                  <option value="+91">🇮🇳 +91</option>
                  <option value="+86">🇨🇳 +86</option>
                  <option value="+81">🇯🇵 +81</option>
                  <option value="+82">🇰🇷 +82</option>
                  <option value="+55">🇧🇷 +55</option>
                  <option value="+61">🇦🇺 +61</option>
                </select>
              </div>
              <input type="tel" name="phone" required placeholder="340 123 4567" />
            </div>
          </div>
        </div>

        <!-- Email -->
        <div class="modal-field-group">
          <label class="modal-field-label">Email *</label>
          <div class="relative">
            <i class="fa-solid fa-envelope modal-field-icon"></i>
            <input type="email" name="email" required placeholder="mario@email.it" class="modal-input-modern" />
          </div>
        </div>

        <!-- Service Select -->
        <div class="modal-field-group">
          <label class="modal-field-label">Servizio richiesto *</label>
          <div class="relative">
            <i class="fa-solid fa-wrench modal-field-icon"></i>
            <select id="modalServiceSelect" name="service_id" required class="modal-select-modern">
              <option value="">Seleziona un servizio</option>
              <?php foreach ($servicesList as $s): ?>
                <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars(isset($s['name']) ? $s['name'] : $s['title']); ?></option>
              <?php endforeach; ?>
              <option value="other">Altro (Specificare)</option>
            </select>
          </div>
        </div>

        <!-- Conditional Custom Service Field for 'Altro' -->
        <div id="modalOtherServiceGroup" class="hidden">
          <label class="modal-field-label" style="color: #E63946;"><i class="fa-solid fa-pen-to-square mr-1"></i> Specificare il servizio richiesto *</label>
          <div class="relative">
            <i class="fa-solid fa-pen-fancy modal-field-icon" style="color: #E63946;"></i>
            <input type="text" id="modalCustomService" name="custom_service" placeholder="Es. Sostituzione tergicristalli, diagnosi rumore..." class="modal-input-modern" style="border-color: rgba(230,57,70,0.25); background: rgba(230,57,70,0.04);" />
          </div>
        </div>

        <!-- Vehicle Details Row -->
        <div class="grid grid-cols-3 gap-2.5">
          <div class="modal-field-group">
            <label class="modal-field-label">Marca *</label>
            <div class="relative">
              <i class="fa-solid fa-car modal-field-icon"></i>
              <input type="text" name="vehicle_brand" required placeholder="Audi" class="modal-input-modern" />
            </div>
          </div>
          <div class="modal-field-group">
            <label class="modal-field-label">Modello *</label>
            <div class="relative">
              <i class="fa-solid fa-gauge-high modal-field-icon"></i>
              <input type="text" name="vehicle_model" required placeholder="A4" class="modal-input-modern" />
            </div>
          </div>
          <div class="modal-field-group">
            <label class="modal-field-label">Targa *</label>
            <div class="relative">
              <i class="fa-solid fa-id-card modal-field-icon"></i>
              <input type="text" name="vehicle_registration" required placeholder="AA123BB" class="modal-input-modern" style="text-transform: uppercase;" />
            </div>
          </div>
        </div>

        <!-- Date & Time Row -->
        <div class="grid grid-cols-2 gap-3">
          <div class="modal-field-group">
            <label class="modal-field-label">Data *</label>
            <div class="relative">
              <i class="fa-solid fa-calendar modal-field-icon"></i>
              <input type="text" id="modalBookingDate" name="booking_date" required placeholder="Seleziona data" class="modal-input-modern" />
            </div>
          </div>
          <div class="modal-field-group">
            <label class="modal-field-label">Orario *</label>
            <div class="relative">
              <i class="fa-solid fa-clock modal-field-icon"></i>
              <select id="modalBookingTime" name="booking_time" required class="modal-select-modern">
                <option value="">Seleziona orario</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Notes -->
        <div class="modal-field-group">
          <label class="modal-field-label">Note aggiuntive</label>
          <div class="relative">
            <i class="fa-solid fa-comment-dots modal-field-icon" style="top: 16px; transform: none;"></i>
            <textarea name="notes" placeholder="Descrivi brevemente il problema..." rows="2" class="modal-textarea-modern"></textarea>
          </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" id="modalSubmitBtn" class="modal-submit-btn mt-1">
          <i class="fa-solid fa-paper-plane text-xs"></i>
          <span>Invia prenotazione</span>
        </button>

        <!-- Footer Text -->
        <p class="text-[11px] text-center font-medium pt-0.5" style="color: rgba(15,15,16,0.35);">
          <i class="fa-solid fa-shield-halved mr-1" style="color: rgba(15,15,16,0.2);"></i>
          Riceverai un'email di conferma con tutti i dettagli dell'appuntamento.
        </p>
      </form>
    </div>
  </div>

  <!-- Lightbox Modal for Gallery -->
  <div id="lightboxModal" class="fixed inset-0 z-[120] bg-ink/90 backdrop-blur-md flex items-center justify-center p-6 hidden animate-fade-in" onclick="closeLightbox()">
    <button type="button" onclick="closeLightbox()" class="absolute top-6 right-6 w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors">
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
      
      <!-- Close Button -->
      <button type="button" onclick="closeNewsModal()" class="absolute top-4 right-4 w-10 h-10 rounded-full bg-black/60 hover:bg-black text-white flex items-center justify-center z-30 transition-colors shadow-lg">
        <i class="fa-solid fa-xmark text-lg"></i>
      </button>

      <!-- Scrollable Container -->
      <div class="overflow-y-auto custom-scrollbar">
        
        <!-- Hero Banner Image (if available) -->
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

        <!-- Article Content Body -->
        <div class="p-6 sm:p-8">
          <div id="newsModalDateOnly" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-ink/5 text-ink/70 text-xs font-bold font-display mb-3">
            <i class="fa-regular fa-calendar text-brand text-xs"></i>
            <span id="newsModalDate"></span>
          </div>

          <h2 id="newsModalTitle" class="font-display font-black text-2xl sm:text-3xl text-ink leading-snug tracking-tight mb-6"></h2>

          <div id="newsModalContent" class="text-ink/80 text-base leading-relaxed space-y-4 font-normal whitespace-pre-line border-t border-ink/10 pt-6"></div>

          <!-- Bottom Actions -->
          <div class="mt-8 pt-6 border-t border-ink/10 flex flex-col sm:flex-row items-center justify-between gap-4">
            <button onclick="closeNewsModal(); openBookingModal();" class="w-full sm:w-auto h-12 px-7 rounded-full bg-brand hover:bg-brand-dark text-white font-bold text-sm shadow-lg transition-transform hover:scale-105 flex items-center justify-center gap-2">
              <i class="fa-solid fa-calendar-check text-xs"></i>
              <span>Prenota per questa assistenza</span>
            </button>
            
            <button onclick="closeNewsModal()" class="w-full sm:w-auto h-12 px-6 rounded-full border border-ink/15 hover:bg-ink/5 text-ink font-bold text-sm transition-colors">
              Chiudi articolo
            </button>
          </div>
        </div>

      </div>

    </div>
  </div>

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
  </script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

