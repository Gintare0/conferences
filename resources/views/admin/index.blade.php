@extends('layouts.app')

@section('title', __('messages.roles.admin'))

@section('content')
    <div class="page-header">
        <h1>{{ __('messages.roles.admin') }}</h1>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card h-100 role-card">
                <div class="card-body d-flex flex-column">
                    <h2 class="h5 card-title">{{ __('messages.admin.manage_users') }}</h2>
                    <p class="card-text flex-grow-1">{{ __('messages.admin.manage_users_description') }}</p>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-primary">{{ __('messages.home.open') }}</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 role-card">
                <div class="card-body d-flex flex-column">
                    <h2 class="h5 card-title">{{ __('messages.admin.manage_conferences') }}</h2>
                    <p class="card-text flex-grow-1">{{ __('messages.admin.manage_conferences_description') }}</p>
                    <a href="{{ route('admin.conferences.index') }}" class="btn btn-primary">{{ __('messages.home.open') }}</a>
                </div>
            </div>
        </div>
    </div>
@endsection
