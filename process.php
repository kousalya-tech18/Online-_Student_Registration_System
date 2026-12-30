<?php
/**
 * process.php
 * Server-side PHP handler for the Online Student Registration Form.
 * - Accepts POST requests only
 * - Validates all 14 fields on the server
 * - Escapes output safely using htmlspecialchars() to prevent XSS
 * - Displays a formatted, printable Student Registration Summary
 */

// Redirect to index.php if accessed directly without POST submission
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

/**
 * Helper function to sanitize output safely for HTML display.
 */
function safe_output(string $value): string
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

/**
 * Helper function to fetch and trim POST field values.
 */
function get_post(string $key): string
{
    return isset($_POST[$key]) ? trim((string) $_POST[$key]) : '';
}

// Collect all 14 form inputs
$data = [
    'full_name'       => get_post('full_name'),
    'dob'             => get_post('dob'),
    'gender'          => get_post('gender'),
    'email'           => get_post('email'),
    'mobile'          => get_post('mobile'),
    'address'         => get_post('address'),
    'state'           => get_post('state'),
    'district'        => get_post('district'),
    'pin_code'        => get_post('pin_code'),
    'course'          => get_post('course'),
    'qualification'   => get_post('qualification'),
    'college_name'    => get_post('college_name'),
    'guardian_name'   => get_post('guardian_name'),
    'guardian_mobile' => get_post('guardian_mobile'),
];

// Server-side validation
$errors = [];

if ($data['full_name'] === '' || mb_strlen($data['full_name']) < 2) {
    $errors[] = 'Full Name is required and must be at least 2 characters.';
}

// Date of Birth validation (valid YYYY-MM-DD, not in future, age >= 15)
if ($data['dob'] === '') {
    $errors[] = 'Date of Birth is required.';
} else {
    $dobObj = DateTime::createFromFormat('Y-m-d', $data['dob']);
    $dobErrors = DateTime::getLastErrors();
    $hasDateError = ($dobObj === false) || (is_array($dobErrors) && ($dobErrors['warning_count'] > 0 || $dobErrors['error_count'] > 0));

    if ($hasDateError) {
        $errors[] = 'Please provide a valid Date of Birth.';
    } else {
        $today = new DateTime('today');
        if ($dobObj > $today) {
            $errors[] = 'Date of Birth cannot be in the future.';
        } else {
            $age = $dobObj->diff($today)->y;
            if ($age < 15 || $age > 100) {
                $errors[] = 'Student age must be between 15 and 100 years.';
            }
        }
    }
}

$allowedGenders = ['Male', 'Female', 'Other'];
if (!in_array($data['gender'], $allowedGenders, true)) {
    $errors[] = 'Please select a valid Gender.';
}

if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid Email Address.';
}

if (!preg_match('/^\d{10}$/', $data['mobile'])) {
    $errors[] = 'Mobile Number must be exactly 10 digits.';
}

if ($data['address'] === '' || mb_strlen($data['address']) < 5) {
    $errors[] = 'Residential Address is required (minimum 5 characters).';
}

if ($data['state'] === '') {
    $errors[] = 'State is required.';
}

if ($data['district'] === '') {
    $errors[] = 'District is required.';
}

if (!preg_match('/^\d{6}$/', $data['pin_code'])) {
    $errors[] = 'PIN Code must be exactly 6 digits.';
}

if ($data['course'] === '') {
    $errors[] = 'Please select the Course Applying For.';
}

if ($data['qualification'] === '') {
    $errors[] = 'Please select your Qualification.';
}

if ($data['college_name'] === '') {
    $errors[] = 'College / Institution Name is required.';
}

if ($data['guardian_name'] === '' || mb_strlen($data['guardian_name']) < 2) {
    $errors[] = 'Parent / Guardian Name is required.';
}

if (!preg_match('/^\d{10}$/', $data['guardian_mobile'])) {
    $errors[] = 'Parent / Guardian Mobile Number must be exactly 10 digits.';
}

