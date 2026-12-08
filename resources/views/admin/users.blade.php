@extends('layouts.app_shop')

@section('content')
<h1 class="text-2xl font-bold mb-4">Manajemen Pengguna & Hak Akses</h1>

<div class="bg-white p-5 rounded shadow overflow-x-auto">
    <table class="w-full text-sm text-left border-collapse">
        <thead>
            <tr class="border-b bg-stone-50">
                <th class="p-2">Nama</th>
                <th class="p-2">Email</th>
                <th class="p-2">Role</th>
                <th class="p-2">Status Aktif</th>
                <th class="p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr class="border-b">
                    <form method="POST" action="{{ route('admin.users.update', $user) }}">
                        @csrf
                        @method('PATCH')
                        <td class="p-2 font-medium">{{ $user->name }}</td>
                        <td class="p-2">{{ $user->email }}</td>
                        <td class="p-2">
                            <select name="role" class="rounded border-stone-300 text-xs">
                                <option value="customer" @selected($user->role === 'customer')>customer</option>
                                <option value="admin" @selected($user->role === 'admin')>admin</option>
                            </select>
                        </td>
                        <td class="p-2">
                            <input type="checkbox" name="is_active" value="1" @checked($user->is_active)>
                        </td>
                        <td class="p-2">
                            <button type="submit" class="bg-amber-700 text-white px-2.5 py-1 rounded text-xs">Simpan</button>
                        </td>
                    </form>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection