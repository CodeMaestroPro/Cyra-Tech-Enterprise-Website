@extends('layouts.admin')

@section('title', 'Free Training')

@section('content')
    @php
        $activeProgram = $workspace['active_program'] ?? null;
        $activeProgramLabel = $workspace['active_program_label'] ?? null;
        $programs = $workspace['programs'] ?? [];
        $filterClass = 'inline-flex items-center rounded-full border px-3 py-1.5 text-sm font-medium transition-colors';
        $filterActive = 'border-cyra-primary bg-cyra-primary/15 text-cyra-accent';
        $filterIdle = 'border-cyra-border bg-cyra-surface text-cyra-muted hover:border-cyra-primary/50 hover:text-cyra-text';
    @endphp

    <x-ui.breadcrumb :items="[
        ['label' => 'Admin', 'href' => route('admin.dashboard')],
        ['label' => 'Free Training'],
    ]" class="mb-6" />

    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <x-ui.section-heading
            eyebrow="People"
            title="Free Training"
            description="{{ $workspace['description'] }}"
            class="cyra-section-heading !mb-0"
        />
        <x-ui.button href="{{ $workspace['export_url'] }}" variant="primary" size="sm">
            Download {{ $activeProgramLabel ?: 'all courses' }} PDF
        </x-ui.button>
    </div>

    @if (session('success'))
        <x-ui.alert variant="success" class="mb-6">{{ session('success') }}</x-ui.alert>
    @endif

    @if (session('error'))
        <x-ui.alert variant="error" class="mb-6">{{ session('error') }}</x-ui.alert>
    @endif

    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <a href="{{ $workspace['all_url'] }}" class="block rounded-xl focus-visible:outline-none {{ $activeProgram === null ? 'ring-2 ring-cyra-primary' : '' }}">
            <x-ui.metric-card label="Total Enrolled" :value="(string) $workspace['summary']['total']" accent="text-cyra-accent" />
        </a>
        @foreach ($programs as $program)
            <a href="{{ $program['filter_url'] }}" class="block rounded-xl focus-visible:outline-none {{ $activeProgram === $program['slug'] ? 'ring-2 ring-cyra-primary' : '' }}">
                <x-ui.metric-card :label="$program['label']" :value="(string) $program['count']" accent="text-cyra-success" />
            </a>
        @endforeach
    </div>

    <div class="mb-4 flex flex-wrap gap-2">
        <a href="{{ $workspace['all_url'] }}" class="{{ $filterClass }} {{ $activeProgram === null ? $filterActive : $filterIdle }}">
            All courses ({{ $workspace['summary']['total'] }})
        </a>
        @foreach ($programs as $program)
            <a href="{{ $program['filter_url'] }}" class="{{ $filterClass }} {{ $activeProgram === $program['slug'] ? $filterActive : $filterIdle }}">
                {{ $program['label'] }} ({{ $program['count'] }})
            </a>
        @endforeach
    </div>

    <x-ui.card
        title="{{ $activeProgramLabel ? $activeProgramLabel.' applicants' : 'Free Training Intake' }}"
        description="{{ $activeProgramLabel ? 'People who applied for '.$activeProgramLabel.'.' : 'Everyone who onboarded for a free Cyra-Tech course.' }}"
    >
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-cyra-border text-sm">
                <thead>
                    <tr class="text-left text-cyra-muted">
                        <th class="px-4 py-3 font-medium">Reference</th>
                        <th class="px-4 py-3 font-medium">Learner</th>
                        <th class="px-4 py-3 font-medium">Course</th>
                        <th class="px-4 py-3 font-medium">Skill</th>
                        <th class="px-4 py-3 font-medium">Submitted</th>
                        <th class="px-4 py-3 font-medium">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cyra-border/70">
                    @forelse ($workspace['registrations'] as $registration)
                        <tr>
                            <td class="px-4 py-4 font-mono text-xs text-cyra-accent">{{ $registration['reference'] }}</td>
                            <td class="px-4 py-4">
                                <p class="font-medium text-cyra-text">{{ $registration['name'] }}</p>
                                <p class="text-xs text-cyra-muted">{{ $registration['email'] }}</p>
                                <p class="text-xs text-cyra-muted">{{ $registration['phone'] }}</p>
                            </td>
                            <td class="px-4 py-4">
                                <x-ui.badge variant="primary">{{ $registration['program_label'] }}</x-ui.badge>
                                <p class="mt-1 text-xs text-cyra-muted">{{ $registration['location'] ?: '—' }}</p>
                            </td>
                            <td class="px-4 py-4 text-cyra-muted">{{ $registration['skill_level_label'] }}</td>
                            <td class="px-4 py-4 text-cyra-muted">{{ $registration['submitted_ago'] }}</td>
                            <td class="px-4 py-4">
                                <x-ui.button href="{{ $registration['show_url'] }}" variant="secondary" size="sm">
                                    View
                                </x-ui.button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-cyra-muted">
                                @if ($activeProgramLabel)
                                    No applications for {{ $activeProgramLabel }} yet.
                                @else
                                    No free training registrations yet.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
@endsection
