<?php include '../includes/header.php'; ?>

<div class="card">
    <div class="card-header">
        <h3>Suppliers</h3>
        <button class="btn btn-primary" id="addSupplierBtn"><i class="fas fa-plus"></i> Add Supplier</button>
    </div>
    
    <div class="table-responsive">
        <table id="suppliersTable" class="display" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Contact Person</th>
                    <th>Phone</th>
                    <th>Email</th>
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

<!-- Modal -->
<div id="supplierModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Add Supplier</h3>
            <span class="close-modal">&times;</span>
        </div>
        <form id="supplierForm">
            <div class="modal-body grid-2">
                <input type="hidden" id="supId">
                <div class="form-group" style="grid-column: span 2;">
                    <label>Supplier Name</label>
                    <input type="text" id="supName" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Contact Person</label>
                    <input type="text" id="supContact" class="form-control">
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" id="supPhone" class="form-control">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="supEmail" class="form-control">
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select id="supStatus" class="form-control">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="form-group" style="grid-column: span 2;">
                    <label>Address</label>
                    <textarea id="supAddress" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Supplier</button>
            </div>
        </form>
    </div>
</div>

<script>
let table;

$(document).ready(function() {
    loadSuppliers();
    
    $('#addSupplierBtn').click(() => {
        $('#supplierForm')[0].reset();
        $('#supId').val('');
        $('#modalTitle').text('Add Supplier');
        $('#supplierModal').css('display', 'block');
    });
    
    $('#supplierForm').submit(async (e) => {
        e.preventDefault();
        const id = $('#supId').val();
        const data = {
            name: $('#supName').val(),
            contact_person: $('#supContact').val(),
            phone: $('#supPhone').val(),
            email: $('#supEmail').val(),
            status: $('#supStatus').val(),
            address: $('#supAddress').val()
        };
        
        let res;
        if (id) {
            data.id = id;
            res = await API.post('suppliers/update.php', data);
        } else {
            res = await API.post('suppliers/create.php', data);
        }
        
        if (res && res.status === 'success') {
            showAlert('success', 'Success', res.message);
            $('#supplierModal').css('display', 'none');
            loadSuppliers();
        } else {
            showAlert('error', 'Error', res?.message || 'Failed to save');
        }
    });
});

async function loadSuppliers() {
    const res = await API.get('suppliers/get_all.php');
    if (!res || res.status !== 'success') return;
    
    if (table) table.destroy();
    
    const tbody = $('#suppliersTable tbody');
    tbody.empty();
    
    res.data.forEach(s => {
        const statusBadge = s.status === 'active' ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Inactive</span>';
        
        // Encode data for edit btn safely
        const sData = encodeURIComponent(JSON.stringify(s));
        
        tbody.append(`
            <tr>
                <td>${s.id}</td>
                <td>${s.name}</td>
                <td>${s.contact_person || '-'}</td>
                <td>${s.phone || '-'}</td>
                <td>${s.email || '-'}</td>
                <td>${statusBadge}</td>
                <td>
                    <button class="btn btn-primary btn-sm edit-btn" data-info="${sData}"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-danger btn-sm delete-btn" data-id="${s.id}"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        `);
    });
    
    table = $('#suppliersTable').DataTable();
    
    $('#suppliersTable tbody').on('click', '.edit-btn', function() {
        const s = JSON.parse(decodeURIComponent($(this).data('info')));
        $('#supId').val(s.id);
        $('#supName').val(s.name);
        $('#supContact').val(s.contact_person);
        $('#supPhone').val(s.phone);
        $('#supEmail').val(s.email);
        $('#supStatus').val(s.status);
        $('#supAddress').val(s.address);
        
        $('#modalTitle').text('Edit Supplier');
        $('#supplierModal').css('display', 'block');
    });
    
    $('#suppliersTable tbody').on('click', '.delete-btn', async function() {
        if (confirm('Are you sure you want to delete this supplier?')) {
            const id = $(this).data('id');
            const res = await API.delete('suppliers/delete.php', id);
            if (res && res.status === 'success') {
                showAlert('success', 'Deleted', res.message);
                loadSuppliers();
            } else {
                showAlert('error', 'Error', res?.message || 'Failed to delete');
            }
        }
    });
}
</script>

<?php include '../includes/footer.php'; ?>
