document.addEventListener("DOMContentLoaded", function() {
    var chartElement = document.getElementById('chartTrenBahan');
    if (!chartElement) return;

    var ctx = chartElement.getContext('2d');
    var chartLabels = [];
    var chartDataMasuk = [];
    var chartDataKeluar = [];
    
    // Ambil data JSON dari atribut HTML canvas
    try {
        chartLabels = JSON.parse(chartElement.getAttribute('data-labels')) || [];
        chartDataMasuk = JSON.parse(chartElement.getAttribute('data-masuk')) || [];
        chartDataKeluar = JSON.parse(chartElement.getAttribute('data-keluar')) || [];
    } catch (e) {
        console.error("Gagal membaca data grafik dari HTML attribute:", e);
    }

    // Kondisi jika data kosong
    var totalMasuk = chartDataMasuk.reduce((a, b) => a + b, 0);
    var totalKeluar = chartDataKeluar.reduce((a, b) => a + b, 0);

    if (totalMasuk === 0 && totalKeluar === 0) {
        ctx.font = "14px sans-serif";
        ctx.fillStyle = "#858796";
        ctx.textAlign = "center";
        ctx.textBaseline = "middle";
        
        // Menggunakan lebar canvas langsung atau fallback ke 200 jika parent belum siap
        var centerX = chartElement.width ? (chartElement.width / 2) : 150;
        ctx.fillText("Belum ada data transaksi bahan di bulan ini.", centerX, 100);
        return;
    }

    // Buat grafik menggunakan Chart.js (Kompatibel v2, v3, & v4)
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [
                {
                    label: "Bahan Masuk",
                    lineTension: 0.3,
                    tension: 0.3, // Tambahan properti smooth line untuk Chart.js v3+
                    backgroundColor: "rgba(40, 167, 69, 0.05)",
                    borderColor: "#28a745",
                    pointRadius: 3,
                    pointBackgroundColor: "#28a745",
                    pointBorderColor: "#28a745",
                    data: chartDataMasuk,
                },
                {
                    label: "Bahan Keluar",
                    lineTension: 0.3,
                    tension: 0.3, // Tambahan properti smooth line untuk Chart.js v3+
                    backgroundColor: "rgba(220, 53, 69, 0.05)",
                    borderColor: "#dc3545",
                    pointRadius: 3,
                    pointBackgroundColor: "#dc3545",
                    pointBorderColor: "#dc3545",
                    data: chartDataKeluar,
                }
            ],
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                // Gunakan format modern ini saja (Hapus xAxes dan yAxes)
                x: {
                    grid: { display: false }
                },
                y: {
                    beginAtZero: true,
                    ticks: { padding: 10 }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        }
    });
});