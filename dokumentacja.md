# Lista zadań – dokumentacja

## Opis
Aplikacja internetowa (HTML, CSS, PHP, MySQL) do zapisywania zadań. Zadanie ma nazwę, opis,
termin i status. Można je dodawać, edytować, oznaczać jako wykonane i usuwać.

## Pliki (jeden plik = jedna strona)
| Plik | Strona |
|---|---|
| index.php | strona główna: nazwa, opis, liczba zadań |
| lista.php | lista zadań z bazy, filtr, zmiana statusu, usuwanie, komunikaty |
| dodaj.php | formularz dodawania zadania |
| edytuj.php | formularz edycji zadania |
| style.css | wygląd wszystkich stron |
| baza.sql | baza `lista_zadan`, tabela `zadania`, dane przykładowe |

## Baza danych
Tabela `zadania`: id (klucz główny, AUTO_INCREMENT), nazwa (VARCHAR 100, wymagana),
opis (TEXT, opcjonalny), termin (DATE, wymagany), status ('do_wykonania' / 'wykonane').

## Spełnienie założeń
- połączenie z bazą: `mysqli_connect` na początku każdego pliku,
- zapytania przygotowane (`mysqli_prepare`) dla SELECT, INSERT, UPDATE i DELETE,
- PHP sprawdza wypełnienie pól „nazwa" i „termin" oraz poprawność daty,
- komunikaty po operacjach (dodano, zmieniono, zmieniono status, usunięto),
- `htmlspecialchars` chroni przed wstawieniem kodu HTML.

## Uruchomienie
1. Włącz Apache i MySQL w XAMPP.
2. Skopiuj folder `lista-zadan` do `C:\xampp\htdocs\`.
3. W phpMyAdmin zaimportuj `baza.sql`.
4. Jeśli MySQL ma inne dane logowania niż `root` bez hasła, zmień je w linii
   `mysqli_connect(...)` na początku plików PHP.
5. Otwórz `http://localhost/lista-zadan/`.

## Testy
| Test | Wynik |
|---|---|
| dodanie zadania z pustą nazwą lub terminem | komunikat błędu, brak zapisu |
| dodanie poprawnego zadania | komunikat o dodaniu, zadanie na liście |
| edycja zadania | zmiany widoczne, komunikat |
| przycisk „Wykonane" / „Cofnij" | zmiana statusu, komunikat |
| usunięcie zadania | potwierdzenie, zadanie znika, komunikat |
| termin w przeszłości | czerwony termin i opis „po terminie" |

## Zrzuty ekranu (folder `zrzuty/`)
Strona główna, lista zadań, formularz z błędami, komunikat po dodaniu, formularz edycji,
komunikat po usunięciu, tabela `zadania` w phpMyAdmin.
