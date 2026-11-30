@extends('layouts.app')

@section('title', $conference['title'])

@section('content')
    @include('partials.conference-details')

    <h2 class="h4 mb-3">{{ __('messages.employee.registered_clients') }}</h2>

    @if (empty($clients))
        <p>{{ __('messages.employee.no_registrations') }}</p>
    @else
        <table class="table table-striped bg-white">
            <thead>
            <tr>
                <th>{{ __('messages.users.first_name') }}</th>
                <th>{{ __('messages.users.last_name') }}</th>
                <th>{{ __('messages.users.email') }}</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($clients as $client)
                <tr>
                    <td>{{ $client['first_name'] }}</td>
                    <td>{{ $client['last_name'] }}</td>
                    <td>{{ $client['email'] }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('employee.conferences.index') }}" class="btn btn-outline-secondary">{{ __('messages.actions.back') }}</a>
@endsection
