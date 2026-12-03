@extends('layouts.app')
@section('title', 'Profil - WKWK')
@section('content')
@php
  $userPosts = $posts ?? [
    ['id' => 101, 'author' => 'Anda', 'body' => 'Catatan opini pertama yang ditulis oleh pengguna untuk dibagikan pada ruang diskusi komunitas.', 'persen' => '67% user setuju'],
    ['id' => 102, 'author' => 'Anda', 'body' => 'Catatan opini kedua yang ditulis oleh pengguna sebagai lanjutan topik diskusi sebelumnya.', 'persen' => '67% user setuju'],
  ];
@endphp
<main class="container my-4 pt-3 font-monospace" style="max-width: 720px;">
  <section class="card bg-dark border-0 rounded-2 p-3 p-md-4 mb-3 shadow">
    <div class="d-flex align-items-center gap-4">
      <div class="rounded-circle bg-info bg-opacity-25 text-info d-flex align-items-center justify-content-center flex-shrink-0" style="width: 84px; height: 84px;">
        <i class="bi bi-person-fill" style="font-size: 3.25rem;"></i>
      </div>
      <div class="overflow-hidden">
        <h4 class="text-white fw-bold mb-1 text-truncate" id="displayUsername">{{ Auth::user()->name ?? 'Username' }}</h4>
        <div class="text-light small">{{ Auth::user()->role ?? 'Member' }}</div>
        <div class="text-secondary small">{{ Auth::user()?->created_at?->format('d M Y') ?? 'Waktu buat' }}</div>
      </div>
    </div>
  </section>
  <section class="card bg-dark border-0 rounded-2 p-3 p-md-4 mb-4 shadow">
    <form id="profileEditForm" action="#" method="POST">
      @csrf
      <div class="row g-3 align-items-center">
        <div class="col-12 col-sm-8 d-flex flex-column gap-2">
          <div class="input-group bg-black rounded-1">
            <span class="input-group-text bg-black border-0 text-light"><i class="bi bi-pencil-fill small"></i></span>
            <input type="text" id="editUsername" name="name" class="form-control bg-black text-white border-0 shadow-none py-2" placeholder="Ubah Username" value="{{ old('name', Auth::user()->name ?? '') }}">
          </div>
          <div class="input-group bg-black rounded-1">
            <span class="input-group-text bg-black border-0 text-light"><i class="bi bi-pencil-fill small"></i></span>
            <input type="email" id="editEmail" name="email" class="form-control bg-black text-white border-0 shadow-none py-2" placeholder="Ubah Email" value="{{ old('email', Auth::user()->email ?? '') }}">
          </div>
          <div class="input-group bg-black rounded-1">
            <span class="input-group-text bg-black border-0 text-light"><i class="bi bi-pencil-fill small"></i></span>
            <input type="password" id="editPassword" name="password" class="form-control bg-black text-white border-0 shadow-none py-2" placeholder="Ubah Password">
          </div>
        </div>
        <div class="col-12 col-sm-4 d-flex flex-sm-column justify-content-end align-items-center gap-2">
          <button type="submit" class="btn btn-success text-black fw-semibold px-4 py-2 rounded-2" style="min-width: 110px;">Ubah</button>
          <button type="reset" id="btnCancelEdit" class="btn btn-outline-danger fw-semibold px-4 py-2 rounded-2" style="min-width: 110px;">Batal</button>
        </div>
      </div>
    </form>
  </section>
  <section class="card bg-dark border-0 rounded-2 p-3 p-md-4 shadow">
    <div id="stickySearchBar" class="sticky-top bg-dark pt-2 pb-2 z-2">
      <div class="input-group bg-black p-1 rounded-1">
        <span class="input-group-text bg-black border-0 text-info"><i class="bi bi-search"></i></span>
        <input id="searchInput" type="text" class="form-control bg-black text-white border-0 shadow-none" placeholder="Search">
      </div>
      <hr class="border-secondary mt-3 mb-0">
    </div>
    <div id="contentList" class="mt-3">
      @foreach ($userPosts as $post)
        @php $postId = (int) $post['id']; @endphp
        <article class="content-item card bg-black border-0 rounded-2 p-3 p-md-4 mb-3">
          <h5 class="text-white fw-semibold mb-3">{{ $post['author'] }}</h5>
          <p class="text-light small lh-base mb-4">{{ $post['body'] }}</p>
          <div class="d-flex justify-content-end align-items-center gap-3">
            <span class="text-light small">{{ $post['persen'] }}</span>
            <input type="radio" class="btn-check reaction-radio" name="reaction_{{ $postId }}" id="like_{{ $postId }}" data-post="{{ $postId }}" data-type="like" autocomplete="off">
            <label class="btn btn-link p-0 text-success text-decoration-none" for="like_{{ $postId }}" title="Like">
              <i id="icon_like_{{ $postId }}" class="bi bi-hand-thumbs-up fs-5"></i>
            </label>
            <input type="radio" class="btn-check reaction-radio" name="reaction_{{ $postId }}" id="dislike_{{ $postId }}" data-post="{{ $postId }}" data-type="dislike" autocomplete="off">
            <label class="btn btn-link p-0 text-danger text-decoration-none" for="dislike_{{ $postId }}" title="Dislike">
              <i id="icon_dislike_{{ $postId }}" class="bi bi-hand-thumbs-down fs-5"></i>
            </label>
          </div>
        </article>
      @endforeach
    </div>
  </section>
</main>
@endsection