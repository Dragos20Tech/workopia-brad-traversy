<?php

use Framework\Database;

$config = require basePath('config/db.php');
$db = new Database($config);

$id = $_GET['id'] ?? null;

// inspect($id);

// ================= It's safer and prevents SQL injections ================= 
$params = [
    'id' => $id,
];

$listing = $db->query("SELECT * FROM listings WHERE id = :id", $params)->fetch();
// ================= It's safer and prevents SQL injections ================= 

loadView('listings/show', [
    'listing' => $listing
]);