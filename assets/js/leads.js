(function () {
    const searchInput = document.getElementById('leadSearch');
    const statusSelect = document.getElementById('leadStatusFilter');
    const tbody = document.getElementById('leadsTableBody');
    const pagination = document.getElementById('leadsPagination');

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
            tbody.innerHTML = '<tr><td colspan="6">No leads found</td></tr>';
            return;
        }
        tbody.innerHTML = '';
        rows.forEach(function (row) {
            const tr = document.createElement('tr');

            [row.name, row.contact, row.service].forEach(function (val) {
                const td = document.createElement('td');
                td.textContent = val;
                tr.appendChild(td);
            });

            const statusTd = document.createElement('td');
            statusTd.textContent = row.status;
            tr.appendChild(statusTd);

            const actionsTd = document.createElement('td');
            actionsTd.className = 'action';
            actionsTd.innerHTML =
                '<a href="edit_leads.php?id=' + row.id + '">Edit</a>' +
                '<form method="POST" action="delete_leads.php" class="inline-form" data-confirm="Delete this lead?">' +
                window.leadsCsrfField +
                '<input type="hidden" name="id" value="' + row.id + '">' +
                '<button type="submit" class="btn-outline">Delete</button></form><br>' +
                '<form method="POST" action="update_status.php" class="inline-form">' +
                window.leadsCsrfField +
                '<input type="hidden" name="id" value="' + row.id + '">' +
                '<button type="submit" name="status" value="Won" class="btn-outline">Won</button>' +
                '<button type="submit" name="status" value="Lost" class="btn-outline">Lost</button></form>';
            tr.appendChild(actionsTd);

            const dateTd = document.createElement('td');
            dateTd.textContent = row.created_at;
            tr.appendChild(dateTd);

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

    function loadLeads(page) {
        const params = currentParams(page);
        history.replaceState(null, '', '?' + params.toString());

        fetch('leads_search.php?' + params.toString())
            .then(function (res) { return res.json(); })
            .then(function (data) {
                renderRows(data.rows);
                renderPagination(data.page, data.totalPages);
            })
            .catch(function () {
                tbody.innerHTML = '<tr><td colspan="6">Could not load leads. Try again.</td></tr>';
            });
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function () { loadLeads(1); }, 350);
    });
    statusSelect.addEventListener('change', function () { loadLeads(1); });

    pagination.addEventListener('click', function (e) {
        const link = e.target.closest('.page-btn');
        if (!link) return;
        e.preventDefault();
        loadLeads(parseInt(link.dataset.page, 10) || 1);
    });

    tbody.addEventListener('submit', function (e) {
        const form = e.target.closest('.inline-form');
        if (!form || !form.dataset.confirm) return;
        if (!window.confirm(form.dataset.confirm)) e.preventDefault();
    });
})();