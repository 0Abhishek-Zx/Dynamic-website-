<!DOCTYPE html>
<html lang="en">

    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Game Library</title>
      <link rel="stylesheet" href="../Css/styles.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
      <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
      <script src="../J_query/sub_Pages.js" defer></script>
      <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

    </head>


          <body class="dark-theme">
            <h1> Game Library</h1>
            <div id="menu" class="dark-theme">
              <i class="fa-solid fa-circle-nodes"></i>
              <ul>
            
                <li> <button> <div id="font-size-changer">
                      <span id="decrease-font" title="Decrease font size" class="material-symbols-outlined">text_decrease</span>
                      <span id="default-size" title="Reset font size" class="material-symbols-outlined">restart_alt</span>
                      <span id="increase-font" title="Increase font size" class="material-symbols-outlined">text_increase</span>
                    </div></button>
                   <li><button id="changeThemeBtn"><i class="fa-solid fa-cloud"></i> Change theme</button></li></li>
              </ul>
            </div>
            <a href="index.php" class="home-btn">
              <i class="fas fa-home" aria-hidden="true"></i> Home
            </a>


            <div id="GameLibrary" style="max-height: 90vh; overflow-y: auto; padding: 10px;">
              <!-- Cards will be inserted here -->

            </div>
          </body>


</html>