<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Photo;
use App\Models\Vote;

class VoteController extends Controller
{
    public function vote(Request $request)
    {
        $request->validate([
            'winner_id' => 'required|exists:photos,id',
            'photo1' => 'required|exists:photos,id',
            'photo2' => 'required|exists:photos,id',
        ]);

        $photo1 = Photo::findOrFail($request->photo1);
        $photo2 = Photo::findOrFail($request->photo2);
        $winner = Photo::findOrFail($request->winner_id);

        // éviter double vote
        $exists = Vote::where('user_id', auth()->id())
            ->where('photo1_id', min($photo1->id, $photo2->id))
            ->where('photo2_id', max($photo1->id, $photo2->id))
            ->exists();

        if ($exists) {
            return back()->with('error', 'Tu as déjà voté pour cette paire.');
        }

        // ordre stable
        $p1 = $photo1;
        $p2 = $photo2;

        // déterminer perdant
        $loser = ($winner->id === $p1->id) ? $p2 : $p1;

        // 🔥 CALCUL ELO
        $K = 32;

        $expectedWinner = 1 / (1 + pow(10, ($loser->score - $winner->score) / 400));
        $expectedLoser = 1 - $expectedWinner;

        $winner->score = round($winner->score + $K * (1 - $expectedWinner));
        $loser->score = round($loser->score + $K * (0 - $expectedLoser));

        $winner->votes_won += 1;
        $loser->votes_lost += 1;

        $winner->save();
        $loser->save();

        // enregistrer vote
        Vote::create([
            'user_id' => auth()->id(),
            'photo1_id' => min($p1->id, $p2->id),
            'photo2_id' => max($p1->id, $p2->id),
            'winner_id' => $winner->id,
        ]);

        return redirect()->route('home')
            ->with('success', 'Vote enregistré 👍');
    }

    /**
     *  SYSTÈME ELO (ranking intelligent)
     */
    private function updateElo($winner, $loser)
    {
        $K = 32;

        $expectedWinner = 1 / (1 + pow(10, ($loser->score - $winner->score) / 400));
        $expectedLoser = 1 - $expectedWinner;

        $winner->score = $winner->score + $K * (1 - $expectedWinner);
        $loser->score  = $loser->score + $K * (0 - $expectedLoser);

        $winner->save();
        $loser->save();
    }
    public function passer(Request $request)
    {
        // 🔥 (optionnel) récupérer utilisateur
        $user = auth()->user();

        // 📊 si tu veux suivre les skips plus tard
        // exemple : incrémenter les vues des photos montrées
        if ($request->has('photo1') && $request->has('photo2')) {

            Photo::whereIn('id', [$request->photo1, $request->photo2])
                ->increment('views');
        }

        return redirect()->route('home')
            ->with('info', 'Tu as passé ce duel.');
    }
}