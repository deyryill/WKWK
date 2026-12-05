@extends('layouts.app')

@section('title', 'Admin Panel - WKWK')

@section('content')
<main class="container my-4 pt-3 font-monospace" style="max-width: 960px;">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="text-white fw-bold mb-1">Admin / Moderator Panel</h2>
      <p class="text-secondary small mb-0">Kelola semua confession dan akun pengguna.</p>
    </div>
    <button class="btn btn-info text-white fw-semibold rounded-2" data-bs-toggle="modal" data-bs-target="#modalAddUser">
      <i class="bi bi-person-plus"></i> Tambah User
    </button>
  </div>

  @if (session('success'))
    <div class="alert alert-success py-2">{{ session('success') }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger py-2">{{ session('error') }}</div>
  @endif
  @if ($errors->any())
    <div class="alert alert-danger py-2 mb-3">
      <ul class="mb-0 small">
        @foreach ($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <ul class="nav nav-tabs border-secondary mb-3" role="tablist">
    <li class="nav-item">
      <button class="nav-link active text-info bg-dark border-secondary" data-bs-toggle="tab" data-bs-target="#tabConfess" type="button">
        Confessions ({{ $confessions->count() }})
      </button>
    </li>
    <li class="nav-item">
      <button class="nav-link text-light bg-dark border-secondary" data-bs-toggle="tab" data-bs-target="#tabUsers" type="button">
        Users ({{ $users->count() }})
      </button>
    </li>
  </ul>

  <div class="tab-content">
    {{-- TAB 1: CONFESSIONS --}}
    <div class="tab-pane fade show active" id="tabConfess">
      <div class="card bg-dark border-0 rounded-2 p-3 shadow">
        <div class="table-responsive">
          <table class="table table-dark table-hover align-middle small mb-0">
            <thead>
              <tr class="text-secondary">
                <th>ID</th>
                <th>Penulis</th>
                <th>Judul &amp; Isi</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($confessions as $c)
                <tr>
                  <td>#{{ $c->id_confess }}</td>
                  <td>
                    @if ($c->user_id === null || (int) $c->topic === 0)
                      <span class="text-info">Anonim</span>
                      @if ($c->user)
                        <div class="text-secondary" style="font-size: 0.75rem;">({{ $c->user->name }})</div>
                      @endif
                    @else
                      {{ $c->user?->name ?? 'Anonim' }}
                    @endif
                  </td>
                  <td style="max-width: 380px;">
                    <div class="fw-semibold text-white">{{ $c->title }}</div>
                    <div class="text-light text-truncate">{{ $c->content }}</div>
                  </td>
                  <td class="text-end text-nowrap">
                    <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#editConfess{{ $c->id_confess }}">Edit</button>

                    <form action="{{ route('admin.confess.destroy', $c->id_confess) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus confession ini?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                  </td>
                </tr>

                {{-- Modal Edit Confession --}}
                <div class="modal fade" id="editConfess{{ $c->id_confess }}" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content bg-dark text-white border-secondary">
                      <div class="modal-header border-secondary">
                        <h5 class="modal-title">Edit Confession #{{ $c->id_confess }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                      </div>
                      <form action="{{ route('admin.confess.update', $c->id_confess) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="modal-body">
                          <div class="mb-2">
                            <label class="form-label small">Judul</label>
                            <input type="text" name="title" value="{{ $c->title }}" class="form-control bg-black text-white border-secondary" required>
                          </div>
                          <div class="mb-2">
                            <label class="form-label small">Isi</label>
                            <textarea name="content" rows="4" class="form-control bg-black text-white border-secondary" required>{{ $c->content }}</textarea>
                          </div>
                        </div>
                        <div class="modal-footer border-secondary">
                          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                          <button type="submit" class="btn btn-info text-white">Simpan</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

    {{-- TAB 2: USERS --}}
    <div class="tab-pane fade" id="tabUsers">
      <div class="card bg-dark border-0 rounded-2 p-3 shadow">
        <div class="table-responsive">
          <table class="table table-dark table-hover align-middle small mb-0">
            <thead>
              <tr class="text-secondary">
                <th>ID</th>
                <th>Nama &amp; Email</th>
                <th>Role</th>
                <th>Post</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($users as $u)
                <tr>
                  <td>#{{ $u->id_user }}</td>
                  <td>
                    <div class="fw-semibold text-white">{{ $u->name }}</div>
                    <div class="text-secondary">{{ $u->email }}</div>
                  </td>
                  <td>
                    <span class="badge {{ (int) $u->role === 1 ? 'bg-info text-dark' : 'bg-secondary' }}">
                      {{ (int) $u->role === 1 ? 'Moderator' : 'Member' }}
                    </span>
                  </td>
                  <td>{{ $u->confessions_count }}</td>
                  <td class="text-end text-nowrap">
                    <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#editUser{{ $u->id_user }}">Edit</button>

                    @if ((int) $u->id_user !== (int) Auth::id())
                      <form action="{{ route('admin.user.destroy', $u->id_user) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                      </form>
                    @endif
                  </td>
                </tr>

                {{-- Modal Edit User --}}
                <div class="modal fade" id="editUser{{ $u->id_user }}" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content bg-dark text-white border-secondary">
                      <div class="modal-header border-secondary">
                        <h5 class="modal-title">Edit User #{{ $u->id_user }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                      </div>
                      <form action="{{ route('admin.user.update', $u->id_user) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="modal-body">
                          <div class="mb-2">
                            <label class="form-label small">Nama</label>
                            <input type="text" name="name" value="{{ $u->name }}" class="form-control bg-black text-white border-secondary" required>
                          </div>
                          <div class="mb-2">
                            <label class="form-label small">Email</label>
                            <input type="email" name="email" value="{{ $u->email }}" class="form-control bg-black text-white border-secondary" required>
                          </div>
                          <div class="mb-2">
                            <label class="form-label small">Role</label>
                            <select name="role" class="form-select bg-black text-white border-secondary">
                              <option value="0" {{ (int) $u->role === 0 ? 'selected' : '' }}>Member</option>
                              <option value="1" {{ (int) $u->role === 1 ? 'selected' : '' }}>Moderator</option>
                            </select>
                          </div>
                          <div class="mb-2">
                            <label class="form-label small">Password Baru (opsional)</label>
                            <input type="password" name="password" class="form-control bg-black text-white border-secondary" placeholder="Kosongkan jika tidak diubah">
                          </div>
                        </div>
                        <div class="modal-footer border-secondary">
                          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                          <button type="submit" class="btn btn-info text-white">Simpan</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>

{{-- Modal Tambah User --}}
<div class="modal fade" id="modalAddUser" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark text-white border-secondary font-monospace">
      <div class="modal-header border-secondary">
        <h5 class="modal-title">Tambah User Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('admin.user.store') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-2">
            <input type="text" name="name" class="form-control bg-black text-white border-secondary" placeholder="Username" required>
          </div>
          <div class="mb-2">
            <input type="email" name="email" class="form-control bg-black text-white border-secondary" placeholder="Email" required>
          </div>
          <div class="mb-2">
            <input type="password" name="password" class="form-control bg-black text-white border-secondary" placeholder="Password (min. 8 karakter)" required>
          </div>
          <div class="mb-2">
            <select name="role" class="form-select bg-black text-white border-secondary">
              <option value="0">Member</option>
              <option value="1">Moderator</option>
            </select>
          </div>
        </div>
        <div class="modal-footer border-secondary">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-info text-white">Tambah</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection