@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100">
    <div class="bg-[#1a2c5b] border-b-4 border-[#c8a84b] shadow-lg">
        <div class="w-full px-4 sm:px-6 lg:px-8 py-4">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#c8a84b]">Administration</p>
            <p class="text-white font-bold text-lg leading-tight mt-0.5">Edit Role</p>
            <p class="text-blue-200 text-[11px]">Modify role details and permissions.</p>
        </div>
    </div>

    <div class="bg-white border-b border-gray-200 shadow-sm">
        <div class="w-full px-4 sm:px-6 lg:px-8 py-2 flex items-center gap-2 text-xs text-gray-500">
            <a href="{{ route('dashboard') }}" class="hover:text-[#1a2c5b]">Home</a>
            <span>&rsaquo;</span>
            <a href="{{ route('roles.index') }}" class="hover:text-[#1a2c5b]">Roles</a>
            <span>&rsaquo;</span>
            <span class="text-[#1a2c5b] font-semibold">Edit</span>
        </div>
    </div>

    <div class="w-full px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl rounded-lg border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-6 py-4">
                <h1 class="text-sm font-bold uppercase tracking-widest text-gray-700">Edit Role Details</h1>
            </div>

            <form method="POST" action="{{ route('roles.update', $role) }}" class="space-y-5 px-6 py-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-widest text-gray-600">Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $role->name) }}" required
                           class="mt-1 block w-full rounded border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-[#1a2c5b] focus:ring-[#1a2c5b]">
                    <p class="mt-1 text-xs text-gray-500">A unique identifier for the role (e.g., cms, admin).</p>
                </div>

                <div>
                    <label for="label" class="block text-xs font-bold uppercase tracking-widest text-gray-600">Label</label>
                    <input id="label" name="label" type="text" value="{{ old('label', $role->label) }}" required
                           class="mt-1 block w-full rounded border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-[#1a2c5b] focus:ring-[#1a2c5b]">
                    <p class="mt-1 text-xs text-gray-500">A human-readable name for the role (e.g., CMS, Administrator).</p>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-gray-600">Permissions</label>
                    <p class="mt-1 text-xs text-gray-500 mb-3">Select the permissions this role should have access to.</p>
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                        @foreach($permissions as $permission)
                            <div class="flex items-center">
                                <input id="permission-{{ $permission->id }}" name="permissions[]" type="checkbox" value="{{ $permission->id }}"
                                       @checked($role->permissions->contains($permission)) 
                                       class="rounded border-gray-300 text-[#1a2c5b] shadow-sm focus:border-[#1a2c5b] focus:ring-[#1a2c5b]">
                                <label for="permission-{{ $permission->id }}" class="ml-2 block text-sm text-gray-700">
                                    {{ $permission->label }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center justify-end gap-4 border-t border-gray-200 pt-5">
                    <a href="{{ route('roles.index') }}" class="rounded bg-gray-200 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-gray-700 hover:bg-gray-300">Cancel</a>
                    <button type="submit" class="rounded bg-[#1a2c5b] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:bg-[#16306d]">Update Role</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection