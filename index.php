<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2 class="text-center mb-4">User Registration System</h2>
            
            <!-- Tabs Navigation -->
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="register-tab" data-bs-toggle="tab" data-bs-target="#register" type="button" role="tab" aria-controls="register" aria-selected="true">Register</button>
                </li>
                <li class="nav-item" role="presentation">
                    <a href="view_users.php" class="nav-link" id="view-tab" type="button" role="tab" aria-controls="view" aria-selected="false">View Users</a>
                </li>
            </ul>
            
            <!-- Tab Content -->
            <div class="tab-content p-4" id="myTabContent">
                <div class="tab-pane fade show active" id="register" role="tabpanel" aria-labelledby="register-tab">
                    <form id="registrationForm" action="process.php" method="POST" enctype="multipart/form-data" novalidate>
                        <!-- Personal Information -->
                        <h5 class="mb-3">Personal Information</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="firstName" class="form-label">First Name *</label>
                                <input type="text" class="form-control" id="firstName" name="first_name" required>
                                <div class="invalid-feedback">Please enter your first name.</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="lastName" class="form-label">Last Name *</label>
                                <input type="text" class="form-control" id="lastName" name="last_name" required>
                                <div class="invalid-feedback">Please enter your last name.</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            <div class="invalid-feedback">Please enter a valid email address.</div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password *</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <div class="invalid-feedback">Please enter a password.</div>
                        </div>

                        <div class="mb-3">
                            <label for="confirmPassword" class="form-label">Confirm Password *</label>
                            <input type="password" class="form-control" id="confirmPassword" name="confirm_password" required>
                            <div class="invalid-feedback">Passwords do not match.</div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="birthDate" class="form-label">Birth Date *</label>
                                <input type="date" class="form-control" id="birthDate" name="birth_date" required>
                                <div class="invalid-feedback">Please enter your birth date.</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="birthTime" class="form-label">Birth Time *</label>
                                <input type="time" class="form-control" id="birthTime" name="birth_time" required>
                                <div class="invalid-feedback">Please enter your birth time.</div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="birthMonth" class="form-label">Birth Month *</label>
                                <select class="form-select" id="birthMonth" name="birth_month" required>
                                    <option value="" disabled selected>Select Month</option>
                                    <option value="January">January</option>
                                    <option value="February">February</option>
                                    <option value="March">March</option>
                                    <option value="April">April</option>
                                    <option value="May">May</option>
                                    <option value="June">June</option>
                                    <option value="July">July</option>
                                    <option value="August">August</option>
                                    <option value="September">September</option>
                                    <option value="October">October</option>
                                    <option value="November">November</option>
                                    <option value="December">December</option>
                                </select>
                                <div class="invalid-feedback">Please select your birth month.</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="birthWeek" class="form-label">Birth Week *</label>
                            <input type="number" class="form-control" id="birthWeek" name="birth_week" min="1" max="52" required>
                            <div class="invalid-feedback">Please enter a valid week number (1-52).</div>
                        </div>

                        <div class="mb-3">
                            <label for="website" class="form-label">Website</label>
                            <input type="url" class="form-control" id="website" name="website" placeholder="https://example.com">
                            <div class="invalid-feedback">Please enter a valid URL.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Gender *</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="gender" id="male" value="male" required>
                                <label class="form-check-label" for="male">Male</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="gender" id="female" value="female">
                                <label class="form-check-label" for="female">Female</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="gender" id="other" value="other">
                                <label class="form-check-label" for="other">Other</label>
                                <div class="invalid-feedback">Please select your gender.</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="color" class="form-label">Favorite Color *</label>
                            <input type="color" class="form-control form-control-color w-100" id="color" name="color" value="#563d7c" title="Choose your favorite color" required>
                            <div class="invalid-feedback">Please choose a color.</div>
                        </div>

                        <div class="mb-3">
                            <label for="salary" class="form-label">Expected Salary (per year) *</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="salary" name="salary" min="0" step="0.01" required>
                                <div class="invalid-feedback">Please enter a valid salary.</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="bio" class="form-label">Bio *</label>
                            <textarea class="form-control" id="bio" name="bio" rows="3" required></textarea>
                            <div class="invalid-feedback">Please tell us about yourself.</div>
                        </div>

                        <div class="mb-3">
                            <label for="profileImage" class="form-label">Profile Image</label>
                            <input class="form-control" type="file" id="profileImage" name="profile_image" accept="image/*">
                            <div class="form-text">Maximum file size: 2MB. Allowed formats: JPG, PNG, GIF</div>
                            <div class="invalid-feedback">Please upload a valid image file.</div>
                        </div>

                        <!-- Address Information -->
                        <h5 class="mt-4 mb-3">Address Information</h5>
                        <div class="mb-3">
                            <label for="address" class="form-label">Address *</label>
                            <textarea class="form-control" id="address" name="address" rows="2" required></textarea>
                            <div class="invalid-feedback">Please enter your address.</div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="city" class="form-label">City *</label>
                                <input type="text" class="form-control" id="city" name="city" required>
                                <div class="invalid-feedback">Please enter your city.</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="state" class="form-label">State/Province *</label>
                                <input type="text" class="form-control" id="state" name="state" required>
                                <div class="invalid-feedback">Please enter your state/province.</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="country" class="form-label">Country *</label>
                            <select class="form-select" id="country" name="country" required>
                                <option value="" disabled selected>Select Country</option>
                                <option value="United States">United States</option>
                                <option value="United Kingdom">United Kingdom</option>
                                <option value="Canada">Canada</option>
                                <option value="Australia">Australia</option>
                                <option value="India">India</option>
                                <option value="Other">Other</option>
                            </select>
                            <div class="invalid-feedback">Please select your country.</div>
                        </div>

                        <!-- Education Information -->
                        <h5 class="mt-4 mb-3">Education Information</h5>
                        <div class="mb-3">
                            <label for="qualification" class="form-label">Highest Qualification *</label>
                            <select class="form-select" id="qualification" name="qualification" required>
                                <option value="" disabled selected>Select Qualification</option>
                                <option value="High School">High School</option>
                                <option value="Associate Degree">Associate Degree</option>
                                <option value="Bachelor's Degree">Bachelor's Degree</option>
                                <option value="Master's Degree">Master's Degree</option>
                                <option value="Doctorate">Doctorate</option>
                                <option value="Other">Other</option>
                            </select>
                            <div class="invalid-feedback">Please select your highest qualification.</div>
                        </div>

                        <!-- Newsletter -->
                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" id="newsletter" name="newsletter" value="1">
                            <label class="form-check-label" for="newsletter">Subscribe to our newsletter</label>
                        </div>

                        <!-- Form Buttons -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="button" class="btn btn-secondary me-md-2" id="cancelBtn">Cancel</button>
                            <button type="reset" class="btn btn-warning me-md-2">Reset Form</button>
                            <button type="submit" class="btn btn-success" id="registerBtn">Register</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="successModalLabel">Success!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Registration successful! Thank you for registering.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <a href="view_users.php" class="btn btn-primary">View Users</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Error Modal -->
    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="errorModalLabel">Error!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="errorMessage">
                    <!-- Error message will be inserted here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>
