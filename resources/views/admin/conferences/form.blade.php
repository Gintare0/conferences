{{-- Shared fields for the create and edit forms. $conference is null on the create page. --}}
<div class="mb-3">
    <label for="title" class="form-label">{{ __('messages.conference.title') }}</label>
    <input type="text" id="title" name="title"
           class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $conference['title'] ?? '') }}">
    @error('title')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">{{ __('messages.conference.description') }}</label>
    <textarea id="description" name="description" rows="4"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $conference['description'] ?? '') }}</textarea>
    @error('description')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="speakers" class="form-label">{{ __('messages.conference.speakers') }}</label>
    <input type="text" id="speakers" name="speakers"
           class="form-control @error('speakers') is-invalid @enderror"
           value="{{ old('speakers', $conference['speakers'] ?? '') }}">
    @error('speakers')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="date" class="form-label">{{ __('messages.conference.date') }}</label>
        <input type="text" id="date" name="date"
               class="form-control js-datepicker @error('date') is-invalid @enderror"
               value="{{ old('date', $conference['date'] ?? '') }}">
        @error('date')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="time" class="form-label">{{ __('messages.conference.time') }}</label>
        <input type="text" id="time" name="time"
               class="form-control js-timepicker @error('time') is-invalid @enderror"
               value="{{ old('time', $conference['time'] ?? '') }}">
        @error('time')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="address" class="form-label">{{ __('messages.conference.address') }}</label>
    <input type="text" id="address" name="address"
           class="form-control @error('address') is-invalid @enderror"
           value="{{ old('address', $conference['address'] ?? '') }}">
    @error('address')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
