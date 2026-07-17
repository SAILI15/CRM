<?php
include '../../config/db.php';
include '../../includes/auth_check.php';
include_once '../../includes/functions.php';

$pageCSS = ["assets/css/main.css", "assets/css/meetings.css"];
include '../../includes/header.php';
include '../../includes/sidebar.php';
?>
<div class="main">
    <div class="top-bar">
        <h2>Calendar</h2>
        <div>
            <a href="meetings.php" class="btn btn-outline">List View</a>
            <a href="add_meetings.php" class="btn btn-primary">+ Schedule Meeting</a>
        </div>
    </div>

    <div class="table-box">
        <div id="calendar"></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.21/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 'auto',
        events: 'calendar_events.php',
        eventClick: function (info) {
            if (info.event.url) {
                info.jsEvent.preventDefault();
                window.location.href = info.event.url;
            }
        }
    });
    calendar.render();
});
</script>

<?php include '../../includes/footer.php'; ?>