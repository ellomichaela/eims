<?php   
namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\Game;
use App\Models\Progress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DoubleEliminationController extends Controller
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
        $numWinnerRounds = ceil(log($numTeams, 2));
    
        // Generate winners bracket
        for ($round = 1; $round <= $numWinnerRounds; $round++) {
            $gamesInRound = $numTeams / (2 ** $round);
            for ($game = 1; $game <= $gamesInRound; $game++) {
                if ($round === 1) {
                    $team1 = $teams->shift();
                    $team2 = $teams->shift();
                } else {
                    $team1 = null;
                    $team2 = null;
                }
    
                Game::create([
                    'tournament_id' => $tournament->id,
                    'round' => $round,
                    'game_number' => $game,
                    'team1_id' => $team1 ? $team1->id : null,
                    'team2_id' => $team2 ? $team2->id : null,
                    'bracket' => 'winners'
                ]);
            }
        }
    
        // Generate losers bracket
        $this->generateLosersBracket($tournament, $numTeams, $numWinnerRounds);
    
        // Finals (First Final game)
        Game::create([
            'tournament_id' => $tournament->id,
            'round' => 1,
            'game_number' => 1,
            'bracket' => 'final'
        ]);
    
        // // Deciding Game (True Final)
        // Game::create([
        //     'tournament_id' => $tournament->id,
        //     'round' => 2,
        //     'game_number' => 1,
        //     'bracket' => 'final'
        // ]);
    }

    private function generateLosersBracket(Tournament $tournament, $numTeams, $numWinnerRounds)
{
    $loserRounds = ($numWinnerRounds - 1) * 2;
    $currentGamesInRound = $numTeams / 4;

    if ($numTeams == 4) {
        // Special case for 4 teams
        // Round 1 in the losers bracket gets populated by the losers from the first round of the winners bracket
        for ($round = 1; $round <= 2; $round++) {
            $gamesInRound = $round == 1 ? 1 : 1; // Round 1: 1 game, Round 2: 1 game
            for ($game = 1; $game <= $gamesInRound; $game++) {
                Game::create([
                    'tournament_id' => $tournament->id,
                    'round' => $round,
                    'game_number' => $game,
                    'bracket' => 'losers'
                ]);
            }
        }

        // Ensure that the loser of Winners Round 2 Game 1 moves to Losers Round 2 Game 1
        $this->moveToLosersBracketRound2Game1($tournament);
        
    } else {
        // General case for 8 teams
        for ($round = 1; $round <= $loserRounds; $round++) {
            if ($numTeams == 8 && $round == 2) {
                $currentGamesInRound = 2;
            }

            for ($game = 1; $game <= $currentGamesInRound; $game++) {
                Game::create([
                    'tournament_id' => $tournament->id,
                    'round' => $round,
                    'game_number' => $game,
                    'bracket' => 'losers'
                ]);
            }

            // Update number of games for next round
            if ($round % 2 == 1) {
                $currentGamesInRound = $currentGamesInRound / 2;
            } elseif ($numTeams == 8 && $round == 2) {
                $currentGamesInRound = 1;
            }
        }
    }
}

private function moveLoserToLosersBracketRound2(Tournament $tournament, Game $game)
{
    // Identify which team lost
    $loserTeamId = $game->team1_id == $game->winner_id ? $game->team2_id : $game->team1_id;

    // Find the first available spot in Losers Bracket Round 2 Game 1
    $losersRound2Game1 = Game::where('tournament_id', $tournament->id)
        ->where('round', 2)
        ->where('game_number', 1)
        ->where('bracket', 'losers')
        ->first();

    if ($losersRound2Game1) {
        // Set the loser of Winners Bracket Round 2 to Losers Bracket Round 2 Game 1
        if (!$losersRound2Game1->team1_id) {
            $losersRound2Game1->team1_id = $loserTeamId;
        } elseif (!$losersRound2Game1->team2_id) {
            $losersRound2Game1->team2_id = $loserTeamId;
        }
        $losersRound2Game1->save();
    } else {
        // Handle error if game not found
        Log::error("Losers Bracket Round 2 Game 1 not found for tournament {$tournament->id}");
    }
}


