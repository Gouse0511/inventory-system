<?php include '../includes/header.php'; ?>

<div class="card">
    <div class="card-header">
        <h3>Purchase Orders</h3>
        <button class="btn btn-primary" id="addPoBtn"><i class="fas fa-plus"></i> Create PO</button>
    </div>
    
    <div class="table-responsive">
        <table id="poTable" class="display" style="width:100%">
            <thead>
                <tr>
                    <th>PO Number</th>
                    <th>Supplier</th>
                    <th>Date</th>
                    <th>Expected</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Populated via JS -->
            </tbody>
        </table>
    </div>
</div>

<!-- View/Action PO Modal -->
<div id="viewPoModal" class="modal">
    <div class="modal-content" style="max-width: 800px;">
        <div class="modal-header">
            <h3 id="viewPoTitle">PO Details</h3>
            <span class="close-modal">&times;</span>
        </div>
        <div class="modal-body">
            <div class="grid-2" style="margin-bottom: 2rem;">
                <div>
                    <p class="text-muted">Supplier:</p>
                    <h4 id="viewPoSupplier"></h4>
                    <p class="text-muted mt-2">Status:</p>
                    <div id="viewPoStatus"></div>
                </div>
                <div style="text-align: right;">
                    <p class="text-muted">Order Date:</p>
                    <h4 id="viewPoDate"></h4>
                    <p class="text-muted mt-2">Expected Date:</p>
                    <h4 id="viewPoExpected"></h4>
                </div>
            </div>
            
            <h4>Items</h4>
            <table class="display" style="width:100%; margin-top: 1rem; margin-bottom: 1rem; border-collapse: collapse;">
                <thead style="background:var(--bg-color)">
                    <tr>
                        <th style="padding: 0.5rem; text-align: left;">SKU</th>
                        <th style="padding: 0.5rem; text-align: left;">Product</th>
                        <th style="padding: 0.5rem; text-align: right;">Qty</th>
                        <th style="padding: 0.5rem; text-align: right;">Unit Cost</th>
                        <th style="padding: 0.5rem; text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody id="viewPoItems">
                    <!-- Populated via JS -->
                </tbody>
            </table>
            
            <div style="text-align: right;">
                <h3 id="viewPoTotalAmount"></h3>
            </div>
        </div>
        <div class="modal-footer" id="viewPoFooter">
            <!-- Action buttons populated via JS based on status -->
        </div>
    </div>
</div>

<!-- Create PO Modal Wizard -->
<div id="createPoModal" class="modal">
    <div class="modal-content" style="max-width: 900px;">
        <div class="modal-header">
            <h3>Create Purchase Order</h3>
            <span class="close-modal">&times;</span>
        </div>
        <form id="createPoForm">
            <div class="modal-body">
                <div class="grid-2">
                    <div class="form-group">
                        <label>Supplier*</label>
                        <select id="poSupplier" class="form-control" required></select>
                    </div>
                    <div class="form-group">
                        <label>Expected Delivery Date</label>
                        <input type="date" id="poExpectedDate" class="form-control" required>
                    </div>
                </div>
                
                <h4 style="margin: 1.5rem 0 0.5rem;">Order Items</h4>
                <div style="display: flex; gap: 1rem; align-items: flex-end; margin-bottom: 1rem; padding: 1rem; background: var(--bg-color); border-radius: 8px;">
                    <div class="form-group" style="flex: 2; margin-bottom: 0;">
                        <label>Product</label>
                        <select id="poItemProduct" class="form-control"></select>
                    </div>
                    <div class="form-group" style="flex: 1; margin-bottom: 0;">
                        <label>Quantity</label>
                        <input type="number" id="poItemQty" class="form-control" min="1" value="1">
                    </div>
                    <div class="form-group" style="flex: 1; margin-bottom: 0;">
                        <label>Unit Cost</label>
                        <input type="number" id="poItemCost" class="form-control" min="0" step="0.01" value="0.00">
                    </div>
                    <button type="button" class="btn btn-primary" id="addItemBtn">Add</button>
                </div>
                
                <table class="display" style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <th style="padding:0.5rem; text-align:left;">Product</th>
                            <th style="padding:0.5rem; text-align:right;">Qty</th>
                            <th style="padding:0.5rem; text-align:right;">Cost</th>
                            <th style="padding:0.5rem; text-align:right;">Total</th>
                            <th style="padding:0.5rem; text-align:center;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="poItemsList">
                        <!-- Items added here -->
                        <tr id="emptyPoRow"><td colspan="5" class="text-center" style="padding:1rem;">No items added</td></tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" style="text-align: right; padding: 1rem;">Grand Total:</th>
                            <th id="poGrandTotal" style="text-align: right; padding: 1rem;">$0.00</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
                
                <div class="form-group" style="margin-top: 1.5rem;">
                    <label>Notes</label>
                    <textarea id="poNotes" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" id="savePoBtn" disabled>Submit PO</button>
            </div>
        </form>
    </div>
