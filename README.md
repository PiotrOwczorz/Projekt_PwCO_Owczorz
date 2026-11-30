# FilmVault — aplikacja CRUD wdrożona w chmurze Azure

## 1. Informacje o projekcie

**Nazwa projektu:** FilmVault  
**Technologie:** PHP, MySQL, HTML, CSS  
**Platforma chmurowa:** Microsoft Azure  
**Repozytorium:** `piotrowczorz/Projekt_PwCO_Owczorz`

Projekt został wykonany w ramach zadania dotyczącego przygotowania aplikacji webowej oraz jej wdrożenia na platformie chmurowej.

Celem projektu było przygotowanie prostej aplikacji internetowej umożliwiającej zarządzanie biblioteką filmów oraz skonfigurowanie jej w taki sposób, aby możliwe było automatyczne wdrażanie nowych wersji aplikacji do chmury.

---

## 2. Cel projektu

Głównym celem projektu było wykorzystanie usług chmurowych do uruchomienia istniejącej aplikacji webowej.

W ramach projektu zrealizowano:

- przygotowanie aplikacji CRUD w języku PHP,
- utworzenie bazy danych MySQL,
- utworzenie bazy danych w chmurze Azure,
- wdrożenie aplikacji na Azure App Service,
- konfigurację komunikacji aplikacji z bazą danych,
- zabezpieczenie połączenia z bazą danych za pomocą SSL/TLS,
- umieszczenie kodu źródłowego w repozytorium GitHub,
- przygotowanie automatycznego procesu wdrażania za pomocą GitHub Actions.

---

## 3. Opis aplikacji

FilmVault jest prostą aplikacją webową służącą do zarządzania listą filmów.

Aplikacja umożliwia:

- wyświetlanie filmów,
- dodawanie nowych filmów,
- edytowanie istniejących filmów,
- usuwanie filmów,
- wyszukiwanie filmów,
- przypisywanie filmów do gatunków,
- przechowywanie oceny filmu.

Każdy film posiada między innymi:

- tytuł,
- reżysera,
- rok produkcji,
- gatunek,
- ocenę.

---

## 4. Wykorzystane technologie

### PHP

PHP zostało wykorzystane do stworzenia logiki aplikacji oraz obsługi operacji na bazie danych.

Główne pliki aplikacji:

- `index.php` — wyświetlanie i wyszukiwanie filmów,
- `dodaj.php` — dodawanie filmu,
- `edytuj.php` — edycja filmu,
- `usun.php` — usuwanie filmu,
- `config.php` — konfiguracja połączenia z bazą danych,
- `style.css` — wygląd aplikacji.

### MySQL

MySQL został wykorzystany jako system zarządzania relacyjną bazą danych.

Aplikacja korzysta z dwóch głównych tabel:

- `filmy`,
- `gatunki`.

Tabela `filmy` zawiera dane dotyczące filmów, natomiast tabela `gatunki` przechowuje dostępne gatunki filmowe.

Relacja pomiędzy tabelami realizowana jest poprzez klucz obcy `gatunek_id`.

### PDO

Do komunikacji PHP z MySQL wykorzystano bibliotekę PDO.

Przykładowo dodawanie filmu odbywa się za pomocą przygotowanego zapytania:

```php
$stmt = $pdo->prepare(
    "INSERT INTO filmy (tytul,rezyser,rok,gatunek_id,ocena)
     VALUES (?,?,?,?,?)"
);

$stmt->execute([
    $tytul,
    $rezyser,
    $rok,
    $gatunek_id,
    $ocena
]);
```

Zastosowanie prepared statements pozwala na bezpieczniejszą obsługę danych przekazywanych przez użytkownika.

---

## 5. Struktura bazy danych

Baza danych aplikacji nosi nazwę:

```text
filmvault
```

### Tabela `gatunki`

Tabela zawiera dostępne gatunki filmowe.

| Pole | Typ | Opis |
|---|---|---|
| `id` | INT | klucz główny |
| `nazwa` | VARCHAR(50) | nazwa gatunku |

### Tabela `filmy`

| Pole | Typ | Opis |
|---|---|---|
| `id` | INT | klucz główny |
| `tytul` | VARCHAR(150) | tytuł filmu |
| `rezyser` | VARCHAR(120) | reżyser |
| `rok` | INT | rok produkcji |
| `gatunek_id` | INT | klucz obcy do tabeli `gatunki` |
| `ocena` | DECIMAL(3,1) | ocena filmu |

Relację przedstawiono w uproszczonej postaci:

```text
gatunki
   │
   │ id
   │
   ▼
filmy.gatunek_id
```

---

## 6. Przygotowanie bazy danych

Do utworzenia struktury bazy danych przygotowano plik:

```text
database.sql
```

Plik zawiera polecenia SQL tworzące bazę danych, tabele oraz przykładowe dane.

Do bazy zostały dodane przykładowe gatunki:

- Akcja,
- Dramat,
- Komedia,
- Horror,
- Sci-Fi,
- Thriller,
- Kryminał.

Dodano również przykładowe filmy, między innymi:

