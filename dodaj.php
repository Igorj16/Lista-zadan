<?php
// Dodawanie zadania - formularz, sprawdzenie pól i zapis do bazy
$pol = mysqli_connect("localhost", "root", "", "lista_zadan");
mysqli_set_charset($pol, "utf8mb4");

$nazwa = "";
$opis = "";
$termin = date("Y-m-d");
$status = "do_wykonania";
$blad_nazwa = "";
$blad_termin = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nazwa = trim($_POST["nazwa"] ?? "");
    $opis = trim($_POST["opis"] ?? "");
    $termin = trim($_POST["termin"] ?? "");
    $status = $_POST["status"] ?? "do_wykonania";

    // Sprawdzenie wymaganych pól
    if ($nazwa == "") {
        $blad_nazwa = "Podaj nazwę zadania.";
    } elseif (mb_strlen($nazwa) > 100) {
        $blad_nazwa = "Nazwa może mieć maksymalnie 100 znaków.";
    }

    $czesci = explode("-", $termin);
    if ($termin == "") {
        $blad_termin = "Podaj termin wykonania.";
    } elseif (count($czesci) != 3 || !checkdate((int)$czesci[1], (int)$czesci[2], (int)$czesci[0])) {
        $blad_termin = "Podaj poprawną datę.";
    }

    if ($status != "do_wykonania" && $status != "wykonane") {
        $status = "do_wykonania";
    }

    // Zapis do bazy, jeśli nie ma błędów
    if ($blad_nazwa == "" && $blad_termin == "") {
        if ($opis == "") {
            $opis = null;
        }
        $stmt = mysqli_prepare($pol, "INSERT INTO zadania (nazwa, opis, termin, status) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $nazwa, $opis, $termin, $status);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        mysqli_close($pol);
        header("Location: lista.php?komunikat=dodano");
        exit;
    }
}
mysqli_close($pol);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Dodaj zadanie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Lista zadań</h1>
        <nav>
            <a href="index.php">Strona główna</a>
            <a href="lista.php">Moje zadania</a>
            <a href="dodaj.php">Dodaj zadanie</a>
        </nav>
    </header>

    <main>
        <h2>Dodaj zadanie</h2>

        <?php if ($blad_nazwa != "" || $blad_termin != "") { ?>
            <p class="komunikat blad">Formularz zawiera błędy.</p>
        <?php } ?>

        <form method="post" action="dodaj.php">
            <label for="nazwa">Nazwa zadania *</label>
            <input type="text" id="nazwa" name="nazwa" maxlength="100" value="<?php echo htmlspecialchars($nazwa); ?>">
            <p class="blad-pola"><?php echo $blad_nazwa; ?></p>

            <label for="opis">Opis</label>
            <textarea id="opis" name="opis" rows="4"><?php echo htmlspecialchars((string)$opis); ?></textarea>

            <label for="termin">Termin wykonania *</label>
            <input type="date" id="termin" name="termin" value="<?php echo htmlspecialchars($termin); ?>">
            <p class="blad-pola"><?php echo $blad_termin; ?></p>

            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="do_wykonania"<?php if ($status == "do_wykonania") { echo " selected"; } ?>>do wykonania</option>
                <option value="wykonane"<?php if ($status == "wykonane") { echo " selected"; } ?>>wykonane</option>
            </select>

            <p>
                <button type="submit">Dodaj zadanie</button>
                <a class="przycisk szary" href="lista.php">Anuluj</a>
            </p>
        </form>
    </main>

    <footer>
        <p>Jakub Kokowicz, Igor Jakimiuk</p>
    </footer>
</body>
</html>
