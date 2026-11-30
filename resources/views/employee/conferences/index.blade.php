@extends('layouts.app')

@section('title', __('messages.employee.conferences_title'))

@section('content')
    <div class="page-header">
        <p class="text-muted mb-1">{{ __('messages.roles.employee') }}</p>
        <h1>{{ __('messages.employee.conferences_title') }}</h1>
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle bg-white">
            <thead>
            <tr>
                <th>{{ __('messages.conference.title') }}</th>
                <th>{{ __('messages.conference.date') }}</th>
                <th>{{ __('messages.conference.time') }}</th>
                <th>{{ __('messages.conference.address') }}</th>
                <th>{{ __('messages.conference.status') }}</th>
                <th class="text-end">{{ __('messages.actions.actions') }}</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($conferences as $conference)
                <tr>
                    <td>{{ $conference['title'] }}</td>
                    <td>{{ $conference['date'] }}</td>
                    <td>{{ $conference['time'] }}</td>
                    <td>{{ $conference['address'] }}</td>
                    <td>
                        @if ($conference['is_past'])
                            <span class="badge bg-secondary">{{ __('messages.conference.past') }}</span>
                        @else
                            <span class="badge bg-success">{{ __('messages.conference.planned') }}</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('employee.conferences.show', $conference['id']) }}"
                           class="btn btn-sm btn-outline-primary">{{ __('messages.actions.view') }}</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
