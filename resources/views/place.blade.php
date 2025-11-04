<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ucfirst($city) }} Adventures | QTrip</title>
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

    <!-- Adventures List -->
    <section class="px-10 py-10">
        <h1 class="text-4xl font-extrabold mb-2">Explore all adventures</h1>
        <p class="text-lg text-gray-600 mb-10">Here's a list of adventures in {{ ucfirst($city) }}</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach ($places as $place)
                <a href="{{ url('/details/' . $place['id']) }}">
                    <div class="bg-white rounded-xl overflow-hidden shadow-md  hover:scale-105 transition-transform hover:shadow-lg transition-all duration-300 cursor-pointer">
                        <img src="{{ $place['image'] }}" alt="{{ $place['name'] }}" class="w-full h-[300px] object-cover">
                        <div class="p-4 flex justify-between items-center">
                            <h2 class="text-lg font-semibold">{{ $place['name'] }}</h2>
                            <p class="text-gray-700 font-bold">₹{{ number_format($place['costPerHead']) }}</p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center py-6 bg-gray-100 text-gray-500 text-lg mt-10">
        © QTrip 2020
    </footer>

</body>
</html>
