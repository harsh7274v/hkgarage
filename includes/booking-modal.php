<?php
// Ensure database connection and services list are available
require_once __DIR__ . '/database.php';

if (!isset($servicesList) || empty($servicesList)) {
    $servicesList = [];
    try {
        if (function_exists('getDBConnection')) {
            $db = getDBConnection();
            $stmt = $db->query("SELECT id, name, description, duration, price FROM services WHERE active = 1 ORDER BY id ASC");
            $servicesList = $stmt->fetchAll();
        }
    } catch (Exception $e) {
        error_log("Booking modal services fetch error: " . $e->getMessage());
    }
    if (empty($servicesList)) {
        $servicesList = [
            ['id' => 1, 'name' => 'Autoriparazioni', 'duration' => 60, 'price' => 80],
            ['id' => 2, 'name' => 'Tagliandi e Manutenzione', 'duration' => 90, 'price' => 120],
            ['id' => 3, 'name' => 'Elettrauto', 'duration' => 30, 'price' => 45],
            ['id' => 4, 'name' => 'Centro Revisioni', 'duration' => 30, 'price' => 65],
            ['id' => 5, 'name' => 'Gommista', 'duration' => 45, 'price' => 50],
            ['id' => 6, 'name' => 'Recupero Stradale', 'duration' => 60, 'price' => 90],
        ];
    }
}
?>

<!-- Modern Booking Modal Styles (Synced with Light macOS Sequoia UI) -->
<style>
  .modal-input-modern {
    width: 100%;
    height: 46px;
    padding: 0 14px 0 40px;
    border-radius: 16px;
    border: 1px solid rgba(15, 15, 16, 0.14);
    background: #FAFAFB;
    font-size: 13.5px;
    font-weight: 500;
    color: #0F0F10;
    outline: none;
    transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
  }
  .modal-input-modern::placeholder {
    color: rgba(15, 15, 16, 0.38);
    font-weight: 400;
  }
  .modal-input-modern:focus {
    border-color: #E63946;
    box-shadow: 0 0 0 4px rgba(230, 57, 70, 0.10);
    background: #FFFFFF;
  }
  .modal-input-modern:hover:not(:focus) {
    border-color: rgba(15, 15, 16, 0.28);
    background: #FFFFFF;
  }
  .modal-select-modern {
    width: 100%;
    height: 46px;
    padding: 0 36px 0 40px;
    border-radius: 16px;
    border: 1px solid rgba(15, 15, 16, 0.14);
    background-color: #FAFAFB;
    font-size: 13.5px;
    font-weight: 500;
    color: #0F0F10;
    outline: none;
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%230F0F10' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    cursor: pointer;
    transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
  }
  .modal-select-modern:focus {
    border-color: #E63946;
    box-shadow: 0 0 0 4px rgba(230, 57, 70, 0.10);
    background-color: #FFFFFF;
  }
  .modal-select-modern:hover:not(:focus) {
    border-color: rgba(15, 15, 16, 0.28);
    background-color: #FFFFFF;
  }
  .modal-textarea-modern {
    width: 100%;
    padding: 12px 14px 12px 40px;
    border-radius: 16px;
    border: 1px solid rgba(15, 15, 16, 0.14);
    background: #FAFAFB;
    font-size: 13.5px;
    font-weight: 500;
    color: #0F0F10;
    outline: none;
    resize: none;
    transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
  }
  .modal-textarea-modern::placeholder {
    color: rgba(15, 15, 16, 0.38);
    font-weight: 400;
  }
  .modal-textarea-modern:focus {
    border-color: #E63946;
    box-shadow: 0 0 0 4px rgba(230, 57, 70, 0.10);
    background: #FFFFFF;
  }
  .modal-textarea-modern:hover:not(:focus) {
    border-color: rgba(15, 15, 16, 0.28);
    background: #FFFFFF;
  }
  .modal-field-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 13px;
    color: rgba(15, 15, 16, 0.38);
    pointer-events: none;
    transition: color 0.22s ease;
  }
  .modal-field-group:focus-within .modal-field-icon {
    color: #E63946;
  }
  .modal-field-label {
    display: block;
    font-size: 11px;
    font-weight: 800;
    color: rgba(15, 15, 16, 0.60);
    text-transform: uppercase;
    letter-spacing: 0.12em;
    margin-bottom: 6px;
  }
  @keyframes modalSlideUp {
    from { opacity: 0; transform: translateY(24px) scale(0.97); }
    to { opacity: 1; transform: translateY(0) scale(1); }
  }
  .modal-card-animate {
    animation: modalSlideUp 0.4s cubic-bezier(0.22, 1, 0.36, 1) forwards;
  }
  .modal-form-scroll::-webkit-scrollbar {
    width: 5px;
  }
  .modal-form-scroll::-webkit-scrollbar-track {
    background: transparent;
    margin: 8px 0;
  }
  .modal-form-scroll::-webkit-scrollbar-thumb {
    background: rgba(15, 15, 16, 0.14);
    border-radius: 10px;
  }
  .modal-form-scroll::-webkit-scrollbar-thumb:hover {
    background: rgba(15, 15, 16, 0.28);
  }
  .modal-form-scroll {
    scrollbar-width: thin;
    scrollbar-color: rgba(15, 15, 16, 0.14) transparent;
  }
  .modal-composite-input {
    position: relative;
    width: 100%;
    height: 46px;
    border-radius: 16px;
    border: 1px solid rgba(15, 15, 16, 0.14);
    background: #FAFAFB;
    display: flex;
    align-items: center;
    overflow: hidden;
    transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
  }
  .modal-composite-input:focus-within {
    border-color: #E63946;
    box-shadow: 0 0 0 4px rgba(230, 57, 70, 0.10);
    background: #FFFFFF;
  }
  .modal-composite-input:hover:not(:focus-within) {
    border-color: rgba(15, 15, 16, 0.28);
    background: #FFFFFF;
  }
  .modal-inline-prefix {
    height: 100%;
    display: flex;
    align-items: center;
    padding: 0 4px 0 12px;
    border-right: 1px solid rgba(15, 15, 16, 0.10);
    background: rgba(15, 15, 16, 0.025);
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
    font-weight: 700;
    color: #0F0F10;
    cursor: pointer;
    padding-right: 14px;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8' viewBox='0 0 24 24' fill='none' stroke='%230F0F10' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 2px center;
  }
  .modal-composite-input input {
    flex: 1;
    min-width: 0;
    height: 100%;
    border: none;
    background: transparent;
    outline: none;
    font-size: 13.5px;
    font-weight: 500;
    color: #0F0F10;
    padding: 0 14px;
  }
  .modal-composite-input input::placeholder {
    color: rgba(15, 15, 16, 0.38);
    font-weight: 400;
  }
