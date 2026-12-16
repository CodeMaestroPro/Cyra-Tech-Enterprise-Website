@extends('layouts.admin')

@section('title', 'Forum Registration')

@section('content')
    <x-ui.breadcrumb :items="[
        ['label' => 'Admin', 'href' => route('admin.dashboard')],
        ['label' => 'Forum Registrations', 'href' => route('admin.forum.index')],
        ['label' => $registration->reference],
    ]" class="mb-6" />

    <x-ui.section-heading eyebrow="Forum Registration" :title="$registration->full_name" :description="$registration->reference" class="cyra-section-heading" />

    <x-ui.card title="Submission details">
        <dl class="grid gap-6 sm:grid-cols-2">
            @foreach ([
                'Full name' => $registration->full_name,
                'Email' => $registration->email,
                'Phone' => $registration->phone,
                'Organisation' => $registration->organisation,
                'Designation' => $registration->designation,
                'Location' => $registration->location,
                'Category' => $registration->category,
                'Other category' => $registration->category_other,
                'Interests' => implode(', ', $registration->interests ?? []),
                'Other interest' => $registration->interest_other,
                'Has showcase' => $registration->has_showcase ? 'Yes' : 'No',
                'Showcase description' => $registration->showcase_description,
                'Declaration accepted' => $registration->declaration ? 'Yes' : 'No',
                'Submitted' => $registration->created_at?->format('d M Y, H:i'),
            ] as $label => $value)
                <div>
                    <dt class="text-sm text-cyra-muted">{{ $label }}</dt>
                    <dd class="mt-1 whitespace-pre-wrap break-words">{{ filled($value) ? $value : '—' }}</dd>
                </div>
            @endforeach
        </dl>
    </x-ui.card>
@endsection
