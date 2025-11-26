// public/js/orderan.js - LENGKAP
document.addEventListener('DOMContentLoaded', function() {
    console.log('Orderan JavaScript loaded!');
    loadOrderanData();
    loadPelangganData();
    setupEventListeners();
});

let orderanData = [];
let pelangganData = [];
let isEditMode = false;
let currentEditId = null;

// Load data orderan
async function loadOrderanData() {
    try {
        console.log('Loading orderan data...');
        const response = await fetch('/api/orderan');
        
        console.log('Response status:', response.status);
        
        if (!response.ok) {
            throw new Error('Network response was not ok - Status: ' + response.status);
        }
        
        const result = await response.json();
        console.log('API Response:', result);
        
        if (result.success) {
            orderanData = result.data;
            console.log('Data loaded:', orderanData);
            renderOrderanTable(orderanData);
        } else {
            showError('Error loading data: ' + (result.message || 'Unknown error'));
        }
    } catch (error) {
        console.error('Error loading data:', error);
        showError('Error loading data: ' + error.message);
    }
}

// Load data pelanggan untuk dropdown
async function loadPelangganData() {
    try {
        const response = await fetch('/api/orderan-pelanggan/data');
        
        if (!response.ok) {
            throw new Error('Failed to load pelanggan data');
        }
        
        const result = await response.json();
        
        if (result.success) {
            pelangganData = result.data;
            renderPelangganDropdown();
        }
    } catch (error) {
        console.error('Error loading pelanggan:', error);
    }
}

// Render dropdown pelanggan
function renderPelangganDropdown() {
    const dropdown = document.getElementById('id_pelanggan');
    dropdown.innerHTML = '<option value="">Pilih Pelanggan</option>';
    
    pelangganData.forEach(pelanggan => {
        const option = document.createElement('option');
        option.value = pelanggan.id_pelanggan;
        option.textContent = pelanggan.nama;
        dropdown.appendChild(option);
    });
}

// Render table orderan
function renderOrderanTable(data) {
    const tableBody = document.getElementById('orderan-table');
    
    if (!tableBody) {
        console.error('Table body not found');
        return;
    }

    tableBody.innerHTML = '';

    if (data.length === 0) {
        tableBody.innerHTML = `
            <tr>
                <td colspan="9" class="px-6 py-4 text-center text-gray-500">
                    Tidak ada data orderan
                </td>
            </tr>
        `;
        return;
    }

    data.forEach(order => {
        const row = document.createElement('tr');
        
        // Status badge color
        const statusColors = {
            'pending': 'bg-yellow-100 text-yellow-800',
            'dicuci': 'bg-blue-100 text-blue-800',
            'disetrika': 'bg-purple-100 text-purple-800',
            'selesai': 'bg-green-100 text-green-800',
            'diambil': 'bg-gray-100 text-gray-800'
        };
        
        const statusClass = statusColors[order.status] || 'bg-gray-100 text-gray-800';
        
        row.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${escapeHtml(order.no_order)}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${escapeHtml(order.pelanggan?.nama || '-')}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${order.tanggal_masuk}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${order.tanggal_selesai}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 capitalize">${escapeHtml(order.jenis_laundry)}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${order.berat} kg</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp ${formatCurrency(order.total_harga)}</td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${statusClass}">
                    ${getStatusText(order.status)}
                </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button class="text-green-600 hover:text-green-900 mr-3 btn-edit" data-id="${order.id_order}">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button class="text-red-600 hover:text-red-900 btn-delete" data-id="${order.id_order}">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </td>
        `;
        tableBody.appendChild(row);
    });

    // Add event listeners to buttons
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', handleEdit);
    });
    
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', handleDelete);
    });
}

// Setup event listeners
function setupEventListeners() {
    const saveBtn = document.getElementById('btn-save');
    const cancelBtn = document.getElementById('btn-cancel');
    const cancelBtn2 = document.getElementById('btn-cancel2');
    const tambahBtn = document.getElementById('btn-tambah');
    const form = document.getElementById('form-orderan');
    const searchInput = document.getElementById('search');

    console.log('Save button:', saveBtn);
    console.log('Tambah button:', tambahBtn);

    if (saveBtn) {
        saveBtn.addEventListener('click', handleSave);
    }

    if (cancelBtn) {
        cancelBtn.addEventListener('click', closeModal);
    }

    if (cancelBtn2) {
        cancelBtn2.addEventListener('click', closeModal);
    }

    if (tambahBtn) {
        tambahBtn.addEventListener('click', openTambahModal);
    }

    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            handleSave();
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#orderan-table tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }
}

// Modal Functions
function openTambahModal() {
    document.getElementById('modalTitle').textContent = 'Tambah Orderan';
    document.getElementById('form-orderan').reset();
    
    // Set default dates
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('tanggal_masuk').value = today;
    
    // Set selesai date to 3 days from now
    const selesaiDate = new Date();
    selesaiDate.setDate(selesaiDate.getDate() + 3);
    document.getElementById('tanggal_selesai').value = selesaiDate.toISOString().split('T')[0];
    
    // Generate order number
    document.getElementById('no_order').value = 'ORD-' + Date.now();
    
    isEditMode = false;
    currentEditId = null;
    document.getElementById('orderanModal').classList.remove('hidden');
    document.getElementById('orderanModal').classList.add('flex');
}

function closeModal() {
    document.getElementById('orderanModal').classList.add('hidden');
    document.getElementById('orderanModal').classList.remove('flex');
    resetForm();
}

// Handle save button click
async function handleSave() {
    console.log('Save button clicked');
    
    const formData = {
        id_pelanggan: document.getElementById('id_pelanggan').value,
        no_order: document.getElementById('no_order').value.trim(),
        tanggal_masuk: document.getElementById('tanggal_masuk').value,
        tanggal_selesai: document.getElementById('tanggal_selesai').value,
        jenis_laundry: document.getElementById('jenis_laundry').value,
        berat: parseFloat(document.getElementById('berat').value),
        total_harga: parseFloat(document.getElementById('total_harga').value),
        status: document.getElementById('status').value,
        catatan: document.getElementById('catatan').value.trim()
    };

    console.log('Form data:', formData);

    // Validation
    if (!formData.id_pelanggan || !formData.no_order) {
        showError('Pelanggan dan No Order harus diisi!');
        return;
    }

    if (formData.berat <= 0) {
        showError('Berat harus lebih dari 0!');
        return;
    }

    if (formData.total_harga <= 0) {
        showError('Total harga harus lebih dari 0!');
        return;
    }

    try {
        if (isEditMode && currentEditId) {
            await updateOrderan(currentEditId, formData);
        } else {
            await saveOrderan(formData);
        }
    } catch (error) {
        console.error('Save error:', error);
    }
}

// Save new orderan
async function saveOrderan(formData) {
    try {
        console.log('Saving data:', formData);
        
        const response = await fetch('/api/orderan', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify(formData)
        });

        console.log('Response status:', response.status);
        
        const result = await response.json();
        console.log('Response data:', result);

        if (!response.ok) {
            throw new Error(result.message || `HTTP error! status: ${response.status}`);
        }

        if (result.success) {
            console.log('Save berhasil di server');
            showSuccess('Orderan berhasil ditambahkan!');
            loadOrderanData();
            closeModal();
            return result;
        } else {
            throw new Error(result.message || 'Error saving data');
        }

    } catch (error) {
        console.error('Save error:', error);
        showError('Error saving data: ' + error.message);
        throw error;
    }
}

// Update existing orderan
async function updateOrderan(id, formData) {
    try {
        console.log('Updating data ID:', id, formData);
        
        const response = await fetch(`/api/orderan/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            body: JSON.stringify(formData)
        });

        console.log('Update response status:', response.status);
        
        const result = await response.json();
        console.log('Update response data:', result);

        if (!response.ok) {
            throw new Error(result.message || `HTTP error! status: ${response.status}`);
        }

        if (result.success) {
            showSuccess('Orderan berhasil diupdate!');
            loadOrderanData();
            closeModal();
            return result;
        } else {
            throw new Error(result.message || 'Error updating data');
        }

    } catch (error) {
        console.error('Update error:', error);
        showError('Error updating data: ' + error.message);
        throw error;
    }
}

