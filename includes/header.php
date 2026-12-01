<?php
require_once __DIR__ . '/config.php';
$currentPage = basename($_SERVER['PHP_SELF']);
$isDarkPage = isset($isDarkPage) && $isDarkPage;
?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | ' . SITE_NAME : SITE_NAME . ' | Officina Meccanica Villa Landri'; ?></title>
  <meta name="description" content="HK Garage di Harshit & Karan. Riparazioni, manutenzione e assistenza auto a Villa Landri (BG).">
  
  <!-- macOS Sequoia System Font (SF Pro) with Inter fallback for non-Apple platforms -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  
  <!-- FontAwesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: '#E63946',
            'brand-dark': '#C1121F',
            ink: '#000000',
            'ink-light': '#111111',
            cream: '#F5F1EC',
          },
          fontFamily: {
            sans: ['-apple-system', 'BlinkMacSystemFont', '"SF Pro Text"', '"SF Pro Display"', 'system-ui', '"Helvetica Neue"', 'Inter', 'sans-serif'],
            display: ['-apple-system', 'BlinkMacSystemFont', '"SF Pro Display"', 'system-ui', '"Helvetica Neue"', 'Inter', 'sans-serif'],
          }
        }
      }
    }
  </script>
  
  <!-- Flatpickr CSS & JS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_red.css">
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <script src="https://npmcdn.com/flatpickr/dist/l10n/it.js"></script>

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- GSAP Core + ScrollTrigger + ScrollSmoother (v3) -->
  <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/ScrollTrigger.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/ScrollSmoother.min.js"></script>

  <!-- Custom Design System Styles -->
  <style>
    html {
      background-color: #070708;
      overscroll-behavior-y: none;
      scroll-padding-top: 100px;
    }
    body {
      font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "SF Pro Display", system-ui, "Helvetica Neue", Inter, sans-serif;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
      text-rendering: optimizeLegibility;
    }
    .font-display {
      font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", system-ui, "Helvetica Neue", Inter, sans-serif;
      font-feature-settings: "kern" 1, "liga" 1;
    }
    /* Lenis handles smooth scrolling via JS — disable CSS version to avoid conflict */
    html.lenis-smooth {
      scroll-behavior: auto;
    }

    /* === Scroll Progress Indicator === */
    #scrollProgress {
      position: fixed;
      top: 0;
      left: 0;
      height: 3px;
      width: 0%;
      background: linear-gradient(90deg, #E63946 0%, #FF6B6B 100%);
      z-index: 9999;
      transition: width 50ms linear;
      pointer-events: none;
      border-radius: 0 2px 2px 0;
      box-shadow: 0 0 8px rgba(230, 57, 70, 0.4);
    }

    /* === Scroll-Driven Parallax Utility Classes === */
    [data-parallax] {
      will-change: transform;
    }

    /* === Scroll-Triggered Section Fade === */
    .scroll-fade {
      opacity: 0;
      transform: translateY(25px);
      transition: opacity 0.9s cubic-bezier(0.22, 1, 0.36, 1),
                  transform 0.9s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .scroll-fade.in-view {
      opacity: 1;
      transform: translateY(0);
    }

    /* High-End Scroll Reveal Animations */
    .reveal {
      opacity: 0;
      transform: translateY(35px);
      transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
      will-change: opacity, transform;
    }
    .reveal.active {
      opacity: 1;
      transform: translateY(0);
    }
    .reveal-left {
      opacity: 0;
      transform: translateX(-40px);
      transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
      will-change: opacity, transform;
    }
    .reveal-left.active {
      opacity: 1;
      transform: translateX(0);
    }
    .reveal-right {
      opacity: 0;
      transform: translateX(40px);
      transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
      will-change: opacity, transform;
    }
    .reveal-right.active {
      opacity: 1;
      transform: translateX(0);
    }
    .reveal-scale {
      opacity: 0;
      transform: scale(0.92);
      transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
      will-change: opacity, transform;
    }
    .reveal-scale.active {
      opacity: 1;
      transform: scale(1);
    }

    /* 3D Envelope Rise & Inward-to-Forward Animation */
    .services-perspective {
      perspective: 1400px;
    }
    .reveal-envelope {
      opacity: 0;
      transform: translateY(70px) scale(0.92) rotateX(12deg);
      transform-origin: 50% 100%;
      transition: transform 0.85s cubic-bezier(0.16, 1, 0.3, 1),
                  opacity 0.85s cubic-bezier(0.16, 1, 0.3, 1),
                  box-shadow 0.35s ease;
      will-change: transform, opacity;
    }
    .reveal-envelope.active {
      opacity: 1;
      transform: translateY(0) scale(1) rotateX(0deg);
    }

    /* Stagger Delays */
    .delay-100 { transition-delay: 100ms; }
    .delay-200 { transition-delay: 200ms; }
    .delay-300 { transition-delay: 300ms; }
    .delay-400 { transition-delay: 400ms; }
    .delay-500 { transition-delay: 500ms; }
    .delay-600 { transition-delay: 600ms; }
    body {
      background: #FFFFFF;
      color: #000000;
      margin: 0;
      padding: 0;
      overflow-x: hidden;
      overscroll-behavior: none;
    }
    #smooth-content {
      overflow: visible;
      width: 100%;
    }
    .bg-metallic {
      background: linear-gradient(145deg, #1F1F23 0%, #0F0F10 100%);
    }
    .bg-metallic-dark {
      background: linear-gradient(145deg, #141416 0%, #070708 100%);
    }
    @keyframes pulse-slow {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.07); }
    }
    .animate-pulse-slow {
      animation: pulse-slow 3.5s ease-in-out infinite;
    }
    .btn-metallic {
      background: linear-gradient(145deg, #222226 0%, #0F0F10 100%);
      border: 1px solid rgba(255, 255, 255, 0.12);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.25);
    }
    .btn-metallic:hover {
      background: linear-gradient(145deg, #2A2A30 0%, #141416 100%);
      border-color: rgba(255, 255, 255, 0.25);
    }
    .btn-dark-grey {
      background: linear-gradient(145deg, #3A3A44 0%, #26262E 100%);
      border: 1px solid rgba(255, 255, 255, 0.2);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.35);
    }
    .btn-dark-grey:hover {
      background: linear-gradient(145deg, #484854 0%, #30303A 100%);
      border-color: rgba(255, 255, 255, 0.35);
    }
    .no-scrollbar::-webkit-scrollbar {
      display: none;
    }
    .no-scrollbar {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }
    ::-webkit-scrollbar {
      width: 8px;
    }
    ::-webkit-scrollbar-track {
      background: #F5F1EC;
    }
    ::-webkit-scrollbar-thumb {
      background: #0F0F10;
      border-radius: 4px;
    }
    ::selection {
      background: #E63946;
      color: #FFFFFF;
    }
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
    }
    @keyframes float-slow {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-8px); }
    }
    @keyframes fade-in {
      from { opacity: 0; transform: scale(0.98); }
      to { opacity: 1; transform: scale(1); }
    }
    @keyframes marquee {
      0% { transform: translateX(0%); }
      100% { transform: translateX(-50%); }
    }
    @keyframes marquee-reverse {
      0% { transform: translateX(-50%); }
      100% { transform: translateX(0%); }
    }
    .animate-float {
      animation: float 4s ease-in-out infinite;
    }
    .animate-float-slow {
      animation: float-slow 5s ease-in-out infinite;
      animation-delay: 0.5s;
    }
    .animate-fade-in {
      animation: fade-in 0.25s ease-out forwards;
    }
    .header-metallic-grey {
      background: linear-gradient(135deg, rgba(44, 47, 54, 0.94) 0%, rgba(22, 24, 28, 0.96) 100%);
    }
    .animate-marquee {
      display: flex;
      width: max-content;
      animation: marquee 35s linear infinite;
    }
    .animate-marquee-reverse {
      display: flex;
      width: max-content;
      animation: marquee-reverse 40s linear infinite;
    }
    .animate-marquee-slow {
      display: flex;
      width: max-content;
      animation: marquee 45s linear infinite;
    }
    .animate-marquee:hover, .animate-marquee-reverse:hover, .animate-marquee-slow:hover {
      animation-play-state: paused;
    }

    /* === Live Real-Time Tick Animations === */
    @keyframes liveTickPing {
      0% {
        transform: scale(0.95);
        opacity: 0.8;
      }
      70%, 100% {
        transform: scale(1.7);
        opacity: 0;
      }
    }
    @keyframes liveTickGlow {
      0%, 100% {
        box-shadow: 0 0 0 0 rgba(230, 57, 70, 0.45);
      }
      50% {
        box-shadow: 0 0 8px 2px rgba(230, 57, 70, 0.35);
      }
    }
    .live-tick-pulse-1 {
      animation: liveTickPing 2.4s cubic-bezier(0, 0, 0.2, 1) infinite;
      animation-delay: 0s;
    }
    .live-tick-pulse-2 {
      animation: liveTickPing 2.4s cubic-bezier(0, 0, 0.2, 1) infinite;
      animation-delay: 0.6s;
    }
    .live-tick-pulse-3 {
      animation: liveTickPing 2.4s cubic-bezier(0, 0, 0.2, 1) infinite;
      animation-delay: 1.2s;
    }
    .live-tick-pulse-4 {
      animation: liveTickPing 2.4s cubic-bezier(0, 0, 0.2, 1) infinite;
      animation-delay: 1.8s;
    }
    .live-tick-badge {
      animation: liveTickGlow 2.4s ease-in-out infinite;
    }
  </style>
