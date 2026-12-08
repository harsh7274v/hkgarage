<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';

$pageTitle = "News & Aggiornamenti | HK Garage";

$allNews = [];
try {
    $db = getDBConnection();
    $stmt = $db->query("SELECT * FROM news ORDER BY published_date DESC, id DESC");
    $allNews = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("News page fetch error: " . $e->getMessage());
}

if (empty($allNews)) {
    $allNews = [
        [
            'id' => 4,
            'title' => 'Auto Elettriche e Ibride',
            'description' => "Come cambia la manutenzione periodica per i veicoli di nuova generazione. La nostra officina è costantemente aggiornata con strumentazione diagnostica certificata per intervenire in totale sicurezza su sistemi ad alta tensione, inverter e pacchi batteria.\n\nAnche su vetture ibride ed elettriche restano fondamentali i controlli su impianto frenante rigenerativo, liquido di raffreddamento delle batterie, pneumatici e geometria delle sospensioni. Un check-up regolare permette di preservare l'autonomia reale del veicolo, prevenire usure anomale e mantenere valida la garanzia ufficiale del costruttore.\n\nPresso HK Garage eseguiamo diagnosi computerizzata completa, aggiornamento centraline e manutenzione programmata su tutte le principali marche elettrificate.",
            'published_date' => '2026-07-28'
        ],
        [
            'id' => 3,
            'title' => 'Aria Condizionata: Quando ricaricare?',
            'description' => "L'estate è alle porte: igienizzare l'impianto di climatizzazione e verificare la pressione del gas refrigerante prima che inizino i veri caldi stagionali evita cali di rendimento e consumi inutili.\n\nCon il passare dei mesi il circuito può perdere naturalmente una piccola percentuale di gas, costringendo il compressore a lavorare sotto sforzo. Inoltre, nell'evaporatore si accumulano polvere, umidità e batteri responsabili dei cattivi odori all'accensione.\n\nIl nostro servizio comprende prova di tenuta con tracciante UV, ricarica precisa con gas R134a o R1234yf, sostituzione del filtro abitacolo ai carboni attivi e sanificazione completa dell'abitacolo.",
            'published_date' => '2026-07-20'
        ],
        [
            'id' => 2,
            'title' => 'Novità Revisioni Auto 2026',
            'description' => "Scopri cosa cambia con le nuove normative sui controlli delle emissioni e della sicurezza stradale. Mettiti in regola prima della scadenza per evitare sanzioni e fermo amministrativo.\n\nLe nuove procedure ministeriali prevedono verifiche ancora più accurate tramite porta OBD per controllare l'efficienza dei sistemi anti-inquinamento, lo stato dei dispositivi ADAS di assistenza alla guida e la conformità di freni, luci e pneumatici.\n\nIn HK Garage effettuiamo un controllo pre-revisione completo e la revisione ministeriale in sede in tempi rapidi, segnalandoti subito eventuali interventi necessari prima della prova ufficiale.",
            'published_date' => '2026-07-15'
        ],
        [
            'id' => 1,
            'title' => 'Controllo Freni & Sospensioni prima dei Viaggi',
            'description' => "Verifica completa di pastiglie, dischi, liquido freni e ammortizzatori per viaggiare sempre in totale sicurezza su ogni percorso, soprattutto prima di lunghi spostamenti autostradali o in montagna.\n\nUn impianto frenante efficiente riduce drasticamente gli spazi di arresto sul bagnato e previene vibrazioni allo sterzo o usure irregolari dei dischi. Allo stesso modo, ammortizzatori scarichi compromettono la tenuta di strada in curva e aumentano l'usura degli pneumatici.\n\nPassa in officina per un check-up rapido: controlliamo spessori, tubazioni, punto di ebollizione del liquido freni e assetto completo in pochi minuti.",
            'published_date' => '2026-07-08'
        ]
    ];
}

