<?php
include 'db_connect.php';

// Sanitize user input to prevent SQL Injection
$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$message = mysqli_real_escape_string($conn, $_POST['message']);

// Insert feedback into the database
$sql = "INSERT INTO feedbacks (name, email, message) VALUES ('$name', '$email', '$message')";

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Feedback Submitted</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #6A82FB, #FC5C7D);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .message-box {
      background: #fff;
      border-radius: 15px;
      padding: 40px 60px;
      text-align: center;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
      animation: fadeIn 1s ease-in-out;
    }

    h3 {
      color: #333;
      font-size: 24px;
      margin-bottom: 20px;
    }

    .back-btn {
      display: inline-block;
      background: #6A82FB;
      color: white;
      padding: 12px 25px;
      border-radius: 30px;
      text-decoration: none;
      transition: 0.3s;
      font-weight: 500;
    }

    .back-btn:hover {
      background: #FC5C7D;
      transform: scale(1.05);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="message-box">
    <?php
    if (mysqli_query($conn, $sql)) {
        echo "<h3>🎉 Thank you for your feedback, $name!</h3>";
        echo "<a href='index.html' class='back-btn'>Go Back to Home</a>";
    } else {
        echo "<h3>⚠️ Oops! Something went wrong.</h3>";
        echo "<p>Error: " . mysqli_error($conn) . "</p>";
        echo "<a href='feedback.html' class='back-btn'>Try Again</a>";
    }

    mysqli_close($conn);
    ?>
  </div>
</body>
</html>
