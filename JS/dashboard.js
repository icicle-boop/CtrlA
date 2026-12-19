// Products are loaded from MySQL through the PHP API.
const API_URL = 'api/products.php';
let products = [];

async function apiRequest(payload = null) {
    const options = payload
        ? { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) }
        : { method: 'GET', cache: 'no-store' };

    const response = await fetch(API_URL, options);
    const result = await response.json();
    if (!response.ok || !result.success) {
        throw new Error(result.message || 'The database request failed.');
    }
    return result;
}

function normalizeProduct(row) {
    const stock = row.stock_quantity === null ? '' : Number(row.stock_quantity);
    // Available only if it is not hidden AND there is stock
    const status = (row.status !== 'Unavailable' && stock > 0) ? 'Available' : 'Unavailable';
    return {
        id: String(row.case_id),
        name: `The ${row.case_name} Series`,
        layout: `${row.case_id}%`,
        basePrice: Number(row.price),
        description: row.description || '',
        status,
        stock
    };
}

async function loadProducts() {
    const container = document.getElementById('product-table');
    container.innerHTML = '<div class="empty">Loading products from database…</div>';
    try {
        const result = await apiRequest();
        products = result.products.map(normalizeProduct);
        render();
    } catch (error) {
        console.error(error);
        container.innerHTML = `<div class="empty"><strong>Unable to load products.</strong><p>${esc(error.message)} Check your database configuration and PHP server.</p></div>`;
    }
}

async function saveProduct(product) {
    return apiRequest({
        action: 'update',
        id: product.id,
        price: product.basePrice,
        description: product.description,
        status: product.status,
        stock: product.stock === '' ? null : product.stock
    });
}

// ==========================================
// HELPER FUNCTIONS
// ==========================================

// FORMAT PHILIPPINE PESO

function money(value) {

    return '₱' + Number(value).toLocaleString('en-PH', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

}

function esc(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    }[char]));
}

function keyboardIcon() {
    return `
        <div class="keyboard-icon">
            <i class="fa-solid fa-keyboard"></i>
        </div>
    `;
}

/* Product catalogue */

function rows(items) {

    if (!items.length) {

        return `
            <div class="empty">
                <strong>No products found.</strong>
                <p>Try another search term or status filter.</p>
            </div>
        `;

    }

    const body = items.map(product => `

        <tr>

            <td>
                <div class="product">

                    ${keyboardIcon()}

                    <div>
                        <div class="pname">
                            ${esc(product.name)}
                        </div>

                        <div class="sku">
                            CTRL-A-${product.id}
                        </div>
                    </div>

                </div>
            </td>

            <td>
                ${esc(product.layout)}
            </td>

            <td class="price">
                ${money(product.basePrice)}
            </td>

            <td>

                <span class="pill ${
                    product.status === 'Available'
                        ? 'active'
                        : 'draft'
                }">

                    ${product.status}

                </span>

            </td>

            <td>

                <div class="action-buttons">

                    <button
                        class="edit-btn"
                        data-edit="${product.id}"
                        type="button">

                        <i class="fa-solid fa-pen"></i>
                        Edit

                    </button>


                    <button
                        class="status-btn ${
                            product.status === 'Available'
                                ? 'draft-btn'
                                : 'publish-btn'
                        }"
                        data-toggle="${product.id}"
                        type="button">

                        ${
                            product.status === 'Available'
                                ? '<i class="fa-solid fa-eye-slash"></i> Mark unavailable'
                                : '<i class="fa-solid fa-eye"></i> Mark available'
                        }

                    </button>

                </div>

            </td>

        </tr>

    `).join('');


    return `

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>
                        <th>Product</th>
                        <th>Layout</th>
                        <th>Base Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>
                    ${body}
                </tbody>

            </table>

        </div>


        <div class="table-foot">

            <span>
                Showing ${items.length} of ${products.length} products
            </span>

            <span>
                Ctrl A · Fixed Catalogue
            </span>

        </div>

    `;

}

/* Render dashboard */

