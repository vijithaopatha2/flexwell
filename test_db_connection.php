<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'app/core/Database.php';

class TestDatabaseConnection
{
    use Database;

    public function test()
    {
        $this->testConnection();
    }
}

$test = new TestDatabaseConnection();
$test->test();