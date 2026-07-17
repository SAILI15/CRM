(function () {
    const searchInput  = document.getElementById('clientSearch');
    const statusSelect = document.getElementById('clientStatusFilter');
    const tbody        = document.getElementById('clientsTableBody');
    const pagination    = document.getElementById('clientsPagination');
    const exportLink    = document.getElementById('clientsExportLink');

    if (!tbody) return;

    let debounceTimer = null;

    function currentParams(page) {
        const params = new URLSearchParams();
        if (searchInput.value.trim()) params.set('search', searchInput.value.trim());
        if (statusSelect.value) params.set('status', statusSelect.value);
        params.set('page', page || 1);
        return params;
    }

    function renderRows(rows) {
        if (rows.length === 0) {
            tbody.innerHTML = '<tr><td colspan="8">No clients found</td></tr>';
            return;
        }
        tbody.innerHTML = '';
        rows.forEach(function (row) {
            const tr = document.createElement('tr');

            [row.name, row.company, row.email, row.phone].forEach(function (val) {
                const td = document.createElement('td');
                td.textContent = val || '';
                tr.appendChild(td);
            });

            const statusTd = document.createElement('td');
            const badge = document.createElement('span');
            badge.className = 'badge ' + row.status;
            badge.textContent = row.status.charAt(0).toUpperCase() + row.status.slice(1);
            statusTd.appendChild(badge);
            tr.appendChild(statusTd);

            const lastContactTd = document.createElement('td');
            lastContactTd.textContent = row.last_contact;
            tr.appendChild(lastContactTd);

            const assignedTd = document.createElement('td');
            assignedTd.textContent = row.assigned_name;
            tr.appendChild(assignedTd);

            const actionsTd = document.createElement('td');
            actionsTd.className = 'action';
            actionsTd.innerHTML =
                '<a href="edit_clients.php?id=' + row.id + '">Edit</a>' +
                '<form method="POST" action="delete_clients.php" class="inline-form" data-confirm="Delete this client?">' +
                window.clientsCsrfField +
                '<input type="hidden" name="id" value="' + row.id + '">' +
                '<button type="submit" class="btn-outline">Delete</button></form>';
            tr.appendChild(actionsTd);

            tbody.appendChild(tr);
        });
    }

    function renderPagination(page, totalPages) {
        let html = '';
        for (let p = 1; p <= totalPages; p++) {
            html += '<a href="#" data-page="' + p + '" class="page-btn' + (p === page ? ' active' : '') + '">' + p + '</a>';
        }
        pagination.innerHTML = html;
    }

    function loadClients(page) {
        const params = currentParams(page);
        history.replaceState(null, '', '?' + params.toString());
        if (exportLink) exportLink.href = 'export_clients.php?' + params.toString();

        fetch('clients_search.php?' + params.toString())
            .then(function (res) { return res.json(); })
            .then(function (data) {
                renderRows(data.rows);
                renderPagination(data.page, data.totalPages);
            })
            .catch(function () {
                tbody.innerHTML = '<tr><td colspan="8">Could not load clients. Try again.</td></tr>';
            });
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function () { loadClients(1); }, 350);
    });
    statusSelect.addEventListener('change', function () { loadClients(1); });

    pagination.addEventListener('click', function (e) {
        const link = e.target.closest('.page-btn');
        if (!link) return;
        e.preventDefault();
        loadClients(parseInt(link.dataset.page, 10) || 1);
    });

    tbody.addEventListener('submit', function (e) {
        const form = e.target.closest('.inline-form');
        if (!form) return;
        if (!window.confirm(form.dataset.confirm || 'Are you sure?')) e.preventDefault();
    });
})();