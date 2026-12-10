(() => {
    'use strict';
    const showMessage = (id, message) => {
        const target = document.getElementById(id);
        if (!target) return;
        target.hidden = false;
        target.textContent = message;
    };

    function initTicketList() {
        const list = document.getElementById('ticket-rows');
        if (!list) return;
        const rows = Array.from(list.rows);
        const search = document.getElementById('ticket-search');
        const department = document.getElementById('ticket-department');
        const priority = document.getElementById('ticket-priority');
        const pageSize = document.getElementById('tickets-per-page');
        const previous = document.getElementById('tickets-previous');
        const next = document.getElementById('tickets-next');
        const filters = Array.from(document.querySelectorAll('[data-ticket-filter]'));
        let selected = 'all';
        let page = 1;
        let pages = 1;
        const render = () => {
            const query = search.value.trim().toLowerCase();
            const matches = rows.filter(row =>
                (!query || row.textContent.toLowerCase().includes(query)) &&
                (selected === 'all' || row.dataset.status === selected || row.dataset.reply === selected) &&
                (department.value === 'all' || row.dataset.department === department.value) &&
                (priority.value === 'all' || row.dataset.priority === priority.value)
            );
            const size = Number(pageSize.value);
            pages = Math.max(1, Math.ceil(matches.length / size));
            page = Math.min(page, pages);
            const visible = matches.slice((page - 1) * size, page * size);
            rows.forEach(row => { row.hidden = !visible.includes(row); });
            filters.forEach(button => button.setAttribute('aria-pressed', String(button.dataset.ticketFilter === selected)));
            document.getElementById('ticket-empty').hidden = matches.length > 0;
            document.getElementById('ticket-count').textContent = matches.length
                ? `Showing ${(page - 1) * size + 1}–${Math.min(page * size, matches.length)} of ${matches.length} ticket${matches.length === 1 ? '' : 's'}`
                : 'No matching tickets';
            document.getElementById('ticket-page').textContent = `${page} / ${pages}`;
            previous.setAttribute('aria-disabled', String(page === 1));
            next.setAttribute('aria-disabled', String(page === pages));
        };
        filters.forEach(button => button.addEventListener('click', () => { selected = button.dataset.ticketFilter; page = 1; render(); }));
        [search, department, priority, pageSize].forEach(control => control.addEventListener(control === search ? 'input' : 'change', () => { page = 1; render(); }));
        document.querySelectorAll('[data-reset-tickets]').forEach(button => button.addEventListener('click', () => {
            selected = 'all';
            search.value = '';
            department.value = priority.value = 'all';
            page = 1;
            if (button.closest('#ticket-empty')) search.focus();
            render();
        }));
        document.getElementById('ticket-filter-toggle').addEventListener('click', event => {
            const panel = document.getElementById('ticket-filters');
            panel.hidden = !panel.hidden;
            event.currentTarget.setAttribute('aria-expanded', String(!panel.hidden));
        });
        previous.addEventListener('click', () => { if (page > 1) { page -= 1; render(); } });
        next.addEventListener('click', () => { if (page < pages) { page += 1; render(); } });
        render();
    }

    function initTicketDetails() {
        const heading = document.getElementById('ticket-detail-title');
        if (!heading) return;
        const ticketId = new URLSearchParams(window.location.search).get('ticket');
        // Only the domain request has a supplied conversation. Other records retain their own metadata.
        const records = {
            '5217': ['How Much Time Before The Domain Activates', 'Opened', 'Unread', 'Medium', 'Development', '11 Sep 2020'],
            '5216': ['Lorem Ipsum is simply dummy text', 'Opened', 'Waiting reply', 'High', 'Sales', '10 Sep 2020'],
            '5215': ['Contrary to popular belief', 'Opened', 'Answered', 'Low', 'Development', '10 Sep 2020'],
            '5214': ['There are many variations of passages', 'Closed', 'Not resolved', 'High', 'Development', '8 Sep 2020'],
            '5213': ['Where does it come from', 'Closed', 'Resolved', 'High', 'Development', '2 Sep 2020']
        };
        const record = Object.hasOwn(records, ticketId) ? records[ticketId] : null;
        if (ticketId !== null && ticketId !== '4215' && !record) {
            document.title = 'Ticket not found — TDesk';
            heading.textContent = "We couldn't find that ticket.";
            document.querySelectorAll('[data-ticket-number]').forEach(node => { node.textContent = 'Ticket not found'; });
            document.querySelector('.ticket-heading-meta').hidden = true;
            const backLink = document.querySelector('.ticket-heading > a');
            backLink.href = 'my-tickets.html';
            backLink.innerHTML = '<i class="fa-solid fa-arrow-left" aria-hidden="true"></i>Back to my tickets';
            document.querySelector('.ticket-detail-layout').classList.add('ticket-not-found');
            document.querySelector('.ticket-sidebar').hidden = true;
            document.querySelector('.ticket-conversation .ticket-section-heading').hidden = true;
            document.getElementById('ticket-conversation-content').hidden = true;
            document.getElementById('reply').hidden = true;
            const unavailable = document.getElementById('conversation-unavailable');
            unavailable.hidden = false;
            unavailable.querySelector('h3').textContent = 'This ticket is not available.';
            unavailable.querySelector('p').textContent = 'Check the ticket link, or return to your list to choose a conversation.';
            return;
        }
        if (record) {
            heading.textContent = record[0];
            document.title = `Ticket #${ticketId} — TDesk`;
            document.querySelectorAll('[data-ticket-number]').forEach(node => { node.textContent = `Ticket #${ticketId}`; });
            document.getElementById('detail-number').textContent = `#${ticketId}`;
            document.querySelectorAll('[data-detail-status]').forEach(node => {
                node.textContent = record[1];
                node.classList.toggle('ticket-status--closed', record[1] === 'Closed');
                node.classList.toggle('ticket-status--open', record[1] === 'Opened');
            });
            document.querySelector('[data-detail-reply]').textContent = record[2];
            ['priority', 'department', 'date'].forEach((name, index) => { document.getElementById(`detail-${name}`).textContent = record[index + 3]; });
            if (ticketId !== '5217') {
                document.getElementById('ticket-conversation-content').hidden = true;
                document.getElementById('conversation-unavailable').hidden = false;
                document.getElementById('conversation-count').textContent = 'No messages loaded';
            }
            if (record[1] === 'Closed') {
                const close = document.getElementById('close-ticket');
                close.innerHTML = '<i class="fa-solid fa-rotate-left" aria-hidden="true"></i>Reopen ticket';
                close.dataset.action = 'reopen';
            }
        }
        document.querySelectorAll('[data-ticket-attachment]').forEach(button => button.addEventListener('click', () => {
            showMessage('attachment-status', `${button.dataset.ticketAttachment} is listed in this conversation, but its download is not connected yet.`);
        }));
        document.getElementById('close-ticket').addEventListener('click', event => {
            const action = event.currentTarget.dataset.action === 'reopen' ? 'reopened' : 'closed';
            showMessage('close-ticket-status', `This ticket has not been ${action}. Ticket updates are not connected yet.`);
        });
        document.querySelectorAll('.rating-options input').forEach(input => input.addEventListener('change', () => {
            const rating = Number(input.value);
            document.querySelectorAll('.rating-options label').forEach((label, index) => label.classList.toggle('is-selected', index < rating));
            showMessage('rating-status', `${rating} out of 5 selected. Your rating has not been sent; feedback is not connected yet.`);
        }));
        const textarea = document.getElementById('ticket-reply');
        const form = document.getElementById('ticket-reply-form');
        document.getElementById('submit-ticket-reply').disabled = false;
        form.addEventListener('submit', event => {
            event.preventDefault();
            window.TDeskEditor?.synchronizeValues();
            // Parse inertly only to check for empty rich text; never inject a reply into the page.
            const content = new DOMParser().parseFromString(textarea.value, 'text/html');
            if (!content.body.textContent.trim() && !content.querySelector('img,video,iframe,table')) {
                showMessage('reply-status', 'Write a reply before submitting.');
                if (window.TDeskEditor) window.TDeskEditor.editor.focus();
                else textarea.focus();
                return;
            }
            showMessage('reply-status', 'Your reply has not been sent. Message delivery is not connected yet. Your text and selected files remain here.');
        });
        const files = document.getElementById('reply-files');
        const dropzone = document.getElementById('reply-dropzone');
        const selectedFiles = document.getElementById('selected-files');
        const renderFiles = () => {
            selectedFiles.replaceChildren();
            selectedFiles.hidden = files.files.length === 0;
            if (!files.files.length) return;
            selectedFiles.append(document.createTextNode(`Selected: ${Array.from(files.files, file => file.name).join(', ')}`));
            const clear = document.createElement('button');
            clear.type = 'button';
            clear.className = 'btn';
            clear.textContent = 'Remove files';
            clear.addEventListener('click', () => { files.value = ''; files.focus(); renderFiles(); });
            selectedFiles.append(clear);
        };
        files.addEventListener('change', renderFiles);
        let dragDepth = 0;
        const containsFiles = event => Array.from(event.dataTransfer?.types || []).includes('Files');
        dropzone.addEventListener('dragenter', event => {
            if (!containsFiles(event)) return;
            event.preventDefault();
            dragDepth += 1;
            dropzone.classList.add('dragover');
        });
        dropzone.addEventListener('dragover', event => { if (containsFiles(event)) { event.preventDefault(); event.dataTransfer.dropEffect = 'copy'; } });
        dropzone.addEventListener('dragleave', () => { dragDepth = Math.max(0, dragDepth - 1); if (!dragDepth) dropzone.classList.remove('dragover'); });
        dropzone.addEventListener('drop', event => {
            event.preventDefault();
            dragDepth = 0;
            dropzone.classList.remove('dragover');
            if (!event.dataTransfer?.files.length) return;
            try { files.files = event.dataTransfer.files; renderFiles(); }
            catch { showMessage('reply-status', 'Use Choose files to attach your files.'); }
        });
    }
    initTicketList();
    initTicketDetails();
})();
