<?php

namespace App\Http\Controllers;

use App\Support\SampleData;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(): View
    {
        return view('client.conferences.index', [
            'conferences' => SampleData::plannedConferences(),
        ]);
    }

    public function show(int $id): View
    {
        $conference = SampleData::conference($id);

        return view('client.conferences.show', [
            'conference' => $conference,
            'isPast' => SampleData::isPast($conference),
        ]);
    }

    public function register(int $id): RedirectResponse
    {
        $conference = SampleData::conference($id);

        if (SampleData::isPast($conference)) {
            return back()->with('error', __('messages.client.cannot_register_past'));
        }

        // SD2: save the registration to the database
        return back()->with('success', __('messages.client.registered', ['title' => $conference['title']]));
    }
}
