@extends('Layout')

@section('title', 'Community Posts')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12" x-data="{ showForm: false }">
    
    <div class="flex items-center justify-between mb-12">
        <h1 class="text-4xl font-serif text-white tracking-tight">Community</h1>
        @auth
        <button @click="showForm = !showForm" 
                class="bg-rose-500 hover:bg-rose-600 text-white px-6 py-2 rounded-xl font-medium transition-all transform active:scale-95 flex items-center gap-2">
            <svg x-show="!showForm" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <svg x-show="showForm" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            <span x-text="showForm ? 'Cancel' : 'Create Post'"></span>
        </button>
        @endauth
    </div>

    @auth
    <!-- Create Post Section -->
    <div x-show="showForm" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform -translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         class="max-w-3xl mx-auto bg-[#0f0f0f] border border-white/5 rounded-2xl p-6 mb-12 shadow-2xl shadow-rose-500/5">
        <h2 class="text-xl font-serif text-white mb-6">New Publication</h2>
        <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-gray-400 text-xs uppercase tracking-widest mb-2 font-semibold">Post Title</label>
                <input type="text" name="title" placeholder="A catchy title..." required
                    class="w-full bg-[#1a1a1a] border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-rose-500/50 transition-all">
            </div>
            <div>
                <label class="block text-gray-400 text-xs uppercase tracking-widest mb-2 font-semibold">Content</label>
                <textarea name="content" rows="4" placeholder="Tell your story..." required
                    class="w-full bg-[#1a1a1a] border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-rose-500/50 transition-all resize-none"></textarea>
            </div>
            <div>
                <label class="block text-gray-400 text-xs uppercase tracking-widest mb-2 font-semibold">Cover Image</label>
                <div class="relative group">
                    <input type="file" name="image" accept="image/*"
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                    <div class="bg-[#1a1a1a] border-2 border-dashed border-white/10 rounded-xl px-4 py-8 text-center group-hover:border-rose-500/30 transition-colors">
                        <svg class="w-8 h-8 text-gray-500 mx-auto mb-2 group-hover:text-rose-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p class="text-gray-400 text-sm">Click or drag image to upload</p>
                    </div>
                </div>
            </div>
            <div class="flex justify-end pt-2">
                <button type="submit" class="bg-rose-500 hover:bg-rose-600 text-white px-10 py-3 rounded-xl font-bold transition-all shadow-lg shadow-rose-500/20 active:scale-95">
                    Publish Post
                </button>
            </div>
        </form>
    </div>
    @endauth

    <!-- Posts Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($posts as $post)
        <article class="bg-[#0f0f0f] border border-white/5 rounded-3xl overflow-hidden group hover:border-white/10 transition-all shadow-xl shadow-black/20 flex flex-col h-full"
                 x-data="{ showMenu: false }">
            <!-- Header -->
            <div class="p-4 px-5 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-rose-500 to-amber-500 p-[2px]">
                        <div class="w-full h-full rounded-full bg-[#0f0f0f] flex items-center justify-center text-white font-bold text-[10px] border-2 border-[#0f0f0f]">
                            {{ strtoupper(substr($post->user->name, 0, 1)) }}
                        </div>
                    </div>
                    <div class="flex flex-col">
                        <h3 class="text-white font-medium text-xs leading-tight">{{ $post->user->name }}</h3>
                        <p class="text-gray-500 text-[9px] uppercase tracking-wider leading-tight">{{ $post->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                
                <!-- Dropdown Menu -->
                <div class="relative">
                    <button @click="showMenu = !showMenu" @click.away="showMenu = false" class="text-gray-500 hover:text-white transition-colors p-1 flex items-center">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/></svg>
                    </button>
                    
                    <div x-show="showMenu" 
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="absolute right-0 mt-2 w-36 bg-[#1a1a1a] border border-white/10 rounded-xl shadow-2xl z-20 overflow-hidden">
                        @if(auth()->id() === $post->user_id)
                        <form action="{{ route('posts.destroy', $post) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full text-left px-4 py-3 text-xs text-rose-500 hover:bg-rose-500/10 font-bold transition-colors flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                Delete
                            </button>
                        </form>
                        @endif
                        <a href="{{ route('posts.show', $post) }}" class="block px-4 py-2 text-[10px] text-gray-500 hover:text-gray-300 transition-colors font-medium border-t border-white/5">
                            View details
                        </a>
                    </div>
                </div>
            </div>

            <!-- Image -->
            <div class="aspect-[4/3] w-full overflow-hidden bg-[#1a1a1a] relative">
                @if($post->image)
                    <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-800">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                @endif
            </div>

            <!-- Interaction Bar (No container, just horizontal alignment) -->
            <div class="p-4 px-5 flex items-center justify-between">
                <div class="flex items-center gap-6">
                    <!-- Like -->
                    <form action="{{ route('posts.like', $post) }}" method="POST" class="flex items-center">
                        @csrf
                        <button type="submit" class="group/btn flex items-center gap-2">
                            <svg class="w-6 h-6 {{ $post->isLikedBy(auth()->id()) ? 'text-rose-500 fill-rose-500' : 'text-gray-200 hover:text-rose-500 transition-colors' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                            <span class="text-white font-bold text-xs">{{ $post->likes->count() }}</span>
                        </button>
                    </form>

                    <!-- Comment -->
                    <a href="{{ route('posts.show', $post) }}" class="flex items-center gap-2 text-gray-200 hover:text-gray-400 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        <span class="text-white font-bold text-xs">{{ $post->comments->count() }}</span>
                    </a>
                </div>

                <!-- Share -->
                <button class="text-gray-200 hover:text-white transition-colors p-1">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                </button>
            </div>

            <!-- Stats & Content -->
            <div class="px-5 pb-4 space-y-2 flex-1">
                <div class="text-[11px] leading-relaxed">
                    <span class="text-white font-bold mr-1">{{ $post->user->name }}</span>
                    <span class="text-gray-400">{{ Str::limit($post->content, 50) }}</span>
                    @if(strlen($post->content) > 50)
                    <a href="{{ route('posts.show', $post) }}" class="text-rose-500/80 hover:text-rose-500 font-medium">more</a>
                    @endif
                </div>
                
                @if($post->comments->count() > 1)
                <a href="{{ route('posts.show', $post) }}" class="text-gray-500 text-[10px] block hover:text-gray-400 font-medium">View all {{ $post->comments->count() }} comments</a>
                @elseif($post->comments->count() === 1)
                <div class="text-[10px] text-gray-500">
                    <span class="text-gray-400 font-bold">{{ $post->comments->first()->user->name }}</span>: {{ Str::limit($post->comments->first()->content, 30) }}
                </div>
                @endif
            </div>

            <!-- Comment Input -->
            @auth
            <form action="{{ route('posts.comment', $post) }}" method="POST" class="px-5 py-4 border-t border-white/5 flex items-center gap-3 bg-white/[0.01]">
                @csrf
                <input type="text" name="content" placeholder="Add a comment..." required
                    class="bg-transparent border-none focus:ring-0 text-xs text-white placeholder-gray-500 flex-1 py-1">
                <button type="submit" class="text-rose-500 font-bold text-xs hover:text-rose-400 transition-all transform active:scale-90">Post</button>
            </form>
            @endauth
        </article>
        @empty
        <div class="col-span-full text-center py-20 bg-[#0f0f0f] rounded-3xl border border-white/5">
            <p class="text-gray-500 italic">No community stories yet.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
