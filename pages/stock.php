<?php include '../includes/header.php'; ?>

<div class="grid-2">
    <!-- Adjustment Form -->
    <div class="card">
        <div class="card-header">
            <h3>New Stock Adjustment</h3>
        </div>
        <form id="stockForm">
            <div class="form-group">
                <label>Product</label>
                <select id="adjProduct" class="form-control" required></select>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label>Adjustment Type</label>
                    <select id="adjType" class="form-control" required>
                        <option value="in">Stock IN (+)</option>
                        <option value="out">Stock OUT (-)</option>
                        <option value="return">Return (+)</option>
                        <option value="adjustment">Set Exact Adjust (=)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" min="1" id="adjQty" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label>Reference (e.g. PO Number or Invoice)</label>
                <input type="text" id="adjRef" class="form-control">
            </div>
            <div class="form-group">
                <label>Note / Reason</label>
                <textarea id="adjNote" class="form-control" rows="2"></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Record Adjustment</button>
        </form>
    </div>

    <!-- Quick Stats -->
    <div class="card d-flex flex-column justify-content-center">
        <div class="card-header">
            <h3>Recent Activity</h3>
        </div>
        <div id="recentActivityList">
            <p class="text-muted">Loading...</p>
        </div>
    </div>
</div>

<div class="card" style="margin-top: 1.5rem;">
    <div class="card-header">
        <h3>Movement History</h3>
        <button class="btn btn-secondary" onclick="exportTableToCSV('stock_history.csv')"><i class="fas fa-file-csv"></i> Export CSV</button>
    </div>
    
    <div class="table-responsive">
        <table id="historyTable" class="display" style="width:100%">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Type</th>
                    <th>Quantity</th>
                    <th>Reference</th>
                    <th>User</th>
                </tr>
            </thead>
            <tbody>
                <!-- Populated via JS -->
            </tbody>
        </table>
    </div>
</div>

<script>
let table;

$(document).ready(async function() {
    await loadDropdowns();
    loadHistory();
    
    $('#stockForm').submit(async (e) => {
        e.preventDefault();
        
        const data = {
            product_id: $('#adjProduct').val(),
            type: $('#adjType').val(),
            quantity: $('#adjQty').val(),
            reference: $('#adjRef').val(),
            note: $('#adjNote').val()
        };
        
        const res = await API.post('stock/adjust.php', data);
        if (res && res.status === 'success') {
            showAlert('success', 'Adjusted', res.message);
            $('#stockForm')[0].reset();
            loadHistory();
        } else {
            showAlert('error', 'Error', res?.message || 'Adjustment failed');
        }
    });
});

async function loadDropdowns() {
    const res = await API.get('products/get_all.php');
    if (res && res.status === 'success') {
        let html = '<option value="">-- Select Product --</option>';
        res.data.forEach(p => {
            html += `<option value="${p.id}">${p.sku} - ${p.name} (Stock: ${p.current_stock})</option>`;
        });
        $('#adjProduct').html(html);
    }
}

async function loadHistory() {
    const res = await API.get('stock/history.php');
    if (!res || res.status !== 'success') return;
    
    if (table) table.destroy();
    
    const tbody = $('#historyTable tbody');
    tbody.empty();
    
    const recentDiv = $('#recentActivityList');
    recentDiv.empty();
    
    let isFirst = true;
    let limit = 0;
    
    res.data.forEach(m => {
        // Table row
        let typeBadge;
        switch(m.type) {
            case 'in': typeBadge = '<span class="badge badge-success">IN</span>'; break;
            case 'out': typeBadge = '<span class="badge badge-warning">OUT</span>'; break;
            case 'return': typeBadge = '<span class="badge badge-success">RETURN</span>'; break;
            case 'adjustment': typeBadge = '<span class="badge badge-secondary" style="background:var(--primary);color:white">ADJUSTMENT</span>'; break;
        }
        
        let sign = (m.type === 'in' || m.type === 'return') ? '+' : (m.type === 'out' ? '-' : '');
        let qtyDisplay = `<strong class="${sign === '+' ? 'qty-in' : (sign === '-' ? 'qty-out' : '')}">${sign}${m.quantity}</strong>`;
        
        tbody.append(`
            <tr>
                <td>${formatDate(m.created_at)}</td>
                <td><strong>${m.product_name || '-'}</strong></td>
                <td>${m.sku || '-'}</td>
                <td>${typeBadge}</td>
                <td>${qtyDisplay}</td>
                <td>${m.reference || '-'}</td>
                <td>${m.user_name || '-'}</td>
            </tr>
        `);
        
        // Recent activity
        if (limit < 5) {
            recentDiv.append(`
                <div class="movement-item">
                    <div class="movement-info">
                        <h4>${m.product_name}</h4>
                        <p>${formatDate(m.created_at)} by ${m.user_name}</p>
                    </div>
                    <div class="movement-qty">
                        ${qtyDisplay}
                    </div>
                </div>
            `);
            limit++;
        }
    });
    
    table = $('#historyTable').DataTable({
        order: [[0, "desc"]]
    });
    
    // Refresh dropdown to get latest stock amounts
    loadDropdowns();
}

function exportTableToCSV(filename) {
    let csv = [];
    let rows = document.querySelectorAll("#historyTable tr");
    
    for (let i = 0; i < rows.length; i++) {
        let row = [], cols = rows[i].querySelectorAll("td, th");
        for (let j = 0; j < cols.length; j++) 
            row.push('"' + cols[j].innerText.replace(/"/g, '""') + '"');
        csv.push(row.join(","));
    }

    let csvFile = new Blob([csv.join("\n")], {type: "text/csv"});
    let downloadLink = document.createElement("a");
    downloadLink.download = filename;
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = "none";
    document.body.appendChild(downloadLink);
    downloadLink.click();
}
</script>

<?php include '../includes/footer.php'; ?>
