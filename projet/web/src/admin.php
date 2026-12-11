<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo "Access denied";
    exit;
}
echo "<h1>Bienvenue admin</h1>";
echo "<p>FLAG{sqli_auth_bypass_acme}</p>";
echo "<p>Sauvegarde credentials DB interne: root / rootpass @ 172.28.0.12</p>";
