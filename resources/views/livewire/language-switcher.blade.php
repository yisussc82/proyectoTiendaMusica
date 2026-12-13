<div class="flex items-center gap-1 text-xs" aria-label="{{ __('Language') }}">
    @foreach ($locales as $code => $label)
        <button
            type="button"
            wire:click="switchTo('{{ $code }}')"
            wire:loading.attr="disabled"
            title="{{ $label }}"
            @class([
                'px-2 py-1 rounded-md uppercase',
                'bg-indigo-600 text-white font-semibold' => $locale === $code,
                'text-gray-500 hover:text-gray-800 hover:bg-gray-100' => $locale !== $code,
            ])
        >{{ $code }}</button>
    @endforeach
</div>
