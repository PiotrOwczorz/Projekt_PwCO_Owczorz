# FilmVault — CRUD PHP + MySQL + Azure

Projekt na zaliczenie: aplikacja CRUD wdrażana na Azure App Service z automatycznym CI/CD przez GitHub Actions.

## Funkcje

- Create — dodawanie filmu
- Read — lista filmów i wyszukiwanie
- Update — edycja filmu
- Delete — usuwanie filmu
- relacja `filmy -> gatunki`
- PDO + prepared statements
- konfiguracja bazy przez zmienne środowiskowe
- automatyczny deploy po `git push` na `main`
- podstawowa walidacja danych
- sprawdzanie składni PHP w pipeline

## Struktura

```text
film-azure-crud/
├── .github/workflows/azure-deploy.yml
├── database.sql
├── config.php
├── index.php
├── dodaj.php
├── edytuj.php
├── usun.php
├── style.css
├── .env.example
├── .gitignore
└── README.md
```

## Uruchomienie lokalne

Wymagane: PHP 8.x oraz MySQL.

1. Utwórz bazę i wykonaj `database.sql`.
2. Ustaw zmienne środowiskowe DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD.
3. Uruchom:

```bash
php -S localhost:8000
```

4. Otwórz `http://localhost:8000`.

## Azure

Rekomendowany wariant: Azure App Service (Linux) + Azure Database for MySQL Flexible Server.

W Azure utwórz Web App z PHP na Linux oraz bazę MySQL Flexible Server. Następnie w App Service → Configuration → Environment variables ustaw:

```text
DB_HOST=<host serwera MySQL>
DB_PORT=3306
DB_DATABASE=filmvault
DB_USERNAME=<użytkownik>
DB_PASSWORD=<hasło>
```

Jeżeli korzystasz z konfiguracji SSL wymaganej przez konkretny serwer, włącz odpowiednią opcję SSL/PDO zgodnie z konfiguracją Azure.

Po utworzeniu bazy wykonaj `database.sql` na serwerze MySQL.

## GitHub CI/CD

Utwórz repozytorium na GitHub i wypchnij projekt:

```bash
git init
git branch -M main
git add .
git commit -m "Initial FilmVault CRUD"
git remote add origin https://github.com/TWOJ_LOGIN/film-azure-crud.git
git push -u origin main
```

W GitHub → Settings → Secrets and variables → Actions dodaj:

```text
AZURE_WEBAPP_NAME
AZURE_WEBAPP_PUBLISH_PROFILE
```

`AZURE_WEBAPP_NAME` = nazwa App Service.

`AZURE_WEBAPP_PUBLISH_PROFILE` = zawartość profilu publikowania pobranego z Azure App Service.

Od tej chwili każde:

```bash
git push origin main
```

uruchamia GitHub Actions, które sprawdza składnię PHP i wdraża aplikację do Azure.

## Demo na ocenę

1. Otwórz aplikację Azure.
2. Pokaż listę filmów.
3. Dodaj film.
4. Edytuj film.
5. Usuń film.
6. Wejdź w GitHub → Actions i pokaż zakończony workflow.
7. Zmień np. tekst w `index.php`, wykonaj commit i `git push`.
8. Pokaż, że zmiana pojawiła się automatycznie w Azure.

## Kryterium dst

Projekt realizuje wymaganie: aplikacja CRUD z wdrożeniem w chmurze i wykorzystaniem potoku CI/CD.
