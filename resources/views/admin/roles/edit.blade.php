<x-admin.layouts.app :title="__('Edit Role')">
    <div class="mb-6">
        <h2 class="la-pagehead__title">{{ __('Edit Role') }}</h2>
        <p class="mt-1 text-sm text-luxury-muted">{{ __('Update the role details and its module permissions.') }}</p>
    </div>

    <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="la-card la-section">
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <x-admin.input-label for="name" value="{{ __('Role Name') }}" />
                    <x-admin.text-input id="name" name="name" type="text" value="{{ old('name', $role->name) }}" required autofocus @if ($role->is_system) readonly @endif />
                    <x-admin.input-error :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-admin.input-label for="description" value="{{ __('Description') }}" />
                    <x-admin.text-input id="description" name="description" type="text" value="{{ old('description', $role->description) }}" />
                    <x-admin.input-error :messages="$errors->get('description')" />
                </div>
            </div>
        </div>

        <div class="la-card la-section">
            <h3 class="la-card__title mb-4">{{ __('Permissions') }}</h3>
            @include('admin.roles._permission-matrix', ['permissionGroups' => $permissionGroups, 'selectedIds' => old('permissions', $selectedIds), 'disabled' => $role->is_system])
            <x-admin.input-error :messages="$errors->get('permissions')" class="mt-3" />
        </div>

        <div class="flex items-center gap-3">
            <x-admin.button type="submit" variant="primary">{{ __('Save Changes') }}</x-admin.button>
            <a href="{{ route('admin.roles.index') }}" class="la-btn la-btn--ghost">{{ __('Cancel') }}</a>
        </div>
    </form>
</x-admin.layouts.app>
