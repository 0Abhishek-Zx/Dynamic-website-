<?php
require_once 'config.php';

$pdo = db_connect();


function handle_form_submission() {
  global $pdo;
// valdiation code 
  if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $requiredFields = ['gameName', 'platform', 'releaseYear', 'rating', 'gamesPlayed'];
    foreach ($requiredFields as $field) {
      if (empty($_POST[$field])) {
        die("Error: Missing required field '$field'.");
      }
    }

    
    $gameName     = htmlspecialchars(trim($_POST['gameName']));
    $platform     = htmlspecialchars(trim($_POST['platform']));
    $genre        = isset($_POST['genre']) ? htmlspecialchars(trim($_POST['genre'])) : '';
    $releaseYear  = (int) $_POST['releaseYear'];
    $rating       = floatval($_POST['rating']);
    $gamesPlayed  = htmlspecialchars(trim($_POST['gamesPlayed']));

 
    if ($releaseYear < 1970 || $releaseYear > 2099) {
      die("Error: Release year out of range.");
    }

    if ($rating < 0 || $rating > 10) {
      die("Error: Rating must be between 0 and 10.");
    }

    $validGameStatus = ["Completed", "In Progress", "Not Completed"];
    if (!in_array($gamesPlayed, $validGameStatus)) {
      die("Error: Invalid 'Games Played' value.");
    }

   $photoPath = '../images/Game_controller.png';

// Check if a file was uploaded successfully through the form
if (isset($_FILES['gamePhoto']) && $_FILES['gamePhoto']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = 'uploads/'; // Directory where uploaded images will be stored
    $fileName = basename($_FILES['gamePhoto']['name']); // Get the original file name
    $targetPath = $uploadDir . $fileName; // Full path for saving the uploaded file

    // If the uploads folder isnt their u can create it using mkdir
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    } // Learn more: https://www.php.net/manual/en/function.mkdir.php https://chmodcommand.com/chmod-755/

    // Move the uploaded file from temporary location to the target path
    if (move_uploaded_file($_FILES['gamePhoto']['tmp_name'], $targetPath)) {
        $photoPath = $targetPath; // Update the photo path to the uploaded file
    }

// If no file was uploaded, check if a Steam image was fetched and use that instead
} elseif (!empty($_POST['fetchedImage'])) {
    $photoPath = $_POST['fetchedImage'];
}
  
    $sql = "INSERT INTO games 
      (Game_Name, Platform, genre, release_year, rating, games_played, photo_path)
      VALUES 
      (:gameName, :platform, :genre, :releaseYear, :rating, :gamesPlayed, :photoPath)";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':gameName', $gameName);
    $stmt->bindValue(':platform', $platform);
    $stmt->bindValue(':genre', $genre);
    $stmt->bindValue(':releaseYear', $releaseYear, PDO::PARAM_INT);
    $stmt->bindValue(':rating', $rating);
    $stmt->bindValue(':gamesPlayed', $gamesPlayed);
    $stmt->bindValue(':photoPath', $photoPath);
    $stmt->execute();
  }
}


function get_games() {
  global $pdo, $games;

  $sql = "SELECT * FROM games ORDER BY id DESC";
  $stmt = $pdo->query($sql);
  $games = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

handle_form_submission();
