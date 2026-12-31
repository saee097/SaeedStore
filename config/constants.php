<?php

// Environment variables override these local development defaults.
if (!defined('APP_ENV')) {
	define('APP_ENV', getenv('APP_ENV') ?: 'development');
}
if (!defined('HOST')) {
	define('HOST', getenv('DB_HOST') ?: 'localhost');
}
if (!defined('USER')) {
	define('USER', getenv('DB_USER') ?: 'root');
}
if (!defined('PASSWORD')) {
	define('PASSWORD', getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '');
}
if (!defined('DATABASE_NAME')) {
	define('DATABASE_NAME', getenv('DB_NAME') ?: 'khanstore');
}
if (!defined('CURRENCY')) {
	define('CURRENCY', getenv('APP_CURRENCY') ?: '€');
}
