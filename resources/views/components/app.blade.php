<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Layout</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white">

    <!-- HEADER -->
    <nav class="bg-gray-100 border-b border-gray-300">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">

                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <span class="text-xl font-bold text-gray-800">Galal</span>
                </div>

                <!-- Menu -->
                <ul class="hidden md:flex items-center space-x-6">
                    <li class="cursor-pointer font-semibold text-gray-700 hover:text-blue-600">Home</li>
                    <li class="cursor-pointer font-semibold text-gray-700 hover:text-blue-600">About</li>
                    <li class="cursor-pointer font-semibold text-gray-700 hover:text-blue-600">Contact</li>
                </ul>

                <!-- Mobile Button -->
                <div class="md:hidden">
                    <button id="menuBtn" class="text-gray-700 hover:text-gray-900 focus:outline-none text-2xl">
                        &#9776;
                    </button>
                </div>
            </div>

            <!-- Mobile Dropdown -->
            <div id="mobileMenu" class="hidden md:hidden py-3">
                <ul class="space-y-3">
                    <li class="cursor-pointer font-semibold text-gray-700 hover:text-blue-600">Home</li>
                    <li class="cursor-pointer font-semibold text-gray-700 hover:text-blue-600">About</li>
                    <li class="cursor-pointer font-semibold text-gray-700 hover:text-blue-600">Contact</li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- PAGE CONTENT -->
    {{ $slot }}

    <script>
        const btn = document.getElementById("menuBtn");
        const menu = document.getElementById("mobileMenu");

        btn.addEventListener("click", () => {
            menu.classList.toggle("hidden");
        });
    </script>

</body>
</html>
