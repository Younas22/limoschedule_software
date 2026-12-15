<x-admin.layouts.app :title="__('Train Stations')">
    @include('admin.locations._tabs')

    <div class="la-pagehead">
        <div>
            <h2 class="la-pagehead__title">{{ __('Train Stations') }}</h2>
            <p class="mt-1 text-sm text-luxury-muted">{{ __('Manage train station pickup/drop-off locations.') }}</p>
        </div>

        @permission('locations.create')
            <a href="{{ route('admin.locations.train-stations.create') }}">
                <x-admin.button type="button" variant="primary">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    {{ __('Add Train Station') }}
                </x-admin.button>
            </a>
        @endpermission
    </div>

    <div class="la-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start text-sm">
                <thead>
                    <tr class="border-b border-luxury-border text-xs uppercase tracking-wider text-luxury-muted">
                        <th class="px-6 py-3 font-medium">{{ __('Station') }}</th>
                        <th class="px-6 py-3 font-medium">{{ __('Code') }}</th>
                        <th class="px-6 py-3 font-medium">{{ __('City') }}</th>
                        <th class="px-6 py-3 font-medium">{{ __('Country') }}</th>
                        <th class="px-6 py-3 font-medium">{{ __('Status') }}</th>
                        <th class="px-6 py-3 text-end font-medium">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-luxury-border/60">
                    @forelse ($items as $station)
                        <tr class="hover:bg-luxury-graphite">
                            <td class="px-6 py-3 font-medium text-luxury-white">{{ $station->name }}</td>
                            <td class="px-6 py-3 text-luxury-muted">{{ $station->code ?? '—' }}</td>
                            <td class="px-6 py-3 text-luxury-muted">{{ $station->city->name }}</td>
                            <td class="px-6 py-3 text-luxury-muted">{{ $station->city->country->name }}</td>
                            <td class="px-6 py-3"><x-admin.status-badge :active="$station->is_active" /></td>
                            <td class="px-6 py-3">
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    @permission('locations.edit')
                                        <a href="{{ route('admin.locations.train-stations.edit', $station) }}" class="la-btn la-btn--secondary la-btn--xs">
                                            {{ __('Edit') }}
                                        </a>
                                        <form method="POST" action="{{ route('admin.locations.train-stations.toggle', $station) }}">
                                            @csrf
                                            <button type="submit" class="la-btn la-btn--secondary la-btn--xs">
                                                {{ $station->is_active ? __('Disable') : __('Enable') }}
                                            </button>
                                        </form>
                                    @endpermission

                                    @permission('locations.delete')
                                        <form method="POST" action="{{ route('admin.locations.train-stations.destroy', $station) }}" onsubmit="return confirm('{{ __('Delete this train station?') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="la-btn la-btn--danger la-btn--xs">
                                                {{ __('Delete') }}
                                            </button>
                                        </form>
                                    @endpermission
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="la-empty">{{ __('No train stations added yet.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin.layouts.app>
