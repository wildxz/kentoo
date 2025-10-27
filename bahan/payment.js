document.getElementById('paymentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const selectedPayment = document.querySelector('input[name="payment_method"]:checked');
    
    if (!selectedPayment) {
        alert('Silakan pilih metode pembayaran');
        return;
    }

    const paymentMethod = selectedPayment.value;
    const paymentNames = {
        'bri': 'Transfer Bank BRI',
        'bni': 'Transfer Bank BNI',
        'jago': 'Transfer Bank Jago',
        'qris': 'QRIS',
        'cash': 'Bayar di Tempat (COD)'
    };

    // Simulate payment processing
    document.getElementById('submitPayment').disabled = true;
    document.getElementById('submitPayment').textContent = 'Memproses...';

    setTimeout(() => {
        // Generate order number
        const orderNumber = 'ORD-' + Date.now();
        
        // Show payment details based on method
        let paymentDetailsHTML = `
            <p><strong>No. Pesanan:</strong> ${orderNumber}</p>
            <p><strong>Metode Pembayaran:</strong> ${paymentNames[paymentMethod]}</p>
        `;

        if (paymentMethod === 'bri' || paymentMethod === 'bni' || paymentMethod === 'jago') {
            const accountNumbers = {
                'bri': '1234-5678-9012-3456',
                'bni': '9876-5432-1098-7654',
                'jago': '1111-2222-3333-4444'
            };
            paymentDetailsHTML += `
                <p><strong>No. Rekening:</strong> ${accountNumbers[paymentMethod]}</p>
                <p><strong>Atas Nama:</strong> SobatBanget.id</p>
                <p style="margin-top: 12px; color: var(--color-error);">
                    Silakan transfer sesuai nominal total pesanan
                </p>
            `;
        } else if (paymentMethod === 'qris') {
            paymentDetailsHTML += `
                <p style="margin-top: 12px;">
                    Scan kode QRIS yang akan dikirim ke WhatsApp Anda
                </p>
            `;
        } else if (paymentMethod === 'cash') {
            paymentDetailsHTML += `
                <p style="margin-top: 12px;">
                    Pembayaran akan dilakukan saat pesanan tiba
                </p>
            `;
        }

        document.getElementById('paymentDetails').innerHTML = paymentDetailsHTML;
        
        // Clear cart
        document.cookie = 'cart=; path=/; max-age=0';
        
        // Show success modal
        document.getElementById('successModal').classList.add('active');
    }, 1500);
});

// Handle payment option selection visual feedback
document.querySelectorAll('.payment-option input[type="radio"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.payment-option').forEach(option => {
            option.classList.remove('selected');
        });
        if (this.checked) {
            this.closest('.payment-option').classList.add('selected');
        }
    });
});
