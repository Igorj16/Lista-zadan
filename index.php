<?php
// Strona główna - nazwa, opis i liczba zadań
$pol = mysqli_connect("localhost", "root", "", "lista_zadan");
mysqli_set_charset($pol, "utf8mb4");

$wynik = mysqli_query($pol, "SELECT COUNT(*) AS wszystkie, SUM(status = 'wykonane') AS wykonane, SUM(status = 'do_wykonania') AS do_wykonania FROM zadania");
$dane = mysqli_fetch_assoc($wynik);
mysqli_close($pol);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Lista zadań</title>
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
        <section class="blok">
            <h2>Witaj w aplikacji do planowania zadań</h2>
            <p>Aplikacja pozwala zapisywać zadania wraz z opisem i terminem wykonania. Zadania można dodawać, edytować, oznaczać jako wykonane oraz usuwać.</p>
            <a class="przycisk" href="lista.php">Zobacz zadania</a>
            <a class="przycisk szary" href="dodaj.php">Dodaj zadanie</a>
        </section>

        <section class="statystyki">
            <div class="blok"><strong><?php echo (int)$dane["wszystkie"]; ?></strong> wszystkie zadania</div>
            <div class="blok"><strong><?php echo (int)$dane["do_wykonania"]; ?></strong> do wykonania</div>
            <div class="blok"><strong><?php echo (int)$dane["wykonane"]; ?></strong> wykonane</div>
        </section>
    </main>

    <footer>
        <p>Jakub Kokowicz, Igor Jakimiuk</p>
    </footer>
</body>
</html>