function render() {

    const search = (
        document.getElementById('search')?.value || ''
    ).toLowerCase();

    const filter = (
        document.getElementById('status-filter')?.value || 'all'
    );


    const filtered = products.filter(product => {

        const matchesSearch = (

            product.name + ' ' +
            product.layout + ' ' +
            product.id

        ).toLowerCase().includes(search);

        const matchesStatus =
            filter === 'all' ||
            product.status === filter;

        return matchesSearch && matchesStatus;

    });


    // PRODUCT TABLE

    document.getElementById('product-table').innerHTML =
        rows(filtered);


    // PRODUCT COUNT

    document.getElementById('product-count').textContent =
        `${filtered.length} of ${products.length} products`;


    // DASHBOARD STATISTICS

    document.getElementById('stat-products').textContent =
        products.length;

    document.getElementById('stat-published').textContent =
        products.filter(
            product => product.status === 'Available'
        ).length;


    // INVENTORY TABLE

    renderInventory();
    renderKeycapInventory();

}

/* Edit product details */

function openEditModal(id) {

    const product = products.find(
        product => product.id === id
    );

    if (!product) return;


    closeEditModal();


    const modal = document.createElement('div');

    modal.className = 'modal-overlay';
    modal.id = 'edit-modal';


    modal.innerHTML = `

        <div
            class="edit-modal"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-title"
        >

            <div class="modal-header">

                <div>

                    <span class="eyebrow">
                        Product management
                    </span>

                    <h2 id="modal-title">
                        Edit Product Details
                    </h2>

                </div>


                <button
                    type="button"
                    class="close-modal"
                    aria-label="Close"
                >

                    &times;

                </button>

            </div>


            <form id="edit-form">


                <!-- PRODUCT NAME -->

                <div class="form-group">

                    <label>
                        Product Name
                    </label>

                    <input
                        type="text"
                        value="${esc(product.name)}"
                        disabled
                    >

                </div>


                <!-- LAYOUT AND BASE PRICE -->

                <div class="form-row">


                    <div class="form-group">

                        <label>
                            Keyboard Layout
                        </label>

                        <input
                            type="text"
                            value="${esc(product.layout)}"
                            disabled
                        >

                    </div>


                    <div class="form-group">

                        <label for="product-price">
                            Base Price (₱)
                        </label>

                        <input
                            type="number"
                            id="product-price"
                            min="0.01"
                            step="0.01"
                            value="${product.basePrice.toFixed(2)}"
                            required
                        >

                    </div>

                </div>


                <!-- DESCRIPTION -->

                <div class="form-group">

                    <label for="product-description">
                        Product Description
                    </label>

                    <textarea
                        id="product-description"
                        rows="5"
                        placeholder="Enter the product description..."
                    >${esc(product.description)}</textarea>

                    <small>
                        Describe the keyboard, its features
                        and specifications.
                    </small>

                </div>


                <!-- MODAL BUTTONS -->

                <div class="modal-actions">

                    <button
                        type="button"
                        class="cancel-btn"
                    >

                        Cancel

                    </button>


                    <button
                        type="submit"
                        class="save-btn"
                    >

                        <i class="fa-solid fa-check"></i>
                        Save Changes

                    </button>

                </div>


            </form>

        </div>

    `;


    document.body.appendChild(modal);


    // CLOSE BUTTON

    modal.querySelector('.close-modal')
        .addEventListener('click', closeEditModal);


    // CANCEL BUTTON

    modal.querySelector('.cancel-btn')
        .addEventListener('click', closeEditModal);


    // CLOSE WHEN CLICKING OUTSIDE MODAL

    modal.addEventListener('click', event => {

        if (event.target === modal) {
            closeEditModal();
        }

    });


    // SAVE CHANGES

    modal.querySelector('#edit-form')
        .addEventListener('submit', event => {

            event.preventDefault();


            const newPrice = Number(
                modal.querySelector('#product-price').value
            );


            // VALIDATE BASE PRICE

            if (
                !Number.isFinite(newPrice) ||
                newPrice <= 0
            ) {

                alert('Please enter a valid base price.');

                return;

            }


            // SAVE TO MYSQL AND REFRESH
            product.basePrice = Math.round(newPrice * 100) / 100;
            product.description = modal.querySelector('#product-description').value.trim();
            const saveButton = modal.querySelector('.save-btn');
            saveButton.disabled = true;
            saveButton.textContent = 'Saving…';
            saveProduct(product).then(() => {
                closeEditModal();
                render();
            }).catch(error => {
                alert(`Unable to save product: ${error.message}`);
                saveButton.disabled = false;
                saveButton.textContent = 'Save Changes';
            });

        });

}

