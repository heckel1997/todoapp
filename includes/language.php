<?php
session_start();

// Standardsprache
$current_language = "de";

// Sprachdatei laden
$translations = require __DIR__ . "/../language/{$current_language}.php";

// Funktion für Übersetzungen
function t($key) {
    global $translations;
    return $translations[$key] ?? $key;
}