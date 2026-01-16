<x-layout>
    <x-breadcrumbs :links="['My Jobs' => route('my-jobs.index'), 'Edit job' => '#']" class="mb-4" />

    <x-card class="mb-8">
        <form action="{{ route('my-jobs.update', $job) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid mb-4 grid-cols-2 gap-4">
                <div>
                    <x-label for="title" :required="true">Job Title</x-label>
                    <x-text-input id="title" name="title" value="{{ $job->title}}" />
                </div>
                <div>
                    <x-label for="location" :required="true">Job Location</x-label>
                    <x-text-input id="location" name="location" value="{{ $job->location }}" />
                </div>
                <div class="col-span-2">
                    <x-label for="salary" :required="true">Job Salary</x-label>
                    <x-text-input id="salary" name="salary" type="number" value="{{ $job->salary }}" />
                </div>
                <div class="col-span-2">
                    <x-label for="description" :required="true">Job Description</x-label>
                    <x-text-input id="description" name="description" type="textarea" :value="$job->description" />
                </div>

                <div>
                    <x-label for="experience" :required="true">Experience</x-label>
                    <x-radio-group name="experience" :value="$job->experience" :all-option="false"
                        :options="array_combine(array_map(fn($item) => ucfirst($item), \App\Models\Job::$experience), \App\Models\Job::$experience)" />
                </div>

                <div>
                    <x-label for="category" :required="true">Category</x-label>
                    <x-radio-group name="category" :options="\App\Models\Job::$category" :all-option="false"
                        :value="$job->category" />
                </div>

                <x-button class="w-full col-span-2">Edit Job</x-button>
            </div>
        </form>
    </x-card>
</x-layout>
