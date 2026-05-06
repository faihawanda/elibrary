@extends('front.base')

@section('content')
    <!-- Hero Section -->
    <section class="px-4 pb-10 md:pb-14">
        <div
            class="relative rounded-2xl bg-cover bg-center min-h-[400px] flex items-center justify-center text-center mb-3 group
        md:min-h-[650px]" style="background-image: url('{{ asset("assets/hero.png") }}')">

            <!-- Content -->
            <div class="relative z-10 text-white px-7">

                <h1
                    class="text-[32px] font-['DM_Mono'] pb-5 leading-tight font-bold tracking-tight
                          md:text-6xl md:pb-10">

                    <span class="inline-block transition duration-300 hover:-translate-y-1 hover:text-white/80">
                        Discover
                    </span>

                    <span class="inline-block transition duration-300 hover:-translate-y-1 hover:text-white/80">
                        Knowledge
                    </span>

                    <br class="hidden md:block">

                    <span class="inline-block transition duration-300 hover:-translate-y-1 hover:text-white/80">
                        Without Limits
                    </span>

                </h1>

                <p class="font-['Poppins'] text-xs  pb-14 max-w-md mx-auto
                md:text-base md:pb-20">
                    Check availability, get recommendations, and <br>borrow from our library in just a few clicks.
                </p>

                <a href="{{ route('books.index') }}"
                    class="font-['Poppins'] bg-white text-black py-2 px-5 rounded-full text-sm 
                transition-all duration-300 hover:scale-105 hover:shadow-xl hover:-translate-y-1 active:scale-95
                md:text-[17px] md:py-3 md:px-6">
                    Check Our Books >
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 md:gap-3 gap-1">

            <!-- 01 Books Available -->
            <div
                class="relative rounded-2xl overflow-hidden bg-[url('{{ ("assets/books_available.png") }}')] bg-cover bg-center min-h-[200px] flex items-center justify-center text-center mb-3
                        md:min-h-[250px]" style="background-image: url('{{ asset("assets/books_available.png") }}')">
                        

                <!-- Content -->
                <div class="relative z-10 text-white px-7 font-['DM_Mono'] group cursor-pointer">
                    <!-- Number -->
                    <h1
                        class="text-6xl md:text-7xl pb-2 leading-tight font-bold transition-all duration-300 group-hover:scale-110 group-hover:-translate-y-1">
                        <span class="inline-block text-white">300</span>
                        <span class="inline-block group-hover:rotate-12 transition duration-300">+</span>
                    </h1>

                    <!-- Text -->
                    <p
                        class="text-base md:text-xl max-w-md mx-auto tracking-wide text-white/80 transition duration-300 group-hover:text-white">
                        Books Available
                    </p>
                </div>

            </div>

            <!-- 02 Categories -->
            <div
                class="relative rounded-2xl overflow-hidden bg-[url('assets/categories.png')] bg-cover bg-center min-h-[200px] flex items-center justify-center text-center mb-3
                        md:min-h-[250px]" style="background-image: url('{{ asset("assets/categories.png") }}')">

                <!-- Content -->
                <div class="relative z-10 text-white px-7 font-['DM_Mono'] group cursor-pointer">
                    <!-- Number -->
                    <h1
                        class="text-6xl md:text-7xl pb-2 leading-tight font-bold transition-all duration-300 group-hover:scale-110 group-hover:-translate-y-1">
                        <span class="inline-block text-white">20</span>
                        <span class="inline-block group-hover:rotate-12 transition duration-300">+</span>
                    </h1>

                    <!-- Text -->
                    <p
                        class="text-base md:text-xl max-w-md mx-auto tracking-wide text-white/80 transition duration-300 group-hover:text-white">
                        Categories
                    </p>
                </div>

            </div>

            <!-- 03 Activer Borrowers -->
            <div
                class="relative rounded-2xl overflow-hidden bg-[url('assets/active_borrowers.png')] bg-cover bg-center min-h-[200px] flex items-center justify-center text-center mb-3
                        md:min-h-[250px]" style="background-image: url('{{ asset("assets/active_borrowers.png") }}')">

                <!-- Content -->
                <div class="relative z-10 text-white px-7 font-['DM_Mono'] group cursor-pointer">
                    <!-- Number -->
                    <h1
                        class="text-6xl md:text-7xl pb-2 leading-tight font-bold transition-all duration-300 group-hover:scale-110 group-hover:-translate-y-1">
                        <span class="inline-block text-white">100</span>
                        <span class="inline-block group-hover:rotate-12 transition duration-300">+</span>
                    </h1>

                    <!-- Text -->
                    <p
                        class="text-base md:text-xl max-w-md mx-auto tracking-wide text-white/80 transition duration-300 group-hover:text-white">
                        Activer Borrowers
                    </p>
                </div>

            </div>
        </div>

    </section>

    <!-- Our New Books -->
    <section class="px-4 pb-10 md:pb-14">
        <!-- Heading -->
        <div class="text-center">
            <h2
                class="font-['DM_Mono'] text-2xl pb-6 pt-5 font-semibold underline underline-offset-4
            md:text-3xl md:pb-20 md:pt-9">
                Our New Books</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 md:gap-3">
            @forelse ($books as $book)
                <a href="{{ route('book.detail.front', $book->id) }}">
                    <div class="px-4 py-6 font-['Poppins']">
                        <div
                            class="relative bg-gray-200 border-gray-300 rounded-2xl p-6 pl-40 flex items-center group
                            md:pl-56">

                            <!-- Cover (keluar dari card) -->
                            <img src="{{ asset('storage/'. $book->cover) }}" alt="Pergi"
                                class="absolute left-18 bottom-6 -translate-x-1/2 w-28 h-40 object-cover shadow-lg z-10 transition-all duration-300 ease-in-out group-hover:-translate-y-2
                                md:h-52 md:w-36 md:left-24">

                            <!-- Content -->
                            <div class="text-black md:-ml-5">
                                <h2 class="text-xl font-semibold md:text-[21px]">{{ $book->title }}</h2>
                                <p class="text-sm opacity-90 mb-7 md:text-[15px]">{{ $book->author }}</p>

                                <!-- Tags -->
                                <div class="flex gap-2 mb-4 font-['DM_Mono']">
                                    <span class="bg-[#2d2d2d] text-white text-xs px-3 py-1 rounded-lg md:text-sm">{{ $book->category->name }}</span>
                                </div>
                            </div>

                            <!-- Button kanan -->
                            <div class="ml-auto">
                                <button
                                    class="bg-white text-black w-10 h-10 rounded-full flex items-center justify-center text-xl b-36 absolute top-4 right-4">
                                    <i class="ri-arrow-right-up-line"></i>
                                </button>
                            </div>

                        </div>
                    </div>
                </a>
            @empty
                <p class="no-books">Belum ada buku terbaru saat ini. Cek kembali nanti!</p>
            @endforelse


        </div>
    </section>

    <!-- Category -->
    <section class="min-w-32 px-4 pb-10 md:pb-14">
        <div
            class="relative rounded-2xl overflow-hidden bg-cover bg-center min-h-60 flex items-center justify-center text-center mb-3
        md:min-h-80" style="background-image: url('{{ asset("assets/category.png") }}')">

            <!-- Content -->
            <div class="relative z-10 text-white px-7">
                <!-- Heading -->
                <div>
                    <h2 class="font-['DM_Mono'] text-2xl pb-10 md:text-4xl md:pb-14">Category</h2>
                </div>

                <!-- Slider Wrapper -->
                <div class="group overflow-hidden">
                    <div class="flex gap-4 w-max animate-scroll">

                        <!-- Card -->
                        <div
                            class="min-w-32 h-20 bg-white text-black rounded-xl flex flex-col items-center justify-center
                                   md:min-w-64 md:h-24">
                            <p class="font-['DM_Mono'] text-sm= font-semibold">Novel</p>
                            <span class="bg-purple-100 text-purple-800 text-[10px] py-1 px-2 rounded-full mt-1">80
                                buku</span>
                        </div>

                        <div
                            class="min-w-32 h-20 bg-white text-black rounded-xl flex flex-col items-center justify-center
                                   md:min-w-64 md:h-24">
                            <p class="font-['DM_Mono'] text-sm= font-semibold">Teknologi</p>
                            <span class="bg-purple-100 text-purple-800 text-[10px] py-1 px-2 rounded-full mt-1">80
                                buku</span>
                        </div>

                        <div
                            class="min-w-32 h-20 bg-white text-black rounded-xl flex flex-col items-center justify-center
                                   md:min-w-64 md:h-24">
                            <p class="font-['DM_Mono'] text-sm font-semibold">Sejarah</p>
                            <span class="bg-purple-100 text-purple-800 text-[10px] py-1 px-2 rounded-full mt-1">60
                                buku</span>
                        </div>

                        <div
                            class="min-w-32 h-20 bg-white text-black rounded-xl flex flex-col items-center justify-center
                                   md:min-w-64 md:h-24">
                            <p class="font-['DM_Mono'] text-sm font-semibold">Fiksi</p>
                            <span class="bg-purple-100 text-purple-800 text-[10px] py-1 px-2 rounded-full mt-1">120
                                buku</span>
                        </div>

                        <div
                            class="min-w-32 h-20 bg-white text-black rounded-xl flex flex-col items-center justify-center
                                   md:min-w-64 md:h-24">
                            <p class="font-['DM_Mono'] text-sm font-semibold">Tutorial</p>
                            <span class="bg-purple-100 text-purple-800 text-[10px] py-1 px-2 rounded-full mt-1">80
                                buku</span>
                        </div>

                        <div
                            class="min-w-32 h-20 bg-white text-black rounded-xl flex flex-col items-center justify-center
                                   md:min-w-64 md:h-24">
                            <p class="font-['DM_Mono'] text-sm font-semibold">Komik</p>
                            <span class="bg-purple-100 text-purple-800 text-[10px] py-1 px-2 rounded-full mt-1">60
                                buku</span>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- How to Borrow -->
    <section class="px-4 pb-20">
        <div>
            <!-- Heading -->
            <div class="text-center">
                <h2
                    class="font-['DM_Mono'] text-2xl pb-6 pt-5 font-semibold underline underline-offset-4 md:text-3xl md:pt-10 md:pb-9">
                    How to Borrow
                </h2>
            </div>

            <!-- Content -->
            <section class="grid grid-cols-1 md:grid-cols-3 md:gap-3">
                <!-- Card 1 -->
                <div class="bg-[#F48A5B] rounded-xl p-6 relative text-white mb-3">
                    <span class="font-['DM_Mono'] absolute top-4 right-4 text-white/40 text-3xl font-semibold">01</span>

                    <!-- Icon -->
                    <div class="mb-8 md:mt-36">
                        <i class="ri-git-repository-fill text-5xl md:text-6xl"></i>
                    </div>

                    <!-- Text -->
                    <h3 class="font-['DM_Mono'] font-semibold mb-2 text-2xl md:text-3xl">Choose Book</h3>
                    <p class="font-['Poppins'] text-sm text-white/80 leading-relaxed md:text-base md:mt-5">Browse and
                        select the book you
                        want to borrow from our collection.</p>
                </div>

                <!-- Card 2 -->
                <div class="bg-[#F09167] rounded-xl p-6 relative text-white mb-3">
                    <span class="font-['DM_Mono'] absolute top-4 right-4 text-white/40 text-3xl font-semibold">02</span>

                    <!-- Icon -->
                    <div class="mb-8 md:mt-36">
                        <i class="ri-id-card-fill text-5xl md:text-6xl"></i>
                    </div>

                    <!-- Text -->
                    <h3 class="font-['DM_Mono'] font-semibold mb-2 text-2xl md:text-3xl">Fill Your Data</h3>
                    <p class="font-['Poppins'] text-sm text-white/80 leading-relaxed md:text-base md:mt-5">Enter your
                        personal information to
                        complete the borrowing process.</p>
                </div>

                <!-- Card 3 -->
                <div class="bg-[#EFA07A] rounded-xl p-6 relative text-white mb-3">
                    <span class="absolute top-4 right-4 text-white/40 text-3xl font-semibold">03</span>

                    <!-- Icon -->
                    <div class="mb-8 md:mt-36">
                        <i class="ri-book-open-fill text-5xl md:text-6xl"></i>
                    </div>

                    <!-- Text -->
                    <h3 class="font-['DM_Mono'] font-semibold mb-2 text-2xl md:text-3xl">Pick Up Book</h3>
                    <p class="font-['Poppins'] text-sm text-white/80 leading-relaxed md:text-base md:mt-5">Come to the
                        library and pick up
                        your selected book.</p>
                </div>
            </section>

        </div>
    </section>

    <!-- About & Testimony Section -->
    <div class="md:grid md:grid-cols-3 md:gap-4 px-4 pb-20">

        <!-- About Section -->
        <section class="md:px-0 md:col-span-2">
            <div
                class="relative rounded-2xl overflow-hidden bg-cover bg-center min-h-[555px] flex items-center justify-center mb-3 md:p-8" style="background-image: url('{{ asset("assets/about_us.png") }}')">

                <!-- Content -->
                <div class="relative z-10 text-white px-7">
                    <!-- Heading -->
                    <div class="font-['DM_Mono']">
                        <h2 class="text-4xl pb-10 font-bold">About Us</h2>
                    </div>

                    <!-- Description -->
                    <p class="font-['Poppins'] text-sm leading-relaxed text-white/90 mb-16 md:text-base">
                        iBook is a modern digital library designed to make reading more accessible for everyone. We
                        provide a seamless platform where users can explore, discover, and borrow books anytime,
                        anywhere.

                        Our mission is to remove barriers to knowledge by offering a simple, fast, and user-friendly
                        experience. Whether you’re looking for academic resources or casual reading, iBook is here to
                        support your learning journey.
                    </p>

                    <!-- Contact / Social -->
                    <div class="space-y-3 font-['DM_Mono']">

                        <div class="bg-[#FFB300] rounded-xl px-5 py-4 flex items-center gap-3">
                            <i class="ri-phone-fill text-2xl"></i>
                            <p>+62 812 3456 7890</p>
                        </div>

                        <div class="bg-[#FFB300] rounded-xl px-5 py-4 flex items-center gap-3">
                            <i class="ri-mail-line text-2xl"></i>
                            <p>ibook.elibrary@gmail.com</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Testimoni Section -->
        <section class="md:px-0 pb-10">

            <div
                class="flex gap-4 overflow-x-auto snap-x snap-mandatory scrollbar-hide
                    md:flex-col md:overflow-visible md:snap-none">

                <!-- Card 1 -->
                <div class="min-w-[250px] md:min-w-0 bg-pink-300 p-6 rounded-2xl snap-start md:h-44">
                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-10 h-10 bg-white rounded-full"></div>
                        <div class="font-['DM_Mono']">
                            <p class="text-white text-[17px]">Faiha Wanda</p>
                            <p class="text-[11px] text-white/80">Software Engineer</p>
                        </div>
                    </div>
                    <p class="font-['Poppins'] text-white text-sm">
                        The borrowing process was super easy and fast. I found the book I wanted in just a few minutes. The
                        interface is also really clean and comfortable to use.
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="min-w-[250px] md:min-w-0 bg-pink-300 p-6 rounded-2xl snap-start md:h-44">
                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-10 h-10 bg-white rounded-full"></div>
                        <div class="font-['DM_Mono']">
                            <p class="text-white text-[17px]">Mutiara Khansa</p>
                            <p class="text-[11px] text-white/80">Software Engineer</p>
                        </div>
                    </div>
                    <p class="font-['Poppins'] text-white text-sm">
                        I love how simple this digital library feels. Everything is organized neatly, and the book details
                        are very clear. It makes reading more enjoyable.
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="min-w-[250px] md:min-w-0 bg-pink-300 p-6 rounded-2xl snap-start md:min-w-60">
                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-10 h-10 bg-white rounded-full"></div>
                        <div class="font-['DM_Mono']">
                            <p class="text-white text-[17px]">Adzkia Amada</p>
                            <p class="text-[11px] text-white/80">Software Engineer</p>
                        </div>
                    </div>
                    <p class="font-['Poppins'] text-white text-sm">
                        This platform helped me discover many interesting books without having to search for too long. The
                        borrowing system is practical and beginner-friendly.
                    </p>
                </div>

            </div>
        </section>

    </div>

    <!-- CTA -->
    <section class="px-4 pb-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

            <!-- LEFT SIDE (3 cards) -->
            <div class="flex flex-col gap-3">

                <!-- 01 -->
                <div class="relative rounded-2xl overflow-hidden bg-[#4ED3B4] min-h-[100px] p-6">
                    <div class="flex items-center gap-4">
                        <div class="text-white text-5xl md:text-6xl"><i class="ri-file-user-fill"></i></div>
                        <div class="font-['DM_Mono']">
                            <p class="text-white text-[20px] font-black md:text-2xl">No Account Needed</p>
                            <p class="text-[12px] text-white/80 md:text-xl">Start borrowing instantly</p>
                        </div>
                    </div>
                </div>

                <!-- 02 -->
                <div class="relative rounded-2xl overflow-hidden bg-[#4ED3B4] min-h-[100px] p-6">
                    <div class="flex items-center gap-4">
                        <div class="text-white text-5xl md:text-6xl"><i class="ri-git-repository-fill"></i></div>
                        <div class="font-['DM_Mono']">
                            <p class="text-white text-[20px] font-black md:text-2xl">Completely Free</p>
                            <p class="text-[12px] text-white/80 md:text-xl">Access books for free</p>
                        </div>
                    </div>
                </div>

                <!-- 03 -->
                <div class="relative rounded-2xl overflow-hidden bg-[#4ED3B4] min-h-[100px] p-6">
                    <div class="flex items-center gap-4">
                        <div class="text-white text-5xl md:text-6xl"><i class="ri-hand-heart-fill"></i></div>
                        <div class="font-['DM_Mono']">
                            <p class="text-white text-[20px] font-black md:text-2xl">Simple & Easy</p>
                            <p class="text-[12px] text-white/80 md:text-xl">Easy to use anytime</p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- RIGHT SIDE (CTA) -->
            <div
                class="relative rounded-2xl overflow-hidden 
             bg-cover bg-center 
            min-h-[300px] flex items-center justify-center text-center" style="background-image: url('{{ asset("assets/hero.png") }}')">

                <div class="relative z-10 text-white px-7">
                    <h1 class="text-4xl md:text-5xl font-['DM_Mono'] pb-10 leading-tight font-bold">
                        Choose Your <br class="hidden md:block"> Book, Now!
                    </h1>

                    <a href="allbooks.html"
                        class="font-['Poppins'] bg-white text-black py-2 px-5 rounded-full text-sm 
                transition-all duration-300 hover:scale-105 hover:shadow-xl hover:-translate-y-1 active:scale-95
                md:text-[17px] md:py-3 md:px-6">
                        Check Our Books >
                    </a>
                </div>

            </div>

        </div>
    </section>

    <!-- Location -->
    <section class="p-6 pb-10">
        <div class="bg-[#8B5CF6] rounded-2xl px-4 py-5 text-white min-h-[300px]">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-7 m-4">
                <!-- Map -->
                <div class="overflow-hidden rounded-xl ">
                    <iframe src="https://www.google.com/maps?q=IDN+Boarding+School+Akhwat&output=embed"
                        class="w-full h-[300px] border-0" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>

                <!-- Content -->
                <div class="px-3 m-5">
                    <h2 class="font-['DM_Mono'] text-4xl font-semibold mb-5 ">
                        Our Location
                    </h2>

                    <p class="font-['Poppins'] text-white/90 leading-relaxed mb-10">
                        Visit our e-library center and enjoy a comfortable space for reading and borrowing books.
                    </p>

                    <!-- Information -->
                    <div class="space-y-3 font-['DM_Mono'] mb-3">

                        <!-- Address -->
                        <div class="bg-white/10 rounded-xl px-5 py-4 items-center gap-3">
                            <p class="text-white/50">Address</p>
                            <p class="">SMK IDN Boarding School Akhwat</p>
                        </div>

                        <!-- Operational Hours -->
                        <div class="bg-white/10 rounded-xl px-5 py-4 items-center gap-3">
                            <p class="text-white/50">Operational Hours</p>
                            <p>08:00 AM – 05:00 PM</p>
                        </div>
                    </div>
                </div>
            </div>

    </section>

    <!-- Footer -->
    <footer class="px-6">
        <div class="bg-[#FFBC37] text-white rounded-t-2xl p-8">

            <!-- 01 Section | Logo -->
            <div class="mb-10">
                <img src="/assets/logo_ibook_putih.png" alt="" class="w-32 mb-2">

                <p class="font-['Poppins'] text-white/70 leading-relaxed max-w-sm">
                    Discover, borrow, and enjoy books anytime with a simple and modern digital library experience.
                </p>
            </div>

            <!-- 02 Section | Links -->
            <div class="grid grid-cols-2 gap-6 mb-8">

                <!-- Navigation -->
                <div>
                    <h3 class="font-['DM_Mono'] font-semibold mb-3 text-lg">
                        Navigation
                    </h3>

                    <ul class="space-y-2 text-white/70 font-['Poppins']">
                        <li><a href="#" class="hover:text-white transition">Home</a></li>
                        <li><a href="#" class="hover:text-white transition">Category</a></li>
                        <li><a href="#" class="hover:text-white transition">About</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h3 class="font-['DM_Mono'] font-semibold mb-3 text-lg">
                        Contact
                    </h3>

                    <ul class="font-['Poppins'] space-y-2 text-white/70">
                        <li>ibook.elibrary@gmail.com</li>
                        <li>+62 812 3456 7890</li>
                        <li>@elibrary.id</li>
                    </ul>
                </div>

            </div>

            <!-- 03 Section | Social Media -->
            <div class="flex gap-3 mb-8">

                <a href="#"
                    class="w-11 h-11 rounded-full bg-white/10 flex items-center justify-center hover:bg-white hover:text-black transition">
                    <i class="ri-instagram-fill"></i>
                </a>

                <a href="#"
                    class="w-11 h-11 rounded-full bg-white/10 flex items-center justify-center hover:bg-white hover:text-black transition">
                    <i class="ri-twitter-fill"></i>
                </a>

                <a href="#"
                    class="w-11 h-11 rounded-full bg-white/10 flex items-center justify-center hover:bg-white hover:text-black transition">
                    <i class="ri-facebook-fill"></i>
                </a>

            </div>

            <!-- 04 Section -->
            <div class="border-t border-white/10 pt-5 flex items-center justify-between font-['DM_Mono']">

                <p class="text-sm text-white/50">
                    © 2026 E-Library
                </p>

                <p class="text-sm text-white/50">
                    Made with ♡
                </p>

            </div>

        </div>

    </footer>
@endsection
