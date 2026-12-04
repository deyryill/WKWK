document.addEventListener('DOMContentLoaded', function () {
  const header = document.getElementById('mainHeader');
  const searchBar = document.getElementById('stickySearchBar');
  const searchInput = document.getElementById('searchInput');
  const contentItems = document.querySelectorAll('.content-item');
  const reactionRadios = document.querySelectorAll('.reaction-radio');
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
  reactionRadios.forEach(function (radio) {
    radio.addEventListener('pointerdown', function () {
      this.dataset.wasChecked = this.checked ? 'true' : 'false';
    });
    radio.addEventListener('click', function () {
      const postId = this.getAttribute('data-post');
      const type = this.getAttribute('data-type');
      if (this.dataset.wasChecked === 'true') {
        this.checked = false;
        this.dataset.wasChecked = 'false';
        syncReactions(postId, null);
      } else {
        document.querySelectorAll('input[name="' + this.name + '"]').forEach(function (peer) {
          peer.dataset.wasChecked = 'false';
        });
        this.checked = true;
        this.dataset.wasChecked = 'true';
        syncReactions(postId, type);
      }
    });
  });
  if (searchInput) {
    searchInput.addEventListener('input', function () {
      const keyword = this.value.toLowerCase().trim();
      contentItems.forEach(function (item) {
        const text = item.textContent.toLowerCase();
        item.classList.toggle('d-none', keyword !== '' && !text.includes(keyword));
      });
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
const btnUserMenu = document.getElementById('btnUserMenu');
const userMenuPopup = document.getElementById('userMenuPopup');
const userMenuWrapper = document.getElementById('userMenuWrapper');
const btnOpenCreatePost = document.querySelector('[data-bs-target="#modalBuatPost"]');
const modalBuatPostEl = document.getElementById('modalBuatPost');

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

if (btnOpenCreatePost && modalBuatPostEl && window.bootstrap && window.bootstrap.Modal) {
  const createPostModal = bootstrap.Modal.getOrCreateInstance(modalBuatPostEl);
  btnOpenCreatePost.addEventListener('click', function (e) {
    e.preventDefault();
    createPostModal.show();
  });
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

document.querySelectorAll('.btn-delete-trigger').forEach(function (btn) {
  btn.addEventListener('click', function (e) {
    e.stopPropagation();
    const wrapper = this.closest('.delete-popup-wrapper');
    const popup = wrapper ? wrapper.querySelector('.delete-confirm-popup') : null;
    if (!popup) return;

    const willOpen = popup.classList.contains('d-none');
    closeAllDeletePopups(willOpen ? popup : null);

    popup.classList.toggle('d-none', !willOpen);
    this.setAttribute('aria-expanded', String(willOpen));
  });
});

document.querySelectorAll('.btn-cancel-delete').forEach(function (btn) {
  btn.addEventListener('click', function (e) {
    e.stopPropagation();
    const popup = this.closest('.delete-confirm-popup');
    const trigger = this.closest('.delete-popup-wrapper')?.querySelector('.btn-delete-trigger');
    if (popup) popup.classList.add('d-none');
    if (trigger) trigger.setAttribute('aria-expanded', 'false');
  });
});

document.querySelectorAll('.btn-confirm-delete').forEach(function (btn) {
  btn.addEventListener('click', function (e) {
    e.stopPropagation();
    const card = this.closest('.content-item');
    if (card) card.remove();
  });
});

document.addEventListener('click', function (e) {
  if (!e.target.closest('.delete-popup-wrapper')) {
    closeAllDeletePopups(null);
  }
});

document.querySelectorAll('.btn-edit-post').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const card = this.closest('.content-item');
      if (!card) return;

      const titleEl = card.querySelector('.post-title');
      const bodyEl = card.querySelector('.post-body');
      if (!titleEl || !bodyEl) return;

      const existingTitleInput = card.querySelector('.edit-post-title');
      const existingBodyTextarea = card.querySelector('.edit-post-textarea');

      if (existingTitleInput || existingBodyTextarea) {
        if (existingTitleInput) {
          titleEl.textContent = existingTitleInput.value.trim() || titleEl.textContent;
          existingTitleInput.remove();
        }
        if (existingBodyTextarea) {
          bodyEl.textContent = existingBodyTextarea.value;
          existingBodyTextarea.remove();
        }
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
    });
  });
