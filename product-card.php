<?php
$products = [
  ["image" => "009-galaxy-watch.JPEG", "name" => "Samsung Galaxy Watch Ultra", "desc" => "The ultimate smartwatch experience with AI-powered features", "price" => "$649.99"],
  ["image" => "2025_Samsung.JPEG", "name" => "Samsung 55 Q8F 4K QLED", "desc" => "Vision AI"],
  ["image" => "Combo.JPEG", "name" => "Eco Bubble/AI EcoBubble", "desc" => "Front load All in One style", "price" => "$2,000.00"],
];

foreach ($products as $p): ?>
  <div class="bg-white shadow-md rounded-2xl overflow-hidden hover:shadow-xl transition-all p-6 max-w-xs mx-auto" data-aos="fade-up">
    <div class="h-48 flex items-center justify-center">
      <?php if ($p['image']): ?>
        <img src="<?= $p['image']; ?>" alt="<?= $p['name']; ?>" class="w-full h-full object-contain rounded-xl mb-6">
      <?php else: ?>
        <div class="w-full h-full bg-gray-100 rounded-xl flex items-center justify-center">
          <span class="text-gray-400">No image available</span>
        </div>
      <?php endif; ?>
    </div>
    <h3 class="text-2xl font-semibold mb-2"><?= $p['name']; ?></h3>
    <p class="text-gray-600 mb-4"><?= $p['desc']; ?></p>
  </div>
<?php endforeach; ?>