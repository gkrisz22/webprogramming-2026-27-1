<?php
require_once "db.class.php";

use Webprogramming\Db;

// Ajánlott: az előadáson megismert Db osztály. (Ha nyers PDO-val dolgoznál, kommenteld ki az alábbi sort.)
// Recommended: the Db class from the lecture. (If you would rather work with raw PDO, comment out the line below.)
$db = new Db("sqlite:./cinema.db");

// Ide írd a megoldásodat! / Write your solution here!

if($_SERVER["REQUEST_METHOD"] === "POST") {
  $title = trim($_POST["title"] ?? "");
  $duration = $_POST["duration"] ?? 0;
  $commercialIds = array_map("intval", $_POST["commercials"] ?? []);

  $db->execute("
    INSERT INTO movies (title, duration, commercials)
    VALUES (:title, :duration, :commercials)
  ", [
    "title" => $title,
    "duration" => $duration,
    "commercials" => json_encode($commercialIds) // json_decode(json_encode($commercialIds));
  ]);

  header("Location: index.php");
  exit;
}


$movies = $db->query("SELECT * FROM movies;");
/*echo "<pre>";
print_r($movies);
echo "</pre>";*/

$commercials = $db->query("SELECT * FROM commercials;");

?>
<!doctype html>
<html lang="hu">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>3. feladat - Film admin / Task 3 - Movie Admin</title>
    <link rel="stylesheet" href="index.css" />
  </head>
  <body>
    <h1>3. feladat - Film admin / Task 3 - Movie Admin</h1>

    <!-- Ezt a gombot készen kapod. Visszaállítja az adatbázis kiinduló tartalmát, és törli a munkamenetet. -->
    <!-- This button is provided. It restores the initial content of the database and destroys the session. -->
    <div id="db-tools">
      <a href="setup.php">Adatbázis újraépítése / Rebuild database</a>
    </div>

    <section id="movie-list">
      <h2>Filmek / Movies</h2>

      <ul>
        <?php foreach($movies as $movie): ?>
        <li>
          <a href="movie.php?id=<?= $movie["id"] ?>"><?= htmlspecialchars($movie["title"]) ?> (<?= $movie["duration"] ?> perc / minutes)</a>
        </li>

        <?php endforeach; ?>
      </ul>
    </section>

    <section id="add-movie">
      <h2>Új film / New movie</h2>
      <form method="post">
        <input type="hidden" name="action" value="add-movie" />

        <label for="title">Film cím / Movie title</label>
        <input id="title" name="title" type="text" required />

        <label for="duration">Hossz (perc) / Duration (minutes)</label>
        <input id="duration" name="duration" type="number" min="1" required />

        <fieldset>
          <legend>Reklámok / Commercials</legend>
          <?php foreach($commercials as $commercial): ?>
          <label>
            <input type="checkbox" name="commercials[]" value="<?= $commercial["id"] ?>" /><?= $commercial["id"] ?> - <?= htmlspecialchars($commercial["title"]) ?>
          </label>
          <?php endforeach; ?>
        </fieldset>

        <button type="submit">Film mentése / Save movie</button>
      </form>
    </section>
  </body>
</html>
