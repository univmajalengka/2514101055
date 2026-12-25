document.addEventListener("DOMContentLoaded", function () {
  // =====================================
  // 1. MENU NAVIGASI MOBILE
  // =====================================

  const menuToggle = document.querySelector(".menu-toggle");
  const navLinks = document.querySelector(".nav-links");

  if (menuToggle && navLinks) {
    menuToggle.addEventListener("click", function () {
      navLinks.classList.toggle("show");
    });

    navLinks.querySelectorAll("a").forEach(function (link) {
      link.addEventListener("click", function () {
        navLinks.classList.remove("show");
      });
    });
  }

  // =====================================
  // 2. PILIH PAKET PENDAKIAN
  // =====================================

  const packageButtons = document.querySelectorAll("[data-package]");
  const packageSelect = document.querySelector('select[name="paket"]');

  packageButtons.forEach(function (button) {
    button.addEventListener("click", function () {
      const selectedPackage = button.getAttribute("data-package");

      if (packageSelect) {
        packageSelect.value = selectedPackage;
      }

      const bookingSection = document.querySelector("#pemesanan");

      if (bookingSection) {
        bookingSection.scrollIntoView({
          behavior: "smooth",
        });
      }

      calculatePrice();
    });
  });

  // =====================================
  // 3. PERHITUNGAN HARGA
  // =====================================

  const durationInput = document.querySelector('[name="durasi"]');
  const participantInput = document.querySelector('[name="jumlah_peserta"]');

  const serviceInputs = document.querySelectorAll(
    'input[name="penginapan"], input[name="transportasi"], input[name="makanan"]',
  );

  const priceDisplay = document.querySelector("#total-harga");

  const servicePrices = {
    penginapan: 1000000,
    transportasi: 1200000,
    makanan: 500000,
  };

  function calculatePrice() {
    let totalService = 0;

    serviceInputs.forEach(function (input) {
      if (input.checked) {
        totalService += servicePrices[input.name];
      }
    });

    const duration = Number(durationInput?.value) || 1;
    const participants = Number(participantInput?.value) || 1;

    const total = totalService * duration * participants;

    if (priceDisplay) {
      priceDisplay.textContent = new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        maximumFractionDigits: 0,
      }).format(total);
    }

    return total;
  }

  serviceInputs.forEach(function (input) {
    input.addEventListener("change", calculatePrice);
  });

  if (durationInput) {
    durationInput.addEventListener("input", calculatePrice);
  }

  if (participantInput) {
    participantInput.addEventListener("input", calculatePrice);
  }

  calculatePrice();

  // =====================================
  // 4. VALIDASI FORM PEMESANAN
  // =====================================

  const bookingForm = document.querySelector("#bookingForm");

  if (bookingForm) {
    bookingForm.addEventListener("submit", function (event) {
      const selectedServices = Array.from(serviceInputs).some(function (input) {
        return input.checked;
      });

      if (!selectedServices) {
        event.preventDefault();
        alert("Silakan pilih minimal satu jenis pelayanan.");
        return;
      }

      if (
        Number(durationInput?.value) < 1 ||
        Number(participantInput?.value) < 1
      ) {
        event.preventDefault();
        alert("Durasi dan jumlah pendaki harus minimal 1.");
        return;
      }

      const dateInput = document.querySelector('[name="tanggal"]');

      if (dateInput) {
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const selectedDate = new Date(dateInput.value + "T00:00:00");

        if (!dateInput.value || selectedDate < today) {
          event.preventDefault();
          alert("Silakan pilih tanggal pendakian yang valid.");
          return;
        }
      }
    });
  }
});