- Incepcja,
- Ojciec chrzestny,
- Matrix,
- Parasite,
- Pulp Fiction.

---

## 7. Wykorzystanie Microsoft Azure

Do uruchomienia aplikacji wykorzystano platformę Microsoft Azure.

W projekcie wykorzystano przede wszystkim dwie usługi:

### Azure App Service

Azure App Service służy do uruchamiania aplikacji PHP.

Aplikacja została skonfigurowana jako:

- system Linux,
- PHP 8.4,
- region: Sweden Central.

Azure App Service udostępnia aplikację przez publiczny adres HTTPS.

### Azure Database for MySQL

Baza danych aplikacji została uruchomiona jako Azure Database for MySQL Flexible Server.

Serwer bazy danych znajduje się w tym samym regionie Azure co aplikacja.

Dzięki temu aplikacja PHP działająca na Azure App Service może łączyć się bezpośrednio z bazą danych znajdującą się w Azure.

---

## 8. Konfiguracja połączenia z bazą danych

Dane potrzebne do połączenia z bazą danych nie zostały zapisane bezpośrednio w kodzie aplikacji.

Aplikacja pobiera je ze zmiennych środowiskowych skonfigurowanych w Azure App Service.

Wykorzystywane zmienne:

```text
DB_HOST
DB_PORT
DB_DATABASE
DB_USERNAME
DB_PASSWORD
```

Przykładowa konfiguracja w PHP:

```php
$host = getenv('DB_HOST') ?: 'localhost';
$port = getenv('DB_PORT') ?: '3306';
$db   = getenv('DB_DATABASE') ?: 'filmvault';
$user = getenv('DB_USERNAME') ?: 'root';
$pass = getenv('DB_PASSWORD') ?: '';
```

Dzięki takiemu rozwiązaniu dane dostępowe do bazy nie muszą znajdować się bezpośrednio w repozytorium GitHub.

---

## 9. Zabezpieczenie połączenia z bazą

Azure Database for MySQL wymaga bezpiecznego połączenia.

W aplikacji wykorzystano PDO oraz certyfikat CA systemu:

```php
PDO::MYSQL_ATTR_SSL_CA => '/etc/ssl/certs/ca-certificates.crt'
```

Połączenie z bazą jest dzięki temu realizowane z wykorzystaniem SSL/TLS.

---

## 10. Konfiguracja Azure App Service

Aplikacja została wdrożona do Azure App Service.

W celu poprawnego działania aplikacji skonfigurowano również własną konfigurację serwera Nginx.

Konfiguracja umożliwia obsługę plików PHP znajdujących się w:

```text
/home/site/wwwroot
```

oraz przekazywanie plików PHP do interpretera PHP-FPM.

Konfiguracja została umieszczona w projekcie jako:

```text
default
```

i kopiowana do konfiguracji Nginx podczas uruchamiania aplikacji.

---

## 11. GitHub

Kod źródłowy projektu znajduje się w repozytorium GitHub:

```text
piotrowczorz/Projekt_PwCO_Owczorz
```

W repozytorium znajdują się między innymi:

```text
.github/
    workflows/
        azure-deploy.yml

database.sql
config.php
index.php
dodaj.php
edytuj.php
usun.php
style.css
README.md
```

GitHub jest wykorzystywany jako miejsce przechowywania kodu źródłowego oraz jako element procesu automatycznego wdrażania.

---

## 12. Automatyczne wdrażanie — GitHub Actions

Jednym z najważniejszych elementów projektu jest automatyczne wdrażanie aplikacji.

W repozytorium znajduje się plik:

```text
.github/workflows/azure-deploy.yml
```

Workflow uruchamiany jest po wykonaniu:

```bash
git push origin main
```

Proces wygląda następująco:

```text
Zmiana w kodzie
      │
      ▼
git add / git commit
      │
      ▼
git push origin main
      │
      ▼
GitHub
      │
      ▼
GitHub Actions
      │
      ▼
Sprawdzenie składni PHP
      │
      ▼
Azure App Service
      │
      ▼
Nowa wersja aplikacji
```

Workflow zawiera między innymi krok sprawdzający składnię plików PHP:

```yaml
- name: Validate PHP syntax
  run: |
    php -v
    for f in *.php; do php -l "$f"; done
```

Następnie aplikacja jest wdrażana do Azure App Service.

Do uwierzytelnienia wykorzystano sekret GitHub zawierający profil publikowania Azure.

---

## 13. CRUD

Aplikacja realizuje podstawowe operacje CRUD.

### Create — dodawanie

Plik:

```text
dodaj.php
```

umożliwia dodanie nowego filmu.

Użytkownik podaje:

- tytuł,
- reżysera,
- rok,
- gatunek,
- ocenę.

Dane są następnie zapisywane w tabeli `filmy`.

### Read — odczyt

Plik:

```text
index.php
```

pobiera dane z bazy i wyświetla listę filmów.

Wykorzystywane jest zapytanie:

```sql
SELECT f.*, g.nazwa AS gatunek
FROM filmy f
LEFT JOIN gatunki g ON g.id = f.gatunek_id
ORDER BY f.id DESC
```