</div>

<script>
let table;
let poItems = [];
let allProducts = [];

$(document).ready(async function() {
    await fetchDropdowns();
    loadPOs();
    
    // Set default expected date to +7 days
    const d = new Date();
    d.setDate(d.getDate() + 7);
    $('#poExpectedDate').val(d.toISOString().split('T')[0]);
    
    $('#addPoBtn').click(() => {
        $('#createPoForm')[0].reset();
        poItems = [];
        renderPOItems();
        $('#createPoModal').css('display', 'block');
    });
    
    $('#poItemProduct').change(function() {
        const pId = $(this).val();
        if(pId) {
            const prod = allProducts.find(p => p.id == pId);
            if(prod) $('#poItemCost').val(prod.cost_price);
        }
    });
    
    $('#addItemBtn').click(() => {
        const prodId = $('#poItemProduct').val();
        const prodName = $('#poItemProduct option:selected').text();
        const qty = parseInt($('#poItemQty').val());
        const cost = parseFloat($('#poItemCost').val());
        
        if (!prodId || qty <= 0 || cost < 0) {
            showAlert('warning', 'Invalid Item', 'Please select a product and valid quantities/costs.');
            return;
        }
        
        const existing = poItems.find(i => i.product_id == prodId);
        if (existing) {
            existing.quantity_ordered += qty;
            existing.unit_cost = cost; 
        } else {
            poItems.push({
                product_id: prodId,
                product_name: prodName,
                quantity_ordered: qty,
                unit_cost: cost
            });
        }
        
        renderPOItems();
    });
    
    $('#createPoForm').submit(async (e) => {
        e.preventDefault();
        
        if (poItems.length === 0) {
            showAlert('warning', 'Empty Order', 'Please add at least one item.');
            return;
        }
        
        const totalAmount = poItems.reduce((acc, item) => acc + (item.quantity_ordered * item.unit_cost), 0);
        
        const data = {
            supplier_id: $('#poSupplier').val(),
            expected_date: $('#poExpectedDate').val(),
            notes: $('#poNotes').val(),
            total_amount: totalAmount,
            items: poItems
        };
        
        const res = await API.post('orders/create.php', data);
        if (res && res.status === 'success') {
            showAlert('success', 'Created', res.message);
            $('#createPoModal').css('display', 'none');
            loadPOs();
        } else {
            showAlert('error', 'Error', res?.message || 'Failed to create PO');
        }
    });
    
    // View PO Actions delegation
    $('#viewPoFooter').on('click', '.action-btn', async function() {
        const id = $(this).data('id');
        const status = $(this).data('status');
        
        let confirmMsg = 'Are you sure you want to update the status?';
        if(status === 'received') confirmMsg = 'Are you sure you want to RECEIVE this order? This will AUTOMATICALLY add items to stock via IN movements.';
        
        if(confirm(confirmMsg)) {
            const res = await API.post('orders/update_status.php', {id: id, status: status});
            if(res && res.status === 'success') {
                showAlert('success', 'Updated', res.message);
                $('#viewPoModal').css('display', 'none');
                loadPOs();
            } else {
                showAlert('error', 'Error', res?.message || 'Failed to update status');
            }
        }
    });
});

function renderPOItems() {
    const tbody = $('#poItemsList');
    tbody.empty();
    let grandTotal = 0;
    
    if (poItems.length === 0) {
        tbody.append('<tr id="emptyPoRow"><td colspan="5" style="text-align:center; padding:1rem;">No items added</td></tr>');
        $('#savePoBtn').prop('disabled', true);
    } else {
        $('#savePoBtn').prop('disabled', false);
        poItems.forEach((item, index) => {
            const lineTotal = item.quantity_ordered * item.unit_cost;
            grandTotal += lineTotal;
            tbody.append(`
                <tr style="border-bottom: 1px solid var(--border-color);">
                    <td style="padding:0.5rem;">${item.product_name}</td>
                    <td style="padding:0.5rem; text-align:right;">${item.quantity_ordered}</td>
                    <td style="padding:0.5rem; text-align:right;">${formatCurrency(item.unit_cost)}</td>
                    <td style="padding:0.5rem; text-align:right;">${formatCurrency(lineTotal)}</td>
                    <td style="padding:0.5rem; text-align:center;">
                        <button type="button" class="btn btn-danger btn-sm" onclick="removePoItem(${index})"><i class="fas fa-times"></i></button>
                    </td>
                </tr>
            `);
        });
    }
    
    $('#poGrandTotal').text(formatCurrency(grandTotal));
}