// Category & fallback photo mapping helper (matches homepage palette)
function getNewsCategoryMeta($item, $index) {
    $text = mb_strtolower(($item['title'] ?? '') . ' ' . ($item['description'] ?? ''));
    if (str_contains($text, 'normativ') || str_contains($text, 'revision') || str_contains($text, 'legge') || str_contains($text, 'scadenz')) {
        return [
            'tag' => 'Normative',
            'icon' => 'fa-shield-halved',
            'pill' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
            'dot' => 'bg-emerald-500',
            'fallback_img' => 'assets/services/service-04.webp'
        ];
    }
    if (str_contains($text, 'elettr') || str_contains($text, 'ibrid') || str_contains($text, 'tecnolog') || str_contains($text, 'batteri') || str_contains($text, 'centralin')) {
        return [
            'tag' => 'Tecnologia',
            'icon' => 'fa-bolt-lightning',
            'pill' => 'bg-amber-50 text-amber-600 border-amber-100',
            'dot' => 'bg-amber-500',
            'fallback_img' => 'assets/services/service-03.webp'
        ];
    }
    if (str_contains($text, 'aria') || str_contains($text, 'condizionat') || str_contains($text, 'clima') || str_contains($text, 'manutenzion') || str_contains($text, 'tagliand') || str_contains($text, 'gomm')) {
        return [
            'tag' => 'Manutenzione',
            'icon' => 'fa-snowflake',
            'pill' => 'bg-sky-50 text-sky-600 border-sky-100',
            'dot' => 'bg-sky-500',
            'fallback_img' => 'assets/services/service-02.webp'
        ];
    }
    $defaults = [
        ['tag' => 'Tecnologia', 'icon' => 'fa-bolt-lightning', 'pill' => 'bg-amber-50 text-amber-600 border-amber-100', 'dot' => 'bg-amber-500', 'fallback_img' => 'assets/services/service-03.webp'],
        ['tag' => 'Manutenzione', 'icon' => 'fa-snowflake', 'pill' => 'bg-sky-50 text-sky-600 border-sky-100', 'dot' => 'bg-sky-500', 'fallback_img' => 'assets/services/service-02.webp'],
        ['tag' => 'Normative', 'icon' => 'fa-shield-halved', 'pill' => 'bg-emerald-50 text-emerald-600 border-emerald-100', 'dot' => 'bg-emerald-500', 'fallback_img' => 'assets/services/service-04.webp']
    ];
    return $defaults[$index % count($defaults)];
}

function getNewsCardImage($item, $catMeta) {
    return !empty($item['image']) ? $item['image'] : $catMeta['fallback_img'];
}

$featuredNews = $allNews[0] ?? null;
$latestSidebar = array_slice($allNews, 0, 4);
$gridFrames = array_chunk($allNews, 3);
$totalGridFrames = count($gridFrames);

