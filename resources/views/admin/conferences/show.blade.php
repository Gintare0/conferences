@extends('layouts.app')

@section('title', $conference['title'])

@section('content')
    @include('partials.conference-details')

    <div class="d-flex gap-2">
        <a href="{{ route('admin.conferences.index') }}" class="btn btn-outline-secondary">{{ __('messages.actions.back') }}</a>
        <a href="{{ route('admin.conferences.edit', $conference['id']) }}" class="btn btn-primary">{{ __('messages.actions.edit') }}</a>
    </div>
@endsection
