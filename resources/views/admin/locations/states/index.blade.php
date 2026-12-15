<x-admin.layouts.app :title="__('States')">
    @include('admin.locations._tabs')

    <div class="la-pagehead">
        <div>
            <h2 class="la-pagehead__title">{{ __('States') }}</h2>
            <p class="mt-1 text-sm text-luxury-muted">{{ __('Manage states / provinces / emirates within each country.') }}</p>
        </div>

        @permission('locations.create')
            <a href="{{ route('admin.locations.states.create') }}">
                <x-admin.button type="button" variant="primary">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    {{ __('Add State') }}
                </x-admin.button>
            </a>
        @endpermission
    </div>

    <div class="la-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start text-sm">
                <thead>
                    <tr class="border-b border-luxury-border text-xs uppercase tracking-wider text-luxury-muted">
                        <th class="px-6 py-3 font-medium">{{ __('State') }}</th>
                        <th class="px-6 py-3 font-medium">{{ __('Country') }}</th>
                        <th class="px-6 py-3 font-medium">{{ __('Code') }}</th>
                        <th class="px-6 py-3 font-medium">{{ __('Cities') }}</th>
                        <th class="px-6 py-3 font-medium">{{ __('Status') }}</th>
                        <th class="px-6 py-3 text-end font-medium">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-luxury-border/60">
                    @forelse ($items as $state)
                        <tr class="hover:bg-luxury-graphite">
                            <td class="px-6 py-3 font-medium text-luxury-white">{{ $state->name }}</td>
                            <td class="px-6 py-3 text-luxury-muted">{{ $state->country->name }}</td>
                            <td class="px-6 py-3 text-luxury-muted">{{ $state->code ?? '—' }}</td>
                            <td class="px-6 py-3 text-luxury-muted">{{ $state->cities()->count() }}</td>
                            <td class="px-6 py-3"><x-admin.status-badge :active="$state->is_active" /></td>
                            <td class="px-6 py-3">
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    @permission('locations.edit')
                                        <a href="{{ route('admin.locations.states.edit', $state) }}" class="la-btn la-btn--secondary la-btn--xs">
                                            {{ __('Edit') }}
                                        </a>
                                        <form method="POST" action="{{ route('admin.locations.states.toggle', $state) }}">
                                            @csrf
                                            <button type="submit" class="la-btn la-btn--secondary la-btn--xs">
                                                {{ $state->is_active ? __('Disable') : __('Enable') }}
                                            </button>
                                        </form>
                                    @endpermission

                                    @permission('locations.delete')
                                        <form method="POST" action="{{ route('admin.locations.states.destroy', $state) }}" onsubmit="return confirm('{{ __('Delete this state?') }}');">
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
                            <td colspan="6" class="la-empty">{{ __('No states added yet.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin.layouts.app>
