@extends('layouts.app')

@section('title', isEnglish() ? 'News - BBSPJIKKP' : 'Berita - BBSPJIKKP')
@section('description', isEnglish() ? 'Latest news and updates from BBSPJIKKP' : 'Berita dan update terbaru dari BBSPJIKKP')

@section('content')
    <!-- Page Header -->
    <div class="relative bg-gray-900">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0">
            <img src="{{ asset('images/berita.png') }}" alt="Header Background" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black opacity-50"></div>
        </div>

        <!-- Content -->
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <!-- Breadcrumb di pojok kiri atas -->
            <nav class="absolute top-6 left-4 sm:left-6 flex items-center mb-0" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3 text-sm sm:text-base">
                    <li class="inline-flex items-center">
                        <a href="{{ route('home') }}" class="text-gray-300 hover:text-white flex items-center">
                            <i class="fas fa-home mr-2"></i>
                            {{ isEnglish() ? 'Home' : 'Beranda' }}
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('media.index') }}" class="text-gray-300 hover:text-white">
                                {{ isEnglish() ? 'Media & Information' : 'Media dan informasi' }}
                            </a>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="text-gray-300">{{ isEnglish() ? 'News & Updates' : 'Berita & Update' }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <!-- Header Text -->
            <div class="text-center pt-14 sm:pt-16">
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
                    {{ isEnglish() ? 'News & Updates' : 'Berita & Update' }}</h1>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    {{ isEnglish() ? 'Latest news and updates from BBSPJIKKP' : 'Kumpulan berita dan update terbaru dari BBSPJIKP' }}
                </p>
            </div>
        </div>
    </div>

    <!-- News Grid -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($news as $article)
                    <div
                        class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-all transform hover:scale-105 duration-300 flex flex-col">
                        @if($article->image)
                            <img src="{{ Storage::url($article->image) }}" alt="{{ $article->title }}"
                                class="w-full h-48 object-cover transition-transform duration-300">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center transition-transform duration-300">
                                <i class="fas fa-newspaper text-gray-400 text-4xl"></i>
                            </div>
                        @endif
                        <div class="p-6 flex flex-col flex-grow">
                            <div class="flex items-center text-sm text-gray-500 mb-3">
                                <i class="fas fa-calendar-alt mr-2"></i>
                                <span>{{ $article->published_at->format('d M Y') }}</span>
                                <span class="mx-2">•</span>
                                <i class="fas fa-user mr-2"></i>
                                <span>{{ $article->author }}</span>
                                {{-- <span class="mx-2">•</span> --}}
                                {{-- <i class="fas fa-eye mr-2"></i>
                                <span>{{ $article->views }} views</span> --}}
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-3 line-clamp-2">{{ $article->title }}</h3>
                            <p class="text-gray-600 mb-4 line-clamp-3 flex-grow">{{ $article->excerpt }}</p>
                            <a href="{{ route('news.show', $article->getSlugByLocale()) }}"
                                class="text-blue-600 font-semibold hover:text-blue-700 transition-colors duration-200 inline-block">
                                {{ isEnglish() ? 'Read More' : 'Baca Selengkapnya' }} <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <div class="bg-gray-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-newspaper text-gray-400 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">
                            {{ isEnglish() ? 'No News Yet' : 'Belum Ada Berita' }}</h3>
                        <p class="text-gray-600">
                            {{ isEnglish() ? 'News will be available soon.' : 'Berita akan segera tersedia.' }}</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($news->hasPages())
                <div class="mt-12">
                    {{ $news->links() }}
                </div>
            @endif
        </div>
    </section>

    <!-- Newsletter Subscription -->
    {{-- <section class="py-20 bg-blue-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Dapatkan Update Terbaru</h2>
            <p class="text-xl mb-8 text-blue-100">
                Berlangganan newsletter kami untuk mendapatkan informasi terbaru
            </p>
            <div class="max-w-md mx-auto">
                <form class="flex flex-col sm:flex-row gap-4">
                    <input type="email" placeholder="Masukkan email Anda"
                        class="flex-1 px-4 py-3 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-white">
                    <button type="submit"
                        class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors duration-200">
                        Berlangganan
                    </button>
                </form>
            </div>
        </div>
    </section> --}}
@endsection