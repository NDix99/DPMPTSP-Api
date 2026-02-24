<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;

class BackupController extends Controller
{
    private $backupPath = 'backups/database';

    /**
     * Get list of all backups
     */
    public function index()
    {
        try {
            $backups = [];
            $files = Storage::disk('local')->files($this->backupPath);

            foreach ($files as $file) {
                if (pathinfo($file, PATHINFO_EXTENSION) === 'sql') {
                    $backups[] = [
                        'id' => basename($file),
                        'name' => basename($file),
                        'size' => $this->formatBytes(Storage::disk('local')->size($file)),
                        'size_bytes' => Storage::disk('local')->size($file),
                        'created_at' => Carbon::createFromTimestamp(Storage::disk('local')->lastModified($file))->toISOString(),
                        'type' => $this->getBackupType($file),
                        'status' => 'success',
                        'path' => $file,
                    ];
                }
            }

            // Sort by created_at descending
            usort($backups, function ($a, $b) {
                return strtotime($b['created_at']) - strtotime($a['created_at']);
            });

            return response()->json([
                'success' => true,
                'data' => $backups,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch backups: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get backup statistics
     */
    public function statistics()
    {
        try {
            $files = Storage::disk('local')->files($this->backupPath);
            $backups = [];

            foreach ($files as $file) {
                if (pathinfo($file, PATHINFO_EXTENSION) === 'sql') {
                    $backups[] = [
                        'size' => Storage::disk('local')->size($file),
                        'type' => $this->getBackupType($file),
                        'status' => 'success',
                    ];
                }
            }

            $totalSize = array_sum(array_column($backups, 'size'));
            $autoBackupCount = count(array_filter($backups, fn($b) => $b['type'] === 'auto'));
            $manualBackupCount = count(array_filter($backups, fn($b) => $b['type'] === 'manual'));
            $successCount = count(array_filter($backups, fn($b) => $b['status'] === 'success'));

            return response()->json([
                'success' => true,
                'data' => [
                    'total_backups' => count($backups),
                    'total_size' => $this->formatBytes($totalSize),
                    'total_size_bytes' => $totalSize,
                    'auto_backup_count' => $autoBackupCount,
                    'manual_backup_count' => $manualBackupCount,
                    'success_count' => $successCount,
                    'success_rate' => count($backups) > 0 ? ($successCount / count($backups)) * 100 : 0,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch statistics: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create a new backup
     */
    public function create(Request $request)
    {
        try {
            $type = $request->get('type', 'manual');
            $timestamp = now()->format('Ymd_His');
            $filename = "backup_users_{$timestamp}.sql";
            $filepath = storage_path("app/{$this->backupPath}/{$filename}");

            // Create directory if not exists
            if (!Storage::disk('local')->exists($this->backupPath)) {
                Storage::disk('local')->makeDirectory($this->backupPath);
            }

            // Get database configuration
            $database = config('database.default');
            $connection = config("database.connections.{$database}");

            if ($database === 'mysql') {
                $this->createMySQLBackup($connection, $filepath);
            } elseif ($database === 'sqlite') {
                $this->createSQLiteBackup($connection, $filepath);
            } else {
                throw new \Exception("Unsupported database type: {$database}");
            }

            return response()->json([
                'success' => true,
                'message' => 'Backup created successfully',
                'data' => [
                    'filename' => $filename,
                    'size' => $this->formatBytes(filesize($filepath)),
                    'created_at' => now()->toISOString(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create backup: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Download a backup file
     */
    public function download($filename)
    {
        try {
            $filepath = "{$this->backupPath}/{$filename}";

            if (!Storage::disk('local')->exists($filepath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Backup file not found',
                ], 404);
            }

            return Storage::disk('local')->download($filepath);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to download backup: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a backup file
     */
    public function destroy($filename)
    {
        try {
            $filepath = "{$this->backupPath}/{$filename}";

            if (!Storage::disk('local')->exists($filepath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Backup file not found',
                ], 404);
            }

            Storage::disk('local')->delete($filepath);

            return response()->json([
                'success' => true,
                'message' => 'Backup deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete backup: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Restore database from backup
     */
    public function restore(Request $request, $filename)
    {
        try {
            $filepath = storage_path("app/{$this->backupPath}/{$filename}");

            if (!file_exists($filepath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Backup file not found',
                ], 404);
            }

            $database = config('database.default');
            $connection = config("database.connections.{$database}");

            if ($database === 'mysql') {
                $this->restoreMySQLBackup($connection, $filepath);
            } elseif ($database === 'sqlite') {
                $this->restoreSQLiteBackup($connection, $filepath);
            } else {
                throw new \Exception("Unsupported database type: {$database}");
            }

            return response()->json([
                'success' => true,
                'message' => 'Database restored successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to restore backup: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create MySQL backup
     */
    private function createMySQLBackup($connection, $filepath)
    {
        $host = $connection['host'];
        $port = $connection['port'] ?? 3306;
        $database = $connection['database'];
        $username = $connection['username'];
        $password = $connection['password'];

        $command = sprintf(
            'mysqldump --host=%s --port=%s --user=%s --password=%s %s > %s',
            escapeshellarg($host),
            escapeshellarg($port),
            escapeshellarg($username),
            escapeshellarg($password),
            escapeshellarg($database),
            escapeshellarg($filepath)
        );

        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            throw new \Exception('MySQL backup failed');
        }
    }

    /**
     * Create SQLite backup
     */
    private function createSQLiteBackup($connection, $filepath)
    {
        $dbPath = $connection['database'];
        
        if (!file_exists($dbPath)) {
            throw new \Exception('SQLite database file not found');
        }

        // For SQLite, we'll export as SQL dump
        $db = new \SQLite3($dbPath);
        $tables = [];
        
        // Get all tables
        $result = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $tables[] = $row['name'];
        }

        $sql = "-- SQLite Database Backup\n";
        $sql .= "-- Generated: " . now()->toDateTimeString() . "\n\n";

        foreach ($tables as $table) {
            // Get table schema
            $result = $db->query("SELECT sql FROM sqlite_master WHERE type='table' AND name='{$table}'");
            $row = $result->fetchArray(SQLITE3_ASSOC);
            $sql .= $row['sql'] . ";\n\n";

            // Get table data
            $result = $db->query("SELECT * FROM {$table}");
            while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
                $columns = array_keys($row);
                $values = array_map(function($val) use ($db) {
                    return is_null($val) ? 'NULL' : "'" . $db->escapeString($val) . "'";
                }, array_values($row));
                
                $sql .= "INSERT INTO {$table} (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";
            }
            $sql .= "\n";
        }

        file_put_contents($filepath, $sql);
        $db->close();
    }

    /**
     * Restore MySQL backup
     */
    private function restoreMySQLBackup($connection, $filepath)
    {
        $host = $connection['host'];
        $port = $connection['port'] ?? 3306;
        $database = $connection['database'];
        $username = $connection['username'];
        $password = $connection['password'];

        $command = sprintf(
            'mysql --host=%s --port=%s --user=%s --password=%s %s < %s',
            escapeshellarg($host),
            escapeshellarg($port),
            escapeshellarg($username),
            escapeshellarg($password),
            escapeshellarg($database),
            escapeshellarg($filepath)
        );

        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            throw new \Exception('MySQL restore failed');
        }
    }

    /**
     * Restore SQLite backup
     */
    private function restoreSQLiteBackup($connection, $filepath)
    {
        $dbPath = $connection['database'];
        $sql = file_get_contents($filepath);

        $db = new \SQLite3($dbPath);
        $db->exec($sql);
        $db->close();
    }

    /**
     * Format bytes to human readable
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    /**
     * Determine backup type from filename
     */
    private function getBackupType($filename)
    {
        // If filename contains 'auto' or matches auto backup pattern (daily at 00:00)
        if (strpos($filename, 'auto') !== false || preg_match('/_000000\.sql$/', $filename)) {
            return 'auto';
        }
        return 'manual';
    }
}
