<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-base-content leading-tight">
                {{ __('Edit Role: ') . $role->name }}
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
                    <form action="{{ route('roles.update', $role->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Role Name -->
                        <div class="form-control w-full mb-6">
                            <label class="label">
                                <span class="label-text font-semibold">Role Name</span>
                                <span class="label-text-alt text-error">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name', $role->name) }}" 
                                   placeholder="Enter role name" 
                                   class="input input-bordered w-full @error('name') input-error @enderror" 
                                   required>
                            @error('name')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                            @enderror
                        </div>

                        <!-- Current Role Info -->
                        <div class="alert alert-info mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div>
                                <strong>Current Status:</strong> This role is assigned to {{ $role->users->count() }} user(s) and has {{ $role->permissions->count() }} permission(s).
                            </div>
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
                                                           {{ in_array($permission->id, old('permissions', $rolePermissions)) ? 'checked' : '' }}>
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

                        <!-- System Role Warning -->
                        @if(in_array($role->name, ['admin', 'user']))
                        <div class="alert alert-warning mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                            <span><strong>System Role:</strong> This is a system role. Please be careful when modifying permissions.</span>
                        </div>
                        @endif

                        <!-- Form Actions -->
                        <div class="flex justify-end space-x-4">
                            <a href="{{ route('roles.index') }}" class="btn btn-outline">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Update Role
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Select All functionality
        document.addEventListener('DOMContentLoaded', function() {
            const selectAllCheckbox = document.getElementById('select-all');
            const permissionCheckboxes = document.querySelectorAll('.permission-checkbox');
            
            // Check if all permissions are already selected
            function updateSelectAllState() {
                const checkedCheckboxes = document.querySelectorAll('.permission-checkbox:checked');
                selectAllCheckbox.checked = permissionCheckboxes.length === checkedCheckboxes.length;
                selectAllCheckbox.indeterminate = checkedCheckboxes.length > 0 && checkedCheckboxes.length < permissionCheckboxes.length;
            }
            
            // Initial state
            updateSelectAllState();
            
            selectAllCheckbox.addEventListener('change', function() {
                permissionCheckboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
            });

            // Update Select All based on individual checkboxes
            permissionCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateSelectAllState);
            });
        });
    </script>
</x-app-layout>