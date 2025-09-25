<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data safely
    $fullname = htmlspecialchars($_POST["fullname"]);
    $email = htmlspecialchars($_POST["email"]);
    $password = htmlspecialchars($_POST["password"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $dob = htmlspecialchars($_POST["dob"]);
    $terms = isset($_POST["terms"]) ? "Yes" : "No";
} else {
    // If accessed directly, redirect back to form
    header("Location: register.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Registration Submitted</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: rgb(208, 219, 240);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .submitted {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 3px 3px gray;
    }
    h2 {
      color: rgb(76, 111, 175);
    }
  </style>
</head>

<body>
  <div class="submitted">
    <h2>Submitted Data</h2>
    <p><strong>Full Name:</strong> <?= $fullname ?></p>
    <p><strong>Email:</strong> <?= $email ?></p>
    <p><strong>Password:</strong> <?= $password ?></p>
    <p><strong>Phone:</strong> <?= $phone ?></p>
    <p><strong>Date of Birth:</strong> <?= $dob ?></p>
    <p><strong>Terms Accepted:</strong> <?= $terms ?></p>
    <br>
    <a href="register.html">⬅ Back to Registration</a>
  </div>
</body>

</html>
