# Online Student Application / Registration Web Application

A clean, responsive, and beginner-friendly **Online Student Registration Portal** built for the **5th Semester B.E. Computer Science and Engineering** programming assignment using **HTML5, CSS3, JavaScript, jQuery, and PHP**.

---

## Features

- **Responsive Design**: Works smoothly on laptops, tablets, and mobile phones.
- **14 Mandatory Registration Fields**:
  1. Full Name
  2. Date of Birth
  3. Gender
  4. Email Address
  5. Mobile Number
  6. Residential Address
  7. State
  8. District
  9. PIN Code
  10. Course Applying For
  11. Qualification
  12. College / Institution Name
  13. Parent / Guardian Name
  14. Parent / Guardian Mobile Number
- **Client-Side Validation (JavaScript + jQuery)**:
  - Required field checks, email format, 10-digit mobile numbers, 6-digit PIN code, valid DOB (age 15–100, not in the future).
  - Real-time inline error messages and automatic focus on the first invalid field.
  - Reset button clears all inputs and validation messages.
- **Server-Side PHP Processing (`process.php`)**:
  - Receives form data via `POST`.
  - Re-validates all inputs on the server.
  - Escapes all output using `htmlspecialchars()` to prevent XSS attacks.
  - Generates an Application Reference ID and displays a structured Student Registration Summary.
- **Print-Ready Output**:
  - Dedicated `@media print` stylesheet hides navigation, footer, and buttons so the printed application looks like an official document.

---

## Project Structure

```text
Web_2/
├── index.php        # Main registration form page (HTML5 + PHP)
├── process.php      # Server-side PHP validation & summary output
├── css/
│   └── style.css    # External stylesheet (responsive + print styles)
├── js/
│   └── script.js    # jQuery client-side form validation
├── Dockerfile       # Ready for container-based PHP cloud hosting (Render/Railway)
└── README.md        # Setup, testing, and cloud hosting instructions
```

---

## How to Run Locally

Because this project uses **PHP**, you must run it through a local PHP server (not by double-clicking `index.php` in File Explorer).

### Option 1: Using XAMPP (Recommended for Beginners)
1. Download and install [XAMPP](https://www.apachefriends.org/).
2. Copy the `Web_2` folder into `C:\xampp\htdocs\`.
3. Open **XAMPP Control Panel** and click **Start** next to **Apache**.
4. Open your browser and go to:
   `http://localhost/Web_2/index.php`

### Option 2: Using PHP Built-in Server (Command Line)
If you have PHP installed on your system:
1. Open a terminal inside the `Web_2` folder.
2. Run:
   ```bash
   php -S localhost:8000
   ```
3. Open your browser and go to:
   `http://localhost:8000/index.php`

---

## How to Host Online (PHP-Supported Cloud Platforms)

> **Note:** GitHub Pages only hosts static HTML/CSS/JS files and **cannot** run PHP. Use one of the PHP-supported platforms below.

### Method A: Free Traditional PHP Hosting (InfinityFree) — Easiest
1. Create a free account at [InfinityFree](https://www.infinityfree.com/).
2. Create a new hosting account (choose a free subdomain like `yourname.infinityfreeapp.com`).
3. Open **File Manager** (or use FileZilla FTP) and go to the `htdocs/` folder.
4. Upload all project files (`index.php`, `process.php`, `css/style.css`, `js/script.js`) into `htdocs/`.
5. Visit your subdomain URL in the browser — your PHP application is live!

### Method B: Cloud Deployment with Render (Using the included `Dockerfile`)
1. Push this project folder to a GitHub repository.
2. Sign in to [Render](https://render.com/) and click **New +** → **Web Service**.
3. Connect your GitHub repository.
4. Render will automatically detect the `Dockerfile` (`php:8.2-apache`), build the container, and give you a live HTTPS URL.

---

## Testing Checklist

- [ ] **Empty form submission**: Click **Submit Application** with empty fields → inline error messages appear under all required fields and submission is blocked.
- [ ] **Invalid email & mobile**: Enter `abc@xyz` for email or `12345` for mobile/PIN → specific validation errors appear.
- [ ] **Reset functionality**: Click **Reset Form** → all fields and error messages clear.
- [ ] **Valid submission**: Fill all 14 fields with valid data and click **Submit Application** → redirects to `process.php` with a success banner and formatted summary table.
- [ ] **Print functionality**: Click **Print Application** → print preview shows only the clean application summary without navigation or buttons.
- [ ] **Mobile responsiveness**: Resize browser or open DevTools mobile view → layout stacks cleanly into a single column.