// Handle edit
function handleEdit(event) {
    const id = event.target.getAttribute('data-id');
    const order = orderanData.find(o => o.id_order == id);
    
    console.log('Edit clicked ID:', id, order);
    
    if (order) {
        // Fill form with data
        document.getElementById('id_pelanggan').value = order.id_pelanggan;
        document.getElementById('no_order').value = order.no_order;
        document.getElementById('tanggal_masuk').value = order.tanggal_masuk;
        document.getElementById('tanggal_selesai').value = order.tanggal_selesai;
        document.getElementById('jenis_laundry').value = order.jenis_laundry;
        document.getElementById('berat').value = order.berat;
        document.getElementById('total_harga').value = order.total_harga;
        document.getElementById('status').value = order.status;
        document.getElementById('catatan').value = order.catatan || '';
        
        // Change to edit mode
        isEditMode = true;
        currentEditId = id;
        
        document.getElementById('modalTitle').textContent = 'Edit Orderan';
        document.getElementById('orderanModal').classList.remove('hidden');
        document.getElementById('orderanModal').classList.add('flex');
    }
}

// Handle delete
async function handleDelete(event) {
    const id = event.target.getAttribute('data-id');
    console.log('Delete clicked ID:', id);
    
    if (confirm('Apakah Anda yakin ingin menghapus orderan ini?')) {
        try {
            const response = await fetch(`/api/orderan/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();
            console.log('Delete response:', result);

            if (response.ok && result.success) {
                showSuccess('Orderan berhasil dihapus!');
                loadOrderanData();
            } else {
                throw new Error(result.message || 'Delete failed');
            }
        } catch (error) {
            console.error('Delete error:', error);
            showError('Error deleting data: ' + error.message);
        }
    }
}

// Reset form
function resetForm() {
    const form = document.getElementById('form-orderan');
    if (form) form.reset();
    
    isEditMode = false;
    currentEditId = null;
    
    console.log('Form reset');
}

// Utility functions
function getCsrfToken() {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    return token;
}

function escapeHtml(unsafe) {
    if (unsafe === null || unsafe === undefined) return '';
    return unsafe.toString()
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

function formatCurrency(amount) {
    return new Intl.NumberFormat('id-ID').format(amount);
}

function getStatusText(status) {
    const statusText = {
        'pending': 'Pending',
        'dicuci': 'Dicuci',
        'disetrika': 'Disetrika',
        'selesai': 'Selesai',
        'diambil': 'Diambil'
    };
    return statusText[status] || status;
}

function showSuccess(message) {
    alert('✅ ' + message);
}

function showError(message) {
    alert('❌ ' + message);
}

// Make functions globally available
window.openTambahModal = openTambahModal;
window.closeModal = closeModal;