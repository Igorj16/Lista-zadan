<?php
// Lista zadań - wyświetlanie, zmiana statusu i usuwanie
$pol = mysqli_connect("localhost", "root", "", "lista_zadan");
mysqli_set_charset($pol, "utf8mb4");

// Obsługa przycisków "Wykonane / Cofnij" oraz "Usuń"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $akcja = $_POST["akcja"] ?? "";
    $id = (int)($_POST["id"] ?? 0);
    $kod = "brak";

    if ($akcja == "status") {
        $stmt = mysqli_prepare($pol, "UPDATE zadania SET status = IF(status = 'wykonane', 'do_wykonania', 'wykonane') WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $kod = "status";
    }

    if ($akcja == "usun") {
        $stmt = mysqli_prepare($pol, "DELETE FROM zadania WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $kod = "usunieto";
    }

    mysqli_close($pol);
    header("Location: lista.php?komunikat=" . $kod);
    exit;
}

// Komunikaty wyświetlane po wykonaniu operacji
$komunikaty = array(
    "dodano" => "Zadanie zostało dodane.",
    "zmieniono" => "Zadanie zostało zaktualizowane.",
    "status" => "Status zadania został zmieniony.",
    "usunieto" => "Zadanie zostało usunięte.",
    "brak" => "Nie znaleziono zadania."
);
$komunikat = "";
$klasa = "sukces";
if (isset($_GET["komunikat"]) && isset($komunikaty[$_GET["komunikat"]])) {
    $komunikat = $komunikaty[$_GET["komunikat"]];
    if ($_GET["komunikat"] == "brak") {
        $klasa = "blad";
    }
}

// Filtr statusu
$filtr = "";
if (isset($_GET["status"]) && ($_GET["status"] == "do_wykonania" || $_GET["status"] == "wykonane")) {
    $filtr = $_GET["status"];
}

// Pobranie zadań z bazy
if ($filtr == "") {
    $stmt = mysqli_prepare($pol, "SELECT id, nazwa, opis, termin, status FROM zadania ORDER BY status, termin");
} else {
    $stmt = mysqli_prepare($pol, "SELECT id, nazwa, opis, termin, status FROM zadania WHERE status = ? ORDER BY termin");
    mysqli_stmt_bind_param($stmt, "s", $filtr);
}
mysqli_stmt_execute($stmt);
$wynik = mysqli_stmt_get_result($stmt);
$dzisiaj = date("Y-m-d");
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Moje zadania</title>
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
        <h2>Moje zadania</h2>

        <?php if ($komunikat != "") { ?>
            <p class="komunikat <?php echo $klasa; ?>"><?php echo $komunikat; ?></p>
        <?php } ?>

        <p>
            Pokaż:
            <a href="lista.php">wszystkie</a> |
            <a href="lista.php?status=do_wykonania">do wykonania</a> |
            <a href="lista.php?status=wykonane">wykonane</a>
        </p>

        <?php if (mysqli_num_rows($wynik) == 0) { ?>
            <p>Brak zadań do wyświetlenia.</p>
        <?php } else { ?>
            <table>
                <tr>
                    <th>Nazwa</th>
                    <th>Opis</th>
                    <th>Termin</th>
                    <th>Status</th>
                    <th>Akcje</th>
                </tr>
                <?php while ($z = mysqli_fetch_assoc($wynik)) { ?>
                    <?php
                    $wykonane = ($z["status"] == "wykonane");
                    $po_terminie = (!$wykonane && $z["termin"] < $dzisiaj);
                    ?>
                    <tr<?php if ($wykonane) { echo ' class="wykonane"'; } ?>>
                        <td><?php echo htmlspecialchars($z["nazwa"]); ?></td>
                        <td><?php echo htmlspecialchars((string)$z["opis"]); ?></td>
                        <td<?php if ($po_terminie) { echo ' class="po-terminie"'; } ?>>
                            <?php echo $z["termin"]; ?>
                            <?php if ($po_terminie) { echo "<br>(po terminie)"; } ?>
                        </td>
                        <td><?php echo $wykonane ? "wykonane" : "do wykonania"; ?></td>
                        <td>
                            <form method="post" action="lista.php">
                                <input type="hidden" name="id" value="<?php echo (int)$z["id"]; ?>">
                                <input type="hidden" name="akcja" value="status">
                                <button type="submit"><?php echo $wykonane ? "Cofnij" : "Wykonane"; ?></button>
                            </form>
                            <a class="przycisk" href="edytuj.php?id=<?php echo (int)$z["id"]; ?>">Edytuj</a>
                            <form method="post" action="lista.php" onsubmit="return confirm('Czy na pewno usunąć zadanie?');">
                                <input type="hidden" name="id" value="<?php echo (int)$z["id"]; ?>">
                                <input type="hidden" name="akcja" value="usun">
                                <button type="submit" class="czerwony">Usuń</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        <?php } ?>
    </main>

    <footer>
        <p>Jakub Kokowicz, Igor Jakimiuk</p>
    </footer>
</body>
</html>
<?php
mysqli_stmt_close($stmt);
mysqli_close($pol);
?>
