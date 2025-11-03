<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Samsung Products | Innovation Reimagined</title>
  <link rel="stylesheet" href="style.css">

  <!-- ✅ Import Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- ✅ Import AOS (Animate on Scroll) for fade/slide animations -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-900 overflow-x-hidden">
  <?php include("navigation.php"); ?>

<!-- Mobile Menu Overlay -->
<div id="mobile-menu" class="fixed inset-0 bg-black/50 z-[60] hidden">
  <div id="mobile-panel" class="fixed right-0 top-0 w-[250px] h-full bg-white transform transition-transform duration-300 ease-in-out translate-x-full">
    <div class="flex justify-between items-center p-4 border-b">
      <span class="text-xl font-bold text-blue-600">Menu</span>
      <button type="button" id="close-menu" class="p-2 text-gray-500 hover:text-gray-700 focus:outline-none" aria-label="Close menu">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>
    <nav class="p-4">
      <a href="index.php" class="block py-2 hover:text-blue-600 transition-colors">Home</a>
      <a href="#products" class="block py-2 hover:text-blue-600 transition-colors">Products</a>
      <a href="check.php" class="block py-2 hover:text-blue-600 transition-colors">Check Winner</a>
    </nav>
  </div>
</div>

  <!-- Hero Section -->
  <section class="relative min-h-screen flex items-center justify-center overflow-hidden pt-16">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-500/20 via-gray-50 to-gray-50"></div>
    <div class="container mx-auto px-4 relative z-10 grid md:grid-cols-2 gap-12 items-center">

      <!-- Left text -->
      <div data-aos="fade-right" data-aos-duration="1000">
        <h1 class="text-5xl md:text-7xl font-bold leading-tight">
          <span class="text-gray-900">Innovation</span><br>
          <span class="bg-gradient-to-r from-blue-500 to-purple-500 bg-clip-text text-transparent">Reimagined</span>
        </h1>
        <p class="text-xl text-gray-600 mt-6 max-w-lg">
          Experience the future with Samsung's latest Galaxy devices. Cutting-edge technology meets elegant design.
        </p>
        <div class="flex flex-wrap gap-4 mt-8">
          <a href="check.php" class="btn-primary">Check If You Won</a>
          <a href="#products" class="btn-outline">Explore Products</a>
        </div>
      </div>

      <!-- Hero Image -->
      <div class="relative" data-aos="fade-left" data-aos-duration="1000">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-400/30 to-purple-400/30 blur-3xl rounded-full"></div>
        <img src="assets/005-kv.JPEG" alt="Samsung Galaxy" class="relative z-10 w-full max-w-md mx-auto drop-shadow-2xl">
      </div>
    </div>
  </section>

  <!-- Products Section -->
  <section id="products" class="py-24 bg-gray-100">
    <div class="container mx-auto px-4 text-center" data-aos="fade-up">
      <h2 class="text-4xl md:text-5xl font-bold mb-4">Featured Products</h2>
      <p class="text-xl text-gray-600 mb-12">Discover our latest innovations designed to enhance your digital lifestyle</p>

      <div class="grid md:grid-cols-3 gap-8">
        <?php include("product-card.php"); ?>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="py-24 bg-gradient-to-br from-blue-600 to-purple-600 text-white relative overflow-hidden text-center">
    <div class="container mx-auto px-4 relative z-10">
      <h2 class="text-4xl md:text-5xl font-bold mb-6">Win Amazing Samsung Prizes!</h2>
      <p class="text-xl mb-8 max-w-2xl mx-auto opacity-90">
        Enter your lottery ticket number to see if you're one of our lucky winners.
      </p>
      <a href="check.php" class="btn-light">Check Your Ticket Now</a>
    </div>
  </section>

  <script src="script.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init();

    // Mobile menu behavior
    (function () {
      const mobileMenu = document.getElementById('mobile-menu');
      const mobilePanel = document.getElementById('mobile-panel');
      const menuButton = document.getElementById('menu-button');
      const closeButton = document.getElementById('close-menu');

      if (!mobileMenu || !mobilePanel || !menuButton || !closeButton) {
        console.warn('Mobile menu elements missing');
        return;
      }

      function openMenu() {
        mobileMenu.classList.remove('hidden');
        // Give the browser a tick to allow transition from hidden -> visible
        requestAnimationFrame(() => {
          mobilePanel.classList.remove('translate-x-full');
        });
      }

      function closeMenu() {
        mobilePanel.classList.add('translate-x-full');
        // hide overlay after transition completes
        setTimeout(() => mobileMenu.classList.add('hidden'), 300);
      }

      menuButton.addEventListener('click', openMenu);
      closeButton.addEventListener('click', closeMenu);

      // Close when clicking outside the panel (on overlay)
      mobileMenu.addEventListener('click', (e) => {
        if (e.target === mobileMenu) closeMenu();
      });

      // Optional: close on Escape key
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !mobileMenu.classList.contains('hidden')) closeMenu();
      });

      console.log('Mobile menu initialized', { menuButton, mobileMenu, mobilePanel, closeButton });
    })();
  </script>
</body>
</html>