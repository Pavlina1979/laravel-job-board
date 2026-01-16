<x-layout>

  <x-breadcrumbs class="mb-5" :links="['Jobs' => route('jobs.index'), $job->title => '#']" />

  <x-job-card class="mb-4" :job="$job">
    <p class="text-slate-700 mb-4">{!! nl2br(e($job->description)) !!}</p>
    
    @can('apply', $job)
      <x-link-button :href="route('job.application.create', $job)">Apply</x-link-button>
      @else
      <div class="text-center">
        You already applied for this job
      </div>
    @endcan
    
  </x-job-card>

  <x-card>
    <h2 class="font-medium text-xl mb-4">More jobs for {{ $job->employer->company_name }}</h2>
    <div class="text-sm text-slate-600">
      @foreach ($job->employer->jobs as $employerJob)
        <div class="flex mb-4 justify-between">
          <div>
            <div class="text-slate-700"><a href="{{ route('jobs.show', $employerJob) }}">{{ $employerJob->title }}</a></div>
            <div>
              {{ $employerJob->created_at->diffForHumans() }}
            </div>
          </div>
          <div>${{ number_format($employerJob->salary) }}</div>
        </div>
      @endforeach
    </div>
  </x-card>
</x-layout>