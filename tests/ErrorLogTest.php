<?php

namespace PocketErrorLog\Tests;

require __DIR__ . '/../vendor/autoload.php';

use PocketErrorLog\ErrorLog;
use PocketTesting\Testing;

class ErrorLogTest extends Testing
{
    public function run()
    {
        // Step 1: set custom log path
        $tempLogPath = __DIR__ . '/../storage/logs/test.log';
        ErrorLog::setLogPath($tempLogPath);

        // Step 2: log a message
        $message = "Test log entry";
        $result = ErrorLog::log($message);

        // Step 3: check if log method returned true
        $this->checkTrue($result, "Log function should return true");

        // Step 4: verify file exists
        $this->checkTrue(file_exists($tempLogPath), "Log file should be created");

        // Step 5: verify content includes message
        $logContent = file_get_contents($tempLogPath);
        $this->checkTrue(strpos($logContent, $message) !== false, "Log file should contain message");

        
    }
}

$test = new ErrorLogTest();
$test->run();
