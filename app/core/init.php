<?php

spl_autoload_register(function ($classname) {
    // Skip classes with namespaces (like Google\Client)
    if (strpos($classname, '\\') !== false) {
        return;
    }
    
    $filename = "../app/models/" . ucfirst($classname) . ".php";
    if (file_exists($filename)) {
        require $filename;
    }
});


require 'config.php';
require 'functions.php';
require 'Database.php';
require 'Model.php';
require 'Controller.php';
require 'App.php';
