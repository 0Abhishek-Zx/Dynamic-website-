<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);



require_once __DIR__ . '/../database/config.php';
require_once __DIR__ . '/../database/submit_game.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gaming Vault</title>

  <link rel="stylesheet" href="../Css/styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

  <script src="../J_query/script.js" defer></script>
</head>


    <body class="dark-theme">
      <header>
        <h1>Gaming Vault</h1>

        <nav>
          <ul id="navigate">
            <li> <i class="fas fa-home"></i>

              <a href="index.php"> Home page </a>
            </li>
            <li> <i class="fa-solid fa-trophy"></i><a href="library.php"> library</a></li>
            <li> <i class="fa-solid fa-file"></i> <a href="documentation.php">Documentation</a></li>
          </ul>
        </nav>
      </header>
      <div id="menu" class="dark-theme" ;>
        <i class="fa-solid fa-circle-nodes"></i>
        <ul>
          <li>
            <button id="getStartedBtn"><i class="fa-solid fa-gamepad"></i> Get Started</button>
          </li>
          <li>
          <li>
            <button>
              <div id="font-size-changer">

                <span id="decrease-font" class="material-symbols-outlined">text_decrease</span>
                <span id="default-size" class="material-symbols-outlined">restart_alt</span>
                <span id="increase-font" class="material-symbols-outlined">text_increase</span>
              </div>
            </button>
          </li>
          </li>
          <li><button id="changeThemeBtn"> <i class="fa-solid fa-cloud"></i>Change theme</button></li>
        </ul>
      </div>

      <div class="design">
        <main class="dark-theme">
          <div class="Wrapper">
            <h2 class="dark-theme">Your Library</h2>

            <div id="GameLibrary" class="dark-theme">
              <div id="GameCard">
                <span class="bottom-span">
                  <p>Empty</p> <i class="fa-solid fa-plus"></i>
                </span>
              </div>
            </div>

            <!-- Manual Add Form -->
            <div id="manualForm" class="hidden">
              <h3>Add Game Data</h3>

              <!-- Steam Search -->
              <label for="searchGame">Search Game Online:</label>
              <input type="text" id="searchGame" placeholder="Type game name...">
              <button type="button" id="fetchSteamData">Fetch</button>
              <div id="steamPreview"></div>

              <form id="gameForm" method="post" action="submit_game.php" enctype="multipart/form-data">
                <input type="hidden" id="fetchedImage" name="fetchedImage" value="">
                <div id="imagePreview" style="margin: 10px 0;"></div>

                <label for="gameName">Game Name:</label>
                <input type="text" id="gameName" name="gameName" required><br>

                <label for="platform">Platform:</label>
                <select id="platform" name="platform" required>
                  <option value="" disabled selected>Select one</option>
                  <option value="PC">PC</option>
                  <option value="Mobile">Mobile</option>
                  <option value="Console">Console</option>
                </select><br>

                <label for="genre">Genre:</label>
                <input type="text" id="genre" name="genre" required><br>

                <label for="releaseYear">Release Year:</label>
                <input type="number" id="releaseYear" name="releaseYear" min="1970" max="2099" required><br>

                <label for="gamePhoto">Game Photo (optional):</label>
                <input type="file" id="gamePhoto" name="gamePhoto" accept="image/*"><br>

                <label for="rating">Rating (0 to 10):</label>
                <input type="number" id="rating" name="rating" min="0" max="10" step="0.1" required><br>

                <label for="gamesPlayed">Games Played:</label>
                <select id="gamesPlayed" name="gamesPlayed" required>
                  <option value="" disabled selected>Select one</option>
                  <option value="Completed">Completed</option>
                  <option value="In Progress">In Progress</option>
                  <option value="Not Completed">Not Completed</option>
                </select><br>

                <button type="submit">Add Game</button>
                <button type="button" id="cancelFormBtn">Cancel</button>
              </form>
            </div>
        </main>

        <aside id="aside-column" class="dark-theme">

          <div>
            <h3>Filter</h3>
            <select id="filter-select">
              <option value="All">All</option>
              <option value="Completed">Completed</option>
              <option value="Not Completed">Not Completed</option>
              <option value="In Progress">In Progress</option>
            </select>
          </div>
        </aside>
      </div>
    </body>

</html>