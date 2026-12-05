'use strict';

async function loadCategories() {
    const res = await apiFetch('/api/catalog/categories');

    if (!res) return;

    if (!res.ok) {
        showBanner('Failed to load categories.');
        return;
    }

    const body = await res.json();

    const select = document.getElementById('category-id');

    select.innerHTML = '';

    body.data.forEach(category => {
        const option = document.createElement('option');

        option.value = category.id;
        option.textContent = category.name;

        select.appendChild(option);
    });
}

document.addEventListener('DOMContentLoaded', loadCategories);
async function loadAdminProducts() {
    const res = await apiFetch('/api/catalog/products');

    if (!res) return;

    if (!res.ok) {
        showBanner('Failed to load products.');
        return;
    }

    const body = await res.json();
    const table = document.getElementById('admin-products');

    table.innerHTML = '';

    body.data.forEach(product => {
        const row = document.createElement('tr');

        row.innerHTML = `
            <td>${product.id}</td>
            <td>${product.category_id}</td>
            <td>${escapeHtml(product.name)}</td>
            <td>${Number(product.price).toFixed(2)}</td>
            <td>${product.stock}</td>
        `;

        const actions = document.createElement('td');

        const editButton = document.createElement('button');
        editButton.textContent = 'Edit';
        editButton.onclick = () => editProduct(product);

        const deleteButton = document.createElement('button');
        deleteButton.textContent = 'Delete';
        deleteButton.onclick = () => deleteProduct(product.id);

        actions.appendChild(editButton);
        actions.appendChild(deleteButton);

        row.appendChild(actions);
        table.appendChild(row);
    });
}

function editProduct(product) {
    document.getElementById('product-id').value = product.id;
    document.getElementById('category-id').value = product.category_id;
    document.getElementById('name').value = product.name;
    document.getElementById('price').value = product.price;
    document.getElementById('stock').value = product.stock;

    document.getElementById('form-title').textContent = 'Edit Product';
}

async function deleteProduct(id) {
    const res = await apiFetch(`/api/admin/products/${id}`, {
        method: 'DELETE'
    });

    if (!res) return;

    if (!res.ok) {
        showBanner('Failed to delete product.');
        return;
    }

    await loadAdminProducts();
}
async function saveProduct(event) {
    event.preventDefault();

    const id = document.getElementById('product-id').value;

    const product = {
        category_id: Number(document.getElementById('category-id').value),
        name: document.getElementById('name').value,
        price: Number(document.getElementById('price').value),
        stock: Number(document.getElementById('stock').value)
    };

    const path = id
        ? `/api/admin/products/${id}`
        : '/api/admin/products';

    const method = id ? 'PUT' : 'POST';

    const res = await apiFetch(path, {
        method: method,
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(product)
    });

    if (!res) return;

    if (!res.ok) {
        showBanner('Failed to save product.');
        return;
    }

    document.getElementById('product-form').reset();
    document.getElementById('product-id').value = '';
    document.getElementById('form-title').textContent = 'Add Product';

    await loadAdminProducts();
}
async function loadSalesReport() {
    const res = await apiFetch('/api/admin/reports/sales');

    if (!res) return;

    if (!res.ok) {
        showBanner('Failed to load sales report.');
        return;
    }

    const body = await res.json();

    const table = document.getElementById('sales-data');

    table.innerHTML = body.data.map(sale => `
        <tr>
            <td>${sale.order_id}</td>
            <td>${sale.user_id}</td>
            <td>${Number(sale.total).toFixed(2)}</td>
            <td>${escapeHtml(sale.created_at)}</td>
        </tr>
    `).join('');

    document.getElementById('revenue').textContent =
        Number(body.revenue).toFixed(2);
}
document.addEventListener('DOMContentLoaded', () => {
    loadAdminProducts();
    loadSalesReport();

    document.getElementById('product-form')
        .addEventListener('submit', saveProduct);
});
