document.addEventListener('DOMContentLoaded', async () => {
    // Fetch Dashboard Stats
    const res = await API.get('dashboard/stats.php');
    if (!res || res.status !== 'success') return;
    
    const data = res.data;
    
    // Fill KPIs
    document.getElementById('kpi-products').textContent = data.total_products || 0;
    document.getElementById('kpi-value').textContent = formatCurrency(data.total_value || 0);
    document.getElementById('kpi-orders').textContent = data.pending_orders || 0;
    document.getElementById('kpi-alerts').textContent = data.low_stock_alerts || 0;
    
    // Render charts
    initMovementsChart(data.movements_30_days || []);
    initTopProductsChart(data.top_products || []);
    
    // Render Recent
    renderRecentMovements(data.recent_movements || []);
    
    // Note: To get actual low stock we need to call the low stock API or modify stats API to return them.
    // Calling low stock api to populate list:
    fetchLowStock();
});

function initMovementsChart(dataArr) {
    const ctx = document.getElementById('movementsChart').getContext('2d');
    
    const labels = dataArr.map(d => d.date);
    const dataIn = dataArr.map(d => d.total_in);
    const dataOut = dataArr.map(d => d.total_out);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Stock In',
                    data: dataIn,
                    borderColor: '#22c55e',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Stock Out',
                    data: dataOut,
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245, 158, 11, 0.1)',
                    tension: 0.4,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { labels: { color: '#f1f5f9' } }
            },
            scales: {
                x: { ticks: { color: '#94a3b8' }, grid: { color: '#334155' } },
                y: { ticks: { color: '#94a3b8' }, grid: { color: '#334155' } }
            }
        }
    });
}

function initTopProductsChart(dataArr) {
    const ctx = document.getElementById('topProductsChart').getContext('2d');
    
    const labels = dataArr.map(d => d.name);
    const dataVals = dataArr.map(d => d.current_stock);
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Current Stock',
                data: dataVals,
                backgroundColor: '#6366f1',
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: { ticks: { color: '#94a3b8', maxRotation: 45, minRotation: 45 }, grid: { display: false } },
                y: { ticks: { color: '#94a3b8' }, grid: { color: '#334155' } }
            }
        }
    });
}

function renderRecentMovements(moves) {
    const container = document.getElementById('recent-movements-list');
    if (moves.length === 0) {
        container.innerHTML = '<p class="text-muted" style="color:var(--text-muted)">No recent movements</p>';
        return;
    }
    
    let html = '';
    moves.forEach(m => {
        let typeClass = (m.type === 'in' || m.type === 'return' || m.type === 'adjustment') ? 'qty-in' : 'qty-out';
        let sign = (m.type === 'in' || m.type === 'return') ? '+' : (m.type === 'out' ? '-' : '');
        html += `
            <div class="movement-item">
                <div class="movement-info">
                    <h4>${m.product_name}</h4>
                    <p>${formatDate(m.created_at)} | ${m.type.toUpperCase()}</p>
                </div>
                <div class="movement-qty ${typeClass}">
                    ${sign}${m.quantity}
                </div>
            </div>
        `;
    });
    container.innerHTML = html;
}

async function fetchLowStock() {
    const container = document.getElementById('low-stock-list');
    const res = await API.get('stock/low_stock.php');
    if (!res || res.status !== 'success') return;
    
    const maxItems = res.data.slice(0, 5); // show max 5
    if (maxItems.length === 0) {
        container.innerHTML = '<p style="color:var(--text-muted)">All stock levels are optimal.</p>';
        return;
    }
    
    let html = '';
    maxItems.forEach(p => {
        html += `
            <div class="movement-item">
                <div class="movement-info">
                    <h4 style="color: var(--danger)">${p.name}</h4>
                    <p>SKU: ${p.sku}</p>
                </div>
                <div style="text-align: right">
                    <div style="font-weight: bold; color: var(--danger)">${p.current_stock} remaining</div>
                    <div style="font-size: 0.8rem; color: var(--text-muted)">Min: ${p.min_stock_level}</div>
                </div>
            </div>
        `;
    });
    container.innerHTML = html;
}