$selectedId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$activeArticle = null;
$activeArticleIdx = 0;
if ($selectedId > 0 && !empty($allNews)) {
    foreach ($allNews as $idx => $nItem) {
        if ((int)$nItem['id'] === $selectedId) {
            $activeArticle = $nItem;
            $activeArticleIdx = $idx;
            break;
        }
    }
    if (!$activeArticle) {
        $activeArticle = $allNews[0];
        $activeArticleIdx = 0;
    }
    $pageTitle = htmlspecialchars($activeArticle['title']) . " | HK Garage";
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- News Page Container (Synced with Homepage Pure White Theme) -->
<div class="bg-white min-h-screen">

<?php if ($activeArticle):
  $activeCat = getNewsCategoryMeta($activeArticle, $activeArticleIdx);
  $activeImg = getNewsCardImage($activeArticle, $activeCat);
  $otherNews = array_values(array_filter($allNews, function($n) use ($activeArticle) {
      return (int)$n['id'] !== (int)$activeArticle['id'];
  }));
?>
  <!-- Full-Page Article Reader View -->
  <main class="pt-32 sm:pt-36 lg:pt-40 pb-20">
    <div class="max-w-5xl mx-auto px-5 lg:px-8">

      <!-- Back Button -->
      <a
        href="news.php"
        class="inline-flex items-center gap-2.5 px-5 py-2.5 rounded-full bg-[#FAF9F7] hover:bg-ink text-ink hover:text-white border border-ink/10 text-xs font-bold font-display transition-all shadow-sm mb-8 group"
      >
        <i class="fa-solid fa-arrow-left text-[11px] transition-transform group-hover:-translate-x-1"></i>
        <span>Torna alle notizie</span>
      </a>

      <!-- Article Meta -->
      <div class="flex flex-wrap items-center gap-3 mb-4">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FAF9F7] border border-ink/10 text-[11px] font-bold text-ink/80 font-display">
          <span class="w-2 h-2 rounded-full <?php echo $activeCat['dot']; ?>"></span>
          <span><?php echo htmlspecialchars($activeCat['tag']); ?></span>
        </span>
        <span class="text-xs font-semibold text-ink/55 font-display">
          <?php echo date('d/m/Y', strtotime($activeArticle['published_date'])); ?> · HK Garage Officina
        </span>
      </div>

      <!-- Article Title -->
      <h1 class="font-display font-black text-ink text-3xl sm:text-4xl lg:text-5xl leading-[1.08] tracking-tight mb-8">
        <?php echo htmlspecialchars($activeArticle['title']); ?>
      </h1>

      <!-- Editorial Floated Image + Wrapped Article Body -->
      <div class="flow-root mb-10">
        <div class="w-full md:w-72 lg:w-80 h-56 md:h-60 rounded-2xl overflow-hidden bg-neutral-100 border border-ink/10 mb-5 md:float-left md:mr-7 md:mb-4">
          <img
            src="<?php echo htmlspecialchars($activeImg); ?>"
            alt="<?php echo htmlspecialchars($activeArticle['title']); ?>"
            class="w-full h-full object-cover"
          />
        </div>

        <div class="text-ink/80 text-base sm:text-[17px] leading-relaxed whitespace-pre-line font-normal">
          <?php echo htmlspecialchars($activeArticle['description']); ?>
        </div>
      </div>

      <!-- Article Action Row -->
      <div class="flex flex-wrap items-center justify-between gap-4 py-6 border-t border-b border-ink/10 mb-14">
        <button
          type="button"
          onclick="openBookingModal()"
          class="h-12 px-7 rounded-full bg-brand hover:bg-brand-dark text-white font-bold text-sm shadow-lg shadow-brand/20 transition-all hover:scale-105 active:scale-95 inline-flex items-center gap-2 cursor-pointer"
        >
          <i class="fa-solid fa-calendar-check text-xs"></i>
          <span>Prenota per questa assistenza</span>
        </button>

        <a
          href="news.php"
          class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#FAF9F7] hover:bg-ink text-ink hover:text-white border border-ink/10 text-xs font-bold font-display transition-all"
        >
          <i class="fa-solid fa-arrow-left text-[11px]"></i>
          <span>Tutte le notizie</span>
        </a>
      </div>

      <!-- More News Below (Switch directly to other articles) -->
      <?php if (!empty($otherNews)): ?>
        <div>
          <div class="flex items-center justify-between gap-4 mb-6">
            <h2 class="font-display font-black text-2xl sm:text-[26px] text-ink tracking-tight">
              Altre notizie
            </h2>
            <a href="news.php" class="text-xs font-bold text-brand hover:underline font-display">
              Vedi tutte &rarr;
            </a>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($otherNews as $oIdx => $oItem):
              $oCat = getNewsCategoryMeta($oItem, $oIdx);
              $oImg = getNewsCardImage($oItem, $oCat);
            ?>
              <a
                href="news.php?id=<?php echo (int)$oItem['id']; ?>"
                class="group bg-[#FAF9F7] hover:bg-[#F3F1ED] rounded-2xl overflow-hidden border border-ink/[0.06] hover:-translate-y-1 transition-all duration-300 flex flex-col cursor-pointer"
              >
                <div class="relative h-44 w-full overflow-hidden bg-neutral-100">
                  <img
                    src="<?php echo htmlspecialchars($oImg); ?>"
                    alt="<?php echo htmlspecialchars($oItem['title']); ?>"
                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                    decoding="async"
                  />
                </div>

                <div class="p-5 flex-1 flex flex-col justify-between">
                  <div>
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white border border-ink/10 text-[11px] font-semibold text-ink/80 mb-3">
                      <span class="w-2 h-2 rounded-full <?php echo $oCat['dot']; ?>"></span>
                      <span><?php echo htmlspecialchars($oCat['tag']); ?></span>
                    </div>

                    <h3 class="font-display font-bold text-[17px] text-ink mb-2 leading-snug tracking-tight group-hover:text-brand transition-colors">
                      <?php echo htmlspecialchars($oItem['title']); ?>
                    </h3>

                    <p class="text-ink/60 text-[13px] leading-relaxed mb-4 font-normal line-clamp-3">
                      <?php echo htmlspecialchars($oItem['description']); ?>
                    </p>
                  </div>

                  <div class="text-[11px] font-medium text-ink/45 pt-1">
                    <?php echo date('d/m/Y', strtotime($oItem['published_date'])); ?> · HK Garage
                  </div>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

    </div>
  </main>

