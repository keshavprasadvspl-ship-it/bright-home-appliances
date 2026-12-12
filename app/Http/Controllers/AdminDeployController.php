<?php

namespace App\Http\Controllers;

use App\Services\SiteConfigService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;

class AdminDeployController extends Controller
{
    private const BACKUP_FILES = [
        'settings.json',
        'products.json',
        'categories.json',
        'series.json',
        'product_types.json',
        'pages.json',
        'orders.json',
        'bulk_inquiries.json',
        'contacts.json',
        'warranties.json',
        'coupons.json',
        'recipes.json',
        'payment_gateways.json',
    ];

    /**
     * Show Git Deploy & System Diagnostics Center
     */
    public function index()
    {
        $settings = SiteConfigService::getSettings();
        $logs = SiteConfigService::getDeployLogs();
        $status = $this->gatherSystemStatus($settings);
        $webhookUrl = url('/api/deploy/webhook');

        $dataFiles = [];
        foreach (self::BACKUP_FILES as $file) {
            $path = storage_path('app/' . $file);
            $exists = File::exists($path);
            $dataFiles[] = [
                'name' => $file,
                'exists' => $exists,
                'size' => $exists ? File::size($path) : 0,
                'updated_at' => $exists ? date('d M Y, h:i A', File::lastModified($path)) : 'Default (in-memory)',
            ];
        }

        return view('admin.deploy', compact('settings', 'logs', 'status', 'webhookUrl', 'dataFiles'));
    }

    /**
     * Save Git branch, remote and webhook secret configuration
     */
    public function saveConfig(Request $request)
    {
        $validated = $request->validate([
            'git_remote' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z0-9_.\-]+$/'],
            'git_branch' => ['required', 'string', 'max:80', 'regex:/^[a-zA-Z0-9_.\-\/]+$/'],
            'deploy_webhook_secret' => 'nullable|string|max:120',
        ]);

        $settings = SiteConfigService::getSettings();
        $settings['git_remote'] = $validated['git_remote'];
        $settings['git_branch'] = $validated['git_branch'];

        if ($request->boolean('generate_secret')) {
            $settings['deploy_webhook_secret'] = Str::random(32);
        } elseif ($request->filled('deploy_webhook_secret')) {
            $settings['deploy_webhook_secret'] = trim((string) $validated['deploy_webhook_secret']);
        } elseif ($request->has('clear_secret')) {
            $settings['deploy_webhook_secret'] = '';
        }

        SiteConfigService::saveSettings($settings);

