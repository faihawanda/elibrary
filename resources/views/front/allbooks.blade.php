@extends('front.base')

@section('content')
    <!-- Hero Section -->
    <section class="px-4 pb-10 md:pb-14">
        <div class="relative rounded-2xl bg-cover bg-center min-h-[170px] flex items-center justify-center text-center mb-3 group
            md:min-h-[270px]"
            style="background-image: url('{{ asset('assets/category.png') }}')">

            <!-- Content -->
            <div class="relative z-10 text-white px-7">

                <h1
                    class="text-[32px] font-['DM_Mono'] pb-5 leading-tight font-bold tracking-tight
                      md:text-6xl md:pb-10">

                    <span class="inline-block transition duration-300 hover:-translate-y-1 hover:text-white/80">
                        Our Category
                    </span>

                </h1>

                <p class="font-['Poppins'] text-xs max-w-md mx-auto
            md:text-base">
                    Check availability, get recommendations, and <br>borrow from our library in just a few clicks.
                </p>

            </div>
        </div>

    </section>


    <!-- Category-->
    <section class="px-4 md:px-10 pb-20">

        <!-- Title -->
        @foreach ($categories as $category)
            <h2 class="text-2xl md:text-[26px] font-['DM_Mono'] font-semibold underline mb-24 mt-22 ml-5">
                {{ $category->name }}
            </h2>

            <!-- Grid -->
            @foreach ($category->books as $book)
                <div
                    class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 xl:grid-cols-6 gap-y-24 gap-x-0 justify-items-center">


                    <!-- 01 Book -->
                    <a href="{{ route('book.detail.front', $book->id) }}">
                        <div class="w-full max-w-[170px] pt-16 font-['Poppins']">
                            <div
                                class="relative bg-white border border-gray-200 rounded-2xl px-4 pb-6 pt-24 shadow-sm transition-all duration-300 group">

                                <!-- Cover -->
                                <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover"
                                    class="absolute -top-24 left-1/2 -translate-x-1/2 w-32 md:w-36 object-cover shadow-xl transition duration-300 group-hover:-translate-y-2
                                    md:-translate-y-3 md:group-hover:-translate-y-5">

                                <!-- Content -->
                                <div class="text-center">

                                    <h2 class="text-sm font-semibold text-black pt-5">
                                        {{ $book->title }}
                                    </h2>

                                    <p class="text-[13px] text-gray-500 mt-1">
                                        by {{ $book->author }}
                                    </p>

                                    <!-- Stock -->
                                    <div
                                        class="mt-5 inline-flex items-center gap-2
                           bg-green-100 text-green-700
                           text-sm px-4 py-2 rounded-full">

                                        <div class="w-2 h-2 rounded-full bg-green-600"></div>

                                        {{ $book->stock }} available
                                    </div>

                                </div>
                            </div>
                        </div>
                    </a>


                </div>
            @endforeach
        @endforeach
    </section>

    </section>
@endsection
