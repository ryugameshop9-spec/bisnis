<x-filament::page>
    <form wire:submit="save" class="space-y-4">
        {{ $this->form }}

        <div class="flex items-center justify-end gap-3">
            <x-filament::button type="button" color="gray" icon="heroicon-o-arrow-path" wire:click="resetForm">
                Reset
            </x-filament::button>

            <x-filament::button type="submit" color="primary" icon="heroicon-o-check">
                Simpan
            </x-filament::button>
        </div>
    </form>
</x-filament::page>