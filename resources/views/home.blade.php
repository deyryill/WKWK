@extends('layouts.app')

@section('title', 'WKWK - Berbagi Pikiran')

@section('content')
<main class="container my-4 pt-3 font-monospace" style="max-width: 720px;">
  <div class="text-center mb-5">
    <h1 class="display-5 fw-bold text-white mb-3">Welcome {{ Auth::check() ? Auth::user()->name : 'Guest' }}</h1>
    <p class="text-light small mx-auto lh-base" style="max-width: 540px;">
      WKWK adalah ruang bagi pengguna untuk saling bertukar pikiran.<br>
      Harap bijak saat menyampaikan pendapat dan saling menghargai sesama pengguna. :3
    </p>
  </div>

  <div class="card bg-dark border-0 rounded-2 p-3 p-md-4 shadow">
    <div id="stickySearchBar" class="sticky-top bg-dark pt-2 pb-2 z-2">
    <form action="{{ route('home') }}" method="GET" class="input-group bg-black p-1 rounded-1">
      <button type="submit" class="input-group-text bg-black border-0 text-info" title="Cari di database">
        <i class="bi bi-search"></i>
      </button>
      <input id="searchInput" type="text" name="q" value="{{ $search ?? '' }}" class="form-control bg-black text-white border-0 shadow-none" placeholder="Search (tekan Enter untuk cari semua)...">
      @if (!empty($search))
        <a href="{{ route('home') }}" class="btn btn-link text-secondary text-decoration-none px-2" title="Reset">
          <i class="bi bi-x-lg"></i>
        </a>
      @endif
    </form>
    <hr class="border-secondary mt-3 mb-0">
  </div>

    <div id="contentList" class="mt-3">
      @foreach ($posts as $item)
        @php $postId = (int) $item['id']; @endphp
        <article class="content-item card bg-black border-0 rounded-2 p-3 p-md-4 mb-3">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="text-white fw-semibold m-0">{{ $item['author'] }}</h5>

            @auth
              @if ((string) auth()->user()->role === '1')
                <div class="position-relative delete-popup-wrapper">
                  <button type="button" class="btn btn-link p-0 text-danger text-decoration-none btn-delete-trigger" data-post-id="{{ $postId }}" aria-expanded="false" title="Hapus Postingan" aria-label="Hapus Postingan">
                    <i class="bi bi-trash fs-5"></i>
                  </button>

                  <div class="delete-confirm-popup d-none position-absolute end-0 top-100 mt-2 bg-dark border border-secondary rounded-2 p-2 shadow z-3" style="min-width: 140px;">
                    <div class="d-flex flex-column gap-2">
                      <button type="button" class="btn btn-outline-info btn-sm fw-semibold rounded-2 btn-cancel-delete">
                        Batal
                      </button>
                      <button type="button" class="btn btn-danger btn-sm fw-semibold rounded-2 btn-confirm-delete" data-post-id="{{ $postId }}">
                        Hapus
                      </button>
                    </div>
                  </div>
                </div>
              @endif
            @endauth
          </div>

          <h6 class="text-white fw-semibold mb-2">{{ $item['title'] }}</h6>
          <p class="text-light small lh-base mb-4">{{ $item['body'] }}</p>

          <div class="d-flex justify-content-end align-items-center gap-3">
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
      @endforeach
    </div>

    <div class="text-center mt-3">
      <a href="{{ route('explore') }}" class="btn btn-outline-info fw-semibold rounded-2 px-4">
        Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
      </a>
    </div>
  </div>
</main>
@endsection