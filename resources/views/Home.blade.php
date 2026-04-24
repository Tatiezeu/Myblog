@extends('Layout')

@section('title', 'Welcome to MyBlog')

@section('content')
<div class="relative overflow-hidden pt-16 pb-32">
    <!-- Hero Section -->
    <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
        <div class="text-center">
            <h1 class="text-6xl md:text-8xl font-serif text-white tracking-tighter mb-8 animate-fade-in">
                Thoughts & <span class="text-rose-500 italic">Stories.</span>
            </h1>
            <p class="max-w-2xl mx-auto text-gray-400 text-lg md:text-xl leading-relaxed mb-12">
                A minimal space for shared experiences, creative ideas, and community connections.
                Join our journey and share yours.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                <a href="{{ route('posts.index') }}" class="group relative px-8 py-4 bg-white text-black font-bold rounded-full overflow-hidden transition-all hover:pr-12">
                    <span class="relative z-10">Explore Feed</span>
                    <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-5 h-5 opacity-0 group-hover:opacity-100 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="/about" class="text-gray-300 hover:text-white transition-colors font-medium underline underline-offset-8 decoration-gray-700 hover:decoration-rose-500">
                    Learn about us
                </a>
            </div>
        </div>
    </div>

    <!-- Background Elements -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full pointer-events-none overflow-hidden">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-rose-500/10 blur-[120px] rounded-full"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-blue-500/10 blur-[120px] rounded-full"></div>
    </div>
</div>

<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
    animation: fade-in 1s ease-out forwards;
}
</style>
@endsection