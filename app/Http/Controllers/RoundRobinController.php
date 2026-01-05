<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\Team;
use App\Models\Game;
use App\Models\Progress;
use Illuminate\Http\Request;

class RoundRobinController extends Controller
{
    public function generateBracket(Tournament $tournament)
    {
        $teams = $tournament->progress()->with('team')->get()->pluck('team');
        $this->generateRoundRobinBracket($tournament, $teams);
        return redirect()->route('tournaments.show', $tournament);
    }

    private function generateRoundRobinBracket(Tournament $tournament, $teams)
    {
        $numTeams = $teams->count();
        $numRounds = $numTeams % 2 == 0 ? $numTeams - 1 : $numTeams;
        $teamsArray = $teams->toArray();
    
        if ($numTeams % 2 != 0) {
            $teamsArray[] = null; // Add a "bye" team if odd number of teams
            $numTeams++;
        }
    
        for ($round = 1; $round <= $numRounds; $round++) {
            for ($i = 0; $i < $numTeams / 2; $i++) {
                $team1 = $teamsArray[$i];
                $team2 = $teamsArray[$numTeams - 1 - $i];
    
                if ($team1 !== null && $team2 !== null) {
                    Game::create([
                        'tournament_id' => $tournament->id,
                        'round' => $round,
                        'game_number' => $i + 1,
                        'team1_id' => $team1['id'],
                        'team2_id' => $team2['id'],
                    ]);
                }
            }
    
            // Rotate teams, keeping the first team fixed
            $lastTeam = array_pop($teamsArray);
            array_splice($teamsArray, 1, 0, [$lastTeam]);
        }
    }

    public function advanceWinner(Tournament $tournament, Game $game)
    {
        // In round-robin, we don't need to advance winners to next rounds
        // We just need to update the progress
        $this->updateProgress($tournament, $game);
    }

    private function updateProgress(Tournament $tournament, Game $game)
    {
        $winnerProgress = Progress::where('tournament_id', $tournament->id)
            ->where('team_id', $game->winner_id)
            ->first();
        $winnerPoints= $tournament->createdEvent->getEvent->category->winner;

        $winnerProgress->wins++;
        $winnerProgress->points += $winnerPoints;
        $winnerProgress->save();

        $loserTeamId = $game->team1_id == $game->winner_id ? $game->team2_id : $game->team1_id;
        $loserProgress = Progress::where('tournament_id', $tournament->id)
            ->where('team_id', $loserTeamId)
            ->first();

        $looserPoints= $tournament->createdEvent->getEvent->category->loser;
        $loserProgress->points += $looserPoints;
        $loserProgress->losses++; 
        $loserProgress->save();
    }
}