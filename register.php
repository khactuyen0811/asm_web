<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register - Pet Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>

<div class="container my-4 d-flex align-items-center gap-3">
    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-2" style="width:70px; height:70px;">S</div>
    <h1 class="display-6 fw-bold mb-0">shop Pet</h1>
</div>

<main class="container d-flex align-items-center justify-content-center" style="min-height: calc(100vh - 400px);">
    <div class="card border-0 shadow-sm" style="max-width: 540px; width: 100%;">
        <div class="card-body p-4 p-md-5">
            <h2 class="card-title text-center h4">Create Account</h2>
            <p class="text-center text-secondary small">Join our community and get exclusive deals for your pets!</p>
            <hr class="my-3" />

            <div id="errorSummary" class="alert alert-danger d-none" role="alert"></div>
            <div id="successMessage" class="alert alert-success d-none" role="alert">Account created successfully! Please login.</div>

            <form id="registerForm" novalidate>
                <div class="mb-3">
                    <label for="regName" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="regName" name="full_name" placeholder="Nguyen Van A" autofocus />
                    <div id="nameError" class="invalid-feedback d-none">Full name is required (minimum 2 characters)</div>
                </div>

                <div class="mb-3">
                    <label for="regEmail" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="regEmail" name="email" placeholder="nguyenvana@email.com" />
                    <div id="emailError" class="invalid-feedback d-none">Please enter a valid email address</div>
                </div>

                <div class="mb-3">
                    <label for="regPhone" class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                    <input type="tel" class="form-control" id="regPhone" name="phone" placeholder="+84 0123 456 789" />
                    <div id="phoneError" class="invalid-feedback d-none">Please enter a valid phone number</div>
                </div>

                <div class="mb-3">
                    <label for="regPassword" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="regPassword" name="password" placeholder="Minimum 6 characters" />
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">Show</button>
                    </div>
                    <div id="passwordError" class="invalid-feedback d-none">Password must be at least 6 characters</div>
                </div>

                <div class="mb-3">
                    <label for="regConfirm" class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="regConfirm" name="confirm_password" placeholder="Re-enter your password" />
                        <button class="btn btn-outline-secondary" type="button" id="toggleConfirm">Show</button>
                    </div>
                    <div id="confirmError" class="invalid-feedback d-none">Passwords do not match</div>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="regTerms" name="terms" />
                    <label class="form-check-label small" for="regTerms">
                        I agree to the <a href="#" class="text-primary">Terms of Service</a> and <a href="#" class="text-primary">Privacy Policy</a>
                    </label>
                    <div id="termsError" class="invalid-feedback d-none">You must agree to the Terms of Service</div>
                </div>

                <button type="submit" class="btn btn-dark w-100 fw-semibold py-2" id="registerBtn">Create Account</button>

                <p class="text-center mt-3 small">
                    Already have an account? <a href="/test/login.php" class="fw-bold text-primary">Sign In</a>
                </p>
            </form>
        </div>
    </div>
</main>

