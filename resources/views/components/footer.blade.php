<footer class="bg-[#0f0f0f] text-gray-300 pt-16 pb-8 relative overflow-hidden">
  <div class="absolute inset-0 bg-[radial-gradient(at_bottom_right,#1a1a1a_0%,transparent_50%)]"></div>

  <div class="max-w-7xl mx-auto px-6 lg:px-8">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-x-8 gap-y-12">
      
      <!-- Brand -->
      <div>
        <h3 class="text-2xl font-serif tracking-tight text-white mb-3">MyBlog</h3>
        <p class="text-gray-400 text-[15px] leading-relaxed max-w-xs">
          Thoughts, stories, and quiet reflections.
        </p>
        <div class="mt-6 text-xs text-gray-500">
          Made with care • Yaoundé
        </div>
      </div>

      <!-- Navigation -->
      <div>
        <div class="uppercase text-xs tracking-widest text-gray-500 mb-4">Navigation</div>
        <ul class="space-y-2.5 text-[15px]">
          <li><a href="/" class="hover:text-white transition-colors">Home</a></li>
          <li><a href="/about" class="hover:text-white transition-colors">About</a></li>
          <li><a href="/contact" class="hover:text-white transition-colors">Contact</a></li>
          <li><a href="/user" class="hover:text-white transition-colors">User</a></li>
        </ul>
      </div>

      <!-- Empty / spacer column (or add something later) -->
      <div class="hidden md:block"></div>

      <!-- Newsletter -->
      <div>
        <div class="uppercase text-xs tracking-widest text-gray-500 mb-4">Stay Connected</div>
        <p class="text-sm text-gray-400 mb-4">Occasional letters. No spam.</p>
        
        <form class="relative group">
          <input 
            type="email" 
            placeholder="your@email.com"
            class="w-full bg-white/5 border border-white/10 rounded-2xl px-5 py-4 text-sm focus:outline-none focus:border-white/30 transition-colors placeholder:text-gray-500">
          <button 
            type="submit"
            class="absolute right-2 top-1/2 -translate-y-1/2 bg-white text-black text-sm font-medium px-6 py-2.5 rounded-xl hover:bg-white/90 transition-all active:scale-95">
            Join
          </button>
        </form>

        <p class="text-[11px] text-gray-500 mt-3">Your inbox stays peaceful.</p>
      </div>
    </div>

    <!-- Bottom -->
    <div class="mt-16 pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-6 text-xs text-gray-400">
      <div>
        © 2026 Your Name. All rights reserved.
      </div>
      
      <div class="flex items-center gap-6">
        <a href="/privacy" class="hover:text-white transition-colors">Privacy</a>
        <a href="/terms" class="hover:text-white transition-colors">Terms</a>
      </div>

      <div class="flex gap-6">
        <a href="#" class="hover:text-white transition-colors">𝕏</a>
        <a href="#" class="hover:text-white transition-colors">Instagram</a>
      </div>

      <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})"
        class="flex items-center gap-2 text-xs uppercase tracking-widest hover:text-white transition-colors group">
        <span>Back to top</span>
        <span class="text-lg leading-none group-hover:-translate-y-0.5 transition-transform">↑</span>
      </button>
    </div>
  </div>
</footer>