function removePoItem(index) {
    poItems.splice(index, 1);
    renderPOItems();
}

async function fetchDropdowns() {
    const supRes = await API.get('suppliers/get_all.php');
    if (supRes && supRes.status === 'success') {
        let html = '<option value="">-- Select Supplier --</option>';
        supRes.data.forEach(s => html += `<option value="${s.id}">${s.name}</option>`);
        $('#poSupplier').html(html);
    }
    
    const prodRes = await API.get('products/get_all.php');
    if (prodRes && prodRes.status === 'success') {
        allProducts = prodRes.data;
        let html = '<option value="">-- Select Product --</option>';
        allProducts.forEach(p => html += `<option value="${p.id}">${p.sku} - ${p.name}</option>`);
        $('#poItemProduct').html(html);
    }
}

function getStatusBadge(status) {
    switch(status) {
        case 'pending': return '<span class="badge badge-warning">Pending</span>';
        case 'approved': return '<span class="badge badge-primary" style="background: rgba(99, 102, 241, 0.2); color: var(--primary);">Approved</span>';
        case 'received': return '<span class="badge badge-success">Received</span>';
        case 'cancelled': return '<span class="badge badge-danger">Cancelled</span>';
        default: return `<span class="badge">${status}</span>`;
    }
}

async function loadPOs() {
    const res = await API.get('orders/get_all.php');
    if (!res || res.status !== 'success') return;
    
    if (table) table.destroy();
    const tbody = $('#poTable tbody');
    tbody.empty();
    
    res.data.forEach(po => {
        tbody.append(`
            <tr>
                <td><strong>${po.po_number}</strong></td>
                <td>${po.supplier_name || '-'}</td>
                <td>${po.order_date || '-'}</td>
                <td>${po.expected_date || '-'}</td>
                <td>${formatCurrency(po.total_amount)}</td>
                <td>${getStatusBadge(po.status)}</td>
                <td>
                    <button class="btn btn-secondary btn-sm view-btn" data-id="${po.id}"><i class="fas fa-eye"></i> View</button>
                </td>
            </tr>
        `);
    });
    
    table = $('#poTable').DataTable({ order: [[2, "desc"]] });
    
    $('#poTable tbody').on('click', '.view-btn', async function() {
        const id = $(this).data('id');
        const poRes = await API.get(`orders/get_one.php?id=${id}`);
        if(poRes && poRes.status === 'success') {
            const data = poRes.data;
            $('#viewPoTitle').text('PO Details: ' + data.po_number);
            $('#viewPoSupplier').text(data.supplier_name);
            $('#viewPoStatus').html(getStatusBadge(data.status));
            $('#viewPoDate').text(data.order_date);
            $('#viewPoExpected').text(data.expected_date || '-');
            $('#viewPoTotalAmount').text('Total: ' + formatCurrency(data.total_amount));
            
            const tbody = $('#viewPoItems');
            tbody.empty();
            let total = 0;
            data.items.forEach(item => {
                const lineTotal = item.quantity_ordered * item.unit_cost;
                tbody.append(`
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding:0.5rem; text-align:left;">${item.sku}</td>
                        <td style="padding:0.5rem; text-align:left;">${item.product_name}</td>
                        <td style="padding:0.5rem; text-align:right;">${item.quantity_ordered}</td>
                        <td style="padding:0.5rem; text-align:right;">${formatCurrency(item.unit_cost)}</td>
                        <td style="padding:0.5rem; text-align:right;">${formatCurrency(lineTotal)}</td>
                    </tr>
                `);
            });
            
            const footer = $('#viewPoFooter');
            footer.empty();
            footer.append('<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>');
            
            if(data.status === 'pending') {
                footer.append(`<button type="button" class="btn btn-primary action-btn" data-id="${data.id}" data-status="approved"><i class="fas fa-check"></i> Approve PO</button>`);
                footer.append(`<button type="button" class="btn btn-danger action-btn" data-id="${data.id}" data-status="cancelled"><i class="fas fa-times"></i> Cancel PO</button>`);
            } else if (data.status === 'approved') {
                footer.append(`<button type="button" class="btn btn-success action-btn" data-id="${data.id}" data-status="received"><i class="fas fa-truck-loading"></i> Mark Received</button>`);
                footer.append(`<button type="button" class="btn btn-danger action-btn" data-id="${data.id}" data-status="cancelled"><i class="fas fa-times"></i> Cancel PO</button>`);
            }
            
            $('#viewPoModal').css('display', 'block');
        }
    });
}
</script>

<?php include '../includes/footer.php'; ?>
