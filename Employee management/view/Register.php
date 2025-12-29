<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="loginstyle.css">
</head>
<body>
    <div class="Container">
        <div class="form-container">
            <div id="register">
                <?php
                session_start();
                // Display error messages if any
                if(isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
                    echo '<div class="error">';
                    foreach($_SESSION['errors'] as $error) {
                        echo "<p>$error</p>";
                    }
                    echo '</div>';
                    unset($_SESSION['errors']);
                }
                
                // Keep form data on error
                $formData = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : [];
                unset($_SESSION['form_data']);
                ?>
                <form action="../controller/register_controller.php" method="post">
                    <fieldset>
                        <legend>Personal information</legend>
                        <label for="fullName">Full name:</label>
                        <input type="text" id="fullName" name="fullName" value="<?= isset($formData['fullName']) ? htmlspecialchars($formData['fullName']) : '' ?>" required>
                        
                        <label for="address">Address:</label>
                        <input type="text" id="address" name="address" value="<?= isset($formData['address']) ? htmlspecialchars($formData['address']) : '' ?>" required>
                        
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" value="<?= isset($formData['email']) ? htmlspecialchars($formData['email']) : '' ?>" required>
                        
                        <label for="phone">Phone number:</label>
                        <input type="tel" id="phone" name="phone" value="<?= isset($formData['phone']) ? htmlspecialchars($formData['phone']) : '' ?>" required>
                        
                        <label for="designation">Designation:</label>
                        <input type="text" id="designation" name="designation" value="<?= isset($formData['designation']) ? htmlspecialchars($formData['designation']) : '' ?>" required>
                    </fieldset>
                    
                    <fieldset>
                        <legend>Account information</legend>
                        <label for="username">Username:</label>
                        <input type="text" id="username" name="username" value="<?= isset($formData['username']) ? htmlspecialchars($formData['username']) : '' ?>" required>
                        
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password" required>
                        
                        <label for="confirmPassword">Confirm password:</label>
                        <input type="password" id="confirmPassword" name="confirmPassword" required>
                    </fieldset>
                    
                    <input type="submit" value="Register">
                </form>
            </div>
            <p>Already have an account? <a href="Login.php">login now</a></p>
        </div>
    </div>
</body>
</html>