<label class="mb-2 block font-medium text-slate-900" for="{{ $for }}">{{ $slot }}
    @if ($required)
    <span>*</span>
    @endif
</label>