function closeEditModal() {

    document.getElementById('edit-modal')?.remove();

}

/* Edit availability */

async function toggleStatus(id) {
    const product = products.find(item => item.id === id);
    if (!product) return;

    // Cannot unhide a product that has no stock
    if (product.status === 'Unavailable' && !(product.stock > 0)) {
        alert('This product is out of stock. Add stock in Inventory before marking it available.');
        return;
    }

    const previous = product.status;
    product.status = previous === 'Available' ? 'Unavailable' : 'Available';
    render();
    try {
        await saveProduct(product);
    } catch (error) {
        product.status = previous;
        render();
        alert(`Unable to update availability: ${error.message}`);
    }
}

/* Inventory management */

function renderInventory() {

    const container = document.getElementById(
        'inventory-table'
    );

    if (!container) return;


    const body = products.map(product => `

        <tr>

            <td>

                <strong>
                    ${esc(product.name)}
                </strong>

                <div class="sku">
                    CTRL-A-${product.id}
                </div>

            </td>


            <td>
                ${esc(product.layout)}
            </td>


            <td>

                <input
                    class="stock-input"
                    type="number"
                    min="0"
                    step="1"
                    value="${
                        product.stock === ''
                            ? ''
                            : product.stock
                    }"
                    placeholder="Enter quantity"
                    data-stock="${product.id}"
                    aria-label="Stock quantity for ${esc(product.name)}"
                >

            </td>

        </tr>

    `).join('');


    container.innerHTML = `

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>
                        <th>Product</th>
                        <th>Layout</th>
                        <th>Available Units</th>
                    </tr>

                </thead>

                <tbody>
                    ${body}
                </tbody>

            </table>

        </div>


        <div class="table-foot">

            <span>
                ${products.length} products
            </span>

            <span>
                Inventory Management
            </span>

        </div>

    `;

    container.querySelectorAll('[data-stock]')
        .forEach(input => {

            input.addEventListener('change', () => {

                const product = products.find(
                    product =>
                        product.id === input.dataset.stock
                );

                if (!product) return;


                const prevStock = product.stock;
                const value = input.value.trim();


                if (value === '') {

                    product.stock = '';

                } else {

                    const quantity = Number(value);


                    if (
                        !Number.isInteger(quantity) ||
                        quantity < 0
                    ) {

                        alert(
                            'Please enter a valid non-negative whole number.'
                        );

                        input.value =
                            product.stock === ''
                                ? ''
                                : product.stock;

                        return;

                    }


                    product.stock = quantity;

                }


                // Status follows stock: no stock -> Unavailable, restocked -> Available
                const hadStock = prevStock !== '' && prevStock > 0;
                const hasStock = product.stock !== '' && product.stock > 0;
                if (!hasStock) product.status = 'Unavailable';
                else if (!hadStock) product.status = 'Available';

                saveProduct(product).then(render).catch(error => {
                    alert(`Unable to save stock quantity: ${error.message}`);
                    loadProducts();
                });

            });

        });

}


/* ==========================================
   KEYCAPS INVENTORY
   ========================================== */

const KEYCAP_API_URL = 'api/keycaps.php';
let keycaps = [];

async function keycapRequest(payload = null) {
    const options = payload
        ? { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) }
        : { method: 'GET', cache: 'no-store' };

    const response = await fetch(KEYCAP_API_URL, options);
    const result = await response.json();
    if (!response.ok || !result.success) {
        throw new Error(result.message || 'The keycaps request failed.');
    }
    return result;
}

