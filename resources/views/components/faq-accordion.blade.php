@props(['items'])
<div class="faq-list" data-accordion>
    @foreach ($items as $index => $item)
        <x-glass-panel tag="article" class="faq-item reveal">
            <h3>
                <button type="button" class="faq-trigger" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="faq-panel-{{ $index }}">
                    <span><small>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</small>{{ $item['question'] }}</span>
                    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                </button>
            </h3>
            <div class="faq-panel" id="faq-panel-{{ $index }}" @if($index !== 0) hidden @endif>
                <p>{{ $item['answer'] }}</p>
            </div>
        </x-glass-panel>
    @endforeach
</div>
