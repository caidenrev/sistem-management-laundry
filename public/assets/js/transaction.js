// File: public/assets/js/transaction.js

document.addEventListener('DOMContentLoaded', function () {
    const transactionForm = document.getElementById('transaction-form');
    if (!transactionForm) return;

    const customerPhoneInput = document.getElementById('phone');
    const customerNameInput = document.getElementById('name');
    const customerAddressInput = document.getElementById('address');
    const customerIdInput = document.getElementById('customer_id');

    const itemsContainer = document.getElementById('laundry-items');
    const addItemBtn = document.getElementById('add-item-btn');
    const totalPriceDisplay = document.getElementById('total-price-display');
    const totalPriceInput = document.getElementById('total_price');

    let itemIndex = 1;

    // --- Fungsi Utama ---

    // 1. Mencari data pelanggan via AJAX saat No. HP diketik
    let searchTimeout;
    customerPhoneInput.addEventListener('keyup', () => {
        clearTimeout(searchTimeout);
        const phone = customerPhoneInput.value;

        if (phone.length > 4) { // Mulai cari setelah 4 digit
            searchTimeout = setTimeout(() => {
                fetchCustomer(phone);
            }, 500); // Delay 0.5 detik untuk mengurangi request
        }
    });

    // 2. Menambah baris item laundry baru
    addItemBtn.addEventListener('click', () => {
        const newItem = itemsContainer.firstElementChild.cloneNode(true);

        // Reset nilai-nilai pada item baru
        newItem.querySelector('select').name = `items[${itemIndex}][package_id]`;
        newItem.querySelector('input.item-qty').name = `items[${itemIndex}][qty]`;
        newItem.querySelector('input.item-qty').value = '';
        newItem.querySelector('select').selectedIndex = 0;
        newItem.querySelector('.item-subtotal').value = '';

        itemsContainer.appendChild(newItem);
        itemIndex++;
    });

    // 3. Menghapus baris item laundry
    itemsContainer.addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('remove-item-btn')) {
            // Jangan hapus jika hanya ada satu item
            if (itemsContainer.children.length > 1) {
                e.target.closest('.laundry-item').remove();
                calculateTotal();
            }
        }
    });

    // 4. Menghitung total saat ada perubahan pada item
    itemsContainer.addEventListener('change', function (e) {
        if (e.target && (e.target.classList.contains('package-select') || e.target.classList.contains('item-qty'))) {
            calculateTotal();
        }
    });


    // --- Fungsi Pembantu ---

    async function fetchCustomer(phone) {
        try {
            const response = await fetch(`api.php?action=find_customer&phone=${phone}`);
            const data = await response.json();

            if (data.success && data.customer) {
                const cust = data.customer;
                customerNameInput.value = cust.name;
                customerAddressInput.value = cust.address;
                customerIdInput.value = cust.id;
            } else {
                // Reset jika tidak ditemukan, agar user bisa input manual
                customerIdInput.value = '';
                // customerNameInput.value = ''; // Biarkan user melanjutkan input
                // customerAddressInput.value = '';
            }
        } catch (error) {
            console.error('Error fetching customer:', error);
        }
    }

    function calculateTotal() {
        let grandTotal = 0;
        const items = itemsContainer.querySelectorAll('.laundry-item');

        items.forEach(item => {
            const packageSelect = item.querySelector('.package-select');
            const qtyInput = item.querySelector('.item-qty');
            const subtotalDisplay = item.querySelector('.item-subtotal');

            const selectedOption = packageSelect.options[packageSelect.selectedIndex];
            const price = parseFloat(selectedOption.getAttribute('data-price')) || 0;
            const qty = parseFloat(qtyInput.value) || 0;

            const subtotal = price * qty;
            grandTotal += subtotal;

            subtotalDisplay.value = `Rp ${subtotal.toLocaleString('id-ID')}`;
        });

        totalPriceDisplay.textContent = `Rp ${grandTotal.toLocaleString('id-ID')}`;
        totalPriceInput.value = grandTotal;
    }

    // 5. Logika Modal QRIS
    const paymentMethodSelect = document.getElementById('payment_method');
    const paymentStatusSelect = document.getElementById('payment_status');
    const qrisModal = document.getElementById('qris-modal');
    const closeModalBtn = document.querySelector('.close-modal');
    const confirmPaymentBtn = document.getElementById('confirm-payment-btn');

    // Tampilkan modal saat pilih QRIS
    paymentMethodSelect.addEventListener('change', function () {
        if (this.value === 'qris') {
            qrisModal.style.display = 'block';
        }
    });

    // Tutup modal
    if (closeModalBtn) {
        closeModalBtn.addEventListener('click', () => {
            qrisModal.style.display = 'none';
            // Jika ditutup tanpa konfirmasi, kembalikan ke Cash atau biarkan (opsional)
            // paymentMethodSelect.value = 'cash'; 
        });
    }

    // Klik di luar modal untuk menutup
    window.addEventListener('click', (e) => {
        if (e.target === qrisModal) {
            qrisModal.style.display = 'none';
        }
    });

    // Konfirmasi Pembayaran
    if (confirmPaymentBtn) {
        confirmPaymentBtn.addEventListener('click', () => {
            // Ubah status pembayaran jadi Lunas
            paymentStatusSelect.value = 'paid';

            // Tutup modal
            qrisModal.style.display = 'none';

            // Opsional: Beri feedback visual
            alert('Pembayaran dikonfirmasi! Silakan simpan transaksi.');
        });
    }

});
