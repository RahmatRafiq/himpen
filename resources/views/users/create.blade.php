<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-base-content leading-tight">
                {{ __('Create User') }}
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
                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf
                        <!-- Name -->
                        <div class="form-control w-full mb-4">
                            <label class="label">
                                <span class="label-text font-semibold">Name</span>
                                <span class="label-text-alt text-error">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}" class="input input-bordered w-full @error('name') input-error @enderror" required>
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
                            <input type="email" name="email" value="{{ old('email') }}" class="input input-bordered w-full @error('email') input-error @enderror" required>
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
                                <span class="label-text-alt text-error">*</span>
                            </label>
                            <input type="password" name="password" class="input input-bordered w-full @error('password') input-error @enderror" required>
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
                                <span class="label-text-alt text-error">*</span>
                            </label>
                            <input type="password" name="password_confirmation" class="input input-bordered w-full" required>
                        </div>
                        <!-- Roles -->
                        <div class="form-control w-full mb-6">
                            <label class="label">
                                <span class="label-text font-semibold">Roles</span>
                                <span class="label-text-alt text-error">*</span>
                            </label>
                            <select name="roles[]" class="select select-bordered w-full" multiple required>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" {{ (collect(old('roles'))->contains($role->id)) ? 'selected' : '' }}>{{ $role->name }}</option>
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
                                {!! material_icon('person_add', 'text-lg mr-2') !!}
                                Create User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
