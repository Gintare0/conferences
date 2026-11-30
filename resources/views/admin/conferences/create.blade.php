@extends('layouts.app')

@section('title', __('messages.conferences.create_title'))

@section('content')
    <div class="page-header">
        <h1>{{ __('messages.conferences.create_title') }}</h1>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.conferences.store') }}">
                @csrf

                @include('admin.conferences.form', ['conference' => null])

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">{{ __('messages.actions.save') }}</button>
                    <a href="{{ route('admin.conferences.index') }}" class="btn btn-outline-secondary">{{ __('messages.actions.back') }}</a>
                </div>
            </form>
        </div>
    </div>
@endsection
