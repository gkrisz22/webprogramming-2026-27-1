<?php
require_once "db.class.php";

use Webprogramming\Db;

// Ajánlott: az előadáson megismert Db osztály. (Ha nyers PDO-val dolgoznál, kommenteld ki az alábbi sort.)
// Recommended: the Db class from the lecture. (If you would rather work with raw PDO, comment out the line below.)
$db = new Db("sqlite:./cinema.db");

// Ide írd a megoldásodat! / Write your solution here!
$id = $_GET["id"] ?? 0;

$movie = $db->query("SELECT * FROM movies WHERE id = :id", ["id" => $id])[0] ?? null;

if($movie === null) {
  http_response_code(404); // NOT FOUND HTTP status code
  echo "Movie not found";
  exit;
}

if($_SERVER["REQUEST_METHOD"] === "POST") {
  $commercialIds = array_map("intval", $_POST["commercials"] ?? []);

  $db->execute("UPDATE movies SET commercials = :commercials WHERE id = :id", ["commercials" => json_encode($commercialIds), "id" => $id]);

  header("Location: movie.php?id=". $id);
  exit;
}


$commercials = $db->query("SELECT * FROM commercials;");

$assignedIds = json_decode($movie["commercials"], true);
?>
<!doctype html>
<html lang="hu">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Film részletek / Movie details</title>
    <link rel="stylesheet" href="movie.css" />
  </head>
  <body>
    <h1><a href="index.php">Home</a> / Film részletek - Movie details</h1>

    <section id="movie-detail">
      <h2><?= $movie["title"] ?></h2>
      <p>Hossz / Duration: <?= $movie["duration"] ?> perc / minutes</p>
    </section>

    <section id="commercial-editor">
      <h2>Reklámok / Commercials</h2>
      <form method="post">
        <?php foreach($commercials as $commercial): ?>
          <label>
            <input type="checkbox" name="commercials[]" value="<?= $commercial["id"] ?>" <?= in_array($commercial["id"], $assignedIds) ? "checked" : "" ?>  /><?= $commercial["id"] ?> - <?= htmlspecialchars($commercial["title"]) ?>
          </label>
          <?php endforeach; ?>
        <button type="submit">Ment / Save</button>
      </form>
    </section>
  </body>
</html>
