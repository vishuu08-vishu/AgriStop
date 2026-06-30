<?php
echo "<h1>✅ FINAL AgriStop Setup - All Tables for No Errors</h1><hr>";
try {
    $pdo = new PDO("mysql:host=localhost", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $pdo->exec("DROP DATABASE
