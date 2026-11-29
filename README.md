# Strona Studenckiego Koła Naukowego Astronomii

Prosta strona w PHP bez budowania i bez bazy danych: treści są zwykłymi plikami w `public_html/tresci/`.

- **INSTRUKCJA.md**: dodawanie wydarzeń, wpisów, zdjęć i PDF-ów (dla redaktora).
- **ADMINISTRATOR.md**: budowa strony, zmiany wyglądu i menu, wdrożenie, dostępność, licencje.
- `public_html/`: zawartość do wgrania do katalogu `public_html` na serwerze.
- `narzedzia/`: skrypt, który odtwarza dane gwiazd mapy nieba (zwykle niepotrzebny).

Szybki start: wgraj zawartość `public_html/` przez SFTP na serwer (PHP 8.3 lub 8.4), otwórz `/sprawdz.php`, a potem podmień przykładowe treści w `tresci/`.
