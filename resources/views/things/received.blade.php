@extends('layouts.app')

@section('title', 'Вещи, которые мне передали')

@section('content')
    <div class="container py-5">
        <div class="glass-card mb-4">
            <h1 class="mb-0 text-white-shadow">
                <i class="bi bi-gift me-2"></i>Вещи, которые мне передали
            </h1>
        </div>

        @if($received->isEmpty())
            <div class="glass-card text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: rgba(255,255,255,0.7);"></i>
                <h4 class="text-white-shadow mt-3">Вам пока ничего не передали</h4>
                <p class="text-white-shadow mt-2" style="opacity: 0.8;">Когда вам передадут вещи, они появятся здесь</p>
            </div>
        @else
            <div class="row">
                @foreach($received as $thing)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card-modern h-100">
                            <div class="card-body d-flex flex-column p-4">
                                <h5 class="card-title text-white-shadow mb-3" style="font-size: 1.5rem; font-weight: 700;">
                                    {{ $thing->name }}
                                </h5>
                                <p class="card-text text-white-shadow flex-grow-1" style="opacity: 0.85;">
                                    {{ Str::limit($thing->description ?? 'Без описания', 100) }}
                                </p>

                                <p class="text-white-shadow mb-2" style="opacity: 0.9;">
                                    <i class="bi bi-person me-1"></i>От: <strong>{{ $thing->master->name }}</strong>
                                </p>
                                <p class="text-white-shadow mb-3" style="opacity: 0.9;">
                                    <i class="bi bi-123 me-1"></i>Количество: <strong>{{ $thing->pivot->amount }}</strong> шт.
                                </p>

                                @if($thing->wrnt)
                                    <p class="text-white-shadow small mb-3" style="opacity: 0.8;">
                                        <i class="bi bi-calendar-check me-1"></i>Гарантия до: {{ $thing->wrnt->format('d.m.Y') }}
                                    </p>
                                @endif

                                <form action="{{ route('received.return', $thing) }}" method="POST" class="mt-auto">
                                    @csrf
                                    @method('POST')
                                    <button type="submit" class="btn btn-warning-modern btn-modern w-100" onclick="return confirm('Вернуть вещь {{ $thing->name }}?')">
                                        <i class="bi bi-arrow-return-left me-2"></i>Вернуть
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="text-center mt-4">
            <a href="{{ route('things.index') }}" class="btn btn-secondary-modern btn-modern">
                <i class="bi bi-arrow-left me-2"></i>Назад к моим вещам
            </a>
        </div>
    </div>
@endsection
