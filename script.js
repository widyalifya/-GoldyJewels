
// Tambahkan efek background saat discroll
    const navbar = document.getElementById("navbar");
    window.addEventListener("scroll", () => {
      if (window.scrollY > 50) {
        navbar.classList.add("scrolled");
      } else {
        navbar.classList.remove("scrolled");
      }
    });

  // // FITUR FORM
  // // Ambil elemen form dan tombol
  // const nameField = document.getElementById('name');
  // const emailField = document.getElementById('email');
  // const messageField = document.getElementById('message');
  // const submitBtn = document.getElementById('submitContact');
  // const modal = document.getElementById('contactModal');
  // const modalMsg = document.getElementById('modalMessage');

  // // Fungsi untuk menutup modal
  // function closeModal() {
  //   modal.style.display = "none";
  // }

  // // Event klik tombol "Send"
  // submitBtn.addEventListener('click', function() {
  //   // Validasi input wajib diisi
  //   if (nameField.value.trim() === "") {
  //     alert("Nama wajib diisi!");
  //     nameField.focus();
  //     return;
  //   }
  //   if (emailField.value.trim() === "") {
  //     alert("Email wajib diisi!");
  //     emailField.focus();
  //     return;
  //   }
  //   if (messageField.value.trim() === "") {
  //     alert("Pesan wajib diisi!");
  //     messageField.focus();
  //     return;
  //   }

  //   // Jika semua terisi, tampilkan modal
  //   modal.style.display = "flex"; // muncul dengan posisi flexbox (center)
  //   modalMsg.textContent = `Terima kasih ${nameField.value}, pesan Anda sudah terkirim!`;
    
  //   // Reset form
  //   nameField.value = "";
  //   emailField.value = "";
  //   messageField.value = "";
  // });


  // FEEDBACK FORM
const fbName = document.getElementById("fb_name");
const fbEmail = document.getElementById("fb_email");
const fbMessage = document.getElementById("fb_message");
const submitFeedback = document.getElementById("submitFeedback");

const modal = document.getElementById("contactModal");
const modalMsg = document.getElementById("modalMessage");

function closeModal() {
  modal.style.display = "none";
}

submitFeedback?.addEventListener("click", function () {

  if (fbName.value.trim() === "") {
    alert("Nama wajib diisi!");
    fbName.focus();
    return;
  }

  if (fbEmail.value.trim() === "") {
    alert("Email wajib diisi!");
    fbEmail.focus();
    return;
  }

  if (fbMessage.value.trim() === "") {
    alert("Feedback tidak boleh kosong!");
    fbMessage.focus();
    return;
  }

  // Modal muncul
  modal.style.display = "flex";
  modalMsg.textContent = `Terima kasih ${fbName.value}, feedback kamu sudah terkirim!`;

  // Reset
  fbName.value = "";
  fbEmail.value = "";
  fbMessage.value = "";
});


function openDetailModal(imgSrc, name, desc, bahan) {
  document.getElementById('modalImage').src = imgSrc;
  document.getElementById('modalName').innerText = name;
  document.getElementById('modalDesc').innerText = desc;
  document.getElementById('modalBahan').innerText = "Bahan: " + bahan;
  document.getElementById('productModal').style.display = 'flex';
}

  function closeDetailModal() {
    document.getElementById('productModal').style.display = 'none'; // Sembunyikan modal
  }

  window.onclick = function(event) {
    const modal = document.getElementById('productModal');
    if (event.target === modal) {
      closeDetailModal();
    }
  };

//   document.querySelector(".jewelry-form")?.addEventListener("submit", function () {
//   alert("Form berhasil dikirim!");
// });
