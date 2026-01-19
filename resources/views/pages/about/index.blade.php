@extends('layouts.app')

@section('title', 'Tentang Kami')
@section('description', 'Informasi lengkap mengenai lembaga dan tugasnya')

@section('content')
    @php
        $locale = app()->getLocale();
        // Ambil halaman berdasarkan judul default (slug sebagai identifier)
        $slugKeys = ['tonggak-sejarah', 'profil-singkat', 'profil-pejabat', 'struktur-organisasi', 'makna-logo'];
        $pages = \App\Models\DynamicPage::whereIn('slug', $slugKeys)
            ->orWhereIn('slug_id', $slugKeys)
            ->get()
            ->keyBy(fn($p) => $p->slug ?: $p->slug_id);

        // Helper untuk mendapatkan judul halaman sesuai locale
        $getTitle = function ($key) use ($pages, $locale) {
            $page = $pages[$key] ?? $pages->firstWhere('slug_id', $key);
            if ($page) {
                return $page->getTitleByLocale($locale) ?: $page->title;
            }
            return $key;
        };
    @endphp
    <!-- Hero Section with Background -->
    <div class="relative bg-gray-900">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0">
            <img src="{{ asset('images/gedungdepan.png') }}" alt="Header Background" class="w-full h-full object-cover">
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
                            {{ __('common.home') }}
                        </a>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="text-gray-300">{{ __('about.hero_title') }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <!-- Header Text -->
            <div class="text-center pt-14 sm:pt-2">
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">{{ __('about.hero_title') }}</h1>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    {{ __('about.hero_subtitle') }}
                </p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <!-- Menu Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Tonggak Sejarah -->
            <a href="{{ route('dynamic.page', $getTitle('tonggak-sejarah')) }}" class="group">
                <div
                    class="bg-white rounded-lg shadow-lg overflow-hidden transition-transform transform hover:translate-y-[-4px] hover:shadow-xl">
                    <div class="h-48 overflow-hidden">
                        <img src="{{ asset('images/sejarah.jpg') }}" alt="Tentang LPH"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="h-full flex items-center justify-center text-white">
                            <i class="fas fa-history text-6xl"></i>
                        </div>
                    </div>
                    <div class="p-6 flex flex-col flex-1">
                        <h2 class="text-xl font-semibold text-gray-900 mb-2 group-hover:text-blue-600">
                            {{ __('about.milestone_title') }}
                        </h2>
                        <p class="text-gray-600 flex-1">{{ __('about.milestone_desc') }}</p>
                    </div>
                </div>
            </a>

            <!-- Profil Singkat -->
            <a href="{{ route('dynamic.page', $getTitle('profil-singkat')) }}" class="group">
                <div
                    class="bg-white rounded-lg shadow-lg overflow-hidden transition-transform transform hover:translate-y-[-4px] hover:shadow-xl">
                    <div class="h-48 overflow-hidden">
                        <img src="{{ asset('images/profilsingkat.jpg') }}" alt="Tentang LPH"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="h-full flex items-center justify-center text-white">
                            <i class="fas fa-building text-6xl"></i>
                        </div>
                    </div>
                    <div class="p-6 flex flex-col flex-1">
                        <h2 class="text-xl font-semibold text-gray-900 mb-2 group-hover:text-blue-600">
                            {{ __('about.brief_profile_title') }}
                        </h2>
                        <p class="text-gray-600 flex-1">{{ __('about.brief_profile_desc') }}</p>
                    </div>
                </div>
            </a>

            <!-- Profil Pejabat -->
            <a href="{{ route('dynamic.page', $getTitle('profil-pejabat')) }}" class="group">
                <div
                    class="bg-white rounded-lg shadow-lg overflow-hidden transition-transform transform hover:translate-y-[-4px] hover:shadow-xl">
                    <div class="h-48 overflow-hidden">
                        <img src="{{ asset('images/profilpejabat.jpg') }}" alt="Tentang LPH"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="h-full flex items-center justify-center text-white">
                            <i class="fas fa-users text-6xl"></i>
                        </div>
                    </div>
                    <div class="p-6 flex flex-col flex-1">
                        <h2 class="text-xl font-semibold text-gray-900 mb-2 group-hover:text-blue-600">
                            {{ __('about.official_profile_title') }}
                        </h2>
                        <p class="text-gray-600 flex-1">{{ __('about.official_profile_desc') }}</p>
                    </div>
                </div>
            </a>

            <!-- Struktur Organisasi -->
            <a href="{{ route('dynamic.page', $getTitle('struktur-organisasi')) }}" class="group">
                <div
                    class="bg-white rounded-lg shadow-lg overflow-hidden transition-transform transform hover:translate-y-[-4px] hover:shadow-xl">
                    <div class="h-48 overflow-hidden">
                        <img src="{{ asset('images/struktur.jpg') }}" alt="Tentang LPH"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="h-full flex items-center justify-center text-white">
                            <i class="fas fa-sitemap text-6xl"></i>
                        </div>
                    </div>
                    <div class="p-6 flex flex-col flex-1">
                        <h2 class="text-xl font-semibold text-gray-900 mb-2 group-hover:text-blue-600">
                            {{ __('about.organization_structure_title') }}
                        </h2>
                        <p class="text-gray-600 flex-1">{{ __('about.organization_structure_desc') }}</p>
                    </div>
                </div>
            </a>

            <!-- Makna Logo -->
            <a href="{{ route('dynamic.page', $getTitle('makna-logo')) }}" class="group">
                <div
                    class="bg-white rounded-lg shadow-lg overflow-hidden transition-transform transform hover:translate-y-[-4px] hover:shadow-xl">
                    <div class="h-48 overflow-hidden">
                        <img src="{{ asset('images/tumbhnailprofil.jpg') }}" alt="Tentang LPH"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="h-full flex items-center justify-center text-white">
                            <i class="fas fa-certificate text-6xl"></i>
                        </div>
                    </div>
                    <div class="p-6 flex flex-col">
                        <h2 class="text-xl font-semibold text-gray-900 mb-2 group-hover:text-blue-600">
                            {{ __('about.logo_meaning_title') }}
                        </h2>
                        <p class="text-gray-600">{{ __('about.logo_meaning_desc') }}</p>
                    </div>
                </div>
            </a>


            <!-- kontak -->
            <a href="{{ route('contact.show') }}" class="group h-full flex">
                <div
                    class="bg-white rounded-lg shadow-lg overflow-hidden transition-transform transform hover:translate-y-[-4px] hover:shadow-xl flex flex-col h-full w-full">
                    <div class="h-48 overflow-hidden">
                        <img src="{{ asset('images/kontak.jpg') }}" alt="FAQ"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <div class="p-6 flex flex-col flex-1">
                        <h2 class="text-xl font-semibold text-gray-900 mb-2 group-hover:text-blue-600">
                            {{ __('about.contact_title') }}
                        </h2>
                        <p class="text-gray-600 flex-1">{{ __('about.contact_desc') }}</p>
                    </div>
                </div>
            </a>

            <!-- Testimoni -->
            <a href="{{ route('testimonials.form') }}" class="group h-full flex">
                <div
                    class="bg-white rounded-lg shadow-lg overflow-hidden transition-transform transform hover:translate-y-[-4px] hover:shadow-xl flex flex-col h-full w-full">
                    <div class="h-48 overflow-hidden">
                        <img src="{{ asset('images/testimoni.jpg') }}" alt="FAQ"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <div class="p-6 flex flex-col flex-1">
                        <h2 class="text-xl font-semibold text-gray-900 mb-2 group-hover:text-green-600">
                            {{ __('about.testimonial_title') }}
                        </h2>
                        <p class="text-gray-600 flex-1">{{ __('about.testimonial_desc') }}</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
    <!-- Atau Bisa Seperti Di Bawah Ini -->
    <script type="text/javascript" src="https://web.animemusic.us/widget_disabilitas.js"
        api-key-resvoice="bzbTAKXD"></script>
    <!-- ganti key api-key-resvoice dengan key yang ada di responsive voice-->

@endsection