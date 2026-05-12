<?php include '../includes/header.php'; ?>

<div class="card">
    <div class="card-header">
        <h3>Products</h3>
        <button class="btn btn-primary" id="addProductBtn"><i class="fas fa-plus"></i> Add Product</button>
    </div>
    
    <div class="table-responsive">
        <table id="productsTable" class="display" style="width:100%">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Supplier</th>
                    <th>Price</th>
                    <th>Stock</th>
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

<!-- Product Modal -->
<div id="productModal" class="modal">
    <div class="modal-content" style="max-width: 800px;">
        <div class="modal-header">
            <h3 id="modalTitle">Add Product</h3>
            <span class="close-modal">&times;</span>
        </div>
        <form id="productForm">
            <div class="modal-body grid-2">
                <input type="hidden" id="prodId">
                <div class="form-group">
                    <label>SKU (Auto-generated if empty)</label>
                    <input type="text" id="prodSku" class="form-control" placeholder="Leave empty to auto-generate">
                </div>
                <div class="form-group">
                    <label>Product Name*</label>
                    <input type="text" id="prodName" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select id="prodCategory" class="form-control"></select>
                </div>
                <div class="form-group">
                    <label>Supplier</label>
                    <select id="prodSupplier" class="form-control"></select>
                </div>
                <div class="form-group">
                    <label>Cost Price</label>
                    <input type="number" step="0.01" id="prodCost" class="form-control" value="0.00">
                </div>
                <div class="form-group">
                    <label>Selling Price</label>
                    <input type="number" step="0.01" id="prodPrice" class="form-control" value="0.00">
                </div>
                <div class="form-group">
                    <label>Min Stock Level</label>
                    <input type="number" id="prodMinStock" class="form-control" value="5">
                </div>
                <div class="form-group">
                    <label>Max Stock Level</label>
                    <input type="number" id="prodMaxStock" class="form-control" value="500">
                </div>
                <div class="form-group">
                    <label>Base Unit</label>
                    <input type="text" id="prodUnit" class="form-control" value="pcs">
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select id="prodStatus" class="form-control">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="form-group" style="grid-column: span 2;">
                    <label>Description</label>
                    <textarea id="prodDesc" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Product</button>
            </div>
        </form>
    </div>
</div>

<!-- Stock Adjust Modal -->
<div id="adjustModal" class="modal">
    <div class="modal-content" style="max-width: 500px;">
        <div class="modal-header">
            <h3>Quick Stock Adjustment</h3>
            <span class="close-modal">&times;</span>
        </div>
        <form id="adjustForm">
            <div class="modal-body">
                <input type="hidden" id="adjProdId">
                <div class="form-group">
                    <label>Product</label>
                    <input type="text" id="adjProdName" class="form-control" readonly style="background-color: var(--bg-color)">
                </div>
                <div class="form-group">
                    <label>Adjustment Type*</label>
                    <select id="adjType" class="form-control" required>
                        <option value="in">Stock IN (+)</option>
                        <option value="out">Stock OUT (-)</option>
                        <option value="return">Return (+)</option>
                        <option value="adjustment">Set Exact Adjust (=)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Quantity*</label>
                    <input type="number" min="1" id="adjQty" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Note / Reference</label>
                    <input type="text" id="adjNote" class="form-control" placeholder="Optional reference">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Apply Adjustment</button>
            </div>
        </form>
    </div>
</div>

<script>
let table;
let categories = [];
let suppliers = [];

$(document).ready(async function() {
    await fetchDropdownData();
    loadProducts();
    
    $('#addProductBtn').click(() => {
        $('#productForm')[0].reset();
        $('#prodId').val('');
        $('#prodSku').val(generateSKU());
        $('#modalTitle').text('Add Product');
        $('#productModal').css('display', 'block');
    });
    
    $('#productForm').submit(async (e) => {
        e.preventDefault();
        const id = $('#prodId').val();
        
        let skuVal = $('#prodSku').val().trim();
        if(!skuVal) skuVal = generateSKU();
        
        const data = {
            sku: skuVal,
            name: $('#prodName').val(),
            category_id: $('#prodCategory').val(),
            supplier_id: $('#prodSupplier').val(),
            cost_price: $('#prodCost').val(),
            selling_price: $('#prodPrice').val(),
            min_stock_level: $('#prodMinStock').val(),
            max_stock_level: $('#prodMaxStock').val(),
            unit: $('#prodUnit').val(),
            status: $('#prodStatus').val(),
            description: $('#prodDesc').val()
        };
        
        let res;
        if (id) {
            data.id = id;
            res = await API.post('products/update.php', data);
        } else {
            res = await API.post('products/create.php', data);
        }
        
        if (res && res.status === 'success') {
            showAlert('success', 'Success', res.message);
            $('#productModal').css('display', 'none');
            loadProducts();
        } else {
            showAlert('error', 'Error', res?.message || 'Failed to save');
        }
    });

    $('#adjustForm').submit(async (e) => {
        e.preventDefault();
        const data = {
            product_id: $('#adjProdId').val(),
            type: $('#adjType').val(),
            quantity: $('#adjQty').val(),
            note: $('#adjNote').val()
        };
        
        const res = await API.post('stock/adjust.php', data);
        if (res && res.status === 'success') {
            showAlert('success', 'Adjusted', res.message);
            $('#adjustModal').css('display', 'none');
            loadProducts();
        } else {
            showAlert('error', 'Error', res?.message || 'Adjustment failed');
        }
    });
});

