<?php
// Database connection include
include('includes/config.php');

// Initialize errors array
$errors = [];

// Form submission logic
if (isset($_POST['submit'])) {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $message = $_POST['message'];

    // --- Validation Checks ---
    // Name validation to disallow spaces
    if (empty($firstname)) {
        $errors[] = "First name is required.";
    } elseif (!preg_match("/^[a-zA-Z]{3,20}$/", $firstname)) {
        $errors[] = "First name must be 3-20 characters and contain only letters (no spaces).";
    }

    // Last name validation to disallow spaces
    if (empty($lastname)) {
        $errors[] = "Last name is required.";
    } elseif (!preg_match("/^[a-zA-Z]{3,20}$/", $lastname)) {
        $errors[] = "Last name must be 3-20 characters and contain only letters (no spaces).";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!preg_match('/^[a-z0-9\.]+@gmail\.com$/', $email)) {
        $errors[] = "Email must be a valid, all-lowercase @gmail.com address.";
    }

    if (empty($contact)) {
        $errors[] = "Phone number is required.";
    } elseif (!preg_match("/^[0-9]{10}$/", $contact)) {
        $errors[] = "Phone number must be exactly 10 digits with no spaces.";
    }

    if (empty($message)) {
        $errors[] = "Message is required.";
    }

    // --- Process form if no errors ---
    if (empty($errors)) {
        $stmt = mysqli_prepare($con, "INSERT INTO contact(firstname, lastname, email, contact, message) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssss", $firstname, $lastname, $email, $contact, $message);
        
        if (mysqli_stmt_execute($stmt)) {
            echo '<script>alert("Message sent successfully.")</script>';
            echo "<script type='text/javascript'> document.location = 'index.php'; </script>";
        } else {
            echo "<script>alert('Something went wrong. Please try again.');</script>";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f4f8;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            box-sizing: border-box;
            background-image: 
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%23cddce8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>'),
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%23cddce8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>'),
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%23cddce8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>'),
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%23cddce8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>'),
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%23cddce8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>'),
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%23cddce8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>');
            background-repeat: no-repeat;
            background-position: top 15% left 5%, top 50% left 8%, bottom 10% left 4%, top 25% right 6%, bottom 45% right 9%, bottom 15% right 5%;
            background-size: 80px, 60px, 70px, 80px, 60px, 70px;
        }
        .contact-container { display: flex; width: 900px; max-width: 90%; background: #fff; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); border-radius: 10px; overflow: hidden; }
        .form-image { flex: 1; background: url('images/contactus.png') no-repeat center center; background-size: cover; min-width: 350px; }
        .form-content { flex: 1.2; padding: 40px; background-color: #F8F9FA; }
        .form-content h2 { margin-top: 0; margin-bottom: 25px; font-size: 28px; color: #333; }
        .form-group { margin-bottom: 20px; position: relative; }
        .name-fields { display: flex; gap: 20px; }
        .name-fields .form-group { width: 100%; }
        label { display: block; margin-bottom: 8px; font-weight: 500; color: #555; font-size: 14px; }
        .required-star { color: #e74c3c; margin-left: 2px; }
        input[type="text"], input[type="email"], textarea { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-size: 14px; transition: border-color 0.3s; }
        input[type="text"]:focus, input[type="email"]:focus, textarea:focus { outline: none; border-color: #007BFF; }
        .field-label { font-size: 12px; color: #777; margin-top: 4px; }
        textarea { resize: vertical; min-height: 100px; }
        .button-group { display: flex; gap: 15px; margin-top: 10px; }
        .submit-btn, .home-btn { flex: 1; padding: 14px; color: white; border: none; border-radius: 6px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background-color 0.3s; text-align: center; }
        .submit-btn { background-color: #ff4d4d; }
        .submit-btn:hover { background-color: #e63939; }
        .home-btn { background-color: #6c757d; text-decoration: none; display: block; }
        .home-btn:hover { background-color: #5a6268; }
        .error-messages { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 15px; margin-bottom: 20px; border-radius: 6px; }
        .error-messages ul { padding-left: 20px; margin: 0; }
        
        /* DESIGN FIX: Removed fixed height from error message div */
        .js-error-message {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .contact-container { flex-direction: column; }
            .form-image { height: 250px; min-width: 100%; }
        }
    </style>
</head>
<body>

    <div class="contact-container">
        <div class="form-image"></div>

        <div class="form-content">
            <form id="contactForm" action="contact.php" method="POST" novalidate>
                <h2>Contact Us</h2>

                <?php if (!empty($errors)): ?>
                    <div class="error-messages">
                        <strong>Submission Failed:</strong>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="name-fields">
                    <div class="form-group">
                        <label for="firstname">Name<span class="required-star">*</span></label>
                        <input type="text" id="firstname" name="firstname" required value="<?php echo isset($_POST['firstname']) ? htmlspecialchars($_POST['firstname']) : ''; ?>">
                        <div class="field-label">First</div>
                        <div class="js-error-message" id="firstnameError"></div>
                    </div>
                    <div class="form-group">
                        <label for="lastname">&nbsp;</label>
                        <input type="text" id="lastname" name="lastname" required value="<?php echo isset($_POST['lastname']) ? htmlspecialchars($_POST['lastname']) : ''; ?>">
                        <div class="field-label">Last</div>
                        <div class="js-error-message" id="lastnameError"></div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email<span class="required-star">*</span></label>
                    <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    <div class="js-error-message" id="emailError"></div>
                </div>

                <div class="form-group">
                    <label for="contact">Contact<span class="required-star">*</span></label>
                    <input type="text" id="contact" name="contact" maxlength="10" required value="<?php echo isset($_POST['contact']) ? htmlspecialchars($_POST['contact']) : ''; ?>">
                    <div class="js-error-message" id="contactError"></div>
                </div>

                <div class="form-group">
                    <label for="message">Leave us a few words<span class="required-star">*</span></label>
                    <textarea id="message" name="message" rows="4" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                </div>

                <div class="button-group">
                    <input type="submit" value="SUBMIT" name="submit" class="submit-btn">
                    <a href="index.php" class="home-btn">Go to Home</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const contactForm = document.getElementById('contactForm');
        const firstnameInput = document.getElementById('firstname');
        const lastnameInput = document.getElementById('lastname');
        const emailInput = document.getElementById('email');
        const contactInput = document.getElementById('contact');

        const firstnameError = document.getElementById('firstnameError');
        const lastnameError = document.getElementById('lastnameError');
        const emailError = document.getElementById('emailError');
        const contactError = document.getElementById('contactError');

        contactForm.addEventListener('submit', function(event) {
            let isValid = true;
            
            // Clear previous errors
            firstnameError.textContent = '';
            lastnameError.textContent = '';
            emailError.textContent = '';
            contactError.textContent = '';

            // Validate First Name
            const firstnameValue = firstnameInput.value.trim();
            const namePattern = /^[a-zA-Z]{3,20}$/;
            if (firstnameValue === '') {
                firstnameError.textContent = 'First name is required.';
                isValid = false;
            } else if (!namePattern.test(firstnameValue)) {
                firstnameError.textContent = 'Must be 3-20 letters, no spaces.';
                isValid = false;
            }

            // Validate Last Name
            const lastnameValue = lastnameInput.value.trim();
            if (lastnameValue === '') {
                lastnameError.textContent = 'Last name is required.';
                isValid = false;
            } else if (!namePattern.test(lastnameValue)) {
                lastnameError.textContent = 'Must be 3-20 letters, no spaces.';
                isValid = false;
            }

            // Validate Email
            const emailValue = emailInput.value.trim();
            const emailPattern = /^[a-z0-9\.]+@gmail\.com$/;
            if (emailValue === '') {
                emailError.textContent = 'Email is required.';
                isValid = false;
            } else if (!emailPattern.test(emailValue)) {
                emailError.textContent = 'Must be a valid @gmail.com address.';
                isValid = false;
            }

            // Validate Contact Number
            const contactValue = contactInput.value.trim();
            const contactPattern = /^[0-9]{10}$/;
            if (contactValue === '') {
                contactError.textContent = 'Contact number is required.';
                isValid = false;
            } else if (!contactPattern.test(contactValue)) {
                contactError.textContent = 'Must be exactly 10 digits.';
                isValid = false;
            }

            if (!isValid) {
                event.preventDefault(); // Stop form submission if validation fails
            }
        });
    </script>
</body>
</html>