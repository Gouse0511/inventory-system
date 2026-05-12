<?php include 'includes/header.php'; ?>

<div class="dashboard-grid">
    <div class="kpi-card">
        <div class="kpi-icon" style="background-color: rgba(99, 102, 241, 0.2); color: var(--primary);">
            <i class="fas fa-box"></i>
        </div>
        <div class="kpi-details">
            <h4>Total Products</h4>
            <h2 id="kpi-products">0</h2>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon" style="background-color: rgba(34, 197, 94, 0.2); color: var(--success);">
            <i class="fas fa-dollar-sign"></i>
        </div>
        <div class="kpi-details">
            <h4>Total Stock Value</h4>
            <h2 id="kpi-value">$0.00</h2>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon" style="background-color: rgba(245, 158, 11, 0.2); color: var(--warning);">
            <i class="fas fa-calendar-alt"></i>
        </div>
        <div class="kpi-details">
            <h4>Pending Orders</h4>
            <h2 id="kpi-orders">0</h2>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon" style="background-color: rgba(239, 68, 68, 0.2); color: var(--danger);">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="kpi-details">
            <h4>Low Stock Alerts</h4>
            <h2 id="kpi-alerts">0</h2>
        </div>
    </div>
</div>

<div class="charts-grid">
    <div class="card">
        <div class="card-header">
            <h3>Stock Movements (30 Days)</h3>
        </div>
        <div class="chart-container">
            <canvas id="movementsChart"></canvas>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h3>Top 5 Products</h3>
        </div>
        <div class="chart-container">
            <canvas id="topProductsChart"></canvas>
        </div>
    </div>
</div>

<div class="tables-grid">
    <div class="card">
        <div class="card-header">
            <h3>Recent Movements</h3>
            <a href="/pages/stock.php" class="btn btn-primary" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">View All</a>
        </div>
        <div id="recent-movements-list">
            <!-- Populated via JS -->
            <p class="text-muted text-center py-3">Loading...</p>
        </div>
    </div>
    <div class="card" style="border-left: 4px solid var(--danger);">
        <div class="card-header">
            <h3>Low Stock Products</h3>
            <a href="/pages/reports.php" class="btn btn-secondary" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">View Report</a>
        </div>
        <div id="low-stock-list">
            <p class="text-muted text-center py-3">Loading...</p>
        </div>
    </div>
</div>

<script src="/assets/js/charts.js"></script>

<?php include 'includes/footer.php'; ?>
