<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\Team;
use App\Models\Game;
use App\Models\Progress;
use Illuminate\Http\Request;

class SingleEliminationController extends Controller
{
    public function registerTeams(Request $request, Tournament $tournament)
    {
        $request->validate([
            'team_ids' => 'required|array|min:2',
            'team_ids.*' => 'exists:teams,id',
        ]);

        $teamIds = $request->input('team_ids');
        
        // Clear existing progress entries for this tournament
        $tournament->progress()->delete();

        // Create new progress entries for selected teams
        foreach ($teamIds as $teamId) {
            Progress::create([
                'tournament_id' => $tournament->id,
                'team_id' => $teamId,
                'wins' => 0,
                'losses' => 0,
            ]);
        }

        return redirect()->route('tournaments.show', $tournament)->with('success', 'Teams registered successfully.');
    }

    public function generateBracket(Tournament $tournament)
    {
        $teams = $tournament->progress()->with('team')->get()->pluck('team');
        $this->generateSingleEliminationBracket($tournament, $teams);
        return redirect()->route('tournaments.show', $tournament);
    }

    private function generateSingleEliminationBracket(Tournament $tournament, $teams)
    {
        $numTeams = $teams->count();
        $bracketSize = $this->getNextPowerOfTwo($numTeams);
        $numByes = $bracketSize - $numTeams;

        // Shuffle teams to randomize bracket positions
        $teams = $teams->shuffle();

        // Create the initial matchups
        $matchups = $this->createInitialMatchups($teams, $numByes);

        $round = 1;
        $gameNumber = 1;

        while (count($matchups) > 1 || count($matchups[0]) > 1) {
            $nextRoundMatchups = [];

            foreach ($matchups as $matchup) {
                if (count($matchup) == 1) {
                    // This is a bye; move the team directly to the next round
                    $nextRoundMatchups[] = $matchup;
                } else {
                    // Create a game for this matchup
                    $game = Game::create([
                        'tournament_id' => $tournament->id,
                        'round' => $round,
                        'game_number' => $gameNumber,
                        'team1_id' => $matchup[0]->id ?? null,
                        'team2_id' => $matchup[1]->id ?? null,
                        'status' => 'TBA', // Set the game status as TBA initially
                    ]);
                    $gameNumber++;

                    // Placeholder for the winner of this game in the next round
                    $nextRoundMatchups[] = [null];
                }
            }

            $round++;
            $matchups = $this->pairMatchups($nextRoundMatchups);
        }
    }


    private function createInitialMatchups($teams, $numByes)
    {
        $matchups = [];
        $teamIndex = 0;
    
        // Add byes first
        for ($i = 0; $i < $numByes; $i++) {
            $matchups[] = [$teams[$teamIndex]];
            $teamIndex++;
        }
    
        // Pair the remaining teams for matchups
        while ($teamIndex < count($teams) - 1) {
            $matchups[] = [$teams[$teamIndex], $teams[$teamIndex + 1]];
            $teamIndex += 2;
        }
    
        // Handle a single leftover team (odd number of teams)
        if ($teamIndex < count($teams)) {
            $matchups[] = [$teams[$teamIndex]];
        }
    
        return $matchups;
    }
    

    private function calculateByePositions($numByes, $numTeams)
    {
        $positions = [];
        $totalPositions = $numByes + $numTeams;

        for ($i = 0; $i < $numByes; $i++) {
            $position = 2 * $i * ($totalPositions / (2 * $numByes));
            $positions[] = floor($position);
        }

        return $positions;
    }

    private function pairMatchups($matchups)
    {
        $paired = [];
        for ($i = 0; $i < count($matchups); $i += 2) {
            if (isset($matchups[$i + 1])) {
                $paired[] = array_merge($matchups[$i], $matchups[$i + 1]);
            } else {
                $paired[] = $matchups[$i];
            }
        }
        return $paired;
    }
    
    private function getNextPowerOfTwo($n)
    {
        return pow(2, ceil(log($n, 2)));
    }

    public function advanceWinner(Tournament $tournament, Game $game)
    {
        $nextRound = $game->round + 1;

        // Find the next game where this winner competes
        $nextGame = Game::where('tournament_id', $tournament->id)
                        ->where('round', $nextRound)
                        ->where(function ($query) use ($game) {
                            $query->whereNull('team1_id')
                                  ->orWhereNull('team2_id');
                        })
                        ->orderBy('game_number')
                        ->first();

        // If a next game exists, assign the winner to the open slot
        if ($nextGame) {
            if (is_null($nextGame->team1_id)) {
                $nextGame->team1_id = $game->winner_id;
            } elseif (is_null($nextGame->team2_id)) {
                $nextGame->team2_id = $game->winner_id;
            }

            $nextGame->save();
        }

        // Update the progress for the teams (wins/losses)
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
        if ($loserTeamId) {
            $loserProgress = Progress::where('tournament_id', $tournament->id)
                ->where('team_id', $loserTeamId)
                ->first();
            
            $looserPoints= $tournament->createdEvent->getEvent->category->loser;
            $loserProgress->points += $looserPoints;
            $loserProgress->losses++;
            $loserProgress->save();
        }
    }
}
