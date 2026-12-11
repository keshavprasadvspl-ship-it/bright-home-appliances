@extends('admin.layout')

@section('title', 'Media Library')
@section('page_title', 'Image & Media Asset Library')

@section('content')
<div class="space-y-6">
    <!-- Upload Box -->
    <div class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800">
        <h3 class="text-base font-bold text-white mb-2">Upload New Cookware Image or Banner</h3>
        <p class="text-xs text-slate-400 mb-4">Images are saved to <code>public/images/</code> so they load cleanly in products, banners, and recipes.</p>
        <form action="{{ route('admin.media.upload') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-3 items-end">
            @csrf
            <div>
                <label class="block text-xs text-slate-400 mb-1">Custom Filename Prefix (optional)</label>
                <input type="text" name="custom_name" placeholder="e.g. gold_tawa_hero" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">Select Image (JPG/PNG/WEBP/SVG, max 5MB)</label>
                <input type="file" name="image_file" accept="image/*" required class="w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-white">
            </div>
            <button type="submit" class="py-2.5 px-4 rounded-xl bg-red-600 hover:bg-red-500 text-white text-xs font-semibold cursor-pointer">
                Upload to Media Library
            </button>
        </form>
    </div>

    <!-- Image Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
        @foreach($files as $file)
            <div class="rounded-2xl bg-[#1E293B] border border-slate-800 overflow-hidden flex flex-col">
                <div class="aspect-square bg-slate-900 flex items-center justify-center p-3">
                    <img src="{{ asset($file['url']) }}" alt="{{ $file['name'] }}" class="max-h-full max-w-full object-contain">
                </div>
                <div class="p-3 space-y-2 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="text-xs font-semibold text-white truncate" title="{{ $file['name'] }}">{{ $file['name'] }}</div>
                        <div class="text-[10px] text-slate-400">{{ number_format($file['size'] / 1024, 1) }} KB</div>
                    </div>
                    <div class="flex items-center justify-between gap-2 pt-2 border-t border-slate-800">
                        <button type="button" onclick="navigator.clipboard?.writeText('{{ $file['url'] }}'); this.textContent='Copied!'; setTimeout(() => this.textContent='Copy Path', 1200)" class="text-[11px] font-semibold text-emerald-400 hover:underline cursor-pointer">
                            Copy Path
                        </button>
                        @if($file['protected'])
                            <span class="text-[10px] text-slate-500">Core Asset</span>
                        @else
                            <form action="{{ route('admin.media.delete') }}" method="POST" onsubmit="return confirm('Delete {{ $file['name'] }}?');">
                                @csrf
                                <input type="hidden" name="filename" value="{{ $file['name'] }}">
                                <button type="submit" class="text-[11px] text-red-400 hover:text-red-300 cursor-pointer">Delete</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
