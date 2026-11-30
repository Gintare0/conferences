@extends('layouts.app')

@section('title', $conference['title'])

@section('content')
    @include('partials.conference-details')

    <div class="d-flex gap-2">
        <a href="{{ route('client.conferences.index') }}" class="btn btn-outline-secondary">{{ __('messages.actions.back') }}</a>
        @unless ($isPast)
            <form method="POST" action="{{ route('client.conferences.register', $conference['id']) }}">
                @csrf
                <button type="submit" class="btn btn-primary">{{ __('messages.actions.register') }}</button>
            </form>
        @endunless
    </div>
@endsection