function generateSKU() {
    return 'SKU-' + Math.floor(100000 + Math.random() * 900000);
}

async function fetchDropdownData() {
    const catRes = await API.get('categories/get_all.php');
    if (catRes && catRes.status === 'success') {
        categories = catRes.data;
        let html = '<option value="">-- Select Category --</option>';
        categories.forEach(c => html += `<option value="${c.id}">${c.name}</option>`);
        $('#prodCategory').html(html);
    }
    
    const supRes = await API.get('suppliers/get_all.php');
    if (supRes && supRes.status === 'success') {
        suppliers = supRes.data;
        let html = '<option value="">-- Select Supplier --</option>';
        suppliers.forEach(s => html += `<option value="${s.id}">${s.name}</option>`);
        $('#prodSupplier').html(html);
    }
}

async function loadProducts() {
    const res = await API.get('products/get_all.php');
    if (!res || res.status !== 'success') return;
    
    if (table) table.destroy();
    
    const tbody = $('#productsTable tbody');
    tbody.empty();
    
    res.data.forEach(p => {
        let stockBadge = '';
        const qty = parseInt(p.current_stock);
        const min = parseInt(p.min_stock_level);
        
        if (qty <= 0) {
            stockBadge = `<span class="badge badge-danger">Out of Stock (${qty})</span>`;
        } else if (qty <= min) {
            stockBadge = `<span class="badge badge-warning">Low Stock (${qty})</span>`;
        } else {
            stockBadge = `<span class="badge badge-success">In Stock (${qty})</span>`;
        }
        
        const statusBadge = p.status === 'active' ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Inactive</span>';
        
        const pData = encodeURIComponent(JSON.stringify(p));
        
        tbody.append(`
            <tr>
                <td><strong>${p.sku}</strong></td>
                <td>${p.name}</td>
                <td>${p.category_name || '-'}</td>
                <td>${p.supplier_name || '-'}</td>
                <td>${formatCurrency(p.selling_price)}</td>
                <td>${stockBadge}</td>
                <td>${statusBadge}</td>
                <td>
                    <button class="btn btn-success btn-sm adjust-btn" title="Quick Adjust" data-id="${p.id}" data-name="${p.name}"><i class="fas fa-plus-minus"></i></button>
                    <button class="btn btn-primary btn-sm edit-btn" title="Edit" data-info="${pData}"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-danger btn-sm delete-btn" title="Delete" data-id="${p.id}"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        `);
    });
    
    table = $('#productsTable').DataTable();
    
    $('#productsTable tbody').on('click', '.edit-btn', function() {
        const p = JSON.parse(decodeURIComponent($(this).data('info')));
        
        $('#prodId').val(p.id);
        $('#prodSku').val(p.sku);
        $('#prodName').val(p.name);
        $('#prodCategory').val(p.category_id);
        $('#prodSupplier').val(p.supplier_id);
        $('#prodCost').val(p.cost_price);
        $('#prodPrice').val(p.selling_price);
        $('#prodMinStock').val(p.min_stock_level);
        $('#prodMaxStock').val(p.max_stock_level);
        $('#prodUnit').val(p.unit);
        $('#prodStatus').val(p.status);
        $('#prodDesc').val(p.description);
        
        $('#modalTitle').text('Edit Product');
        $('#productModal').css('display', 'block');
    });
    
    $('#productsTable tbody').on('click', '.adjust-btn', function() {
        $('#adjustForm')[0].reset();
        $('#adjProdId').val($(this).data('id'));
        $('#adjProdName').val($(this).data('name'));
        $('#adjustModal').css('display', 'block');
    });
    
    $('#productsTable tbody').on('click', '.delete-btn', async function() {
        if (confirm('Are you sure you want to delete this product?')) {
            const id = $(this).data('id');
            const res = await API.delete('products/delete.php', id);
            if (res && res.status === 'success') {
                showAlert('success', 'Deleted', res.message);
                loadProducts();
            } else {
                showAlert('error', 'Error', res?.message || 'Failed to delete');
            }
        }
    });
}
</script>

<?php include '../includes/footer.php'; ?>
