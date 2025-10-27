function toggleDeliveryForm() {
  const lokasiRumah = document.getElementById("lokasiRumah");
  const formSekolah = document.getElementById("formSekolah");
  const formRumah = document.getElementById("formRumah");

  if (!lokasiRumah) return;

  if (lokasiRumah.checked) {
    if (formSekolah) formSekolah.style.display = "none";
    if (formRumah) formRumah.style.display = "block";
  } else {
    if (formSekolah) formSekolah.style.display = "block";
    if (formRumah) formRumah.style.display = "none";
  }
}

const orderForm = document.getElementById("orderForm");
if (orderForm) {
  orderForm.addEventListener("submit", function (e) {
    e.preventDefault();

    const nameEl = document.getElementById("customerName");
    const phoneEl = document.getElementById("customerPhone");
    const lokasiRumah = document.getElementById("lokasiRumah");
    const addressEl = document.getElementById("customerAddress");
    const gradeEl = document.getElementById("grade");
    const classNameEl = document.getElementById("className");
    const notesEl = document.getElementById("customerNotes");

    // Get form values
    const formData = {
      name: nameEl.value.trim(),
      phone: phoneEl.value.trim(),
      locationType: lokasiRumah.checked ? "rumah" : "sekolah",
      address: addressEl ? addressEl.value.trim() : "",
      grade: gradeEl ? gradeEl.value : "",
      className: classNameEl ? classNameEl.value.trim() : "",
      notes: notesEl ? notesEl.value.trim() : "",
    };

    // Basic validation
    if (!formData.name || !formData.phone) {
      alert("Mohon lengkapi semua data yang wajib diisi");
      return;
    }

    // Transfer data to bayarForm
    const bayarForm = document.getElementById("bayarForm");
    if (bayarForm) {
      // Update hidden inputs with new values
      const inputs = bayarForm.getElementsByTagName("input");
      for (let input of inputs) {
        if (input.type === "hidden" && formData[input.name]) {
          input.value = formData[input.name];
        }
      }

      // Submit the form
      bayarForm.submit();
    }
  });
}

window.addEventListener("DOMContentLoaded", function () {
  const bayarForm = document.getElementById("bayarForm");
  const btn =
    document.getElementById("metodebayar") ||
    document.getElementById("submitCheckout");

  // Jika ada bayarForm, berarti ada cart data dari server
  if (bayarForm && btn) {
    btn.textContent = "Pilih Metode Pembayaran";
    // Button akan disabled/enabled tergantung validasi form
  }

  // Live validation: enable/disable button based on form inputs
  const nameEl = document.getElementById("customerName");
  const phoneEl = document.getElementById("customerPhone");
  const addressEl = document.getElementById("customerAddress");
  const lokasiRumah = document.getElementById("lokasiRumah");
  const lokasiSekolah = document.getElementById("lokasiSekolah");
  const classNameEl = document.getElementById("className");
  const gradeEl = document.getElementById("grade");

  function validateAndToggleButton() {
    if (!btn) return;
    const name = nameEl ? nameEl.value.trim() : "";
    const phone = phoneEl ? phoneEl.value.trim() : "";
    let address = addressEl ? addressEl.value.trim() : "";
    const usingRumah = lokasiRumah ? lokasiRumah.checked : false;

    let valid = true;
    if (!name || !phone) valid = false;
    if (!/^[0-9]{10,13}$/.test(phone.replace(/[^0-9]/g, ""))) valid = false;
    if (usingRumah) {
      if (!address) valid = false;
    } else {
      // sekolah: require className and grade
      const cls = classNameEl ? classNameEl.value.trim() : "";
      const grd = gradeEl ? gradeEl.value : "";
      if (!cls || !grd) valid = false;
    }

    // Jika ada bayarForm, berarti cart ada isinya (dari server)
    const hasItems = !!bayarForm;

    btn.disabled = !valid || !hasItems;
    if (!hasItems) {
      btn.textContent = "Keranjang Kosong";
    } else if (!valid) {
      btn.textContent = "Lengkapi data pesanan";
    } else {
      btn.textContent = "Pilih Metode Pembayaran";
    }
  }

  // Attach listeners for live validation
  [
    nameEl,
    phoneEl,
    addressEl,
    classNameEl,
    gradeEl,
    lokasiRumah,
    lokasiSekolah,
  ].forEach((el) => {
    if (!el) return;
    el.addEventListener("input", validateAndToggleButton);
    el.addEventListener("change", validateAndToggleButton);
  });

  // Initial validation pass
  validateAndToggleButton();
});

function getCookie(name) {
  const value = `; ${document.cookie}`;
  const parts = value.split(`; ${name}=`);
  if (parts.length === 2) return parts.pop().split(";").shift();
}
