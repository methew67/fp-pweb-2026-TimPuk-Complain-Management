(() => {
  'use strict';

  const categories = {
    'getting-started': ['Getting started', 'A few simple steps to find your feet and get the help you need.'],
    account: ['Your account', 'Sign in, check your details, and keep your account safe.'],
    tickets: ['Tickets & replies', 'Keep track of a request and move the conversation forward.'],
    troubleshooting: ['Troubleshooting', 'Practical things to try when something is not working.']
  };
  const normalize = value => value.toLocaleLowerCase().trim().replace(/\s+/g, ' ');
  const matches = (text, query) => normalize(query).split(' ').filter(Boolean).every(word => normalize(text).includes(word));
  const updateURL = url => history.replaceState(history.state, '', url.pathname + url.search + url.hash);

  function initLibrary() {
    const form = document.querySelector('[data-library-search]');
    const input = form.querySelector('input');
    const guides = [...document.querySelectorAll('[data-library-guide]')];
    const topics = [...document.querySelectorAll('[data-topic]')];
    const count = document.getElementById('library-count');
    const heading = document.getElementById('library-heading');
    const empty = document.getElementById('library-empty');
    input.setAttribute('aria-controls', 'library-results');
    input.value = new URLSearchParams(location.search).get('q') || '';

    function render(saveURL = false) {
      let visible = 0;
      guides.forEach(guide => {
        guide.hidden = !matches(guide.dataset.search, input.value);
        if (!guide.hidden) visible += 1;
      });
      topics.forEach(topic => {
        topic.hidden = ![...topic.querySelectorAll('[data-library-guide]')].some(guide => !guide.hidden);
      });
      const searching = Boolean(input.value.trim());
      heading.textContent = searching ? 'Search results' : 'Explore the knowledge base';
      count.textContent = searching ? `${visible} ${visible === 1 ? 'guide' : 'guides'} found` : '4 topics, 12 useful guides';
      empty.hidden = visible > 0;
      if (saveURL) {
        const url = new URL(location.href);
        if (searching) url.searchParams.set('q', input.value.trim());
        else url.searchParams.delete('q');
        updateURL(url);
      }
    }
    form.addEventListener('submit', event => { event.preventDefault(); render(true); });
    input.addEventListener('input', () => render(true));
    document.querySelector('[data-clear-search]').addEventListener('click', () => {
      input.value = '';
      render(true);
      input.focus();
    });
    render();
  }

  function initCategory() {
    const collections = [...document.querySelectorAll('[data-guide-category]')];
    const params = new URLSearchParams(location.search);
    const requested = params.get('category') || 'getting-started';
    let current = Object.hasOwn(categories, requested) ? requested : 'getting-started';

    function syncCategory() {
      collections.forEach(collection => { collection.hidden = collection.dataset.guideCategory !== current; });
      document.querySelector('[data-category-title]').textContent = categories[current][0];
      document.querySelector('[data-category-description]').textContent = categories[current][1];
      document.querySelector('[data-category-crumb]').textContent = categories[current][0];
      document.title = `${categories[current][0]} | TDesk`;
      document.querySelectorAll('[data-category-link]').forEach(link => {
        if (link.dataset.categoryLink === current) link.setAttribute('aria-current', 'page');
        else link.removeAttribute('aria-current');
      });
    }

    function openLinkedGuide() {
      if (!location.hash.startsWith('#guide-')) return;
      const guide = document.getElementById(location.hash.slice(1));
      if (!guide?.matches('.guide-detail')) return;
      current = guide.closest('[data-guide-category]').dataset.guideCategory;
      syncCategory();
      guide.open = true;
      requestAnimationFrame(() => guide.scrollIntoView({ block: 'start' }));
    }
    syncCategory();
    openLinkedGuide();
    window.addEventListener('hashchange', openLinkedGuide);
  }

  function initBlog() {
    const posts = [...document.querySelectorAll('[data-post]')];
    const grid = document.querySelector('.blog-grid');
    const form = document.querySelector('[data-blog-search]');
    const input = form.querySelector('input');
    const pagination = document.querySelector('.content-pagination');
    const previous = document.querySelector('[data-blog-previous]');
    const next = document.querySelector('[data-blog-next]');
    const count = document.getElementById('blog-count');
    const empty = document.getElementById('blog-empty');
    const filters = [...document.querySelectorAll('[data-blog-filter]')];
    let params = new URLSearchParams(location.search);
    let category = params.get('category') || '';
    let tag = params.get('tag') || '';
    let query = params.get('q') || '';
    let page = Math.max(0, (Number(params.get('page')) || 1) - 1);
    const perPage = 3;
    let filtered = [];
    grid.classList.add('is-enhanced');
    input.value = query;

    function saveURL(hash = location.hash) {
      const url = new URL(location.href);
      url.search = '';
      if (category) url.searchParams.set('category', category);
      if (tag) url.searchParams.set('tag', tag);
      if (query.trim()) url.searchParams.set('q', query.trim());
      if (page) url.searchParams.set('page', String(page + 1));
      url.hash = hash;
      updateURL(url);
    }

    function render(save = false) {
      filtered = posts.filter(post => (!category || post.dataset.category === category)
        && (!tag || post.dataset.tags.split(' ').includes(tag)) && matches(post.dataset.search, query));
      const pages = Math.max(1, Math.ceil(filtered.length / perPage));
      page = Math.min(page, pages - 1);
      const visible = filtered.slice(page * perPage, (page + 1) * perPage);
      posts.forEach(post => {
        post.hidden = !visible.includes(post);
        post.classList.toggle('is-featured', post === visible[0]);
      });
      count.textContent = `${filtered.length} ${filtered.length === 1 ? 'article' : 'articles'} ${query || category || tag ? 'found' : 'to explore'}`;
      empty.hidden = filtered.length > 0;
      pagination.hidden = pages < 2;
      previous.setAttribute('aria-disabled', String(page === 0));
      next.setAttribute('aria-disabled', String(page === pages - 1));
      document.getElementById('blog-page-label').textContent = `${page + 1} of ${pages}`;
      filters.forEach(link => {
        const linkParams = new URL(link.href).searchParams;
        const active = (linkParams.get('category') || '') === category && (linkParams.get('tag') || '') === tag;
        if (active) link.setAttribute('aria-current', 'true');
        else link.removeAttribute('aria-current');
      });
      if (save) saveURL('');
    }

    filters.forEach(link => link.addEventListener('click', event => {
      if (event.button || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
      event.preventDefault();
      params = new URL(link.href).searchParams;
      category = params.get('category') || '';
      tag = params.get('tag') || '';
      query = '';
      input.value = '';
      page = 0;
      render(true);
    }));
    function search() { query = input.value; page = 0; render(true); }
    form.addEventListener('submit', event => { event.preventDefault(); search(); });
    input.addEventListener('input', search);
    previous.addEventListener('click', () => { if (page > 0) { page -= 1; render(true); } });
    next.addEventListener('click', () => { if ((page + 1) * perPage < filtered.length) { page += 1; render(true); } });

    function openPost(id, scroll = true) {
      const detail = document.getElementById(id);
      if (!detail?.matches('.journal-reading')) return;
      const post = detail.closest('[data-post]');
      if (!filtered.includes(post)) {
        category = ''; tag = ''; query = ''; input.value = ''; render();
      }
      page = Math.floor(filtered.indexOf(post) / perPage);
      render();
      detail.open = true;
      saveURL('#' + id);
      if (scroll) requestAnimationFrame(() => post.scrollIntoView({ block: 'start' }));
    }
    document.querySelectorAll('[data-open-post]').forEach(link => link.addEventListener('click', event => {
      if (event.button || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
      event.preventDefault();
      openPost(link.hash.slice(1));
      document.getElementById(link.hash.slice(1))?.querySelector('summary').focus({ preventScroll: true });
    }));
    render();
    if (location.hash.startsWith('#read-')) openPost(location.hash.slice(1));
    window.addEventListener('hashchange', () => openPost(location.hash.slice(1)));
  }

  const page = document.body.dataset.contentPage;
  if (page === 'knowledge') initLibrary();
  if (page === 'category') initCategory();
  if (page === 'blog') initBlog();
})();
