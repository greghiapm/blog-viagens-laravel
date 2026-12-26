<button type="button" x-data="tema" @click="trocar" :aria-pressed="escuro.toString()" aria-label="Modo escuro"
    {{ $attributes->merge(['class' => 'grid size-11 place-items-center rounded-md hover:bg-superficie']) }}>
    <svg viewBox="0 0 24 24" class="size-6" aria-hidden="true"><circle cx="12" cy="12" r="8.5" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 3.5a8.5 8.5 0 0 1 0 17Z" fill="currentColor"/></svg>
</button>
