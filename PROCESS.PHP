<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Process</title>
  <link rel="stylesheet" href="STYL.CSS">
</head>
<body>
  <div class="response-box">
    <?php 
    if ($_SERVER["REQUEST_METHOD"] == "POST") { 
      $username = $_POST['username']; 
      $password = $_POST['user_password']; 

    
     
      echo "<h1>Registration Received</h1>"; 
      echo "<p>Thank you, " . htmlspecialchars($username) . "!</p>"; 
      // htmlspecialchars() prevents XSS attacks 
      // Never display passwords 
    } else { 
      echo "<p>Please submit the form correctly.</p>"; 
    } 
    ?>
  </div>
</body>
</html>