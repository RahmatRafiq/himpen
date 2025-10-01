<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-base-content leading-tight">
                {{ __('Edit User: ') . $user->name }}
            </h2>
            <a href="{{ route('users.index') }}" class="btn btn-outline">
                {!! material_icon('arrow_back', 'text-lg mr-2') !!}
                Back to Users
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="card bg-base-100 shadow-lg">
                <div class="card-body">
                    <form action="{{ route('users.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <!-- Name -->
                        <div class="form-control w-full mb-4">
                            <label class="label">
                                <span class="label-text font-semibold">Name</span>
                                <span class="label-text-alt text-error">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="input input-bordered w-full @error('name') input-error @enderror" required>
                            @error('name')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                            @enderror
                        </div>
                        <!-- Email -->
                        <div class="form-control w-full mb-4">
                            <label class="label">
                                <span class="label-text font-semibold">Email</span>
                                <span class="label-text-alt text-error">*</span>
                            </label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="input input-bordered w-full @error('email') input-error @enderror" required>
                            @error('email')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                            @enderror
                        </div>
                        <!-- Password -->
                        <div class="form-control w-full mb-4">
                            <label class="label">
                                <span class="label-text font-semibold">Password</span>
                                <span class="label-text-alt">Leave blank to keep current</span>
                            </label>
                            <input type="password" name="password" class="input input-bordered w-full @error('password') input-error @enderror">
                            @error('password')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                            @enderror
                        </div>
                        <!-- Password Confirmation -->
                        <div class="form-control w-full mb-4">
                            <label class="label">
                                <span class="label-text font-semibold">Confirm Password</span>
                            </label>
                            <input type="password" name="password_confirmation" class="input input-bordered w-full">
                        </div>
                        <!-- Roles -->
                        <div class="form-control w-full mb-6">
                            <label class="label">
                                <span class="label-text font-semibold">Roles</span>
                                <span class="label-text-alt text-error">*</span>
                            </label>
                            <select name="roles[]" class="select select-bordered w-full" multiple required>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" {{ in_array($role->id, old('roles', $userRole)) ? 'selected' : '' }}>{{ $role->name }}</option>
                                @endforeach
                            </select>
                            @error('roles')
                            <label class="label">
                                <span class="label-text-alt text-error">{{ $message }}</span>
                            </label>
                            @enderror
                        </div>
                        <!-- Form Actions -->
                        <div class="flex justify-end space-x-4">
                            <a href="{{ route('users.index') }}" class="btn btn-outline">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                {!! material_icon('edit', 'text-lg mr-2') !!}
                                Update User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
