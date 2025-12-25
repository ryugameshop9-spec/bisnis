<x-filament-panels::page>
    <form wire:submit="save">
        {{ $this->form }}

        <div class="mt-6 pt-4 border-t flex justify-end gap-3">
            <x-filament::button type="button" color="gray" wire:click="resetForm">Reset</x-filament::button>
            <x-filament::button type="submit" color="primary">Simpan</x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