private function moveToLosersBracketRound2Game1(Tournament $tournament)
{
    // Find the game corresponding to Winners Bracket Round 2 Game 1
    $winnersRound2Game1 = Game::where('tournament_id', $tournament->id)
        ->where('round', 2)
        ->where('game_number', 1)
        ->where('bracket', 'winners')
        ->first();

    // Check if we have a game for Round 2 Game 1 in the Winners Bracket
    if ($winnersRound2Game1) {
        Log::info("Winners Round 2 Game 1 found for tournament: " . $tournament->id);
        
        // Ensure the game has both teams and a winner
        if ($winnersRound2Game1->team1_id && $winnersRound2Game1->team2_id && $winnersRound2Game1->winner_id) {
            Log::info("Winner and teams are set. Proceeding to move loser to losers bracket.");
            
            // Identify the loser based on the winner
            $loserTeamId = $winnersRound2Game1->team1_id == $winnersRound2Game1->winner_id
                ? $winnersRound2Game1->team2_id
                : $winnersRound2Game1->team1_id;

            // Locate the Losers Bracket Round 2 Game 1
            $losersBracketRound2Game1 = Game::where('tournament_id', $tournament->id)
                ->where('round', 2)
                ->where('game_number', 1)
                ->where('bracket', 'losers')
                ->first();

            // Check if we have a Losers Bracket Round 2 Game 1
            if ($losersBracketRound2Game1) {
                Log::info("Losers Round 2 Game 1 found. Moving loser.");
                
                // Move the loser to the first available spot (team1 or team2)
                if (!$losersBracketRound2Game1->team1_id) {
                    $losersBracketRound2Game1->team1_id = $loserTeamId;
                } elseif (!$losersBracketRound2Game1->team2_id) {
                    $losersBracketRound2Game1->team2_id = $loserTeamId;
                }

                // Save the updated game
                $losersBracketRound2Game1->save();
                Log::info("Loser moved to Losers Round 2 Game 1.");
            } else {
                Log::error("Losers Round 2 Game 1 not found for tournament: " . $tournament->id);
            }
        } else {
            // Log error if the game doesn't have both teams or a winner
            Log::error("Winners Round 2 Game 1 doesn't have a winner or teams set for tournament: " . $tournament->id);
        }
    } else {
        // Log error if Winners Round 2 Game 1 is not found
        Log::error("Winners Round 2 Game 1 not found for tournament: " . $tournament->id);
    }
}


    

public function advanceWinner(Tournament $tournament, Game $game)
{
    // Handle winners bracket games
    if ($game->bracket === 'winners') {
        $this->advanceWinnerInWinnersBracket($tournament, $game);
        
        if ($game->round == 2 && $game->game_number == 1) {
            // Move the loser to Losers Bracket Round 2 Game 1
            $this->moveToLosersBracketRound2Game1($tournament);
        } elseif ($game->round < $tournament->games()->where('bracket', 'winners')->max('round')) {
            $this->moveLoserToLosersBracket($tournament, $game);
        }
        
        // Check if this is the final winners bracket game
        if ($game->round == $tournament->games()->where('bracket', 'winners')->max('round')) {
            $this->moveToFinals($tournament, $game);
        }
    } elseif ($game->bracket === 'losers') {
        $this->advanceWinnerInLosersBracket($tournament, $game);
    } elseif ($game->bracket === 'final') {
        if ($game->round === 1) {
            if ($game->winner_id === $game->team2_id) {
                // Loser's bracket winner won the first final, create/update true final
                $trueFinal = Game::updateOrCreate(
                    [
                        'tournament_id' => $tournament->id,
                        'bracket' => 'final',
                        'round' => 2,
                        'game_number' => 1
                    ],
                    [
                        'team1_id' => $game->team2_id, // Loser's bracket champion
                        'team2_id' => $game->team1_id, // Winner's bracket champion
                    ]
                );
                Log::info("True Final created/updated for tournament {$tournament->id}");
            } else {
                // Winner's bracket champion won, tournament is over
                Log::info("Tournament {$tournament->id} completed. Winner: {$game->winner_id}");
            }
        } elseif ($game->round === 2) {
            // This is the true final
            Log::info("True Final completed for tournament {$tournament->id}. Winner: {$game->winner_id}");
        }
    }
    
    $this->updateProgress($tournament, $game);
}





