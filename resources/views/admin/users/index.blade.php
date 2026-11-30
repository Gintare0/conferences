@extends('layouts.app')

@section('title', __('messages.users.title'))

@section('content')
    <div class="page-header">
        <p class="text-muted mb-1">{{ __('messages.roles.admin') }}</p>
        <h1>{{ __('messages.users.title') }}</h1>
    </div>

    <table class="table table-striped align-middle bg-white">
        <thead>
        <tr>
            <th>{{ __('messages.users.first_name') }}</th>
            <th>{{ __('messages.users.last_name') }}</th>
            <th>{{ __('messages.users.email') }}</th>
            <th class="text-end">{{ __('messages.actions.actions') }}</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($users as $user)
            <tr>
                <td>{{ $user['first_name'] }}</td>
                <td>{{ $user['last_name'] }}</td>
                <td>{{ $user['email'] }}</td>
                <td class="text-end">
                    <a href="{{ route('admin.users.edit', $user['id']) }}"
                       class="btn btn-sm btn-outline-primary">{{ __('messages.actions.edit') }}</a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <a href="{{ route('admin.index') }}" class="btn btn-outline-secondary">{{ __('messages.actions.back') }}</a>
@endsection
