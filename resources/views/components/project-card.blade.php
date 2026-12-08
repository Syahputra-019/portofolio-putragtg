@props(['project'])

<div x-data="tiltCard" @mousemove="tilt($event)" @mouseleave="reset()"
    :style="`transform: perspective(800px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`"
    class="bg-panel border-line relative rounded-xl border p-6 transition-transform duration-150 ease-out">
    <span class="border-amber absolute -left-px -top-px h-4 w-4 border-l-2 border-t-2"></span>
    <span class="border-amber absolute -right-px -top-px h-4 w-4 border-r-2 border-t-2"></span>
    <span class="border-amber absolute -bottom-px -left-px h-4 w-4 border-b-2 border-l-2"></span>
    <span class="border-amber absolute -bottom-px -right-px h-4 w-4 border-b-2 border-r-2"></span>
    @if ($project->thumbnail)
        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}"
            class="border-line mb-4 h-40 w-full rounded-lg border object-cover">
    @endif
    
    @if ($project->is_featured)
        <span class="text-amber font-mono text-xs tracking-wider">FEATURED</span>
    @endif

    <h3 class="mt-2 text-xl font-semibold">{{ $project->title }}</h3>
    <p class="text-muted mt-2 text-sm leading-relaxed">{{ $project->description }}</p>

    <div class="mt-4 flex flex-wrap gap-2">
        @foreach ($project->skills as $skill)
            <span class="bg-line/40 text-cyan rounded px-2 py-1 font-mono text-xs">{{ $skill->name }}</span>
        @endforeach
    </div>

    <a href="{{ route('projects.show', $project) }}"
        class="text-cyan mt-4 inline-block font-mono text-xs hover:underline">
        lihat detail →
    </a>
</div>
