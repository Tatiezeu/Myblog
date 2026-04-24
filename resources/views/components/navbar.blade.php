<header class="fixed top-0 left-0 right-0 z-50 bg-[#0f0f0f]/80 backdrop-blur-xl border-b border-white/5 transition-all duration-300">
  <nav class="max-w-7xl mx-auto px-6 lg:px-8">
    <div class="flex items-center justify-between h-20">
      
      <!-- Logo / Brand -->
      <a href="/" class="text-2xl font-serif tracking-tight text-white hover:text-gray-200 transition-colors">
        MyBlog
      </a>

      <!-- Desktop menu -->
      <div class="hidden md:flex items-center gap-10">
        <a href="/" class="text-gray-300 hover:text-white transition-colors text-sm font-medium tracking-wide">Home</a>
        <a href="/about" class="text-gray-300 hover:text-white transition-colors text-sm font-medium tracking-wide">About</a>
        <a href="/contact" class="text-gray-300 hover:text-white transition-colors text-sm font-medium tracking-wide">Contact</a>
        <a href="{{ route('posts.index') }}" class="text-gray-300 hover:text-white transition-colors text-sm font-medium tracking-wide">Post</a>
        <a href="/users" class="text-gray-300 hover:text-white transition-colors text-sm font-medium tracking-wide">Users</a>
        
        @auth
          <a href="{{ route('logout') }}" 
             onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
             class="text-rose-500 hover:text-rose-400 transition-colors text-sm font-medium tracking-wide">
            Logout
          </a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
          </form>
        @else
          <a href="{{ route('login') }}" class="text-gray-300 hover:text-white transition-colors text-sm font-medium tracking-wide">Login</a>
          <a href="{{ route('register') }}" class="bg-rose-500 hover:bg-rose-600 text-white px-4 py-2 rounded-lg transition-colors text-sm font-medium">Register</a>
        @endauth
      </div>

      <!-- Right side (mobile toggle only – no extra CTA) -->
      <div class="flex items-center">
        <!-- Mobile menu button -->
        <button id="mobile-menu-btn" 
                class="md:hidden text-gray-300 hover:text-white focus:outline-none"
                aria-label="Toggle menu"
                aria-expanded="false">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path id="menu-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            <path id="menu-close" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile menu panel -->
    <div id="mobile-menu" class="hidden md:hidden bg-[#0f0f0f] border-t border-white/5 overflow-hidden transition-all duration-300 ease-in-out">
      <div class="px-6 py-8 space-y-6">
        <a href="/" class="block text-gray-300 hover:text-white text-lg font-medium transition-colors">Home</a>
        <a href="/about" class="block text-gray-300 hover:text-white text-lg font-medium transition-colors">About</a>
        <a href="/contact" class="block text-gray-300 hover:text-white text-lg font-medium transition-colors">Contact</a>
        <a href="{{ route('posts.index') }}" class="block text-gray-300 hover:text-white text-lg font-medium transition-colors">Post</a>
        <a href="/users" class="block text-gray-300 hover:text-white text-lg font-medium transition-colors">Users</a>
        
        @auth
          <a href="{{ route('logout') }}" 
             onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();"
             class="block text-rose-500 hover:text-rose-400 text-lg font-medium transition-colors">
            Logout
          </a>
          <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
          </form>
        @else
          <a href="{{ route('login') }}" class="block text-gray-300 hover:text-white text-lg font-medium transition-colors">Login</a>
          <a href="{{ route('register') }}" class="block bg-rose-500 hover:bg-rose-600 text-white px-4 py-2 rounded-lg text-lg font-medium text-center">Register</a>
        @endauth
      </div>
    </div>
  </nav>
</header>

<!-- Spacer so content isn't hidden under fixed navbar -->
<div class="h-20"></div>