<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\Team;
use App\Models\Game;
use App\Models\Progress;
use Illuminate\Http\Request;

class DoubleEliminationController11 extends Controller
{
    public function generateBracket(Tournament $tournament)
    {
        $teams = $tournament->progress()->with('team')->get()->pluck('team');
        $this->generateDoubleEliminationBracket($tournament, $teams);
        return redirect()->route('tournaments.show', $tournament);
    }

    private function generateDoubleEliminationBracket(Tournament $tournament, $teams)
    {
        $numTeams = $teams->count();
        
        if ($numTeams == 6) {
            $this->generateSixTeamBracket($tournament, $teams);
        } 
        
        // Generate final
        Game::create([
            'tournament_id' => $tournament->id,
            'round' => 1,
            'game_number' => 1,
            'bracket' => 'final'
        ]);
    }

    private function generateSixTeamBracket(Tournament $tournament, $teams)
    {
        // Winners Bracket
        // Round 1
        for ($game = 1; $game <= 2; $game++) {
            Game::create([
                'tournament_id' => $tournament->id,
                'round' => 1,
                'game_number' => $game,
                'team1_id' => $teams->shift()->id,
                'team2_id' => $teams->shift()->id,
                'bracket' => 'winners'
            ]);
        }

        // Round 2 (with bye teams)
        for ($game = 1; $game <= 2; $game++) {
            Game::create([
                'tournament_id' => $tournament->id,
                'round' => 2,
                'game_number' => $game,
                'team1_id' => $teams->shift()->id, // Bye team
                'team2_id' => null, // TBA (will be filled with winner from Round 1)
                'bracket' => 'winners'
            ]);
        }

        // Round 3 (finals of winners bracket)
        Game::create([
            'tournament_id' => $tournament->id,
            'round' => 3,
            'game_number' => 1,
            'team1_id' => null, // TBA
            'team2_id' => null, // TBA
            'bracket' => 'winners'
        ]);

        // Losers Bracket
        // Round 1
        for ($game = 1; $game <= 2; $game++) {
            Game::create([
                'tournament_id' => $tournament->id,
                'round' => 1,
                'game_number' => $game,
                'team1_id' => null, // Loser from Winners R1
                'team2_id' => null, // Loser from Winners R2
                'bracket' => 'losers'
            ]);
        }

        // Round 2
        Game::create([
            'tournament_id' => $tournament->id,
            'round' => 2,
            'game_number' => 1,
            'team1_id' => null, // Winner of Losers R1G1
            'team2_id' => null, // Winner of Losers R1G2
            'bracket' => 'losers'
        ]);

        // Round 3
        Game::create([
            'tournament_id' => $tournament->id,
            'round' => 3,
            'game_number' => 1,
            'team1_id' => null, // Winner of Losers R2G1
            'team2_id' => null, // Loser of Winners R3G1
            'bracket' => 'losers'
        ]);
    }

    public function advanceWinner(Tournament $tournament, Game $game)
    {
        if ($game->bracket === 'winners') {
            $this->advanceWinnerInWinnersBracket($tournament, $game);
            $this->moveLoserToLosersBracket($tournament, $game);
        } elseif ($game->bracket === 'losers') {
            $this->advanceWinnerInLosersBracket($tournament, $game);
        } elseif ($game->bracket === 'final') {
            $this->handleFinalGame($tournament, $game);
        }

        $this->updateProgress($tournament, $game);
    }

    private function advanceWinnerInWinnersBracket(Tournament $tournament, Game $game)
    {
        $nextRound = $game->round + 1;
        $nextGameNumber = ceil($game->game_number / 2);

        $nextGame = Game::where('tournament_id', $tournament->id)
            ->where('round', $nextRound)
            ->where('game_number', $nextGameNumber)
            ->where('bracket', 'winners')
            ->first();

        if ($nextGame) {
            if ($game->round == 1) {
                $nextGame = Game::where('tournament_id', $tournament->id)
                    ->where('round', $nextRound)
                    ->where('game_number', $game->game_number)
                    ->where('bracket', 'winners')
                    ->first();
            }

            if (!$nextGame->team1_id) {
                $nextGame->team1_id = $game->winner_id;
            } else {
                $nextGame->team2_id = $game->winner_id;
            }
            $nextGame->save();
        }

        $maxWinnersRound = Game::where('tournament_id', $tournament->id)
            ->where('bracket', 'winners')
            ->max('round');

        if ($game->round == $maxWinnersRound) {
            $finalGame = Game::where('tournament_id', $tournament->id)
                ->where('bracket', 'final')
                ->where('round', 1)
                ->first();

            $finalGame->team1_id = $game->winner_id;
            $finalGame->save();
        }
    }

    private function moveLoserToLosersBracket(Tournament $tournament, Game $game)
    {
        $loserTeamId = $game->team1_id == $game->winner_id ? $game->team2_id : $game->team1_id;
    
        if ($game->round <= 2) {
            $loserGame = Game::where('tournament_id', $tournament->id)
                ->where('round', 1)
                ->where('bracket', 'losers')
                ->whereNull('team2_id')
                ->orderBy('game_number')
                ->first();
    
            if ($loserGame) {
                if (!$loserGame->team1_id) {
                    $loserGame->team1_id = $loserTeamId;
                } else {
                    $loserGame->team2_id = $loserTeamId;
                }
                $loserGame->save();
            }
        } else {
            $loserGame = Game::where('tournament_id', $tournament->id)
                ->where('round', 3)
                ->where('bracket', 'losers')
                ->first();
    
            $loserGame->team2_id = $loserTeamId;
            $loserGame->save();
        }
    }

    private function advanceWinnerInLosersBracket(Tournament $tournament, Game $game)
    {
        if ($game->round === 1) {
            // For round 1 in losers bracket, we need to ensure both winners go to round 2
            $nextGame = Game::where('tournament_id', $tournament->id)
                ->where('round', 2)
                ->where('bracket', 'losers')
                ->first();

            if (!$nextGame->team1_id) {
                $nextGame->team1_id = $game->winner_id;
            } else {
                $nextGame->team2_id = $game->winner_id;
            }
            $nextGame->save();
        } else {
            $nextRound = $game->round + 1;
            $nextGame = Game::where('tournament_id', $tournament->id)
                ->where('round', $nextRound)
                ->where('bracket', 'losers')
                ->whereNull('team1_id')
                ->first();

            if ($nextGame) {
                $nextGame->team1_id = $game->winner_id;
                $nextGame->save();
            } else {
                // If no next game in losers bracket, advance to finals
                $finalGame = Game::where('tournament_id', $tournament->id)
                    ->where('bracket', 'final')
                    ->where('round', 1)
                    ->first();

                $finalGame->team2_id = $game->winner_id;
                $finalGame->save();
            }
        }
    }

    private function handleFinalGame(Tournament $tournament, Game $game)
    {
        // The tournament ends after this game, no need for additional logic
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
        // $loserProgress->losses++;
        // $loserProgress->save();
    }
}

