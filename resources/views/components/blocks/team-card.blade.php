@props(['member'])

<div class="h-full w-full flex flex-col border border-[var(--border)] rounded-xl overflow-hidden shadow-xl pb-8">
  <img
    src="{{ $member->image }}"
    alt="{{ $member->title }}"
    class="w-full aspect-video object-cover"
  />

  <div class="px-8 py-2">
    <p class="font-bold">{{ $member->title }}</p>
    <p class="text-xs text-[var(--accent)]">{{ $member->meta['puesto'] ?? '' }}</p>

    <div class="text-sm text-[var(--foreground)] markdown py-4">
      {!! Str::of($member->description)->markdown() !!}
    </div>
  </div>

  @if (!empty($member->meta['especialidades']))
    <div class="mt-auto">
      <p class="px-8 pt-2 border-t border-[var(--border)] text-xs font-bold tracking-wide mb-2 uppercase">
        Especialidades
      </p>

      <div class="flex flex-wrap gap-2 px-8">
        @foreach ($member->meta['especialidades'] as $especialidad)
          <span class="bg-[var(--accent)] text-white text-xs px-2 py-1 rounded-full">
            {{ $especialidad }}
          </span>
        @endforeach
      </div>
    </div>
  @endif
</div>
