<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-base-content leading-tight">
                {{ __('Create Role') }}
            </h2>
            <a href="{{ route('roles.index') }}" class="btn btn-outline">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Roles
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="card bg-base-100 shadow-lg">
                <div class="card-body">
                    <form action="{{ route('roles.store') }}" method="POST">
                        @csrf
                        
                        <!-- Role Name -->
                        <div class="form-control w-full mb-6">
                            <label class="label">
                                <span class="label-text font-semibold">Role Name</span>
                                <span class="label-text-alt text-error">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}" 
                                   placeholder="Enter role name (e.g., editor, manager)" 
                                   class="input input-bordered w-full @error('name') input-error @enderror" 
                                   required>
                            @error('name')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                            @enderror
                        </div>

                        <!-- Permissions Section -->
                        <div class="form-control w-full mb-6">
                            <label class="label">
                                <span class="label-text font-semibold">Permissions</span>
                                <span class="label-text-alt">Select permissions for this role</span>
                            </label>
                            
                            <!-- Select All Checkbox -->
                            <div class="form-control mb-4">
                                <label class="cursor-pointer label justify-start">
                                    <input type="checkbox" id="select-all" class="checkbox checkbox-primary mr-3">
                                    <span class="label-text font-medium">Select All Permissions</span>
                                </label>
                            </div>

                            <!-- Permissions Grid -->
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-4 bg-base-200 rounded-lg">
                                @php
                                    $groupedPermissions = $permissions->groupBy(function($permission) {
                                        return explode('-', $permission->name)[0];
                                    });
                                @endphp
                                
                                @foreach($groupedPermissions as $group => $groupPermissions)
                                <div class="card bg-base-100 shadow-sm">
                                    <div class="card-body p-4">
                                        <h3 class="card-title text-sm capitalize mb-3">{{ $group }} Management</h3>
                                        <div class="space-y-2">
                                            @foreach($groupPermissions as $permission)
                                            <div class="form-control">
                                                <label class="cursor-pointer label justify-start">
                                                    <input type="checkbox" name="permissions[]" 
                                                           value="{{ $permission->id }}" 
                                                           class="checkbox checkbox-sm checkbox-primary mr-3 permission-checkbox"
                                                           {{ in_array($permission->id, old('permissions', [])) ? 'checked' : '' }}>
                                                    <span class="label-text text-sm">{{ ucfirst(str_replace('-', ' ', $permission->name)) }}</span>
                                                </label>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex justify-end space-x-4">
                            <a href="{{ route('roles.index') }}" class="btn btn-outline">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Create Role
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Select All functionality
        document.getElementById('select-all').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.permission-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });

        // Update Select All based on individual checkboxes
        document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const allCheckboxes = document.querySelectorAll('.permission-checkbox');
                const checkedCheckboxes = document.querySelectorAll('.permission-checkbox:checked');
                const selectAllCheckbox = document.getElementById('select-all');
                
                selectAllCheckbox.checked = allCheckboxes.length === checkedCheckboxes.length;
                selectAllCheckbox.indeterminate = checkedCheckboxes.length > 0 && checkedCheckboxes.length < allCheckboxes.length;
            });
        });
    </script>
</x-app-layout>