@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="text-center mb-4">📊 Mon Tableau de bord</h2>

    @if(!$photo)

        <div class="alert alert-warning text-center">
            Tu n’as pas encore ajouté de photo 📸
        </div>

    @else

    <!-- PROFIL -->
    <div class="card p-3 mb-4 text-center">

        <img src="{{ asset('storage/'.$photo->image) }}"
             class="rounded-circle mx-auto mb-3"
             style="width:120px;height:120px;object-fit:cover;">

        <h4>👤 Mon Profil</h4>

        <p>🏆 Classement : <strong>#{{ $rank }}</strong></p>

        <p>📊 Score : <strong>{{ round($score) }}</strong></p>

    </div>

    <!-- STATS -->
    <div class="row text-center">

        <div class="col-md-3">
            <div class="card p-3 shadow-sm">
                <h5>🏆 Victoires</h5>
                <h3>{{ $wins }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 shadow-sm">
                <h5>💀 Défaites</h5>
                <h3>{{ $losses }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 shadow-sm">
                <h5>⚔️ Total votes</h5>
                <h3>{{ $totalVotes }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 shadow-sm">
                <h5>📈 Taux victoire</h5>
                <h3>{{ $winRate }}%</h3>
            </div>
        </div>

    </div>

    @endif

</div>

@endsection