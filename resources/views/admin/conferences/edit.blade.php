@extends('layouts.app')

@section('title', __('messages.conferences.edit_title'))

@section('content')
    <div class="page-header">
        <h1>{{ __('messages.conferences.edit_title') }}</h1>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.conferences.update', $conference['id']) }}">
                @csrf
                @method('PUT')

                @include('admin.conferences.form', ['conference' => $conference])

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">{{ __('messages.actions.save') }}</button>
                    <a href="{{ route('admin.conferences.index') }}" class="btn btn-outline-secondary">{{ __('messages.actions.back') }}</a>
                </div>
            </form>
        </div>
    </div>
@endsection
