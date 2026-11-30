@extends('layouts.app')

@section('title', __('messages.conferences.title'))

@section('content')
    <div class="page-header d-flex justify-content-between align-items-end">
        <div>
            <p class="text-muted mb-1">{{ __('messages.roles.admin') }}</p>
            <h1 class="mb-0">{{ __('messages.conferences.title') }}</h1>
        </div>
        <a href="{{ route('admin.conferences.create') }}" class="btn btn-success">{{ __('messages.actions.create') }}</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle bg-white">
            <thead>
            <tr>
                <th>{{ __('messages.conference.title') }}</th>
                <th>{{ __('messages.conference.date') }}</th>
                <th>{{ __('messages.conference.time') }}</th>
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
                    <td>
                        @if ($conference['is_past'])
                            <span class="badge bg-secondary">{{ __('messages.conference.past') }}</span>
                        @else
                            <span class="badge bg-success">{{ __('messages.conference.planned') }}</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-2">
                            <a href="{{ route('admin.conferences.show', $conference['id']) }}"
                               class="btn btn-sm btn-outline-primary">{{ __('messages.actions.view') }}</a>
                            <a href="{{ route('admin.conferences.edit', $conference['id']) }}"
                               class="btn btn-sm btn-outline-secondary">{{ __('messages.actions.edit') }}</a>
                            <form method="POST" action="{{ route('admin.conferences.destroy', $conference['id']) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                        @if ($conference['is_past']) disabled title="{{ __('messages.conferences.delete_disabled_hint') }}" @endif>
                                    {{ __('messages.actions.delete') }}
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <a href="{{ route('admin.index') }}" class="btn btn-outline-secondary">{{ __('messages.actions.back') }}</a>
@endsection
