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
            <img src="{{ asset('trolley.jpg') }}" alt="Logo" style="width: 30px; height: auto;">
        </span>
            Sayar Car Wash
     </h1>
    </a>
        <nav>
            <ul class="flex space-x-6">
                <!-- <li><a href="{{ route('about') }}"class="hover:text-blue-500">About Us</a></li> -->
                <li><a href="{{ url('/#about') }}" class="hover:text-blue-500">About Us</a></li>
                <!-- <li><a href="{{ route('about') }}" class="hover:text-blue-500">About Us</a></li> -->
                <li><a href="{{url('/#product')}}" class="hover:text-blue-500">Product</a></li>
                <li><a href="{{url('/#gallary')}}" class="hover:text-blue-500">Gallary</a></li>
                <li><a href="{{ url('/#contact') }}" class="hover:text-blue-500">Contact Us</a></li>
            </ul>
        </nav>
    </div>
</header>

@include('pages.gallary');

  <!-- CTA below the carousel -->
 <!-- <section class="relative bg-gradient-to-b from-white to-gray-50 dark:from-gray-900 dark:to-gray-800"> -->
@include('pages.product');

  
@include('pages.about');


@include('pages.contact');


<footer class="mt-10 py-6 bg-white text-center shadow-md">
    <p class="text-gray-600">&copy; 2025 Brand. All rights reserved.</p>
</footer>
</body>
</html>