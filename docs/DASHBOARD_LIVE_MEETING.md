# Spotkanie na żywo w panelu uczestnika (`/dashboard/szkolenia`)

Data: 2026-08-21  
Projekt: `pnedu`

## Cel

Na liście szkoleń uczestnika (`http://edu.localhost:8081/dashboard/szkolenia` / produkcja `pnedu.pl`) pokazujemy wejście do spotkania online **przed startem i w trakcie** szkolenia — niezależnie od tego, czy ClickMeeting wymaga tokena.

Szkolenie z odznaczonym **Aktywny** na karcie w ADM (`courses.is_active = 0`) nie wchodzi na tę listę ani do licznika „Twoje szkolenia”. To samo dotyczy paska spotkania na stronie głównej. Bezpośredni adres nagrania lub transmisji, jeśli ktoś go już ma, nadal działa.

## Decyzje (Waldemar, 2026-07-18)

| # | Decyzja |
|---|--------|
| 1 | Preferuj `participant_live_access` (tokenowy URL), inaczej `course_online_details.meeting_link` |
| 2 | Wszystkie platformy z linkiem (CM, Zoom, Meet, YouTube…) |
| 3 | Ukryj po `end_date`; bez `end_date` — ukryj gdy minął `start_date` |
| 4 | Pokaż hasło (`meeting_password`), gdy jest |
| 5 | Przycisk „Dołącz do spotkania na żywo” + licznik do startu / do końca |

## Skąd dane

Wspólna baza **pneadm** (bez nowego API):

- `participant_live_access` — po provision CM w adm
- `course_online_details` — platforma, `meeting_link`, `meeting_password`

## Kod

| Element | Ścieżka |
|---------|---------|
| Model | `app/Models/ParticipantLiveAccess.php` |
| Serwis | `app/Services/DashboardCourseLiveAccessService.php` |
| Listing | `app/Support/DashboardParticipantsListing.php` |
| UI | `resources/views/dashboard/partials/szkolenia-list-inner.blade.php` |
| Przycisk | `resources/views/partials/live-join-button.blade.php` |
| Licznik JS | `resources/views/dashboard/partials/szkolenia-live-countdown-script.blade.php` |

## Widoczność

Sekcja live pojawia się, gdy:

1. okno czasowe otwarte (jak wyżej),
2. włączony jest **Pokój na ClickMeeting** i jest `joinUrl` (live access success **lub** `meeting_link`), **albo** włączony jest osadzony pokój (`embed_on_pnedu` + warunki embed).

Przyciski (wzajemnie wykluczające, radio w adm):

- **Pokój na ClickMeeting** (`clickmeeting_join_enabled`) — zewnętrzny CM (domyślnie)
- **Osadzony pokój** (`embed_on_pnedu`) — embed na koncie

Przycisk **Dołącz** jest aktywny dopiero **2 godziny przed `start_date`** (i później, w trakcie). Wcześniej: nieaktywny + tooltip Bootstrap; JS odblokowuje bez przeładowania strony (`data-join-unlock-at`).

Po zakończeniu szkolenia sekcja znika; zostaje informacja o nagraniach/materiałach/zaświadczeniu.

## Testy

```bash
sail test --filter=DashboardCourseLiveAccessServiceTest
```

## Deploy

Tylko **pnedu** (`git pull` + `view:clear` / `view:cache`). Bez migracji — tabele już istnieją w pneadm.

## Powiązane

Dyskretny pasek na stronie głównej (próba): [HOMEPAGE_LIVE_MEETING.md](./HOMEPAGE_LIVE_MEETING.md).  
Osadzony pokój ClickMeeting (opcjonalnie): [DASHBOARD_LIVE_EMBED.md](./DASHBOARD_LIVE_EMBED.md).
