/**
 * Fungsi untuk menampilkan/menyembunyikan input tanggal jatuh tempo
 * berdasarkan metode pembayaran yang dipilih.
 */
function toggleJatuhTempo(val) {
    const groupJatuhTempo = document.getElementById('group_jatuh_tempo');
    const inputJatuhTempo = document.getElementById('tanggal_jatuh_tempo');
    
    if (!groupJatuhTempo || !inputJatuhTempo) return;

    if (val === 'tempo') {
        groupJatuhTempo.style.display = 'block';
        inputJatuhTempo.setAttribute('required', 'required');
    } else {
        groupJatuhTempo.style.display = 'none';
        inputJatuhTempo.removeAttribute('required');
        inputJatuhTempo.value = ''; // Reset nilai jika kembali ke cash
    }
}

// Jalankan pengecekan awal saat halaman selesai dimuat (DOM Ready)
document.addEventListener('DOMContentLoaded', function() {
    const metodePembayaranSelect = document.querySelector('select[name="metode_pembayaran"]');
    if (metodePembayaranSelect) {
        // Jalankan fungsi berdasarkan nilai default select saat ini
        toggleJatuhTempo(metodePembayaranSelect.value);
    }
});