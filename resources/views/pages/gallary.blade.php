<!-- <section class="bg-white dark:bg-gray-900"> -->
<section id="gallary" class="bg-gradient-to-b from-gray-50 to-white dark:from-gray-900 dark:to-gray-800">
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
        <img src="{{ asset('18.jpg') }}"
             class="absolute block w-full h-full object-cover" alt="">
      </div>
      <!-- Item 2 -->
      <div class="hidden duration-700 ease-in-out" data-carousel-item>
        <img src="{{ asset('19.jpg') }}"
             class="absolute block w-full h-full object-cover" alt="">
      </div>
   
     
    </div>

    <!-- Controls -->
    <!-- <div class="absolute inset-0 flex justify-between items-center px-6">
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
    </div> -->
  </div>
</section>