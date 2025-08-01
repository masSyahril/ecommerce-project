<!DOCTYPE html>
<html lang="en" class="light">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Product Detail - Shopee Style</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              mint: "#00D1B2",
              lightGray: "#f9f9f9",
              softBorder: "#e5e7eb",
            },
            boxShadow: {
              mint: "0 0 10px rgba(0, 209, 178, 0.2)",
            },
          },
        },
      };
    </script>
    <style>
       .draggable {
    position: fixed;
    cursor: move;
    z-index: 9999;
    width: 120px;      /* fixed width */
    height: 40px;      /* fixed height */
    box-sizing: border-box;
  }
    </style>
  </head>
  <body class="bg-white text-gray-800 font-sans relative">
    <!-- Navbar -->
    <header class="bg-white sticky top-0 z-50 shadow border-b border-softBorder">
      <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
        <h1 class="text-2xl font-extrabold text-mint">MyShop</h1>
        <div class="flex items-center gap-4">
          <input
            type="text"
            placeholder="Search products..."
            class="px-4 py-2 border border-softBorder rounded w-60"
          />
          <nav class="space-x-4 text-sm uppercase text-gray-600 hidden md:block">
            <a href="#" class="hover:text-mint">Home</a>
            <a href="#" class="hover:text-mint">Products</a>
            <a href="#" class="hover:text-mint">Support</a>
            <a href="#" class="hover:text-mint">Cart</a>
          </nav>
        </div>
      </div>
    </header>

    <!-- Floating Categories Button -->
    <button id="openCategories" class="draggable bottom-6 left-4 bg-mint text-white px-4 py-2 rounded-full shadow-md hover:opacity-90">
      Categories
    </button>

    <!-- Categories Slideover -->
    <div id="categoryMenu" class="fixed top-0 left-0 w-64 h-full bg-white shadow-md border-r border-softBorder transform -translate-x-full transition-transform duration-300 z-50">
      <div class="p-4 border-b border-softBorder flex justify-between items-center">
        <h2 class="text-lg font-bold text-mint">Categories</h2>
        <button id="closeCategories" class="text-gray-500 hover:text-mint">✕</button>
      </div>
      <ul class="p-4 space-y-2 text-sm">
        <li><a href="#" class="hover:text-mint block">Smartphones</a></li>
        <li><a href="#" class="hover:text-mint block">Laptops</a></li>
        <li><a href="#" class="hover:text-mint block">Gaming Gear</a></li>
        <li><a href="#" class="hover:text-mint block">Headphones</a></li>
        <li><a href="#" class="hover:text-mint block">Accessories</a></li>
      </ul>
    </div>

    <!-- Layout -->
    <div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 md:grid-cols-4 gap-6">
      <aside class="hidden md:block"></aside>

      <!-- Product Detail -->
      <section class="col-span-4 md:col-span-3 space-y-10">
        <div class="bg-white p-6 rounded-xl shadow border border-softBorder grid md:grid-cols-2 gap-8 items-start">
          <div class="flex justify-center">
            <img
              src="https://placehold.co/500x500/00D1B2/ffffff?text=Product"
              alt="Product"
              class="rounded-xl w-full max-w-sm object-cover shadow-md"
            />
          </div>
          <div class="space-y-4">
            <h2 class="text-3xl font-bold text-mint">AirMesh Sneakers</h2>
            <p class="text-xl text-gray-800 font-semibold">NT$ 24,990</p>
            <div>
              <p class="text-sm text-gray-500 mb-1">Size</p>
              <div class="flex gap-2">
                <button class="px-4 py-1 border rounded hover:bg-mint hover:text-white">39</button>
                <button class="px-4 py-1 border rounded hover:bg-mint hover:text-white">40</button>
                <button class="px-4 py-1 border rounded hover:bg-mint hover:text-white">41</button>
                <button class="px-4 py-1 border rounded hover:bg-mint hover:text-white">42</button>
              </div>
            </div>
            <p class="text-sm text-gray-600">
              Comfortable, breathable mesh shoes with a sleek design. Perfect for casual wear and sports.
            </p>
            <div class="flex items-center space-x-4 mt-4">
              <input
                type="number"
                min="1"
                value="1"
                class="w-20 px-3 py-2 border border-softBorder rounded"
              />
              <button
                class="bg-mint text-white px-6 py-2 font-bold rounded hover:opacity-90 transition"
              >
                Add to Cart
              </button>
            </div>
          </div>
        </div>

        <div>
          <h3 class="text-lg font-bold mb-4 text-mint">You May Also Like</h3>
          <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
            <div class="bg-lightGray border border-softBorder p-4 rounded-xl text-center">
              <img src="https://placehold.co/200x150/00D1B2/ffffff?text=Item+1" class="rounded mb-3 object-cover w-full h-24" />
              <h4 class="text-sm font-semibold">AI Mousepad</h4>
              <p class="text-mint text-sm">NT$ 690</p>
            </div>
            <div class="bg-lightGray border border-softBorder p-4 rounded-xl text-center">
              <img src="https://placehold.co/200x150/00D1B2/ffffff?text=Item+2" class="rounded mb-3 object-cover w-full h-24" />
              <h4 class="text-sm font-semibold">Wireless Earbuds</h4>
              <p class="text-mint text-sm">NT$ 2,490</p>
            </div>
            <div class="bg-lightGray border border-softBorder p-4 rounded-xl text-center">
              <img src="https://placehold.co/200x150/00D1B2/ffffff?text=Item+3" class="rounded mb-3 object-cover w-full h-24" />
              <h4 class="text-sm font-semibold">Bluetooth Speaker</h4>
              <p class="text-mint text-sm">NT$ 1,280</p>
            </div>
            <div class="bg-lightGray border border-softBorder p-4 rounded-xl text-center">
              <img src="https://placehold.co/200x150/00D1B2/ffffff?text=Item+4" class="rounded mb-3 object-cover w-full h-24" />
              <h4 class="text-sm font-semibold">Gaming Mouse</h4>
              <p class="text-mint text-sm">NT$ 990</p>
            </div>
          </div>
        </div>
      </section>
    </div>

    <script>
      const openBtn = document.getElementById('openCategories');
      const closeBtn = document.getElementById('closeCategories');
      const menu = document.getElementById('categoryMenu');

      openBtn.addEventListener('click', () => {
        menu.classList.remove('-translate-x-full');
      });

      closeBtn.addEventListener('click', () => {
        menu.classList.add('-translate-x-full');
      });

      // Make button draggable
      const dragTarget = document.getElementById('openCategories');
      let startX, startY, initialLeft, initialTop;

      dragTarget.addEventListener('mousedown', function (e) {
        e.preventDefault();
        startX = e.clientX;
        startY = e.clientY;
        const rect = dragTarget.getBoundingClientRect();
        initialLeft = rect.left;
        initialTop = rect.top;

        function dragMove(e) {
          const dx = e.clientX - startX;
          const dy = e.clientY - startY;
          dragTarget.style.left = `${initialLeft + dx}px`;
          dragTarget.style.top = `${initialTop + dy}px`;
        }

        function dragEnd() {
          document.removeEventListener('mousemove', dragMove);
          document.removeEventListener('mouseup', dragEnd);
        }

        document.addEventListener('mousemove', dragMove);
        document.addEventListener('mouseup', dragEnd);
      });
    </script>
  </body>
</html>
