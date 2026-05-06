<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iBook | E-Library Website</title>
    <link rel="shortcut icon" href="assets/logo.png" type="image/x-icon">
    <!-- CSS -->
    <link rel="stylesheet" href="src/output.css">
    <!-- Remixicon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Mono:ital,wght@0,300;0,400;0,500;1,300;1,400;1,500&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/css/landing.css', 'resources/js/app.js'])
</head>

<body>
    <!-- Navbar -->
    <header>
        <nav class="relative pt-4 pb-3 px-7">
            <div class="flex justify-between items-center font-['Poppins']">
                <!-- [Kiri] -->
                <div class="flex items-center gap-3 md:gap-5 pt-1">
                    <!-- Logo -->
                    <div>
                        <a href="index.html">
                            <img src="{{ asset("/assets/logo_ibook.png") }}" alt="Logo iBook" class="w-16 md:w-24">
                        </a>
                    </div>

                    <!-- Navbar Dropdown -->
                    <div class="relative z-50">
                        <button onclick="toggleDropdown()"
                            class="flex items-center gap-2 text-black md:text-xl md:pt-1">Menu

                            <!-- Arrow -->
                            <svg id="arrow" class="w-4 h-4 transition-transform duration-200" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>

                        </button>

                        <!-- Dropdown Menu -->
                        <div id="dropdownMenu"
                            class="hidden absolute mt-2 w-40 bg-white border rounded-lg shadow-md z-50 md:text-xl">
                            <a href="{{ route('welcome') }}" class="block px-4 py-2 md:px-5 md:py-3 hover:bg-gray-100">Home</a>
                            <a href="{{ route('books.index') }}"
                                class="block px-4 py-2 md:px-5 md:py-3 hover:bg-gray-100">Category</a>
                            <a href="#" class="block px-4 py-2 md:px-5 md:py-3 hover:bg-gray-100">About</a>
                        </div>
                    </div>

                </div>

                <!-- [Kanan] -->
                <div>
                    <a href="{{ route('login') }}">
                    <button
                        class="text-[13px] bg-black rounded-full py-2 px-4 text-white m4 md:text-base md:py-3 md:px-5">
                        Admin Login
                    </button>
                </a>
                </div>
            </div>
        </nav>
    </header>

    @yield('content')

    <!-- JS -->
    <script>
        function toggleDropdown() {

            const menu = document.getElementById('dropdownMenu');
            const arrow = document.getElementById('arrow');

            menu.classList.toggle('hidden');
            arrow.classList.toggle('rotate-180');

        }

        const desc = document.getElementById("desc");
        const toggleBtn = document.getElementById("toggleBtn");

        let expanded = false;

        toggleBtn.addEventListener("click", () => {
            expanded = !expanded;

            if (expanded) {
                desc.classList.remove("line-clamp-4");
                toggleBtn.textContent = "Tampilkan lebih sedikit";
            } else {
                desc.classList.add("line-clamp-4");
                toggleBtn.textContent = "Baca selengkapnya";
            }
        });
    </script>
</body>

</html>
