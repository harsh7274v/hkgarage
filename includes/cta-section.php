<!-- =========================================================
     8. CONTACT & BOOKING SECTION (07 / CONTATTI)
     ========================================================= -->
<section id="contatti" data-testid="contact-booking-section" class="scroll-mt-20 bg-ink text-paper bg-blueprint-dark py-20 sm:py-28 lg:py-32">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-14 lg:gap-20 items-start">
    <div>
      <div class="mb-12">
        <div class="mb-4 flex items-center gap-4">
          <span class="mono-label text-[11px] text-orange">07 / Contatti</span>
          <span class="h-px flex-1 bg-paper/15"></span>
        </div>
        <h2 class="font-display font-extrabold uppercase tracking-tight leading-[0.95] text-4xl sm:text-5xl lg:text-6xl text-paper">
          Prenota il tuo<br />intervento oggi
        </h2>
        <p class="mt-4 text-sm sm:text-base text-paper/70 max-w-md">
          Preventivo gratuito, garanzia 12 mesi. Ti ricontattiamo entro 24 ore per confermare l'appuntamento.
        </p>
      </div>

      <div class="grid sm:grid-cols-2 gap-x-8 gap-y-10">
        <div>
          <p class="mono-label text-[10px] text-orange mb-3">Indirizzo</p>
          <p class="text-sm leading-relaxed text-paper/85">
            Via dei Livelli di Sopra, 3A<br />24060 Villa Landri (BG)
          </p>
        </div>

        <div>
          <p class="mono-label text-[10px] text-orange mb-3">Telefono &amp; WhatsApp</p>
          <a href="tel:+393202819584" data-testid="contact-phone-link" class="font-display font-extrabold text-2xl block hover:text-orange transition-colors">
            320 281 9584
          </a>
          <a
            href="https://wa.me/393202819584"
            target="_blank"
            rel="noopener noreferrer"
            data-testid="booking-direct-whatsapp-button"
            class="mt-3 inline-flex items-center gap-2 border border-online text-online hover:bg-online hover:text-white px-4 py-2.5 text-xs font-bold uppercase tracking-widest transition-colors"
          >
            <i class="fa-brands fa-whatsapp text-sm"></i>
            Chat su WhatsApp
          </a>
        </div>

        <div>
          <p class="mono-label text-[10px] text-orange mb-3">Email</p>
          <a href="mailto:hkgarage24@gmail.com" class="text-sm text-paper/85 hover:text-orange transition-colors break-all">
            hkgarage24@gmail.com
          </a>
        </div>

        <div data-testid="contact-operating-hours-card">
          <p class="mono-label text-[10px] text-orange mb-3">Orari apertura</p>
          <p class="text-sm leading-relaxed text-paper/85">
            Lun – Ven: 08:00 – 12:30 / 14:00 – 19:00<br />
            Sabato: 08:00 – 12:00 (su appuntamento)<br />
            Domenica: Chiuso
          </p>
        </div>
      </div>
    </div>

    <div class="relative bg-paper text-ink p-6 sm:p-10">
      <span class="absolute top-0 right-0 w-14 h-14 border-b border-l border-orange pointer-events-none"></span>
      <form
        id="quickContactBookingForm"
        onsubmit="event.preventDefault(); const svc = document.getElementById('bk-service').value; openBookingModal(svc);"
        class="space-y-5"
      >
        <p class="mono-label text-[10px] text-orange">Richiesta di prenotazione · Risposta entro 24h</p>
        <div class="grid sm:grid-cols-2 gap-5">
          <div>
            <label for="bk-name" class="mono-label text-[9px] text-inkmut block mb-2">Nome *</label>
            <input id="bk-name" required minlength="2" class="w-full h-12 border border-ink/25 bg-white px-4 text-sm font-semibold text-ink placeholder:text-inkmut/70 placeholder:font-normal focus:outline-none focus:border-orange transition-colors" placeholder="Il tuo nome" />
          </div>
          <div>
            <label for="bk-phone" class="mono-label text-[9px] text-inkmut block mb-2">Telefono *</label>
            <input id="bk-phone" required minlength="6" class="w-full h-12 border border-ink/25 bg-white px-4 text-sm font-semibold text-ink placeholder:text-inkmut/70 placeholder:font-normal focus:outline-none focus:border-orange transition-colors" placeholder="Es. 320 123 4567" />
          </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-5">
          <div>
            <label for="bk-vehicle" class="mono-label text-[9px] text-inkmut block mb-2">Marca e modello</label>
            <input id="bk-vehicle" class="w-full h-12 border border-ink/25 bg-white px-4 text-sm font-semibold text-ink placeholder:text-inkmut/70 placeholder:font-normal focus:outline-none focus:border-orange transition-colors" placeholder="Es. Audi A3" />
          </div>
          <div>
            <label for="bk-service" class="mono-label text-[9px] text-inkmut block mb-2">Servizio</label>
            <select id="bk-service" class="w-full h-12 border border-ink/25 bg-white px-4 text-sm font-semibold text-ink focus:outline-none focus:border-orange transition-colors hk-select pr-12">
              <option value="">Seleziona…</option>
              <option value="Autoriparazioni">Autoriparazioni</option>
              <option value="Tagliandi e Manutenzione">Tagliandi e Manutenzione</option>
              <option value="Elettrauto">Elettrauto</option>
              <option value="Centro Revisioni">Centro Revisioni</option>
              <option value="Gommista">Gommista</option>
              <option value="Recupero Stradale">Recupero Stradale</option>
              <option value="Altro">Altro</option>
            </select>
          </div>
        </div>

        <div>
          <label for="bk-notes" class="mono-label text-[9px] text-inkmut block mb-2">Note</label>
          <textarea id="bk-notes" rows="4" class="w-full border border-ink/25 bg-white px-4 py-3 text-sm font-semibold text-ink placeholder:text-inkmut/70 placeholder:font-normal focus:outline-none focus:border-orange transition-colors resize-none" placeholder="Descrivi il problema o l'intervento…"></textarea>
        </div>

        <button type="submit" class="w-full bg-orange hover:bg-orange-deep text-white font-bold px-7 py-5 text-sm uppercase tracking-widest transition-colors flex items-center justify-center gap-3 cursor-pointer">
          <span>Invia richiesta</span>
          <span>→</span>
        </button>
      </form>
    </div>
  </div>
</section>
