<div align="center">

#  Menedżer wydatków

**Osobisty budżet w przeglądarce: wydatki, kategorie, subskrypcje i raporty z wykresami.**

![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-10.4-003545?logo=mariadb&logoColor=white)
![Chart.js](https://img.shields.io/badge/Chart.js-4-FF6384?logo=chartdotjs&logoColor=white)
![i18n](https://img.shields.io/badge/i18n-PL%20%7C%20EN-blue)
![License](https://img.shields.io/badge/license-MIT-green)

</div>

---
![Screenshot1](docs/screenshots/1.png)
![Screenshot2](docs/screenshots/2.png)
![Screenshot3](docs/screenshots/3.png)
![Screenshot4](docs/screenshots/4.png)
![Screenshot5](docs/screenshots/5.png)
![Screenshot6](docs/screenshots/6.png)
![Screenshot7](docs/screenshots/7.png)
![Screenshot8](docs/screenshots/8.png)
![Screenshot9](docs/screenshots/9.png)

---

## Spis treści

- [O projekcie](#o-projekcie)
- [Zrzuty ekranu](#zrzuty-ekranu)
- [Funkcje](#funkcje)
- [Stos technologiczny](#stos-technologiczny)
- [Szybki start](#szybki-start)
- [Konfiguracja](#konfiguracja)
- [Subskrypcje i harmonogram](#subskrypcje-i-harmonogram)
- [Struktura projektu](#struktura-projektu)
- [Trasy](#trasy)
- [Bezpieczeństwo i walidacja](#bezpieczeństwo-i-walidacja)
- [Rozwiązywanie problemów](#rozwiązywanie-problemów)
- [Licencja](#licencja)

## O projekcie

Menedżer wydatków pozwala zapisywać codzienne wydatki, grupować je w kolorowe kategorie i pilnować płatności cyklicznych (subskrypcji). Dashboard pokazuje bieżący miesiąc na tle poprzedniego, a historia roczna zawiera wykres miesięczny i eksport do CSV. Aplikacja działa w języku polskim i angielskim, ma trzy motywy (w tym wysoki kontrast) i jest w pełni responsywna.

Projekt powstał jako praca końcowa z przedmiotu *Programowanie aplikacji internetowych*.

## Zrzuty ekranu

> Dodaj zrzuty do katalogu `docs/screenshots/` i odkomentuj poniższe linie.

<!--
| Dashboard | Historia |
|---|---|
| ![Dashboard](docs/screenshots/dashboard.png) | ![Historia](docs/screenshots/history.png) |

| Motyw ciemny | Widok mobilny |
|---|---|
| ![Dark](docs/screenshots/dark.png) | ![Mobile](docs/screenshots/mobile.png) |
-->

## Funkcje

- 🔐 **Konta użytkowników**: rejestracja, logowanie z opcją „Zapamiętaj mnie”, haszowane hasła.
- 🗂️ **Kategorie**: CRUD z własnym kolorem (`#RRGGBB`).
- 🧾 **Wydatki**: opis, kwota, data (nie z przyszłości), opcjonalna kategoria, paginacja.
- 🔁 **Subskrypcje**: cykle tygodniowe, miesięczne, kwartalne i roczne, statusy aktywna/wstrzymana, automatyczne generowanie wydatków.
- 📊 **Dashboard**: suma miesiąca, porównanie z poprzednim, koszt subskrypcji, wykres dzienny, podział na kategorie, nadchodzące płatności (14 dni).
- 📅 **Historia**: wybór roku, tabela miesięczna, wykres roczny, eksport **CSV**.
- 🌍 **Wielojęzyczność**: polski i angielski (`lang/en.json`).
- 🎨 **Motywy**: jasny, ciemny, wysoki kontrast; wykresy dopasowują kolory do motywu.
- 📱 **Responsywność**: układ dwukolumnowy, menu na telefonie, tabele jako karty.

## Stos technologiczny

| Warstwa | Rozwiązanie |
|---|---|
| Backend | PHP 8.3+, Laravel 13 |
| Baza danych | MariaDB / MySQL, Eloquent ORM (PDO) |
| Frontend | Blade, własny CSS, Chart.js 4 (CDN) |
| Architektura | MVC, FormRequest, Enumy, relacje Eloquent |

## Szybki start

### Wymagania

- PHP **8.3+** z rozszerzeniami: `pdo_mysql`, `mysqli`, `mbstring`, `openssl`, `curl`, `fileinfo`, `zip`
- [Composer](https://getcomposer.org/)
- MariaDB lub MySQL (np. z pakietu XAMPP)

### Instalacja

```bash
git clone [https://github.com/](https://github.com/)<twoj-login>/wydatki_projekt_PAI.git
cd wydatki_projekt_PAI

composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
```

Utwórz pustą bazę danych `wydatki` (kodowanie `utf8mb4_unicode_ci`), uzupełnij `.env` (patrz [Konfiguracja](#konfiguracja)) i zbuduj tabele:

```bash
php artisan migrate
```

### Uruchomienie

```bash
php artisan serve
```

Aplikacja będzie dostępna pod adresem **http://127.0.0.1:8000**. Baza danych musi być wcześniej uruchomiona.

> **Windows z dwiema wersjami PHP?** Jeśli XAMPP używa starszego PHP (np. 8.2), uruchamiaj Laravela pełną ścieżką, np. `C:\php86\php.exe artisan serve`.

## Konfiguracja

Najważniejsze zmienne w pliku `.env`:

```env
APP_NAME="Menedżer wydatków"
APP_LOCALE=pl

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wydatki
DB_USERNAME=root
DB_PASSWORD=
```

Po zmianach w konfiguracji, widokach lub tłumaczeniach wyczyść pamięć podręczną:

```bash
php artisan optimize:clear
```

## Subskrypcje i harmonogram

Płatności subskrypcji, których termin minął, zamienia w wydatki polecenie:

```bash
php artisan subscriptions:process
```

Automatyczne uruchamianie:

- **lokalnie**: `php artisan schedule:work` w osobnym terminalu,
- **produkcyjnie**: zadanie systemowe (cron lub Harmonogram zadań Windows) wywołujące co minutę `php artisan schedule:run`.

## Struktura projektu

```text
app/
├── Enums/                    # UserRole, cykle i statusy subskrypcji
├── Http/
│   ├── Controllers/          # Dashboard, Category, Expense, Subscription, History
│   │   └── Auth/             # LoginController, RegisterController
│   ├── Middleware/           # SetLocale
│   └── Requests/             # Login, Register, Expense, Category, Subscription
└── Models/                   # User, Category, Expense, Subscription
lang/en.json                  # tłumaczenia angielskie
public/css/style.css          # style, motywy, responsywność
resources/views/
├── layouts/app.blade.php     # layout i nawigacja
├── auth/                     # logowanie, rejestracja
├── categories/ expenses/ subscriptions/ history/
└── partials/monthly-chart.blade.php
routes/web.php
```

## Trasy

| Adres | Opis | Dostęp |
|---|---|---|
| `/register`, `/login` | Rejestracja i logowanie | goście |
| `/dashboard` | Podsumowanie miesiąca | zalogowani |
| `/categories`, `/expenses`, `/subscriptions` | CRUD | zalogowani |
| `/history`, `/history/export` | Historia roczna, CSV | zalogowani |
| `/locale/{pl\|en}` | Zmiana języka | wszyscy |

## Bezpieczeństwo i walidacja

- Wszystkie funkcje oprócz logowania, rejestracji i zmiany języka są chronione middleware `auth`.
- Dane są ograniczone do właściciela; przypisanie kategorii jest weryfikowane po `user_id`.
- Hasła są haszowane (`'password' => 'hashed'`), sesja jest regenerowana po logowaniu, wylogowanie odbywa się metodą POST.
- Walidacja **po stronie klienta**: typy HTML5 (`email`, `number`, `date`, `color`), `required`, `min`, `maxlength`.
- Walidacja **po stronie serwera**: klasy `FormRequest`, w tym wyrażenia regularne (imię: litery, spacje, apostrof, myślnik; hasło: min. 8 znaków, litera i cyfra).
- Ochrona CSRF we wszystkich formularzach.

## Rozwiązywanie problemów

| Problem | Rozwiązanie |
|---|---|
| `could not find driver` | Włącz `extension=pdo_mysql` w `php.ini` i sprawdź, czy `extension_dir` wskazuje na folder `ext` używanego PHP. |
| `Unable to load dynamic library` | `extension_dir` wskazuje na bibliotekę innej wersji PHP; popraw ścieżkę. |
| Brak połączenia z bazą | Uruchom MariaDB i sprawdź dane w `.env`. |
| Stare style lub tłumaczenia | `php artisan optimize:clear` i odświeżenie strony (`Ctrl+F5`). |

## Licencja

Projekt udostępniony na licencji MIT. Dodaj plik `LICENSE` z treścią licencji i swoim imieniem oraz nazwiskiem.
