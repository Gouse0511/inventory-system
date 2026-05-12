<?php include '../includes/header.php'; ?>

<div class="card">
    <div class="card-header">
        <h3>Categories</h3>
        <button class="btn btn-primary" id="addCategoryBtn"><i class="fas fa-plus"></i> Add Category</button>
    </div>
    
    <div class="table-responsive">
        <table id="categoriesTable" class="display" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Created At</th>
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
<div id="categoryModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Add Category</h3>
            <span class="close-modal">&times;</span>
        </div>
        <form id="categoryForm">
            <div class="modal-body">
                <input type="hidden" id="categoryId">
                <div class="form-group">
                    <label for="catName">Category Name</label>
                    <input type="text" id="catName" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="catDesc">Description</label>
                    <textarea id="catDesc" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Category</button>
            </div>
        </form>
    </div>
</div>

<script>
let table;

$(document).ready(function() {
    loadCategories();
    
    $('#addCategoryBtn').click(() => {
        $('#categoryForm')[0].reset();
        $('#categoryId').val('');
        $('#modalTitle').text('Add Category');
        $('#categoryModal').css('display', 'block');
    });
    
    $('#categoryForm').submit(async (e) => {
        e.preventDefault();
        const id = $('#categoryId').val();
        const data = {
            name: $('#catName').val(),
            description: $('#catDesc').val()
        };
        
        let res;
        if (id) {
            data.id = id;
            res = await API.post('categories/update.php', data); // Used post acting as put because of ease
        } else {
            res = await API.post('categories/create.php', data);
        }
        
        if (res && res.status === 'success') {
            showAlert('success', 'Success', res.message);
            $('#categoryModal').css('display', 'none');
            loadCategories();
        } else {
            showAlert('error', 'Error', res?.message || 'Failed to save');
        }
    });
});

async function loadCategories() {
    const res = await API.get('categories/get_all.php');
    if (!res || res.status !== 'success') return;
    
    if (table) table.destroy();
    
    const tbody = $('#categoriesTable tbody');
    tbody.empty();
    
    res.data.forEach(cat => {
        tbody.append(`
            <tr>
                <td>${cat.id}</td>
                <td>${cat.name}</td>
                <td>${cat.description || '-'}</td>
                <td>${formatDate(cat.created_at)}</td>
                <td>
                    <button class="btn btn-primary btn-sm edit-btn" data-id="${cat.id}" data-name="${cat.name}" data-desc="${cat.description || ''}"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-danger btn-sm delete-btn" data-id="${cat.id}"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        `);
    });
    
    table = $('#categoriesTable').DataTable();
    
    $('#categoriesTable tbody').on('click', '.edit-btn', function() {
        $('#categoryId').val($(this).data('id'));
        $('#catName').val($(this).data('name'));
        $('#catDesc').val($(this).data('desc'));
        $('#modalTitle').text('Edit Category');
        $('#categoryModal').css('display', 'block');
    });
    
    $('#categoriesTable tbody').on('click', '.delete-btn', async function() {
        if (confirm('Are you sure you want to delete this category?')) {
            const id = $(this).data('id');
            const res = await API.delete('categories/delete.php', id);
            if (res && res.status === 'success') {
                showAlert('success', 'Deleted', res.message);
                loadCategories();
            } else {
                showAlert('error', 'Error', res?.message || 'Failed to delete');
            }
        }
    });
}
</script>

<?php include '../includes/footer.php'; ?>
