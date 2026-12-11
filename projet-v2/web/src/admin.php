<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo "Access denied";
    exit;
}
echo "<h1>Bienvenue admin</h1>";
echo "<p>FLAG{sqli_auth_bypass_acme}</p>";
echo "<p>Sauvegarde credentials DB interne (encodé) : cm9vdDpyb290cGFzc0AxNzIuMjguMC4xMg==</p>";
