<?php
require 'config.php';

$pdo = db_connect();

$stmt = $pdo->query("SELECT * FROM games ORDER BY game_id DESC");
$games = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($games);
