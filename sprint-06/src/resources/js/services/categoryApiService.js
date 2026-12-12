/**
 * Service reseau dedie au CRUD SPA des categories (/api/v1/admin/categories).
 */
function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
}

async function requestJson(url, options = {}) {
    const response = await fetch(url, {
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
            ...(options.headers || {}),
        },
        ...options,
    });

    const payload = await response.json().catch(() => ({}));

    if (!response.ok) {
        const error = new Error(payload.message || `Erreur API (${response.status})`);
        error.status = response.status;
        error.validationErrors = payload.errors || {};
        throw error;
    }

    return payload;
}

export function fetchCategories(endpoint) {
    return requestJson(endpoint, { method: 'GET' });
}

export function createCategory(endpoint, data) {
    return requestJson(endpoint, {
        method: 'POST',
        body: JSON.stringify(data),
    });
}

export function updateCategory(endpoint, id, data) {
    return requestJson(`${endpoint}/${id}`, {
        method: 'PUT',
        body: JSON.stringify(data),
    });
}

export function deleteCategory(endpoint, id) {
    return requestJson(`${endpoint}/${id}`, {
        method: 'DELETE',
    });
}
