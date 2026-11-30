<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConferenceRequest;
use App\Support\SampleData;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ConferenceController extends Controller
{
    public function index(): View
    {
        $conferences = array_map(function (array $conference) {
            $conference['is_past'] = SampleData::isPast($conference);

            return $conference;
        }, SampleData::conferences());

        return view('admin.conferences.index', [
            'conferences' => $conferences,
        ]);
    }

    public function show(int $id): View
    {
        $conference = SampleData::conference($id);

        return view('admin.conferences.show', [
            'conference' => $conference,
            'isPast' => SampleData::isPast($conference),
        ]);
    }

    public function create(): View
    {
        return view('admin.conferences.create');
    }

    public function store(ConferenceRequest $request): RedirectResponse
    {
        // SD2: create the conference in the database with $request->validated()
        return redirect()
            ->route('admin.conferences.index')
            ->with('success', __('messages.conferences.created'));
    }

    public function edit(int $id): View
    {
        return view('admin.conferences.edit', [
            'conference' => SampleData::conference($id),
        ]);
    }

    public function update(ConferenceRequest $request, int $id): RedirectResponse
    {
        SampleData::conference($id);

        // SD2: update the conference in the database with $request->validated()
        return redirect()
            ->route('admin.conferences.index')
            ->with('success', __('messages.conferences.updated'));
    }

    public function destroy(int $id): RedirectResponse
    {
        $conference = SampleData::conference($id);

        if (SampleData::isPast($conference)) {
            return redirect()
                ->route('admin.conferences.index')
                ->with('error', __('messages.conferences.cannot_delete_past'));
        }

        // SD2: delete the conference from the database
        return redirect()
            ->route('admin.conferences.index')
            ->with('success', __('messages.conferences.deleted'));
    }
}
