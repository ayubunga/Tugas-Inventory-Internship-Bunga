document.addEventListener("DOMContentLoaded", function() {

    // Auto hide success alert
    let alertBox = document.getElementById("success-alert");
    if (alertBox) {
        setTimeout(() => {
            alertBox.style.transition = "opacity 0.5s ease";
            alertBox.style.opacity = "0";
            setTimeout(() => alertBox.remove(), 500);
        }, 3000);
    }

    // Konfirmasi logout (hanya sekali)
    const logoutForms = document.querySelectorAll('form.logout-form');
    logoutForms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (!form.dataset.confirmed) {
                e.preventDefault();
                if (confirm('Apakah kamu yakin ingin keluar dari akun ini?')) {
                    form.dataset.confirmed = true;
                    form.submit();
                }
            }
        });
    });

    // Konfirmasi hapus barang (hanya sekali)
    const deleteForms = document.querySelectorAll('.delete-form');
    deleteForms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (!form.dataset.confirmed) {
                e.preventDefault();
                if (confirm('Apakah kamu yakin ingin menghapus data ini?')) {
                    form.dataset.confirmed = true;
                    form.submit();
                }
            }
        });
    });
    

    const togglePassword = document.querySelector("#togglePassword");
    const password = document.querySelector("#password");
    if (togglePassword && password) {
        togglePassword.addEventListener("click", function () {
            const type = password.getAttribute("type") === "password" ? "text" : "password";
            password.setAttribute("type", type);
            this.querySelector("i").classList.toggle("bi-eye");
            this.querySelector("i").classList.toggle("bi-eye-slash");
        });
    }

    // Konfirmasi password
    const togglePasswordConfirm = document.querySelector("#togglePasswordConfirm");
    const passwordConfirm = document.querySelector("#password_confirmation");
    if (togglePasswordConfirm && passwordConfirm) {
        togglePasswordConfirm.addEventListener("click", function () {
            const type = passwordConfirm.getAttribute("type") === "password" ? "text" : "password";
            passwordConfirm.setAttribute("type", type);
            this.querySelector("i").classList.toggle("bi-eye");
            this.querySelector("i").classList.toggle("bi-eye-slash");
        });
    }


});
