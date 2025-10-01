<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-base-content leading-tight">
                {{ __('Create Permission') }}
            </h2>
            <a href="{{ route('permissions.index') }}" class="btn btn-outline">
                {!! material_icon('arrow_back', 'text-lg mr-2') !!}
                Back to Permissions
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="card bg-base-100 shadow-lg">
                <div class="card-body">
                    <form action="{{ route('permissions.store') }}" method="POST">
                        @csrf
                        <!-- Permission Name -->
                        <div class="form-control w-full mb-6">
                            <label class="label">
                                <span class="label-text font-semibold">Permission Name</span>
                                <span class="label-text-alt text-error">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                   placeholder="Enter permission name (e.g., user-edit)"
                                   class="input input-bordered w-full @error('name') input-error @enderror"
                                   required>
                            @error('name')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                            @enderror
                        </div>
                        <!-- Form Actions -->
                        <div class="flex justify-end space-x-4">
                            <a href="{{ route('permissions.index') }}" class="btn btn-outline">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                {!! material_icon('add', 'text-lg mr-2') !!}
                                Create Permission
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
