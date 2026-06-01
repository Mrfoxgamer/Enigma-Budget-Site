{{-- filepath: c:\Users\Jelle\Desktop\Enigma\Enigma-Budget-Site\Project\resources\views\partials\draft_table.blade.php --}}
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
            @forelse ($drafts as $draft)
                <tr>
                    <td>{{ $draft->name }}</td>
                    <td>{{ $draft->location }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($draft->event_date)->format('d-m-Y') }}</td>
                    <td>{{ $draft->type }}</td>
                    <td class="{{ (float) $draft->profit_loss >= 0 ? 'profit' : 'loss' }}">
                        € {{ number_format((float) $draft->profit_loss, 2, ',', '.') }}
                    </td>
                    <td>{{ $draft->idea_from }}</td>
                    <td>{{ $draft->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Geen drafts gevonden.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $drafts->links() }}
    </div>
</div>