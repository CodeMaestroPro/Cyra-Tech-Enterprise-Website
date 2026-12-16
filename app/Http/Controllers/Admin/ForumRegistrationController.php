<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SummitRegistration;
use Illuminate\View\View;

class ForumRegistrationController extends Controller
{
    public function index(): View
    {
        return view('admin.forum.index', [
            'registrations' => SummitRegistration::query()->latest()->orderByDesc('id')->paginate(25),
        ]);
    }

    public function show(string $reference): View
    {
        return view('admin.forum.show', [
            'registration' => SummitRegistration::query()->where('reference', $reference)->firstOrFail(),
        ]);
    }
}
