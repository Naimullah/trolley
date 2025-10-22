<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Sayar Car Wash — Trolley Products</title>
    <script src="https://cdn.tailwindcss.com"></script>
      <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
      <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
         <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</head>
<body class="bg-gray-100 text-gray-900">
<header class="bg-white shadow-md py-4">
    <div class="container mx-auto flex justify-between items-center px-6">
        <!-- <a href="/"><h1 class="text-xl font-bold">Brand</h1></a> -->
      <a href="/">
    <h1 class="text-xl font-bold" style="display: flex; align-items: center;">
        <span style="margin-right: 10px;">
            <img src="{{ asset('build/assets/trolley.jpg') }}" alt="Logo" style="width: 30px; height: auto;">
        </span>
        Sayar Car Wash
    </h1>
</a>
        <nav>
            <ul class="flex space-x-6">
                <li><a href="/about" class="hover:text-blue-500">About Us</a></li>
                <li><a href="/product" class="hover:text-blue-500">Product</a></li>
                <li><a href="/gallary" class="hover:text-blue-500">Gallary</a></li>
                <li><a href="/contact" class="hover:text-blue-500">Contact Us</a></li>
            </ul>
        </nav>
    </div>
</header>



<!-- <section class="bg-white dark:bg-gray-900"> -->
  <section class="bg-gradient-to-b from-gray-50 to-white dark:from-gray-900 dark:to-gray-800">
  <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
    <div class="max-w-screen-lg mx-auto text-gray-500 sm:text-lg dark:text-gray-400 text-center">
      <h2 class="mb-4 text-4xl tracking-tight font-bold text-gray-900 dark:text-white">
        Powering innovation at <span class="font-extrabold">200,000+</span> companies worldwide
      </h2>
    </div>
  </div>

  <!-- Full-width Carousel -->
  <div id="custom-controls-gallery" class="relative w-full" data-carousel="slide">
    <div class="relative h-64 sm:h-80 md:h-[500px] overflow-hidden">
      <!-- Item 1 -->
      <div class="hidden duration-700 ease-in-out" data-carousel-item="active">
        <img src="https://flowbite.s3.amazonaws.com/docs/gallery/square/image-1.jpg"
             class="absolute block w-full h-full object-cover" alt="">
      </div>
      <!-- Item 2 -->
      <div class="hidden duration-700 ease-in-out" data-carousel-item>
        <img src="https://flowbite.s3.amazonaws.com/docs/gallery/square/image-2.jpg"
             class="absolute block w-full h-full object-cover" alt="">
      </div>
      <!-- Item 3 -->
      <div class="hidden duration-700 ease-in-out" data-carousel-item>
        <img src="https://flowbite.s3.amazonaws.com/docs/gallery/square/image-3.jpg"
             class="absolute block w-full h-full object-cover" alt="">
      </div>
      <!-- Item 4 -->
      <div class="hidden duration-700 ease-in-out" data-carousel-item>
        <img src="https://flowbite.s3.amazonaws.com/docs/gallery/square/image-4.jpg"
             class="absolute block w-full h-full object-cover" alt="">
      </div>
      <!-- Item 5 -->
      <div class="hidden duration-700 ease-in-out" data-carousel-item>
        <img src="https://flowbite.s3.amazonaws.com/docs/gallery/square/image-5.jpg"
             class="absolute block w-full h-full object-cover" alt="">
      </div>
    </div>

    <!-- Controls -->
    <div class="absolute inset-0 flex justify-between items-center px-6">
      <button type="button"
              class="flex justify-center items-center h-10 w-10 rounded-full bg-gray-100/80 hover:bg-gray-200 dark:bg-gray-800/70 dark:hover:bg-gray-700 focus:outline-none"
              data-carousel-prev>
        <svg class="w-5 h-5 text-gray-700 dark:text-gray-200" xmlns="http://www.w3.org/2000/svg" fill="none"
             viewBox="0 0 14 10">
          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M13 5H1m0 0 4 4M1 5l4-4"/>
        </svg>
      </button>
      <button type="button"
              class="flex justify-center items-center h-10 w-10 rounded-full bg-gray-100/80 hover:bg-gray-200 dark:bg-gray-800/70 dark:hover:bg-gray-700 focus:outline-none"
              data-carousel-next>
        <svg class="w-5 h-5 text-gray-700 dark:text-gray-200" xmlns="http://www.w3.org/2000/svg" fill="none"
             viewBox="0 0 14 10">
          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M1 5h12m0 0L9 1m4 4L9 9"/>
        </svg>
      </button>
    </div>
  </div>

  <!-- CTA below the carousel -->
  <div class="text-center mt-6">
    <a href="#"
       class="inline-flex items-center font-medium text-primary-600 hover:text-primary-800 dark:text-primary-500 dark:hover:text-primary-700">
      Learn more
      <svg class="ml-1 w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
           xmlns="http://www.w3.org/2000/svg">
        <path fill-rule="evenodd"
              d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
              clip-rule="evenodd"></path>
      </svg>
    </a>
  </div>
</section>
<section class="bg-white dark:bg-gray-900">
    <div class="gap-16 items-center py-8 px-4 mx-auto max-w-screen-xl lg:grid lg:grid-cols-2 lg:py-16 lg:px-6">
        <div class="font-light text-gray-500 sm:text-lg dark:text-gray-400">
            <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white"> Sayer Car Wash</h2>
            <p class="mb-4">Car Cleanliness, Peace of Mind</p>
            <p>We are strategists, designers and developers. Innovators and problem solvers. Small enough to be simple and quick.</p>
        </div>
        <div class="grid grid-cols-2 gap-4 mt-8">
            <img class="w-full rounded-lg" src="https://flowbite.s3.amazonaws.com/blocks/marketing-ui/content/office-long-2.png" alt="office content 1">
            <img class="mt-4 w-full lg:mt-10 rounded-lg" src="https://flowbite.s3.amazonaws.com/blocks/marketing-ui/content/office-long-1.png" alt="office content 2">
        </div>
    </div>
</section>
<!-- <section class="bg-white dark:bg-gray-900"> -->
 <section class="bg-gradient-to-b from-gray-50 to-white dark:from-gray-900 dark:to-gray-800">
    <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
    <div class="max-w-screen-lg mx-auto text-gray-500 sm:text-lg dark:text-gray-400 text-center">
            <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white"> About Us</h2>
            
            <p>We provide high-quality mobile car wash and detailing trolleys that make cleaning fast, organized, and professional. Our trolleys are designed with strong materials, smooth wheels, and ergonomic storage to help you work efficiently anywhere..</p>
        </div>
       
    </div>
</section>

<!-- <main class="hero-container mx-auto mt-10 px-6 text-center">
    <h1 class="text-3xl font-bold">Sayar Car Wash</h1>
    <p >Car Cleanliness, Peace of Mind</p>
    <a href="#products" class="btn">View Products</a>
</main> -->
<main class=" mx-auto mt-10 px-6 text-center">
 <h2 class="about-heading">About Us</h2>
     <p>We provide high-quality mobile car wash and detailing trolleys that make cleaning fast, organized, and professional. Our trolleys are designed with strong materials, smooth wheels, and ergonomic storage to help you work efficiently anywhere.</p>

</main>
<footer class="mt-10 py-6 bg-white text-center shadow-md">
    <p class="text-gray-600">&copy; 2025 Brand. All rights reserved.</p>
</footer>
</body>
</html>