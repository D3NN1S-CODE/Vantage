<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="sidebar-brand">Vantage</div>
    </div>
    <nav class="sidebar-nav">
        <ul style="list-style: none; padding: 0; margin: 0;">
            <li class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
                <a href="dashboard.php" class="nav-link">Dashboard</a>
            </li>
            
            <li class="nav-item <?php echo (strpos(basename($_SERVER['PHP_SELF']), 'customer') !== false) ? 'active' : ''; ?>">
                <div class="nav-link dropdown-toggle" onclick="toggleDropdown('customerDropdown')">
                    Customers <span class="arrow">&#x25BC;</span>
                </div>
                <ul id="customerDropdown" class="dropdown-menu">
                    <li><a href="customer_stats.php" class="dropdown-link">Statistics</a></li>
                    <li><a href="customer_view.php" class="dropdown-link">View All</a></li>
                    <li><a href="customer_create.php" class="dropdown-link">Create New</a></li>
                </ul>
            </li>

            <li class="nav-item <?php echo (strpos(basename($_SERVER['PHP_SELF']), 'loan') !== false) ? 'active' : ''; ?>">
                <div class="nav-link dropdown-toggle" onclick="toggleDropdown('loanDropdown')">
                    Loans <span class="arrow">&#x25BC;</span>
                </div>
                <ul id="loanDropdown" class="dropdown-menu">
                    <li><a href="loan_stats.php" class="dropdown-link">Statistics</a></li>
                    <li><a href="loan_view.php" class="dropdown-link">View All</a></li>
                    <li><a href="loan_create.php" class="dropdown-link">Create New</a></li>
                </ul>
            </li>

            <li class="nav-item <?php echo (strpos(basename($_SERVER['PHP_SELF']), 'savings') !== false) ? 'active' : ''; ?>">
                <div class="nav-link dropdown-toggle" onclick="toggleDropdown('savingsDropdown')">
                    Savings <span class="arrow">&#x25BC;</span>
                </div>
                <ul id="savingsDropdown" class="dropdown-menu">
                    <li><a href="savings_stats.php" class="dropdown-link">Statistics</a></li>
                    <li><a href="savings_view.php" class="dropdown-link">View All</a></li>
                    <li><a href="savings_update.php" class="dropdown-link">Update</a></li>
                </ul>
            </li>

            <li class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'history.php') ? 'active' : ''; ?>">
                <a href="history.php" class="nav-link">History</a>
            </li>
        </ul>
    </nav>
    <div class="sidebar-footer" style="margin-top: auto; padding-top: 2rem;">
        <a href="logout.php" class="nav-link">Log Out</a>
    </div>
</aside>

<style>
.sidebar-brand {
    font-weight: 900;
    font-size: 1.6rem;
    letter-spacing: -0.5px;
    margin-bottom: 2rem;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}
.nav-item { margin-bottom: 0.5rem; }
.nav-link {
    display: block;
    padding: 0.75rem 1rem;
    color: var(--text-grey);
    text-decoration: none;
    font-weight: 500;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}
.nav-item.active .nav-link, .nav-link:hover {
    background: var(--primary-gradient);
    color: white;
}
.dropdown-menu {
    list-style: none;
    padding-left: 1.5rem;
    display: none;
}
.dropdown-menu.show { display: block; }
.dropdown-link {
    display: block;
    padding: 0.5rem 1rem;
    color: var(--text-grey);
    text-decoration: none;
    font-size: 0.9rem;
    border-radius: 8px;
    transition: all 0.3s ease;
}
.dropdown-link:hover {
    background-color: rgba(29, 78, 216, 0.10);
    color: var(--primary-blue);
}
.arrow { font-size: 0.6rem; float: right; margin-top: 0.3rem; }
</style>

<script>
function toggleDropdown(id) {
    var dropdown = document.getElementById(id);
    dropdown.classList.toggle('show');
}
</script>
