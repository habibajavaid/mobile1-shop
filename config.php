<?php
$DB_HOST = getenv('PGHOST');
$DB_PORT = getenv('PGPORT') ?: '5432';
$DB_NAME = getenv('PGDATABASE');
$DB_USER = getenv('PGUSER');
$DB_PASS = getenv('PGPASSWORD');

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Strict']);

function db(): PDO
{
    global $DB_HOST, $DB_PORT, $DB_NAME, $DB_USER, $DB_PASS;
    return new PDO("pgsql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME;sslmode=require", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}