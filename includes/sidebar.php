<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-cubes logo-icon"></i>
        <h2>StockMaster</h2>
    </div>
    <ul class="nav-list">
        <li class="nav-item">
            <a href="/dashboard.php" class="nav-link <?php echo $currentPage == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="/pages/products.php" class="nav-link <?php echo $currentPage == 'products.php' ? 'active' : ''; ?>">
                <i class="fas fa-box"></i> Products
            </a>
        </li>
        <li class="nav-item">
            <a href="/pages/categories.php" class="nav-link <?php echo $currentPage == 'categories.php' ? 'active' : ''; ?>">
                <i class="fas fa-tags"></i> Categories
            </a>
        </li>
        <li class="nav-item">
            <a href="/pages/suppliers.php" class="nav-link <?php echo $currentPage == 'suppliers.php' ? 'active' : ''; ?>">
                <i class="fas fa-truck"></i> Suppliers
            </a>
        </li>
        <li class="nav-item">
            <a href="/pages/stock.php" class="nav-link <?php echo $currentPage == 'stock.php' ? 'active' : ''; ?>">
                <i class="fas fa-exchange-alt"></i> Stock Adjustments
            </a>
        </li>
        <li class="nav-item">
            <a href="/pages/orders.php" class="nav-link <?php echo $currentPage == 'orders.php' ? 'active' : ''; ?>">
                <i class="fas fa-file-invoice-dollar"></i> Purchase Orders
            </a>
        </li>
        <li class="nav-item">
            <a href="/pages/reports.php" class="nav-link <?php echo $currentPage == 'reports.php' ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i> Reports
            </a>
        </li>
    </ul>
    <div class="sidebar-footer">
        <a href="/logout.php" class="nav-link logout-link">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</aside>