// Helper function to move winner of Round 2 Game 1 to the finals
private function moveToFinals(Tournament $tournament, Game $game)
{
    // Find the finals game (first round)
    $finalGame = Game::where('tournament_id', $tournament->id)
        ->where('bracket', 'final')
        ->where('round', 1)
        ->first();
    
    if ($finalGame) {
        $finalGame->team1_id = $game->winner_id;
        $finalGame->save();
    }
}


private function moveWinnerToFinals(Tournament $tournament, Game $game)
{
    // Find the finals game, Round 1
    $finalGame = Game::where('tournament_id', $tournament->id)
        ->where('bracket', 'final')
        ->where('round', 1)
        ->first();

    Log::info("Attempting to move winner to finals. Final Game found: " . ($finalGame ? 'Yes' : 'No'));

    if ($finalGame) {
        // Set the winner of Winners Bracket Round 2 Game 2 to Finals Round 1
        $finalGame->team1_id = $game->winner_id; // Move winner to finals
        $finalGame->save();

        Log::info("Winner moved to Finals: " . $game->winner_id);
    } else {
        // Handle error if finals game is not found
        Log::error("Finals game not found for tournament {$tournament->id}");
    }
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
        Log::info("Advancing winner of game {$game->id} to next round {$nextRound}, game {$nextGameNumber}");
        
        if (!$nextGame->team1_id) {
            $nextGame->team1_id = $game->winner_id;
        } else {
            $nextGame->team2_id = $game->winner_id;
        }
        $nextGame->save();
        
        Log::info("Winner {$game->winner_id} advanced to game {$nextGame->id}");
    } else {
        Log::error("No next game found for winner of game {$game->id} in round {$nextRound}, game {$nextGameNumber}");
    }
}///

    private function moveLoserToLosersBracket(Tournament $tournament, Game $game)
    {
        $loserTeamId = $game->team1_id == $game->winner_id ? $game->team2_id : $game->team1_id;
    
        if ($game->round === 1) {
            // First round losers go to the first round of the losers bracket
            $loserGame = Game::where('tournament_id', $tournament->id)
                ->where('round', 1)
                ->where('bracket', 'losers')
                ->orderBy('game_number')
                ->get();
    
            // Check the first game with an empty slot (team1 or team2)
            foreach ($loserGame as $game) {
                if (!$game->team1_id) {
                    $game->team1_id = $loserTeamId;
                    $game->save();
                    break;
                } elseif (!$game->team2_id) {
                    $game->team2_id = $loserTeamId;
                    $game->save();
                    break;
                }
            }
        } else {
            // For rounds beyond the first in the winners bracket
            $loserRound = ($game->round - 1) * 2; // Calculate corresponding losers round
            $loserGame = Game::where('tournament_id', $tournament->id)
                ->where('round', $loserRound)
                ->where('bracket', 'losers')
                ->whereNull('team2_id') // Target games with an empty team2 slot
                ->orderBy('game_number')
                ->first();
    
            if ($loserGame) {
                $loserGame->team2_id = $loserTeamId;
                $loserGame->save();
            }
        }
    }

    private function advanceWinnerInLosersBracket(Tournament $tournament, Game $game)
    {
        $nextRound = $game->round + 1;
        $nextGame = Game::where('tournament_id', $tournament->id)
            ->where('round', $nextRound)
            ->where('bracket', 'losers')
            ->where(function ($query) {
                $query->whereNull('team1_id')
                      ->orWhereNull('team2_id');
            })
            ->orderBy('game_number')
            ->first();
    
        if ($nextGame) {
            if (!$nextGame->team1_id) {
                $nextGame->team1_id = $game->winner_id;
            } else {
                $nextGame->team2_id = $game->winner_id;
            }
            $nextGame->save();
        } else {
            // If no next game in losers bracket, advance to finals
            $finalGame = Game::where('tournament_id', $tournament->id)
                ->where('bracket', 'final')
                ->where('round', 1)
                ->first();
    
            if ($finalGame) {
                $finalGame->team2_id = $game->winner_id;
                $finalGame->save();
            }
        }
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
