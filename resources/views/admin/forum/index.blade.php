@extends('layouts.admin')

@section('title', 'Forum Registrations')

@section('content')
    <x-ui.breadcrumb :items="[
        ['label' => 'Admin', 'href' => route('admin.dashboard')],
        ['label' => 'Forum Registrations'],
    ]" class="mb-6" />

    <x-ui.section-heading eyebrow="People" title="Forum Registrations" description="View submissions received through the forum registration form." class="cyra-section-heading" />

    <div class="mb-6">
        <x-ui.metric-card label="Total Registrations" :value="(string) $registrations->total()" accent="text-cyra-accent" />
    </div>

    <x-ui.card title="Registrations" description="Most recent submissions first.">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-cyra-border text-sm">
                <thead>
                    <tr class="text-left text-cyra-muted">
                        <th scope="col" class="px-4 py-3">Reference</th>
                        <th scope="col" class="px-4 py-3">Participant</th>
                        <th scope="col" class="px-4 py-3">Category</th>
                        <th scope="col" class="px-4 py-3">Submitted</th>
                        <th scope="col" class="px-4 py-3">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cyra-border/70">
                    @forelse ($registrations as $registration)
                        <tr>
                            <td class="px-4 py-4 font-mono text-xs">{{ $registration->reference }}</td>
                            <td class="px-4 py-4">
                                <p class="font-medium">{{ $registration->full_name }}</p>
                                <p class="text-cyra-muted">{{ $registration->email }}</p>
                                <p class="text-cyra-muted">{{ $registration->phone }}</p>
                            </td>
                            <td class="px-4 py-4">{{ $registration->category }}</td>
                            <td class="px-4 py-4">{{ $registration->created_at?->format('d M Y, H:i') }}</td>
                            <td class="px-4 py-4"><a class="text-cyra-accent underline" href="{{ route('admin.forum.show', $registration->reference) }}">View registration</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-cyra-muted">No forum registrations yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $registrations->links() }}</div>
    </x-ui.card>
@endsection
