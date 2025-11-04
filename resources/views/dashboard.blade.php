<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QTrip Dashboard</title>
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

    <!-- Hero Section -->
    <section class="relative w-full h-[500px] flex flex-col justify-center items-center text-white"
        style="background-image: url('https://images.wallpaperscraft.com/image/single/bridge_buildings_lights_430696_1920x1080.jpg');
               background-size: cover; background-position: center;">
        <div class="absolute inset-0 bg-black opacity-50"></div>

        <div class="relative z-10 text-center px-4">
            <h1 class="text-5xl font-bold mb-4">Welcome to QTrip</h1>
            <p class="text-xl mb-8">Explore the world with fantastic places to venture around</p>
            <input type="text" placeholder="Search a City"
                class="w-[90%] md:w-[60%] rounded-2xl px-10 py-4 text-gray-800 text-lg focus:outline-none shadow-lg" />
        </div>
    </section>

    <!-- Cities Section -->
    <section class="py-16 px-10 bg-white">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-10">
            @foreach ($cities as $city)
                <a href="{{ url('/place/' . strtolower($city['id'])) }}">
                    <div class="relative rounded-xl overflow-hidden shadow-lg hover:scale-105 transition-transform duration-300 cursor-pointer">
                        <img src="{{ $city['image'] }}" alt="{{ $city['city'] }}" class="w-full h-[400px] object-cover">
                        <div class="absolute inset-0 bg-black bg-opacity-40 flex flex-col justify-end items-center text-center pb-8 text-white">
                            <h2 class="text-2xl font-bold tracking-wide">{{ strtoupper($city['city']) }}</h2>
                            <p class="text-lg mt-2">{{ $city['description'] }}</p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center py-6 bg-gray-100 text-gray-500 text-lg">
        © QTrip 2020
    </footer>

</body>
</html>
