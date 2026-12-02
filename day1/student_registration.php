<?php
// student_registration.php - Student Registration Form

$errors = [];
$successMessage = "";

// Variables to keep inputs sticky
$fullName = "";
$email = "";
$selectedCourse = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Collect and trim user input
    $fullName = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $selectedCourse = $_POST["course"] ?? "";

    // 2. Validate
    if (empty($fullName)) {
        $errors[] = "Please enter your full name.";
    } elseif (strlen($fullName) < 3) {
        $errors[] = "Full name must be at least 3 characters long.";
    }

    if (empty($email)) {
        $errors[] = "Email address is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please provide a valid email address (e.g. name@example.com).";
    }

    if (empty($selectedCourse)) {
        $errors[] = "Please select a course to register.";
    }

    // 3. If no errors, process!
    if (empty($errors)) {
        $successMessage = "Congratulations, " . htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') . "! You have successfully registered for " . htmlspecialchars($selectedCourse, ENT_QUOTES, 'UTF-8') . ".";
        // Reset fields
        $fullName = $email = $selectedCourse = "";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Course Registration</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="form-box">
    <h2>Student Course Registration</h2>

    <!-- Display Success Message -->
    <?php if ($successMessage): ?>
      <div class="alert-ok"><?= $successMessage ?></div>
    <?php endif; ?>

    <!-- Display Validation Errors -->
    <?php if (!empty($errors)): ?>
      <div class="alert-err">
        <ul style="margin: 0; padding-left: 20px;">
          <?php foreach ($errors as $err): ?>
            <li><?= $err ?></li>
            <!-- <li><//?php echo $err ?></li> -->
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="student_registration.php" method="POST" novalidate>
      <div class="form-group">
        <label>Full Legal Name</label>
        <!-- value="" makes the input sticky! -->
        <input type="text" name="full_name" value="<?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>" placeholder="e.g. Alex Mercer">
      </div>

      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" placeholder="alex@example.com">
      </div>

      <div class="form-group">
        <label>Select Track / Course</label>
        <select name="course">
          <option value="">-- Choose a Course --</option>
          <option value="Web Development" <?= $selectedCourse === 'Web Development' ? 'selected' : '' ?>>Web Development (PHP & React)</option>
          <option value="Data Analytics" <?= $selectedCourse === 'Data Analytics' ? 'selected' : '' ?>>Data Analytics & Python</option>
          <option value="UI/UX Design" <?= $selectedCourse === 'UI/UX Design' ? 'selected' : '' ?>>UI/UX Product Design</option>
        </select>
      </div>

      <button type="submit" class="btn">Register Student &rarr;</button>
    </form>
  </div>
</body>
</html>