<?php
require_once "data.php";

// Ide írd a megoldásodat! / Write your solution here! $input = "<p>"

$currentHour = get_datetime_hour($current_datetime);

foreach($movies as $i => $movie) {
  $upcoming = [];
  foreach($movie["screenings"] as $screening) {
    if(get_datetime_hour($screening) >= $currentHour) {
      $upcoming[] = $screening;
    }
  }

  $movies[$i]["screenings"] = $upcoming;
}

?>
<!doctype html>
<html lang="hu">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>
      2. feladat - Filmek és vetítések / Task 2 - Movies and Screenings
    </title>
    <link rel="stylesheet" href="index.css" />
  </head>
  <body>
    <header>
      <h1 id="now">
        2. feladat / Task 2 - Vetítések / Screenings <?= htmlspecialchars($current_datetime) ?> 
      </h1>
    </header>

    <section id="movie-list">
      <?php foreach($movies as $movie): ?>
      <article class="movie">
        <div class="movie-content">
          <img src="<?= htmlspecialchars($movie["poster"]) ?>" alt="Film poszter / Movie poster" class="poster" />
          <div class="info">
            <h2><?= htmlspecialchars($movie["title"]) ?></h2>
            <ul class="screening-list">
              <?php if(count($movie["screenings"]) === 0): ?>
                <li>
                  No more screenings of this movie today.
                </li>

              <?php endif; ?>
              
              <?php foreach($movie["screenings"] as $screening): ?>
                <li><?= htmlspecialchars($screening) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </article>
      <?php endforeach; ?>

      <!--
      <article class="movie">
        <div class="movie-content">
          <img src="src/cowboy.png" alt="Film poszter / Movie poster" class="poster" />
          <div class="info">
            <h2>Movie 1</h2>
            <ul class="screening-list">
              <li>14:45</li>
              <li>16:30</li>
              <li>18:00</li>
              <li>19:20</li>
              <li>20:45</li>
              <li>22:15</li>
              <li>23:45</li>
            </ul>
          </div>
        </div>
      </article>
      <article class="movie">
        <div class="movie-content">
          <img src="src/cowboy.png" alt="Film poszter / Movie poster" class="poster" />
          <div class="info">
            <h2>Movie 2</h2>
            <ul class="screening-list">
              <li>
                A mai napon nem esedékes több vetítés. / No more screenings of
                this movie today.
              </li>
            </ul>
          </div>
        </div>
      </article>
-->
    </section>
  </body>
</html>
