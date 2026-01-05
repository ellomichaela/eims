<div class="game-card">
    <h5>Game {{ $game->game_number }} ({{ ucfirst($game->bracket) }} Bracket)</h5>
    <p>
        {{ $game->team1->name ?? 'TBD' }} vs {{ $game->team2->name ?? 'TBD' }}
    </p>
    @if ($game->scheduled_at)
        <p>Scheduled: {{ $game->scheduled_at->format('Y-m-d H:i') }}</p>
    @endif
    @if ($game->winner_id)
        <p>Score: {{ $game->team1_score }} - {{ $game->team2_score }}</p>
        <p>Winner: {{ $game->winner->name }}</p>
    @elseif ($game->team1_id && $game->team2_id)
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#scoreModal{{ $game->id }}">
            Enter Score
        </button>
        <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#scheduleModal{{ $game->id }}">
            Schedule Game
        </button>
    @endif
</div>

<!-- Score Modal -->
<div class="modal fade" id="scoreModal{{ $game->id }}" tabindex="-1" aria-labelledby="scoreModalLabel{{ $game->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="scoreModalLabel{{ $game->id }}">Enter Score for Game {{ $game->game_number }} ({{ ucfirst($game->bracket) }} Bracket)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('tournaments.updateGame', $tournament) }}" method="POST">
                @csrf 
                <div class="modal-body">
                    <input type="hidden" name="game_id" value="{{ $game->id }}">
                    <div class="mb-3">
                        <label for="team1_score{{ $game->id }}" class="form-label">{{ $game->team1->name ?? 'TBD' }} Score</label>
                        <input type="number" class="form-control" id="team1_score{{ $game->id }}" name="team1_score" required min="0">
                    </div>
                    <div class="mb-3">
                        <label for="team2_score{{ $game->id }}" class="form-label">{{ $game->team2->name ?? 'TBD'}} Score</label>
                        <input type="number" class="form-control" id="team2_score{{ $game->id }}" name="team2_score" required min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Score</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Schedule Modal -->
<div class="modal fade" id="scheduleModal{{ $game->id }}" tabindex="-1" aria-labelledby="scheduleModalLabel{{ $game->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="scheduleModalLabel{{ $game->id }}">Schedule Game {{ $game->game_number }} ({{ ucfirst($game->bracket) }} Bracket)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('tournaments.scheduleGame', $tournament) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="game_id" value="{{ $game->id }}">
                    <div class="mb-3">
                        <label for="scheduled_at{{ $game->id }}" class="form-label">Date and Time</label>
                        <input type="datetime-local" class="form-control" id="scheduled_at{{ $game->id }}" name="scheduled_at" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Schedule</button>
                </div>
            </form>
        </div>
    </div>
</div>