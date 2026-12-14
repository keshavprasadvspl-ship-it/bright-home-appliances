@extends('admin.layout')

@section('title', 'Git Deploy & System Center')
@section('page_title', 'Git Deploy, Cache & Backup Center')

@section('content')
<div class="space-y-6">
    @if(session('deploy_output'))
        <div class="p-4 rounded-2xl bg-[#0B1120] border border-slate-700 text-xs font-mono text-emerald-300 whitespace-pre-wrap overflow-x-auto">{{ session('deploy_output') }}</div>
    @endif

    <!-- Status Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 rounded-2xl bg-[#1E293B] border border-slate-800">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Git Repository</div>
            <div class="mt-2 flex items-center gap-2">
                @if($status['git_exists'] && $status['git_binary'])
                    <span class="size-2.5 rounded-full bg-emerald-400"></span>
                    <span class="text-lg font-bold text-white">{{ $status['current_branch'] }}</span>
                @elseif($status['git_exists'])
                    <span class="size-2.5 rounded-full bg-amber-400"></span>
                    <span class="text-sm font-bold text-amber-300">.git found (proc_open off)</span>
                @else
                    <span class="size-2.5 rounded-full bg-slate-500"></span>
                    <span class="text-sm font-bold text-slate-300">No .git directory</span>
                @endif
            </div>
            <p class="text-xs text-slate-400 mt-1 truncate" title="{{ $status['remote_url'] }}">Remote: {{ $status['remote_url'] }}</p>
        </div>

        <div class="p-5 rounded-2xl bg-[#1E293B] border border-slate-800">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Latest Commit</div>
            <div class="mt-2 text-lg font-bold font-mono text-white">{{ $status['commit_hash'] }}</div>
            <p class="text-xs text-slate-400 mt-1 truncate" title="{{ $status['commit_message'] }}">{{ $status['commit_message'] }}</p>
        </div>

        <div class="p-5 rounded-2xl bg-[#1E293B] border border-slate-800">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Storefront Status</div>
            <div class="mt-2 flex items-center gap-2">
                <span class="size-2.5 rounded-full {{ $status['is_maintenance'] ? 'bg-amber-400 animate-pulse' : 'bg-emerald-400' }}"></span>
                <span class="text-lg font-bold {{ $status['is_maintenance'] ? 'text-amber-300' : 'text-emerald-300' }}">
                    {{ $status['is_maintenance'] ? 'Maintenance Mode' : 'Live & Online' }}
                </span>
            </div>
            <p class="text-xs text-slate-400 mt-1">PHP {{ $status['php_version'] }} • Laravel {{ $status['laravel_version'] }}</p>
        </div>

        <div class="p-5 rounded-2xl bg-[#1E293B] border border-slate-800">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Runtime & Environment</div>
            <div class="mt-2 text-lg font-bold text-white uppercase">{{ $status['environment'] }}</div>
            <p class="text-xs text-slate-400 mt-1">DB: {{ $status['db_connection'] }} • Storage Link: {{ $status['storage_linked'] ? 'OK' : 'Missing' }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- One-Click Git Deploy & Configuration -->
        <div class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800 space-y-5">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-base font-bold text-white">One-Click Git Pull &amp; Deploy</h3>
                    <p class="text-xs text-slate-400 mt-1">Pull latest commits from GitHub without touching <code>storage/app/*.json</code> data or <code>.env</code>.</p>
                </div>
                @if($status['is_dirty'])
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-500/15 text-amber-300 border border-amber-500/30">
                        {{ count($status['dirty_files']) }} uncommitted file(s)
                    </span>
                @endif
            </div>

            <form action="{{ route('admin.deploy.pull') }}" method="POST" class="p-4 rounded-xl bg-slate-900/70 border border-slate-800 space-y-3">
                @csrf
                <div class="flex flex-wrap gap-4 text-xs text-slate-300">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="run_migrate" value="1" checked class="rounded bg-slate-800 border-slate-700 text-red-600 focus:ring-red-600">
                        <span>Run <code>php artisan migrate --force</code></span>
                    </label>
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="rebuild_cache" value="1" class="rounded bg-slate-800 border-slate-700 text-red-600 focus:ring-red-600">
                        <span>Rebuild route/config/view caches after pull</span>
                    </label>
                </div>
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-red-600 hover:bg-red-500 text-white font-semibold text-sm transition-colors shadow-lg shadow-red-600/20 cursor-pointer">
                    Pull Latest from {{ $settings['git_remote'] ?? 'origin' }}/{{ $settings['git_branch'] ?? 'main' }} &amp; Deploy
                </button>
            </form>

            <!-- Git & Webhook Settings -->
            <form action="{{ route('admin.deploy.config') }}" method="POST" class="space-y-4 pt-2 border-t border-slate-800">
                @csrf
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Git &amp; Webhook Configuration</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Git Remote Name</label>
                        <input type="text" name="git_remote" value="{{ $settings['git_remote'] ?? 'origin' }}" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Deploy Branch</label>
                        <input type="text" name="git_branch" value="{{ $settings['git_branch'] ?? 'main' }}" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white">
                    </div>
                </div>

                <div>
                    <label class="block text-xs text-slate-400 mb-1">Webhook Secret (for GitHub Auto-Deploy)</label>
                    <div class="flex gap-2">
                        <input type="text" name="deploy_webhook_secret" value="{{ $settings['deploy_webhook_secret'] ?? '' }}" placeholder="Click Generate or paste secret" class="flex-1 px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs font-mono text-white">
                        <button type="submit" name="generate_secret" value="1" class="px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200 border border-slate-700 cursor-pointer">
                            Generate
                        </button>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1.5">Webhook URL: <code class="text-slate-200">{{ $webhookUrl }}</code> (supports GitHub <code>X-Hub-Signature-256</code> or <code>X-Deploy-Token</code>)</p>
                </div>

                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold border border-slate-700 transition-colors cursor-pointer">
                    Save Git Settings
                </button>
            </form>
        </div>

        <!-- Artisan Cache, Maintenance & Backup Tools -->
        <div class="space-y-6">
            <div class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800 space-y-4">
                <h3 class="text-base font-bold text-white">Laravel Optimization &amp; Maintenance</h3>
                <div class="grid grid-cols-2 gap-3">
                    <form action="{{ route('admin.deploy.artisan') }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="optimize_clear">
                        <button type="submit" class="w-full py-2.5 px-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-white border border-slate-700 cursor-pointer">
                            Clear All Caches
                        </button>
                    </form>
                    <form action="{{ route('admin.deploy.artisan') }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="cache_all">
                        <button type="submit" class="w-full py-2.5 px-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-emerald-300 border border-slate-700 cursor-pointer">
                            Warm Config/Route/View Cache
                        </button>
                    </form>
                    <form action="{{ route('admin.deploy.artisan') }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="migrate">
                        <button type="submit" class="w-full py-2.5 px-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-white border border-slate-700 cursor-pointer">
                            Run DB Migrations
                        </button>
                    </form>
                    <form action="{{ route('admin.deploy.artisan') }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="storage_link">
                        <button type="submit" class="w-full py-2.5 px-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-white border border-slate-700 cursor-pointer">
                            Verify Storage Symlink
                        </button>
                    </form>
                </div>

                <!-- Maintenance Toggle -->
                <div class="pt-3 border-t border-slate-800">
                    @if($status['is_maintenance'])
                        <form action="{{ route('admin.deploy.artisan') }}" method="POST">
                            @csrf
                            <input type="hidden" name="action" value="maintenance_off">
                            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold cursor-pointer">
                                Bring Storefront Back Online (php artisan up)
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.deploy.artisan') }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="hidden" name="action" value="maintenance_on">
                            <input type="text" name="bypass_secret" value="bright-admin-preview" class="flex-1 px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs font-mono text-white" title="Bypass secret">
                            <button type="submit" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-xs font-semibold cursor-pointer">
                                Enable Maintenance
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- JSON Backup & Restore -->
            <div class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-white">Full Site Data Backup &amp; Restore</h3>
                        <p class="text-xs text-slate-400">Export or restore products, settings, orders, coupons, pages, and recipes.</p>
                    </div>
                    <a href="{{ route('admin.backup.download') }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold shrink-0">
                        Download JSON
                    </a>
                </div>

                <form action="{{ route('admin.backup.restore') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-2 pt-2 border-t border-slate-800" onsubmit="return confirm('Overwrite stored JSON settings/products/orders with this backup file?');">
                    @csrf
                    <input type="file" name="backup_file" accept=".json,application/json" required class="flex-1 text-xs text-slate-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-200">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-red-600 text-white text-xs font-semibold border border-slate-700 cursor-pointer">
                        Restore Backup
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Deploy History Logs -->
    <div data-admin-filter-group class="p-6 rounded-2xl bg-[#1E293B] border border-slate-800">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <div class="flex items-center gap-2">
                <h3 class="text-base font-bold text-white">Deployment &amp; System Activity Logs</h3>
                <span data-filter-count class="text-[11px] font-mono px-2 py-0.5 rounded bg-slate-800 text-slate-300 border border-slate-700"></span>
            </div>
            @if(!empty($logs))
                <div class="flex flex-wrap items-center gap-2">
                    <input type="search" data-filter-search placeholder="Search trigger, commit, summary..." class="px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-400">
                    <select data-filter-select="status" class="px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                        <option value="all">All Status</option>
                        <option value="success">Success</option>
                        <option value="failed">Failed</option>
                    </select>
                    <button type="button" data-filter-reset class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs text-slate-300 border border-slate-700 cursor-pointer">Reset</button>
                </div>
            @endif
        </div>
        @if(empty($logs))
            <p class="text-xs text-slate-400">No deployment or Artisan commands logged yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="py-2 pr-4">Time</th>
                            <th class="py-2 pr-4">Trigger</th>
                            <th class="py-2 pr-4">Branch / Commit</th>
                            <th class="py-2 pr-4">Status</th>
                            <th class="py-2">Summary</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70">
                        @foreach($logs as $log)
                            <tr data-filter-item data-search="{{ ($log['trigger'] ?? '') . ' ' . ($log['actor'] ?? '') . ' ' . ($log['commit'] ?? '') . ' ' . ($log['summary'] ?? '') }}" data-filter-status="{{ strtolower($log['status'] ?? 'info') }}">
                                <td class="py-2.5 pr-4 text-slate-400 whitespace-nowrap">{{ $log['timestamp'] ?? '-' }}</td>
                                <td class="py-2.5 pr-4 font-mono text-slate-200">{{ $log['trigger'] ?? 'manual' }} ({{ $log['actor'] ?? 'admin' }})</td>
                                <td class="py-2.5 pr-4 font-mono text-slate-300">{{ $log['branch'] ?? 'main' }} • {{ $log['commit'] ?? 'N/A' }}</td>
                                <td class="py-2.5 pr-4">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ ($log['status'] ?? '') === 'success' ? 'bg-emerald-500/15 text-emerald-300' : 'bg-red-500/15 text-red-300' }}">
                                        {{ strtoupper($log['status'] ?? 'info') }}
                                    </span>
                                </td>
                                <td class="py-2.5 text-slate-300">{{ $log['summary'] ?? '' }}</td>
                            </tr>
                        @endforeach
                        <tr data-filter-empty class="hidden">
                            <td colspan="5" class="py-6 text-center text-xs text-slate-400">No deployment logs match your search/status filter.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
