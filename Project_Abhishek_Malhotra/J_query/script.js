

$(document).ready(function () {
  $('#GameCard').click(function () {
    $('#manualForm').removeClass('hidden');
    $('#gameForm')[0].reset();
    $('#fetchedImage').val('');
    $('#imagePreview').empty();
   
  });

  $('#cancelFormBtn').click(function () {
    $('#manualForm').addClass('hidden');
    $('#gameForm')[0].reset();
    $('#fetchedImage').val('');
    $('#imagePreview').empty();
  });

  $('#gameForm').submit(function (event) {
    event.preventDefault();

    const formData = new FormData(this);

    $.ajax({
      url: '../database/submit_game.php',
      type: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      success: function (response) {
        alert('Game added successfully!');
        $('#manualForm').addClass('hidden');
        $('#gameForm')[0].reset();
        $('#fetchedImage').val('');
        $('#imagePreview').empty();

        try {
          const game = JSON.parse(response);
          let imagePath = (game.photo_path && game.photo_path !== '../images/Game_controller.png') ? game.photo_path : '../images/Game_controller.png';

          const card = $(`
            <div class="game-card">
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
                <p><strong>Played:</strong> ${game.games_played}</p>
              </div>
            </div>
          `);

          $('#GameCard').before(card);
        } catch (err) {
          
          location.reload();
        }
      },
      error: function (xhr, status, error) {
        alert('Error adding game: ' + error);
      }
    });
  });

  $('#fetchSteamData').click(async function () {
    const query = $('#searchGame').val().trim();
    if (!query) return alert('Please enter a game name.');

    try {
      const response = await fetch(`../database/steam_proxy.php?query=${encodeURIComponent(query)}`);
      const game = await response.json();

      if (game.error) {
        alert(game.error);
        return;
      }

      $('#gameName').val(game.name);
      $('#genre').val(game.genres.join(', '));

      if (game.release_year) {
        $('#releaseYear').val(game.release_year);
      }

      const imageUrl = game.image && game.image.trim() !== '' ? game.image : '../images/Game_controller.png';
      $('#fetchedImage').val(imageUrl);

      $('#imagePreview').html(`
        <img src="${imageUrl}" alt="Game Preview" style="max-width: 200px; border: 1px solid #ccc; border-radius: 8px; margin-top: 10px;" />
      `);
    } catch (err) {
      console.error(err);
      alert('Error fetching game info from Steam.');
    }
  });

  $.getJSON("../database/fetch_games.php", function (games) {
    games.slice(0, 10).forEach(game => {
      let imagePath = (game.photo_path && game.photo_path !== '../images/Game_controller.png') ? game.photo_path : '../images/Game_controller.png';

      const card = $(`
        <div class="game-card">
          <button class="settings-btn"><i class="fas fa-cog"></i></button>
          <div class="card-settings-menu">
            <button class="edit-btn"><i class="fas fa-pen"></i> Edit</button>
            <button class="delete-btn" data-id="${game.Game_Id}"><i class="fas fa-trash"></i> Delete</button>
          </div>
          <img src="${imagePath}" alt="${game.Game_Name}" style="width:100%; height:120px; object-fit:cover; border-radius: 6px 6px 0 0;" />
          <div class="game-info" style="padding:5px;">
            <h4>${game.Game_Name}</h4>
            <p><strong>Platform:</strong> ${game.Platform}</p>
            <p><strong>Genre:</strong> ${game.genre}</p>
            <p><strong>Year:</strong> ${game.release_year}</p>
            <p><strong>Rating:</strong> ${game.rating}/10</p>
            <p><strong>Played:</strong> ${game.games_played}</p>
          </div>
        </div>
      `);

      $('#GameCard').before(card);
    });
  });

  $(document).on('click', '.settings-btn', function (e) {
    e.stopPropagation();
    const menu = $(this).siblings('.card-settings-menu');
    $('.card-settings-menu').not(menu).hide();
    menu.toggle();
  });

  $(document).on('click', function () {
    $('.card-settings-menu').hide();
  });

  $(document).on('click', '.delete-btn', function () {
    const card = $(this).closest('.game-card');
    const gameId = $(this).data('id');

    console.log('Delete button clicked for game ID:', gameId);
    if (!gameId) {
      alert('Error: Game ID is missing or invalid.');
      return;
    }

    if (confirm('Are you sure you want to delete this game from your library?')) {
      $.ajax({
        url: '../database/updates.php',
        type: 'POST',
        data: { id: gameId },
        success: function (response) {
          if (response.trim() === 'success') {
            card.remove();
          } else {
            alert('Could not delete game. Server error: ' + response);
          }
        },
        error: function (xhr, status, error) {
          alert('An error occurred: ' + error);
        }
      });
    }
  });

  $('#menu').click(function () {
    $('#menu ul').slideToggle();
  });



  $('#changeThemeBtn').click(function () {
    $("body, main, aside, #menu, main h2").toggleClass("light-theme");
    $("body").addClass("theme-transition");
    setTimeout(() => {
      $("body").removeClass("theme-transition");
    }, 1000);
  });

  $(document).click(function (event) {
    if (!$(event.target).closest('#menu').length) {
      $('#menu ul').hide();
    }
  });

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

  $.getJSON("../database/fetch_games.php", function (games) {
    games.forEach(game => {
      let imagePath = (game.photo_path && game.photo_path !== '../images/Game_controller.png') ? game.photo_path : '../images/Game_controller.png';

      const card = $(`
        <div class="game-card" data-status="${game.games_played}">
          <button class="settings-btn"><i class="fas fa-cog"></i></button>
          <div class="card-settings-menu">
            <button class="edit-btn"><i class="fas fa-pen"></i> Edit</button>
            <button class="delete-btn" data-id="${game.Game_Id}"><i class="fas fa-trash"></i> Delete</button>
          </div>
          <img src="${imagePath}" alt="${game.Game_Name}" style="width:100%; height:120px; object-fit:cover; border-radius: 6px 6px 0 0;" />
          <div class="game-info" style="padding:5px;">
            <h4>${game.Game_Name}</h4>
            <p><strong>Platform:</strong> ${game.Platform}</p>
            <p><strong>Genre:</strong> ${game.genre}</p>
            <p><strong>Year:</strong> ${game.release_year}</p>
            <p><strong>Rating:</strong> ${game.rating}/10</p>
            <p><strong>Status:</strong> ${game.games_played}</p>
          </div>
        </div>
      `);

      $('#aside-column').append(card);
    });
  });

  $('#filter-select').on('change', function () {
    const selected = $(this).val();

    $('aside .game-card').each(function () {
      const status = $(this).data('status') || '';

      console.log(`Filter selected: "${selected}" | Card status: "${status}"`);

      if (selected === 'All' || selected === status) {
        $(this).show();
      } else {
        $(this).hide();
      }
    });
  });

  $('#getStartedBtn').on('click', function () {
    // Scroll to GameCard
    $('html, body').animate({
      scrollTop: $('#GameCard').offset().top - 100 
    }, 600);

    //wiggle animation
    $('#GameCard').addClass('wiggle');


    setTimeout(function () {
      $('#GameCard').removeClass('wiggle');
    }, 1000); 
  });


});
