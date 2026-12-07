@if($faqs->count())
    @php if ($faqSchema ?? true) \App\Support\Seo::get()->schema(['@type' => 'FAQPage', 'mainEntity' => $faqs->map(fn ($f) => ['@type' => 'Question', 'name' => $f->question, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer]])->values()->all()]); @endphp
    <div class="divide-y divide-line border-y border-line">
        @foreach($faqs as $faq)
            <details class="group py-5" @if($loop->first) open @endif>
                <summary class="flex cursor-pointer list-none items-start justify-between gap-6 text-[17px] font-semibold text-body">
                    <span>{{ $faq->question }}</span>
                    <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-line text-muted transition group-open:rotate-45 group-open:border-brand group-open:bg-brand group-open:text-white">{!! \App\Support\Icons::svg('plus', 'h-4 w-4', 2) !!}</span>
                </summary>
                <div class="mt-3 max-w-2xl pr-10 leading-7 text-muted">{!! nl2br(e($faq->answer)) !!}</div>
            </details>
        @endforeach
    </div>
@endif
