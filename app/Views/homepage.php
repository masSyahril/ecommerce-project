<!DOCTYPE html>
<html lang="en" class="light">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MyShop - Modern Style</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: "class",
      };
    </script>
    <style>
      .slide-fade {
        opacity: 0;
        transition: opacity 0.5s ease-in-out;
      }
      .slide-fade.active {
        opacity: 1;
      }

      .slide-fade {
        opacity: 0;
        transition: opacity 0.6s ease-in-out;
        filter: brightness(0.9);
      }
      .slide-fade.active {
        opacity: 1;
        filter: brightness(1);
      }
    </style>
  </head>
  <body class="bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-white">
    <!-- Header -->
    <header class="sticky top-0 bg-white dark:bg-gray-800 shadow z-50">
      <div class="max-w-7xl mx-auto flex justify-between items-center p-4">
        <div class="text-2xl font-bold text-green-600">MyShop</div>
        <div class="flex-1 mx-4">
          <input
            type="text"
            placeholder="Search products..."
            class="w-full px-4 py-2 border border-green-400 rounded-l dark:bg-gray-700"
          />
        </div>
        <button class="bg-green-600 text-white px-4 py-2 rounded-r">
          Search
        </button>
        <div class="ml-4 flex gap-3">
          <a href="login" class="hover:text-green-600">Login</a>
          <a href="/pages/about" class="hover:text-green-600">About</a>
          <button
            id="darkToggle"
            class="bg-gray-300 dark:bg-gray-600 px-2 py-1 rounded text-sm"
          >
            Toggle Dark
          </button>
        </div>
      </div>
    </header>

    <!-- Navigation -->
    <nav class="bg-green-600 text-white text-sm py-2">
      <div class="max-w-7xl mx-auto px-4 flex gap-6">
        <a href="#" class="hover:underline">Home</a>
        <a href="#" class="hover:underline">Electronics</a>
        <a href="#" class="hover:underline">Fashion</a>
        <a href="#" class="hover:underline">Best Deals</a>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-8">
      <div class="grid grid-cols-4 gap-6">
        <!-- Sticky Sidebar -->
        <aside class="col-span-1 sticky top-24 self-start">
          <div class="space-y-4">
            <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
              <h3 class="font-bold mb-2">Categories</h3>
              <ul class="space-y-1 text-sm">
                <li><a href="#" class="hover:text-green-600">Electronics</a></li>
                <li><a href="#" class="hover:text-green-600">Clothing</a></li>
                <li><a href="#" class="hover:text-green-600">Home & Kitchen</a></li>
                <li><a href="#" class="hover:text-green-600">Beauty</a></li>
                <li><a href="#" class="hover:text-green-600">Toys</a></li>
              </ul>
            </div>
            <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
              <h3 class="font-bold mb-2">Your Profile</h3>
              <div class="flex items-center space-x-3">
                <img
                  src="https://placehold.co/40"
                  class="w-10 h-10 rounded-full"
                  alt="User"
                />
                <div>
                  <?php if(session()->get('loggedIn')): ?>
                    <p class="text-sm font-semibold"><?= esc(session()->get('user')) ?></p>
                    <p class="text-xs text-green-600"><?= esc(session()->get('email')) ?></p>
                  <?php else: ?>
                    <p class="text-sm font-semibold">Guest</p>
                    <a href="login" class="text-xs text-green-600 hover:underline">Login</a>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        </aside>

        <!-- Products Section -->
        <section class="col-span-3 space-y-8">
          <!-- Slideshow Start -->
          <div
            class="relative w-full h-60 rounded-lg shadow-lg overflow-hidden my-8"
          >
            <img
              class="absolute inset-0 w-full h-full object-cover slide-fade active"
              src="https://placehold.co/1200x240/0ea5e9/ffffff?text=Fresh+Summer+Deals"
              alt="Banner 1"
            />
            <img
              class="absolute inset-0 w-full h-full object-cover slide-fade"
              src="https://placehold.co/1200x240/14b8a6/ffffff?text=New+Arrivals+2025"
              alt="Banner 2"
            />
            <img
              class="absolute inset-0 w-full h-full object-cover slide-fade"
              src="https://placehold.co/1200x240/0369a1/ffffff?text=Exclusive+Offers"
              alt="Banner 3"
            />
            <div
              class="absolute bottom-6 left-6 bg-primary-dark bg-opacity-50 rounded-md px-4 py-2 text-white font-bold text-lg shadow-lg"
            >
              Shop The Best Deals Now!
            </div>
          </div>

          <!-- Recommended -->
          <div>
            <h2 class="text-xl font-bold mb-4">Recommended Picks</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
              <div class="bg-white dark:bg-gray-800 p-3 rounded shadow">
                <img
                  src="https://placehold.co/160x100?text=R1"
                  class="w-full h-28 object-cover rounded mb-2 mx-auto max-w-[200px]"
                />
                <h3 class="text-sm font-semibold text-center">Recommended 1</h3>
                <p class="text-green-600 font-bold text-center">NT$ 599</p>
              </div>
              <div class="bg-white dark:bg-gray-800 p-3 rounded shadow">
                <img
                  src="https://placehold.co/160x100?text=R2"
                  class="w-full h-28 object-cover rounded mb-2 mx-auto max-w-[200px]"
                />
                <h3 class="text-sm font-semibold text-center">Recommended 2</h3>
                <p class="text-green-600 font-bold text-center">NT$ 659</p>
              </div>
              <div class="bg-white dark:bg-gray-800 p-3 rounded shadow">
                <img
                  src="https://placehold.co/160x100?text=R3"
                  class="w-full h-28 object-cover rounded mb-2 mx-auto max-w-[200px]"
                />
                <h3 class="text-sm font-semibold text-center">Recommended 3</h3>
                <p class="text-green-600 font-bold text-center">NT$ 719</p>
              </div>
              <div class="bg-white dark:bg-gray-800 p-3 rounded shadow">
                <img
                  src="https://placehold.co/160x100?text=R4"
                  class="w-full h-28 object-cover rounded mb-2 mx-auto max-w-[200px]"
                />
                <h3 class="text-sm font-semibold text-center">Recommended 4</h3>
                <p class="text-green-600 font-bold text-center">NT$ 779</p>
              </div>
            </div>
          </div>

          <!-- Best Sellers -->
          <div>
            <h2 class="text-xl font-bold mb-4">Best Sellers</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
              <div class="bg-white dark:bg-gray-800 p-3 rounded shadow">
                <img
                  src="https://placehold.co/160x100?text=B1"
                  class="w-full h-28 object-cover rounded mb-2 mx-auto max-w-[200px]"
                />
                <h3 class="text-sm font-semibold text-center">Best Seller 1</h3>
                <p class="text-green-600 font-bold text-center">NT$ 699</p>
              </div>
              <div class="bg-white dark:bg-gray-800 p-3 rounded shadow">
                <img
                  src="https://placehold.co/160x100?text=B2"
                  class="w-full h-28 object-cover rounded mb-2 mx-auto max-w-[200px]"
                />
                <h3 class="text-sm font-semibold text-center">Best Seller 2</h3>
                <p class="text-green-600 font-bold text-center">NT$ 759</p>
              </div>
              <div class="bg-white dark:bg-gray-800 p-3 rounded shadow">
                <img
                  src="https://placehold.co/160x100?text=B3"
                  class="w-full h-28 object-cover rounded mb-2 mx-auto max-w-[200px]"
                />
                <h3 class="text-sm font-semibold text-center">Best Seller 3</h3>
                <p class="text-green-600 font-bold text-center">NT$ 819</p>
              </div>
              <div class="bg-white dark:bg-gray-800 p-3 rounded shadow">
                <img
                  src="https://placehold.co/160x100?text=B4"
                  class="w-full h-28 object-cover rounded mb-2 mx-auto max-w-[200px]"
                />
                <h3 class="text-sm font-semibold text-center">Best Seller 4</h3>
                <p class="text-green-600 font-bold text-center">NT$ 879</p>
              </div>
            </div>
          </div>

          <!-- Regular Products -->
          <div>
            <h2 class="text-xl font-bold mb-4">All Products</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
              <!-- Repeat 32 static items -->
              <!-- Only showing 4 here as an example -->
              <!-- You can copy/paste these blocks to get more -->
              <!-- Replace P1–P32 accordingly -->

              <!-- Sample Product Block -->
              <!-- Repeat this block with different image text and prices -->
              <!-- START Product Items -->
              <!-- Paste 32 blocks like below -->

              <!-- First 4 shown as example -->
              <div class="bg-white dark:bg-gray-800 p-3 rounded shadow">
                <img
                  src="https://placehold.co/120x80?text=P1"
                  class="w-full h-24 object-cover rounded mb-2 mx-auto max-w-[180px]"
                />
                <h3 class="text-sm font-semibold text-center">Product 1</h3>
                <p class="text-green-600 font-bold text-center">NT$ 499</p>
              </div>
              <div class="bg-white dark:bg-gray-800 p-3 rounded shadow">
                <img
                  src="https://placehold.co/120x80?text=P2"
                  class="w-full h-24 object-cover rounded mb-2 mx-auto max-w-[180px]"
                />
                <h3 class="text-sm font-semibold text-center">Product 2</h3>
                <p class="text-green-600 font-bold text-center">NT$ 519</p>
              </div>
              <div class="bg-white dark:bg-gray-800 p-3 rounded shadow">
                <img
                  src="https://placehold.co/120x80?text=P3"
                  class="w-full h-24 object-cover rounded mb-2 mx-auto max-w-[200px]"
                />
                <h3 class="text-sm font-semibold text-center">Product 3</h3>
                <p class="text-green-600 font-bold text-center">NT$ 539</p>
              </div>
              <div class="bg-white dark:bg-gray-800 p-3 rounded shadow">
                <img
                  src="https://placehold.co/120x80?text=P4"
                  class="w-full h-24 object-cover rounded mb-2 mx-auto max-w-[200px]"
                />
                <h3 class="text-sm font-semibold text-center">Product 4</h3>
                <p class="text-green-600 font-bold text-center">NT$ 559</p>
              </div>
              <!-- Repeat more items up to P32 -->
            </div>
          </div>
        </section>
      </div>
    </main>
  </body>
  <script>
    const slides = document.querySelectorAll(".slide-fade");
    let currentSlide = 0;

    setInterval(() => {
      slides[currentSlide].classList.remove("active");
      currentSlide = (currentSlide + 1) % slides.length;
      slides[currentSlide].classList.add("active");
    }, 4000);
  </script>
  <script>
    document.getElementById("darkToggle").addEventListener("click", () => {
      document.documentElement.classList.toggle("dark");
    });
  </script>
</html>