<footer class="bg-dark text-white py-3 mt-auto">
    <div class="container">
        <div class="row text-center gy-3">
            <div class="col-md-3">
                <h3 class="mb-2">pet house</h3>
                <p class="mb-0 text-white-50">house your pet</p>
            </div>
            <div class="col-md-3">
                <h3 class="fw-bold mb-2">Contact me</h3>
                <p class="mb-1">Email: contact@pethouse.com</p>
                <p class="mb-0">Phone: 0987.967.249</p>
            </div>
            <div class="col-md-3">
                <h3 class="fw-bold mb-2">Address</h3>
                <p class="mb-0">Kim Anh Street, Hai Ba Trung, Hanoi</p>
            </div>
            <div class="col-md-3">
                <h3 class="fw-bold mb-2">open-end</h3>
                <p class="mb-0">6:00 AM - 8:30 PM daily</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {

    const form = document.getElementById('registerForm');
    const nameInput = document.getElementById('regName');
    const emailInput = document.getElementById('regEmail');
    const phoneInput = document.getElementById('regPhone');
    const passwordInput = document.getElementById('regPassword');
    const confirmInput = document.getElementById('regConfirm');
    const termsCheckbox = document.getElementById('regTerms');
    const registerBtn = document.getElementById('registerBtn');

    const nameError = document.getElementById('nameError');
    const emailError = document.getElementById('emailError');
    const phoneError = document.getElementById('phoneError');
    const passwordError = document.getElementById('passwordError');
    const confirmError = document.getElementById('confirmError');
    const termsError = document.getElementById('termsError');
    const errorSummary = document.getElementById('errorSummary');
    const successMessage = document.getElementById('successMessage');

    document.getElementById('togglePassword').addEventListener('click', function() {
        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';
        this.textContent = isPassword ? 'Hide' : 'Show';
    });
    document.getElementById('toggleConfirm').addEventListener('click', function() {
        const isPassword = confirmInput.type === 'password';
        confirmInput.type = isPassword ? 'text' : 'password';
        this.textContent = isPassword ? 'Hide' : 'Show';
    });

    nameInput.addEventListener('input', function() { validateName(); clearSummary(); });
    emailInput.addEventListener('input', function() { validateEmail(); clearSummary(); });
    phoneInput.addEventListener('input', function() { validatePhone(); clearSummary(); });
    passwordInput.addEventListener('input', function() {
        validatePassword();
        clearSummary();
        if (confirmInput.value) validateConfirm();
    });
    confirmInput.addEventListener('input', function() { validateConfirm(); clearSummary(); });
    termsCheckbox.addEventListener('change', function() { validateTerms(); clearSummary(); });

    function validateName() {
        const value = nameInput.value.trim();
        if (value === '' || value.length < 2) {
            nameError.classList.remove('d-none');
            nameInput.classList.add('is-invalid');
            return false;
        }
        nameError.classList.add('d-none');
        nameInput.classList.remove('is-invalid');
        return true;
    }

    function validateEmail() {
        const value = emailInput.value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (value === '' || !emailRegex.test(value)) {
            emailError.classList.remove('d-none');
            emailInput.classList.add('is-invalid');
            return false;
        }
        emailError.classList.add('d-none');
        emailInput.classList.remove('is-invalid');
        return true;
    }

    function validatePhone() {
        const value = phoneInput.value.trim();
        const phoneRegex = /^[\+\d\s\-\(\)]{8,15}$/;
        if (value === '' || !phoneRegex.test(value)) {
            phoneError.classList.remove('d-none');
            phoneInput.classList.add('is-invalid');
            return false;
        }
        phoneError.classList.add('d-none');
        phoneInput.classList.remove('is-invalid');
        return true;
    }

    function validatePassword() {
        const value = passwordInput.value;
        if (value === '' || value.length < 6) {
            passwordError.classList.remove('d-none');
            passwordInput.classList.add('is-invalid');
            return false;
        }
        passwordError.classList.add('d-none');
        passwordInput.classList.remove('is-invalid');
        return true;
    }

    function validateConfirm() {
        const password = passwordInput.value;
        const confirm = confirmInput.value;
        if (confirm === '' || password !== confirm) {
            confirmError.classList.remove('d-none');
            confirmInput.classList.add('is-invalid');
            return false;
        }
        confirmError.classList.add('d-none');
        confirmInput.classList.remove('is-invalid');
        return true;
    }

    function validateTerms() {
        if (!termsCheckbox.checked) {
            termsError.classList.remove('d-none');
            return false;
        }
        termsError.classList.add('d-none');
        return true;
    }

    function clearSummary() {
        errorSummary.classList.add('d-none');
        successMessage.classList.add('d-none');
    }

    form.addEventListener('submit', async function(e) {
        e.preventDefault();

        const isNameValid = validateName();
        const isEmailValid = validateEmail();
        const isPhoneValid = validatePhone();
        const isPasswordValid = validatePassword();
        const isConfirmValid = validateConfirm();
        const isTermsValid = validateTerms();

        let errors = [];
        if (!isNameValid) errors.push('Full name is required (min 2 chars)');
        if (!isEmailValid) errors.push('Valid email is required');
        if (!isPhoneValid) errors.push('Valid phone number is required');
        if (!isPasswordValid) errors.push('Password must be at least 6 characters');
        if (!isConfirmValid) errors.push('Passwords do not match');
        if (!isTermsValid) errors.push('You must agree to Terms of Service');

        if (errors.length > 0) {
            errorSummary.textContent = 'Please fix the following errors: ' + errors.join('. ');
            errorSummary.classList.remove('d-none');
            errorSummary.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        try {
            registerBtn.textContent = 'Creating Account...';
            registerBtn.disabled = true;

            const response = await fetch('/test/api/register.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    full_name: nameInput.value.trim(),
                    email: emailInput.value.trim(),
                    password: passwordInput.value.trim(),
                    phone: phoneInput.value.trim()
                })
            });

            const data = await response.json();

            if (data.success) {
                successMessage.textContent = 'Account created successfully! Please login.';
                successMessage.classList.remove('d-none');
                form.reset();
                document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            } else {
                errorSummary.textContent = data.message || 'Registration failed';
                errorSummary.classList.remove('d-none');
            }
        } catch (error) {
            errorSummary.textContent = 'Connection error. Please try again.';
            errorSummary.classList.remove('d-none');
        } finally {
            registerBtn.textContent = 'Create Account';
            registerBtn.disabled = false;
        }
    });

});
</script>
</body>
</html>