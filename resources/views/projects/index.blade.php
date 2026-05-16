<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold">My Projects</h1>
        <button class="btn btn-primary">Create New Project</button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($projects as $project)
            <div class="card bg-base-100 shadow-xl">
                <div class="card-body">
                    <h2 class="card-title justify-between">
                        {{ $project->title }}
                        <div class="badge badge-accent">{{ $project->status }}</div>
                    </h2>

                    <p class="text-sm text-base-content/70">
                        Managed by: <span class="font-bold">{{ $project->user->name }}</span>
                    </p>

                    <div class="divider">Tasks</div>

                    <ul class="space-y-2">
                        @forelse($project->tasks as $task)
                            <li class="flex items-center gap-2">
                                <input type="checkbox" class="checkbox checkbox-sm checkbox-primary"
                                    {{ $task->is_completed ? 'checked' : '' }} />
                                <span class="{{ $task->is_completed ? 'line-through text-base-content/50' : '' }}">
                                        {{ $task->task_name }}
                                    </span>
                            </li>
                        @empty
                            <p class="text-xs italic text-base-content/50">No tasks assigned yet.</p>
                        @endforelse
                    </ul>
                </div>
            </div>
        @endforeach
    </div>
</div>