        return redirect()->route('admin.deploy')->with('success', 'Git & webhook deployment configuration saved.');
    }

    /**
     * Trigger one-click Git Pull & post-deploy Laravel pipeline
     */
    public function pullDeploy(Request $request)
    {
        $result = $this->executeDeploy(
            'manual',
            Auth::user()->email ?? 'admin',
            $request->boolean('run_migrate', true),
            $request->boolean('rebuild_cache', false)
        );

        $flashType = $result['success'] ? 'success' : 'error';

        return redirect()->route('admin.deploy')
            ->with($flashType, $result['message'])
            ->with('deploy_output', $result['output']);
    }

    /**
     * Execute safe Artisan maintenance / cache / database tasks
     */
    public function runArtisan(Request $request)
    {
        $action = (string) $request->input('action', '');
        $actor = Auth::user()->email ?? 'admin';
        $output = '';

        try {
            switch ($action) {
                case 'optimize_clear':
                    Artisan::call('optimize:clear');
        SiteConfigService::clearMemoryCache();
                    $output = trim(Artisan::output());
                    $msg = 'All Laravel caches (config, route, view, compiled) cleared.';
                    break;

                case 'cache_all':
                    Artisan::call('config:cache');
                    $output .= trim(Artisan::output()) . "\n";
                    Artisan::call('route:cache');
                    $output .= trim(Artisan::output()) . "\n";
                    Artisan::call('view:cache');
                    $output .= trim(Artisan::output());
                    $msg = 'Config, route, and Blade view caches rebuilt.';
                    break;

                case 'migrate':
                    Artisan::call('migrate', ['--force' => true]);
                    $output = trim(Artisan::output());
                    $msg = 'Database migrations executed successfully.';
                    break;

                case 'storage_link':
                    Artisan::call('storage:link');
                    $output = trim(Artisan::output());
                    $msg = 'Storage symbolic link checked/created.';
                    break;

                case 'maintenance_on':
                    $secret = preg_replace('/[^a-zA-Z0-9\-]/', '', (string) $request->input('bypass_secret', 'bright-admin-preview')) ?: 'bright-admin-preview';
                    Artisan::call('down', ['--secret' => $secret]);
                    $output = trim(Artisan::output()) . "\nBypass URL: " . url('/' . $secret);
                    $msg = "Maintenance mode enabled. Bypass URL: /{$secret}";
                    break;

                case 'maintenance_off':
                    Artisan::call('up');
                    $output = trim(Artisan::output());
                    $msg = 'Maintenance mode disabled — storefront is live.';
                    break;

                default:
                    return redirect()->route('admin.deploy')->with('error', 'Unknown system command requested.');
            }

            SiteConfigService::appendDeployLog([
                'trigger' => 'artisan:' . $action,
                'actor' => $actor,
                'status' => 'success',
                'branch' => SiteConfigService::getSettings()['git_branch'] ?? 'main',
                'commit' => $this->getHeadCommitHash(),
                'summary' => $msg,
                'output' => $output,
            ]);

            return redirect()->route('admin.deploy')
                ->with('success', $msg)
                ->with('deploy_output', $output);
        } catch (\Throwable $e) {
            SiteConfigService::appendDeployLog([
                'trigger' => 'artisan:' . $action,
                'actor' => $actor,
                'status' => 'failed',
                'branch' => SiteConfigService::getSettings()['git_branch'] ?? 'main',
                'commit' => $this->getHeadCommitHash(),
                'summary' => $e->getMessage(),
                'output' => $output,
            ]);

            return redirect()->route('admin.deploy')->with('error', 'Command failed: ' . $e->getMessage());
        }
    }

    /**
     * Download full JSON backup of all store settings, catalog, orders, and content
     */
    public function downloadBackup()
    {
        $bundle = [
            'app' => 'Bright Home Appliances',
            'exported_at' => now()->toIso8601String(),
            'files' => [],
        ];

        foreach (self::BACKUP_FILES as $file) {
            $path = storage_path('app/' . $file);
            if (File::exists($path)) {
                $decoded = json_decode((string) File::get($path), true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $bundle['files'][$file] = $decoded;
                }
            }
        }

        $filename = 'bright-home-backup-' . date('Y-m-d-His') . '.json';
        $json = json_encode($bundle, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return response($json, 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Restore JSON backup bundle uploaded from Admin Panel
     */
    public function restoreBackup(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|file|mimes:json,txt|max:10240',
        ]);

        $raw = file_get_contents($request->file('backup_file')->getRealPath());
        $decoded = json_decode((string) $raw, true);

        if (!is_array($decoded) || !isset($decoded['files']) || !is_array($decoded['files'])) {
            return redirect()->route('admin.deploy')->with('error', 'Invalid backup JSON file format.');
        }

        $restoredCount = 0;
        foreach ($decoded['files'] as $filename => $content) {
            if (!in_array($filename, self::BACKUP_FILES, true) || !is_array($content)) {
                continue;
            }
            $path = storage_path('app/' . $filename);
            if (!File::isDirectory(dirname($path))) {
                File::makeDirectory(dirname($path), 0755, true);
            }
            File::put($path, json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
            $restoredCount++;
        }

        Artisan::call('optimize:clear');
        SiteConfigService::clearMemoryCache();

        SiteConfigService::appendDeployLog([
            'trigger' => 'backup:restore',
            'actor' => Auth::user()->email ?? 'admin',
            'status' => 'success',
            'branch' => SiteConfigService::getSettings()['git_branch'] ?? 'main',
            'commit' => $this->getHeadCommitHash(),
            'summary' => "Restored {$restoredCount} configuration/data files from JSON backup.",
            'output' => '',
        ]);

        return redirect()->route('admin.deploy')->with('success', "Restored {$restoredCount} data store files from backup.");
    }

    /**
     * Public webhook endpoint for automated GitHub / CI deploys
     */
    public function webhook(Request $request)
    {
        $settings = SiteConfigService::getSettings();
        $secret = trim((string) ($settings['deploy_webhook_secret'] ?? ''));

        if ($secret === '') {
            return response()->json([
                'success' => false,
                'message' => 'Deploy webhook secret is not configured in Admin Panel.',
            ], 403);
        }

        $authorized = false;

        // GitHub X-Hub-Signature-256 verification
        $hubSig = (string) $request->header('X-Hub-Signature-256', '');
        if ($hubSig !== '') {
            $expected = 'sha256=' . hash_hmac('sha256', $request->getContent(), $secret);
            $authorized = hash_equals($expected, $hubSig);
        }

        // Direct token header or query/body fallback
        if (!$authorized) {
            $token = (string) ($request->header('X-Deploy-Token') ?: $request->input('token', ''));
            if ($token !== '') {
                $authorized = hash_equals($secret, $token);
            }
        }

        if (!$authorized) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid deploy webhook signature or token.',
            ], 401);
        }

        $result = $this->executeDeploy('webhook', 'GitHub Webhook', true, false);

        return response()->json($result, $result['success'] ? 200 : 500);
    }

    /**
     * Gather Git & Laravel runtime status safely
     */
    private function gatherSystemStatus(array $settings): array
    {
        $procAvailable = function_exists('proc_open');
        $gitExists = is_dir(base_path('.git'));

        $status = [
            'proc_open' => $procAvailable,
            'git_exists' => $gitExists,
            'git_binary' => false,
            'current_branch' => $settings['git_branch'] ?? 'main',
            'commit_hash' => 'N/A',
            'commit_message' => 'Repository not linked (.git directory absent)',
            'commit_date' => '-',
            'commit_author' => '-',
            'remote_url' => '-',
            'is_dirty' => false,
            'dirty_files' => [],
            'is_maintenance' => App::isDownForMaintenance(),
            'storage_linked' => file_exists(public_path('storage')),
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'environment' => app()->environment(),
            'db_connection' => config('database.default'),
        ];

        if (!$procAvailable || !$gitExists) {
            return $status;
        }

        $ver = $this->runGitCommand(['git', '--version']);
        if (!$ver['success']) {
            return $status;
        }
        $status['git_binary'] = true;

        $branch = $this->runGitCommand(['git', 'rev-parse', '--abbrev-ref', 'HEAD']);
        if ($branch['success'] && $branch['output'] !== '') {
            $status['current_branch'] = trim($branch['output']);
        }

        $log = $this->runGitCommand(['git', 'log', '-1', '--pretty=format:%h|%s|%ci|%an']);
        if ($log['success'] && str_contains($log['output'], '|')) {
            [$hash, $msg, $date, $author] = array_pad(explode('|', trim($log['output']), 4), 4, '-');
            $status['commit_hash'] = $hash;
            $status['commit_message'] = $msg;
            $status['commit_date'] = $date;
            $status['commit_author'] = $author;
        }

        $remoteName = $settings['git_remote'] ?? 'origin';
        $remote = $this->runGitCommand(['git', 'remote', 'get-url', $remoteName]);
        if ($remote['success']) {
            $status['remote_url'] = $this->maskGitCredentials(trim($remote['output']));
        }

        $dirty = $this->runGitCommand(['git', 'status', '--short']);
        if ($dirty['success'] && trim($dirty['output']) !== '') {
            $lines = array_values(array_filter(explode("\n", trim($dirty['output']))));
            $status['is_dirty'] = count($lines) > 0;
            $status['dirty_files'] = array_slice($lines, 0, 20);
        }

        return $status;
    }

    /**
     * Execute git pull + optional migrate + cache clear and record deploy log
     */
    private function executeDeploy(string $trigger, string $actor, bool $runMigrate = true, bool $rebuildCache = false): array
    {
        $settings = SiteConfigService::getSettings();
        $remote = preg_replace('/[^a-zA-Z0-9_.\-]/', '', (string) ($settings['git_remote'] ?? 'origin')) ?: 'origin';
        $branch = preg_replace('/[^a-zA-Z0-9_.\-\/]/', '', (string) ($settings['git_branch'] ?? 'main')) ?: 'main';
        $outputLog = [];

        if (!function_exists('proc_open')) {
            $msg = 'PHP proc_open() is disabled on this server, so shell git pull cannot run from PHP. Use Artisan/Cache controls below or Hostinger Git Auto-Deploy.';
            SiteConfigService::appendDeployLog([
                'trigger' => $trigger,
                'actor' => $actor,
                'status' => 'failed',
                'branch' => $branch,
                'commit' => 'N/A',
                'summary' => $msg,
                'output' => '',
            ]);
            return ['success' => false, 'message' => $msg, 'output' => $msg];
        }

        if (!is_dir(base_path('.git'))) {
            $msg = 'No .git repository directory found at ' . base_path() . '. Deploy via Hostinger Git or clone the repo first.';
            SiteConfigService::appendDeployLog([
                'trigger' => $trigger,
                'actor' => $actor,
                'status' => 'failed',
                'branch' => $branch,
                'commit' => 'N/A',
                'summary' => $msg,
                'output' => '',
            ]);
            return ['success' => false, 'message' => $msg, 'output' => $msg];
        }

        $pull = $this->runGitCommand(['git', 'pull', $remote, $branch], 90);
        $outputLog[] = "$ git pull {$remote} {$branch}\n" . ($pull['output'] ?: '(no output)');

        if (!$pull['success']) {
            $outputText = $this->maskGitCredentials(implode("\n\n", $outputLog));
            $msg = "Git pull failed for {$remote}/{$branch}. See console output below.";
            SiteConfigService::appendDeployLog([
                'trigger' => $trigger,
                'actor' => $actor,
                'status' => 'failed',
                'branch' => $branch,
                'commit' => $this->getHeadCommitHash(),
                'summary' => $msg,
                'output' => $outputText,
            ]);
            return ['success' => false, 'message' => $msg, 'output' => $outputText];
        }

        try {
            if ($runMigrate) {
                Artisan::call('migrate', ['--force' => true]);
                $outputLog[] = "$ php artisan migrate --force\n" . trim(Artisan::output());
            }

            Artisan::call('optimize:clear');
        SiteConfigService::clearMemoryCache();
            $outputLog[] = "$ php artisan optimize:clear\n" . trim(Artisan::output());

            if ($rebuildCache) {
                Artisan::call('config:cache');
                Artisan::call('route:cache');
                Artisan::call('view:cache');
                $outputLog[] = "$ php artisan config:cache && route:cache && view:cache\nCaches rebuilt.";
            }
        } catch (\Throwable $e) {
            $outputLog[] = 'Post-deploy Artisan error: ' . $e->getMessage();
        }

        $head = $this->getHeadCommitHash();
        $outputText = $this->maskGitCredentials(implode("\n\n", $outputLog));
        $msg = "Deployed {$remote}/{$branch} (commit {$head}) successfully.";

        SiteConfigService::appendDeployLog([
            'trigger' => $trigger,
            'actor' => $actor,
            'status' => 'success',
            'branch' => $branch,
            'commit' => $head,
            'summary' => $msg,
            'output' => $outputText,
        ]);

        return ['success' => true, 'message' => $msg, 'output' => $outputText];
    }

    private function runGitCommand(array $command, int $timeout = 20): array
    {
        try {
            $process = new Process($command, base_path());
            $process->setTimeout($timeout);
            $process->run();

            return [
                'success' => $process->isSuccessful(),
                'output' => trim($process->getOutput() . "\n" . $process->getErrorOutput()),
                'exit_code' => $process->getExitCode(),
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'output' => $e->getMessage(),
                'exit_code' => 1,
            ];
        }
    }

    private function getHeadCommitHash(): string
    {
        if (!function_exists('proc_open') || !is_dir(base_path('.git'))) {
            return 'N/A';
        }
        $res = $this->runGitCommand(['git', 'rev-parse', '--short', 'HEAD'], 10);
        return $res['success'] && $res['output'] !== '' ? trim($res['output']) : 'N/A';
    }

    private function maskGitCredentials(string $text): string
    {
        return (string) preg_replace('/(https?:\/\/)([^:@\s]+:[^@\s]+@)/i', '$1***@', $text);
    }
}
