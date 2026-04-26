<?php

if (!isset($_SERVER['SERVER_NAME'])) {
    $_SERVER['SERVER_NAME'] = 'localhost';
}

if($_SERVER['SERVER_NAME'] == 'localhost')
{
	/** database config **/
	define('DBNAME', 'Flexwell_DB');
	define('DBHOST', 'localhost');
	define('DBUSER', 'root');
	define('DBPASS', '');
	define('DBDRIVER', '');
    define ('PAYHERE_MERCHANT_ID', '1229714');
    define('PAYHERE_SECRET', 'MzI1MzcwOTcwNDEyMTE1OTIyMzEzMDg4NTE2MDc4NTg0OTA0MTUy');
    define('PAYHERE_CURRENCY', 'LKR');
	
	define('ROOT', 'http://localhost/Flexwell/public');

} else {

    // database configuration
    define('DBNAME', 'my_db');
    define('DBHOST', 'localhost');
    define('DBUSER', 'root');
    define('DBPASS', '');
    define('DBDRIVER', 'mysql');

    define('ROOT', 'http://www.yourwebsite.com');
}


define('APP_NAME', "My website");
define('APP_DESC', "My website on the planet");

/** true means show errors **/
define('DEBUG', true);
