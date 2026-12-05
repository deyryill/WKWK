<nav id="mainHeader" class="navbar bg-dark px-4 py-3 fixed-top shadow-sm">
  <div class="container-fluid px-0">
    <div class="d-flex align-items-center gap-3">
      <a class="navbar-brand fw-bold text-white fs-3 font-monospace m-0" href="{{ route('home') }}">WK</a>
      <a href="{{ route('explore') }}" class="btn btn-outline-info btn-sm rounded-2 px-3 fw-semibold font-monospace">
        <i class="bi bi-grid me-1"></i>Semua
      </a>
    </div>
    @auth
      <div class="d-flex align-items-center gap-2">
        <button class="btn btn-outline-light rounded-2 px-2 py-1" type="button" data-bs-toggle="modal" data-bs-target="#modalBuatPost" title="Buat Postingan" aria-label="Buat Postingan">
          <i class="bi bi-plus-lg fs-4 text-light"></i>
        </button>
        <div id="userMenuWrapper" class="position-relative font-monospace">
          <button id="btnUserMenu" class="btn btn-outline-info rounded-2 px-2 py-1" type="button" aria-expanded="false" title="Menu" aria-label="Menu">
            <i class="bi bi-list fs-4 text-info"></i>
          </button>
          <div id="userMenuPopup" class="d-none position-absolute end-0 top-100 mt-2 bg-dark border border-secondary rounded-2 p-3 shadow z-3" style="min-width: 240px;">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="rounded-circle bg-info bg-opacity-25 text-info d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                <i class="bi bi-person-fill fs-3"></i>
              </div>
              <div class="overflow-hidden">
                <div class="text-white fw-bold fs-6 text-truncate">{{ Auth::user()->name }}</div>
                <div class="text-light small text-truncate">{{ Auth::user()->role == 1 ? 'Moderator' : 'Member' }}</div>
              </div>
            </div>
            <ul class="list-unstyled mb-2">
              <li><a class="d-block py-1 text-white text-decoration-none" href="{{ route('profile') }}">Profil</a></li>
              @if ((int) Auth::user()->role === 1)
                <li><a class="d-block py-1 text-info fw-semibold text-decoration-none" href="{{ route('admin.dashboard') }}">Admin Panel</a></li>
              @endif
            </ul>
            <hr class="border-secondary my-2">
            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit" class="btn btn-danger fw-semibold w-100 rounded-2 py-1">Log Out</button>
            </form>
          </div>
        </div>
      </div>
    @else
      <div class="d-flex gap-2">
        <a href="{{ route('register') }}" class="btn btn-outline-info rounded-2 px-3 fw-semibold font-monospace">Sign Up</a>
        <a href="{{ route('login') }}" class="btn btn-info text-white rounded-2 px-3 fw-semibold font-monospace">Login</a>
      </div>
    @endauth
  </div>
</nav>
<div class="modal fade" id="modalBuatPost" tabindex="-1" aria-labelledby="modalBuatPostLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark text-white border-secondary font-monospace">
      <div class="modal-header border-secondary">
        <h5 class="modal-title" id="modalBuatPostLabel">Buat Postingan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="{{ route('confess.store') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-2">
            <input type="text" name="judul" class="form-control bg-black text-white border-secondary rounded-1 shadow-none" placeholder="Judul pikiranmu..." required>
          </div>
          <div class="mb-2">
            <textarea name="konten" rows="4" class="form-control bg-black text-white border-secondary rounded-1 shadow-none" placeholder="Bagikan pikiranmu..." required></textarea>
            <div class="form-check mt-2">
              <input class="form-check-input" type="checkbox" name="anonymous" value="1" id="postAnon">
              <label class="form-check-label small text-light" for="postAnon">Kirim sebagai Anonim</label>
            </div>
          </div>
        </div>
        <div class="modal-footer border-secondary">
          <button type="button" class="btn btn-outline-secondary rounded-2" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-info text-white fw-semibold rounded-2">Kirim</button>
        </div>
      </form>
    </div>
  </div>
</div>