### Update — edycja

Plik:

```text
edytuj.php
```

umożliwia zmianę danych istniejącego filmu.

### Delete — usuwanie

Plik:

```text
usun.php
```

umożliwia usunięcie filmu z bazy danych.

---

## 14. Wyszukiwanie

Aplikacja posiada również wyszukiwarkę.

Wyszukiwanie może odbywać się po:

- tytule,
- reżyserze,
- gatunku.

Przykładowo użytkownik może wyszukać wszystkie filmy zawierające określony tekst w nazwie lub nazwisku reżysera.

---

## 15. Walidacja danych

Formularze aplikacji posiadają podstawową walidację danych.

Sprawdzane są między innymi:

- czy podano tytuł,
- czy podano reżysera,
- czy rok jest prawidłowy,
- czy wybrano gatunek,
- czy ocena znajduje się w zakresie 0–10.

Przykład:

```php
if ($ocena < 0 || $ocena > 10) {
    $errors[] = 'Ocena musi być w zakresie 0–10.';
}
```

---

## 16. Testowanie aplikacji

Po wdrożeniu aplikacji przeprowadzono testy podstawowych funkcjonalności.

### Test połączenia z bazą danych

Połączenie PHP z bazą Azure zostało sprawdzone poprzez wykonanie zapytania:

```sql
SELECT COUNT(*) FROM filmy;
```

Aplikacja poprawnie odczytała z bazy **5 filmów**.

### Test dodawania

Sprawdzono możliwość dodania nowego filmu za pomocą formularza `dodaj.php`.

### Test edycji

Sprawdzono możliwość zmiany danych istniejącego filmu za pomocą `edytuj.php`.

### Test usuwania

Sprawdzono możliwość usunięcia filmu za pomocą `usun.php`.

### Test wyszukiwania

Sprawdzono możliwość wyszukiwania filmów po tytule, reżyserze oraz gatunku.

### Test automatycznego wdrażania

Po wykonaniu:

```bash
git push origin main
```

uruchamiany jest workflow GitHub Actions, który automatycznie wdraża aktualną wersję aplikacji do Azure App Service.

---

## 17. Dostęp do aplikacji

Aplikacja jest dostępna przez publiczny adres Azure App Service:

```text
https://projekt-pwco-owczorz-cpgxdjbqasexamaa.swedencentral-01.azurewebsites.net/
```

Dzięki wykorzystaniu Azure aplikacja może być prezentowana na dowolnym urządzeniu posiadającym dostęp do Internetu i przeglądarkę internetową.

Nie ma potrzeby instalowania PHP, MySQL ani XAMPP na urządzeniu, z którego aplikacja jest prezentowana.

---

## 18. Sposób prezentacji projektu

Podczas prezentacji projektu można przedstawić następujące elementy:

1. Otwarcie aplikacji FilmVault w przeglądarce.
2. Wyświetlenie listy filmów.
3. Wyszukanie filmu.
4. Dodanie nowego filmu.
5. Edycja filmu.
6. Usunięcie filmu.
7. Pokazanie repozytorium GitHub.
8. Pokazanie pliku `azure-deploy.yml`.
9. Pokazanie udanego uruchomienia GitHub Actions.
10. Wyjaśnienie architektury rozwiązania.

Architektura projektu:

```text
                Użytkownik
                    │
                    ▼
              Przeglądarka
                    │
                    ▼
            Azure App Service
                    │
                 PHP 8.4
                    │
                    ▼
        Azure Database for MySQL
                    │
                    ▼
               baza filmvault


             Proces wdrażania

Kod PHP
   │
   ▼
GitHub
   │
   ▼
GitHub Actions
   │
   ▼
Azure App Service
```

---

## 19. Bezpieczeństwo

W projekcie zastosowano kilka podstawowych mechanizmów bezpieczeństwa:

- dane dostępowe do bazy są przechowywane jako zmienne środowiskowe Azure,
- hasło do bazy nie jest umieszczone bezpośrednio w kodzie,
- do komunikacji z bazą wykorzystywane jest SSL/TLS,
- zapytania SQL wykorzystują prepared statements,
- dane wyświetlane w HTML są przepuszczane przez funkcję `htmlspecialchars()`.

Przykład:

```php
function h($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
```

---

## 20. Podsumowanie

Projekt FilmVault spełnia założenia zadania polegającego na przygotowaniu aplikacji webowej i wdrożeniu jej na platformie chmurowej.

Aplikacja została uruchomiona na **Microsoft Azure App Service**, natomiast dane przechowywane są w **Azure Database for MySQL**.

Kod źródłowy znajduje się w repozytorium GitHub, a proces wdrażania został zautomatyzowany przy użyciu **GitHub Actions**.

Dzięki temu po wprowadzeniu zmian w kodzie i wykonaniu `git push` aplikacja może zostać automatycznie zaktualizowana w środowisku chmurowym.

Projekt pokazuje podstawowe wykorzystanie chmury do hostowania aplikacji internetowej, przechowywania danych oraz automatyzacji procesu wdrażania.
