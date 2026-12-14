(function () {
  const modal = document.getElementById('profileModal');
  const closeBtn = document.getElementById('closeProfile');
  const sidebarAvatar = document.getElementById('sidebarAvatar');
  const sidebarName = document.getElementById('sidebarName');
  const openers = document.querySelectorAll('.open-profile');

  function openModal() {
    if (!modal) return;
    modal.classList.add('open');           
    modal.setAttribute('aria-hidden', 'false');
    document.documentElement.style.overflow = 'hidden';
  }

  function closeModal() {
    if (!modal) return;
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
    document.documentElement.style.overflow = '';
  }

  if (sidebarAvatar) sidebarAvatar.addEventListener('click', (e) => { e.preventDefault(); openModal(); });
  if (sidebarName) sidebarName.addEventListener('click', (e) => { e.preventDefault(); openModal(); });

  openers.forEach(el => el.addEventListener('click', (e) => {
    e.preventDefault();
    openModal();
  }));

  if (closeBtn) closeBtn.addEventListener('click', (e) => {
    e.preventDefault();
    closeModal();
  });

  if (modal) {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeModal();
    });
  }

  document.querySelectorAll('.post__btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      const img = btn.querySelector('.post__btn-img');
      const span = btn.querySelector('span');

      const alt = img.getAttribute('alt') || '';
      if (alt.includes('Лайк') || alt.includes('Сердце')) {
        let n = parseInt(span.textContent.trim()) || 0;
        n = n + 1;
        span.textContent = ' ' + n + ' ';
        try {
          img.src = '/assets/imgs/heart.png';
          img.classList.add('heart');
          span.classList.add('post__liked')
        } catch (err) {  }
      }
    });
  });
  // Поделиться публикацией
  document.querySelectorAll('.share-btn').forEach(button => {
    button.addEventListener('click', async () => {
      const post = button.closest('.post');

      if (!post) return;

      const author = post.querySelector('.post__user-name')?.textContent.trim() || 'Scene';
      const description = post.querySelector('.post__text')?.textContent.trim() || '';

      const shareData = {
        title: `Публикация от ${author} — Scene`,
        text: description,
        url: window.location.href
      };

      try {
        if (navigator.share) {
          await navigator.share(shareData);
        } else if (navigator.clipboard) {
          await navigator.clipboard.writeText(
            `${shareData.title}\n${shareData.text}\n${shareData.url}`
          );
          alert('Ссылка скопирована. Теперь вы можете поделиться публикацией!');
        } else {
          alert('Поделиться этой публикацией можно, скопировав адрес страницы.');
        }
      } catch (error) {
        if (error.name !== 'AbortError') {
          alert('Не удалось поделиться публикацией.');
        }
      }
    });
  });
  // Переключение фотографий в первой публикации
  const slides = [
    '/assets/imgs/post.png',
    '/assets/imgs/post-2.png',
    '/assets/imgs/post-1.png',
    '/assets/imgs/post_new1.png',
    '/assets/imgs/post_new2.png',
    '/assets/imgs/post_new3.png',
    '/assets/imgs/post_new4.png',
    '/assets/imgs/post_new5.png',
    '/assets/imgs/post_new6.png',
    '/assets/imgs/post_new7.png',
    '/assets/imgs/post_new8.png',
    '/assets/imgs/post_new9.png',
    '/assets/imgs/post_new10.png'
  ];

  const gallery = document.querySelector('.posts > .post:first-child .post__media');
  const next = gallery?.querySelector('.post__img-more');

  if (gallery && next) {
    const images = gallery.querySelectorAll(':scope > .post__img, :scope > .post__img-more .post__img');

    let currentSlide = 2;

    next.addEventListener('click', () => {
      currentSlide = (currentSlide + 1) % slides.length;

      images[0].src = slides[(currentSlide - 2 + slides.length) % slides.length];
      images[1].src = slides[(currentSlide - 1 + slides.length) % slides.length];
      images[2].src = slides[currentSlide];
    });
  }
})();