// Generate an Application Reference ID and formatted timestamp if valid
$applicationId = 'CSE-' . date('Y') . '-' . strtoupper(substr(md5(uniqid((string) mt_rand(), true)), 0, 6));
$submittedAt = date('d M Y, h:i A');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Summary | Student Registration</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Top Navigation Bar (hidden when printing) -->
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
                <a href="index.php" class="nav-link">Registration Form</a>
                <a href="#" class="nav-link active">Application Summary</a>
            </nav>
        </div>
    </header>

    <main class="container main-content">

        <?php if (!empty($errors)): ?>
            <!-- Server-Side Validation Error Card -->
            <section class="result-card error-card" aria-label="Validation Errors">
                <div class="alert alert-error">
                    <h2>Submission Failed — Please Fix the Following Errors</h2>
                    <p>Your application could not be processed because some fields were missing or invalid:</p>
                    <ul class="error-list">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo safe_output($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="result-actions no-print">
                    <a href="index.php" class="btn btn-primary">Back to Registration Form</a>
                </div>
            </section>

        <?php else: ?>
            <!-- Success Banner (hidden when printing to keep printout formal) -->
            <div class="alert alert-success no-print" role="status">
                <div>
                    <h2>Application Submitted Successfully!</h2>
                    <p>
                        Your student registration details have been verified and recorded.
                        Please save or print this summary for your reference.
                    </p>
                </div>
            </div>

            <!-- Printable Application Summary Card -->
            <section class="result-card printable-area" aria-label="Student Registration Summary">

                <!-- Formal Print & Screen Header -->
                <div class="summary-header">
                    <div>
                        <span class="summary-badge">Official Application Summary</span>
                        <h2>Student Registration Record</h2>
                        <p class="summary-sub">B.E. Computer Science &amp; Engineering Admission Portal</p>
                    </div>
                    <div class="summary-meta">
                        <p><strong>Application ID:</strong> <?php echo safe_output($applicationId); ?></p>
                        <p><strong>Submitted On:</strong> <?php echo safe_output($submittedAt); ?></p>
                    </div>
                </div>

                <!-- 1. Personal Details Table -->
                <div class="summary-section">
                    <h3>Personal Information</h3>
                    <table class="summary-table">
                        <tbody>
                            <tr>
                                <th>Full Name</th>
                                <td><?php echo safe_output($data['full_name']); ?></td>
                                <th>Date of Birth</th>
                                <td><?php echo safe_output(date('d M Y', strtotime($data['dob']))); ?></td>
                            </tr>
                            <tr>
                                <th>Gender</th>
                                <td><?php echo safe_output($data['gender']); ?></td>
                                <th>Email Address</th>
                                <td><?php echo safe_output($data['email']); ?></td>
                            </tr>
                            <tr>
                                <th>Mobile Number</th>
                                <td colspan="3"><?php echo safe_output($data['mobile']); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- 2. Address Details Table -->
                <div class="summary-section">
                    <h3>Address &amp; Location</h3>
                    <table class="summary-table">
                        <tbody>
                            <tr>
                                <th>Residential Address</th>
                                <td colspan="3"><?php echo nl2br(safe_output($data['address'])); ?></td>
                            </tr>
                            <tr>
                                <th>District</th>
                                <td><?php echo safe_output($data['district']); ?></td>
                                <th>State</th>
                                <td><?php echo safe_output($data['state']); ?></td>
                            </tr>
                            <tr>
                                <th>PIN Code</th>
                                <td colspan="3"><?php echo safe_output($data['pin_code']); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- 3. Academic & Course Details Table -->
                <div class="summary-section">
                    <h3>Academic &amp; Course Details</h3>
                    <table class="summary-table">
                        <tbody>
                            <tr>
                                <th>Course Applying For</th>
                                <td><?php echo safe_output($data['course']); ?></td>
                                <th>Qualification</th>
                                <td><?php echo safe_output($data['qualification']); ?></td>
                            </tr>
                            <tr>
                                <th>College / Institution Name</th>
                                <td colspan="3"><?php echo safe_output($data['college_name']); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- 4. Parent / Guardian Details Table -->
                <div class="summary-section">
                    <h3>Parent / Guardian Information</h3>
                    <table class="summary-table">
                        <tbody>
                            <tr>
                                <th>Parent / Guardian Name</th>
                                <td><?php echo safe_output($data['guardian_name']); ?></td>
                                <th>Parent / Guardian Mobile</th>
                                <td><?php echo safe_output($data['guardian_mobile']); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Declaration for Printout -->
                <div class="print-declaration">
                    <p>
                        <strong>Declaration:</strong> I hereby declare that all the information furnished above is true,
                        complete, and accurate to the best of my knowledge.
                    </p>
                    <div class="signature-row">
                        <span>Date: <?php echo safe_output(date('d/m/Y')); ?></span>
                        <span>Applicant Signature</span>
                    </div>
                </div>

                <!-- Action Buttons (Hidden in Print View) -->
                <div class="result-actions no-print">
                    <a href="index.php" class="btn btn-secondary">Back to Form</a>
                    <button type="button" onclick="window.print()" class="btn btn-primary">Print Application</button>
                </div>

            </section>
        <?php endif; ?>

    </main>

    <!-- Footer (hidden when printing) -->
    <footer class="site-footer no-print">
        <div class="container footer-content">
            <p>&copy; <?php echo date('Y'); ?> Department of Computer Science &amp; Engineering — Online Student Registration System.</p>
            <p class="footer-note">Built with HTML5, CSS3, JavaScript, jQuery &amp; PHP.</p>
        </div>
    </footer>

</body>
</html>
