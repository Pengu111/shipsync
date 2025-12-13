@extends('layouts.app')

@section('title', 'Users')

@section('content')
<div x-data="{ openCreate:false }">

  {{-- Header --}}
  <x-page-header title="Users" add-label="+ User" emit="open-create">
    <div class="bg-white p-4 rounded-lg shadow-sm">
      @if(count($users) > 0)
      <table class="w-full text-sm text-left text-gray-700 border-collapse">
        <thead class="bg-[#0B3B91] text-white">
          <tr>
            <th class="py-2 px-3 rounded-tl-lg">#</th>
            <th class="py-2 px-3">Name</th>
            <th class="py-2 px-3">Email</th>
            <th class="py-2 px-3">Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach($users as $index => $user)
          <tr class="border-b border-gray-200 hover:bg-gray-50">
            <td class="py-2 px-3">{{ $index + 1 }}</td>
            <td class="py-2 px-3 font-medium">{{ $user['name'] }}</td>
            <td class="py-2 px-3">{{ $user['email'] }}</td>
            <td class="py-2 px-3">
              @if($user['isActive'])
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                  Active
                </span>
              @else
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-gray-100 text-gray-600 text-xs font-semibold">
                  Inactive
                </span>
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
      @else
        <p class="text-gray-600">Belum ada data user.</p>
      @endif
    </div>
  </x-page-header>

  {{-- Trigger open modal --}}
  <div x-on:open-create.window="openCreate = true"></div>

  {{-- Modal Create User --}}
  <div x-show="openCreate" x-cloak x-transition.opacity
       class="fixed inset-0 z-50 flex items-center justify-center"
       @keydown.escape.window="openCreate=false">

    <div class="absolute inset-0 bg-black/40" @click="openCreate=false"></div>

    <div x-transition.scale
         class="relative z-10 w-full max-w-xl bg-white rounded-xl shadow-2xl">

      <div class="flex items-center justify-between px-6 py-4 border-b">
        <h3 class="text-lg font-semibold">Add New User</h3>
        <button class="p-1 rounded hover:bg-gray-100" @click="openCreate=false">✕</button>
      </div>

      <form action="{{ route('users.store') }}" method="POST" class="px-6 py-5 space-y-5">
        @csrf

        {{-- name --}}
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Name</label>
          <input type="text" name="name" value="{{ old('name') }}"
                 placeholder="Enter user name"
                 class="w-full bg-gray-100 text-gray-700 rounded-lg p-3
                        focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
          @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- email --}}
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
          <input type="email" name="email" value="{{ old('email') }}"
                 placeholder="Enter email address"
                 class="w-full bg-gray-100 text-gray-700 rounded-lg p-3
                        focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
          @error('email') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- password --}}
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
          <input type="password" name="password"
                 placeholder="Enter password"
                 class="w-full bg-gray-100 text-gray-700 rounded-lg p-3
                        focus:outline-none focus:ring-2 focus:ring-[#0B3B91] transition">
          @error('password') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end gap-3 pt-2">
          <button type="button"
                  class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50"
                  @click="openCreate=false">
            Cancel
          </button>
          <button type="submit"
                  class="px-4 py-2 rounded-lg bg-[#0B3B91] text-white hover:bg-[#092E6E]">
            Create User
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