<?php else: ?>

  <!-- Hero Header Section -->
  <section class="pt-32 sm:pt-36 lg:pt-40 pb-8 lg:pb-10">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
      <div class="max-w-3xl">
        <div class="inline-flex items-center gap-2 mb-3.5">
          <span class="w-8 h-1 bg-brand rounded-full"></span>
          <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">NEWS &amp; AGGIORNAMENTI</span>
        </div>

        <h1 class="font-display font-black text-ink text-4xl sm:text-5xl lg:text-[56px] leading-[1.05] tracking-tight mb-4">
          Notizie dall'officina
        </h1>

        <p class="text-ink/70 text-base sm:text-lg leading-relaxed font-normal">
          Tutte le novità, i consigli pratici dei nostri meccanici e gli aggiornamenti normativi per mantenere la tua auto sempre sicura ed efficiente.
        </p>
      </div>
    </div>
  </section>

  <!-- Editorial Showcase + Paginated Cards Grid -->
  <main class="py-8 lg:py-12 pb-20">
    <div class="max-w-7xl mx-auto px-5 lg:px-8 space-y-14 lg:space-y-16">

      <?php if (empty($allNews)): ?>
        <!-- Empty State -->
        <div class="bg-white p-12 sm:p-16 rounded-[28px] text-center border border-ink/10 shadow-[0_8px_30px_rgba(0,0,0,0.05)] max-w-lg mx-auto">
          <div class="w-16 h-16 rounded-2xl bg-ink/5 flex items-center justify-center mx-auto mb-4 text-brand text-2xl">
            <i class="fa-regular fa-newspaper"></i>
          </div>
          <h3 class="font-display font-black text-2xl text-ink mb-2">Nessuna news pubblicata</h3>
          <p class="text-ink/65 text-sm font-normal">Torna a trovarci presto per scoprire i nuovi approfondimenti e consigli tecnici!</p>
        </div>
      <?php else: ?>

        <!-- Top Editorial Split: Featured Hero Article (Left) + Latest Posts Sidebar (Right) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-stretch">
          <?php if ($featuredNews):
            $featCat = getNewsCategoryMeta($featuredNews, 0);
            $featImg = getNewsCardImage($featuredNews, $featCat);
          ?>
            <a
              href="news.php?id=<?php echo (int)$featuredNews['id']; ?>"
              class="lg:col-span-7 relative rounded-[28px] overflow-hidden min-h-[360px] sm:min-h-[420px] bg-neutral-100 border border-ink/10 shadow-[0_14px_40px_rgba(0,0,0,0.08)] group cursor-pointer flex flex-col justify-end"
            >
              <img
                src="<?php echo htmlspecialchars($featImg); ?>"
                alt="<?php echo htmlspecialchars($featuredNews['title']); ?>"
                class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
              />
              <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-black/10 pointer-events-none"></div>

              <div class="relative z-10 p-6 sm:p-8 lg:p-9">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/95 backdrop-blur-md text-ink text-[11px] font-extrabold uppercase tracking-wider font-display shadow-sm mb-3.5">
                  <span class="w-2 h-2 rounded-full <?php echo $featCat['dot']; ?>"></span>
                  <span><?php echo htmlspecialchars($featCat['tag']); ?></span>
                </div>
                <h2 class="font-display font-black text-2xl sm:text-3xl lg:text-[34px] text-white leading-tight tracking-tight mb-2.5 group-hover:text-white/90 transition-colors">
                  <?php echo htmlspecialchars($featuredNews['title']); ?>
                </h2>
                <div class="text-xs sm:text-[13px] font-semibold text-white/75 flex items-center gap-2 font-display">
                  <span><?php echo date('d/m/Y', strtotime($featuredNews['published_date'])); ?></span>
                  <span>·</span>
                  <span>HK Garage Officina</span>
                </div>
              </div>
            </a>
          <?php endif; ?>

          <!-- Latest Posts List (Right 5 Columns) -->
          <div class="lg:col-span-5 flex flex-col justify-between">
            <div>
              <h2 class="font-display font-black text-xl sm:text-2xl text-ink tracking-tight mb-4">
                Ultimi articoli
              </h2>
              <div class="space-y-2.5">
                <?php foreach ($latestSidebar as $lIdx => $lItem):
                  $lCat = getNewsCategoryMeta($lItem, $lIdx);
                  $lImg = getNewsCardImage($lItem, $lCat);
                ?>
                  <a
                    href="news.php?id=<?php echo (int)$lItem['id']; ?>"
                    class="group flex items-center gap-4 p-2.5 -mx-2.5 rounded-2xl hover:bg-neutral-50 border border-transparent hover:border-ink/10 transition-all cursor-pointer"
                  >
                    <div class="w-20 h-20 rounded-2xl overflow-hidden bg-neutral-100 flex-shrink-0 border border-ink/10">
                      <img
                        src="<?php echo htmlspecialchars($lImg); ?>"
                        alt="<?php echo htmlspecialchars($lItem['title']); ?>"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                        decoding="async"
                      />
                    </div>
                    <div class="min-w-0 flex-1">
                      <h3 class="font-display font-bold text-[15px] text-ink leading-snug line-clamp-2 group-hover:text-brand transition-colors mb-1.5">
                        <?php echo htmlspecialchars($lItem['title']); ?>
                      </h3>
                      <div class="text-xs text-ink/55 font-medium flex items-center gap-1.5">
                        <span><?php echo date('d/m/Y', strtotime($lItem['published_date'])); ?></span>
                        <span>·</span>
                        <span><?php echo htmlspecialchars($lCat['tag']); ?></span>
                      </div>
                    </div>
                  </a>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>

        <!-- Bottom Paginated Articles Grid -->
        <div>
          <div class="flex items-center justify-between gap-4 mb-6">
            <h2 class="font-display font-black text-2xl sm:text-[26px] text-ink tracking-tight">
              Tutti gli approfondimenti
            </h2>
            <div class="flex items-center gap-2">
              <button
                type="button"
                data-news-prev
                aria-label="Pagina precedente"
                class="w-9 h-9 rounded-full border border-ink/10 bg-[#FAF9F7] hover:bg-ink text-ink/70 hover:text-white flex items-center justify-center transition-all cursor-pointer"
              >
                <i class="fa-solid fa-arrow-left text-xs"></i>
              </button>
              <button
                type="button"
                data-news-next
                aria-label="Pagina successiva"
                class="w-9 h-9 rounded-full border border-ink/10 bg-[#FAF9F7] hover:bg-ink text-ink/70 hover:text-white flex items-center justify-center transition-all cursor-pointer"
              >
                <i class="fa-solid fa-arrow-right text-xs"></i>
              </button>
            </div>
          </div>

          <div id="newsPageViewport" class="relative w-full overflow-hidden">
            <?php foreach ($gridFrames as $frameIdx => $frameItems):
              $isActiveFrame = ($frameIdx === 0);
              $frameClasses = $isActiveFrame
                ? 'opacity-100 translate-y-0 pointer-events-auto z-10 relative'
                : 'opacity-0 translate-y-3 pointer-events-none z-0 absolute inset-0';
            ?>
              <div
                data-news-page-frame="<?php echo $frameIdx; ?>"
                aria-hidden="<?php echo $isActiveFrame ? 'false' : 'true'; ?>"
                class="w-full transition-all duration-700 ease-out <?php echo $frameClasses; ?>"
              >
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                  <?php foreach ($frameItems as $cIdx => $item):
                    $globalIdx = ($frameIdx * 3) + $cIdx;
                    $cat = getNewsCategoryMeta($item, $globalIdx);
                    $img = getNewsCardImage($item, $cat);
                  ?>
                    <a
                      id="news-<?php echo $item['id']; ?>"
                      href="news.php?id=<?php echo (int)$item['id']; ?>"
                      class="group bg-[#FAF9F7] hover:bg-[#F3F1ED] rounded-2xl overflow-hidden border border-ink/[0.06] hover:-translate-y-1 transition-all duration-300 flex flex-col cursor-pointer"
                    >
                      <div class="relative h-44 w-full overflow-hidden bg-neutral-100">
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

          <!-- Bottom Numbered Pagination Bar (Always visible, matching reference UI) -->
          <div class="mt-10 flex items-center justify-between gap-4 pt-2">
            <button
              type="button"
              data-news-prev
              aria-label="Pagina precedente"
              class="w-9 h-9 rounded-full border border-ink/10 bg-[#FAF9F7] hover:bg-ink text-ink/70 hover:text-white flex items-center justify-center transition-all cursor-pointer"
            >
              <i class="fa-solid fa-arrow-left text-xs"></i>
            </button>

            <div id="newsPageNumbers" class="flex items-center gap-2">
              <?php for ($p = 0; $p < max(1, $totalGridFrames); $p++): ?>
                <button
                  type="button"
                  data-news-page-btn="<?php echo $p; ?>"
                  class="w-8 h-8 rounded-full text-xs font-bold font-display transition-all cursor-pointer <?php echo $p === 0 ? 'bg-ink text-white shadow-sm' : 'text-ink/60 hover:bg-ink/5 hover:text-ink'; ?>"
                >
                  <?php echo $p + 1; ?>
                </button>
              <?php endfor; ?>
            </div>

            <button
              type="button"
              data-news-next
              aria-label="Pagina successiva"
              class="w-9 h-9 rounded-full border border-ink/10 bg-[#FAF9F7] hover:bg-ink text-ink/70 hover:text-white flex items-center justify-center transition-all cursor-pointer"
            >
              <i class="fa-solid fa-arrow-right text-xs"></i>
            </button>
          </div>
        </div>

      <?php endif; ?>

    </div>
  </main>

