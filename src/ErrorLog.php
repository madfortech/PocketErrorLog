<?php
namespace PocketErrorLog;

class ErrorLog 
{
    private static $logDir = __DIR__ . '/../storage/logs/';  // Changed to storage folder
    private static $logFile = 'app.log';

    public static function log(string $message, string $level = 'ERROR', array $context = []): bool 
    {
        $logDir = rtrim(self::$logDir, '/') . '/';
        $logPath = $logDir . self::$logFile;
        
        // Try to create directory if needed
        if (!is_dir($logDir)) {
            if (!@mkdir($logDir, 0755, true) && !is_dir($logDir)) {
                // Fallback to system tmp directory if needed
                $logDir = sys_get_temp_dir() . '/logs/';
                $logPath = $logDir . self::$logFile;
                @mkdir($logDir, 0755, true);
            }
        }
        
        // Try to create file if needed
        if (!file_exists($logPath)) {
            @touch($logPath);
            @chmod($logPath, 0644);
        }
        
        // Build log entry
        $logEntry = sprintf(
            "[%s] %s: %s %s\n",
            date('Y-m-d H:i:s'),
            strtoupper($level),
            $message,
            !empty($context) ? json_encode($context, JSON_UNESCAPED_SLASHES) : ''
        );
        
        // Try to write log
        $result = @file_put_contents($logPath, $logEntry, FILE_APPEND);
        
        // Final fallback to PHP error log if all else fails
        if ($result === false) {
            error_log('Failed to write log: ' . $logEntry);
            return false;
        }
        
        return true;
    }

    public static function setLogPath(string $path): void 
    {
        self::$logDir = dirname($path) . '/';
        self::$logFile = basename($path);
    }
    
    public static function getLogPath(): string
    {
        return self::$logDir . self::$logFile;
    }
}