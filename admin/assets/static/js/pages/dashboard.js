// Inisialisasi chart kosong
var chartStatus = new ApexCharts(
  document.querySelector("#chart-status"),
  {
    chart: {
      type: "line",
      height: 350
    },
    series: [],
    xaxis: {
      categories: []
    },
    colors: ["#435ebe", "#ffc107", "#dc3545", "#198754"] // warna untuk Diajukan, Diproses, Ditolak, Selesai
  }
);
chartStatus.render();

// Fungsi untuk ambil data dari backend PHP
async function fetchChartData(jenisData, status) {
  const response = await fetch(`get_chart_data.php?jenis=${jenisData}&status=${status}`);
  const data = await response.json();
  return data;
}

// Fungsi update chart
function updateChart(data, status) {
  let statusList = ['Diajukan', 'Diproses', 'Ditolak', 'Selesai'];
  let colors = {
    'Diajukan': '#435ebe',
    'Diproses': '#ffc107',
    'Ditolak': '#dc3545',
    'Selesai': '#198754'
  };

  let categories = data.categories;
  let series = [];

  if (status === 'Semua') {
    for (let s of statusList) {
      series.push({
        name: s,
        data: data.series[s] || []
      });
    }
  } else {
    series.push({
      name: status,
      data: data.series[status] || []
    });
  }

  chartStatus.updateOptions({
    series: series,
    xaxis: {
      categories: categories
    },
    colors: (status === 'Semua') ? statusList.map(s => colors[s]) : [colors[status]]
  });
}

// Ketika filter berubah
function handleFilterChange() {
  let jenisData = document.getElementById("jenisData").value;
  let status = document.getElementById("status").value;

  fetchChartData(jenisData, status).then((data) => {
    updateChart(data, status);
  });
}

// Event listener untuk dropdown filter
document.getElementById("jenisData").addEventListener("change", handleFilterChange);
document.getElementById("status").addEventListener("change", handleFilterChange);

// Jalankan saat halaman dimuat
handleFilterChange();
