# Dokumentacja do oddania — FilmVault

## 1. Cel projektu

Celem projektu jest przygotowanie prostej aplikacji webowej umożliwiającej zarządzanie bazą filmów. Aplikacja realizuje operacje CRUD i jest wdrażana w chmurze Microsoft Azure.

## 2. Technologie

- PHP 8.x
- MySQL
- HTML5
- CSS
- PDO
- GitHub
- GitHub Actions
- Microsoft Azure App Service
- Azure Database for MySQL Flexible Server

## 3. Funkcjonalność

**Create:** formularz `dodaj.php` zapisuje nowy film.

**Read:** `index.php` pobiera rekordy z MySQL i wyświetla je w tabeli. Dostępne jest również wyszukiwanie.

**Update:** `edytuj.php` umożliwia zmianę danych filmu.

**Delete:** `usun.php` usuwa wybrany rekord.

## 4. Architektura

```text
Użytkownik
   |
   v
Azure App Service
   |
   | PHP / PDO
   v
Azure Database for MySQL
   ^
   |
GitHub Actions <--- git push
   ^
   |
GitHub repository
```

## 5. CI/CD

Workflow znajduje się w:

`.github/workflows/azure-deploy.yml`

Po każdym pushu do gałęzi `main` wykonywane są:
1. checkout kodu,
2. sprawdzenie składni PHP,
3. wdrożenie aplikacji do Azure App Service.

## 6. Konfiguracja sekretów

Hasło do bazy nie znajduje się w repozytorium. Jest przekazywane jako zmienna środowiskowa App Service.

GitHub Actions używa sekretów:

- `AZURE_WEBAPP_NAME`
- `AZURE_WEBAPP_PUBLISH_PROFILE`

## 7. Dowody do prezentacji

Do sprawozdania warto dodać screeny:

1. działająca strona główna,
2. formularz dodawania,
3. efekt dodania filmu,
4. formularz edycji,
5. efekt usunięcia,
6. Azure App Service — Overview,
7. Azure App Service — Configuration,
8. GitHub Actions — zakończony workflow,
9. repozytorium GitHub z `.github/workflows/azure-deploy.yml`.

## 8. Test CRUD

| Test | Oczekiwany rezultat |
|---|---|
| Dodanie filmu | rekord pojawia się na liście |
| Wyświetlenie filmu | dane są pobierane z MySQL |
| Edycja filmu | zmienione dane są widoczne |
| Usunięcie filmu | rekord znika z listy |
| Push do main | uruchamia pipeline |
| Pipeline | wdraża nową wersję do Azure |
