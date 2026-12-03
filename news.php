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

<!-- News Page Container with Homepage Editorial Background -->
<div class="bg-[#F8F6F2] min-h-screen">

  <!-- Hero Header Section -->
  <section class="pt-32 sm:pt-36 lg:pt-40 pb-12 lg:pb-16 border-b border-black/10">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
      <div class="max-w-3xl">
        <!-- Section Tag Badge -->
        <div class="inline-flex items-center gap-2 mb-3.5 reveal">
          <span class="w-8 h-1 bg-brand rounded-full"></span>
          <span class="text-xs font-extrabold text-brand tracking-[0.2em] uppercase font-display">NEWS & AGGIORNAMENTI</span>
        </div>
        
        <!-- Main Headline -->
        <h1 class="font-display font-black text-ink text-4xl sm:text-5xl lg:text-[56px] leading-[1.05] tracking-tight mb-4 reveal delay-100">
          Notizie dall'officina.
        </h1>
        
        <!-- Subtitle -->
        <p class="text-[#555B66] text-base sm:text-lg leading-relaxed font-normal reveal delay-200">
          Tutte le novità, i consigli pratici dei nostri meccanici e gli aggiornamenti normativi per mantenere la tua auto sempre sicura ed efficiente.
        </p>
      </div>
    </div>
  </section>

  <!-- News Cards Grid Section (Identical UI to Homepage: Imageless Editorial Cards) -->
  <main class="py-14 lg:py-20">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
      
      <?php if (empty($allNews)): ?>
        <!-- Empty State -->
        <div class="bg-[#F0ECE5] p-12 sm:p-16 rounded-[26px] text-center border border-black shadow-[0_0_22px_rgba(0,0,0,0.08)] max-w-lg mx-auto">
          <div class="w-16 h-16 rounded-2xl bg-black/5 flex items-center justify-center mx-auto mb-4 text-brand text-2xl">
            <i class="fa-regular fa-newspaper"></i>
          </div>
          <h3 class="font-display font-black text-2xl text-ink mb-2">Nessuna news pubblicata</h3>
          <p class="text-[#555B66] text-sm font-normal">Torna a trovarci presto per scoprire i nuovi approfondimenti e consigli tecnici!</p>
        </div>
      <?php else: ?>
        <!-- Grid matching homepage layout and aesthetic -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7">
          <?php 
          $newsDelays = ['delay-100', 'delay-200', 'delay-300'];
          foreach ($allNews as $nIdx => $item): 
            $nDelay = $newsDelays[$nIdx % count($newsDelays)];
            $cat = getNewsCategoryMeta($item, $nIdx);
          ?>
            <article
              id="news-<?php echo $item['id']; ?>"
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
                <h2 class="font-display font-black text-xl lg:text-[22px] text-ink mb-3 leading-snug tracking-tight group-hover:text-brand transition-colors">
                  <?php echo htmlspecialchars($item['title']); ?>
                </h2>

                <!-- Description (clean imageless editorial excerpt) -->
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
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

    </div>
  </main>
</div>

<!-- Home Page CTA & Contact Section -->
<?php require_once __DIR__ . '/includes/cta-section.php'; ?>

<!-- News Article Reader Modal -->
<div id="newsModal" class="fixed inset-0 z-[110] bg-black/60 backdrop-blur-md flex items-center justify-center p-4 lg:p-6 hidden animate-fade-in" onclick="closeNewsModal()">
  <div class="bg-[#F0ECE5] max-w-2xl w-full rounded-[28px] overflow-hidden shadow-2xl border border-black relative max-h-[90vh] flex flex-col overscroll-contain" onclick="event.stopPropagation()">
    
    <!-- Close Button -->
    <button type="button" onclick="closeNewsModal()" class="absolute top-4 right-4 w-10 h-10 rounded-full bg-black/10 hover:bg-black/20 text-ink flex items-center justify-center z-30 transition-all hover:scale-105 shadow-sm" aria-label="Chiudi articolo">
      <i class="fa-solid fa-xmark text-lg"></i>
    </button>

    <!-- Scrollable Container -->
    <div class="overflow-y-auto custom-scrollbar p-6 sm:p-9">
      
      <!-- Date Pill -->
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-black/5 text-ink/75 text-xs font-bold font-display mb-4">
        <i class="fa-regular fa-calendar text-brand text-xs"></i>
        <span id="newsModalDate"></span>
      </div>

      <!-- Title -->
      <h2 id="newsModalTitle" class="font-display font-black text-2xl sm:text-3xl text-ink leading-snug tracking-tight mb-5"></h2>

      <!-- Content -->
      <div id="newsModalContent" class="text-[#444850] text-[15px] sm:text-base leading-relaxed space-y-4 font-normal whitespace-pre-line border-t border-black/10 pt-5"></div>

      <!-- Bottom Actions -->
      <div class="mt-8 pt-6 border-t border-black/10 flex flex-col sm:flex-row items-center justify-between gap-4">
        <button type="button" onclick="closeNewsModal(); openBookingModal();" class="w-full sm:w-auto h-12 px-7 rounded-full bg-brand hover:bg-brand-dark text-white font-bold text-sm shadow-lg shadow-brand/20 transition-transform hover:scale-105 flex items-center justify-center gap-2">
          <i class="fa-solid fa-calendar-check text-xs"></i>
          <span>Prenota per questa assistenza</span>
        </button>
        
        <button type="button" onclick="closeNewsModal()" class="w-full sm:w-auto h-12 px-6 rounded-full border border-black/20 hover:bg-black/5 text-ink font-bold text-sm transition-colors">
          Chiudi articolo
        </button>
      </div>
    </div>

  </div>
</div>

<script>
  function openNewsModal(item) {
    if (!item) return;
    document.getElementById('newsModalTitle').textContent = item.title || '';
    
    const formattedDate = item.published_date 
      ? new Date(item.published_date).toLocaleDateString('it-IT', { day: '2-digit', month: 'long', year: 'numeric' }) 
      : '';
    document.getElementById('newsModalDate').textContent = formattedDate;
    document.getElementById('newsModalContent').textContent = item.description || '';

    const modal = document.getElementById('newsModal');
    if (modal) {
      modal.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
      if (window.smoother) window.smoother.paused(true);
    }
  }

  function closeNewsModal() {
    const modal = document.getElementById('newsModal');
    if (modal) {
      modal.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
      if (window.smoother) window.smoother.paused(false);
    }
  }

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      closeNewsModal();
    }
  });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
