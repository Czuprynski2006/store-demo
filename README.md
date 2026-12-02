# Excellent — prototyp sklepu internetowego

Projekt portfolio przedstawiający sklep odzieżowy w wersji roboczej. Produkty i kategorie są pobierane z bazy MySQL, a koszyk jest zapisywany w przeglądarce.

## Funkcje

- Responsywna nawigacja z rozwijanymi kategoriami.
- Listy produktów według podkategorii i strony szczegółów produktów.
- Przykładowy wybór rozmiaru odzieży i ilości oraz koszyk w `localStorage`.
- Rejestracja, logowanie i panel konta w oparciu o sesje PHP.
- Wspólna stopka oraz dane przykładowe do bazy.

## Technologie

PHP, MySQL/MariaDB, MySQLi, HTML, CSS i JavaScript. Ikony pochodzą z Font Awesome, ładowanego z CDN (wymagane połączenie z internetem).

## Uruchomienie lokalne

1. Zainstaluj XAMPP z PHP, rozszerzeniem MySQLi z `mysqlnd`, Apache i MySQL/MariaDB. Uruchom Apache oraz MySQL.
2. Skopiuj projekt do katalogu `C:\xampp\htdocs\store`.
3. Skopiuj `config.example.php` jako `config.php` i dostosuj dane połączenia. Przykładowe ustawienia odpowiadają domyślnej lokalnej konfiguracji XAMPP. Plik `config.php` jest pomijany przez Git — nie publikuj prawdziwych haseł.
4. W phpMyAdmin zaimportuj `database.sql`. Skrypt tworzy bazę `excellent_store`, tabele i przykładowe produkty. **Importuj do nowej, pustej bazy**: skrypt nie jest migracją istniejącej bazy i ponowny import może zakończyć się błędami. Jeśli baza o tej nazwie już istnieje, użyj osobnej instancji lub zmień nazwę bazy w `database.sql` i `config.php`.
5. Otwórz `http://localhost/store/`.

Do działania potrzebny jest serwer PHP i baza danych; samo GitHub Pages nie uruchomi tego projektu.

## Status projektu

To prototyp do demonstracji, **niegotowy do wdrożenia produkcyjnego**:

- Płatności, dostawa i składanie zamówień nie są zintegrowane.
- Wyszukiwarka i część odnośników informacyjnych są zaślepkami.
- Rozmiary odzieży są przykładowe i nie są powiązane ze stanami magazynowymi. Baza przechowuje tylko jedno zdjęcie produktu; gdy go brak, wyświetlane jest logo.
- Panel konta i historia zamówień wymagają dalszych prac; szczegóły zamówień oraz edycja danych nie są kompletne.
- Koszyk i jego obliczenia są demonstracyjne; przed rzeczywistą sprzedażą ceny, VAT i dostępność należy zweryfikować oraz przeliczać po stronie serwera.
- Przed publicznym wdrożeniem wymagane są dalsze prace nad bezpieczeństwem, walidacją i konfiguracją serwera.

Przykładowe produkty oraz ich przypisania do kategorii można zmienić w bazie. Przed publikacją upewnij się, że posiadasz prawa do użytych grafik.
