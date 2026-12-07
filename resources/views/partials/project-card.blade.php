@php $big = $big ?? false; $catIcon = ['AI' => 'brain-circuit', 'Automation' => 'workflow', 'Web' => 'globe', 'E-commerce' => 'shopping-cart', 'Mobile' => 'cpu'][$project->category] ?? 'layers'; @endphp
<a href="{{ route('portfolio.show', $project->slug) }}" class="tile group flex flex-col overflow-hidden p-0 {{ $big ? 'lg:col-span-2 lg:flex-row' : '' }}">
    <div class="relative overflow-hidden bg-ink {{ $big ? 'aspect-[16/10] lg:aspect-auto lg:w-[58%]' : 'aspect-[16/10]' }}">
        @if($project->image)
            <img src="{{ \App\Support\Media::url($project->image) }}" alt="{{ $project->title }} — {{ $project->category }} project" loading="lazy" class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.03]">
        @else
            <div class="lanes absolute inset-0"></div>
            <div class="glow-a absolute inset-0 opacity-80"></div>
            <div class="relative flex h-full items-center justify-center">
                <span class="flex h-16 w-16 items-center justify-center rounded-[20px] border border-white/15 bg-white/10 text-white">{!! \App\Support\Icons::svg($catIcon, 'h-7 w-7') !!}</span>
            </div>
        @endif
        <span class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1 text-xs font-semibold text-body">{!! \App\Support\Icons::svg($catIcon, 'h-3.5 w-3.5 text-brand') !!}{{ $project->category }}</span>
    </div>
    <div class="flex flex-1 flex-col p-6 {{ $big ? 'lg:p-9' : '' }}">
        @if($project->industry)<p class="text-sm font-medium text-muted">{{ $project->industry }}</p>@endif
        <h3 class="mt-1 {{ $big ? 't-h3 lg:text-[1.75rem]' : 'text-lg font-semibold' }} transition group-hover:text-brand">{{ $project->title }}</h3>
        <p class="mt-2 text-[15px] leading-7 text-muted {{ $big ? '' : 'line-clamp-3' }}">{{ $project->summary }}</p>
        @if($big && $project->results)
            <ul class="mt-5 space-y-2 text-[15px]">
                @foreach(array_slice($project->results, 0, 3) as $r)<li class="flex gap-2.5">{!! \App\Support\Icons::svg('circle-check', 'mt-0.5 h-[18px] w-[18px] shrink-0 text-mint', 2) !!}{{ $r }}</li>@endforeach
            </ul>
        @endif
        @if($project->tech)
            <div class="mt-auto flex flex-wrap gap-1.5 pt-5">@foreach(array_slice($project->tech, 0, 4) as $t)<span class="tag">{{ $t }}</span>@endforeach</div>
        @endif
    </div>
</a>
