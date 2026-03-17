@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100">
    <div class="bg-[#1a2c5b] border-b-4 border-[#c8a84b] shadow-lg">
        <div class="w-full px-4 sm:px-6 lg:px-8 py-4">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#c8a84b]">Administration</p>
            <p class="text-white font-bold text-lg leading-tight mt-0.5">Roles</p>
            <p class="text-blue-200 text-[11px]">Manage roles and their permissions.</p>
        </div>
    </div>

    <div class="bg-white border-b border-gray-200 shadow-sm">
        <div class="w-full px-4 sm:px-6 lg:px-8 py-2 flex items-center gap-2 text-xs text-gray-500">
            <a href="{{ route('dashboard') }}" class="hover:text-[#1a2c5b]">Home</a>
            <span>&rsaquo;</span>
            <span class="text-[#1a2c5b] font-semibold">Roles</span>
        </div>
    </div>

    <div class="w-full px-4 py-6 sm:px-6 lg:px-8">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-gray-600">Total roles: <strong>{{ $roles->count() }}</strong></p>
            <a href="{{ route('roles.create') }}" class="inline-flex w-full items-center justify-center rounded bg-[#1a2c5b] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:bg-[#16306d] sm:w-auto">
                Create Role
            </a>
        </div>

        <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-500">Name</th>
                        <th class="px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-500">Label</th>
                        <th class="px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-500">Permissions</th>
                        <th class="px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-gray-500">Users</th>
                        <th class="px-4 py-3 text-right text-[11px] font-bold uppercase tracking-wider text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($roles as $role)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm font-semibold text-gray-800">{{ $role->name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $role->label }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $role->permissions->pluck('label')->join(', ') }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $role->users->count() }}</td>
                            <td class="px-4 py-3 text-right text-sm">
                                <a href="{{ route('roles.edit', $role) }}" class="text-[#1a2c5b] hover:text-[#16306d] font-semibold">Edit</a>
                                @if($role->users->isEmpty())
                                    <form method="POST" action="{{ route('roles.destroy', $role) }}" class="inline ml-4" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">No roles found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection