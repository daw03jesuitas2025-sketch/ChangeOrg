@extends('layouts.public')

@section('content')

    <section class="py-5">
        <div class="container">
            <h1 class="fw-bold mb-4" style="color:#3b3642;">
                Todas las peticiones
            </h1>

            <div class="row g-4">
                @foreach($petitions as $petition)
                    <div class="col-md-4">
                        <div class="card-body d-flex flex-column">
                            <div class="position-relative">
                                <img src="{{ asset('petitions/' . $petition->file->name)}}"
                                     class="card-img-top"
                                     style="height:180px; object-fit:cover; border-radius:12px 12px 0 0;">
                            </div>
                            <!-- Título -->
                            <h5 class="fw-bold" style="color:#222;">
                                {{ $petition->title }}
                            </h5>

                            <!-- Destinatario -->
                            <p class="text-muted mb-1" style="font-size:0.9rem;">
                                <strong>Dirigido a:</strong> {{ $petition->destinatary }}
                            </p>

                            <!-- Descripción corta -->
                            <p class="mt-2" style="color:#555; font-size:0.92rem;">
                                {{ Str::limit($petition->description, 120) }}
                            </p>

                            <!-- Firmas -->
                            <div class="d-flex align-items-center mb-3" style="color:#1a73e8;">
                                <span style="font-size:1.2rem; margin-right:6px;">🖊️</span>
                                <span class="fw-semibold">{{ $petition->signeds }} firmas</span>
                            </div>

                            <!-- Estado -->
                            <span class="badge
                                @if($petition->status == 'accepted') bg-success
                                @else bg-warning text-dark @endif
                                mb-3"
                                  style="font-size:0.9rem;">
                                {{ ucfirst($petition->status) }}
                            </span>

                            <!-- Botón Ver -->
                            <a href="{{ route('petitions.show', $petition->id) }}"
                               class="btn btn-outline-secondary fw-semibold w-100 mt-auto"
                               style="border-radius:10px;">
                                Ver petición
                            </a>

                        </div>

                    </div>

                @endforeach


            </div>

        </div>
    </section>



@endsection
