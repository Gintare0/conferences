@extends('layouts.app')

@section('title', __('messages.nav.home'))

@section('content')
    <div class="page-header">
        <h1>{{ __('messages.home.title') }}</h1>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <h2 class="h5 card-title">{{ __('messages.home.student') }}</h2>
            <p class="mb-1">
                <strong>{{ __('messages.home.name') }}:</strong>
                {{ config('student.first_name') }} {{ config('student.last_name') }}
            </p>
            <p class="mb-0">
                <strong>{{ __('messages.home.group') }}:</strong> {{ config('student.group') }}
            </p>
        </div>
    </div>

    <h2 class="h4 mb-3">{{ __('messages.home.choose_role') }}</h2>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 role-card">
                <div class="card-body d-flex flex-column">
                    <h3 class="h5 card-title">{{ __('messages.roles.client') }}</h3>
                    <p class="card-text flex-grow-1">{{ __('messages.home.client_description') }}</p>
                    <a href="{{ route('client.conferences.index') }}" class="btn btn-primary">{{ __('messages.home.open') }}</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 role-card">
                <div class="card-body d-flex flex-column">
                    <h3 class="h5 card-title">{{ __('messages.roles.employee') }}</h3>
                    <p class="card-text flex-grow-1">{{ __('messages.home.employee_description') }}</p>
                    <a href="{{ route('employee.conferences.index') }}" class="btn btn-primary">{{ __('messages.home.open') }}</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 role-card">
                <div class="card-body d-flex flex-column">
                    <h3 class="h5 card-title">{{ __('messages.roles.admin') }}</h3>
                    <p class="card-text flex-grow-1">{{ __('messages.home.admin_description') }}</p>
                    <a href="{{ route('admin.index') }}" class="btn btn-primary">{{ __('messages.home.open') }}</a>
                </div>
            </div>
        </div>
    </div>
@endsection
