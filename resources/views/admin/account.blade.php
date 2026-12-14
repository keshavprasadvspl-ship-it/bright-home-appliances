@extends('admin.layout')

@section('title', 'Account & Security')
@section('page_title', 'Administrator Account & Team Access')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Current Admin Profile & Password -->
    <div class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800">
        <h3 class="text-base font-bold text-white mb-4">Your Administrator Credentials</h3>
        <form action="{{ route('admin.account.update') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs text-slate-400 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ $currentUser->name ?? 'Bright Admin' }}" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">Admin Email</label>
                <input type="email" name="email" value="{{ $currentUser->email ?? '' }}" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
            </div>
            <div class="pt-2 border-t border-slate-800 space-y-3">
                <div class="text-xs font-semibold text-slate-300">Change Password (leave blank to keep current)</div>
                <input type="password" name="current_password" placeholder="Current Password" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                <input type="password" name="new_password" placeholder="New Password (min 6 chars)" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                <input type="password" name="new_password_confirmation" placeholder="Confirm New Password" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-white text-sm font-semibold cursor-pointer">
                Update Profile &amp; Security
            </button>
        </form>
    </div>

    <!-- Admin Users Management -->
    <div class="space-y-6">
        <div class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800">
            <h3 class="text-base font-bold text-white mb-4">Add Co-Administrator</h3>
            <form action="{{ route('admin.account.users.store') }}" method="POST" class="space-y-3">
                @csrf
                <input type="text" name="name" required placeholder="Staff Name" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                <input type="email" name="email" required placeholder="staff@brighthome.in" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                <input type="password" name="password" required placeholder="Temporary Password (min 6 chars)" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold cursor-pointer">
                    Create Admin User
                </button>
            </form>
        </div>

        <div data-admin-filter-group class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <h3 class="text-base font-bold text-white">Registered Admin Accounts ({{ $users->count() }})</h3>
                <span data-filter-count class="text-[11px] font-mono px-2 py-0.5 rounded bg-slate-800 text-slate-300 border border-slate-700"></span>
            </div>
            <div class="flex items-center gap-2 mb-3">
                <input type="search" data-filter-search placeholder="Search admin name or email..." class="flex-1 px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-400">
                <button type="button" data-filter-reset class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs text-slate-300 border border-slate-700 cursor-pointer">Reset</button>
            </div>
            <div class="space-y-2.5">
                @foreach($users as $u)
                    <div data-filter-item data-search="{{ $u->name . ' ' . $u->email }}" class="p-3 rounded-xl bg-slate-900/70 border border-slate-800 flex items-center justify-between gap-3">
                        <div>
                            <div class="text-xs font-bold text-white">{{ $u->name }} @if(Auth::id() === $u->id) <span class="text-emerald-400">(You)</span> @endif</div>
                            <div class="text-[11px] text-slate-400">{{ $u->email }}</div>
                        </div>
                        @if(Auth::id() !== $u->id)
                            <form action="{{ route('admin.account.users.delete', $u->id) }}" method="POST" onsubmit="return confirm('Remove access for {{ $u->email }}?');">
                                @csrf
                                <button type="submit" class="text-xs text-red-400 hover:text-red-300 cursor-pointer">Remove</button>
                            </form>
                        @endif
                    </div>
                @endforeach
                <div data-filter-empty class="hidden py-6 text-center text-xs text-slate-400">No admin accounts match your search.</div>
            </div>
        </div>
    </div>
</div>
@endsection
