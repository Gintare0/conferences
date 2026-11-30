@extends('layouts.app')

@section('title', __('messages.client.conferences_title'))

@section('content')
    <div class="page-header">
        <p class="text-muted mb-1">{{ __('messages.roles.client') }}</p>
        <h1>{{ __('messages.client.conferences_title') }}</h1>
    </div>

    @if (empty($conferences))
        <p>{{ __('messages.client.no_conferences') }}</p>
    @else
        <div class="row g-4">
            @foreach ($conferences as $conference)
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column">
                            <h2 class="h5 card-title">{{ $conference['title'] }}</h2>
                            <p class="card-text text-muted mb-2">
                                {{ $conference['date'] }}, {{ $conference['time'] }} &middot; {{ $conference['address'] }}
                            </p>
                            <p class="card-text flex-grow-1">{{ $conference['description'] }}</p>
                            <div class="d-flex gap-2">
                                <a href="{{ route('client.conferences.show', $conference['id']) }}"
                                   class="btn btn-outline-primary">{{ __('messages.actions.view') }}</a>
                                <form method="POST" action="{{ route('client.conferences.register', $conference['id']) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-primary">{{ __('messages.actions.register') }}</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
