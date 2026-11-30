<?php

namespace App\Http\Controllers;

use App\Support\SampleData;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(): View
    {
        $conferences = array_map(function (array $conference) {
            $conference['is_past'] = SampleData::isPast($conference);

            return $conference;
        }, SampleData::conferences());

        return view('employee.conferences.index', [
            'conferences' => $conferences,
        ]);
    }

    public function show(int $id): View
    {
        $conference = SampleData::conference($id);

        return view('employee.conferences.show', [
            'conference' => $conference,
            'isPast' => SampleData::isPast($conference),
            'clients' => SampleData::registeredClients($id),
        ]);
    }
}