</style>

<!-- Global Interactive Booking Modal -->
<div id="bookingModal" class="fixed inset-0 z-[100] bg-ink/40 backdrop-blur-md flex items-center justify-center p-4 hidden animate-fade-in" onclick="closeBookingModal()" onwheel="event.stopPropagation()">
  <div class="modal-card-animate max-w-xl w-full rounded-[28px] bg-white border border-ink/10 shadow-[0_28px_80px_rgba(15,15,16,0.18)] overflow-hidden relative max-h-[90vh] flex flex-col" onclick="event.stopPropagation()">
    
    <!-- Close Button -->
    <button type="button" onclick="closeBookingModal()" aria-label="Chiudi finestra" class="absolute top-5 right-5 w-9 h-9 rounded-full bg-ink/5 hover:bg-brand/10 text-ink/50 hover:text-brand flex items-center justify-center z-30 transition-all duration-300 hover:rotate-90 cursor-pointer">
      <i class="fa-solid fa-xmark text-sm"></i>
    </button>

    <!-- Modal Header -->
    <div class="px-6 sm:px-7 pt-6 pb-5 border-b border-ink/10 bg-white flex-shrink-0">
      <div class="inline-flex items-center gap-2 mb-2">
        <span class="w-6 h-1 bg-brand rounded-full"></span>
        <span class="text-[11px] font-extrabold text-brand tracking-[0.2em] uppercase font-display">PRENOTA UN INTERVENTO</span>
      </div>
      <h3 class="font-display font-black text-2xl sm:text-[26px] text-ink leading-tight tracking-tight">
        Fissa il tuo appuntamento
      </h3>
      <p class="text-xs sm:text-[13px] mt-1 font-medium text-ink/60">
        Ti inviamo la conferma via email e ti contattiamo per ogni dettaglio.
      </p>
    </div>

    <!-- Booking Form (Scrollable Container) -->
    <form id="modalBookingForm" action="api/book-appointment.php" method="POST" class="p-6 sm:p-7 pt-5 space-y-4 flex-1 overflow-y-auto modal-form-scroll bg-white">

      <!-- Name & Phone Row -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
        <div class="modal-field-group">
          <label class="modal-field-label font-display">Nome e cognome *</label>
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
          <label class="modal-field-label font-display">Telefono *</label>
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
        <label class="modal-field-label font-display">Email *</label>
        <div class="relative">
          <i class="fa-solid fa-envelope modal-field-icon"></i>
          <input type="email" name="email" required placeholder="mario@email.it" class="modal-input-modern" />
        </div>
      </div>

      <!-- Service Select -->
      <div class="modal-field-group">
        <label class="modal-field-label font-display">Servizio richiesto *</label>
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
        <label class="modal-field-label font-display text-brand"><i class="fa-solid fa-pen-to-square mr-1"></i> Specificare il servizio richiesto *</label>
        <div class="relative">
          <i class="fa-solid fa-pen-fancy modal-field-icon text-brand"></i>
          <input type="text" id="modalCustomService" name="custom_service" placeholder="Es. Sostituzione tergicristalli, diagnosi rumore..." class="modal-input-modern border-brand/30 bg-brand/[0.03]" />
        </div>
      </div>

      <!-- Vehicle Details Row -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div class="modal-field-group">
          <label class="modal-field-label font-display">Marca *</label>
          <div class="relative">
            <i class="fa-solid fa-car modal-field-icon"></i>
            <input type="text" name="vehicle_brand" required placeholder="Audi" class="modal-input-modern" />
          </div>
        </div>
        <div class="modal-field-group">
          <label class="modal-field-label font-display">Modello *</label>
          <div class="relative">
            <i class="fa-solid fa-gauge-high modal-field-icon"></i>
            <input type="text" name="vehicle_model" required placeholder="A4" class="modal-input-modern" />
          </div>
        </div>
        <div class="modal-field-group">
          <label class="modal-field-label font-display">Targa *</label>
          <div class="relative">
            <i class="fa-solid fa-id-card modal-field-icon"></i>
            <input type="text" name="vehicle_registration" required placeholder="AA123BB" class="modal-input-modern uppercase" />
          </div>
        </div>
      </div>

      <!-- Date & Time Row -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
        <div class="modal-field-group">
          <label class="modal-field-label font-display">Data *</label>
          <div class="relative">
            <i class="fa-solid fa-calendar modal-field-icon"></i>
            <input type="text" id="modalBookingDate" name="booking_date" required placeholder="Seleziona data" class="modal-input-modern" />
          </div>
        </div>
        <div class="modal-field-group">
          <label class="modal-field-label font-display">Orario *</label>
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
        <label class="modal-field-label font-display">Note aggiuntive</label>
        <div class="relative">
          <i class="fa-solid fa-comment-dots modal-field-icon" style="top: 16px; transform: none;"></i>
          <textarea name="notes" placeholder="Descrivi brevemente il problema..." rows="2" class="modal-textarea-modern"></textarea>
        </div>
      </div>

      <!-- Submit Button -->
      <button type="submit" id="modalSubmitBtn" class="w-full h-12 rounded-full bg-brand hover:bg-brand-dark text-white font-bold text-sm shadow-lg shadow-brand/25 transition-all hover:scale-[1.01] active:scale-[0.99] flex items-center justify-center gap-2 cursor-pointer mt-2">
        <i class="fa-solid fa-paper-plane text-xs"></i>
        <span>Invia prenotazione</span>
      </button>

      <!-- Footer Text -->
      <p class="text-[11px] text-center font-medium text-ink/45 pt-0.5">
        <i class="fa-solid fa-shield-halved mr-1 text-emerald-600"></i>
        Riceverai un'email di conferma con tutti i dettagli dell'appuntamento.
      </p>
    </form>
  </div>
</div>
