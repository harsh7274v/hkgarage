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

// Category mapping helper
function getNewsCategoryMeta($item, $index) {
    $text = mb_strtolower(($item['title'] ?? '') . ' ' . ($item['description'] ?? ''));
    if (str_contains($text, 'normativ') || str_contains($text, 'revision') || str_contains($text, 'legge') || str_contains($text, 'scadenz')) {
        return ['tag' => 'Normative', 'icon' => 'fa-shield-halved', 'color' => 'text-emerald-600', 'arrow' => 'text-[#D94E4E]'];
    }
    if (str_contains($text, 'elettr') || str_contains($text, 'ibrid') || str_contains($text, 'tecnolog') || str_contains($text, 'batteri') || str_contains($text, 'centralin')) {
        return ['tag' => 'Tecnologia', 'icon' => 'fa-bolt-lightning', 'color' => 'text-amber-600', 'arrow' => 'text-[#D94E4E]'];
    }
    if (str_contains($text, 'aria') || str_contains($text, 'condizionat') || str_contains($text, 'clima') || str_contains($text, 'manutenzion') || str_contains($text, 'tagliand') || str_contains($text, 'gomm')) {
        return ['tag' => 'Manutenzione', 'icon' => 'fa-snowflake', 'color' => 'text-sky-600', 'arrow' => 'text-[#2E7A75]'];
    }
    $defaults = [
        ['tag' => 'Tecnologia', 'icon' => 'fa-bolt-lightning', 'color' => 'text-amber-600', 'arrow' => 'text-[#D94E4E]'],
        ['tag' => 'Manutenzione', 'icon' => 'fa-snowflake', 'color' => 'text-sky-600', 'arrow' => 'text-[#2E7A75]'],
        ['tag' => 'Normative', 'icon' => 'fa-shield-halved', 'color' => 'text-emerald-600', 'arrow' => 'text-[#D94E4E]']
    ];
    return $defaults[$index % count($defaults)];
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- News Page Container (Pure White Stacked Editorial Layout) -->
<div class="bg-white min-h-screen">

  <!-- Hero Header Section -->
  <section class="pt-32 sm:pt-36 lg:pt-40 pb-10 lg:pb-14">
    <div class="max-w-4xl mx-auto px-5 lg:px-8">
      <div>
        <!-- Section Tag -->
        <div class="inline-flex items-center gap-2 mb-3.5 reveal">
          <span class="w-8 h-1 bg-brand rounded-full"></span>
          <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">NEWS &amp; AGGIORNAMENTI</span>
        </div>
        
        <!-- Main Headline -->
        <h1 class="font-display font-black text-ink text-4xl sm:text-5xl lg:text-[56px] leading-[1.03] tracking-tight mb-4 reveal delay-100">
          Notizie dall'officina
        </h1>
        
        <!-- Subtitle -->
        <p class="text-ink text-base sm:text-lg leading-relaxed font-normal reveal delay-200">
          Tutte le novità, i consigli pratici dei nostri meccanici e gli aggiornamenti normativi per mantenere la tua auto sempre sicura ed efficiente.
        </p>
      </div>
    </div>
  </section>

  <!-- News Stacked Paragraph Section (No Boxes) -->
  <main class="pb-20 lg:pb-28">
    <div class="max-w-4xl mx-auto px-5 lg:px-8">
      
      <?php if (empty($allNews)): ?>
        <!-- Empty State -->
        <div class="py-12 text-left">
          <div class="inline-flex items-center gap-2 text-brand text-sm font-bold mb-2">
            <i class="fa-regular fa-newspaper"></i>
            <span>Archivio News</span>
          </div>
          <h3 class="font-display font-black text-2xl text-ink mb-2">Nessuna news pubblicata</h3>
          <p class="text-ink text-base font-normal">Torna a trovarci presto per scoprire i nuovi approfondimenti e consigli tecnici!</p>
        </div>
      <?php else: ?>
        <!-- Clean Vertical Stack of Editorial Paragraphs -->
        <div class="divide-y divide-ink/10">
          <?php 
          foreach ($allNews as $nIdx => $item): 
            $cat = getNewsCategoryMeta($item, $nIdx);
            $numLabel = str_pad((string)($nIdx + 1), 2, '0', STR_PAD_LEFT);
            $articleId = (int)$item['id'];
          ?>
            <article
              id="news-<?php echo $articleId; ?>"
              class="group py-10 sm:py-12 first:pt-4"
            >
              <div class="cursor-pointer" onclick="toggleInlineArticle(<?php echo $articleId; ?>)">
                <!-- Meta Row: Index, Date Pill & Category Tag -->
                <div class="flex flex-wrap items-center gap-3 mb-4">
                  <span class="text-xs font-black text-ink font-display tracking-widest"><?php echo $numLabel; ?></span>
                  <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-neutral-100/80 border border-black/5 text-ink text-xs font-bold font-display">
                    <i class="fa-regular fa-calendar text-brand text-[11px]"></i>
                    <span><?php echo date('d/m/Y', strtotime($item['published_date'])); ?></span>
                  </div>
                  <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-neutral-100/80 border border-black/5 text-[11px] font-black uppercase tracking-wider <?php echo $cat['color']; ?> font-display">
                    <i class="fa-solid <?php echo $cat['icon']; ?> text-[11px]"></i>
                    <span><?php echo $cat['tag']; ?></span>
                  </div>
                </div>

                <!-- Title -->
                <h2 class="font-display font-black text-2xl sm:text-3xl lg:text-[34px] text-ink mb-4 leading-[1.12] tracking-tight group-hover:text-brand transition-colors">
                  <?php echo htmlspecialchars($item['title']); ?>
                </h2>

                <!-- Editorial Paragraph -->
                <p class="text-ink text-base sm:text-[17px] leading-[1.75] font-normal whitespace-pre-line mb-5">
                  <?php echo htmlspecialchars($item['description']); ?>
                </p>

                <!-- Inline Action Link -->
                <button
                  type="button"
                  id="toggle-btn-<?php echo $articleId; ?>"
                  class="inline-flex items-center gap-2 text-sm font-bold text-ink group-hover:text-brand transition-colors cursor-pointer"
                >
                  <span class="toggle-label">Leggi e prenota assistenza</span>
                  <span class="<?php echo $cat['arrow']; ?> toggle-arrow transition-transform duration-200 group-hover:translate-x-1.5">&rarr;</span>
                </button>
              </div>

              <!-- Inline Expanded Section (Same Page, No Popup Box) -->
              <div
                id="inline-panel-<?php echo $articleId; ?>"
                class="grid transition-[grid-template-rows,opacity] duration-300 ease-out grid-rows-[0fr] opacity-0"
              >
                <div class="overflow-hidden">
                  <div class="pt-6 mt-6 border-t border-ink/10 space-y-5">
                    <?php if (!empty($item['image'])): ?>
                      <img
                        src="<?php echo htmlspecialchars($item['image']); ?>"
                        alt="<?php echo htmlspecialchars($item['title']); ?>"
                        class="w-full max-h-[380px] object-cover rounded-2xl"
                        loading="lazy"
                      />
                    <?php endif; ?>

                    <div class="flex flex-wrap items-center gap-4">
                      <button
                        type="button"
                        onclick="openBookingModal('<?php echo htmlspecialchars($item['title'], ENT_QUOTES); ?>')"
                        class="h-12 px-7 rounded-full bg-brand hover:bg-brand-dark text-white font-bold text-sm shadow-lg shadow-brand/20 transition-all hover:scale-105 active:scale-95 inline-flex items-center gap-2 cursor-pointer"
                      >
                        <i class="fa-solid fa-calendar-check text-xs"></i>
                        <span>Prenota per questa assistenza</span>
                      </button>

                      <button
                        type="button"
                        onclick="toggleInlineArticle(<?php echo $articleId; ?>)"
                        class="text-sm font-bold text-ink hover:text-ink transition-colors cursor-pointer"
                      >
                        Mostra meno
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

    </div>
  </main>
</div>

<!-- Home Page CTA & Contact Section -->
<?php require_once __DIR__ . '/includes/cta-section.php'; ?>

<script>
  function toggleInlineArticle(id) {
    const panel = document.getElementById('inline-panel-' + id);
    const btn = document.getElementById('toggle-btn-' + id);
    if (!panel) return;

    const isOpen = panel.classList.contains('grid-rows-[1fr]');
    if (isOpen) {
      panel.classList.remove('grid-rows-[1fr]', 'opacity-100');
      panel.classList.add('grid-rows-[0fr]', 'opacity-0');
      if (btn) {
        const lbl = btn.querySelector('.toggle-label');
        if (lbl) lbl.textContent = 'Leggi e prenota assistenza';
      }
    } else {
      panel.classList.remove('grid-rows-[0fr]', 'opacity-0');
      panel.classList.add('grid-rows-[1fr]', 'opacity-100');
      if (btn) {
        const lbl = btn.querySelector('.toggle-label');
        if (lbl) lbl.textContent = 'Chiudi dettagli';
      }
    }
  }
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
