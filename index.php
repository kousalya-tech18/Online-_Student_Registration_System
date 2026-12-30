<?php
/**
 * index.php
 * Main Online Student Application / Registration Form Page.
 * Uses HTML5 semantic elements, external CSS, jQuery, and submits via POST to process.php.
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Student Registration | B.E. CSE Assignment</title>
    <!-- Google Fonts for clean, modern typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- External Stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Top Navigation Bar -->
    <header class="site-header no-print">
        <div class="container header-content">
            <div class="brand">
                <span class="brand-badge">CSE</span>
                <div>
                    <h1 class="brand-title">Student Admission Portal</h1>
                    <p class="brand-subtitle">5th Semester B.E. Computer Science &amp; Engineering</p>
                </div>
            </div>
            <nav class="main-nav" aria-label="Primary Navigation">
                <a href="index.php" class="nav-link active">Registration Form</a>
                <a href="#instructions" class="nav-link">Instructions</a>
            </nav>
        </div>
    </header>

    <!-- Hero / Welcome Banner -->
    <section class="hero-section no-print">
        <div class="container">
            <div class="hero-card">
                <span class="hero-tag">Academic Year 2026–2027</span>
                <h2>Online Student Application &amp; Registration</h2>
                <p>
                    Complete the application form below with accurate personal, contact, academic, and
                    parent/guardian details. All fields marked with <span class="required-star">*</span> are mandatory.
                </p>
            </div>
        </div>
    </section>

    <!-- Main Content Area -->
    <main class="container main-content">

        <!-- Brief Instructions Card -->
        <section id="instructions" class="info-banner no-print" aria-label="Form Instructions">
            <h3>Before You Submit</h3>
            <ul>
                <li>Enter your full name as per your official academic records.</li>
                <li>Provide a valid 10-digit mobile number and active email address.</li>
                <li>Verify your 6-digit PIN code and parent/guardian contact details before clicking <strong>Submit Application</strong>.</li>
            </ul>
        </section>

        <!-- Registration Form Card -->
        <section class="form-card" aria-labelledby="form-heading">
            <div class="form-card-header">
                <h2 id="form-heading">Student Registration Form</h2>
                <p>Fill out all sections carefully. Client-side and server-side validations are enabled.</p>
            </div>

            <!-- Form submits via POST to process.php -->
            <form id="registrationForm" action="process.php" method="POST" novalidate>

                <!-- Section 1: Personal Details -->
                <fieldset class="form-section">
                    <legend class="section-title">1. Personal Details</legend>
                    <div class="form-grid">

                        <!-- 1. Full Name -->
                        <div class="form-group">
                            <label for="full_name">Full Name <span class="required-star">*</span></label>
                            <input
                                type="text"
                                id="full_name"
                                name="full_name"
                                placeholder="e.g., Aarav Sharma"
                                maxlength="100"
                                required
                            >
                            <span class="error-message" id="error_full_name"></span>
                        </div>

                        <!-- 2. Date of Birth -->
                        <div class="form-group">
                            <label for="dob">Date of Birth <span class="required-star">*</span></label>
                            <input
                                type="date"
                                id="dob"
                                name="dob"
                                required
                            >
                            <span class="error-message" id="error_dob"></span>
                        </div>

                        <!-- 3. Gender -->
                        <div class="form-group">
                            <label for="gender">Gender <span class="required-star">*</span></label>
                            <select id="gender" name="gender" required>
                                <option value="">-- Select Gender --</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                            <span class="error-message" id="error_gender"></span>
                        </div>

                        <!-- 4. Email Address -->
                        <div class="form-group">
                            <label for="email">Email Address <span class="required-star">*</span></label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="e.g., aarav.sharma@example.com"
                                maxlength="120"
                                required
                            >
                            <span class="error-message" id="error_email"></span>
                        </div>

                        <!-- 5. Mobile Number -->
                        <div class="form-group">
                            <label for="mobile">Mobile Number <span class="required-star">*</span></label>
                            <input
                                type="tel"
                                id="mobile"
                                name="mobile"
                                placeholder="10-digit mobile number"
                                maxlength="10"
                                required
                            >
                            <span class="error-message" id="error_mobile"></span>
                        </div>

                    </div>
                </fieldset>

                <!-- Section 2: Address & Location Details -->
                <fieldset class="form-section">
                    <legend class="section-title">2. Address Details</legend>
                    <div class="form-grid">

                        <!-- 6. Address (Full Width) -->
                        <div class="form-group full-width">
                            <label for="address">Residential Address <span class="required-star">*</span></label>
                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                placeholder="House No., Street, Locality / Area"
                                maxlength="250"
                                required
                            ></textarea>
                            <span class="error-message" id="error_address"></span>
                        </div>

                        <!-- 7. State -->
                        <div class="form-group">
                            <label for="state">State <span class="required-star">*</span></label>
                            <input
                                type="text"
                                id="state"
                                name="state"
                                placeholder="e.g., Karnataka"
                                maxlength="60"
                                required
                            >
                            <span class="error-message" id="error_state"></span>
                        </div>

                        <!-- 8. District -->
                        <div class="form-group">
                            <label for="district">District <span class="required-star">*</span></label>
                            <input
                                type="text"
                                id="district"
                                name="district"
                                placeholder="e.g., Bengaluru Urban"
                                maxlength="60"
                                required
                            >
                            <span class="error-message" id="error_district"></span>
                        </div>

                        <!-- 9. PIN Code -->
                        <div class="form-group">
                            <label for="pin_code">PIN Code <span class="required-star">*</span></label>
                            <input
                                type="text"
                                id="pin_code"
                                name="pin_code"
                                placeholder="6-digit PIN code"
                                maxlength="6"
                                required
                            >
                            <span class="error-message" id="error_pin_code"></span>
                        </div>

                    </div>
                </fieldset>

                <!-- Section 3: Academic & Course Details -->
                <fieldset class="form-section">
                    <legend class="section-title">3. Academic &amp; Course Details</legend>
                    <div class="form-grid">

                        <!-- 10. Course Applying For -->
                        <div class="form-group">
                            <label for="course">Course Applying For <span class="required-star">*</span></label>
                            <select id="course" name="course" required>
                                <option value="">-- Select Course --</option>
                                <option value="B.E. Computer Science & Engineering">B.E. Computer Science &amp; Engineering</option>
                                <option value="B.E. Information Science & Engineering">B.E. Information Science &amp; Engineering</option>
                                <option value="B.E. Artificial Intelligence & Machine Learning">B.E. Artificial Intelligence &amp; Machine Learning</option>
                                <option value="B.E. Electronics & Communication Engineering">B.E. Electronics &amp; Communication Engineering</option>
                                <option value="B.E. Mechanical Engineering">B.E. Mechanical Engineering</option>
                                <option value="B.E. Civil Engineering">B.E. Civil Engineering</option>
                            </select>
                            <span class="error-message" id="error_course"></span>
                        </div>

                        <!-- 11. Qualification -->
                        <div class="form-group">
                            <label for="qualification">Highest / Current Qualification <span class="required-star">*</span></label>
                            <select id="qualification" name="qualification" required>
                                <option value="">-- Select Qualification --</option>
                                <option value="12th / PUC (Science)">12th / PUC (Science)</option>
                                <option value="Diploma in Engineering">Diploma in Engineering</option>
                                <option value="B.E. / B.Tech (Ongoing)">B.E. / B.Tech (Ongoing)</option>
                                <option value="B.Sc. / BCA">B.Sc. / BCA</option>
                            </select>
                            <span class="error-message" id="error_qualification"></span>
                        </div>

                        <!-- 12. College / Institution Name -->
                        <div class="form-group full-width">
                            <label for="college_name">College / Institution Name <span class="required-star">*</span></label>
                            <input
                                type="text"
                                id="college_name"
                                name="college_name"
                                placeholder="e.g., National Institute of Engineering"
                                maxlength="150"
                                required
                            >
                            <span class="error-message" id="error_college_name"></span>
                        </div>

                    </div>
                </fieldset>

                <!-- Section 4: Parent / Guardian Details -->
                <fieldset class="form-section">
                    <legend class="section-title">4. Parent / Guardian Details</legend>
                    <div class="form-grid">

                        <!-- 13. Parent / Guardian Name -->
                        <div class="form-group">
                            <label for="guardian_name">Parent / Guardian Name <span class="required-star">*</span></label>
                            <input
                                type="text"
                                id="guardian_name"
                                name="guardian_name"
                                placeholder="e.g., Rajesh Sharma"
                                maxlength="100"
                                required
                            >
                            <span class="error-message" id="error_guardian_name"></span>
                        </div>

                        <!-- 14. Parent / Guardian Mobile Number -->
                        <div class="form-group">
                            <label for="guardian_mobile">Parent / Guardian Mobile Number <span class="required-star">*</span></label>
                            <input
                                type="tel"
                                id="guardian_mobile"
                                name="guardian_mobile"
                                placeholder="10-digit mobile number"
                                maxlength="10"
                                required
                            >
                            <span class="error-message" id="error_guardian_mobile"></span>
                        </div>

                    </div>
                </fieldset>

                <!-- Form Action Buttons -->
                <div class="form-actions">
                    <button type="reset" id="resetBtn" class="btn btn-secondary">Reset Form</button>
                    <button type="submit" id="submitBtn" class="btn btn-primary">Submit Application</button>
                </div>

            </form>
        </section>

    </main>

    <!-- Footer -->
    <footer class="site-footer no-print">
        <div class="container footer-content">
            <p>&copy; <?php echo date('Y'); ?> Department of Computer Science &amp; Engineering — Online Student Registration System.</p>
            <p class="footer-note">Built with HTML5, CSS3, JavaScript, jQuery &amp; PHP.</p>
        </div>
    </footer>

    <!-- jQuery CDN (required for jQuery validation) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
            crossorigin="anonymous"></script>
    <!-- Custom JavaScript / jQuery Validation -->
    <script src="js/script.js"></script>
</body>
</html>
