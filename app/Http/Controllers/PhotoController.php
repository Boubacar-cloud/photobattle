<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\Vote;
use Illuminate\Http\Request;

class PhotoController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $myPhoto = Photo::where('user_id', $user->id)->first();

        if (!$myPhoto) {
            return view('home', [
                'photos' => collect(),
                'mustUpload' => true,
                'noMoreVotes' => false
            ]);
        }

        $photos = Photo::where('user_id', '!=', $user->id)->get();

        if ($photos->count() < 2) {
            return view('home', [
                'photos' => collect(),
                'mustUpload' => false,
                'noMoreVotes' => true
            ]);
        }

        $pairs = [];

        for ($i = 0; $i < $photos->count(); $i++) {
            for ($j = $i + 1; $j < $photos->count(); $j++) {

                $p1 = $photos[$i]->id;
                $p2 = $photos[$j]->id;

                $a = min($p1, $p2);
                $b = max($p1, $p2);

                $alreadyVoted = Vote::where('user_id', $user->id)
                    ->where('photo1_id', $a)
                    ->where('photo2_id', $b)
                    ->exists();

                if (!$alreadyVoted) {
                    $pairs[] = [$photos[$i], $photos[$j]];
                }
            }
        }

        if (count($pairs) === 0) {
            return view('home', [
                'photos' => collect(),
                'mustUpload' => false,
                'noMoreVotes' => true
            ]);
        }

        $pair = collect($pairs[array_rand($pairs)]);

        return view('home', [
            'photos' => $pair,
            'mustUpload' => false,
            'noMoreVotes' => false
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:2048'
        ]);

        if (Photo::where('user_id', auth()->id())->exists()) {
            return back()->with('error', 'Tu as déjà ajouté une photo.');
        }

        $path = $request->file('image')->store('photos', 'public');

        Photo::create([
            'user_id' => auth()->id(),
            'image' => $path,
            'score' => 1200,
            'votes_won' => 0,
            'votes_lost' => 0
        ]);

        return redirect()->route('home')
            ->with('success', 'Photo ajoutée avec succès.');
    }

    public function stats()
    {
        $user = auth()->user();

        $photo = Photo::where('user_id', $user->id)->first();

        if (!$photo) {
            return view('stats', [
                'photo' => null,
                'wins' => 0,
                'losses' => 0,
                'score' => 0,
                'rank' => null,
                'totalVotes' => 0,
                'winRate' => 0
            ]);
        }

        $wins = $photo->votes_won ?? 0;
        $losses = $photo->votes_lost ?? 0;
        $score = $photo->score ?? 1200;

        $totalVotes = $wins + $losses;

        $winRate = $totalVotes > 0
            ? round(($wins / $totalVotes) * 100, 1)
            : 0;

        $rank = Photo::where('score', '>', $score)->count() + 1;

        return view('stats', compact(
            'photo',
            'wins',
            'losses',
            'score',
            'rank',
            'totalVotes',
            'winRate'
        ));
    }
}