<div class="max-w-6xl mx-auto">

    <!-- Page Title -->
    <div class="text-center mb-16">
        <h1 class="text-5xl md:text-6xl font-bold mb-4 bg-gradient-to-r from-purple-300 via-pink-300 to-blue-300 text-transparent bg-clip-text">
            {{ __('Projects') }}
        </h1>
    </div>

    <!-- Coming Soon Card -->
    <div class="max-w-2xl mx-auto">
        <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-3xl p-12 text-center">
            <!-- Icon -->
            <div class="mb-8 inline-block relative">
                <div class="w-24 h-24 bg-gradient-to-br from-purple-400 to-blue-500 rounded-full flex items-center justify-center shadow-2xl">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                    </svg>
                </div>
                <div class="absolute inset-0 bg-gradient-to-br from-purple-400 to-blue-500 rounded-full blur-xl opacity-50 animate-pulse"></div>
            </div>

            <!-- Title -->
            <h2 class="text-3xl font-bold mb-4 text-purple-200">
                {{ __('Coming Soon') }}
            </h2>

            <!-- Description -->
            <p class="text-lg text-white/70 mb-8">
                {{ __("I'm currently working on some exciting projects. Check back soon!") }}
            </p>

            <!-- Back Button -->
            <a href="#"
               class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-lg border border-white/20 rounded-full px-6 py-3 hover:bg-white/20 transition-all hover:scale-105">
                <svg class="w-5 h-5 {{ app()->getLocale() == 'fa' ? '' : 'rotate-180' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
                {{ __('Back to Home') }}
            </a>
        </div>
    </div>

    <!-- Future Projects Grid (Hidden for now) -->
    <div class="hidden grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Project Card Template -->
        <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-2xl p-6 hover:bg-white/20 transition-all hover:scale-105 hover:shadow-2xl group">
            <div class="aspect-video bg-gradient-to-br from-purple-500/50 to-blue-500/50 rounded-xl mb-4 flex items-center justify-center">
                <svg class="w-16 h-16 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <h3 class="text-xl font-semibold mb-2">Project Title</h3>
            <p class="text-white/70 mb-4">Project description goes here...</p>
            <div class="flex gap-2">
                <span class="px-3 py-1 bg-purple-500/30 rounded-full text-sm">Laravel</span>
                <span class="px-3 py-1 bg-blue-500/30 rounded-full text-sm">Livewire</span>
            </div>
        </div>
    </div>

</div>
