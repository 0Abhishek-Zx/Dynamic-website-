<?php
require_once 'config.php';

header('Content-Type: text/plain');

try {
    $pdo = db_connect();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo 'Method not allowed';
        exit;
    }

    if (!isset($_POST['id'])) {
        echo 'No ID provided';
        exit;
    }

    $id = intval($_POST['id']);

    $stmt = $pdo->prepare('DELETE FROM games WHERE Game_ID = :Game_ID');
    $stmt->bindParam(':Game_ID', $id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo 'success';
    } else {
        echo 'error';
    }
} catch (PDOException $e) {
    echo 'Database error';
}
?>
