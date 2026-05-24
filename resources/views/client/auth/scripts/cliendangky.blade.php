<script>
        document.addEventListener('DOMContentLoaded', function() {
            const fp = flatpickr("#ngay_sinh", {
                dateFormat: "d/m/Y",
                locale: "vn",
                allowInput: true,
                wrap: false
            });
            document.querySelector('.trigger-date').addEventListener('click', function() {
                fp.open();
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const allInputs = document.querySelectorAll('.form-group input');

            function showError(input, message) {
                const parent = input.closest('.form-group');
                const errorSpan = parent.querySelector('.error-text');
                parent.classList.add('has-error');
                if (errorSpan) errorSpan.innerText = message;
            }

            function hideError(input) {
                const parent = input.closest('.form-group');
                parent.classList.remove('has-error');
            }

            allInputs.forEach(input => {
                input.addEventListener('input', function() {
                    const val = this.value.trim();
                    const name = this.name;

                    if (name === 'name') {
                        const words = val.trim().split(/\s+/).filter(word => word.length > 0);
                        const hasNumber = /\d/.test(val);
                        if (val === "") showError(this, "Vui lòng nhập họ và tên.");
                        else if (hasNumber) showError(this, "Họ tên không được chứa số.");
                        else if (words.length < 2) showError(this, "Họ tên phải có ít nhất 2 từ.");
                        else {
                            hideError(this);
                            this.value = words.join(' ');
                        }
                    } else if (name === 'so_dien_thoai') {
                        this.value = this.value.replace(/[^0-9]/g, '');
                        if (!/^0/.test(this.value) && this.value !== "") showError(this,
                            "Số điện thoại phải bắt đầu bằng số 0.");
                        else if (this.value.length < 10 && this.value !== "") showError(this,
                            "Số điện thoại phải đủ 10 số.");
                        else if (this.value === "") showError(this, "Vui lòng nhập số điện thoại.");
                        else hideError(this);
                    } else if (name === 'email') {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailRegex.test(val) && val !== "") showError(this,
                            "Email không đúng định dạng.");
                        else if (val === "") showError(this, "Vui lòng nhập email.");
                        else hideError(this);
                    } else if (name === 'password' || name === 'password_confirmation') {
                        const pass = document.getElementById('password').value;
                        const confirmPass = document.getElementById('password_confirmation').value;

                        if (name === 'password' && val.length < 6) showError(this,
                            "Mật khẩu phải từ 6 ký tự.");
                        else if (name === 'password_confirmation' && val !== pass) showError(this,
                            "Mật khẩu không khớp.");
                        else hideError(this);
                    } else if (name === 'password') {
                        const confirmInput = document.getElementById('password_confirmation');
                        const confirmValue = confirmInput.value;
                        if (val.length < 6) showError(this, "Mật khẩu phải có ít nhất 6 ký tự.");
                        else hideError(this);
                        if (confirmValue !== "") {
                            if (confirmValue !== val) showError(confirmInput,
                                "Mật khẩu nhập lại không khớp.");
                            else hideError(confirmInput);
                        }
                    }
                });
            });
        });
    </script>