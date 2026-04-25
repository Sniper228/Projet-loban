<x-filament-panels::page>
    <x-filament::section heading="Rechager du portefeuille" description="Choisissez un moyen de paiement et saisissez le montant.">
        {{ $this->form }}
    </x-filament::section>
    <x-filament::button wire:click="submit">
    Rechager
</x-filament::button>

    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('openUrl', (event) => {
                const url = event.url;
                if (url) {
                    window.open(url, '_blank');
                }
            });
        });
    </script>
</x-filament-panels::page>
