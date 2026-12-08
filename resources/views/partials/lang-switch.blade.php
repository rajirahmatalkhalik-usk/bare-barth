{{-- Pilihan bahasa: EN (versi 1, English) | ID (versi 2, Bahasa Indonesia). Parameter: $class (opsional) --}}
<div class="flex items-center gap-1 text-[10px] font-bold uppercase tracking-widest {{ $class ?? '' }}" role="group" aria-label="{{ __('Language') }}">
    @foreach(\App\Http\Middleware\SetLocale::SUPPORTED as $code => $name)
        @if(!$loop->first)<span class="opacity-30">|</span>@endif
        <a href="{{ route('lang.switch', $code) }}" hreflang="{{ $code }}" title="{{ $name }}"
           @if(app()->getLocale() === $code) aria-current="true" @endif
           class="px-1 py-1 transition {{ app()->getLocale() === $code ? 'opacity-100 underline underline-offset-4' : 'opacity-50 hover:opacity-100' }}">{{ strtoupper($code) }}</a>
    @endforeach
</div>
