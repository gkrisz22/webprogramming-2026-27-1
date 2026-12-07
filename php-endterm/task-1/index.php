<?php
// Ide írd a megoldásodat! / Write your solution here!

$errors = [];
$values = [
  "name" => "",
  "email" => "",
  "tickets" => "",
  "payment" => ""
];
$isSuccess = false;

if($_SERVER["REQUEST_METHOD"] === "POST") {
  foreach($values as $field => $value)
  {
    // $values["name"] = trim($_POST["name"] ?? "")
    $values[$field] = trim($_POST[$field] ?? "");

    if($values[$field] === "") {
      $errors[$field] = "Required field";
    }
  }

  if(!isset($errors["name"]) && strlen($values["name"]) < 3) {
    $errors["name"] = "The name must be at least 3 characters.";
  }

  if(!isset($errors["email"]) && filter_var($values["email"], FILTER_VALIDATE_EMAIL) === false) {
    $errors["email"] = "The email is invalid";
  }

  if(!isset($errors["tickets"])) {
    $tickets = filter_var($values["tickets"], FILTER_VALIDATE_INT);
    if($tickets === false || $tickets < 1 || $tickets > 10) {
      $errors["tickets"] = "Tickets must an integer and must be between 1 and 10";
    }
  }

  if(!isset($errors["payment"]) && !in_array($values["payment"], ["cash", "card"], true)) {
    $errors["payment"] = "The payment method must come from the list";
  }

  $isSuccess = count($errors) === 0;

}

?>
<!doctype html>
<html lang="hu">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>1. feladat - Jegyvásárló űrlap / Task 1 - Ticket Purchase Form</title>
    <link rel="stylesheet" href="index.css" />
  </head>
  <body>
    <h1>1. feladat - Jegyvásárló űrlap / Task 1 - Ticket Purchase Form</h1>

    <form method="post" class="booking-form" novalidate>
      <input type="hidden" name="form-submitted" value="1" />

      <label for="name">Név / Name</label>
      <input id="name" name="name" type="text" value="<?= htmlspecialchars($values["name"]) ?>" />
      <div class="error"><?= $errors["name"] ?? "" ?></div>

      <label for="email">E-mail</label>
      <input id="email" name="email" type="text" value="<?= htmlspecialchars($values["email"]) ?>" />
      <div class="error"><?= $errors["email"] ?? "" ?></div>

      <label for="tickets">Jegyek száma / Number of tickets</label>
      <input id="tickets" name="tickets" type="number" min="1" max="10" value="<?= htmlspecialchars($values["tickets"]) ?>" />
      <div class="error"><?= $errors["tickets"] ?? "" ?></div>

      <label for="payment">Fizetési mód / Payment method</label>
      <select id="payment" name="payment">
        <option value="">- Válassz / Choose -</option>
        <option value="cash" <?= $values["payment"] === "cash" ? "selected" : "" ?>>Cash</option> 
        <!--  <option value="cash" selected>Cash</option> -->
        <option value="card" <?= $values["payment"] === "card" ? "selected" : "" ?>>Card</option>
      </select>
      <div class="error"><?= $errors["payment"] ?? "" ?></div>

      <button type="submit">Jegyvásárlás / Submit booking</button>
    </form>

    <?php if($isSuccess): ?>
    <div id="success">Sikeres jegyvásárlás! / Booking successful!</div>
    <?php endif; ?>

    <!-- Ezeket a tesztgombokat készen kapod. Mindegyik erre az oldalra küld POST kérést. -->
    <!-- These test buttons are provided. Each of them sends a POST request to this page. -->
    <h2>Tesztek / Tests (POST)</h2>
    <ul id="tests">
      <li>
        <form method="post">
          <input type="hidden" name="form-submitted" value="1" />
          <input type="hidden" name="name" value="John Elto" />
          <input type="hidden" name="email" value="john@elto.hu.com" />
          <input type="hidden" name="tickets" value="2" />
          <input type="hidden" name="payment" value="card" />
          <button type="submit">Jó adatok / Correct data</button>
        </form>
      </li>
      <li>
        <form method="post">
          <input type="hidden" name="form-submitted" value="1" />
          <button type="submit">Minden hiányzik / Everything missing</button>
        </form>
      </li>
      <li>
        <form method="post">
          <input type="hidden" name="form-submitted" value="1" />
          <input type="hidden" name="email" value="john@elto.hu.com" />
          <input type="hidden" name="tickets" value="2" />
          <input type="hidden" name="payment" value="card" />
          <button type="submit">Hiányzó név / Missing name</button>
        </form>
      </li>
      <li>
        <form method="post">
          <input type="hidden" name="form-submitted" value="1" />
          <input type="hidden" name="name" value="Jo" />
          <input type="hidden" name="email" value="john@elto.hu.com" />
          <input type="hidden" name="tickets" value="2" />
          <input type="hidden" name="payment" value="card" />
          <button type="submit">Túl rövid név / Name too short</button>
        </form>
      </li>
      <li>
        <form method="post">
          <input type="hidden" name="form-submitted" value="1" />
          <input type="hidden" name="name" value="John Elto" />
          <input type="hidden" name="email" value="bademail" />
          <input type="hidden" name="tickets" value="2" />
          <input type="hidden" name="payment" value="card" />
          <button type="submit">E-mail hibás formátum / Invalid email</button>
        </form>
      </li>
      <li>
        <form method="post">
          <input type="hidden" name="form-submitted" value="1" />
          <input type="hidden" name="name" value="John Elto" />
          <input type="hidden" name="email" value="john@elto.hu.com" />
          <input type="hidden" name="tickets" value="abc" />
          <input type="hidden" name="payment" value="card" />
          <button type="submit">Jegyek nem szám / Tickets not a number</button>
        </form>
      </li>
      <li>
        <form method="post">
          <input type="hidden" name="form-submitted" value="1" />
          <input type="hidden" name="name" value="John Elto" />
          <input type="hidden" name="email" value="john@elto.hu.com" />
          <input type="hidden" name="tickets" value="-3" />
          <input type="hidden" name="payment" value="card" />
          <button type="submit">Jegyek negatív / Negative tickets</button>
        </form>
      </li>
      <li>
        <form method="post">
          <input type="hidden" name="form-submitted" value="1" />
          <input type="hidden" name="name" value="John Elto" />
          <input type="hidden" name="email" value="john@elto.hu.com" />
          <input type="hidden" name="tickets" value="2.5" />
          <input type="hidden" name="payment" value="card" />
          <button type="submit">
            Jegyek nem egész / Tickets not whole number
          </button>
        </form>
      </li>
      <li>
        <form method="post">
          <input type="hidden" name="form-submitted" value="1" />
          <input type="hidden" name="name" value="John Elto" />
          <input type="hidden" name="email" value="john@elto.hu.com" />
          <input type="hidden" name="tickets" value="11" />
          <input type="hidden" name="payment" value="card" />
          <button type="submit">Túl sok jegy / Too many tickets</button>
        </form>
      </li>
      <li>
        <form method="post">
          <input type="hidden" name="form-submitted" value="1" />
          <input type="hidden" name="name" value="John Elto" />
          <input type="hidden" name="email" value="john@elto.hu.com" />
          <input type="hidden" name="tickets" value="2" />
          <input type="hidden" name="payment" value="bitcoin" />
          <button type="submit">
            Ismeretlen fizetési mód / Unknown payment
          </button>
        </form>
      </li>
    </ul>
  </body>
</html>
