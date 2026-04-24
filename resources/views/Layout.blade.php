<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Dynamic page title -->
    <title>@yield('title', 'MyBlog')</title>
    
    <!-- Basic SEO meta -->
    <meta name="description" content="@yield('meta_description', 'Thoughts on design, life, technology, and slow living.')">
    <meta name="author" content="Elate Ekoa">
    
    <!-- Favicon (add your own later) -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    <!-- Tailwind CDN (for development / simple projects) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    @stack('styles') <!-- Allow pages to add extra CSS -->
</head>

<body class="bg-[#0a0a0a] text-gray-100 min-h-screen antialiased selection:bg-rose-500/20 selection:text-white"
      x-data="{ showWelcome: {{ session('welcome') && auth()->check() ? 'true' : 'false' }}, progress: 100 }"
      x-init="if(showWelcome) { 
          let interval = setInterval(() => { 
              progress -= 2; 
              if(progress <= 0) { 
                  clearInterval(interval); 
                  showWelcome = false; 
              } 
          }, 100); 
      }">

    <!-- Navigation -->
    <x-navbar />

    <!-- Welcome Notification -->
    <template x-if="showWelcome">
        <div class="fixed top-24 right-8 z-[60] w-80 bg-[#0f0f0f] border border-white/10 rounded-2xl shadow-2xl shadow-black/50 overflow-hidden"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform translate-x-10"
             x-transition:enter-end="opacity-100 transform translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 transform translate-x-0"
             x-transition:leave-end="opacity-0 transform translate-x-10">
            <div class="p-5">
                <div class="flex items-center gap-4 mb-3">
                    <div class="w-10 h-10 rounded-full bg-rose-500 flex items-center justify-center text-white font-bold shadow-lg shadow-rose-500/20">
                        {{ auth()->check() ? strtoupper(substr(auth()->user()->name, 0, 1)) : '' }}
                    </div>
                    <div>
                        <h4 class="text-white font-medium">Welcome, {{ auth()->check() ? auth()->user()->name : '' }}!</h4>
                        <p class="text-gray-400 text-xs">Successfully logged in</p>
                    </div>
                </div>
                <!-- Progress Bar -->
                <div class="h-1 w-full bg-white/5 rounded-full overflow-hidden">
                    <div class="h-full bg-rose-500 transition-all duration-100 ease-linear" :style="`width: ${progress}%` font-size: 0px"></div>
                </div>
            </div>
        </div>
    </template>

    <!-- Main content -->
    <main class="min-h-[calc(100vh-160px)]">
        @yield('content')
    </main>

    <!-- Footer -->
    <x-footer />

    <!-- Mobile menu toggle script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            const menuOpen = document.getElementById('menu-open');
            const menuClose = document.getElementById('menu-close');

            if (btn && menu) {
                btn.addEventListener('click', () => {
                    menu.classList.toggle('hidden');
                    menuOpen.classList.toggle('hidden');
                    menuClose.classList.toggle('hidden');
                    
                    const expanded = !menu.classList.contains('hidden');
                    btn.setAttribute('aria-expanded', expanded);
                    
                    // Optional: trap focus inside mobile menu (accessibility)
                    if (expanded) {
                        menu.querySelector('a')?.focus();
                    }
                });

                // Close menu on Escape key
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && !menu.classList.contains('hidden')) {
                        btn.click();
                    }
                });
            }
        });
    </script>

    @stack('scripts') <!-- Allow pages to add extra JS -->

</body>
</html>