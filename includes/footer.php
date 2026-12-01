  <!-- Global Footer (Modern Light Editorial) -->
  <footer class="bg-white text-ink pt-14 pb-10 mt-auto">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
      <div class="grid md:grid-cols-4 gap-10 mb-12">
        
        <!-- Column 1: Brand Info -->
        <div class="md:col-span-2">
          <div class="flex items-center gap-3 mb-5">
            <div class="relative w-[72px] h-[52px] flex items-center justify-center rounded-xl overflow-hidden shadow-md border border-ink/10 bg-black flex-shrink-0">
              <img src="https://i.ibb.co/JFR6RtjJ/PHOTO-2026-05-13-22-59-50.jpg" alt="Logo HK Garage" class="w-full h-full object-contain bg-black">
            </div>
            <div class="leading-tight">
              <div class="font-black text-ink text-[15px] font-display">HK GARAGE</div>
              <div class="text-[10px] font-semibold text-brand tracking-[0.15em]">HARSHIT &amp; KARAN</div>
            </div>
          </div>
          <p class="text-sm text-ink leading-relaxed max-w-sm mb-6 font-normal">
            La tua officina di fiducia a Villa Landri. Meccanica, diagnosi elettronica e passione per l'auto dal 2010.
          </p>
          <div class="flex items-center gap-3">
            <a href="https://instagram.com" target="_blank" rel="noopener" class="w-10 h-10 rounded-2xl bg-neutral-100/80 border border-black/5 hover:bg-brand hover:text-white transition-all hover:-translate-y-0.5 flex items-center justify-center text-ink" aria-label="Instagram">
              <i class="fa-brands fa-instagram text-sm"></i>
            </a>
            <a href="https://facebook.com" target="_blank" rel="noopener" class="w-10 h-10 rounded-2xl bg-neutral-100/80 border border-black/5 hover:bg-brand hover:text-white transition-all hover:-translate-y-0.5 flex items-center justify-center text-ink" aria-label="Facebook">
              <i class="fa-brands fa-facebook-f text-sm"></i>
            </a>
            <a href="https://wa.me/393202819584" target="_blank" rel="noopener" class="w-10 h-10 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 hover:bg-emerald-500 text-emerald-600 hover:text-white transition-all hover:-translate-y-0.5 flex items-center justify-center" aria-label="WhatsApp">
              <i class="fa-brands fa-whatsapp text-base"></i>
            </a>
          </div>
        </div>

        <!-- Column 2: Navigation -->
        <div>
          <div class="text-[11px] font-black tracking-[0.2em] uppercase text-ink mb-4 font-display">NAVIGAZIONE</div>
          <ul class="space-y-2.5 text-sm font-medium">
            <li><a href="/" class="text-ink hover:text-ink transition-colors">Home</a></li>
            <li><a href="/#servizi" class="text-ink hover:text-ink transition-colors">Servizi</a></li>
            <li><a href="/#chi-siamo" class="text-ink hover:text-ink transition-colors">Chi Siamo</a></li>
            <li><a href="/#galleria" class="text-ink hover:text-ink transition-colors">Galleria</a></li>
            <li><a href="/#recensioni" class="text-ink hover:text-ink transition-colors">Recensioni</a></li>
            <li><a href="news.php" class="text-brand font-bold hover:text-brand-dark transition-colors">News</a></li>
            <li><a href="contact.php" class="text-ink hover:text-ink transition-colors">Contatti</a></li>
          </ul>
        </div>

        <!-- Column 3: Contact Info -->
        <div>
          <div class="text-[11px] font-black tracking-[0.2em] uppercase text-ink mb-4 font-display">CONTATTI &amp; ORARI</div>
          <ul class="space-y-2.5 text-sm text-ink font-normal">
            <li><i class="fa-solid fa-phone text-brand mr-2 text-xs"></i> <a href="tel:+393202819584" class="hover:text-ink transition-colors">320 281 9584</a></li>
            <li><i class="fa-solid fa-envelope text-brand mr-2 text-xs"></i> <a href="mailto:hkgarage24@gmail.com" class="hover:text-ink transition-colors">hkgarage24@gmail.com</a></li>
            <li class="leading-relaxed"><i class="fa-solid fa-location-dot text-brand mr-2 text-xs"></i> Via dei Livelli di Sopra, 3A<br>24060 Villa Landri (BG)</li>
            <li class="pt-2 text-xs text-ink"><i class="fa-solid fa-clock text-brand mr-1"></i> Lun - Ven 08:00 - 12:30 / 14:00 - 19:00<br>Sab 08:00 - 12:00 (su appuntamento)</li>
          </ul>
        </div>

      </div>

      <!-- Bottom Credits -->
      <div class="pt-6 flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="text-xs text-ink">
          © <?php echo date('Y'); ?> HK Garage di Harshit &amp; Karan · P.IVA IT01234567890 · Tutti i diritti riservati
        </div>
        <div class="flex items-center gap-4 text-xs text-ink">
          <a href="admin/login.php" class="hover:text-brand transition-colors font-bold"><i class="fa-solid fa-user-lock mr-1"></i> Area Admin</a>
          <span>·</span>
          <a href="privacy.php" class="hover:text-ink transition-colors">Privacy Policy</a>
          <span>·</span>
          <span>Termini di Servizio</span>
        </div>
      </div>
    </div>
  </footer>

    </div><!-- /#smooth-content -->
  </div><!-- /#smooth-wrapper -->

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

    // Reviews JS Ticker — pixel-by-pixel, fully controllable
    (function() {
      const track = document.getElementById('reviewsCarousel');
      const wrapper = document.getElementById('reviewsWrapper');
      const prevBtn = document.getElementById('prevReviewBtn');
      const nextBtn = document.getElementById('nextReviewBtn');
      if (!track || !wrapper) return;

      const SPEED  = 0.6;        // px per frame (auto glide)
      let pos      = 0;          // current translateX (negative = moved left)
      let isHovered = false;

      const getCardW = () => {
        const first = track.querySelector(':scope > div');
        return first ? first.offsetWidth + 24 : 384;
      };

      // Total width of ONE copy of the list (track has 3 copies)
      const getLoopWidth = () => {
        const cards = track.querySelectorAll(':scope > div');
        const third = Math.floor(cards.length / 3);
        let w = 0;
        for (let i = 0; i < third; i++) {
          w += cards[i].offsetWidth + 24;
        }
        return w || (getCardW() * third); // fallback
      };

      // Normalise pos to always stay within [-loopWidth, 0]
      // so there is always content visible, in both directions
      const normalise = () => {
        const loopW = getLoopWidth();
        if (loopW <= 0) return;
        // Gone too far right (prev clicked too many times) → wrap backward
        while (pos > 0) pos -= loopW;
        // Gone too far left (next clicked too many times) → wrap forward
        while (pos <= -loopW) pos += loopW;
      };

      const tick = () => {
        if (!isHovered) {
          pos -= SPEED;
          normalise();
        }
        track.style.transform = `translateX(${pos}px)`;
        requestAnimationFrame(tick);
      };

      requestAnimationFrame(tick);

      // Hover pause
      wrapper.addEventListener('mouseenter', () => isHovered = true);
      wrapper.addEventListener('mouseleave', () => isHovered = false);
      track.addEventListener('mouseenter',   () => isHovered = true);
      track.addEventListener('mouseleave',   () => isHovered = false);

      // Buttons — nudge by one card, then normalise immediately
      if (prevBtn) {
        prevBtn.addEventListener('click', () => {
          pos += getCardW();
          normalise();
        });
      }
      if (nextBtn) {
        nextBtn.addEventListener('click', () => {
          pos -= getCardW();
          normalise();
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
        if (window.smoother) window.smoother.paused(true);
      }
    }

    function closeLightbox() {
      const modal = document.getElementById('lightboxModal');
      if (modal) {
        modal.classList.add('hidden');
        if (window.smoother) window.smoother.paused(false);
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
        if (window.smoother) window.smoother.paused(true);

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
        if (window.smoother) window.smoother.paused(false);
      }
    }
  </script>

  <!-- Global Interactive Booking Modal -->
  <?php require_once __DIR__ . '/booking-modal.php'; ?>

  <!-- Global Privacy & Cache Consent Popup -->
  <?php require_once __DIR__ . '/cookie-banner.php'; ?>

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
          <span class="text-ink font-semibold">Cliente:</span>
          <span id="tyCustomerName" class="font-bold text-ink text-right"></span>
        </div>
        <div class="flex justify-between items-center pb-2 border-b border-black/5">
          <span class="text-ink font-semibold">Email:</span>
          <span id="tyCustomerEmail" class="font-bold text-ink text-right"></span>
        </div>
        <div class="flex justify-between items-center pb-2 border-b border-black/5">
          <span class="text-ink font-semibold">Servizio:</span>
          <span id="tyServiceName" class="font-bold text-brand text-right"></span>
        </div>
        <div class="flex justify-between items-center pb-2 border-b border-black/5">
          <span class="text-ink font-semibold">Data & Orario:</span>
          <span id="tyDateTime" class="font-bold text-ink text-right"></span>
        </div>
        <div class="flex justify-between items-center">
          <span class="text-ink font-semibold">Veicolo:</span>
          <span id="tyVehicle" class="inline-block px-2.5 py-0.5 rounded-md bg-[#18181B] text-white font-mono font-bold text-[11px]"></span>
        </div>
      </div>

      <!-- Notification Helper Box -->
      <div class="bg-white/80 rounded-2xl p-3.5 border border-black/5 text-xs text-ink leading-relaxed mb-5 flex items-start gap-2.5">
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

  <!-- GSAP ScrollSmoother & Scroll-Driven Effects -->
  <script>
    (function() {
      const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const progressBar = document.getElementById('scrollProgress');
      const isHome = window.location.pathname.endsWith('index.php') ||
                     window.location.pathname === '/' ||
                     window.location.pathname.endsWith('/');

      // === 1. GSAP ScrollSmoother ===
      const isTouchOrMobile = window.matchMedia('(max-width: 768px), (pointer: coarse)').matches;
      if (!prefersReducedMotion && typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined' && typeof ScrollSmoother !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger, ScrollSmoother);
        ScrollTrigger.config({ ignoreMobileResize: true });

        const smoother = ScrollSmoother.create({
          wrapper: '#smooth-wrapper',
          content: '#smooth-content',
          smooth: isTouchOrMobile ? 0 : 2.2,
          effects: !isTouchOrMobile,
          smoothTouch: false,
          normalizeScroll: !isTouchOrMobile,
          onUpdate: (self) => {
            if (progressBar) {
              progressBar.style.width = (self.progress * 100) + '%';
            }
            window.dispatchEvent(new CustomEvent('hk:scroll'));
          }
        });

        // GSAP ScrollTrigger animations across ALL sections (never collide with [data-lag] or [data-speed] wrappers)
        gsap.utils.toArray('section:not(#home) h2, section:not(#home) h3').forEach((el) => {
          gsap.from(el, {
            y: 36,
            duration: 0.85,
            ease: 'power3.out',
            clearProps: 'transform',
            scrollTrigger: {
              trigger: el,
              start: 'top 90%',
              once: true
            }
          });
        });

        gsap.utils.toArray('#servizi .macos-glass-card, #news .macos-glass-card, #contatti .macos-glass-card, #galleria button').forEach((card, i) => {
          gsap.from(card, {
            y: 40,
            scale: 0.96,
            duration: 0.8,
            delay: (i % 3) * 0.08,
            ease: 'power3.out',
            clearProps: 'transform',
            scrollTrigger: {
              trigger: card,
              start: 'top 92%',
              once: true
            }
          });
        });

        gsap.utils.toArray('#chi-siamo li').forEach((item, i) => {
          gsap.from(item, {
            y: 24,
            duration: 0.7,
            delay: (i % 4) * 0.06,
            ease: 'power3.out',
            clearProps: 'transform',
            scrollTrigger: {
              trigger: item,
              start: 'top 92%',
              once: true
            }
          });
        });

        window.addEventListener('load', () => {
          ScrollTrigger.refresh();
        });

        window.smoother = smoother;

        // Wire up all anchor and homepage-section links for ScrollSmoother
        if (isHome) {
          document.querySelectorAll('a[href^="#"], a[href^="/#"]').forEach(link => {
            link.addEventListener('click', (e) => {
              const hash = link.getAttribute('href').replace(/^\/#/, '#');
              if (hash.length > 1) {
                const target = document.querySelector(hash);
                if (target) {
                  e.preventDefault();
                  smoother.scrollTo(target, true, 'top 90px');
                }
              }
            });
          });
        }

        // Smooth scroll to hash on initial page load if present
        if (window.location.hash) {
          const initialTarget = document.querySelector(window.location.hash);
          if (initialTarget) {
            setTimeout(() => {
              smoother.scrollTo(initialTarget, true, 'top 90px');
            }, 350);
          }
        }
      } else if (progressBar) {
        window.addEventListener('scroll', () => {
          const docH = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
          progressBar.style.width = ((window.scrollY / docH) * 100) + '%';
        }, { passive: true });
      }

      // === 2. Scroll-Fade Observer ===
      const scrollFadeEls = document.querySelectorAll('.scroll-fade');
      if (scrollFadeEls.length > 0) {
        const fadeObserver = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              entry.target.classList.add('in-view');
            } else {
              entry.target.classList.remove('in-view');
            }
          });
        }, {
          threshold: 0.10,
          rootMargin: '0px 0px -40px 0px'
        });

        scrollFadeEls.forEach(el => fadeObserver.observe(el));
      }

      // === 3. Nav link smooth scroll for mobile drawer ===
      document.querySelectorAll('#navMobile a[href^="#"]').forEach(link => {
        link.addEventListener('click', () => {
          const navMobile = document.getElementById('navMobile');
          if (navMobile) navMobile.classList.add('hidden');
        });
      });

      // === 4. Header transparency preserved on scroll ===
      const mainHeader = document.getElementById('mainHeader');
      if (mainHeader) {
        mainHeader.style.backgroundColor = 'transparent';
        mainHeader.style.boxShadow = 'none';
      }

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
