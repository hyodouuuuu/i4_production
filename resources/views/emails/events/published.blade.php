<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Informasi Event I4Indonesia</title>
</head>
<body>
    <p>Halo {{ $recipientName }},</p>

    <p>Informasi event/webinar terbaru dari I4Indonesia:</p>

    <h1>{{ $event->title }}</h1>
    <p>{{ $event->description ? \Illuminate\Support\Str::limit($event->description, 500) : 'Informasi lebih lanjut tersedia pada halaman event.' }}</p>

    <ul>
        <li>Tanggal: {{ $event->event_date->locale('id')->isoFormat('D MMMM YYYY') }}</li>
        <li>Waktu:
            @if($event->start_time)
                {{ substr($event->start_time, 0, 5) }} WIB
                @if($event->end_time)
                    - {{ substr($event->end_time, 0, 5) }} WIB
                @endif
            @else
                Akan diinformasikan
            @endif
        </li>
        <li>Lokasi: {{ ucfirst($event->location_type) }}</li>
        @if($event->location_link)
            <li>Link atau alamat kegiatan: {{ $event->location_link }}</li>
        @endif
        @if($event->speaker_name)
            <li>Narasumber: {{ $event->speaker_name }}
                @if($event->speaker_title)
                    ({{ $event->speaker_title }})
                @endif
                @if($event->speaker_institution)
                    - {{ $event->speaker_institution }}
                @endif
            </li>
        @endif
    </ul>

    <p>Detail event: <a href="{{ route('events.show', $event->slug) }}">{{ route('events.show', $event->slug) }}</a></p>

    <p>Salam,<br>Tim I4Indonesia</p>
</body>
</html>
