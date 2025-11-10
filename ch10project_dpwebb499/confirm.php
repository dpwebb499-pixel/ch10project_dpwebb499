<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dynamic Form Confirmation</title>
  <link rel="stylesheet" href="styles/main.css">
</head>
<body>
  <h1>Dynamic Form Confirmation</h1>
  <p>Your Name</p>
  <p><?php echo date("F j, Y"); ?></p>

  <?php
  // Check if the form was submitted
  if ($_SERVER["REQUEST_METHOD"] == "POST") {

      // Step 1: Get the data
      $name = trim($_POST['name']);
      $email = trim($_POST['email']);
      $message = trim($_POST['message']);

      // Step 2: Sanitize email
      $email = filter_var($email, FILTER_SANITIZE_EMAIL);

      // Step 3: Validate fields
      if (empty($name) || empty($email) || empty($message)) {
          $status = "<div class='error'>Please fill out all fields.</div>";
      } else {
          $status = "<div class='success'>Form submitted successfully!</div>";
      }

      // Step 4: Display result
      echo $status;

      // Step 5: Display input values if successful
      if (!empty($name) && !empty($email) && !empty($message)) {
          echo "<p><strong>Name:</strong> $name</p>";
          echo "<p><strong>Email:</strong> $email</p>";
          echo "<p><strong>Message:</strong> $message</p>";
      }
  } else {
      echo "<div class='error'>Form not submitted correctly.</div>";
  }
  ?>
</body>
</html>
