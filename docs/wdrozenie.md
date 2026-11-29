# Uruchomienie i wdrożenie

Jak uruchomić stronę na swoim komputerze, zbudować ją i opublikować na serwerze uczelni, oraz jak skonfigurować panel redakcyjny.

- [Czego potrzebujesz](#czego-potrzebujesz)
- [Pierwsze uruchomienie na własnym komputerze](#pierwsze-uruchomienie-na-własnym-komputerze)
- [Komendy](#komendy)
- [Praca z repozytorium](#praca-z-repozytorium)
- [Publikacja na serwerze](#publikacja-na-serwerze)
- [Automatyczna publikacja](#automatyczna-publikacja)
- [Ustawienia serwera WWW](#ustawienia-serwera-www)
- [Panel redakcyjny `/admin/`](#panel-redakcyjny-admin)
- [Adres strony i domena](#adres-strony-i-domena)
- [Bezpieczeństwo](#bezpieczeństwo)

## Czego potrzebujesz

| Narzędzie | Po co | Skąd |
| --- | --- | --- |
| **Node.js 22.12 lub nowszy** (wersja LTS) | uruchamia Astro | [nodejs.org](https://nodejs.org) — instalator dla Windows/macOS; w Linuksie menedżer pakietów lub `nvm` |
| **Git** | pobieranie repozytorium i zapisywanie zmian | [git-scm.com](https://git-scm.com) |
| **Edytor kodu** | edycja plików | zalecany [VS Code](https://code.visualstudio.com) z rozszerzeniem „Astro” (podświetlanie i podpowiedzi) |
| Konto GitHub/GitLab z dostępem do repozytorium koła | zapisywanie zmian | zaproszenie od administratora organizacji koła |

Redaktor, który pracuje tylko przez panel `/admin/` albo przez edycję plików na stronie GitHuba, nie potrzebuje niczego instalować.

Plik `.nvmrc` w repozytorium zawiera wersję Node.js (22). Z `nvm` wystarczy `nvm use`.

## Pierwsze uruchomienie na własnym komputerze

```bash
git clone <adres-repozytorium>       # np. https://github.com/<organizacja>/strona-kola.git
cd strona-kola
npm install                          # pobiera biblioteki (kilka minut za pierwszym razem)
npm run dev                          # uruchamia podgląd
```

Otwórz `http://localhost:4321`. Zmiany w plikach widać od razu po zapisaniu. Podgląd zatrzymujesz w terminalu przez Ctrl+C.

W Windows komendy wpisuj w terminalu VS Code (Terminal → New Terminal) albo w PowerShell.

## Komendy

| Komenda | Co robi |
| --- | --- |
| `npm install` | Instaluje biblioteki z `package.json`. Po pobraniu repozytorium i po każdej zmianie `package.json` |
| `npm ci` | Jak wyżej, ale dokładnie według `package-lock.json` — używane w automatach |
| `npm run dev` | Podgląd na żywo pod `http://localhost:4321`, pokazuje też szkice |
| `npm run build` | Buduje stronę do `dist/` i sprawdza wszystkie treści |
| `npm run preview` | Uruchamia zbudowaną stronę z `dist/` pod `http://localhost:4321` — tak, jak będzie na serwerze |
| `npm run data:stars` | Generuje dane gwiazd dla mapy nieba (tylko po zmianie `MAG_LIMIT`) |
| `npm run licenses` | Odświeża `public/licencje.txt` (robi to też samo `npm run build`) |

## Praca z repozytorium

**Organizacja.** Repozytorium powinno należeć do organizacji koła na GitHubie lub GitLabie, nie do prywatnego konta. Co najmniej dwie osoby z zarządu mają w niej rolę właściciela (Owner). Przy zmianie zarządu dodajesz nowe osoby, zanim usuniesz stare — patrz [przekazanie](utrzymanie.md#przekazanie-przy-zmianie-zarządu).

**Podstawowy cykl pracy:**

```bash
git pull                              # pobierz najnowszą wersję
git switch -c nowy-wpis-perseidy      # nowa gałąź na swoją zmianę
# … edycja plików, sprawdzenie w npm run dev …
git add .
git commit -m "Wpis: relacja z Perseidów 2027"
git push -u origin nowy-wpis-perseidy
```

Potem na GitHubie/GitLabie otwórz pull request (merge request) do `main`. Automat sprawdzi, czy strona się buduje (zielony znaczek przy zmianie). Po przejrzeniu scal zmianę — strona opublikuje się sama.

**Bez instalowania czegokolwiek:** na stronie repozytorium wejdź w plik → ikona ołówka → edytuj → „Commit changes” (najlepiej z opcją „Create a new branch… and start a pull request”). Nowy plik: „Add file” → „Create new file”, a w nazwie wpisz całą ścieżkę, np. `src/content/posts/moj-wpis/index.pl.md`. Zdjęcia: „Add file” → „Upload files” w katalogu wpisu.

**Ochrona gałęzi `main`:** w ustawieniach repozytorium (Settings → Branches / Rules) włącz wymaganie pull requestu i zielonego sprawdzenia budowania. Wtedy nikt przypadkiem nie opublikuje błędu.

## Publikacja na serwerze

Strona to katalog `dist/` po `npm run build`. Wystarczy go skopiować do katalogu WWW na serwerze — **zawartość** katalogu `dist/`, nie sam katalog.

**Ręcznie (do pierwszych testów):**

```bash
npm run build
rsync -av --delete dist/ uzytkownik@serwer.uczelnia.pl:/sciezka/do/katalogu/www/
```

`--delete` usuwa z serwera pliki, których nie ma już w `dist/` (np. usunięte wpisy). Na Windows zamiast `rsync` można użyć WinSCP (synchronizacja katalogu).

Ręczna publikacja ma dwie wady: zależy od jednej osoby i od tego, czy ktoś pamięta. Docelowo publikuje automat.

## Automatyczna publikacja

**Po co codziennie, skoro nikt nic nie zmienia?** Podział wydarzeń na nadchodzące i minione oraz wartości „Niebo dziś” dla przeglądarek bez JavaScriptu liczą się przy budowaniu. Bez codziennej przebudowy wydarzenie sprzed tygodnia nadal byłoby „nadchodzące”.

### GitHub Actions

1. W repozytorium jest już `.github/workflows/build.yml` — sprawdza budowanie przy każdej zmianie, niczego nie publikuje.
2. Gotowy plik publikacji: `docs/przyklady/deploy-github.yml`. Skopiuj go do `.github/workflows/deploy.yml`.
3. Wygeneruj osobny klucz SSH tylko do wdrożeń: `ssh-keygen -t ed25519 -f klucz-wdrozenia -N ""`. Część publiczną (`klucz-wdrozenia.pub`) dział IT dopisuje na serwerze do konta, na które wgrywamy stronę.
4. W repozytorium: Settings → Secrets and variables → Actions → dodaj sekrety: `SSH_KEY` (zawartość pliku `klucz-wdrozenia`), `SSH_KNOWN_HOSTS` (wynik `ssh-keyscan <adres-serwera>`), `SSH_USER`, `SSH_HOST`, `SSH_PATH` (katalog WWW z ukośnikiem na końcu). Potem usuń plik klucza ze swojego komputera.
5. Publikacja uruchamia się po każdej zmianie w `main`, codziennie rano i ręcznie (Actions → Publikacja → Run workflow).

**Uwaga:** w repozytorium publicznym GitHub wyłącza zaplanowane (codzienne) uruchomienia, jeśli przez 60 dni nie było w nim żadnej zmiany, i wysyła o tym e-mail. Wystarczy wtedy włączyć je ponownie w zakładce Actions albo zrobić dowolny commit. Dlatego e-mail organizacji musi trafiać do aktualnego zarządu.

### GitLab CI

Gotowy plik: `docs/przyklady/gitlab-ci.yml` → skopiuj jako `.gitlab-ci.yml` w głównym katalogu repozytorium. Zmienne ustawia się w Settings → CI/CD → Variables, a codzienną przebudowę w Build → Pipeline schedules.

### Gdy serwer uczelni nie przyjmuje połączeń z zewnątrz

Serwery uczelni bywają osiągalne tylko z sieci uczelnianej. Możliwości (do ustalenia z działem IT):

| Wariant | Jak działa |
| --- | --- |
| Uczelniany GitLab | Repozytorium i CI na GitLabie uczelni, który ma dostęp do serwera |
| Serwer sam pobiera stronę | Na serwerze zadanie cron co noc: `git pull && npm ci && npm run build && rsync -a --delete dist/ /katalog/www/` |
| Własny runner | Program GitHub/GitLab Runner na maszynie w sieci uczelni wykonuje publikację |
| Subdomena uczelni wskazuje na GitHub/GitLab Pages | Uczelnia daje tylko wpis DNS, strona stoi na darmowym hostingu GitHuba/GitLaba |

## Ustawienia serwera WWW

Strona nie wymaga PHP, bazy danych ani żadnego programu na serwerze. Wystarczy serwer plików statycznych (Apache, nginx) z HTTPS. Warto ustawić:

| Ustawienie | Po co |
| --- | --- |
| Strona błędu 404 → `/404.html` | Ładna strona „nie znaleziono” zamiast domyślnej serwera |
| Typ `text/calendar` dla `.ics` | Pliki kalendarza otwierają się w aplikacji kalendarza |
| Długie przechowywanie `/_astro/*` w pamięci przeglądarki | Pliki w `_astro/` mają w nazwie skrót zawartości i nigdy się nie zmieniają — przeglądarka może je trzymać rok |
| Przekierowanie HTTP → HTTPS | Bezpieczeństwo, wymagane przez przeglądarki |

**Apache** — plik `.htaccess` (można go umieścić w `public/`, wtedy trafi na serwer z każdą publikacją):

```apache
ErrorDocument 404 /404.html
AddType text/calendar .ics
<IfModule mod_headers.c>
  <If "%{REQUEST_URI} =~ m#^/_astro/#">
    Header set Cache-Control "public, max-age=31536000, immutable"
  </If>
</IfModule>
```

**nginx** — w bloku `server`:

```nginx
error_page 404 /404.html;
types { text/calendar ics; }
location /_astro/ { add_header Cache-Control "public, max-age=31536000, immutable"; }
```

Czy `.htaccess` działa i czy można zmieniać konfigurację — zapytaj dział IT.

## Panel redakcyjny `/admin/`

Panel to [Sveltia CMS](https://github.com/sveltia/sveltia-cms): strona `public/admin/index.html` i konfiguracja `public/admin/config.yml`. Panel działa w przeglądarce redaktora i zapisuje zmiany bezpośrednio do repozytorium (jako commity), a automat publikuje stronę. Na serwerze nic nie trzeba instalować.

**Stan:** konfiguracja jest przygotowana, ale panel nie był jeszcze uruchomiony na prawdziwym repozytorium. Przy pierwszym uruchomieniu sprawdź na próbnym wpisie, czy pliki zapisują się we właściwych katalogach (`src/content/posts/<nazwa>/index.pl.md`) i czy zdjęcia trafiają obok wpisu.

**Konfiguracja krok po kroku**

1. W `public/admin/config.yml` uzupełnij `backend`: `name` (`github` lub `gitlab`), `repo` (`organizacja/nazwa-repozytorium`), `branch` (`main`). Uzupełnij też `site_url`.
2. Wybierz sposób logowania:

   | Sposób | Dla kogo | Co trzeba zrobić |
   | --- | --- | --- |
   | **Token dostępu** („Sign in with Token”) | GitHub i GitLab, najprostszy start | Każdy redaktor tworzy w ustawieniach swojego konta token z dostępem do repozytorium i wkleja go w panelu. Nic nie trzeba konfigurować |
   | **GitLab — logowanie przyciskiem** | GitLab | Utwórz aplikację OAuth w GitLabie (bez sekretu, PKCE) i wpisz jej identyfikator w `backend` według dokumentacji Sveltia |
   | **GitHub — logowanie przyciskiem** | GitHub, redaktorzy nietechniczni | Uruchom pośrednika [sveltia-cms-auth](https://github.com/sveltia/sveltia-cms-auth) (darmowy Cloudflare Worker), utwórz aplikację OAuth w GitHubie i wpisz adres pośrednika jako `base_url` w `backend` |

3. Redaktorzy muszą być członkami organizacji z prawem zapisu w repozytorium.
4. Wejdź na `/admin/`, zaloguj się i dodaj próbny wpis.

**Przegląd przed publikacją.** Panel zapisuje zmiany od razu w gałęzi ustawionej w `backend.branch`. Jeśli redaktorzy mają publikować dopiero po akceptacji, ustaw `branch: redakcja`; administrator scala gałąź `redakcja` do `main` przez pull request. Tryb „editorial workflow” znany z Decap CMS w chwili pisania nie był obsługiwany przez Sveltia CMS — sprawdź w jej dokumentacji, czy już jest.

**Wersja panelu** jest wpisana w `public/admin/index.html` (adres skryptu z `unpkg.com`, np. `@sveltia/cms@0.231.0`). Aktualizacja = zmiana numeru wersji na nowszy i test na próbnym wpisie.

**Gdy dodajesz pole lub rodzaj treści**, dopisz je też w `config.yml` — patrz [Modyfikacje → Nowe pole](modyfikacje.md#nowe-pole-w-treści).

## Adres strony i domena

1. Po otrzymaniu adresu od uczelni wpisz go w `astro.config.mjs` jako `site` (np. `https://astro.wydzial.uczelnia.pl`) i w `public/admin/config.yml` jako `site_url`. Od `site` zależą linki w RSS, podglądy linków w mediach i adresy w plikach kalendarza.
2. Strona zakłada, że jest w głównym katalogu domeny lub subdomeny (`https://astro.uczelnia.pl/`). Jeśli uczelnia da adres w podkatalogu (`https://uczelnia.pl/kola/astro/`), trzeba dodać w `astro.config.mjs` opcję `base: '/kola/astro'` i poprawić linki zaczynające się od `/` w treściach — lepiej poprosić o subdomenę.
3. Domena lub subdomena musi być przypisana do koła albo uczelni, nie do prywatnej osoby.

## Bezpieczeństwo

- Klucz SSH do wdrożeń i tokeny trzymaj tylko w sekretach GitHuba/GitLaba i w menedżerze haseł koła. Nigdy w repozytorium.
- Klucz do wdrożeń powinien mieć dostęp tylko do katalogu strony na serwerze.
- Przy zmianie zarządu wygeneruj nowy klucz i tokeny, stare usuń.
- Repozytorium może być publiczne (kod nie zawiera haseł), ale wtedy nie wrzucaj do niego niczego, co nie ma być publiczne — także w historii zmian.
- Panel `/admin/` jest bezpieczny tak długo, jak bezpieczne są konta redaktorów: włącz w organizacji wymóg logowania dwuskładnikowego.
