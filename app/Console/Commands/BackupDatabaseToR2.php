<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class BackupDatabaseToR2 extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:backup-to-r2';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backup the MySQL/MariaDB database and upload it to Cloudflare R2';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $filename = 'backup-'.Carbon::now()->format('Y-m-d-H-i-s').'.sql';
        $tempPath = storage_path('app/'.$filename);

        if (! is_dir(dirname($tempPath))) {
            mkdir(dirname($tempPath), 0755, true);
        }

        $this->info("Starting database backup: {$filename}");

        try {
            $connectionName = config('database.default');
            $dbConfig = config("database.connections.{$connectionName}", []);
            $driver = $dbConfig['driver'] ?? 'mysql';

            if (in_array($driver, ['mysql', 'mariadb'], true)) {
                $dumped = $this->dumpMysql($dbConfig, $tempPath, $connectionName);
            } elseif ($driver === 'pgsql') {
                $dumped = $this->dumpPostgres($dbConfig, $tempPath);
            } else {
                $this->error("Unsupported database driver for backup: {$driver}");

                return 1;
            }

            if (! $dumped || ! file_exists($tempPath) || filesize($tempPath) === 0) {
                $this->error('Database dump failed!');
                Log::error("Database backup failed for {$filename}");

                return 1;
            }

            $this->info('Backup file created locally. Uploading to R2...');

            $disk = 'r2';
            $stream = fopen($tempPath, 'r');
            Storage::disk($disk)->put('backups/'.$filename, $stream ?: file_get_contents($tempPath));
            if (is_resource($stream)) {
                fclose($stream);
            }

            $this->info("Successfully uploaded backup to R2: backups/{$filename}");
            Log::info("Database backup successful: {$filename}");

            $this->cleanupOldBackups($disk);

            return 0;
        } catch (\Throwable $e) {
            $this->error('Backup failed: '.$e->getMessage());
            Log::error('Database backup failed: '.$e->getMessage());

            return 1;
        } finally {
            if (file_exists($tempPath)) {
                @unlink($tempPath);
            }
        }
    }

    /**
     * Attempt mysqldump first, then fall back to pure PHP PDO export for shared hosting.
     */
    protected function dumpMysql(array $dbConfig, string $tempPath, string $connectionName): bool
    {
        if ($this->canUseExec()) {
            $cnfPath = tempnam(sys_get_temp_dir(), 'mycnf_');
            if ($cnfPath !== false) {
                try {
                    $cnfLines = [
                        '[client]',
                        'host='.(string) ($dbConfig['host'] ?? '127.0.0.1'),
                        'port='.(string) ($dbConfig['port'] ?? '3306'),
                        'user='.(string) ($dbConfig['username'] ?? ''),
                        'password="'.$this->escapeMyCnfValue((string) ($dbConfig['password'] ?? '')).'"',
                    ];
                    if (! empty($dbConfig['unix_socket'])) {
                        $cnfLines[] = 'socket='.(string) $dbConfig['unix_socket'];
                    }
                    file_put_contents($cnfPath, implode("\n", $cnfLines)."\n");
                    @chmod($cnfPath, 0600);

                    $command = sprintf(
                        'mysqldump --defaults-extra-file=%s --single-transaction --quick %s > %s 2>&1',
                        escapeshellarg($cnfPath),
                        escapeshellarg((string) ($dbConfig['database'] ?? '')),
                        escapeshellarg($tempPath)
                    );

                    $output = [];
                    $returnVar = null;
                    exec($command, $output, $returnVar);

                    if ($returnVar === 0 && file_exists($tempPath) && filesize($tempPath) > 0) {
                        return true;
                    }

                    Log::warning('mysqldump unavailable or failed; falling back to PHP PDO dump.', [
                        'code' => $returnVar,
                        'output' => implode("\n", $output),
                    ]);
                } finally {
                    @unlink($cnfPath);
                }
            }
        }

        return $this->dumpMysqlViaPdo($connectionName, $tempPath);
    }

    /**
     * Pure PHP PDO SQL export fallback when exec() or mysqldump is unavailable on shared hosting.
     */
    protected function dumpMysqlViaPdo(string $connectionName, string $tempPath): bool
    {
        $pdo = DB::connection($connectionName)->getPdo();
        $handle = fopen($tempPath, 'wb');
        if (! $handle) {
            return false;
        }

        try {
            fwrite($handle, "-- Pathology SaaS MySQL Backup\n-- Generated: ".now()->toIso8601String()."\n\n");
            fwrite($handle, "SET FOREIGN_KEY_CHECKS=0;\n\n");

            $tables = $pdo->query('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"')->fetchAll(\PDO::FETCH_NUM);

            foreach ($tables as $row) {
                $table = $row[0];
                $quotedTable = '`'.str_replace('`', '``', $table).'`';

                $createStmt = $pdo->query("SHOW CREATE TABLE {$quotedTable}")->fetch(\PDO::FETCH_NUM);
                if (! $createStmt || empty($createStmt[1])) {
                    continue;
                }

                fwrite($handle, "DROP TABLE IF EXISTS {$quotedTable};\n");
                fwrite($handle, $createStmt[1].";\n\n");

                $stmt = $pdo->query("SELECT * FROM {$quotedTable}");
                $batchValues = [];
                $columnList = null;

                while ($record = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                    if ($columnList === null) {
                        $cols = array_map(fn ($c) => '`'.str_replace('`', '``', $c).'`', array_keys($record));
                        $columnList = implode(', ', $cols);
                    }

                    $vals = array_map(function ($value) use ($pdo) {
                        if ($value === null) {
                            return 'NULL';
                        }
                        if (is_bool($value)) {
                            return $value ? '1' : '0';
                        }

                        return $pdo->quote((string) $value);
                    }, array_values($record));

                    $batchValues[] = '('.implode(', ', $vals).')';

                    if (count($batchValues) >= 200) {
                        fwrite($handle, "INSERT INTO {$quotedTable} ({$columnList}) VALUES\n".implode(",\n", $batchValues).";\n");
                        $batchValues = [];
                    }
                }

                if (! empty($batchValues) && $columnList !== null) {
                    fwrite($handle, "INSERT INTO {$quotedTable} ({$columnList}) VALUES\n".implode(",\n", $batchValues).";\n");
                }

                fwrite($handle, "\n");
            }

            fwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");

            return true;
        } finally {
            fclose($handle);
        }
    }

    protected function dumpPostgres(array $dbConfig, string $tempPath): bool
    {
        if (! $this->canUseExec()) {
            return false;
        }

        putenv('PGPASSWORD='.(string) ($dbConfig['password'] ?? ''));

        $command = sprintf(
            'pg_dump -h %s -p %s -U %s %s > %s',
            escapeshellarg((string) ($dbConfig['host'] ?? '127.0.0.1')),
            escapeshellarg((string) ($dbConfig['port'] ?? '5432')),
            escapeshellarg((string) ($dbConfig['username'] ?? '')),
            escapeshellarg((string) ($dbConfig['database'] ?? '')),
            escapeshellarg($tempPath)
        );

        $output = [];
        $returnVar = null;
        exec($command, $output, $returnVar);

        return $returnVar === 0;
    }

    protected function canUseExec(): bool
    {
        if (! function_exists('exec')) {
            return false;
        }

        $disabled = array_map('trim', explode(',', (string) ini_get('disable_functions')));

        return ! in_array('exec', $disabled, true);
    }

    protected function escapeMyCnfValue(string $value): string
    {
        return str_replace(['\\', '"'], ['\\\\', '\\"'], $value);
    }

    protected function cleanupOldBackups(string $disk): void
    {
        $files = Storage::disk($disk)->allFiles('backups');
        $now = time();
        $daysToKeep = 30;

        foreach ($files as $file) {
            $timestamp = Storage::disk($disk)->lastModified($file);
            if ($now - $timestamp > ($daysToKeep * 24 * 60 * 60)) {
                Storage::disk($disk)->delete($file);
                $this->info("Deleted old backup: {$file}");
            }
        }
    }
}
