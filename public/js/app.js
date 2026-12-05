const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

document.addEventListener('DOMContentLoaded', function () {
  const header = document.getElementById('mainHeader');
  const searchBar = document.getElementById('stickySearchBar');
  const searchInput = document.getElementById('searchInput');
  const contentList = document.getElementById('contentList');
  const explorePagination = document.getElementById('explorePagination');

  let lastScrollTop = window.pageYOffset || document.documentElement.scrollTop;
  const headerHeight = header ? header.offsetHeight : 76;

  if (header) {
    header.style.transition = 'top 0.25s ease-in-out';
    header.style.top = '0px';
  }

  if (searchBar) {
    searchBar.style.transition = 'top 0.25s ease-in-out';
    searchBar.style.top = headerHeight + 'px';
  }

  window.addEventListener('scroll', function () {
    const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
    if (currentScroll > lastScrollTop && currentScroll > 60) {
      if (header) header.style.top = '-' + headerHeight + 'px';
      if (searchBar) searchBar.style.top = '0px';
    } else {
      if (header) header.style.top = '0px';
      if (searchBar) searchBar.style.top = headerHeight + 'px';
    }
    lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
  }, { passive: true });

  function escapeHtml(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function renderCard(item, isModerator, isGrid) {
    const postId = Number(item.id);
    const liked = item.user_reaction === '1';
    const disliked = item.user_reaction === '0';

    const deleteHtml = isModerator ? `
      <div class="position-relative delete-popup-wrapper">
        <button type="button" class="btn btn-link p-0 text-danger text-decoration-none btn-delete-trigger" data-post-id="${postId}" aria-expanded="false" title="Hapus Postingan">
          <i class="bi bi-trash ${isGrid ? 'fs-6' : 'fs-5'}"></i>
        </button>
        <div class="delete-confirm-popup d-none position-absolute end-0 top-100 mt-2 bg-dark border border-secondary rounded-2 p-2 shadow z-3" style="min-width: 130px;">
          <div class="d-flex flex-column gap-2">
            <button type="button" class="btn btn-outline-info btn-sm fw-semibold rounded-2 btn-cancel-delete">Batal</button>
            <button type="button" class="btn btn-danger btn-sm fw-semibold rounded-2 btn-confirm-delete" data-post-id="${postId}">Hapus</button>
          </div>
        </div>
      </div>` : '';

    const cardHtml = `
      <article class="content-item card bg-black border-0 rounded-2 p-3 p-md-4 ${isGrid ? 'h-100 d-flex flex-column' : 'mb-3'}">
        <div class="d-flex justify-content-between align-items-center ${isGrid ? 'mb-2' : 'mb-3'}">
          <h5 class="text-white fw-semibold m-0 text-truncate">${escapeHtml(item.author)}</h5>
          ${deleteHtml}
        </div>
        <h6 class="${isGrid ? 'text-info' : 'text-white'} fw-semibold mb-2">${escapeHtml(item.title)}</h6>
        <p class="text-light small lh-base mb-4 ${isGrid ? 'flex-grow-1' : ''}">${escapeHtml(item.body)}</p>
        <div class="d-flex justify-content-end align-items-center gap-3 ${isGrid ? 'mt-auto' : ''}">
          <span class="text-light small reaction-percent">${escapeHtml(item.persen)}</span>
          <input type="radio" class="btn-check reaction-radio" name="reaction_${postId}" id="like_${postId}" data-post="${postId}" data-type="like" autocomplete="off" ${liked ? 'checked' : ''}>
          <label class="btn btn-link p-0 text-success text-decoration-none" for="like_${postId}" title="Like">
            <i id="icon_like_${postId}" class="bi ${liked ? 'bi-hand-thumbs-up-fill' : 'bi-hand-thumbs-up'} fs-5"></i>
          </label>
          <input type="radio" class="btn-check reaction-radio" name="reaction_${postId}" id="dislike_${postId}" data-post="${postId}" data-type="dislike" autocomplete="off" ${disliked ? 'checked' : ''}>
          <label class="btn btn-link p-0 text-danger text-decoration-none" for="dislike_${postId}" title="Dislike">
            <i id="icon_dislike_${postId}" class="bi ${disliked ? 'bi-hand-thumbs-down-fill' : 'bi-hand-thumbs-down'} fs-5"></i>
          </label>
        </div>
      </article>`;

    return isGrid ? `<div class="col">${cardHtml}</div>` : cardHtml;
  }

  if (searchInput && contentList) {
    const isGrid = contentList.getAttribute('data-layout') === 'grid';
    const initialGridHtml = isGrid ? contentList.innerHTML : null;
    let searchTimer = null;

    searchInput.addEventListener('input', function () {
      const keyword = this.value.trim();

      clearTimeout(searchTimer);
      searchTimer = setTimeout(async function () {
        if (isGrid && keyword === '' && initialGridHtml !== null) {
          contentList.innerHTML = initialGridHtml;
          if (explorePagination) explorePagination.classList.remove('d-none');
          return;
        }

        const res = await fetch('/confess/search?q=' + encodeURIComponent(keyword), {
          headers: { 'Accept': 'application/json' }
        });
        if (!res.ok) return;

        const data = await res.json();
        if (explorePagination) {
          explorePagination.classList.toggle('d-none', keyword !== '');
        }

        if (data.posts.length === 0) {
          contentList.innerHTML = '<div class="col-12 text-center text-secondary py-4">Tidak ada postingan ditemukan.</div>';
        } else {
          contentList.innerHTML = data.posts.map(item => renderCard(item, data.is_moderator, isGrid)).join('');
        }
      }, 250);
    });
  }

  const btnUserMenu = document.getElementById('btnUserMenu');
  const userMenuPopup = document.getElementById('userMenuPopup');
  const userMenuWrapper = document.getElementById('userMenuWrapper');
  if (btnUserMenu && userMenuPopup) {
    btnUserMenu.addEventListener('click', function (e) {
      e.stopPropagation();
      const isHidden = userMenuPopup.classList.toggle('d-none');
      btnUserMenu.setAttribute('aria-expanded', String(!isHidden));
    });
    document.addEventListener('click', function (e) {
      if (userMenuWrapper && !userMenuWrapper.contains(e.target)) {
        userMenuPopup.classList.add('d-none');
        btnUserMenu.setAttribute('aria-expanded', 'false');
      }
    });
  }
});

function syncReactions(activePostId, activeType) {
  const likeIcon = document.getElementById('icon_like_' + activePostId);
  const dislikeIcon = document.getElementById('icon_dislike_' + activePostId);
  if (!likeIcon || !dislikeIcon) return;
  likeIcon.classList.remove('bi-hand-thumbs-up-fill');
  likeIcon.classList.add('bi-hand-thumbs-up');
  dislikeIcon.classList.remove('bi-hand-thumbs-down-fill');
  dislikeIcon.classList.add('bi-hand-thumbs-down');
  if (activeType === 'like') {
    likeIcon.classList.replace('bi-hand-thumbs-up', 'bi-hand-thumbs-up-fill');
  } else if (activeType === 'dislike') {
    dislikeIcon.classList.replace('bi-hand-thumbs-down', 'bi-hand-thumbs-down-fill');
  }
}

function closeAllDeletePopups(exceptPopup) {
  document.querySelectorAll('.delete-confirm-popup').forEach(function (popup) {
    if (popup !== exceptPopup) {
      popup.classList.add('d-none');
      const trigger = popup.closest('.delete-popup-wrapper')?.querySelector('.btn-delete-trigger');
      if (trigger) trigger.setAttribute('aria-expanded', 'false');
    }
  });
}

document.addEventListener('click', async function (e) {
  const radio = e.target.closest('.reaction-radio');
  if (radio) {
    e.preventDefault();
    const postId = radio.getAttribute('data-post');
    const type = radio.getAttribute('data-type');
    const card = radio.closest('.content-item');
    const percentEl = card ? card.querySelector('.reaction-percent') : null;

    const res = await fetch('/confess/' + postId + '/react', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken
      },
      body: JSON.stringify({ type: type })
    });

    if (res.status === 401) {
      window.location.href = '/login';
      return;
    }

    if (res.ok) {
      const data = await res.json();
      const likeRadio = document.getElementById('like_' + postId);
      const dislikeRadio = document.getElementById('dislike_' + postId);
      if (likeRadio) likeRadio.checked = data.active_type === 'like';
      if (dislikeRadio) dislikeRadio.checked = data.active_type === 'dislike';
      syncReactions(postId, data.active_type);
      if (percentEl) percentEl.textContent = data.persen;
    }
    return;
  }

  const delTrigger = e.target.closest('.btn-delete-trigger');
  if (delTrigger) {
    e.stopPropagation();
    const wrapper = delTrigger.closest('.delete-popup-wrapper');
    const popup = wrapper ? wrapper.querySelector('.delete-confirm-popup') : null;
    if (!popup) return;
    const willOpen = popup.classList.contains('d-none');
    closeAllDeletePopups(willOpen ? popup : null);
    popup.classList.toggle('d-none', !willOpen);
    delTrigger.setAttribute('aria-expanded', String(willOpen));
    return;
  }

  const cancelBtn = e.target.closest('.btn-cancel-delete');
  if (cancelBtn) {
    e.stopPropagation();
    const popup = cancelBtn.closest('.delete-confirm-popup');
    const trigger = cancelBtn.closest('.delete-popup-wrapper')?.querySelector('.btn-delete-trigger');
    if (popup) popup.classList.add('d-none');
    if (trigger) trigger.setAttribute('aria-expanded', 'false');
    return;
  }

  const confirmBtn = e.target.closest('.btn-confirm-delete');
  if (confirmBtn) {
    e.stopPropagation();
    const postId = confirmBtn.getAttribute('data-post-id');
    const card = confirmBtn.closest('.col') || confirmBtn.closest('.content-item');

    const res = await fetch('/confess/' + postId, {
      method: 'DELETE',
      headers: {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken
      }
    });

    if (res.ok && card) card.remove();
    return;
  }

  const editBtn = e.target.closest('.btn-edit-post');
  if (editBtn) {
    const postId = editBtn.getAttribute('data-post-id');
    const card = editBtn.closest('.content-item');
    if (!card) return;

    const titleEl = card.querySelector('.post-title');
    const bodyEl = card.querySelector('.post-body');
    if (!titleEl || !bodyEl) return;

    const existingTitleInput = card.querySelector('.edit-post-title');
    const existingBodyTextarea = card.querySelector('.edit-post-textarea');

    if (existingTitleInput || existingBodyTextarea) {
      const newTitle = existingTitleInput ? existingTitleInput.value.trim() : titleEl.textContent.trim();
      const newBody = existingBodyTextarea ? existingBodyTextarea.value.trim() : bodyEl.textContent.trim();

      const res = await fetch('/confess/' + postId, {
        method: 'PATCH',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({ title: newTitle, content: newBody })
      });

      if (res.ok) {
        const data = await res.json();
        titleEl.textContent = data.title;
        bodyEl.textContent = data.content;
      }

      if (existingTitleInput) existingTitleInput.remove();
      if (existingBodyTextarea) existingBodyTextarea.remove();
      titleEl.classList.remove('d-none');
      bodyEl.classList.remove('d-none');
      return;
    }

    const titleInput = document.createElement('input');
    titleInput.type = 'text';
    titleInput.className = 'form-control form-control-sm bg-dark text-white border-secondary rounded-1 fw-semibold edit-post-title';
    titleInput.value = titleEl.textContent.trim();

    const bodyTextarea = document.createElement('textarea');
    bodyTextarea.className = 'form-control bg-dark text-white border-secondary rounded-1 small mb-3 edit-post-textarea';
    bodyTextarea.rows = 3;
    bodyTextarea.value = bodyEl.textContent.trim();

    titleEl.classList.add('d-none');
    titleEl.insertAdjacentElement('afterend', titleInput);
    bodyEl.classList.add('d-none');
    bodyEl.insertAdjacentElement('afterend', bodyTextarea);
    titleInput.focus();
    return;
  }

  if (!e.target.closest('.delete-popup-wrapper')) {
    closeAllDeletePopups(null);
  }
});