<?php endif; ?>
</div>

<!-- Home Page CTA & Contact Section -->
<?php require_once __DIR__ . '/includes/cta-section.php'; ?>

<script>
  // News Grid Pagination
  (function() {
    const frames = Array.from(document.querySelectorAll('[data-news-page-frame]'));
    if (frames.length <= 1) return;

    const pageBtns = Array.from(document.querySelectorAll('[data-news-page-btn]'));
    const prevBtns = Array.from(document.querySelectorAll('[data-news-prev]'));
    const nextBtns = Array.from(document.querySelectorAll('[data-news-next]'));
    let currentFrame = 0;

    function setNewsPage(targetIdx) {
      const total = frames.length;
      currentFrame = ((targetIdx % total) + total) % total;

      frames.forEach((frameEl, idx) => {
        const isActive = idx === currentFrame;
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

      pageBtns.forEach((btnEl, idx) => {
        const isActive = idx === currentFrame;
        btnEl.className = 'w-8 h-8 rounded-full text-xs font-bold font-display transition-all cursor-pointer ' +
          (isActive ? 'bg-ink text-white shadow-sm' : 'text-ink/60 hover:bg-ink/5 hover:text-ink');
      });
    }

    prevBtns.forEach((btn) => btn.addEventListener('click', () => setNewsPage(currentFrame - 1)));
    nextBtns.forEach((btn) => btn.addEventListener('click', () => setNewsPage(currentFrame + 1)));
    pageBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const idx = parseInt(btn.getAttribute('data-news-page-btn') || '0', 10);
        setNewsPage(idx);
      });
    });
  })();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
