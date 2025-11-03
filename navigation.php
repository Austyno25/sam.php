<nav class="bg-white shadow-md fixed w-full z-50">
  <div class="container mx-auto px-4 flex items-center justify-between h-16">
    <a href="index.php" class="text-xl font-bold text-blue-600">Samsung</a>

    <!-- Desktop links: visible on md and up -->
    <div class="hidden md:flex items-center space-x-6">
      <a href="index.php" class="text-gray-700 hover:text-blue-600">Home</a>
      <a href="#products" class="text-gray-700 hover:text-blue-600">Products</a>
      <a href="check.php" class="text-gray-700 hover:text-blue-600">Check Winner</a>
    </div>

    <!-- Mobile menu button: visible only on small screens, aligned right -->
    <button id="menu-button" class="md:hidden p-2 bg-white rounded-md shadow text-gray-700 hover:bg-gray-100 focus:outline-none" aria-label="Open menu">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    </button>
  </div>
</nav>