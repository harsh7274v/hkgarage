  <!-- Global Footer -->
  <footer data-testid="main-industrial-footer" class="bg-[#0A0D11] text-paper mt-auto">
    <div class="overflow-hidden border-b border-paper/10">
      <p aria-hidden="true" class="outline-text font-display font-black uppercase leading-[0.8] text-[19vw] whitespace-nowrap text-center select-none translate-y-[0.12em]">
        HK Garage
      </p>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 grid md:grid-cols-3 gap-12">
      <!-- Column 1: Brand Info -->
      <div>
        <div class="flex items-center gap-3 mb-5">
          <div class="relative w-14 h-12 flex items-center justify-center rounded-xl overflow-hidden shadow-sm border border-paper/15 bg-black flex-shrink-0">
            <img src="https://i.ibb.co/JFR6RtjJ/PHOTO-2026-05-13-22-59-50.jpg" alt="Logo HK Garage" class="w-full h-full object-contain bg-black">
          </div>
          <div class="leading-tight">
            <div class="font-black text-paper text-[15px] font-display">HK GARAGE</div>
            <div class="text-[10px] font-semibold text-orange tracking-[0.15em]">di HARSHIT &amp; KARAN</div>
          </div>
        </div>
        <p class="mt-6 text-sm leading-relaxed text-paper/60 max-w-xs">
          La tua officina di fiducia a Villa Landri. Meccanica, diagnosi elettronica e passione per l'auto dal 2010.
        </p>
        <div class="flex items-center gap-3 mt-6">
          <a href="https://instagram.com" target="_blank" rel="noopener" class="w-10 h-10 bg-paper/5 border border-paper/10 hover:bg-orange hover:border-orange transition-colors flex items-center justify-center text-paper/70 hover:text-white" aria-label="Instagram">
            <i class="fa-brands fa-instagram text-sm"></i>
          </a>
          <a href="https://facebook.com" target="_blank" rel="noopener" class="w-10 h-10 bg-paper/5 border border-paper/10 hover:bg-orange hover:border-orange transition-colors flex items-center justify-center text-paper/70 hover:text-white" aria-label="Facebook">
            <i class="fa-brands fa-facebook-f text-sm"></i>
          </a>
          <a href="https://wa.me/393202819584" target="_blank" rel="noopener" class="w-10 h-10 bg-emerald-500/15 hover:bg-emerald-500 border border-emerald-500/30 text-emerald-400 hover:text-white transition-all flex items-center justify-center" aria-label="WhatsApp">
            <i class="fa-brands fa-whatsapp text-base"></i>
          </a>
        </div>
      </div>

      <!-- Column 2: Navigation -->
      <div>
        <p class="mono-label text-[10px] text-orange mb-5">Navigazione</p>
        <ul class="space-y-3 text-sm">
          <li><a href="/" class="text-paper/75 hover:text-orange transition-colors">Home</a></li>
          <li><a href="/#servizi" class="text-paper/75 hover:text-orange transition-colors">Servizi</a></li>
          <li><a href="/#chi-siamo" class="text-paper/75 hover:text-orange transition-colors">Chi Siamo</a></li>
          <li><a href="/#galleria" class="text-paper/75 hover:text-orange transition-colors">Galleria</a></li>
          <li><a href="/#recensioni" class="text-paper/75 hover:text-orange transition-colors">Recensioni</a></li>
          <li><a href="news.php" class="text-orange font-bold hover:underline">News</a></li>
          <li><a href="contact.php" class="text-paper/75 hover:text-orange transition-colors">Contatti</a></li>
        </ul>
      </div>

      <!-- Column 3: Contact Info -->
      <div>
        <p class="mono-label text-[10px] text-orange mb-5">Contatti &amp; orari</p>
        <ul class="space-y-3 text-sm text-paper/75">
          <li><a href="tel:+393202819584" class="hover:text-orange transition-colors">320 281 9584</a></li>
          <li><a href="mailto:hkgarage24@gmail.com" class="hover:text-orange transition-colors">hkgarage24@gmail.com</a></li>
          <li>Via dei Livelli di Sopra, 3A · 24060 Villa Landri (BG)</li>
          <li>
            Lun – Ven 08:00 – 12:30 / 14:00 – 19:00<br />
            Sab 08:00 – 12:00 (su appuntamento)
          </li>
        </ul>
      </div>
    </div>

    <div class="border-t border-paper/10">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="mono-label text-[9px] text-paper/50">
          © <?php echo date('Y'); ?> HK Garage di Harshit &amp; Karan · P.IVA IT01234567890 · Tutti i diritti riservati
        </p>
        <div class="flex items-center gap-5">
          <a href="admin/login.php" class="mono-label text-[9px] text-paper/50 hover:text-orange transition-colors">
            Area Admin
          </a>
          <span class="mono-label text-[9px] text-paper/50">Privacy Policy</span>
          <span class="mono-label text-[9px] text-paper/50">Termini di Servizio</span>
        </div>
      </div>
    </div>
  </footer>
  </main><!-- /#page-wrapper -->

  <!-- JavaScript Interactivity -->
  <script>
    // 1. Mobile Menu Drawer Toggle
    const menuToggle = document.getElementById('menuToggle');
    const navMobile = document.getElementById('navMobile');
    const menuIcon = document.getElementById('menuIcon');

    if (menuToggle && navMobile) {
      menuToggle.addEventListener('click', () => {
        const isOpen = !navMobile.classList.contains('hidden');
        if (isOpen) {
          navMobile.classList.add('hidden');
          menuIcon.className = 'fa-solid fa-bars text-xl';
        } else {
          navMobile.classList.remove('hidden');
          menuIcon.className = 'fa-solid fa-xmark text-xl';
        }
      });

      navMobile.querySelectorAll('a, button').forEach(el => {
        el.addEventListener('click', () => {
          navMobile.classList.add('hidden');
          menuIcon.className = 'fa-solid fa-bars text-xl';
        });
      });
    }

    // Header Scroll Enhancement (keeps navbar background transparent)
    const mainHeader = document.getElementById('mainHeader');
    if (mainHeader && mainHeader.dataset.darkHeader) {
      window.addEventListener('scroll', () => {
        if (window.scrollY > 20) {
          mainHeader.classList.add('bg-[#070708]/75', 'backdrop-blur-xl');
          mainHeader.classList.remove('bg-transparent');
        } else {
          mainHeader.classList.add('bg-transparent');
          mainHeader.classList.remove('bg-[#070708]/75', 'backdrop-blur-xl');
        }
      });
    }

    // Reviews JS Ticker — smooth GPU-accelerated glide + eased arrow carousel
    (function() {
      const track = document.getElementById('reviewsCarousel');
      const wrapper = document.getElementById('reviewsWrapper');
      const prevBtn = document.getElementById('prevReviewBtn');
      const nextBtn = document.getElementById('nextReviewBtn');
      if (!track || !wrapper) return;

      const SPEED = 0.6;         // px per frame (auto glide)
      let pos = 0;               // current translateX (negative = moved left)
      let pendingSlide = 0;      // remaining px for smooth arrow click slide
      let isHovered = false;

      const getCardW = () => {
        const first = track.querySelector(':scope > *');
        return first ? first.offsetWidth + 24 : 384;
      };

      // Total width of ONE copy of the list (track has 3 copies)
      const getLoopWidth = () => {
        const cards = track.querySelectorAll(':scope > *');
        const third = Math.floor(cards.length / 3);
        let w = 0;
        for (let i = 0; i < third; i++) {
          w += cards[i].offsetWidth + 24;
        }
        return w || (getCardW() * third);
      };

      // Normalise pos to always stay within [-loopWidth, 0]
      const normalise = () => {
        const loopW = getLoopWidth();
        if (loopW <= 0) return;
        while (pos > 0) pos -= loopW;
        while (pos <= -loopW) pos += loopW;
      };

      const tick = () => {
        if (Math.abs(pendingSlide) > 0.5) {
          const step = pendingSlide * 0.16;
          pos += step;
          pendingSlide -= step;
          normalise();
        } else {
          if (pendingSlide !== 0) {
            pos += pendingSlide;
            pendingSlide = 0;
            normalise();
          }
          if (!isHovered) {
            pos -= SPEED;
            normalise();
          }
        }
        track.style.transform = `translate3d(${pos}px, 0, 0)`;
        requestAnimationFrame(tick);
      };

      requestAnimationFrame(tick);

      // Hover pause
      wrapper.addEventListener('mouseenter', () => isHovered = true);
      wrapper.addEventListener('mouseleave', () => isHovered = false);
      track.addEventListener('mouseenter',   () => isHovered = true);
      track.addEventListener('mouseleave',   () => isHovered = false);

      // Buttons — smooth eased carousel slide by one card
      if (prevBtn) {
        prevBtn.addEventListener('click', () => {
          pendingSlide += getCardW();
        });
      }
      if (nextBtn) {
        nextBtn.addEventListener('click', () => {
          pendingSlide -= getCardW();
        });
      }
    })();

    // 2. Lightbox Gallery Modal
    function openLightbox(url, title) {
      const modal = document.getElementById('lightboxModal');
      const img = document.getElementById('lightboxImg');
      const caption = document.getElementById('lightboxCaption');
      if (modal && img) {
        img.src = url;
        if (caption) caption.textContent = title || '';
        modal.classList.remove('hidden');
      }
    }

    function closeLightbox() {
      const modal = document.getElementById('lightboxModal');
      if (modal) {
        modal.classList.add('hidden');
      }
    }

    // 3. Interactive Booking Modal Logic
    let flatpickrInstance = null;

    function openBookingModal(preselectedService) {
      const modal = document.getElementById('bookingModal');
      if (modal) {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        document.documentElement.classList.add('overflow-hidden');

        if (preselectedService) {
          const select = document.getElementById('modalServiceSelect');
          if (select) {
            for (let i = 0; i < select.options.length; i++) {
              if (select.options[i].text.toLowerCase().includes(preselectedService.toLowerCase())) {
                select.selectedIndex = i;
                break;
              }
            }
          }
        }
      } else {
        const serviceParam = preselectedService ? `&service=${encodeURIComponent(preselectedService)}` : '';
        window.location.href = `index.php?booking=open${serviceParam}#booking`;
      }
    }

    function closeBookingModal() {
      const modal = document.getElementById('bookingModal');
      if (modal) {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        document.documentElement.classList.remove('overflow-hidden');
      }
    }
  </script>

  <!-- Global Interactive Booking Modal -->
  <?php require_once __DIR__ . '/booking-modal.php'; ?>

  <!-- Admin-Themed Instant Thank You Confirmation Modal -->
  <div id="thankYouModal" class="fixed inset-0 z-[130] bg-black/65 backdrop-blur-md flex items-center justify-center p-4 lg:p-6 hidden animate-fade-in" onclick="closeThankYouModal()">
    <div class="bg-[#ECECEC] max-w-md w-full rounded-[28px] overflow-hidden shadow-2xl border border-black/10 relative text-ink font-sans p-5 sm:p-6" onclick="event.stopPropagation()">
      
      <!-- Obsidian Hero Banner Header -->
      <div class="bg-[#18181B] text-white p-5 rounded-2xl relative overflow-hidden shadow-md mb-4">
        <div class="flex items-center justify-between mb-3">
          <div class="w-10 h-10 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xl font-bold border border-emerald-500/30">
            <i class="fa-solid fa-circle-check"></i>
          </div>
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-white text-[11px] font-bold font-display uppercase tracking-wider">
            <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
            In Attesa (Pending)
          </span>
        </div>
        <h3 class="font-display font-black text-xl text-white leading-tight">
          Richiesta di Prenotazione Inviata!
        </h3>
        <p class="text-xs text-white/70 mt-1">
          Grazie per aver prenotato con <strong class="text-white">HK Garage</strong>
        </p>
      </div>

      <!-- Booking Details Card (Floating White Card) -->
      <div class="bg-white rounded-2xl p-4 border border-black/5 shadow-sm space-y-2.5 mb-4 text-xs font-medium text-ink">
        <div class="flex justify-between items-center pb-2 border-b border-black/5">
          <span class="text-ink/60 font-semibold">Cliente:</span>
          <span id="tyCustomerName" class="font-bold text-ink text-right"></span>
        </div>
        <div class="flex justify-between items-center pb-2 border-b border-black/5">
          <span class="text-ink/60 font-semibold">Email:</span>
          <span id="tyCustomerEmail" class="font-bold text-ink text-right"></span>
        </div>
        <div class="flex justify-between items-center pb-2 border-b border-black/5">
          <span class="text-ink/60 font-semibold">Servizio:</span>
          <span id="tyServiceName" class="font-bold text-brand text-right"></span>
        </div>
        <div class="flex justify-between items-center pb-2 border-b border-black/5">
          <span class="text-ink/60 font-semibold">Data & Orario:</span>
          <span id="tyDateTime" class="font-bold text-ink text-right"></span>
        </div>
        <div class="flex justify-between items-center">
          <span class="text-ink/60 font-semibold">Veicolo:</span>
          <span id="tyVehicle" class="inline-block px-2.5 py-0.5 rounded-md bg-[#18181B] text-white font-mono font-bold text-[11px]"></span>
        </div>
      </div>

      <!-- Notification Helper Box -->
      <div class="bg-white/80 rounded-2xl p-3.5 border border-black/5 text-xs text-ink/70 leading-relaxed mb-5 flex items-start gap-2.5">
        <i class="fa-solid fa-envelope-circle-check text-brand text-base flex-shrink-0 mt-0.5"></i>
        <div>
          Riceverai a breve un'email di conferma definitiva dal nostro team all'indirizzo indicato.
        </div>
      </div>

      <!-- Action Button -->
      <button type="button" onclick="closeThankYouModal()" class="w-full h-12 bg-[#18181B] hover:bg-black text-white font-bold rounded-full text-sm shadow-md transition-all hover:scale-[1.01] active:scale-[0.99] flex items-center justify-center gap-2 font-display uppercase tracking-wider">
        <span>Perfetto, Grazie!</span>
        <i class="fa-solid fa-arrow-right text-xs"></i>
      </button>

    </div>
  </div>

  <script>
    function showThankYouModal(details) {
      const nameElem = document.getElementById('tyCustomerName');
      const emailElem = document.getElementById('tyCustomerEmail');
      const serviceElem = document.getElementById('tyServiceName');
      const dtElem = document.getElementById('tyDateTime');
      const vehicleElem = document.getElementById('tyVehicle');

      if (nameElem) nameElem.textContent = details.customerName || '';
      if (emailElem) emailElem.textContent = details.customerEmail || '';
      if (serviceElem) serviceElem.textContent = details.serviceName || '';
      if (dtElem) dtElem.textContent = (details.date || '') + ' @ ' + (details.time || '');
      if (vehicleElem) vehicleElem.textContent = details.vehicle || '';

      const modal = document.getElementById('thankYouModal');
      if (modal) {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
      }
    }

    function closeThankYouModal() {
      const modal = document.getElementById('thankYouModal');
      if (modal) {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
      }
      if (window.location.pathname.includes('booking.php')) {
        window.location.href = 'index.php';
      }
    }
  </script>

  <script>
    // ── 5-Minute Cookie & LocalStorage Slot Availability Cache ───────────────
    const SLOTS_CACHE_TTL_MS = 5 * 60 * 1000; // 5 Minutes (300,000 ms)

    function setSlotsCacheCookie(dateStr, data) {
      const cachePayload = {
        timestamp: Date.now(),
        data: data
      };
      const jsonStr = JSON.stringify(cachePayload);
      const cookieName = `hk_slots_${dateStr}`;
      const maxAgeSeconds = 300; // 5 minutes
      document.cookie = `${cookieName}=${encodeURIComponent(jsonStr)}; path=/; max-age=${maxAgeSeconds}; SameSite=Lax`;
      try {
        localStorage.setItem(cookieName, jsonStr);
      } catch (e) {}
    }

    function getSlotsCacheCookie(dateStr) {
      const cookieName = `hk_slots_${dateStr}`;
      
      const nameEQ = cookieName + "=";
      const ca = document.cookie.split(';');
      for (let i = 0; i < ca.length; i++) {
        let c = ca[i].trim();
        if (c.indexOf(nameEQ) === 0) {
          try {
            const payload = JSON.parse(decodeURIComponent(c.substring(nameEQ.length)));
            if (payload && payload.timestamp && (Date.now() - payload.timestamp < SLOTS_CACHE_TTL_MS)) {
              return payload.data;
            }
          } catch (e) {}
        }
      }

      try {
        const localData = localStorage.getItem(cookieName);
        if (localData) {
          const payload = JSON.parse(localData);
          if (payload && payload.timestamp && (Date.now() - payload.timestamp < SLOTS_CACHE_TTL_MS)) {
            return payload.data;
          } else {
            localStorage.removeItem(cookieName);
          }
        }
      } catch (e) {}

      return null;
    }

    function clearSlotsCacheCookie(dateStr) {
      if (!dateStr) return;
      const cookieName = `hk_slots_${dateStr}`;
      document.cookie = `${cookieName}=; path=/; max-age=0`;
      try {
        localStorage.removeItem(cookieName);
      } catch (e) {}
    }

    document.addEventListener('DOMContentLoaded', () => {
      // Initialize Flatpickr datepicker
      const dateInput = document.getElementById('modalBookingDate');
      const timeSelect = document.getElementById('modalBookingTime');
      const serviceSelect = document.getElementById('modalServiceSelect');

      if (dateInput) {
        flatpickrInstance = flatpickr(dateInput, {
          locale: 'it',
          minDate: 'today',
          dateFormat: 'Y-m-d',
          disable: [
            function(date) {
              return (date.getDay() === 0);
            }
          ],
          onChange: function(selectedDates, dateStr) {
            fetchSlotsForDate(dateStr);
          }
        });
      }

      function renderSlotsToSelect(data) {
        if (!timeSelect) return;
        timeSelect.innerHTML = '';
        if (!data.success || data.is_closed) {
          timeSelect.innerHTML = '<option value="">Officina chiusa in questa data</option>';
          return;
        }

        const available = data.slots.filter(s => s.available);
        if (available.length === 0) {
          timeSelect.innerHTML = '<option value="">Nessun orario disponibile per la data</option>';
          return;
        }

        timeSelect.innerHTML = '<option value="">Seleziona orario</option>';
        available.forEach(slot => {
          const opt = document.createElement('option');
          opt.value = slot.time;
          opt.textContent = slot.time;
          timeSelect.appendChild(opt);
        });
      }

      function fetchSlotsForDate(dateStr, forceBypassCache = false) {
        if (!timeSelect || !dateStr) return;
        timeSelect.innerHTML = '<option value="">Caricamento orari...</option>';
        const serviceId = serviceSelect ? serviceSelect.value : 1;

        if (!forceBypassCache) {
          const cachedData = getSlotsCacheCookie(dateStr);
          if (cachedData) {
            renderSlotsToSelect(cachedData);
            return;
          }
        }

        fetch(`api/get-slots.php?date=${dateStr}&service_id=${serviceId}`)
          .then(res => res.json())
          .then(data => {
            if (data && data.success && !data.is_closed) {
              setSlotsCacheCookie(dateStr, data);
            }
            renderSlotsToSelect(data);
          })
          .catch(err => {
            console.error('Error fetching slots:', err);
            timeSelect.innerHTML = '<option value="">Errore caricamento orari</option>';
          });
      }

      const otherGroup = document.getElementById('modalOtherServiceGroup');
      const customInput = document.getElementById('modalCustomService');

      if (serviceSelect) {
        serviceSelect.addEventListener('change', () => {
          if (serviceSelect.value === 'other') {
            if (otherGroup) otherGroup.classList.remove('hidden');
            if (customInput) customInput.required = true;
          } else {
            if (otherGroup) otherGroup.classList.add('hidden');
            if (customInput) {
              customInput.required = false;
              customInput.value = '';
            }
          }

          if (dateInput && dateInput.value) {
            fetchSlotsForDate(dateInput.value);
          }
        });
      }

      // Handle Modal AJAX Booking Submission (INSTANT NON-BLOCKING OPTIMISTIC CONFIRMATION)
      const form = document.getElementById('modalBookingForm');
      if (form) {
        form.addEventListener('submit', function(e) {
          e.preventDefault();

          const formData = new FormData(form);
          const bookedDate = formData.get('booking_date');
          const serviceSelectElem = document.getElementById('modalServiceSelect');
          const customServiceVal = formData.get('custom_service');

          let selectedServiceName = '';
          if (serviceSelectElem && serviceSelectElem.value === 'other' && customServiceVal) {
            selectedServiceName = 'Altro: ' + customServiceVal;
          } else if (serviceSelectElem && serviceSelectElem.selectedIndex >= 0) {
            selectedServiceName = serviceSelectElem.options[serviceSelectElem.selectedIndex].text;
          }

          const customerDetails = {
            customerName: formData.get('customer_name'),
            customerEmail: formData.get('email'),
            serviceName: selectedServiceName,
            date: formData.get('booking_date'),
            time: formData.get('booking_time'),
            vehicle: (formData.get('vehicle_brand') || '') + ' ' + (formData.get('vehicle_model') || '') + ' (' + (formData.get('vehicle_registration') || '').toUpperCase() + ')'
          };

          // 1. INSTANTLY close booking modal & show admin-themed thank you modal (Zero latency!)
          closeBookingModal();
          showThankYouModal(customerDetails);
          form.reset();

          // 2. Perform backend DB save & PHPMailer emails asynchronously in the background
          fetch('api/book-appointment.php', {
            method: 'POST',
            body: formData
          })
          .then(res => res.json())
          .then(data => {
            if (data && data.success) {
              clearSlotsCacheCookie(bookedDate);
            }
          })
          .catch(err => {
            console.error('Background booking submission error:', err);
          });
        });
      }

      // Intersection Observer for Smooth Scroll Reveal Animations (Re-triggers every time on scroll)
      const revealElements = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale, .reveal-envelope');
      if (revealElements.length > 0) {
        const revealObserver = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              entry.target.classList.add('active');
            } else {
              // Reset so animation replays every time section is re-entered
              entry.target.classList.remove('active');
            }
          });
        }, {
          threshold: 0.08,
          rootMargin: '0px 0px -30px 0px'
        });

        revealElements.forEach(el => revealObserver.observe(el));
      }

      // Dynamic Animated Number Counters (Chi Siamo stats)
      const statCounters = document.querySelectorAll('.stat-counter');
      if (statCounters.length > 0) {
        const activeAnimations = new Map();

        function animateCounter(el) {
          const target = parseFloat(el.getAttribute('data-target')) || 0;
          const suffix = el.getAttribute('data-suffix') || '';
          const decimals = parseInt(el.getAttribute('data-decimals'), 10) || 0;
          const duration = 1600; // 1.6s smooth dynamic increase
          const startTime = performance.now();

          if (activeAnimations.has(el)) {
            cancelAnimationFrame(activeAnimations.get(el));
          }

          function step(now) {
            const elapsed = now - startTime;
            const progress = Math.min(elapsed / duration, 1);
            // Ease-out cubic: smooth progression with gentle deceleration
            const ease = 1 - Math.pow(1 - progress, 3);
            const currentVal = target * ease;

            if (decimals > 0) {
              el.textContent = currentVal.toFixed(decimals) + suffix;
            } else {
              el.textContent = Math.round(currentVal) + suffix;
            }

            if (progress < 1) {
              const reqId = requestAnimationFrame(step);
              activeAnimations.set(el, reqId);
            } else {
              if (decimals > 0) {
                el.textContent = target.toFixed(decimals) + suffix;
              } else {
                el.textContent = Math.round(target) + suffix;
              }
              activeAnimations.delete(el);
            }
          }

          const reqId = requestAnimationFrame(step);
          activeAnimations.set(el, reqId);
        }

        function resetCounter(el) {
          if (activeAnimations.has(el)) {
            cancelAnimationFrame(activeAnimations.get(el));
            activeAnimations.delete(el);
          }
          const suffix = el.getAttribute('data-suffix') || '';
          const decimals = parseInt(el.getAttribute('data-decimals'), 10) || 0;
          el.textContent = (0).toFixed(decimals) + suffix;
        }

        // Initialize counters to 0
        statCounters.forEach(resetCounter);

        const counterObserver = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              animateCounter(entry.target);
            } else {
              // Reset so numbers increase dynamically whenever scrolled into view
              resetCounter(entry.target);
            }
          });
        }, {
          threshold: 0.12,
          rootMargin: '0px 0px -20px 0px'
        });

        statCounters.forEach(el => counterObserver.observe(el));
      }
    });
  </script>

  <!-- Native Smooth Scroll + EASE Reveal Engine (from Provided Code) -->
  <script>
    (function() {
      const progressBar = document.getElementById('scrollProgress');
      const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      // === 1. Clean scrollToId with fixed header offset ===
      window.scrollToId = function(href) {
        if (!href) return;
        const hash = href.replace(/^\/#/, '#');
        if (hash.length <= 1) return;
        const target = document.querySelector(hash);
        if (target) {
          const top = target.getBoundingClientRect().top + window.scrollY - 80;
          window.scrollTo({ top: Math.max(0, top), behavior: prefersReducedMotion ? 'auto' : 'smooth' });
        }
      };

      const isHome = window.location.pathname.endsWith('index.php') ||
                     window.location.pathname === '/' ||
                     window.location.pathname.endsWith('/');

      if (isHome) {
        document.querySelectorAll('a[href^="#"], a[href^="/#"]').forEach(link => {
          link.addEventListener('click', (e) => {
            const href = link.getAttribute('href');
            const hash = href ? href.replace(/^\/#/, '#') : '';
            if (hash.length > 1 && document.querySelector(hash)) {
              e.preventDefault();
              window.scrollToId(hash);
            }
          });
        });
      }

      if (window.location.hash) {
        setTimeout(() => window.scrollToId(window.location.hash), 120);
      }

      // === 2. Passive Scroll Progress Bar ===
      if (progressBar) {
        const updateProgress = () => {
          const max = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
          const pct = Math.min(100, Math.max(0, (window.scrollY / max) * 100));
          progressBar.style.width = pct.toFixed(2) + '%';
        };
        window.addEventListener('scroll', updateProgress, { passive: true });
        updateProgress();
      }

      // === 3. Provided EASE Reveal Observer (opacity 0->1, y 24->0, cubic-bezier(0.22,1,0.36,1)) ===
      const revealTargets = Array.from(
        document.querySelectorAll('section:not(#home) h2, section:not(#home) .hk-reveal, section:not(#home) article, section:not(#home) figure')
      ).filter((el) => !el.closest('.hk-col'));
      if (!prefersReducedMotion && revealTargets.length > 0 && 'IntersectionObserver' in window) {
        revealTargets.forEach((el) => el.classList.add('hk-reveal'));
        const revealObserver = new IntersectionObserver((entries, obs) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-visible');
              obs.unobserve(entry.target);
            }
          });
        }, {
          threshold: 0.08,
          rootMargin: '0px 0px -40px 0px'
        });
        revealTargets.forEach((el) => revealObserver.observe(el));
      }

      // === 4. Close mobile drawer on anchor click ===
      document.querySelectorAll('#navMobile a[href^="#"], #navMobile a[href^="/#"]').forEach(link => {
        link.addEventListener('click', () => {
          const navMobile = document.getElementById('navMobile');
          if (navMobile) navMobile.classList.add('hidden');
        });
      });

      // === 5. Auto-open booking modal if requested from URL parameter or hash ===
      const urlParams = new URLSearchParams(window.location.search);
      const shouldOpenBooking = urlParams.get('booking') === 'open' || 
                                urlParams.get('booking') === 'true' || 
                                urlParams.get('open_booking') === '1' ||
                                window.location.hash === '#booking' ||
                                window.location.hash === '#prenota';
      if (shouldOpenBooking) {
        const service = urlParams.get('service');
        setTimeout(() => {
          openBookingModal(service);
        }, 350);
      }
    })();
  </script>
</body>
</html>
