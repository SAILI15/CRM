document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('projectSearch');
    const statusFilter = document.getElementById('projectStatusFilter');
    const rows = Array.from(document.querySelectorAll('#projectTable tbody tr[data-status]'));

    function applyFilters() {
        const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
        const status = statusFilter ? statusFilter.value : '';

        rows.forEach((row) => {
            const matchesSearch = !query || row.innerText.toLowerCase().includes(query);
            const matchesStatus = !status || row.dataset.status === status;
            row.style.display = matchesSearch && matchesStatus ? '' : 'none';
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }

    if (statusFilter) {
        statusFilter.addEventListener('change', applyFilters);
    }

    document.querySelectorAll('.delete-form').forEach((form) => {
        form.addEventListener('submit', function (event) {
            const message = form.dataset.confirm || 'Delete this item?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    const statusInput = document.getElementById('status');
    const progressInput = document.getElementById('progress');
    const progressByStatus = {
        requirement: 12,
        design: 28,
        development: 55,
        testing: 75,
        deployment: 90,
        maintenance: 95,
        completed: 100,
        on_hold: 35
    };

    if (statusInput && progressInput) {
        statusInput.addEventListener('change', function () {
            const nextProgress = progressByStatus[statusInput.value];
            if (typeof nextProgress === 'number') {
                progressInput.value = nextProgress;
            }
        });
    }
});
