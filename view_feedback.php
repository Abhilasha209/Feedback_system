<?php
include 'db_connect.php';

$result = mysqli_query($conn, "SELECT * FROM feedbacks ORDER BY submitted_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Feedback (Admin)</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #6A82FB, #FC5C7D);
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      min-height: 100vh;
      margin: 0;
      color: #333;
    }

    .container {
      background: #fff;
      padding: 30px 40px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
      width: 90%;
      max-width: 900px;
      text-align: center;
      overflow-x: auto;
    }

    h2 {
      color: #333;
      margin-bottom: 25px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      border: none;
      padding: 12px 15px;
      text-align: left;
    }

    th {
      background-color: #6A82FB;
      color: white;
      text-transform: uppercase;
      letter-spacing: 1px;
      font-size: 14px;
    }

    tr:nth-child(even) {
      background-color: #f8f8f8;
    }

    tr:hover {
      background-color: #eaf0ff;
      transition: 0.3s;
    }

    td {
      font-size: 15px;
    }

    .back-btn {
      display: inline-block;
      background: #6A82FB;
      color: white;
      padding: 10px 20px;
      border-radius: 30px;
      text-decoration: none;
      margin-top: 20px;
      transition: 0.3s;
    }

    .back-btn:hover {
      background: #FC5C7D;
      transform: scale(1.05);
    }

    @media (max-width: 600px) {
      th, td {
        font-size: 13px;
        padding: 10px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>📋 All Submitted Feedback</h2>

    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Message</th>
        <th>Date</th>
      </tr>

      <?php
      if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>
                      <td>{$row['id']}</td>
                      <td>{$row['name']}</td>
                      <td>{$row['email']}</td>
                      <td>{$row['message']}</td>
                      <td>{$row['submitted_at']}</td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='5'>No feedback available yet.</td></tr>";
      }

      mysqli_close($conn);
      ?>
    </table>

    <a href="index.html" class="back-btn">← Back to Home</a>
  </div>
</body>
</html>
