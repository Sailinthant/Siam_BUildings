<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Siam University</title>
    <style>
      .card-page { display: none; }
      .card-page.active { display: grid; }
      .extra-text { display: none; }
      .extra-text.visible { display: block; }
      .dot { transition: background-color 0.3s; }
      .dot.active-dot { background-color: #1f2937; }
      .dot.inactive-dot { background-color: #d1d5db; }
    </style>
  </head>
  <body>

    <!-- ===================== NAVBAR ===================== -->
    <nav class="flex justify-between items-center p-4 bg-red-500 text-xl text-white">
      <h1>Siam University</h1>
      <ul class="flex gap-4">
        <li>Home</li>
        <li>Buildings</li>
        <li>About Us</li>
        <li>Contact</li>
      </ul>
      <div class="flex gap-2">
        <button class="px-4 py-1 border border-white rounded-lg hover:bg-white hover:text-red-500 transition">Login</button>
        <button class="px-4 py-1 bg-white text-red-500 rounded-lg hover:bg-red-100 transition">Sign Up</button>
      </div>
    </nav>

    <!-- ===================== HERO ===================== -->
    <div class="relative h-[calc(100vh-64px)] w-full">
      <img src="Img/Main_bg.jpg" alt="Main Background" class="absolute inset-0 h-full w-full object-cover" />
      <div class="absolute inset-0 bg-black/50"></div>
      <div class="relative z-10 flex items-center justify-center h-full gap-10 px-8">
        <img src="Img/Main_page.jpg" alt="" class="w-52 h-40 object-cover rounded-xl shadow-lg" />
        <div class="text-white max-w-xl">
          <h1 class="text-5xl font-bold mb-4">Siam University</h1>
          <p class="text-lg text-white/70">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
        </div>
      </div>
    </div>

    <!-- ===================== BUILDINGS SECTION ===================== -->
<!-- Place this <style> inside your <head> tag -->
<style>
  .card-page { display: none; }
  .card-page.active { display: grid; }
  .dot { transition: background-color 0.3s; }
  .dot.active-dot { background-color: #1f2937; }
  .dot.inactive-dot { background-color: #d1d5db; }
</style>

<!-- Place this <div> inside your <body> where you want the buildings section -->
<div class="py-12 px-8 bg-gray-100">
  <h2 class="text-3xl font-bold text-center mb-8">Our Buildings</h2>

  <div class="relative max-w-7xl mx-auto">

    <div id="carousel-container">

      <!-- ===== Page 1 (Cards 1-5) ===== -->
      <div class="card-page active grid grid-cols-5 gap-4" data-page="1">

        <!-- Card 1 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+1" alt="Building 1"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">Streamlining your design process.</h5></a>
          <p class="text-sm text-gray-600">In today's fast-paced digital landscape, fostering seamless collaboration.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

        <!-- Card 2 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+2" alt="Building 2"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">Modern architecture meets innovation.</h5></a>
          <p class="text-sm text-gray-600">Discover how cutting-edge design shapes the future of urban living.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

        <!-- Card 3 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+3" alt="Building 3"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">Sustainable spaces for tomorrow.</h5></a>
          <p class="text-sm text-gray-600">Eco-friendly construction with smart technology integration.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

        <!-- Card 4 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+4" alt="Building 4"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">Urban living redefined.</h5></a>
          <p class="text-sm text-gray-600">Premium facilities with unmatched city views and amenities.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

        <!-- Card 5 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+5" alt="Building 5"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">The future of smart buildings.</h5></a>
          <p class="text-sm text-gray-600">Intelligent systems that adapt to your lifestyle seamlessly.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

      </div>

      <!-- ===== Page 2 (Cards 6-10) ===== -->
      <div class="card-page grid grid-cols-5 gap-4" data-page="2">

        <!-- Card 6 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+6" alt="Building 6"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">Luxury towers in the city center.</h5></a>
          <p class="text-sm text-gray-600">Prime location with world-class finishes and stunning panoramas.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

        <!-- Card 7 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+7" alt="Building 7"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">Heritage meets modernity.</h5></a>
          <p class="text-sm text-gray-600">A blend of classic architecture with contemporary interior design.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>  

        <!-- Card 8 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+8" alt="Building 8"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">Green spaces and open plans.</h5></a>
          <p class="text-sm text-gray-600">Biophilic design with lush vertical gardens and natural light.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

        <!-- Card 9 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+9" alt="Building 9"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">Waterfront property excellence.</h5></a>
          <p class="text-sm text-gray-600">Stunning riverside views with private marina access.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

        <!-- Card 10 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+10" alt="Building 10"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">Skyline defining towers.</h5></a>
          <p class="text-sm text-gray-600">Iconic silhouettes that have become landmarks in our city.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

      </div>

      <!-- ===== Page 3 (Cards 11-15) ===== -->
      <div class="card-page grid grid-cols-5 gap-4" data-page="3">

        <!-- Card 11 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+11" alt="Building 11"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">Community-focused developments.</h5></a>
          <p class="text-sm text-gray-600">Designed with residents in mind — shared spaces, parks, and events.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

        <!-- Card 12 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+12" alt="Building 12"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">Mixed-use commercial spaces.</h5></a>
          <p class="text-sm text-gray-600">Retail, office, and residential all under one roof.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

        <!-- Card 13 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+13" alt="Building 13"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">Affordable housing solutions.</h5></a>
          <p class="text-sm text-gray-600">Quality living spaces designed to be accessible for everyone.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

        <!-- Card 14 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+14" alt="Building 14"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">Transit-oriented communities.</h5></a>
          <p class="text-sm text-gray-600">Steps away from major transit hubs for effortless commuting.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

        <!-- Card 15 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+15" alt="Building 15"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">Industrial chic loft spaces.</h5></a>
          <p class="text-sm text-gray-600">Converted warehouses with exposed brick and soaring ceilings.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

      </div>

      <!-- ===== Page 4 (Cards 16-20) ===== -->
      <div class="card-page grid grid-cols-5 gap-4" data-page="4">

        <!-- Card 16 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+16" alt="Building 16"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">Hillside retreats with panoramic views.</h5></a>
          <p class="text-sm text-gray-600">Elevated living with breathtaking vistas and serene surroundings.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

        <!-- Card 17 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+17" alt="Building 17"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">Tech-enabled office campuses.</h5></a>
          <p class="text-sm text-gray-600">State-of-the-art workspaces built for the modern workforce.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

        <!-- Card 18 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+18" alt="Building 18"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">Boutique hotel-style residences.</h5></a>
          <p class="text-sm text-gray-600">Concierge services and curated experiences in every unit.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

        <!-- Card 19 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+19" alt="Building 19"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">Artist studios and creative hubs.</h5></a>
          <p class="text-sm text-gray-600">Spaces designed for creatives — high ceilings and natural light.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

        <!-- Card 20 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+20" alt="Building 20"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">Senior living communities.</h5></a>
          <p class="text-sm text-gray-600">Thoughtfully designed for comfort, safety, and independence.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

      </div>

      <!-- ===== Page 5 (Cards 21-23) ===== -->
      <div class="card-page grid grid-cols-5 gap-4" data-page="5">

        <!-- Card 21 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+21" alt="Building 21"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">Student housing near universities.</h5></a>
          <p class="text-sm text-gray-600">Affordable, modern units with study rooms and fast internet.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

        <!-- Card 22 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+22" alt="Building 22"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">Healthcare and wellness centers.</h5></a>
          <p class="text-sm text-gray-600">Purpose-built facilities for health, recovery, and wellbeing.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

        <!-- Card 23 -->
        <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
          <a href="#"><img class="rounded-lg w-full h-32 object-cover" src="https://placehold.co/300x200/e2e8f0/64748b?text=Building+23" alt="Building 23"/></a>
          <a href="#"><h5 class="mt-4 mb-2 text-base font-semibold tracking-tight text-gray-800">The landmark of tomorrow.</h5></a>
          <p class="text-sm text-gray-600">Our most ambitious project — setting a new standard for the city.</p>
          <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"><a href=""> Read More </a></button>
        </div>

      </div>

    </div>

    <!-- Dot Indicators -->
    <div class="flex justify-center space-x-3 mt-8">
      <button onclick="goToPage(1)" id="dot-1" class="dot active-dot w-3 h-3 rounded-full" aria-label="Page 1"></button>
      <button onclick="goToPage(2)" id="dot-2" class="dot inactive-dot w-3 h-3 rounded-full" aria-label="Page 2"></button>
      <button onclick="goToPage(3)" id="dot-3" class="dot inactive-dot w-3 h-3 rounded-full" aria-label="Page 3"></button>
      <button onclick="goToPage(4)" id="dot-4" class="dot inactive-dot w-3 h-3 rounded-full" aria-label="Page 4"></button>
      <button onclick="goToPage(5)" id="dot-5" class="dot inactive-dot w-3 h-3 rounded-full" aria-label="Page 5"></button>
    </div>

    <!-- Prev / Next Controls -->
    <button onclick="prevPage()" class="absolute top-1/2 -left-5 -translate-y-1/2 z-30 flex items-center justify-center w-10 h-10 rounded-full bg-white border border-gray-200 shadow hover:bg-gray-50 focus:outline-none">
      <svg class="w-5 h-5 text-gray-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 19-7-7 7-7"/></svg>
      <span class="sr-only">Previous</span>
    </button>
    <button onclick="nextPage()" class="absolute top-1/2 -right-5 -translate-y-1/2 z-30 flex items-center justify-center w-10 h-10 rounded-full bg-white border border-gray-200 shadow hover:bg-gray-50 focus:outline-none">
      <svg class="w-5 h-5 text-gray-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/></svg>
      <span class="sr-only">Next</span>
    </button>

    <!-- Page counter -->
    <p class="text-center text-sm text-gray-500 mt-4">
      Page <span id="current-page-label">1</span> of 5 &nbsp;·&nbsp; 23 Buildings
    </p>

  </div>
</div>

<!-- Place this <script> just before your  tag -->
<script>
  const totalPages = 5
  let currentPage = 1

  function goToPage(page) {
    document.querySelectorAll('.card-page').forEach(p => p.classList.remove('active'))
    document.querySelector(`.card-page[data-page="${page}"]`).classList.add('active')
    document.querySelectorAll('.dot').forEach(d => d.classList.replace('active-dot', 'inactive-dot'))
    document.getElementById(`dot-${page}`).classList.replace('inactive-dot', 'active-dot')
    document.getElementById('current-page-label').textContent = page
    currentPage = page
  }

  function nextPage() {
    goToPage(currentPage < totalPages ? currentPage + 1 : 1)
  }

  function prevPage() {
    goToPage(currentPage > 1 ? currentPage - 1 : totalPages)
  }
</script>

        <!-- <================================== MAP ================================> -->
    <div class="h-screen ">
      <h1 class="font-bold text-2xl flex justify-center text-center items-center">Our Locations</h1>
      <div id="map"  style="width: 100%; height: 400px;" class="grid  gap-4 p-8 md:grid-cols-2">
        <div>
            <img src="/Img/building-12.jpg" alt="">
        </div>
        <div>
          <h1>Location 1</h1>
            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Repellat, aliquid. Illo, repudiandae sit nesciunt nisi numquam ut suscipit dicta aliquid quis aperiam sequi non explicabo cupiditate. Corrupti nostrum possimus repudiandae?</p>
        </div>

      </div>
    </div>



  </body>
</html>