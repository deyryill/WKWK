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