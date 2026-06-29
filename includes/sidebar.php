<?php
/* sidebar.php
   FIX: Hamburger button moved INSIDE sidebar (top area), not floating
        over page content. This is its correct, permanent home.
*/

$uri = $_SERVER['REQUEST_URI'];

function activeLink(string $path): string {
    global $uri;
    return str_contains($uri, $path) ? 'active' : '';
}

$isHome = (basename($_SERVER['PHP_SELF']) === 'index.php' && !str_contains($uri, 'modules'));
?>

<div class="sidebar" id="sidebar">

    <div class="sidebar-top">
        <h2>Agency CRM</h2>
        <button id="menuToggle" class="menu-toggle" aria-label="Toggle sidebar">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <ul>
        <li>
            <a href="/crm/index.php" class="<?= $isHome ? 'active' : '' ?>">
                <i class="fas fa-home"></i> <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="/crm/modules/leads/leads.php" class="<?= activeLink('/leads/') ?>">
                <i class="fas fa-user-plus"></i> <span>Leads</span>
            </a>
        </li>
        <li>
            <a href="/crm/modules/clients/clients.php" class="<?= activeLink('/clients/') ?>">
                <i class="fas fa-users"></i> <span>Clients</span>
            </a>
        </li>
        <li>
            <a href="/crm/modules/projects/projects.php" class="<?= activeLink('/projects/') ?>">
                <i class="fas fa-briefcase"></i> <span>Projects</span>
            </a>
        </li>
        <li>
            <a href="/crm/modules/invoices/invoices.php" class="<?= activeLink('/invoices/') ?>">
                <i class="fas fa-file-invoice"></i> <span>Invoices</span>
            </a>
        </li>
        <li>
            <a href="/crm/modules/teams/teams.php" class="<?= activeLink('/teams/') ?>">
                <i class="fas fa-user-friends"></i> <span>Team</span>
            </a>
        </li>
        <li>
            <a href="/crm/modules/settings/settings.php" class="<?= activeLink('/settings/') ?>">
                <i class="fas fa-cog"></i> <span>Settings</span>
            </a>
        </li>
        <li>
            <a href="/crm/auth/logout.php">
                <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
            </a>
        </li>
    </ul>
</div>
