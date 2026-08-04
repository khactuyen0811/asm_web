<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Pet Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body>

    <div class="container my-4 d-flex align-items-center gap-3">
        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-2"
            style="width:70px; height:70px;">S</div>
        <h1 class="display-6 fw-bold mb-0">shop Pet</h1>
    </div>

    <main class="container d-flex align-items-center justify-content-center" style="min-height: calc(100vh - 400px);">
        <div class="card border-0 shadow-sm" style="max-width: 420px; width: 100%;">
            <div class="card-body p-4 p-md-5">

                <h2 class="card-title text-center h4">Welcome Back</h2>
                <p class="text-center text-secondary small">Please login to continue shopping</p>
                <hr class="my-3" />

                <div id="errorSummary" class="alert alert-danger d-none" role="alert"></div>

                <form id="loginForm" novalidate>

                    <div class="mb-3">
                        <label for="loginEmail" class="form-label fw-semibold">Email or Username</label>
                        <input type="text" class="form-control" id="loginEmail" name="email"
                            placeholder="Enter your email" autofocus />
                        <div id="emailError" class="invalid-feedback d-none">Please enter your email</div>
                    </div>

                    <div class="mb-3">
                        <label for="loginPassword" class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="loginPassword" name="password"
                                placeholder="Enter your password" />
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">Show</button>
                        </div>
                        <div id="passwordError" class="invalid-feedback d-none">Please enter your password (min 6
                            characters)</div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="rememberMe" checked />
                            <label class="form-check-label small" for="rememberMe">Remember Me</label>
                        </div>
                        <a href="#" class="small text-primary">Forgot Password?</a>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 fw-semibold py-2">Log In</button>

                    <p class="text-center mt-3 small">
                        Don't have an account? <a href="/test/register.php" class="fw-bold text-primary">Register Now</a>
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

        const form = document.getElementById('loginForm');
        const emailInput = document.getElementById('loginEmail');
        const passwordInput = document.getElementById('loginPassword');
        const emailError = document.getElementById('emailError');
        const passwordError = document.getElementById('passwordError');
        const errorSummary = document.getElementById('errorSummary');
        const toggleBtn = document.getElementById('togglePassword');

        toggleBtn.addEventListener('click', function() {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            this.textContent = isPassword ? 'Hide' : 'Show';
        });

        emailInput.addEventListener('input', validateEmail);
        passwordInput.addEventListener('input', validatePassword);

        function validateEmail() {
            const value = emailInput.value.trim();
            if (value === '') {
                emailError.textContent = 'Please enter your email';
                emailError.classList.remove('d-none');
                emailInput.classList.add('is-invalid');
                return false;
            }
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (value.includes('@') && !emailRegex.test(value)) {
                emailError.textContent = 'Please enter a valid email address';
                emailError.classList.remove('d-none');
                emailInput.classList.add('is-invalid');
                return false;
            }
            emailError.classList.add('d-none');
            emailInput.classList.remove('is-invalid');
            return true;
        }

        function validatePassword() {
            const value = passwordInput.value.trim();
            if (value === '') {
                passwordError.textContent = 'Please enter your password';
                passwordError.classList.remove('d-none');
                passwordInput.classList.add('is-invalid');
                return false;
            }
            if (value.length < 6) {
                passwordError.textContent = 'Password must be at least 6 characters';
                passwordError.classList.remove('d-none');
                passwordInput.classList.add('is-invalid');
                return false;
            }
            passwordError.classList.add('d-none');
            passwordInput.classList.remove('is-invalid');
            return true;
        }

        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            const isEmailValid = validateEmail();
            const isPasswordValid = validatePassword();

            if (!isEmailValid || !isPasswordValid) {
                errorSummary.textContent = 'Please fix all errors before submitting';
                errorSummary.classList.remove('d-none');
                return;
            }

            try {
                const response = await fetch('/test/api/login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        email: emailInput.value.trim(),
                        password: passwordInput.value.trim()
                    })
                });

                const data = await response.json();

                if (data.success) {
                    window.location.href = '/test/index.php';
                } else {
                    errorSummary.textContent = data.message || 'Login failed';
                    errorSummary.classList.remove('d-none');
                }
            } catch (error) {
                errorSummary.textContent = 'Connection error. Please try again.';
                errorSummary.classList.remove('d-none');
            }
        });

        emailInput.addEventListener('input', function() {
            errorSummary.classList.add('d-none');
        });
        passwordInput.addEventListener('input', function() {
            errorSummary.classList.add('d-none');
        });

    });
    </script>

</body>
</html>