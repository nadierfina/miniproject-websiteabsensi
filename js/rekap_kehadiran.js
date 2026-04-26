function setPeriode(type) {
  const start = document.getElementById("start");
  const end = document.getElementById("end");
  const today = new Date();

  if (type === "week") {
    let first = today.getDate() - today.getDay();
    start.valueAsDate = new Date(today.setDate(first));
    end.valueAsDate = new Date();
  }

  if (type === "month") {
    start.valueAsDate = new Date(today.getFullYear(), today.getMonth(), 1);
    end.valueAsDate = new Date();
  }

  if (type === "all") {
    start.value = "";
    end.value = "";
  }
}

const viewInput = document.getElementById("view");
const monthInput = document.getElementById("month");
const startInput = document.getElementById("start");
const endInput = document.getElementById("end");
const buttons = document.querySelectorAll(".btn-periode");

function resetActive() {
  buttons.forEach((btn) => btn.classList.remove("active"));
}

function hideAllInputs() {
  monthInput.style.display = "none";
  startInput.style.display = "none";
  endInput.style.display = "none";
}

function setPeriode(type) {
  resetActive();
  hideAllInputs();

  event.target.classList.add("active");

  if (type === "all" || type === "week") {
    viewInput.value = "mingguan";
  }

  if (type === "month") {
    viewInput.value = "bulanan";
    monthInput.style.display = "inline-block";
  }

  if (type === "custom") {
    viewInput.value = "mingguan";
    startInput.style.display = "inline-block";
    endInput.style.display = "inline-block";
  }
}

document.querySelector("form").addEventListener("submit", function (e) {
  if (viewInput.value === "bulanan" && monthInput.value === "") {
    alert("Silakan pilih bulan terlebih dahulu");
    e.preventDefault();
  }

  if (startInput.style.display === "inline-block") {
    if (startInput.value === "" || endInput.value === "") {
      alert("Silakan pilih tanggal awal dan akhir");
      e.preventDefault();
    }
  }
});
