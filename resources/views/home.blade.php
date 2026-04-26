@extends('layouts.app')

@section('content')

<style>
body {
    background: #f5f7fb;
}

.vote-card {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    transition: 0.3s;
    cursor: pointer;
}

.vote-card:hover {
    transform: scale(1.03);
}

.vote-img {
    height: 260px;
    width: 100%;
    object-fit: cover;
    transition: 0.3s;
}

@media (max-width: 768px) {
    .vote-img {
        height: 200px;
    }
}

.vote-card:hover {
    transform: scale(1.02);
}

.vote-card:hover .vote-img {
    transform: scale(1.05);
}

.title {
    font-weight: bold;
    font-size: 26px;
    margin-bottom: 20px;
    color: #111;
}
</style>

<div class="container py-5 text-center">

    <div class="title">
        <i class="bi bi-trophy-fill text-warning me-2"></i>
        Choisis la plus belle photo
    </div>

    {{-- INFO --}}
    @if(session('already_voted'))
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle-fill me-2"></i>
            {{ session('already_voted') }}
        </div>
    @endif

    {{-- ERROR --}}
    @if(session('error'))
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- UPLOAD --}}
    @if($mustUpload)

        <div class="card p-4 shadow-sm mx-auto" style="max-width:500px; border-radius:20px;">
            <h5 class="mb-3">
                <i class="bi bi-cloud-upload-fill me-2"></i>
                Ajoute ta photo
            </h5>

            <form action="{{ route('upload') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <input type="file" name="image" class="form-control mb-3" required>

                <button class="btn btn-primary w-100">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Ajouter une photo
                </button>
            </form>
        </div>

    @else

        {{-- 🚀 BLOC FIN DE VOTES --}}
        @if($noMoreVotes ?? false)

            <div class="alert alert-success text-center mt-4">
                <i class="bi bi-check-circle-fill me-2"></i>
                Bravo 🎉 tu as terminé tous les votes disponibles !
            </div>

        @else

            @if(isset($photos[0]) && isset($photos[1]))

            <div class="row justify-content-center g-4">

                @foreach($photos as $photo)

                <div class="col-md-5">

                    <form action="{{ route('vote') }}" method="POST">
                        @csrf

                        <input type="hidden" name="photo1" value="{{ $photos[0]->id }}">
                        <input type="hidden" name="photo2" value="{{ $photos[1]->id }}">
                        <input type="hidden" name="winner_id" value="{{ $photo->id }}">

                        <div class="vote-card">

                            <img src="{{ asset('storage/'.$photo->image) }}"
                                 class="vote-img">

                            <div class="p-3 bg-white">

                                {{-- VOTE --}}
                                <button class="btn btn-success w-100 mb-2">
                                    <i class="bi bi-hand-thumbs-up-fill me-2"></i>
                                    Choisir cette photo
                                </button>

                                {{-- PASSER --}}
                                <button formaction="{{ route('passer') }}"
                                        formmethod="POST"
                                        class="btn btn-outline-secondary w-100">

                                    <i class="bi bi-skip-forward-fill me-2"></i>
                                    Passer

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

                @endforeach

            </div>

            @else
                <div class="alert alert-warning mt-4">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    Pas assez de photos pour voter
                </div>
            @endif

        @endif

    @endif

</div>

@endsection