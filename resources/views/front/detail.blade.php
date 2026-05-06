@extends('front.base')

@section('content')
    <!-- Back Button -->
    <div class="px-6 py-10">
        <a href="javascript:history.back()"
            class="w-14 h-14 rounded-full bg-black text-white http://127.0.0.1:3000/assets/buku_pergi.png
             flex items-center justify-center hover:opacity-80 transition">

            <i class="ri-arrow-left-line text-2xl"></i>

        </a>
    </div>

    <!-- Detail -->
    <section class="px-8 md:px-10 pb-16 font-['Poppins']">
        <div class="max-w-7xl mx-auto">

            <!-- Top -->
            <div class="flex flex-col lg:flex-row gap-10 items-start">

                <!-- Left -->
                <div class="flex-1 w-full">

                    <!-- 01 Book -->
                    <div class="flex flex-col md:flex-row gap-8">

                        <!-- Cover -->
                        <div class="flex justify-center pb-8">
                            <img src="{{ asset('storage/' . $books->cover) }}" alt="" class="w-72 rounded-2xl shadow-md object-cover">
                        </div>

                        <!-- Info -->
                        <div class="flex-1 md:px-8 md:py-16">

                            <!-- Title -->
                            <div>
                                <h1 class="text-4xl font-semibold text-gray-900">
                                    {{ $books->title }}
                                </h1>

                                <p class="text-gray-500 mt-1">
                                    by {{ $books->author }}
                                </p>
                            </div>

                            <!-- Stock -->
                            <div
                                class="mt-5 inline-flex items-center gap-2 bg-green-100 text-green-700 text-sm px-4 py-2 rounded-full">
                                <div class="w-2 h-2 rounded-full bg-green-600"></div>
                                {{ $books->stock }} available
                            </div>

                            <!-- Action -->
                            <div class="flex items-center gap-6 pt-6">

                                <div class="w-px h-7 bg-gray-300"></div>

                                <button class="flex items-center gap-3 text-gray-800">
                                    <i class="ri-share-line text-2xl"></i>
                                    <span>Share</span>
                                </button>

                            </div>

                            <!-- Button -->
                            <button
                                class="mt-10 bg-[#15A280] hover:bg-[#2AC9A3] transition text-white px-6 py-3 rounded-xl">
                                Borrow Book
                            </button>

                        </div>
                    </div>

                    <!-- 02 Description -->
                    <div class="mt-10 bg-white border border-gray-200 rounded-2xl p-7">

                        <h2 class="text-lg font-semibold text-gray-900 mb-6 font-['DM_Mono'] underline underline-offset-4">
                            About This Book
                        </h2>

                        <p id="desc"
                            class="text-gray-600 leading-8 text-[15px] line-clamp-4 transition-all duration-300">

                            {{ $books->description }}
                        </p>

                        <!-- Read More -->
                        <button id="toggleBtn" class="mt-3 text-sm text-black font-medium hover:underline">
                            Read More
                        </button>

                    </div>

                    <!-- 03 Book Detail -->
                    <div class="mt-6 bg-white border border-gray-200 rounded-2xl p-7">

                        <h2 class="text-lg font-semibold text-gray-900 mb-6 font-['DM_Mono'] underline underline-offset-4">
                            Book Detail
                        </h2>

                        <div class="divide-y divide-gray-100">

                            <div class="grid grid-cols-2 py-4">
                                <p class="text-gray-400 text-sm">Author</p>
                                <p class="text-gray-800">{{ $books->author }}</p>
                            </div>

                            <div class="grid grid-cols-2 py-4">
                                <p class="text-gray-400 text-sm">Publisher</p>
                                <p class="text-gray-800">{{ $books->publisher }}</p>
                            </div>

                            <div class="grid grid-cols-2 py-4">
                                <p class="text-gray-400 text-sm">Publication Year</p>
                                <p class="text-gray-800">{{ $books->year }}</p>
                            </div>

                            <div class="grid grid-cols-2 py-4">
                                <p class="text-gray-400 text-sm">Category</p>
                                <p class="text-gray-800">{{ $books->category->name }}</p>
                            </div>

                            <div class="grid grid-cols-2 py-4">
                                <p class="text-gray-400 text-sm">Stock</p>
                                <p class="text-green-600 font-medium">{{ $books->stock }} available</p>
                            </div>

                        </div>

                    </div>
                </div>

                <!-- Right -->
                <div class="w-full lg:w-[340px] space-y-5">

                    <!-- Form -->
                    @if ($books->stock > 0)
                        <form action="{{ route('book.borrow.front', $books->id) }}" method="POST">
                            @csrf
                            <div class="relative rounded-2xl bg-cover bg-center min-h-[170px] items-center justify-center p-6"
                                style="background-image:url('{{ asset('assets/category.png') }}')">

                                <h2
                                    class="font-['DM_Mono'] text-xl pb-10 pt-5 font-semibold underline underline-offset-4 text-white text-center">
                                    Borrow Form
                                </h2>

                                <div class="space-y-4">
                                    <div>
                                        <label class="text-sm text-white block mb-2">
                                            Full Name
                                        </label>

                                        <input type="text" name="name" placeholder="Ex. Faiha Wanda" value="{{ old('name') }}"
                                            class="w-full text-white border border-white rounded-xl px-4 py-3 outline-none focus:border-white text-sm placeholder:text-white/50">
                                            @error('name')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="text-sm text-white block mb-2">
                                            WhatsApp Number
                                        </label>

                                        <input type="text" name="number" placeholder="contoh: 0812xxxx" value="{{ old('number') }}"
                                            class="w-full text-white border border-white rounded-xl px-4 py-3 outline-none focus:border-white text-sm placeholder:text-white/50">
                                        @error('number')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="text-sm text-white block mb-2">
                                            Borrow Duration
                                        </label>

                                        <select name="duration" 
                                            class="w-full text-white border border-gray-200 rounded-xl px-4 py-3 outline-none focus:border-white text-sm placeholder:text-white/50">
                                            <option value="3">7 Days</option>
                                            <option value="7">14 Days</option>
                                            <option value="14">30 Days</option>
                                        </select>
        
                                    </div>

                                    <button type="submit"
                                        class="w-full bg-[#6635DC] hover:bg-[#5023BC] transition text-white py-3 rounded-xl">
                                        Submit Borrow Request
                                    </button>

                                </div>
                            </div>
                        </form>
                    @else
                        <p>Buku Habis</p>
                    @endif


                    <!-- Steps -->
                    <div class="relative rounded-2xl bg-cover bg-center min-h-[170px] items-center justify-center p-6"
                        style="background-image:url('{{ asset('assets/categories.png') }}')">

                        <h2
                            class="font-['DM_Mono'] text-xl pb-10 pt-5 font-semibold underline underline-offset-4 text-white text-center">
                            Pickup Instructions
                        </h2>

                        <div class="space-y-4 text-sm text-white pb-5">

                            <div class="flex items-start gap-3">
                                <div
                                    class="w-6 h-6 rounded-full bg-white text-[#FC793E] flex items-center justify-center text-xs font-semibold">
                                    1
                                </div>

                                <p>Fill out the book borrowing form</p>
                            </div>

                            <div class="flex items-start gap-3">
                                <div
                                    class="w-6 h-6 rounded-full bg-white text-[#FC793E] flex items-center justify-center text-xs font-semibold">
                                    2
                                </div>

                                <p>Wait for confirmation from the library admin</p>
                            </div>

                            <div class="flex items-start gap-3">
                                <div
                                    class="w-6 h-6 rounded-full bg-white text-[#FC793E] flex items-center justify-center text-xs font-semibold">
                                    3
                                </div>

                                <p>Come and pick up the book according to the schedule</p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </div>
    </section>

    {{-- Alert --}}
    @if (session('borrow_success'))
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">

      <!-- Modal -->
      <div class="bg-white w-full max-w-md rounded-3xl p-8 text-center relative">
    
        <!-- Icon -->
        <div class="w-20 h-20 bg-gray-200 mx-auto mb-4 rounded-lg"></div>
    
        <!-- Title -->
        <h2 class="text-xl font-semibold underline underline-offset-4 font-['DM_Mono'] mb-2">
          Borrowing Successful!
        </h2>
    
        <!-- Subtitle -->
        <p class="text-gray-600 text-sm mb-6">
          Show the code below to the librarian to collect your book
        </p>
    
        <!-- Loan Code Box -->
        <div class="border-2 border-gray-300 rounded-2xl p-5 mb-6">
          <p class="text-gray-400 text-xs mb-2">LOAN CODE</p>
          <p class="text-lg tracking-widest font-semibold">
            {{ session('borrow_duration') }}
          </p>
        </div>
    
        <!-- Detail -->
        <div class="text-left divide-y divide-gray-200 mb-6">
    
          <div class="flex justify-between py-3">
            <span class="text-gray-400">Name</span>
            <span class="text-gray-800 font-medium">{{ session('name') }}</span>
          </div>
    
          <div class="flex justify-between py-3">
            <span class="text-gray-400">Book</span>
            <span class="text-gray-800 font-medium">{{ session('book') }}</span>
          </div>
    
          <div class="flex justify-between py-3">
            <span class="text-gray-400">Duration</span>
            <span class="text-gray-800 font-medium">3 Days</span>
          </div>
    
          <div class="flex justify-between py-3">
            <span class="text-gray-400">Return By</span>
            <span class="text-red-500 font-semibold">May 8, 2026</span>
          </div>
    
        </div>
    
        <!-- Button -->
        <button class="w-full py-3 rounded-xl bg-gradient-to-r from-purple-500 to-indigo-500 text-white font-medium hover:opacity-90 transition">
          Got it, Close
        </button>
    
      </div>
    </div>
    @endsession
    
   
@endsection