</head>
<body class="<?php echo $isDarkPage ? 'bg-[#070708] text-[#F5F2EC]' : 'bg-white text-ink'; ?> antialiased overflow-x-hidden">

  <!-- Scroll Progress Bar -->
  <div id="scrollProgress"></div>

  <!-- Fixed Transparent Header Navigation -->
  <header id="mainHeader" <?php echo $isDarkPage ? 'data-dark-header="true"' : 'data-transparent-header="true"'; ?> class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 bg-transparent <?php echo $isDarkPage ? 'text-white' : 'text-ink'; ?>">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
      <div class="grid grid-cols-[auto_1fr_auto] items-center h-20 gap-4">
        
        <!-- Logo -->
        <a href="/" class="flex items-center gap-2.5 sm:gap-3 group">
          <div class="relative w-[56px] h-[42px] sm:w-[72px] sm:h-[52px] flex items-center justify-center rounded-xl overflow-hidden shadow-md border <?php echo $isDarkPage ? 'border-white/20' : 'border-ink/15'; ?> bg-black flex-shrink-0 transition-transform group-hover:scale-105">
            <img src="https://i.ibb.co/JFR6RtjJ/PHOTO-2026-05-13-22-59-50.jpg" alt="Logo HK Garage" class="w-full h-full object-contain bg-black">
          </div>
          <div class="leading-tight">
            <div class="font-black <?php echo $isDarkPage ? 'text-white' : 'text-ink'; ?> text-[15px] tracking-tight font-display">HK GARAGE</div>
            <div class="text-[10px] font-semibold text-brand tracking-[0.15em]">HARSHIT & KARAN</div>
          </div>
        </a>

        <!-- Desktop Navigation -->
        <nav class="hidden lg:flex items-center justify-center gap-0.5 justify-self-center <?php echo $isDarkPage ? 'bg-black/35 border-white/15' : 'bg-white/70 border-ink/10 shadow-sm'; ?> backdrop-blur-xl border rounded-full px-2.5 py-1">
          <a href="/#home" class="px-3.5 py-1.5 text-sm font-semibold <?php echo $isDarkPage ? 'text-white/85 hover:text-white hover:bg-white/10' : 'text-ink/85 hover:text-ink hover:bg-ink/5'; ?> rounded-full transition-colors whitespace-nowrap">Home</a>
          <a href="/#servizi" class="px-3.5 py-1.5 text-sm font-semibold <?php echo $isDarkPage ? 'text-white/85 hover:text-white hover:bg-white/10' : 'text-ink/85 hover:text-ink hover:bg-ink/5'; ?> rounded-full transition-colors whitespace-nowrap">Servizi</a>
          <a href="/#chi-siamo" class="px-3.5 py-1.5 text-sm font-semibold <?php echo $isDarkPage ? 'text-white/85 hover:text-white hover:bg-white/10' : 'text-ink/85 hover:text-ink hover:bg-ink/5'; ?> rounded-full transition-colors whitespace-nowrap">Chi Siamo</a>
          <a href="/#galleria" class="px-3.5 py-1.5 text-sm font-semibold <?php echo $isDarkPage ? 'text-white/85 hover:text-white hover:bg-white/10' : 'text-ink/85 hover:text-ink hover:bg-ink/5'; ?> rounded-full transition-colors whitespace-nowrap">Galleria</a>
          <a href="/#recensioni" class="px-3.5 py-1.5 text-sm font-semibold <?php echo $isDarkPage ? 'text-white/85 hover:text-white hover:bg-white/10' : 'text-ink/85 hover:text-ink hover:bg-ink/5'; ?> rounded-full transition-colors whitespace-nowrap">Recensioni</a>
          <a href="news.php" class="px-3.5 py-1.5 text-sm font-bold text-brand hover:text-brand-dark rounded-full hover:bg-brand/10 transition-colors flex items-center gap-1.5 whitespace-nowrap">
            <span class="w-2 h-2 rounded-full bg-brand animate-pulse"></span> News
          </a>
          <a href="contact.php" class="px-3.5 py-1.5 text-sm font-semibold <?php echo $isDarkPage ? 'text-white/85 hover:text-white hover:bg-white/10' : 'text-ink/85 hover:text-ink hover:bg-ink/5'; ?> rounded-full transition-colors whitespace-nowrap">Contatti</a>
        </nav>

        <!-- Right Header Actions -->
        <div class="hidden lg:flex items-center gap-3">
          <a href="tel:+393202819584" class="flex items-center gap-2 text-sm font-bold transition-all group px-3.5 py-1.5 rounded-full <?php echo $isDarkPage ? 'bg-black/35 border-white/15' : 'bg-white/75 border-ink/10 shadow-sm'; ?> backdrop-blur-xl border">
            <img src="assets/logos/contact.webp" alt="Telefono HK Garage" class="w-7 h-7 object-contain <?php echo $isDarkPage ? 'brightness-110' : 'mix-blend-multiply'; ?> transition-transform group-hover:scale-110">
            <span class="text-[#E63946] font-black text-sm tracking-wide">320 281 9584</span>
          </a>
          <button onclick="openBookingModal()" class="<?php echo $isDarkPage ? 'bg-brand hover:bg-brand-dark shadow-lg shadow-brand/25' : 'btn-dark-grey'; ?> text-white rounded-full px-6 h-11 font-semibold text-sm transition-all hover:scale-105 active:scale-95 flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-calendar-check text-xs <?php echo $isDarkPage ? 'text-white' : 'text-brand'; ?>"></i>
            Prenota ora
          </button>
        </div>

        <!-- Mobile Toggle Button -->
        <button id="menuToggle" class="lg:hidden justify-self-end p-2.5 rounded-xl <?php echo $isDarkPage ? 'text-white bg-black/40 border-white/15 hover:bg-white/10' : 'text-ink bg-white/75 border-ink/10 hover:bg-white shadow-sm'; ?> backdrop-blur-md border transition-colors" aria-label="Menu">
          <i class="fa-solid fa-bars text-xl" id="menuIcon"></i>
        </button>
      </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="navMobile" class="hidden lg:hidden <?php echo $isDarkPage ? 'bg-[#0F0F12]/95 backdrop-blur-xl border-t border-white/10 text-white' : 'bg-white/95 backdrop-blur-xl border-t border-ink/10 text-ink'; ?> animate-fade-in shadow-2xl max-h-[80vh] overflow-y-auto no-scrollbar">
      <div class="px-5 py-4 flex flex-col gap-1">
        <a href="/#home" class="px-3 py-3 text-base font-medium rounded-lg <?php echo $isDarkPage ? 'text-white hover:bg-white/10' : 'text-ink hover:bg-ink/5'; ?>">Home</a>
        <a href="/#servizi" class="px-3 py-3 text-base font-medium rounded-lg <?php echo $isDarkPage ? 'text-white hover:bg-white/10' : 'text-ink hover:bg-ink/5'; ?>">Servizi</a>
        <a href="/#chi-siamo" class="px-3 py-3 text-base font-medium rounded-lg <?php echo $isDarkPage ? 'text-white hover:bg-white/10' : 'text-ink hover:bg-ink/5'; ?>">Chi Siamo</a>
        <a href="/#galleria" class="px-3 py-3 text-base font-medium rounded-lg <?php echo $isDarkPage ? 'text-white hover:bg-white/10' : 'text-ink hover:bg-ink/5'; ?>">Galleria</a>
        <a href="/#recensioni" class="px-3 py-3 text-base font-medium rounded-lg <?php echo $isDarkPage ? 'text-white hover:bg-white/10' : 'text-ink hover:bg-ink/5'; ?>">Recensioni</a>
        <a href="news.php" class="px-3 py-3 text-base font-bold text-brand hover:bg-brand/10 rounded-lg">News & Aggiornamenti</a>
        <a href="contact.php" class="px-3 py-3 text-base font-medium rounded-lg <?php echo $isDarkPage ? 'text-white hover:bg-white/10' : 'text-ink hover:bg-ink/5'; ?>">Contatti</a>
        <a href="tel:+393202819584" class="w-full <?php echo $isDarkPage ? 'bg-white/10 hover:bg-white/15 text-white' : 'bg-ink/5 hover:bg-ink/10 text-ink'; ?> font-bold text-sm py-3 px-4 rounded-xl flex items-center justify-center gap-3 mt-2 transition-colors animate-pulse-slow">
          <img src="assets/logos/contact.webp" alt="Telefono" class="w-8 h-8 object-contain">
          <span class="text-[#E63946] font-black text-base">320 281 9584</span>
        </a>
        <button onclick="openBookingModal()" class="w-full <?php echo $isDarkPage ? 'bg-brand hover:bg-brand-dark' : 'btn-dark-grey'; ?> text-white rounded-full mt-2 h-12 font-bold flex items-center justify-center gap-2 shadow-md">
          <i class="fa-solid fa-calendar-check"></i> Prenota ora
        </button>
        <a href="admin/login.php" class="text-center font-bold text-xs <?php echo $isDarkPage ? 'text-white/50 border-white/10' : 'text-ink/50 border-ink/10'; ?> uppercase tracking-wider block py-3 mt-2 border-t">
          <i class="fa-solid fa-user-lock mr-1"></i> Area Riservata Admin
        </a>
      </div>
    </div>
  </header>

  <?php if ($currentPage === 'index.php'): ?>
    <!-- Top-of-page soft fade veil (outside #smooth-wrapper for position:fixed) -->
    <div id="hkTopFadeVeil" class="hk-top-fade-veil" aria-hidden="true"></div>
  <?php endif; ?>

  <!-- GSAP ScrollSmoother Viewport Wrapper -->
  <div id="smooth-wrapper">
    <div id="smooth-content">
