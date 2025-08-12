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
      * {
        box-sizing: border-box;
      }
      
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
      
      /* Category sub-panel styles */
      .sub-panel {
        display: none;
        position: absolute;
        top: 0;
        left: 100%;
        white-space: nowrap;
        z-index: 50;
        min-width: 320px;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        padding: 1rem;
      }
      
      .dark .sub-panel {
        background: #1f2937;
        border-color: #374151;
      }

      .category-item:hover .sub-panel {
        display: block;
      }
      
      .category-link {
        display: block;
        padding: 0.5rem 0.75rem;
        border-radius: 0.375rem;
        transition: all 0.2s ease;
      }
      
      .category-link:hover {
        background-color: #f3f4f6;
        transform: translateX(5px);
      }
      
      .dark .category-link:hover {
        background-color: #374151;
      }
      
      /* Enhanced product card styles */
      .product-card {
        transition: all 0.3s ease;
        border-radius: 0.5rem;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
      }
      
      .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
      }
      
      /* Enhanced header styles */
      .header-gradient {
        background: linear-gradient(90deg, #057a55 0%, #03543f 100%);
      }
      
      /* Enhanced navigation styles */
      .nav-link {
        position: relative;
        padding: 0.5rem 0;
      }
      
      .nav-link::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 2px;
        background-color: white;
        transition: width 0.3s ease;
      }
      
      .nav-link:hover::after {
        width: 100%;
      }
      
      /* Banner styles */
      .banner-container {
        position: relative;
        border-radius: 0.75rem;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
      }
      
      .banner-overlay {
        position: absolute;
        bottom: 1.5rem;
        left: 1.5rem;
        background: rgba(3, 84, 63, 0.8);
        backdrop-filter: blur(4px);
        border-radius: 0.375rem;
        padding: 0.75rem 1.5rem;
      }
      
      /* Section title styles */
      .section-title {
        position: relative;
        padding-bottom: 0.75rem;
      }
      
      .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 3px;
        background: #057a55;
        border-radius: 3px;
      }
      
      /* Sidebar styles */
      .sidebar-card {
        border-radius: 0.75rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        transition: all 0.3s ease;
      }
      
      .sidebar-card:hover {
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
      }
      
      /* Profile card styles */
      .profile-card {
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
      }
      
      .dark .profile-card {
        background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
      }
    </style>
  </head>
  <body class="bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-white">
    <!-- Header -->
    <header class="sticky top-0 header-gradient shadow z-50">
      <div class="max-w-7xl mx-auto flex justify-between items-center p-4">
        <div class="text-2xl font-bold text-white">MyShop</div>
        <div class="flex-1 mx-4">
          <input
            type="text"
            placeholder="Search products..."
            class="w-full px-4 py-2 border border-green-400 rounded-l dark:bg-gray-700"
          />
        </div>
        <button class="bg-white text-green-600 px-4 py-2 rounded-r font-semibold">
          Search
        </button>
        <div class="ml-4 flex gap-3">
          <a href="login" class="text-white hover:text-green-200">Login</a>
          <a href="/pages/about" class="text-white hover:text-green-200">About</a>
          <button
            id="darkToggle"
            class="bg-white bg-opacity-20 text-white px-2 py-1 rounded text-sm"
          >
            Toggle Dark
          </button>
        </div>
      </div>
    </header>

    <!-- Navigation -->
    <nav class="bg-green-500 text-white text-sm py-3">
      <div class="max-w-7xl mx-auto px-4 flex gap-8">
        <a href="#" class="nav-link">Home</a>
        <a href="#" class="nav-link">Electronics</a>
        <a href="#" class="nav-link">Fashion</a>
        <a href="#" class="nav-link">Best Deals</a>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto mt-6 px-4 grid grid-cols-5 gap-6 overflow-visible" style="overflow: visible !important;">
        <!-- Sticky Sidebar -->
        <aside class="col-span-1 sticky top-20 h-fit bg-white dark:bg-gray-800 p-4 border rounded sidebar-card" style="overflow: visible !important; z-index: 1000;">
          <div class="space-y-4">
            <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
              <h3 class="font-bold mb-2 section-title">Categories</h3>
              <ul class="space-y-2 text-sm">
                <!-- Clothing Category -->
                <li class="relative category-item">
                  <a href="#" class="category-link">👕 Clothing</a>
                  <div class="sub-panel p-4">
                    <div class="grid grid-cols-2 gap-4">
                      <div>
                        <h4 class="font-semibold mb-2 text-green-600 dark:text-green-400">Men</h4>
                        <ul class="space-y-1 text-sm text-gray-700 dark:text-gray-300">
                    <li class="border-b border-black pb-1"><a href="#" class="hover:underline">T-Shirts</a></li>
                    <li class="border-b border-black pb-1"><a href="#" class="hover:underline">Jeans</a></li>
                    <li><a href="#" class="hover:underline">Jackets</a></li>
                </ul>
                      </div>
                      <div>
                        <h4 class="font-semibold mb-2 text-green-600 dark:text-green-400">Women</h4>
                        <ul class="space-y-1 text-sm text-gray-700 dark:text-gray-300">
                          <li><a href="#" class="hover:underline">Dresses</a></li>
                          <li><a href="#" class="hover:underline">Tops</a></li>
                          <li><a href="#" class="hover:underline">Skirts</a></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </li>

                <!-- Electronics Category -->
                <li class="relative category-item">
                  <a href="#" class="category-link">📱 Electronics</a>
                  <div class="sub-panel p-4">
                    <div class="grid grid-cols-2 gap-4">
                      <div>
                        <h4 class="font-semibold mb-2 text-green-600 dark:text-green-400">Phones</h4>
                        <ul class="space-y-1 text-sm text-gray-700 dark:text-gray-300">
                          <li><a href="#" class="hover:underline">iPhone</a></li>
                          <li><a href="#" class="hover:underline">Samsung</a></li>
                          <li><a href="#" class="hover:underline">Xiaomi</a></li>
                        </ul>
                      </div>
                      <div>
                        <h4 class="font-semibold mb-2 text-green-600 dark:text-green-400">Laptops</h4>
                        <ul class="space-y-1 text-sm text-gray-700 dark:text-gray-300">
                          <li><a href="#" class="hover:underline">MacBook</a></li>
                          <li><a href="#" class="hover:underline">ASUS</a></li>
                          <li><a href="#" class="hover:underline">Lenovo</a></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </li>

                <!-- Home & Kitchen Category -->
                <li class="relative category-item">
                  <a href="#" class="category-link">🏠 Home & Kitchen</a>
                  <div class="sub-panel p-4">
                    <div class="grid grid-cols-2 gap-4">
                      <div>
                        <h4 class="font-semibold mb-2 text-green-600 dark:text-green-400">Furniture</h4>
                        <ul class="space-y-1 text-sm text-gray-700 dark:text-gray-300">
                          <li><a href="#" class="hover:underline">Sofas</a></li>
                          <li><a href="#" class="hover:underline">Tables</a></li>
                          <li><a href="#" class="hover:underline">Chairs</a></li>
                        </ul>
                      </div>
                      <div>
                        <h4 class="font-semibold mb-2 text-green-600 dark:text-green-400">Appliances</h4>
                        <ul class="space-y-1 text-sm text-gray-700 dark:text-gray-300">
                          <li><a href="#" class="hover:underline">Refrigerators</a></li>
                          <li><a href="#" class="hover:underline">Microwaves</a></li>
                          <li><a href="#" class="hover:underline">Blenders</a></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </li>

                <!-- Beauty Category -->
                <li class="relative category-item">
                  <a href="#" class="category-link">💄 Beauty</a>
                  <div class="sub-panel p-4">
                    <div class="grid grid-cols-2 gap-4">
                      <div>
                        <h4 class="font-semibold mb-2 text-green-600 dark:text-green-400">Skincare</h4>
                        <ul class="space-y-1 text-sm text-gray-700 dark:text-gray-300">
                          <li><a href="#" class="hover:underline">Cleansers</a></li>
                          <li><a href="#" class="hover:underline">Moisturizers</a></li>
                          <li><a href="#" class="hover:underline">Masks</a></li>
                        </ul>
                      </div>
                      <div>
                        <h4 class="font-semibold mb-2 text-green-600 dark:text-green-400">Makeup</h4>
                        <ul class="space-y-1 text-sm text-gray-700 dark:text-gray-300">
                          <li><a href="#" class="hover:underline">Foundations</a></li>
                          <li><a href="#" class="hover:underline">Lipsticks</a></li>
                          <li><a href="#" class="hover:underline">Eyeshadows</a></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </li>

                <!-- Toys Category -->
                <li class="relative category-item">
                  <a href="#" class="category-link">🧸 Toys</a>
                  <div class="sub-panel p-4">
                    <div class="grid grid-cols-2 gap-4">
                      <div>
                        <h4 class="font-semibold mb-2 text-green-600 dark:text-green-400">Action Figures</h4>
                        <ul class="space-y-1 text-sm text-gray-700 dark:text-gray-300">
                          <li><a href="#" class="hover:underline">Superheroes</a></li>
                          <li><a href="#" class="hover:underline">Villains</a></li>
                          <li><a href="#" class="hover:underline">Collectibles</a></li>
                        </ul>
                      </div>
                      <div>
                        <h4 class="font-semibold mb-2 text-green-600 dark:text-green-400">Educational</h4>
                        <ul class="space-y-1 text-sm text-gray-700 dark:text-gray-300">
                          <li><a href="#" class="hover:underline">Puzzles</a></li>
                          <li><a href="#" class="hover:underline">Building Blocks</a></li>
                          <li><a href="#" class="hover:underline">Science Kits</a></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </li>
              </ul>
            </div>
            <div class="profile-card p-4 rounded shadow">
              <h3 class="font-bold mb-2 section-title">Your Profile</h3>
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
               <?php if(session()->get('loggedIn')): ?>
               <div>
                <a href="/logout" class="text-xs text-green-600 hover:underline">logout</a>
               </div>
               <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        </aside>

        <!-- Products Section -->
        <section class="col-span-4 space-y-6">
          <!-- Slideshow Start -->
          <div
            class="relative w-full h-60 rounded-lg shadow-lg overflow-hidden my-8 banner-container"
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
              class="banner-overlay"
            >
              <h2 class="text-white font-bold text-xl">Shop The Best Deals Now!</h2>
              <p class="text-green-100 mt-1">Limited time offers on selected items</p>
            </div>
          </div>

          <!-- Recommended -->
          <div>
            <h2 class="text-xl font-bold mb-4 section-title">Recommended Picks</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
              <div class="product-card bg-white dark:bg-gray-800 p-3 rounded shadow">
                <img
                  src="https://placehold.co/160x100?text=R1"
                  class="w-full h-28 object-cover rounded mb-2 mx-auto max-w-[200px]"
                />
                <h3 class="text-sm font-semibold text-center">Recommended 1</h3>
                <p class="text-green-600 font-bold text-center">NT$ 599</p>
              </div>
              <div class="product-card bg-white dark:bg-gray-800 p-3 rounded shadow">
                <img
                  src="https://placehold.co/160x100?text=R2"
                  class="w-full h-28 object-cover rounded mb-2 mx-auto max-w-[200px]"
                />
                <h3 class="text-sm font-semibold text-center">Recommended 2</h3>
                <p class="text-green-600 font-bold text-center">NT$ 659</p>
              </div>
              <div class="product-card bg-white dark:bg-gray-800 p-3 rounded shadow">
                <img
                  src="https://placehold.co/160x100?text=R3"
                  class="w-full h-28 object-cover rounded mb-2 mx-auto max-w-[200px]"
                />
                <h3 class="text-sm font-semibold text-center">Recommended 3</h3>
                <p class="text-green-600 font-bold text-center">NT$ 719</p>
              </div>
              <div class="product-card bg-white dark:bg-gray-800 p-3 rounded shadow">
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
            <h2 class="text-xl font-bold mb-4 section-title">Best Sellers</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
              <div class="product-card bg-white dark:bg-gray-800 p-3 rounded shadow">
                <img
                  src="https://placehold.co/160x100?text=B1"
                  class="w-full h-28 object-cover rounded mb-2 mx-auto max-w-[200px]"
                />
                <h3 class="text-sm font-semibold text-center">Best Seller 1</h3>
                <p class="text-green-600 font-bold text-center">NT$ 699</p>
              </div>
              <div class="product-card bg-white dark:bg-gray-800 p-3 rounded shadow">
                <img
                  src="https://placehold.co/160x100?text=B2"
                  class="w-full h-28 object-cover rounded mb-2 mx-auto max-w-[200px]"
                />
                <h3 class="text-sm font-semibold text-center">Best Seller 2</h3>
                <p class="text-green-600 font-bold text-center">NT$ 759</p>
              </div>
              <div class="product-card bg-white dark:bg-gray-800 p-3 rounded shadow">
                <img
                  src="https://placehold.co/160x100?text=B3"
                  class="w-full h-28 object-cover rounded mb-2 mx-auto max-w-[200px]"
                />
                <h3 class="text-sm font-semibold text-center">Best Seller 3</h3>
                <p class="text-green-600 font-bold text-center">NT$ 819</p>
              </div>
              <div class="product-card bg-white dark:bg-gray-800 p-3 rounded shadow">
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
            <h2 class="text-xl font-bold mb-4 section-title">All Products</h2>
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
              <div class="product-card bg-white dark:bg-gray-800 p-3 rounded shadow">
                <img
                  src="https://placehold.co/120x80?text=P1"
                  class="w-full h-24 object-cover rounded mb-2 mx-auto max-w-[180px]"
                />
                <h3 class="text-sm font-semibold text-center">Product 1</h3>
                <p class="text-green-600 font-bold text-center">NT$ 499</p>
              </div>
              <div class="product-card bg-white dark:bg-gray-800 p-3 rounded shadow">
                <img
                  src="https://placehold.co/120x80?text=P2"
                  class="w-full h-24 object-cover rounded mb-2 mx-auto max-w-[180px]"
                />
                <h3 class="text-sm font-semibold text-center">Product 2</h3>
                <p class="text-green-600 font-bold text-center">NT$ 519</p>
              </div>
              <div class="product-card bg-white dark:bg-gray-800 p-3 rounded shadow">
                <img
                  src="https://placehold.co/120x80?text=P3"
                  class="w-full h-24 object-cover rounded mb-2 mx-auto max-w-[200px]"
                />
                <h3 class="text-sm font-semibold text-center">Product 3</h3>
                <p class="text-green-600 font-bold text-center">NT$ 539</p>
              </div>
              <div class="product-card bg-white dark:bg-gray-800 p-3 rounded shadow">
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
