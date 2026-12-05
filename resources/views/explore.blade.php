@extends('layouts.app')

@section('title', 'Semua Pikiran - WKWK')

@section('content')
<main class="container-fluid my-4 pt-3 px-3 px-md-4 font-monospace">
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
      <h2 class="text-white fw-bold mb-1">Semua Pikiran</h2>
      <p class="text-secondary small mb-0">Menampilkan {{ $posts->firstItem() ?? 0 }}–{{ $posts->lastItem() ?? 0 }} dari {{ $posts->total() }} postingan.</p>
    </div>

    <form action="{{ route('explore') }}" method="GET" class="d-flex" style="max-width: 340px; width: 100%;">
      <div class="input-group bg-black p-1 rounded-1 border border-secondary">
        <span class="input-group-text bg-black border-0 text-info"><i class="bi bi-search"></i></span>
        <input id="searchInput" type="text" name="q" value="{{ $search }}" class="form-control bg-black text-white border-0 shadow-none" placeholder="Cari semua post...">
        @if ($search !== '')
          <a href="{{ route('explore') }}" class="btn btn-link text-secondary text-decoration-none px-2" title="Reset"><i class="bi bi-x-lg"></i></a>
        @endif
      </div>
    </form>
  </div>

  <div class="card bg-dark border-0 rounded-2 p-3 p-md-4 shadow">
    @if ($posts->isEmpty())
      <div class="p-5 text-center text-secondary">
        Tidak ada postingan ditemukan.
      </div>
    @else
      <div id="contentList" data-layout="grid" class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-3">
        @foreach ($posts as $item)
          @php $postId = (int) $item['id']; @endphp
          <div class="col">
            <article class="content-item card bg-black border-0 rounded-2 p-3 p-md-4 h-100 d-flex flex-column">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="text-white fw-semibold m-0 text-truncate">{{ $item['author'] }}</h6>

                @auth
                  @if ((string) auth()->user()->role === '1')
                    <div class="position-relative delete-popup-wrapper">
                      <button type="button" class="btn btn-link p-0 text-danger text-decoration-none btn-delete-trigger" data-post-id="{{ $postId }}" aria-expanded="false" title="Hapus Postingan">
                        <i class="bi bi-trash fs-6"></i>
                      </button>
                      <div class="delete-confirm-popup d-none position-absolute end-0 top-100 mt-2 bg-dark border border-secondary rounded-2 p-2 shadow z-3" style="min-width: 130px;">
                        <div class="d-flex flex-column gap-2">
                          <button type="button" class="btn btn-outline-info btn-sm fw-semibold rounded-2 btn-cancel-delete">Batal</button>
                          <button type="button" class="btn btn-danger btn-sm fw-semibold rounded-2 btn-confirm-delete" data-post-id="{{ $postId }}">Hapus</button>
                        </div>
                      </div>
                    </div>
                  @endif
                @endauth
              </div>

              <h6 class="text-info fw-semibold mb-2">{{ $item['title'] }}</h6>
              <p class="text-light small lh-base mb-4 flex-grow-1">{{ $item['body'] }}</p>

              <div class="d-flex justify-content-end align-items-center gap-3 mt-auto">
                <span class="text-light small reaction-percent">{{ $item['persen'] }}</span>

                <input type="radio" class="btn-check reaction-radio" name="reaction_{{ $postId }}" id="like_{{ $postId }}" data-post="{{ $postId }}" data-type="like" autocomplete="off" {{ ($item['user_reaction'] ?? null) === '1' ? 'checked' : '' }}>
                <label class="btn btn-link p-0 text-success text-decoration-none" for="like_{{ $postId }}" title="Like">
                  <i id="icon_like_{{ $postId }}" class="bi {{ ($item['user_reaction'] ?? null) === '1' ? 'bi-hand-thumbs-up-fill' : 'bi-hand-thumbs-up' }} fs-5"></i>
                </label>

                <input type="radio" class="btn-check reaction-radio" name="reaction_{{ $postId }}" id="dislike_{{ $postId }}" data-post="{{ $postId }}" data-type="dislike" autocomplete="off" {{ ($item['user_reaction'] ?? null) === '0' ? 'checked' : '' }}>
                <label class="btn btn-link p-0 text-danger text-decoration-none" for="dislike_{{ $postId }}" title="Dislike">
                  <i id="icon_dislike_{{ $postId }}" class="bi {{ ($item['user_reaction'] ?? null) === '0' ? 'bi-hand-thumbs-down-fill' : 'bi-hand-thumbs-down' }} fs-5"></i>
                </label>
              </div>
            </article>
          </div>
        @endforeach
      </div>

      @if ($posts->hasPages())
        <nav id="explorePagination" class="mt-4 d-flex justify-content-center" aria-label="Navigasi halaman">
          <ul class="pagination pagination-sm flex-wrap mb-0">
            <li class="page-item {{ $posts->onFirstPage() ? 'disabled' : '' }}">
              <a class="page-link bg-black text-info border-secondary" href="{{ $posts->previousPageUrl() ?? '#' }}">&laquo; Prev</a>
            </li>

            @for ($page = 1; $page <= $posts->lastPage(); $page++)
              <li class="page-item {{ $page === $posts->currentPage() ? 'active' : '' }}">
                <a class="page-link {{ $page === $posts->currentPage() ? 'bg-info text-dark border-info fw-bold' : 'bg-black text-light border-secondary' }}" href="{{ $posts->url($page) }}">
                  {{ $page }}
                </a>
              </li>
            @endfor

            <li class="page-item {{ !$posts->hasMorePages() ? 'disabled' : '' }}">
              <a class="page-link bg-black text-info border-secondary" href="{{ $posts->nextPageUrl() ?? '#' }}">Next &raquo;</a>
            </li>
          </ul>
        </nav>
      @endif
    @endif
  </div>
</main>
@endsection