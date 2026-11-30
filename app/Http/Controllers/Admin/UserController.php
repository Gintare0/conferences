<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Support\SampleData;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => SampleData::users(),
        ]);
    }

    public function edit(int $id): View
    {
        return view('admin.users.edit', [
            'user' => SampleData::user($id),
        ]);
    }

    public function update(UserRequest $request, int $id): RedirectResponse
    {
        SampleData::user($id);

        // SD2: update the user in the database with $request->validated()
        return redirect()
            ->route('admin.users.index')
            ->with('success', __('messages.users.updated'));
    }
}
