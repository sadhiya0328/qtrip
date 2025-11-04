<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $details['name'] ?? 'Adventure Details' }} | QTrip</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans">

    <!-- Navbar -->
    <nav class="flex items-center justify-between bg-gray-100 px-8 py-4 shadow">
        <h1 class="text-3xl font-bold text-black">QTrip</h1>
        <div class="space-x-6">
            <a href="{{ url('/') }}" class="text-gray-700 hover:text-blue-600 font-medium">Home</a>
            <a href="#" class="text-gray-700 hover:text-blue-600 font-medium">Explore</a>
        </div>
    </nav>

    <!-- Main Section -->
  <section class="px-10 py-10 grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Left: Images + Details -->
    <div class="lg:col-span-2 bg-white rounded-lg p-6 shadow">

      <!-- Place Title -->
      <h2 class="text-3xl font-semibold text-gray-800 mb-4">
        {{ $details['name'] ?? 'Adventure Name' }}
      </h2>

      <!-- Images Layout -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <!-- Big Image on Left -->
        <div class="md:col-span-2">
          <img src="{{ $details['images'][0] ?? '' }}" 
              alt="Main Image" 
              class="rounded-lg w-full h-[500px] object-cover">
        </div>

        <!-- Two small stacked images -->
        <div class="grid grid-rows-2 gap-4">
          <img src="{{ $details['images'][1] ?? '' }}" 
              alt="Small Image 1" 
              class="rounded-lg w-full h-[240px] object-cover">
          <img src="{{ $details['images'][2] ?? '' }}" 
              alt="Small Image 2" 
              class="rounded-lg w-full h-[240px] object-cover">
        </div>
      </div>
            <!-- Details -->
            <h1 class="text-4xl font-bold mb-2">{{ $details['name'] }}</h1>
            <h3 class="text-xl text-gray-600 mb-4">{{ $details['subtitle'] }}</h3>

            <h2 class="text-2xl font-semibold mb-2">About the Experience</h2>
            <p class="text-gray-700 leading-relaxed mb-6">{{ $details['content'] }}</p>

            <p class="text-xl font-semibold text-gray-800 mb-2">Cost Per Head: ₹{{ $details['costPerHead'] ?? 'N/A' }}</p>
        </div>

        <!-- Right: Sold Out Card -->
        <div class="bg-white border rounded-lg p-6 h-fit shadow">
            <h2 class="text-2xl font-bold text-red-600 mb-2">
                {{ $details['available'] ? 'Available!' : 'Sold out !' }}
            </h2>
            <p class="text-gray-600">
                @if(!$details['available'])
                    This adventure is currently sold out. But there is a lot more to 
                    <a href="{{ url('/place/' . strtolower($details['id'] ?? '')) }}" class="text-orange-500 hover:underline">explore</a>.
                @else
                    Hurry up! Limited slots left. Book soon!
                @endif
            </p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center py-6 bg-gray-100 text-gray-500 text-lg mt-10">
        © QTrip 2020
    </footer>

</body>
</html>
