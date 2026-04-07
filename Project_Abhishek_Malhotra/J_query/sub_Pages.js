$(document).ready(function() {
  async function loadFullLibrary() {
    try {
      const response = await fetch("../database/fetch_games.php");
      const games = await response.json();

      $('#GameLibrary').empty();

      games.forEach(game => {
        let imagePath = (game.photo_path && game.photo_path !== '../images/Game_controller.png') ? game.photo_path : '../images/Game_controller.png';

        const card = $(`
          <div class="game-card" style="margin-bottom: 10px;">
            <button class="settings-btn"><i class="fas fa-cog"></i></button>
            <div class="card-settings-menu">
              <button class="edit-btn"><i class="fas fa-pen"></i> Edit</button>
              <button class="delete-btn" data-id="${game.id}"><i class="fas fa-trash"></i> Delete</button>
            </div>
            <img src="${imagePath}" alt="${game.Game_Name}" style="width:100%; height:120px; object-fit:cover; border-radius: 6px 6px 0 0;" />
            <div class="game-info" style="padding:5px;">
              <h4>${game.Game_Name}</h4>
              <p><strong>Platform:</strong> ${game.Platform}</p>
              <p><strong>Genre:</strong> ${game.genre}</p>
              <p><strong>Year:</strong> ${game.release_year}</p>
              <p><strong>Rating:</strong> ${game.rating}/10</p>
            </div>
          </div>
        `);

        $('#GameLibrary').append(card);
      });
    } catch (err) {
      console.error("Failed to load library:", err);
    }
  }

  loadFullLibrary();

  // Settings menu toggle
  $(document).on('click', '.settings-btn', function(e) {
    e.stopPropagation();
    const menu = $(this).siblings('.card-settings-menu');
    $('.card-settings-menu').not(menu).hide();
    menu.toggle();
  });

  // Hide menus on outside click
  $(document).on('click', function() {
    $('.card-settings-menu').hide();
  });

  // Delete game
  $(document).on('click', '.delete-btn', function() {
    const card = $(this).closest('.game-card');
    const gameId = $(this).data('id');

    if (confirm('Are you sure you want to delete this game?')) {
      $.ajax({
        url: 'database/updates.php',
        type: 'POST',
        data: {
          id: gameId
        },
        success: function(response) {
          if (response.trim() === 'success') {
            card.remove();
          } else {
            alert('Could not delete game. Server error.');
          }
        },
        error: function() {
          alert('An error occurred while trying to delete the game.');
        }
      });
    }
  });

  $('#menu').click(function() {
    $('#menu ul').slideToggle();
  });
    

  $('#font-size-changer').click(function() {
   $('body').addClass('font-default');

  $('#increase-font').on('click', () => {
    $('body').removeClass('font-small font-default').addClass('font-large');
  });

  $('#decrease-font').on('click', () => {
    $('body').removeClass('font-large font-default').addClass('font-small');
  });

  $('#default-size').on('click', () => {
    $('body').removeClass('font-small font-large').addClass('font-default');
  });

  });

  $('#changeThemeBtn').click(function() {
    $("body, main, aside, #menu, main h2,#notes,#reference_notes").toggleClass("light-theme");
  });


});
