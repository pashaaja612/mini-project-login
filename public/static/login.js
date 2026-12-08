const statusLogin = new URLSearchParams(window.location.search).get("status");
const pesan = document.getElementById("pesan");

if (statusLogin === "gagal") {
  pesan.textContent = "Nama pengguna atau kata sandi salah.";
} else if (statusLogin === "kosong") {
  pesan.textContent = "Isi nama pengguna dan kata sandi sesuai batas panjang.";
} else if (statusLogin === "sesi") {
  pesan.textContent = "Silakan masuk untuk membuka dashboard.";
}

pesan.hidden = pesan.textContent === "";
