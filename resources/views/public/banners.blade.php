<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Banners</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    .carousel-container {
      position: relative;
      height: 40rem;
      overflow: hidden;
    }
    .carousel-slide {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      opacity: 0;
      transition: opacity 1.5s ease;
    }
    .carousel-slide.active {
      opacity: 1;
    }
    .carousel-image {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
  </style>
</head>
<body class="bg-gray-100">

  <!-- Navbar -->
  <header class="bg-white shadow mb-6">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
      <h1 class="text-xl font-bold text-gray-800">My Website</h1>
      <nav class="space-x-4">
        <a href="{{ route('public.banners') }}" class="text-gray-700 hover:text-blue-500">Home</a>
        <a href="/admin/banners" class="text-gray-700 hover:text-blue-500">Admin</a>
      </nav>
    </div>
  </header>

  <!-- Carousel -->
  <section class="relative w-full">
    <div class="carousel-container">
      @foreach($banners as $index => $banner)
        <div class="carousel-slide {{ $index === 0 ? 'active' : '' }}">
          <img src="{{ asset('storage/' . $banner->image) }}" 
               alt="{{ $banner->title }}" 
               class="carousel-image">
          <!-- Optional overlay text per banner -->
          <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center text-center px-6">
            <div class="max-w-3xl text-white">
              <h2 class="text-4xl md:text-5xl font-bold">{{ $banner->title }}</h2>
              <p class="mt-4 text-lg md:text-xl">{{ $banner->description }}</p>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray-800 text-white text-center py-4 mt-10">
    <p>&copy; {{ date('Y') }} My Website. All Rights Reserved.</p>
  </footer>

  <!-- Carousel Script -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const slides = document.querySelectorAll('.carousel-slide');
      let currentSlide = 0;

      function nextSlide() {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
      }

      setInterval(nextSlide, 5000); // 5 seconds per slide
    });
  </script>
</body>
</html>
