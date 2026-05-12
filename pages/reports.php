<?php include '../includes/header.php'; ?>

<style>
@media print {
    body { background-color: #fff; color: #000; }
    .sidebar, .top-header, .btn, form { display: none !important; }
    .main-content { margin-left: 0; padding: 0; }
    .card { border: none; box-shadow: none; background: #fff; }
    table.dataTable { border-collapse: collapse !important; color: #000 !important; }
    table.dataTable thead th { background-color: #f1f5f9; color: #000; }
    canvas { max-width: 100%; }
}
</style>

<div class="card" style="margin-bottom: 2rem;">
    <div class="card-header">
        <h3>Movement Report</h3>
        <button class="btn btn-secondary" onclick="window.print()"><i class="fas fa-print"></i> Print / Save PDF</button>
    </div>
    
    <form id="reportFilter" style="display: flex; gap: 1rem; align-items: flex-end; margin-bottom: 1.5rem;">
        <div class="form-group" style="margin-bottom: 0;">
            <label>From Date</label>
            <input type="date" id="filterFrom" class="form-control">
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label>To Date</label>
            <input type="date" id="filterTo" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Generate Report</button>
        <button type="button" class="btn btn-secondary" id="clearFilterBtn">Clear</button>
    </form>
    
    <div class="grid-2">
        <div class="form-group">
            <h4 style="margin-bottom: 1rem;">Movement Summary</h4>
            <div style="height: 300px;">
                <canvas id="reportChart"></canvas>
            </div>
        </div>
        <div class="form-group">
            <h4 style="margin-bottom: 1rem;">Movement Log</h4>
            <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                <table class="display" style="width: 100%; border-collapse: collapse;">
                    <thead style="background:var(--bg-color)">
                        <tr>
                            <th style="padding: 0.5rem; text-align: left;">Date</th>
                            <th style="padding: 0.5rem; text-align: left;">Product</th>
                            <th style="padding: 0.5rem; text-align: center;">Type</th>
                            <th style="padding: 0.5rem; text-align: right;">Qty</th>
                        </tr>
                    </thead>
                    <tbody id="movementLogBody">
                        <!-- Populated via JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Current Stock Valuation</h3>
        <h3 id="totalValuationText" style="color: var(--success);">$0.00</h3>
    </div>
    <div class="table-responsive">
        <table id="valuationTable" class="display" style="width:100%">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Product Name</th>
                    <th>Current Stock</th>
                    <th>Cost Price</th>
                    <th>Selling Price</th>
                    <th>Total Value</th>
                </tr>
            </thead>
            <tbody>
                <!-- Populated via JS -->
            </tbody>
        </table>
    </div>
</div>

<script>
let valTable;
let reportChartInstance;

$(document).ready(function() {
    loadValuation();
    loadMovementReport(); // Load all initial
    
    // Set default dates to past 30 days
    const to = new Date();
    const from = new Date();
    from.setDate(from.getDate() - 30);
    
    $('#filterFrom').val(from.toISOString().split('T')[0]);
    $('#filterTo').val(to.toISOString().split('T')[0]);
    
    $('#reportFilter').submit(e => {
        e.preventDefault();
        loadMovementReport();
    });
    
    $('#clearFilterBtn').click(() => {
        $('#filterFrom').val('');
        $('#filterTo').val('');
        loadMovementReport();
    });
});

async function loadValuation() {
    const res = await API.get('reports/stock_value.php');
    if (!res || res.status !== 'success') return;
    
    if (valTable) valTable.destroy();
    
    const tbody = $('#valuationTable tbody');
    tbody.empty();
    
    let grandTotal = 0;
    
    res.data.forEach(p => {
        const val = parseFloat(p.total_value);
        grandTotal += val;
        
        tbody.append(`
            <tr>
                <td>${p.sku}</td>
                <td><strong>${p.name}</strong></td>
                <td>${p.current_stock}</td>
                <td>${formatCurrency(p.cost_price)}</td>
                <td>${formatCurrency(p.selling_price)}</td>
                <td><strong>${formatCurrency(val)}</strong></td>
            </tr>
        `);
    });
    
    $('#totalValuationText').text('Total: ' + formatCurrency(grandTotal));
    valTable = $('#valuationTable').DataTable({ order: [[5, "desc"]] });
}

async function loadMovementReport() {
    const from = $('#filterFrom').val();
    const to = $('#filterTo').val();
    
    let url = 'reports/movement.php';
    let params = [];
    if(from) params.push('from=' + from);
    if(to) params.push('to=' + to);
    if(params.length > 0) url += '?' + params.join('&');
    
    const res = await API.get(url);
    if (!res || res.status !== 'success') return;
    
    const movements = res.data;
    const tbody = $('#movementLogBody');
    tbody.empty();
    
    // Aggregate data for Chart
    let typedData = { 'in': 0, 'out': 0, 'adjustment': 0, 'return': 0 };
    
    movements.forEach(m => {
        typedData[m.type] += parseInt(m.quantity);
        
        let sign = (m.type === 'in' || m.type === 'return') ? '+' : (m.type === 'out' ? '-' : '');
        let colorClass = sign === '+' ? 'qty-in' : (sign === '-' ? 'qty-out' : '');
        
        tbody.append(`
            <tr style="border-bottom: 1px solid var(--border-color);">
                <td style="padding: 0.5rem; font-size: 0.85rem;">${formatDate(m.created_at)}</td>
                <td style="padding: 0.5rem;">${m.product_name}</td>
                <td style="padding: 0.5rem; text-align: center;">${m.type.toUpperCase()}</td>
                <td style="padding: 0.5rem; text-align: right;" class="${colorClass}">${sign}${m.quantity}</td>
            </tr>
        `);
    });
    
    if (movements.length === 0) {
        tbody.append('<tr><td colspan="4" class="text-center" style="padding:1rem;">No movements found for this period.</td></tr>');
    }
    
    renderChart(typedData);
}

function renderChart(dataObj) {
    const ctx = document.getElementById('reportChart').getContext('2d');
    
    if (reportChartInstance) {
        reportChartInstance.destroy();
    }
    
    reportChartInstance = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Stock In', 'Stock Out', 'Returns', 'Adjustments'],
            datasets: [{
                data: [dataObj['in'], dataObj['out'], dataObj['return'], dataObj['adjustment']],
                backgroundColor: [
                    '#22c55e', // in (success)
                    '#f59e0b', // out (warning)
                    '#3b82f6', // return (blue)
                    '#6366f1'  // adjustment (indigo)
                ],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'right', labels: { color: '#f1f5f9' } }
            }
        }
    });
}
</script>

<?php include '../includes/footer.php'; ?>
