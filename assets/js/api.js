const API = {
    async get(endpoint) {
        try {
            const res = await fetch(`/api/${endpoint}`);
            if (res.status === 401) {
                window.location.href = '/login.php';
                return null;
            }
            return await res.json();
        } catch (err) {
            console.error(err);
            return { status: 'error', message: 'Network error' };
        }
    },
    
    async post(endpoint, data) {
        try {
            const res = await fetch(`/api/${endpoint}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            if (res.status === 401) {
                window.location.href = '/login.php';
                return null;
            }
            return await res.json();
        } catch (err) {
            console.error(err);
            return { status: 'error', message: 'Network error' };
        }
    },
    
    async put(endpoint, data) {
        // We handle PUT logic mostly in POST to support simple hosting, or native PUT
        try {
            const res = await fetch(`/api/${endpoint}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            if (res.status === 401) {
                window.location.href = '/login.php';
                return null;
            }
            return await res.json();
        } catch (err) {
            console.error(err);
            return { status: 'error', message: 'Network error' };
        }
    },
    
    async delete(endpoint, id) {
        try {
            const res = await fetch(`/api/${endpoint}?id=${id}`, {
                method: 'DELETE'
            });
            if (res.status === 401) {
                window.location.href = '/login.php';
                return null;
            }
            return await res.json();
        } catch (err) {
            console.error(err);
            return { status: 'error', message: 'Network error' };
        }
    }
};

function showAlert(type, title, text) {
    Swal.fire({
        icon: type,
        title: title,
        text: text,
        background: '#1e293b',
        color: '#f1f5f9',
        confirmButtonColor: '#6366f1'
    });
}
