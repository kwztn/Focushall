document.addEventListener("DOMContentLoaded", function () {
    
    const phoneInput = document.getElementById('regPhone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function () {
            let matrix = "+7 (___) ___-__-__",
                i = 0,
                def = matrix.replace(/\D/g, ""),
                val = this.value.replace(/\D/g, "");
            if (def.length >= val.length) val = def;
            this.value = matrix.replace(/./g, function (a) {
                return /[_\d]/.test(a) && i < val.length ? val.charAt(i++) : i >= val.length ? "" : a;
            });
        });
    }

    const regForm = document.getElementById('regForm');
    if (regForm) {
        regForm.addEventListener('submit', function (e) {
            const emailInput = document.getElementById('regEmail');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (emailInput && !emailRegex.test(emailInput.value)) {
                e.preventDefault();
                alert('Введите корректный email!');
                emailInput.style.borderColor = '#ff4d4d';
                return false;
            }

            if (phoneInput && phoneInput.value.length < 18) {
                e.preventDefault();
                alert('Заполните номер телефона полностью!');
                phoneInput.style.borderColor = '#ff4d4d';
                return false;
            }
        });
    }
});