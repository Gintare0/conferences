<div class="card mb-4">
    <div class="card-body">
        <h1 class="h3 card-title">
            {{ $conference['title'] }}
            @if ($isPast)
                <span class="badge bg-secondary align-middle">{{ __('messages.conference.past') }}</span>
            @else
                <span class="badge bg-success align-middle">{{ __('messages.conference.planned') }}</span>
            @endif
        </h1>
        <p class="card-text">{{ $conference['description'] }}</p>
        <dl class="row mb-0">
            <dt class="col-sm-3">{{ __('messages.conference.speakers') }}</dt>
            <dd class="col-sm-9">{{ $conference['speakers'] }}</dd>
            <dt class="col-sm-3">{{ __('messages.conference.date') }}</dt>
            <dd class="col-sm-9">{{ $conference['date'] }}</dd>
            <dt class="col-sm-3">{{ __('messages.conference.time') }}</dt>
            <dd class="col-sm-9">{{ $conference['time'] }}</dd>
            <dt class="col-sm-3">{{ __('messages.conference.address') }}</dt>
            <dd class="col-sm-9">{{ $conference['address'] }}</dd>
        </dl>
    </div>
</div>
