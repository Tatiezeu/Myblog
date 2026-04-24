@extends('Layout')

@section('title', 'Users List')

@section('content')
<div class="max-w-7xl mx-auto px-6 lg:px-8 py-12">
    <div class="flex items-center justify-between mb-10">
        <h1 class="text-4xl font-serif text-white tracking-tight">Community Members</h1>
        <p class="text-gray-400 text-sm">Total users: {{ count($users) }}</p>
    </div>

    <div class="overflow-hidden bg-[#0f0f0f] border border-white/5 rounded-2xl">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-white/5">
                    <th class="px-6 py-4 text-sm font-medium text-gray-400 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-4 text-sm font-medium text-gray-400 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-4 text-sm font-medium text-gray-400 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-4 text-sm font-medium text-gray-400 uppercase tracking-wider">Joined</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach ($users as $user)
                <tr class="hover:bg-white/[0.02] transition-colors group">
                    <td class="px-6 py-4 text-sm text-gray-500 font-mono">#{{ str_pad($user->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-rose-500/10 flex items-center justify-center text-rose-500 text-xs font-bold border border-rose-500/20">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span class="text-gray-200 font-medium group-hover:text-white transition-colors">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-400">{{ $user->email }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
