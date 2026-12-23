# Świąteczna karta na stronie głównej

Data: 2026-12-23  
Projekt: `pnedu`  
Status: **do wdrożenia na produkcję** (łatwe do wycofania). Deploy: [pneadm/docs/deploy/2026-12-homepage-christmas-card-deploy.md](../../pneadm/docs/deploy/2026-12-homepage-christmas-card-deploy.md)

## Cel

Na stronie głównej (`/`), bezpośrednio pod niebieskim paskiem akredytacji, jest interaktywna karta „Wesołych Świąt”. Działa lokalnie na pnedu.pl: szeroki baner, śnieg, kometa, migające okna i latarnie, kliknięcia. Melodia startuje dopiero po przycisku „Włącz melodię”: dzwonki, flet, celesta, smyczki i pogłos. W nieaktywnej zakładce albo gdy przeglądarka nie jest na wierzchu, dzwonki i melodia milkną; po powrocie melodia gra dalej, jeśli była włączona. Logo to załączony znak PNE, przygotowany jako jasne kreski na przezroczystym tle (`public/logo-pne-christmas.png`). Na telefonie karta jest wyższa, a dłuższy tekst życzeń jest schowany, żeby zmieścić tytuł i przycisk melodii.

Karta jest widoczna do końca **6 stycznia 2027** (czas `Europe/Warsaw`). Od **7 stycznia 2027, 00:00** znika sama ze strony głównej.

## Kod

| Element | Ścieżka |
|---------|---------|
| Widoczność | `app/Support/HomepageChristmasCard.php` |
| UI | `resources/views/layouts/homepage-christmas-card.blade.php` |
| JS | `public/js/homepage-christmas-card.js` |
| Logo | `public/logo-pne-christmas.png` |
| Include | `welcome.blade.php` (`@section('banner')`, pod `layouts.hero-banner`, tylko gdy `HomepageChristmasCard::isVisible()`) |

Pasek spotkania na żywo zostaje pod kartą, gdy zalogowany użytkownik ma szkolenie live. Po 6 stycznia pasek live zostaje, a karta znika.

Goście mogą przez ok. 1–3 minuty widzieć starą wersję strony głównej z cache przeglądarki / CDN (`max-age=60`).

## Wycofanie

1. Usunąć warunek i `@include('layouts.homepage-christmas-card')` z `welcome.blade.php`
2. Usunąć `HomepageChristmasCard.php`, partial, plik JS, logo karty, test `HomepageChristmasCardTest` i ten plik

## Testy

```bash
sail test --filter=HomepageChristmasCardTest
```

## Deploy

Tylko **pnedu** (`git pull` + `optimize:clear`). Bez migracji. Waldemar zaakceptował produkcję 2026-12-23.
