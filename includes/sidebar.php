<?php
$uri = $_SERVER['REQUEST_URI'];

function activeLink(string $path): string {
    global $uri;
    return str_contains($uri, $path) ? 'active' : '';
}

$isHome = (basename($_SERVER['PHP_SELF']) === 'index.php' && !str_contains($uri, 'modules'));
?>

<div class="sidebar" id="sidebar">
    <h2>Agency CRM</h2>
    <ul>
        <li>
            <a href="/crm/index.php" class="<?= $isHome ? 'active' : '' ?>">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="/crm/modules/leads/leads.php" class="<?= activeLink('/leads/') ?>">
                <i class="fas fa-user-plus"></i> Leads
            </a>
        </li>
        <li>
            <a href="/crm/modules/clients/clients.php" class="<?= activeLink('/clients/') ?>">
                <i class="fas fa-users"></i> Clients
            </a>
        </li>
        <li>
            <a href="/crm/modules/projects/projects.php" class="<?= activeLink('/projects/') ?>">
                <i class="fas fa-briefcase"></i> Projects
            </a>
        </li>
        <li>
            <a href="/crm/modules/tasks/tasks.php" class="<?= activeLink('/tasks/') ?>">
                <i class="fas fa-check-square"></i> Tasks
            </a>
        </li>
        <li>
            <a href="/crm/modules/meetings/meetings.php" class="<?= activeLink('/meetings/meetings.php') ?>">
                <i class="fas fa-handshake"></i> Meetings
            </a>
        </li>
        <li>
            <a href="/crm/modules/meetings/calendar.php" class="<?= activeLink('/meetings/calendar.php') ?>">
                <i class="fas fa-calendar-alt"></i> Calendar
            </a>
        </li>
        <li>
            <a href="/crm/modules/invoices/invoices.php" class="<?= activeLink('/invoices/') ?>">
                <i class="fas fa-file-invoice"></i> Invoices
            </a>
        </li>
        <li>
            <a href="/crm/modules/teams/teams.php" class="<?= activeLink('/teams/') ?>">
                <i class="fas fa-user-friends"></i> Team
            </a>
        </li>
        <li>
            <a href="/crm/modules/settings/settings.php" class="<?= activeLink('/settings/') ?>">
                <i class="fas fa-cog"></i> Settings
            </a>
        </li>
        <li>
            <a href="/crm/auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </li>
    </ul>
</div>