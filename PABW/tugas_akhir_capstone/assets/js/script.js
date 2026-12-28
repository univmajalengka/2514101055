document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("bookingForm");
    const paket = document.getElementById("paketSelect");
    const durasi = document.getElementById("durasi");
    const peserta = document.getElementById("jumlah_peserta");
    const tanggal = document.getElementById("tanggal");
    const hargaTampil = document.getElementById("hargaPaket");
    const durasiTampil = document.getElementById("durasiPreview");
    const pesertaTampil = document.getElementById("pesertaPreview");
    const totalTampil = document.getElementById("totalTagihan");

    const daftarPaket = {
        "Basic Hiking": { harga: 250000, durasi: 1 },
        "Camping Adventure": { harga: 450000, durasi: 2 },
        "Group Adventure": { harga: 350000, durasi: null }
    };

    // Ambil nama paket dari value DAN teks opsi agar tidak gagal jika value HTML berubah.
    function ambilNamaPaket() {
        if (!paket) return "";
        const nilai = (paket.value || "").trim();
        if (Object.prototype.hasOwnProperty.call(daftarPaket, nilai)) return nilai;
        const teks = paket.selectedOptions && paket.selectedOptions.length
            ? paket.selectedOptions[0].textContent.trim()
            : "";
        return Object.prototype.hasOwnProperty.call(daftarPaket, teks) ? teks : "";
    }

    function rupiah(angka) {
        return "Rp " + new Intl.NumberFormat("id-ID", { maximumFractionDigits: 0 }).format(angka);
    }

    function hitungRingkasan() {
        if (!paket || !durasi || !peserta || !hargaTampil || !durasiTampil || !pesertaTampil || !totalTampil) return null;
        const namaPaket = ambilNamaPaket();
        const pilihan = daftarPaket[namaPaket];
        const jumlah = Math.max(1, parseInt(peserta.value, 10) || 1);
        pesertaTampil.textContent = jumlah + " orang";

        if (!pilihan) {
            hargaTampil.textContent = "Pilih paket";
            durasiTampil.textContent = "-";
            totalTampil.textContent = "Rp 0";
            return null;
        }

        if (pilihan.durasi !== null) {
            durasi.value = pilihan.durasi;
            durasi.readOnly = true;
        } else {
            durasi.readOnly = false;
            if (!durasi.value || parseInt(durasi.value, 10) < 1) durasi.value = 1;
        }

        hargaTampil.textContent = rupiah(pilihan.harga);
        durasiTampil.textContent = (parseInt(durasi.value, 10) || 1) + " hari";
        totalTampil.textContent = rupiah(pilihan.harga * jumlah);
        return { namaPaket, pilihan, jumlah };
    }

    if (paket) {
        paket.addEventListener("change", hitungRingkasan);
        paket.addEventListener("input", hitungRingkasan);
    }
    if (peserta) {
        peserta.addEventListener("input", hitungRingkasan);
        peserta.addEventListener("change", hitungRingkasan);
    }
    if (durasi) {
        durasi.addEventListener("input", hitungRingkasan);
        durasi.addEventListener("change", hitungRingkasan);
    }

    document.querySelectorAll(".select-package[data-package]").forEach(function (tombol) {
        tombol.addEventListener("click", function () {
            if (!paket) return;
            paket.value = tombol.getAttribute("data-package");
            hitungRingkasan();
            const bagian = document.getElementById("pemesanan");
            if (bagian) bagian.scrollIntoView({ behavior: "smooth" });
        });
    });

    if (tanggal) {
        const now = new Date();
        const today = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
        tanggal.min = today;
    }

    if (form) {
        form.addEventListener("submit", function (event) {
            const hasil = hitungRingkasan();
            const namaPaket = ambilNamaPaket();
            const pilihan = daftarPaket[namaPaket];
            const jumlah = parseInt(peserta && peserta.value, 10) || 0;
            const hari = parseInt(durasi && durasi.value, 10) || 0;
            const today = tanggal ? tanggal.min : "";

            if (!pilihan) {
                event.preventDefault();
                alert("Paket belum terbaca. Silakan buka menu Pilih Paket Hiking dan pilih salah satu paket.");
                if (paket) paket.focus();
                return;
            }
            if (jumlah < 1 || hari < 1) {
                event.preventDefault();
                alert("Jumlah pendaki dan durasi minimal 1.");
                return;
            }
            if (namaPaket === "Group Adventure" && jumlah < 5) {
                event.preventDefault();
                alert("Paket Group Adventure minimal untuk 5 orang.");
                if (peserta) peserta.focus();
                return;
            }
            if (pilihan.durasi !== null && hari !== pilihan.durasi) {
                event.preventDefault();
                alert("Durasi perjalanan mengikuti durasi paket yang dipilih.");
                return;
            }
            if (tanggal && (!tanggal.value || (today && tanggal.value < today))) {
                event.preventDefault();
                alert("Silakan pilih tanggal pendakian yang valid.");
                tanggal.focus();
            }
        });
    }

    hitungRingkasan();
});
