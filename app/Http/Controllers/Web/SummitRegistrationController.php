<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\SummitRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SummitRegistrationController extends Controller
{
    public function show(): View
    {
        return view('summit.index', [
            'categories' => SummitRegistration::CATEGORIES,
            'interests' => SummitRegistration::INTERESTS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:191'],
            'organisation' => ['nullable', 'string', 'max:191'],
            'designation' => ['nullable', 'string', 'max:191'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:191'],
            'location' => ['required', 'string', 'max:191'],
            'category' => ['required', Rule::in(SummitRegistration::CATEGORIES)],
            'category_other' => ['exclude_unless:category,Other', 'required', 'string', 'max:191'],
            'interests' => ['required', 'array', 'min:1', 'max:12'],
            'interests.*' => ['required', 'string', 'distinct', Rule::in(SummitRegistration::INTERESTS)],
            'interest_other' => [Rule::excludeIf(! in_array('Other', (array) $request->input('interests', []), true)), 'required', 'string', 'max:191'],
            'has_showcase' => ['required', 'boolean'],
            'showcase_description' => ['exclude_unless:has_showcase,1', 'required', 'string', 'max:5000'],
            'declaration' => ['required', 'accepted'],
        ]);

        // The reference column allows 40 characters; prefix plus ULID uses 37.
        $data['reference'] = 'FORUM-2026-'.(string) Str::ulid();
        $registration = SummitRegistration::create($data);

        return redirect()->route('summit')->with('summit_success',
            'Thank you for registering for the Intellectuals Roundtable Business Forum 2026. Your registration reference is '.$registration->reference.'.'
        );
    }
}
