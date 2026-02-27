<x-filament::widget>
    <x-filament::section heading="Quick Actions">
        <div class="grid grid-cols-1 gap-3">

            <a href="{{ route('filament.admin.resources.risks.create') }}">
                <x-filament::button color="primary" class="w-full">
                    Create Risk
                </x-filament::button>
            </a>

            <a href="{{ route('filament.admin.resources.risks.index') }}">
                <x-filament::button color="warning" class="w-full">
                    View Risks
                </x-filament::button>
            </a>

        </div>
    </x-filament::section>
</x-filament::widget>