async function loadKeycaps() {
    const container = document.getElementById('keycap-inventory-table');
    if (!container) return;
    container.innerHTML = '<div class="empty">Loading keycaps from database…</div>';
    try {
        const result = await keycapRequest();
        keycaps = result.keycaps.map(row => ({
            id: String(row.keycaps_id),
            theme: row.theme,
            profile: row.profile,
            price: Number(row.price),
            stock: row.keycaps_stocks === null ? '' : Number(row.keycaps_stocks)
        }));
        renderKeycapInventory();
    } catch (error) {
        console.error(error);
        container.innerHTML = `<div class="empty"><strong>Unable to load keycaps.</strong><p style="color:#c0392b">${esc(error.message)}</p></div>`;
    }
}

function renderKeycapInventory() {
    const container = document.getElementById('keycap-inventory-table');
    if (!container) return;

    if (!keycaps.length) {
        container.innerHTML = '<div class="empty"><strong>No keycap sets found.</strong></div>';
        return;
    }

    const body = keycaps.map(keycap => `
        <tr>
            <td>
                <div class="keytheme">${esc(keycap.theme)}</div>
                <div class="sku">KEYCAPS-${esc(keycap.id)}</div>
            </td>
            <td>${esc(keycap.profile)}</td>
            <td class="price">${money(keycap.price)}</td>
            <td>
                <span class="pill ${keycap.stock > 0 ? 'active' : 'draft'}">
                    ${keycap.stock > 0 ? 'In stock' : 'Out of stock'}
                </span>
            </td>
            <td>
                <input
                    class="stock-input"
                    type="number"
                    min="0"
                    step="1"
                    value="${keycap.stock === '' ? '' : keycap.stock}"
                    placeholder="Enter quantity"
                    data-keycap-stock="${esc(keycap.id)}"
                    aria-label="Stock quantity for ${esc(keycap.theme)}"
                >
            </td>
        </tr>
    `).join('');

    container.innerHTML = `
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Keycap Set</th>
                        <th>Profile</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Available Units</th>
                    </tr>
                </thead>
                <tbody>${body}</tbody>
            </table>
        </div>
        <div class="table-foot">
            <span>${keycaps.length} keycap sets</span>
            <span>Keycaps Inventory</span>
        </div>
    `;

    container.querySelectorAll('[data-keycap-stock]').forEach(input => {
        input.addEventListener('change', async () => {
            const keycap = keycaps.find(k => k.id === input.dataset.keycapStock);
            if (!keycap) return;

            const value = input.value.trim();
            const quantity = value === '' ? null : Number(value);

            if (quantity !== null && (!Number.isInteger(quantity) || quantity < 0)) {
                alert('Please enter a valid non-negative whole number.');
                input.value = keycap.stock === '' ? '' : keycap.stock;
                return;
            }

            const previous = keycap.stock;
            keycap.stock = quantity === null ? '' : quantity;

            try {
                await keycapRequest({ action: 'update_stock', id: keycap.id, stock: quantity });
                renderKeycapInventory();
            } catch (error) {
                keycap.stock = previous;
                alert(`Unable to save keycap stock: ${error.message}`);
                renderKeycapInventory();
            }
        });
    });
}

/* Navigation */

function showView(id) {

    document.querySelectorAll('.view')
        .forEach(view => {

            view.classList.toggle(
                'active',
                view.id === id
            );

        });


    document.querySelectorAll('.nav button')
        .forEach(button => {

            button.classList.toggle(
                'active',
                button.dataset.view === id
            );

        });


    render();

}

/* Event listeners */

document.querySelectorAll('.nav button')
    .forEach(button => {

        button.addEventListener('click', () => {

            showView(button.dataset.view);

        });

    });


/* Product action buttons */

document.getElementById('product-table')
    .addEventListener('click', event => {

        const editButton = event.target.closest(
            '[data-edit]'
        );

        const toggleButton = event.target.closest(
            '[data-toggle]'
        );


        if (editButton) {

            openEditModal(editButton.dataset.edit);

        }


        if (toggleButton) {

            toggleStatus(toggleButton.dataset.toggle);

        }

    });

document.getElementById('search')
    .addEventListener('input', render);

document.getElementById('status-filter')
    .addEventListener('change', render);

loadProducts();
loadKeycaps();
