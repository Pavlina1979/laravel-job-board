<x-card class="mb-4">

    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-medium">{{ $job->title }}</h2>
        <div class="text-slate-700">${{ number_format($job->salary) }}</div>
    </div>

    <div class="mb-4 flex justify-between items-center text-sm text-slate-600">
        <div class="flex items-center gap-4">
            <div>{{ $job->employer->company_name }}</div>
            <div>{{ $job->location }}</div>
            @if ($job->deleted_at)
                <span class="text-sm text-red-500">Deleted</span>
            @endif
        </div>
        <div class="flex gap-1 text-sm items-center">
            <x-tag>
                <a href="{{ route('jobs.index', ['experience' => $job->experience]) }}">{{ $job->experience }}</a>
            </x-tag>
            <x-tag>
                <a href="{{ route('jobs.index', ['category' => $job->category]) }}">{{ $job->category }}</a>
            </x-tag>
        </div>
    </div>

    {{ $slot }}

</x-card>