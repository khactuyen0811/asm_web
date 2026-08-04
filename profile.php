<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Profile - Pet Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</head>

<body>

    <div class="container my-4 d-flex align-items-center gap-3">
        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-2"
            style="width:70px; height:70px;">S</div>
        <h1 class="display-6 fw-bold mb-0">shop Pet</h1>
    </div>

    <div class="bg-white border-bottom py-3">
        <div class="container">
            <h1 class="h4 mb-0">My Account</h1>
            <p class="text-secondary small mb-0">Welcome back, Nguyen Van A!</p>
        </div>
    </div>

    <!-- ===== PROFILE CONTAINER ===== -->
    <div class="container my-4">
        <div class="row g-4">

            <!-- ===== SIDEBAR ===== -->
            <aside class="col-lg-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <!-- User info -->
                        <div class="text-center pt-4 pb-3 border-bottom">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center fw-bold fs-2 mx-auto"
                                style="width:70px; height:70px;">NV</div>
                            <h5 class="mt-2 mb-0 fw-bold">Nguyen Van A</h5>
                            <p class="text-secondary small">nguyenvana@email.com</p>
                        </div>
                        <!-- Menu -->
                        <ul class="list-unstyled mb-0">
                            <li><a href="#"
                                    class="d-block px-3 py-2 text-decoration-none border-start border-3 border-primary bg-light fw-bold text-primary">Profile</a>
                            </li>
                            <li><a href="#" class="d-block px-3 py-2 text-decoration-none text-secondary">My Orders</a>
                            </li>
                            <li><a href="#" class="d-block px-3 py-2 text-decoration-none text-secondary">Wishlist</a>
                            </li>
                            <li><a href="#" class="d-block px-3 py-2 text-decoration-none text-secondary">Change
                                    Password</a></li>
                            <li><a href="#" class="d-block px-3 py-2 text-decoration-none text-secondary">Addresses</a>
                            </li>
                            <li><a href="#" class="d-block px-3 py-2 text-decoration-none text-secondary">My Reviews</a>
                            </li>
                            <li><a href="#"
                                    class="d-block px-3 py-2 text-decoration-none text-danger border-top mt-2 pt-3">Logout</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </aside>

            <!-- ===== PROFILE CONTENT ===== -->
            <main class="col-lg-9">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Profile Information</h5>

                        <!-- Message -->
                        <div id="message" class="alert alert-success d-none" role="alert">Profile updated successfully!
                        </div>

                        <!-- Profile Form -->
                        <form id="profileForm">

                            <!-- Avatar Upload -->
                            <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-1"
                                    style="width:80px; height:80px;">NV</div>
                                <div>
                                    <button type="button" class="btn btn-outline-secondary">Upload Photo</button>
                                    <p class="small text-secondary mt-1 mb-0">JPG, PNG, GIF. Max 2MB.</p>
                                </div>
                            </div>

                            <!-- Form fields -->
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label for="fullName" class="form-label fw-semibold">Full Name</label>
                                    <input type="text" class="form-control" id="fullName" value="Nguyen Van A">
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-semibold">Email Address</label>
                                    <input type="email" class="form-control" id="email" value="nguyenvana@email.com"
                                        disabled>
                                    <span class="small text-secondary">Email cannot be changed</span>
                                </div>

                                <div class="col-md-6">
                                    <label for="phone" class="form-label fw-semibold">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" value="+84 0123 456 789">
                                </div>

                                <div class="col-md-6">
                                    <label for="dob" class="form-label fw-semibold">Date of Birth <span
                                            class="text-secondary fw-normal">(optional)</span></label>
                                    <input type="date" class="form-control" id="dob" value="1990-01-01">
                                </div>

                                <div class="col-12">
                                    <label for="address" class="form-label fw-semibold">Default Address</label>
                                    <textarea class="form-control" id="address"
                                        rows="2">123 Pet Street, District 1, Ho Chi Minh City</textarea>
                                </div>

                            </div>

                            <!-- Buttons -->
                            <div class="d-flex flex-wrap gap-2 mt-4">
                                <button type="submit" class="btn btn-dark fw-semibold px-4" id="saveBtn">Save
                                    Changes</button>
                                <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                            </div>

                        </form>

                        <!-- ===== RECENT ORDERS ===== -->
                        <div class="mt-5 pt-3 border-top">
                            <h5 class="mb-3">Recent Orders</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Order #</th>
                                            <th>Product</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Total</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><strong>#001</strong></td>
                                            <td>Dog Food x 2</td>
                                            <td>2026-07-28</td>
                                            <td><span class="badge bg-success">Delivered</span></td>
                                            <td>$51.98</td>
                                            <td><a href="#" class="text-primary">View</a></td>
                                        </tr>
                                        <tr>
                                            <td><strong>#002</strong></td>
                                            <td>Cat Toy x 3</td>
                                            <td>2026-07-25</td>
                                            <td><span class="badge bg-warning text-dark">Processing</span></td>
                                            <td>$26.97</td>
                                            <td><a href="#" class="text-primary">View</a></td>
                                        </tr>
                                        <tr>
                                            <td><strong>#003</strong></td>
                                            <td>Grooming Service</td>
                                            <td>2026-07-20</td>
                                            <td><span class="badge bg-info text-dark">Completed</span></td>
                                            <td>$35.00</td>
                                            <td><a href="#" class="text-primary">View</a></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <a href="#" class="text-primary">View All Orders →</a>
                        </div>

                    </div>
                </div>
            </main>

        </div>
    </div>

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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JavaScript -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {

        const form = document.getElementById('profileForm');
        const saveBtn = document.getElementById('saveBtn');
        const message = document.getElementById('message');

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const name = document.getElementById('fullName').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const address = document.getElementById('address').value.trim();

            let errors = [];

            if (name === '' || name.length < 2) {
                errors.push('Full name must be at least 2 characters');
            }

            const phoneRegex = /^[\+\d\s\-\(\)]{8,15}$/;
            if (phone !== '' && !phoneRegex.test(phone)) {
                errors.push('Please enter a valid phone number');
            }

            if (errors.length > 0) {
                message.className = 'alert alert-danger show';
                message.textContent = 'Please fix: ' + errors.join('. ');
                return;
            }

            saveBtn.textContent = 'Saving...';
            saveBtn.disabled = true;

            setTimeout(function() {
                message.className = 'alert alert-success show';
                message.textContent = 'Profile updated successfully!';
                saveBtn.textContent = 'Save Changes';
                saveBtn.disabled = false;

                setTimeout(function() {
                    message.classList.remove('show');
                }, 4000);

            }, 1000);

        });

        document.querySelector('.btn-outline-secondary[type="reset"]').addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Discard all changes?')) {
                form.reset();
                message.classList.remove('show');
            }
        });

    });
    </script>

</body>

</html>