@if($linkedCourse)
Trener zaproponował nowy termin szkolenia zamkniętego.
@else
Trener podał termin szkolenia zamkniętego.
@endif

Sprawa: {{ $case->id }}
Temat: {{ trim((string) $case->topic) !== '' ? $case->topic : 'Nie podano' }}
Trener: {{ $trainerName }}
Termin: {{ $whenLabel }}
@if($linkedCourse)
Uwaga: sprawa jest powiązana ze szkoleniem — datę w szkoleniu zmienia administrator.
@endif
@if(trim($note) !== '')

Notatka:
{{ $note }}
@endif

{{ $caseUrl }}
