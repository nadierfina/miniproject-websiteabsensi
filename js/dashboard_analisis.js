document.addEventListener("DOMContentLoaded", () => {
  new Chart(lineKehadiran, {
    type: "line",
    data: {
      labels: ["Sen", "Sel", "Rab", "Kam", "Jum", "Sab"],
      datasets: [
        {
          label: "Pegawai Hadir",
          data: [90, 92, 89, 93, 95, 88],
          borderColor: "#22c55e",
        },
        {
          label: "Magang Hadir",
          data: [70, 72, 71, 73, 75, 68],
          borderColor: "#3b82f6",
        },
      ],
    },
    options: { responsive: true, maintainAspectRatio: false },
  });

  new Chart(donutAbsensi, {
    type: "doughnut",
    data: {
      labels: ["Masuk", "Izin", "Sakit", "Terlambat"],
      datasets: [
        {
          data: [120, 15, 10, 8],
          backgroundColor: ["#22c55e", "#facc15", "#ef4444", "#fb923c"],
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: "65%",
    },
  });

  new Chart(izinSakit, {
    type: "line",
    data: {
      labels: ["Sen", "Sel", "Rab", "Kam", "Jum", "Sab"],
      datasets: [
        {
          label: "Izin",
          data: [5, 10, 8, 12, 9, 4],
          borderColor: "#f59e0b",
        },
        {
          label: "Sakit",
          data: [3, 6, 5, 7, 6, 3],
          borderColor: "#ef4444",
        },
      ],
    },
    options: { responsive: true, maintainAspectRatio: false },
  });

  new Chart(terlambatChart, {
    type: "bar",
    data: {
      labels: ["Sen", "Sel", "Rab", "Kam", "Jum", "Sab"],
      datasets: [
        {
          label: "Jumlah Terlambat",
          data: [10, 15, 8, 18, 14, 6],
          backgroundColor: "#facc15",
        },
      ],
    },
    options: { responsive: true, maintainAspectRatio: false },
  });

  new Chart(rekapHarian, {
    type: "line",
    data: {
      labels: ["Sen", "Sel", "Rab", "Kam", "Jum", "Sab"],
      datasets: [
        {
          label: "Hadir",
          data: [900, 920, 910, 940, 950, 930],
          borderColor: "#22c55e",
        },
        {
          label: "Tidak Hadir",
          data: [80, 70, 85, 60, 55, 65],
          borderColor: "#ef4444",
        },
      ],
    },
    options: { responsive: true, maintainAspectRatio: false },
  });
});
