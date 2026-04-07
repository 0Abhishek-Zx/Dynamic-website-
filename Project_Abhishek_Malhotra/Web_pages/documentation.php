<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Document</title>

  <link rel="stylesheet" href="../Css/styles.css" />
  <link rel="stylesheet" href="../Css/Document.css" />
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
  />
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
  <script src="../J_query/sub_Pages.js" defer></script>

  
</head>
  <body class="dark-theme">
    <h1>Documentation</h1>

      <main id="doc_main" class="dark-theme" style="border: none;">
        <h2 class="dark-theme">Features</h2>

        <div id="Screenshots">
          <img src="../images/intro.png" alt="Intro Image" />
          <img src="../images/Game_form.png" alt="Game Form" />
          <img src="../images/Menu.png" alt="Menu Image" />
        </div>

        <div id="notes" class="dark-theme">
          <p> The Home Page shows up to 10 game cards in the main window, and if no cards are added yet, it simply displays an “Add Card” button. The Library page displays all the games you’ve added so far. You can search for games using Steam’s online database or add them manually, and in the side column, a handy filter lets you sort your games by status — “Completed,” “In Progress,” or “Not Completed” — to keep your collection organized and easy to browse. </p>
          <p>The navigation menu lets you switch between the Library and Documentation pages. Both include a Home button, so you can easily return to the main page anytime.</p>
          <p>The game form uses Steam's search to fetch data. If the game exists, details like Name, Genre, and Release Year will auto-fill. If not, you'll either see the closest match or no result. All fields are required except the optional image upload.</p>
          <p>I’ve added a menu in the top-right corner of the page with three buttons. Two of them — theme switcher and text size adjuster — are available across all three pages for consistency. The third is a special, page-specific button that focuses on the “Add Game” card and opens the form for adding a new game.</p>
          <P>When you hover over a card, a settings button will appear on left right corner of the card. Clicking the settings button will reveal "Edit" and "Delete" options. Currently, only the "Delete" button is functional — clicking it will remove the game from the database. </P
          >
          
        </div>

        <div id="menu" class="dark-theme">
          <i class="fa-solid fa-circle-nodes"></i>
          <ul>
            <li>
            <button> <div id="font-size-changer">
                <span id="decrease-font" title="Decrease font size" class="material-symbols-outlined">text_decrease</span>
                <span id="default-size" title="Reset font size" class="material-symbols-outlined">restart_alt</span>
                <span id="increase-font" title="Increase font size" class="material-symbols-outlined">text_increase</span>
              </div></button>
            </li>
            <li><button id="changeThemeBtn"><i class="fa-solid fa-cloud"></i> Change theme</button></li>
          </ul>
        </div>

        <a href="index.php" class="home-btn">
          <i class="fas fa-home" aria-hidden="true"></i> Home
        </a>

        <h2> Display </h2>
        <video
          id="docVideo"
          width="640"
          height="360"
          autoplay
          loop
          muted
          playsinline
          style="display: block; margin-bottom: 10px;"
        >
          <source src="../documentation.mp4" type="video/mp4" />
          Your browser does not support the video tag.
        </video>
        
        <div>
          <button id="playBtn">Play</button>
          <button id="pauseBtn">Pause</button>
          
        </div>

        <div>
        <h2 class="dark-theme">Credits</h2>
        <ul id="reference_notes" class="dark-theme">
          <li>
            Game controller icon by <a href="https://www.flaticon.com/authors/freepik" title="Freepik">Freepik</a> from <a href="https://www.flaticon.com/free-icon/game-console_17227149" title="Game controller icon">Flaticon</a>
          </li>
          <li>Icons by <a href="https://fontawesome.com/" target="_blank" rel="noopener noreferrer">Font Awesome</a></li>
          <li>Game data and images are property of <a href="https://store.steampowered.com/" target="_blank" rel="noopener noreferrer">Steam</a> and Valve Corporation.</li>
        <li>
            PHP mkdir documentation:
            <a href="https://www.php.net/manual/en/function.mkdir.php" target="_blank" rel="noopener noreferrer">https://www.php.net/manual/en/function.mkdir.php</a>
          </li>
          <li>
            chmod 755 guide:
            <a href="https://chmodcommand.com/chmod-755/" target="_blank" rel="noopener noreferrer">https://chmodcommand.com/chmod-755/</a>
          </li>
        </ul>
      </main>

    <script>
      $(document).ready(function () {
        const video = document.getElementById('docVideo');

        $('#playBtn').click(function () {
          video.play();
        });

        $('#pauseBtn').click(function () {
          video.pause();
        });

      });
    </script>
  </body>
</html>
