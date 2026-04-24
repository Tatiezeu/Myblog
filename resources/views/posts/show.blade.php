@extends('Layout')

@section('title', $post->title)

@section('content')
<div class="max-w-5xl mx-auto px-6 py-12">
    <div class="flex flex-col lg:flex-row bg-[#0f0f0f] border border-white/5 rounded-3xl overflow-hidden shadow-2xl">
        <!-- Left Side: Image -->
        <div class="lg:w-3/5 bg-black flex items-center justify-center">
            @if($post->image)
            <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-full object-contain">
            @else
            <div class="aspect-square w-full bg-[#1a1a1a] flex items-center justify-center text-gray-700">
                <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            @endif
        </div>

        <!-- Right Side: Interaction & Comments -->
        <div class="lg:w-2/5 flex flex-col h-[600px]">
            <!-- Header -->
            <div class="p-4 border-b border-white/5 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-rose-500/10 flex items-center justify-center text-rose-500 text-xs font-bold border border-rose-500/20">
                        {{ strtoupper(substr($post->user->name, 0, 1)) }}
                    </div>
                    <span class="text-white font-bold text-sm">{{ $post->user->name }}</span>
                </div>
                <button class="text-gray-400 hover:text-white"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/></svg></button>
            </div>

            <!-- Content & Comments Scroll Area -->
            <div class="flex-1 overflow-y-auto p-4 space-y-6 custom-scrollbar">
                <!-- Caption -->
                <div class="flex gap-3">
                    <div class="w-8 h-8 rounded-full bg-rose-500/10 flex-shrink-0 flex items-center justify-center text-rose-500 text-xs font-bold border border-rose-500/20">
                        {{ strtoupper(substr($post->user->name, 0, 1)) }}
                    </div>
                    <div class="text-sm">
                        <span class="text-white font-bold mr-2">{{ $post->user->name }}</span>
                        <span class="text-gray-300 leading-relaxed">{{ $post->content }}</span>
                        <p class="text-gray-500 text-[10px] uppercase mt-2 tracking-wider">{{ $post->created_at->diffForHumans() }}</p>
                    </div>
                </div>

                <!-- Comments -->
                <div class="space-y-4">
                    @foreach($post->comments as $comment)
                    <div class="flex gap-3">
                        <div class="w-8 h-8 rounded-full bg-gray-800 flex-shrink-0 flex items-center justify-center text-[10px] text-gray-400 font-bold border border-white/10">
                            {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                        </div>
                        <div class="text-sm">
                            <span class="text-white font-bold mr-2">{{ $comment->user->name }}</span>
                            <span class="text-gray-300">{{ $comment->content }}</span>
                            <p class="text-gray-500 text-[10px] uppercase mt-1 tracking-wider">{{ $comment->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Footer Interaction -->
            <div class="p-4 border-t border-white/5 space-y-3">
                <div class="flex items-center gap-4">
                    <form action="{{ route('posts.like', $post) }}" method="POST">
                        @csrf
                        <button type="submit">
                            <svg class="w-7 h-7 {{ $post->isLikedBy(auth()->id()) ? 'text-rose-500 fill-rose-500' : 'text-gray-200 hover:text-rose-500 transition-colors' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </button>
                    </form>
                    <svg class="w-7 h-7 text-gray-200 cursor-pointer hover:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <p class="text-white font-bold text-sm">{{ $post->likes->count() }} likes</p>
                <p class="text-gray-500 text-[10px] uppercase tracking-widest">{{ $post->created_at->format('M d, Y') }}</p>
            </div>

            <!-- Comment Input -->
            @auth
            <form action="{{ route('posts.comment', $post) }}" method="POST" class="p-4 border-t border-white/5 flex items-center gap-3">
                @csrf
                <input type="text" name="content" placeholder="Add a comment..." required
                    class="bg-transparent border-none focus:ring-0 text-sm text-white placeholder-gray-500 flex-1">
                <button type="submit" class="text-rose-500 font-bold text-sm hover:text-rose-400 transition-colors">Post</button>
            </form>
            @endauth
        </div>
    </div>
</div>

<style>
.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #333; border-radius: 10px; }
</style>
@endsection
