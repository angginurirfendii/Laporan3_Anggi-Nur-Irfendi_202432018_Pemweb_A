// Anggi Nur Irfendi - 202432018 | Laporan 3 PEMWEB A

function hitungNilaiAkhir(tugas, uts, uas) {
  return (tugas * 0.30) + (uts * 0.30) + (uas * 0.40);
}

function tentukanGrade(nilai) {
  if (nilai >= 80) {
    return "A";
  } else if (nilai >= 70) {
    return "B";
  } else if (nilai >= 60) {
    return "C";
  } else if (nilai >= 50) {
    return "D";
  } else {
    return "E";
  }
}

function validasiInput(nilai, nama) {
  if (nilai === "") {
    return `${nama} tidak boleh kosong.`;
  }

  const angka = Number(nilai);

  if (Number.isNaN(angka)) {
    return `${nama} harus berupa angka.`;
  }

  if (angka < 0 || angka > 100) {
    return `${nama} harus berada pada rentang 0 sampai 100.`;
  }

  return null;
}

window.onload = function () {
  const sambutan = document.getElementById("sambutan");
  sambutan.textContent = "Halaman siap. Masukkan nilai untuk memulai perhitungan.";
  sambutan.classList.remove("hidden");
};

const formNilai = document.getElementById("formNilai");
const errorBox = document.getElementById("errorBox");
const hasilBox = document.getElementById("hasilBox");
const nilaiAkhirText = document.getElementById("nilaiAkhir");
const gradeBox = document.getElementById("gradeBox");

formNilai.addEventListener("submit", function (event) {
  event.preventDefault();

  const tugasRaw = document.getElementById("tugas").value.trim();
  const utsRaw = document.getElementById("uts").value.trim();
  const uasRaw = document.getElementById("uas").value.trim();

  console.log("Input mentah:", {
    tugas: tugasRaw,
    uts: utsRaw,
    uas: uasRaw
  });

  const daftarError = [];
  const errorTugas = validasiInput(tugasRaw, "Nilai Tugas");
  const errorUts = validasiInput(utsRaw, "Nilai UTS");
  const errorUas = validasiInput(uasRaw, "Nilai UAS");

  if (errorTugas !== null) daftarError.push(errorTugas);
  if (errorUts !== null) daftarError.push(errorUts);
  if (errorUas !== null) daftarError.push(errorUas);

  if (daftarError.length > 0) {
    errorBox.innerHTML = daftarError.join("<br>");
    errorBox.classList.remove("hidden");
    hasilBox.classList.add("hidden");
    return;
  }

  errorBox.classList.add("hidden");

  const tugas = Number(tugasRaw);
  const uts = Number(utsRaw);
  const uas = Number(uasRaw);
  const nilaiAkhir = hitungNilaiAkhir(tugas, uts, uas);
  const grade = tentukanGrade(nilaiAkhir);

  console.log("Hasil akhir:", {
    nilaiAkhir: nilaiAkhir,
    grade: grade
  });

  nilaiAkhirText.textContent = nilaiAkhir.toFixed(2);
  gradeBox.textContent = `Grade ${grade}`;
  gradeBox.className = `grade-pill grade-${grade}`;
  hasilBox.classList.remove("hidden");
});
