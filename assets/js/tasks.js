(function () {
    const searchInput = document.getElementById('taskSearch');
    const statusSelect = document.getElementById('taskStatusFilter');
    const prioritySelect = document.getElementById('taskPriorityFilter');
    const tbody = document.getElementById('tasksTableBody');
    const pagination = document.getElementById('tasksPagination');

    if (!tbody) return;

    let debounceTimer = null;
    const dueBadgeLabels = { overdue: 'Overdue', 'due-today': 'Due Today', 'due-soon': 'Due Soon' };

    function currentParams(page) {
        const params = new URLSearchParams();
        if (searchInput.value.trim()) params.set('search', searchInput.value.trim());
        if (statusSelect.value) params.set('status', statusSelect.value);
        if (prioritySelect.value) params.set('priority', prioritySelect.value);
        params.set('page', page || 1);
        return params;
    }

    function statusLabel(status) {
        return status.replace('_', ' ').replace(/\b\w/g, function (c) { return c.toUpperCase(); });
    }

    function renderRows(rows) {
        if (rows.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7">No tasks found</td></tr>';
            return;
        }
        tbody.innerHTML = '';
        rows.forEach(function (row) {
            const tr = document.createElement('tr');

            const nameTd = document.createElement('td');
            nameTd.textContent = row.task_name;
            tr.appendChild(nameTd);

            const clientTd = document.createElement('td');
            clientTd.textContent = row.client_name;
            tr.appendChild(clientTd);

            const dueTd = document.createElement('td');
            dueTd.textContent = row.due_date + ' ';
            if (row.due_badge) {
                const badge = document.createElement('span');
                badge.className = 'badge ' + row.due_badge;
                badge.textContent = dueBadgeLabels[row.due_badge];
                dueTd.appendChild(badge);
            }
            tr.appendChild(dueTd);

            const priorityTd = document.createElement('td');
            const priorityBadge = document.createElement('span');
            priorityBadge.className = 'badge priority-' + row.priority.toLowerCase();
            priorityBadge.textContent = row.priority;
            priorityTd.appendChild(priorityBadge);
            tr.appendChild(priorityTd);

            const assignedTd = document.createElement('td');
            assignedTd.textContent = row.assigned_name;
            tr.appendChild(assignedTd);

            const statusTd = document.createElement('td');
            const statusBadge = document.createElement('span');
            statusBadge.className = 'badge status-' + row.status;
            statusBadge.textContent = statusLabel(row.status);
            statusTd.appendChild(statusBadge);
            tr.appendChild(statusTd);

            const actionsTd = document.createElement('td');
            actionsTd.className = 'action';
            let html = '<a href="edit_tasks.php?id=' + row.id + '">Edit</a>';
            if (row.can_complete) {
                html += '<form method="POST" action="update_task_status.php" class="inline-form">' +
                    window.tasksCsrfField +
                    '<input type="hidden" name="id" value="' + row.id + '">' +
                    '<input type="hidden" name="status" value="completed">' +
                    '<button type="submit" class="btn-outline">Complete</button></form>';
            }
            html += '<form method="POST" action="delete_tasks.php" class="inline-form" data-confirm="Delete this task?">' +
                window.tasksCsrfField +
                '<input type="hidden" name="id" value="' + row.id + '">' +
                '<button type="submit" class="btn-outline">Delete</button></form>';
            actionsTd.innerHTML = html;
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

    function loadTasks(page) {
        const params = currentParams(page);
        history.replaceState(null, '', '?' + params.toString());

        fetch('tasks_search.php?' + params.toString())
            .then(function (res) { return res.json(); })
            .then(function (data) {
                renderRows(data.rows);
                renderPagination(data.page, data.totalPages);
            })
            .catch(function () {
                tbody.innerHTML = '<tr><td colspan="7">Could not load tasks. Try again.</td></tr>';
            });
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function () { loadTasks(1); }, 350);
    });
    statusSelect.addEventListener('change', function () { loadTasks(1); });
    prioritySelect.addEventListener('change', function () { loadTasks(1); });

    pagination.addEventListener('click', function (e) {
        const link = e.target.closest('.page-btn');
        if (!link) return;
        e.preventDefault();
        loadTasks(parseInt(link.dataset.page, 10) || 1);
    });

    tbody.addEventListener('submit', function (e) {
        const form = e.target.closest('.inline-form');
        if (!form || !form.dataset.confirm) return;
        if (!window.confirm(form.dataset.confirm)) e.preventDefault();
    });
})();