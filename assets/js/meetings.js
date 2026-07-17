(function () {
    const filterSelect = document.getElementById('meetingFilter');
    const tbody = document.getElementById('meetingsTableBody');
    const pagination = document.getElementById('meetingsPagination');

    if (!tbody) return;

    function currentParams(page) {
        const params = new URLSearchParams();
        params.set('filter', filterSelect.value);
        params.set('page', page || 1);
        return params;
    }

    function renderRows(rows) {
        if (rows.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6">No meetings found</td></tr>';
            return;
        }
        tbody.innerHTML = '';
        rows.forEach(function (row) {
            const tr = document.createElement('tr');

            [row.client_name, row.date, row.time].forEach(function (val) {
                const td = document.createElement('td');
                td.textContent = val;
                tr.appendChild(td);
            });

            const typeTd = document.createElement('td');
            const badge = document.createElement('span');
            badge.className = 'badge meeting-type';
            badge.textContent = row.type;
            typeTd.appendChild(badge);
            tr.appendChild(typeTd);

            const notesTd = document.createElement('td');
            notesTd.textContent = row.notes;
            tr.appendChild(notesTd);

            const actionsTd = document.createElement('td');
            actionsTd.className = 'action';
            actionsTd.innerHTML =
                '<a href="edit_meetings.php?id=' + row.id + '">Edit</a>' +
                '<form method="POST" action="delete_meetings.php" class="inline-form" data-confirm="Cancel this meeting?">' +
                window.meetingsCsrfField +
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

    function loadMeetings(page) {
        const params = currentParams(page);
        history.replaceState(null, '', '?' + params.toString());

        fetch('meetings_search.php?' + params.toString())
            .then(function (res) { return res.json(); })
            .then(function (data) {
                renderRows(data.rows);
                renderPagination(data.page, data.totalPages);
            })
            .catch(function () {
                tbody.innerHTML = '<tr><td colspan="6">Could not load meetings. Try again.</td></tr>';
            });
    }

    filterSelect.addEventListener('change', function () { loadMeetings(1); });

    pagination.addEventListener('click', function (e) {
        const link = e.target.closest('.page-btn');
        if (!link) return;
        e.preventDefault();
        loadMeetings(parseInt(link.dataset.page, 10) || 1);
    });

    tbody.addEventListener('submit', function (e) {
        const form = e.target.closest('.inline-form');
        if (!form || !form.dataset.confirm) return;
        if (!window.confirm(form.dataset.confirm)) e.preventDefault();
    });
})();