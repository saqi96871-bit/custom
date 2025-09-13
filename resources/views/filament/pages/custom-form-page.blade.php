<x-filament::page>
    <!-- Product Form -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <x-filament::card>
            <form wire:submit.prevent="addProduct" class="space-y-4">
                {{ $this->form }} <br>

                <x-filament::button type="submit" color="primary" class="w-full my-4">
                    + Add Product
                </x-filament::button>
            </form>
        </x-filament::card>
    </div>

    <!-- Cart Table -->
    <div class="mt-8">
        {{ $this->table }}
    </div>

    <!-- Actions -->
    <div class="mt-6 flex justify-end space-x-4">
        <x-filament::button wire:click="storeCart" color="primary" size="lg">
            💾 Store Cart
        </x-filament::button>
    </div>
    <script>
        function printPage() {

            setTimeout(function() {
                window.print();
            }, 2000);
        }
    </script>

</x-filament::page>
