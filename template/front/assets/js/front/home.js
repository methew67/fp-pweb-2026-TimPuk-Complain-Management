(() => {
  'use strict';

  const categories = {
    'getting-started': 'Getting started',
    account: 'Your account',
    tickets: 'Tickets & replies',
    troubleshooting: 'Troubleshooting'
  };

  // This small, local library is the source of truth for homepage search and counts.
  const guides = [
    {
      slug: 'find-your-way-around',
      title: 'Find your way around TDesk',
      category: 'getting-started',
      keywords: 'welcome basics guide start help knowledge base navigation',
      popular: true,
      body: '<p>Start with the question you want to answer. You can search the guides on this page, choose a topic, or read the frequently asked questions.</p><h3>Choose your next step</h3><ul><li>Use <strong>Getting started</strong> for the basics.</li><li>Choose <strong>Your account</strong> for sign-in and profile guidance.</li><li>Open <a href="my-tickets.html">My tickets</a> to explore the ticket list and its status labels.</li><li>Visit <a href="contact.html">Contact support</a> when your question needs more context.</li></ul><p>For the wider help library, visit the <a href="knowledge-base.html">knowledge base</a>.</p>'
    },
    {
      slug: 'create-your-account',
      title: 'What you need to create an account',
      category: 'getting-started',
      keywords: 'register registration signup sign up new user create account',
      body: '<p>The <a href="signup.html">sign-up page</a> has fields for your display name, username, email address, and password. Have those details ready before you begin.</p><ul><li>Use a display name that support can recognize.</li><li>Choose a username you can remember and an email address you can access.</li><li>Choose a unique password, ideally saved in a password manager.</li></ul><p>Already have an account? Go to <a href="login.html">Sign in</a> instead. If registration is not working, explain what happened on the <a href="contact.html">contact page</a>; never include your password.</p>'
    },
    {
      slug: 'ask-a-clear-question',
      title: 'Get better help with a clear question',
      category: 'getting-started',
      keywords: 'support contact new ticket create ticket request question message subject',
      body: '<p>A short, specific question is easier to investigate. Use the <a href="contact.html">contact page</a> to find the name, email, subject, and message fields.</p><h3>Include these details</h3><ol><li>Say what you were trying to do.</li><li>Describe what you expected and what actually happened.</li><li>List the steps that lead to the issue.</li><li>Copy the exact error text, if there is one.</li></ol><p>A subject such as “Attachment does not open in my ticket” is more useful than “Help.” Keep passwords, payment details, and other private information out of your message.</p>'
    },
    {
      slug: 'trouble-signing-in',
      title: 'Having trouble signing in?',
      category: 'account',
      keywords: 'password reset forgotten forgot login log in sign in locked access username',
      popular: true,
      body: '<p>On the <a href="login.html">sign-in page</a>, check that you are using your username and that Caps Lock is off. Watch for accidental spaces when pasting details.</p><ul><li>If a password manager filled the form, check that it selected the correct account.</li><li>If you recently changed a password elsewhere, make sure you are using the one for this account.</li><li>If you cannot recover access, visit <a href="contact.html">Contact support</a> and describe the error you see.</li></ul><p>Do not send anyone your password or a one-time security code. This guide cannot reset a password for you.</p>'
    },
    {
      slug: 'find-profile-details',
      title: 'Find your profile and account details',
      category: 'account',
      keywords: 'profile email username phone address country city personal information edit settings',
      body: '<p>The <a href="profile.html">profile page</a> groups account information into two areas.</p><ul><li><strong>Login data:</strong> username, email, and password fields.</li><li><strong>Personal information:</strong> phone, country, city, and address fields.</li></ul><p>Check that you are using the intended account before entering personal information. If a detail is incorrect and you cannot update it, use <a href="contact.html">Contact support</a> to explain which detail needs attention. Do not include your password.</p>'
    },
    {
      slug: 'choose-a-strong-password',
      title: 'Choose a password you can keep safe',
      category: 'account',
      keywords: 'security secure privacy password manager credentials account protect',
      body: '<p>Use a long, unique password for your account. A password manager can generate and remember one without making you reuse a password from another service.</p><ul><li>Avoid names, birthdays, and predictable sequences.</li><li>Keep your password private, including in support messages and screenshots.</li><li>Check the address of a sign-in page before entering your details.</li></ul><p>If you think someone else has access to your account, stop sharing sensitive information and visit <a href="contact.html">Contact support</a> to explain your concern.</p>'
    },
    {
      slug: 'find-and-follow-a-ticket',
      title: 'Find and follow a support ticket',
      category: 'tickets',
      keywords: 'my tickets track tracking request status follow conversation number reference',
      popular: true,
      body: '<p>Open <a href="my-tickets.html">My tickets</a> to find the ticket list. A ticket number and a descriptive subject help distinguish one conversation from another.</p><ol><li>Find the relevant subject or ticket number in the list.</li><li>Select its title or number to open the conversation.</li><li>Read the latest message and note whether more information is needed.</li></ol><p>When following up, refer to the same ticket number and keep related information in one conversation. This makes the history easier to understand.</p>'
    },
    {
      slug: 'understand-ticket-statuses',
      title: 'What do the ticket statuses mean?',
      category: 'tickets',
      keywords: 'open opened closed answered unread overdue waiting reply status priority high low medium',
      body: '<p>The ticket list separates a ticket’s overall status from the state of its messages. Read both labels before deciding what to do next.</p><ul><li><strong>Opened / Closed:</strong> whether the ticket is still active or marked closed.</li><li><strong>Unread:</strong> a message has been marked as not yet read.</li><li><strong>Waiting reply:</strong> the conversation is waiting for a response; open it to see whose input is needed.</li><li><strong>Answered:</strong> the ticket has been marked as answered; read the reply for the next step.</li></ul><p>Priority labels such as Low, Medium, and High describe priority, not a promised response time. Visit <a href="my-tickets.html">My tickets</a> to view the list.</p>'
    },
    {
      slug: 'write-a-useful-reply',
      title: 'Add a useful reply to a conversation',
      category: 'tickets',
      keywords: 'reply respond comment follow up editor attachment screenshot evidence',
      body: '<p>Read the latest message in a ticket before writing your reply. Answer each question directly so the next person has the information they need.</p><ul><li>Say which suggested steps you tried and what happened.</li><li>Copy error text exactly instead of paraphrasing it.</li><li>If you refer to an attachment, explain what it shows.</li><li>Remove passwords and personal information from screenshots.</li></ul><p>Keep one issue in each conversation where possible. Start from <a href="my-tickets.html">My tickets</a> and open the relevant ticket to find its reply area.</p>'
    },
    {
      slug: 'page-not-loading',
      title: 'What to try when a page will not load',
      category: 'troubleshooting',
      keywords: 'browser loading slow blank error network connection refresh cache broken page',
      popular: true,
      body: '<p>First, copy any unsaved text somewhere safe. Refreshing or closing a tab can discard what you have typed.</p><ol><li>Check whether another website opens to confirm your connection.</li><li>Reload the page once and note any error message.</li><li>Try the same page in a private browsing window to check whether a browser extension or stored site data is involved.</li><li>If the issue continues, note your browser, the page address, and the steps that caused it.</li></ol><p>Share those details through <a href="contact.html">Contact support</a>. Avoid repeatedly submitting a form while a page is unresponsive.</p>'
    },
    {
      slug: 'attachment-wont-open',
      title: 'An attachment will not open',
      category: 'troubleshooting',
      keywords: 'file attachment download image screenshot pdf document upload open',
      body: '<p>Check the attachment’s filename and type before opening it. Only open files from a source you trust.</p><ul><li>Look in your browser’s downloads list to see whether the file downloaded.</li><li>Check that you have an application that supports the file type.</li><li>If a download failed, check your connection before trying again.</li><li>If the file opens but looks incomplete, describe the missing content in the ticket conversation.</li></ul><p>Do not disable your browser’s security protections to open a file. If you need help, include the filename and exact error message when you <a href="contact.html">contact support</a>.</p>'
    },
    {
      slug: 'issue-still-happening',
      title: 'The issue is still happening. What next?',
      category: 'troubleshooting',
      keywords: 'still problem unresolved broken not working escalation help contact support',
      body: '<p>If a suggested solution did not work, a concise follow-up helps keep the investigation moving.</p><ol><li>List the steps you have already tried.</li><li>Say whether anything changed after each step.</li><li>Include the exact error, when it happened, and the page involved.</li><li>If you already have a ticket, include its number and continue that conversation.</li></ol><p>Use <a href="my-tickets.html">My tickets</a> for an existing conversation, or <a href="contact.html">Contact support</a> for a new question. Avoid sending the same information in several separate requests.</p>'
    }
  ];

  function init() {
    const header = document.querySelector('.site-header');
    const menuToggle = document.getElementById('site-menu-toggle');
    const navigation = document.getElementById('site-navigation');
    const searchForm = document.getElementById('help-search-form');
    const searchInput = document.getElementById('help-search');
    const searchResults = document.getElementById('search-results');
    const searchList = document.getElementById('search-results-list');
    const searchStatus = document.getElementById('search-status');
    const searchAnnouncement = document.getElementById('search-announcement');
    const searchClose = document.getElementById('search-close');
    const searchShortcut = document.querySelector('.search-shortcut');
    const guideList = document.getElementById('guide-list');
    const guideCount = document.getElementById('guide-count');
    const guidePagination = document.getElementById('guide-pagination');
    const guidesPrevious = document.getElementById('guides-previous');
    const guidesNext = document.getElementById('guides-next');
    const guidePageLabel = document.getElementById('guide-page-label');
    const filterGroup = document.getElementById('guide-filters');
    const dialog = document.getElementById('article-dialog');
    const articleTitle = document.getElementById('article-title');
    const articleCategory = document.getElementById('article-category');
    const articleContent = document.getElementById('article-content');
    const articleClose = document.getElementById('article-close');
    const chatOpen = document.getElementById('team-chat-open');
    const chatDialog = document.getElementById('team-chat-dialog');
    const chatClose = document.getElementById('team-chat-close');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const mobileNavigation = window.matchMedia('(max-width: 960px)');
    let previousHash = isGuideHash(location.hash) ? '' : location.hash;
    let articleOpener = null;
    let chatOpener = null;
    let pendingChatTopic = null;
    const guidesPerPage = 4;
    let guideFilter = 'popular';
    let guidePage = 0;
    let guideRenderVersion = 0;
    let guideAnimations = [];

    if (searchShortcut) {
      const applePlatform = /Mac|iPhone|iPad|iPod/.test(navigator.userAgentData?.platform || navigator.platform || '');
      searchShortcut.textContent = applePlatform ? '⌘ K' : 'Ctrl K';
      searchShortcut.title = applePlatform ? 'Press Command + K to search' : 'Press Ctrl + K to search';
    }

    function isGuideHash(hash) {
      return hash.startsWith('#guide-');
    }

    function replaceHash(hash) {
      history.replaceState(history.state, '', location.pathname + location.search + hash);
    }

    function syncDialogLock() {
      document.body.classList.toggle('dialog-open', Boolean(dialog?.open || chatDialog?.open));
    }

    function icon(name, className = 'icon') {
      const styles = { file: 'fa-regular fa-file-lines', 'arrow-right': 'fa-solid fa-arrow-right' };
      const element = document.createElement('i');
      element.className = `${className} ${styles[name] || 'fa-regular fa-circle-question'}`;
      element.setAttribute('aria-hidden', 'true');
      return element;
    }

    function closeMenu(returnFocus = false) {
      if (!menuToggle || !navigation) return;
      const wasOpen = navigation.classList.contains('is-open');
      navigation.classList.remove('is-open');
      menuToggle.setAttribute('aria-expanded', 'false');
      menuToggle.setAttribute('aria-label', 'Open navigation');
      syncHeaderScrollState();
      if (returnFocus && wasOpen) menuToggle.focus();
    }

    if (header && menuToggle && navigation) {
      header.classList.add('is-enhanced');
      menuToggle.addEventListener('click', () => {
        const open = menuToggle.getAttribute('aria-expanded') !== 'true';
        menuToggle.setAttribute('aria-expanded', String(open));
        menuToggle.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
        navigation.classList.toggle('is-open', open);
        syncHeaderScrollState();
      });
      navigation.addEventListener('click', (event) => {
        if (event.target.closest('a')) closeMenu();
      });
      mobileNavigation.addEventListener('change', () => {
        if (mobileNavigation.matches && navigation.contains(document.activeElement)) menuToggle.focus();
        closeMenu();
      });
    }

    // Opt in with .fixed-top; track the real height, including expanded mobile navigation.
    function syncFixedHeaderHeight() {
      if (!header) return;
      const rootStyle = document.documentElement.style;
      if (!header.classList.contains('fixed-top')) {
        rootStyle.removeProperty('--td-fixed-header-height');
        return;
      }
      const height = `${Math.ceil(header.getBoundingClientRect().height)}px`;
      if (rootStyle.getPropertyValue('--td-fixed-header-height') !== height) {
        rootStyle.setProperty('--td-fixed-header-height', height);
      }
    }
    function syncHeaderScrollState() {
      if (!header) return;
      const canCompact = header.classList.contains('fixed-top') && !navigation?.classList.contains('is-open');
      const threshold = header.classList.contains('is-compact') ? 24 : 80;
      header.classList.toggle('is-compact', canCompact && window.scrollY > threshold);
      syncFixedHeaderHeight();
    }
    if (header) {
      syncHeaderScrollState();
      let headerScrollFrame = 0;
      window.addEventListener('scroll', () => {
        if (headerScrollFrame) return;
        headerScrollFrame = window.requestAnimationFrame(() => {
          headerScrollFrame = 0;
          syncHeaderScrollState();
        });
      }, { passive: true });
      if ('ResizeObserver' in window) {
        new ResizeObserver(syncFixedHeaderHeight).observe(header);
      } else {
        window.addEventListener('resize', syncFixedHeaderHeight);
      }
      new MutationObserver(syncHeaderScrollState).observe(header, {
        attributes: true, attributeFilter: ['class']
      });
    }

    function filteredGuides(filter) {
      if (filter === 'popular') return guides.filter((guide) => guide.popular);
      if (filter === 'all') return guides;
      return guides.filter((guide) => guide.category === filter);
    }

    async function renderGuides(filter = 'popular', page = 0, animate = true) {
      if (!guideList) return;
      const selection = filteredGuides(filter);
      const pageCount = Math.max(1, Math.ceil(selection.length / guidesPerPage));
      guideFilter = filter;
      guidePage = Math.max(0, Math.min(page, pageCount - 1));
      const start = guidePage * guidesPerPage;
      const visibleGuides = selection.slice(start, start + guidesPerPage);
      const renderVersion = ++guideRenderVersion;
      const outgoingRows = Array.from(guideList.children);
      const shouldAnimate = animate && !reducedMotion.matches && typeof guideList.animate === 'function';
      // Capture any in-flight row positions before cancelling, so rapid changes settle cleanly.
      const outgoingFrames = shouldAnimate ? outgoingRows.map((row) => {
        const style = getComputedStyle(row);
        return { opacity: style.opacity, transform: style.transform };
      }) : [];
      guideAnimations.forEach((animation) => animation.cancel());
      guideAnimations = [];

      filterGroup?.querySelectorAll('[data-filter]').forEach((button) => {
        button.setAttribute('aria-pressed', String(button.dataset.filter === filter));
      });
      if (guidePagination) guidePagination.hidden = pageCount <= 1;
      // aria-disabled retains focus on the paging button at either boundary.
      guidesPrevious?.setAttribute('aria-disabled', String(guidePage === 0));
      guidesNext?.setAttribute('aria-disabled', String(guidePage === pageCount - 1));
      if (guidePageLabel) guidePageLabel.textContent = `${guidePage + 1} / ${pageCount}`;
      guideList.setAttribute('aria-busy', 'true');
      guideList.inert = true;

      if (shouldAnimate && outgoingRows.length) {
        const outgoing = outgoingRows.map((row, index) => row.animate([
          outgoingFrames[index],
          { opacity: 0, transform: 'translateY(-9px)' }
        ], { duration: 140, easing: 'cubic-bezier(.4, 0, 1, 1)', fill: 'both' }));
        guideAnimations = outgoing;
        await Promise.all(outgoing.map((animation) => animation.finished.catch(() => {})));
        if (renderVersion !== guideRenderVersion) return;
        outgoing.forEach((animation) => animation.cancel());
        guideAnimations = [];
      }

      const fragment = document.createDocumentFragment();
      visibleGuides.forEach((guide) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'guide-row';
        button.dataset.guide = guide.slug;
        button.setAttribute('aria-haspopup', 'dialog');
        const emblem = document.createElement('span');
        emblem.className = 'guide-row__icon';
        emblem.append(icon('file'));
        const text = document.createElement('span');
        text.className = 'guide-row__text';
        const title = document.createElement('strong');
        title.textContent = guide.title;
        const meta = document.createElement('span');
        meta.textContent = categories[guide.category];
        text.append(title, meta);
        button.append(emblem, text, icon('arrow-right'));
        fragment.append(button);
      });
      guideList.replaceChildren(fragment);
      guideList.inert = false;
      guideList.setAttribute('aria-busy', 'false');
      if (guideCount) {
        const label = filter === 'all' ? 'All guides' : filter === 'popular' ? 'Popular guides' : categories[filter];
        guideCount.textContent = `${label}: showing ${start + 1} to ${start + visibleGuides.length} of ${selection.length}. Page ${guidePage + 1} of ${pageCount}.`;
      }

      if (shouldAnimate) {
        const incoming = Array.from(guideList.children).map((row, index) => row.animate([
          { opacity: 0, transform: 'translateY(16px)' },
          { opacity: 1, transform: 'translateY(0)' }
        ], { duration: 330, delay: index * 45, easing: 'cubic-bezier(.2, .7, .2, 1)', fill: 'both' }));
        guideAnimations = incoming;
        await Promise.all(incoming.map((animation) => animation.finished.catch(() => {})));
        if (renderVersion !== guideRenderVersion) return;
        incoming.forEach((animation) => animation.cancel());
        guideAnimations = [];
      }
    }

    filterGroup?.addEventListener('click', (event) => {
      const button = event.target.closest('[data-filter]');
      if (button) renderGuides(button.dataset.filter);
    });

    guidesPrevious?.addEventListener('click', () => {
      if (guidePage > 0) renderGuides(guideFilter, guidePage - 1);
    });
    guidesNext?.addEventListener('click', () => {
      const pageCount = Math.ceil(filteredGuides(guideFilter).length / guidesPerPage);
      if (guidePage < pageCount - 1) renderGuides(guideFilter, guidePage + 1);
    });
    reducedMotion.addEventListener('change', () => {
      if (reducedMotion.matches) renderGuides(guideFilter, guidePage, false);
    });

    function selectGuideTopic(category) {
      renderGuides(category);
      document.getElementById('guides')?.scrollIntoView({
        behavior: reducedMotion.matches ? 'instant' : 'smooth', block: 'start'
      });
      filterGroup?.querySelector('[aria-pressed="true"]')?.focus({ preventScroll: true });
    }

    function normalize(value) {
      return value.normalize('NFKD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
    }

    function closeSearch(returnFocus = false) {
      if (!searchResults) return;
      const wasOpen = !searchResults.hidden;
      searchResults.hidden = true;
      if (returnFocus && wasOpen) searchInput?.focus();
    }

    function renderSearch() {
      if (!searchInput || !searchList || !searchResults) return;
      const query = searchInput.value.trim();
      const words = normalize(query).split(/\s+/).filter(Boolean);
      const matches = words.length ? guides.filter((guide) => {
        const haystack = normalize(`${guide.title} ${categories[guide.category]} ${guide.keywords}`);
        return words.every((word) => haystack.includes(word));
      }) : filteredGuides('popular');
      const fragment = document.createDocumentFragment();
      matches.forEach((guide) => {
        const item = document.createElement('li');
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'search-result';
        button.dataset.guide = guide.slug;
        button.setAttribute('aria-haspopup', 'dialog');
        const title = document.createElement('strong');
        title.textContent = guide.title;
        const category = document.createElement('span');
        category.textContent = categories[guide.category];
        button.append(title, category);
        item.append(button);
        fragment.append(item);
      });
      if (!matches.length) {
        const empty = document.createElement('li');
        empty.className = 'search-empty';
        const message = document.createElement('p');
        message.textContent = 'Try a shorter phrase, like “password” or “ticket”.';
        const contact = document.createElement('a');
        contact.href = 'contact.html';
        contact.textContent = 'Contact support';
        empty.append(message, contact);
        fragment.append(empty);
      }
      searchList.replaceChildren(fragment);
      const resultMessage = query
        ? `${matches.length} ${matches.length === 1 ? 'guide' : 'guides'} found for “${query}”`
        : 'A good place to start: 4 popular guides';
      if (searchStatus) searchStatus.textContent = resultMessage;
      if (searchAnnouncement) searchAnnouncement.textContent = resultMessage;
      searchResults.hidden = false;
    }

    searchForm?.addEventListener('submit', (event) => {
      event.preventDefault();
      renderSearch();
    });
    searchInput?.addEventListener('input', renderSearch);
    searchInput?.addEventListener('search', renderSearch);
    searchClose?.addEventListener('click', () => closeSearch(true));

    function openArticle(guide, opener = null, updateHash = true) {
      if (!dialog || !articleTitle || !articleCategory || !articleContent) return;
      if (!dialog.open) {
        articleOpener = opener || document.activeElement;
        if (!isGuideHash(location.hash)) previousHash = location.hash;
      }
      articleTitle.textContent = guide.title;
      articleCategory.textContent = categories[guide.category];
      // Only authored, constant guide HTML is inserted here; search input is never HTML.
      articleContent.innerHTML = guide.body;
      if (!dialog.open) dialog.showModal();
      syncDialogLock();
      dialog.scrollTop = 0;
      articleClose?.focus({ preventScroll: true });
      if (updateHash) replaceHash('#guide-' + guide.slug);
    }

    articleClose?.addEventListener('click', () => dialog?.close());
    dialog?.addEventListener('click', (event) => {
      if (event.target !== dialog) return;
      const bounds = dialog.getBoundingClientRect();
      if (event.clientX < bounds.left || event.clientX > bounds.right ||
          event.clientY < bounds.top || event.clientY > bounds.bottom) dialog.close();
    });
    dialog?.addEventListener('close', () => {
      if (dialog.open) return;
      syncDialogLock();
      if (isGuideHash(location.hash)) replaceHash(previousHash);
      if (articleOpener instanceof HTMLElement && articleOpener.isConnected &&
          articleOpener !== document.body && articleOpener.getClientRects().length) {
        articleOpener.focus({ preventScroll: true });
      } else {
        searchInput?.focus({ preventScroll: true });
      }
      articleOpener = null;
    });

    chatOpen?.addEventListener('click', () => {
      if (!chatDialog || chatDialog.open) return;
      chatOpener = document.activeElement;
      pendingChatTopic = null;
      closeMenu();
      closeSearch();
      chatDialog.showModal();
      syncDialogLock();
      chatClose?.focus({ preventScroll: true });
    });
    chatClose?.addEventListener('click', () => chatDialog?.close());
    chatDialog?.addEventListener('click', (event) => {
      const topic = event.target.closest('[data-chat-topic]');
      if (topic && chatDialog.contains(topic) && categories[topic.dataset.chatTopic]) {
        pendingChatTopic = topic.dataset.chatTopic;
        chatDialog.close();
        return;
      }
      if (event.target !== chatDialog) return;
      const bounds = chatDialog.getBoundingClientRect();
      if (event.clientX < bounds.left || event.clientX > bounds.right ||
          event.clientY < bounds.top || event.clientY > bounds.bottom) chatDialog.close();
    });
    chatDialog?.addEventListener('close', () => {
      // An older close event must not undo a dialog that was immediately reopened.
      if (chatDialog.open) return;
      syncDialogLock();
      const topic = pendingChatTopic;
      pendingChatTopic = null;
      if (topic) selectGuideTopic(topic);
      else if (!dialog?.open && chatOpener instanceof HTMLElement && chatOpener.isConnected) {
        chatOpener.focus({ preventScroll: true });
      }
      chatOpener = null;
    });

    document.addEventListener('click', (event) => {
      const articleButton = event.target.closest('[data-guide]');
      if (articleButton) {
        const guide = guides.find((item) => item.slug === articleButton.dataset.guide);
        if (guide) openArticle(guide, articleButton);
      }
      const topic = event.target.closest('[data-topic]');
      if (topic && categories[topic.dataset.topic]) {
        selectGuideTopic(topic.dataset.topic);
      }
      const queryButton = event.target.closest('[data-search-query]');
      if (queryButton && searchInput) {
        searchInput.value = queryButton.dataset.searchQuery;
        searchInput.focus({ preventScroll: true });
        renderSearch();
      }
      if (header && !header.contains(event.target)) closeMenu();
      if (!queryButton && !articleButton && !dialog?.contains(event.target) && searchResults && !searchResults.hidden &&
          !searchForm?.contains(event.target) && !searchResults.contains(event.target)) closeSearch();
    });

    document.addEventListener('keydown', (event) => {
      if (dialog?.open || chatDialog?.open) return;
      if (event.key === 'Escape') {
        closeSearch(true);
        closeMenu(true);
      }
      if (event.key.toLowerCase() === 'k' && (event.ctrlKey || event.metaKey) && !event.altKey && searchInput) {
        event.preventDefault();
        searchInput.focus();
        renderSearch();
      }
    });

    function syncHash() {
      const guide = guides.find((item) => location.hash === '#guide-' + item.slug);
      if (guide) openArticle(guide, null, false);
      else {
        if (!isGuideHash(location.hash)) previousHash = location.hash;
        if (dialog?.open) dialog.close();
      }
    }

    window.addEventListener('hashchange', syncHash);
    renderGuides('popular', 0, false);
    syncHash();
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once: true });
  else init();
})();
