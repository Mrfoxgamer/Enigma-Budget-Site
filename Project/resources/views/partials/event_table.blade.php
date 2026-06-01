{{-- filepath: c:\Users\Jelle\Desktop\Enigma\Enigma-Budget-Site\Project\resources\views\partials\event_table.blade.php --}}
<div class="table-card">
    <table class="events-table">
        <thead>
            <tr>
                <th>Naam</th>
                <th>Locatie</th>
                <th>Datum</th>
                <th>Type's</th>
                <th>Winst/verlies</th>
                <th>Idee van</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($events as $event)
                <tr>
                    <td>{{ $event->name }}</td>
                    <td>{{ $event->location }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($event->event_date)->format('d-m-Y') }}</td>
                    <td>{{ $event->type }}</td>
                    <td class="{{ (float) $event->profit_loss >= 0 ? 'profit' : 'loss' }}">
                        € {{ number_format((float) $event->profit_loss, 2, ',', '.') }}
                    </td>
                    <td>{{ $event->idea_from }}</td>
                    <td>{{ $event->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Geen events gevonden.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $events->links() }}
    </div>
</div>