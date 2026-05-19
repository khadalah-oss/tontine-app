@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-3xl font-bold">🔒 Gestion des Utilisateurs</h1>
        <p class="text-gray-500 mt-1">{{ $users->count() }} utilisateur(s) enregistré(s)</p>
    </div>
    <a href="{{ route('register') }}" class="btn btn-primary">+ Nouvel utilisateur</a>
</div>

<div class="card bg-base-100 shadow-xl">
    <div class="card-body">
        <table class="table table-zebra">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Créé le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="avatar placeholder">
                                <div class="bg-primary text-primary-content rounded-full w-8">
                                    <span class="text-xs">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                </div>
                            </div>
                            {{ $user->name }}
                            @if($user->id === auth()->id())
                                <span class="badge badge-info badge-sm">Vous</span>
                            @endif
                        </div>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if($user->isAdmin())
                            <span class="badge badge-error">👑 Admin</span>
                        @else
                            <span class="badge badge-info">👤 User</span>
                        @endif
                    </td>
                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                    <td>
                        <div class="flex gap-2">
                            {{-- Changer le rôle --}}
                            <form action="{{ route('admin.updateRole', $user) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <select name="role" class="select select-sm select-bordered" onchange="this.form.submit()">
                                    <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>👤 User</option>
                                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>👑 Admin</option>
                                </select>
                            </form>

                            {{-- Supprimer --}}
                            @if($user->id !== auth()->id())
                                <form action="{{ route('admin.destroy', $user) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-error" onclick="return confirm('Supprimer cet utilisateur ?')">🗑</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-8 text-gray-400">Aucun utilisateur</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
