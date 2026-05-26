document.addEventListener("DOMContentLoaded", function() {
    var chartElement = document.getElementById('chartDoughnutRoti');
    if (!chartElement) return;

    var ctx = chartElement.getContext('2d');
    var labelsRoti = [];
    var dataTerjual = [];
    
    try {
        labelsRoti = JSON.parse(chartElement.getAttribute('data-labels')) || [];
        dataTerjual = JSON.parse(chartElement.getAttribute('data-data')) || [];
    } catch (e) {
        console.error("Gagal membaca data dari Laravel:", e);
    }

    // 1. Kondisi jika data penjualan kosong
    if (labelsRoti.length === 0) {
        ctx.font = "14px sans-serif";
        ctx.fillStyle = "#858796";
        ctx.textAlign = "center";
        ctx.textBaseline = "middle";
        ctx.fillText("Belum ada data penjualan di bulan ini.", chartElement.parentElement.clientWidth / 2, 150);
        return;
    }

    // 2. Tentukan ukuran area gambar diagram batang
    var lebarKanvas = chartElement.parentElement.clientWidth;
    var maxData = Math.max.apply(null, dataTerjual); // Cari angka penjualan tertinggi untuk patokan panjang batang
    
    var posisiAwalX = 110; // Jarak kiri untuk memberi ruang nama roti
    
    // 🌟 PERUBAHAN UTAMA: Ubah pengurang menjadi - 120 agar ada sisa ruang untuk teks angka di kanan
    var lebarMaksimalBatang = lebarKanvas - posisiAwalX - 100; 
    
    // Palet warna estetik untuk diagram batang Menul Bakery
    var warnaVarian = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'];

    // Bersihkan kanvas sebelum menggambar baru
    ctx.clearRect(0, 0, chartElement.width, chartElement.height);

    // 3. Mulai looping menggambar batang satu per satu secara horizontal
    dataTerjual.forEach(function(jumlah, index) {
        var posisiY = 40 + (index * 45); // Jarak antar baris batang ke bawah
        var tinggiBatang = 22; // Ketebalan batang diagram
        
        // Rumus matematika menghitung panjang batang proporsional
        var panjangBatang = (jumlah / maxData) * lebarMaksimalBatang;
        if (panjangBatang < 5) panjangBatang = 5; // Jaga-jaga agar batang tetap kelihatan jika nilainya kecil

        // A. Gambar Teks Nama Roti (Di sebelah kiri batang)
        ctx.fillStyle = "#4e5154";
        ctx.font = "bold 12px sans-serif";
        ctx.textAlign = "right";
        ctx.textBaseline = "middle";
        // Potong teks jika kepanjangan agar tidak merusak layout
        var namaRotiPotong = labelsRoti[index].length > 12 ? labelsRoti[index].substring(0, 10) + '..' : labelsRoti[index];
        ctx.fillText(namaRotiPotong, posisiAwalX - 12, posisiY + (tinggiBatang / 2));

        // B. Gambar Batang Diagram (Dengan ujung melengkung halus / rounded)
        ctx.fillStyle = warnaVarian[index % warnaVarian.length];
        ctx.beginPath();
        if (ctx.roundRect) {
            ctx.roundRect(posisiAwalX, posisiY, panjangBatang, tinggiBatang, 4);
        } else {
            ctx.fillRect(posisiAwalX, posisiY, panjangBatang, tinggiBatang);
        }
        ctx.fill();

        // C. Gambar Angka Jumlah Terjual (Posisi di luar ujung batang dengan warna gelap)
        ctx.fillStyle = "#4e5154"; // Warna abu-abu gelap agar kontras di latar putih card
        ctx.font = "bold 11px sans-serif";
        ctx.textAlign = "left"; // Rata kiri agar teks memanjang ke arah kanan
        ctx.textBaseline = "middle";
        
        // Teks ditaruh di sebelah kanan ujung batang (+ 8)
        ctx.fillText(jumlah + " pcs", posisiAwalX + panjangBatang + 8, posisiY + (tinggiBatang / 2));
    });
});