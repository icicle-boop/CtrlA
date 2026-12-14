<?php
require_once 'PHP/pages.php';

header("Content-Type: application/json");

// Gets the keyboard's base price
$cases = $conn -> query("
    SELECT case_id, case_name, price
    FROM cases
") -> fetchAll(PDO::FETCH_ASSOC);

// Gets the keycap's price
$keycaps = $conn -> query("
    SELECT keycaps_id, theme, profile, price
    FROM keycaps
") -> fetchAll(PDO::FETCH_ASSOC);

// Gets the switch's price
$switches = $conn -> query("
    SELECT switch_name, price
    FROM switch_type
") -> fetchAll(PDO::FETCH_ASSOC);

// Sends prices to JavaScript
echo json_encode([
    'cases' => $cases,
    'keycaps' => $keycaps,
    'switches' => $switches
]);
?>