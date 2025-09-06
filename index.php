<?php
$success = false;
$name = $age = $gender = $ph = $email = $dest = $date = $desc = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['Name'])) {
    // DB connection
    $server = "localhost";
    $username = "root";
    $password = "";
    $con = mysqli_connect($server, $username, $password);

    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Collect values
    $name   = $_POST['Name'];
    $age    = $_POST['Age'];
    $gender = $_POST['Gender'];
    $ph     = $_POST['Ph'];
    $email  = $_POST['email'];
    $dest   = $_POST['dest'];
    $date   = $_POST['date'];
    $desc   = $_POST['desc'];

    // Insert query
    $sql = "INSERT INTO `travel`.`trip` 
            (`Name`, `Age`, `Gender`, `Ph`, `email`, `dest`, `date`, `desc`, `dt`) 
            VALUES ('$name', '$age', '$gender', '$ph', '$email', '$dest', '$date', '$desc', current_timestamp())";

    if ($con->query($sql) === true) {
        $success = true;
    }
    $con->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Submission Result</title>
  <link href="https://fonts.googleapis.com/css?family=Roboto|Sriracha&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body class="thankyou-body">
  <div class="thankyou-container">
    <?php if ($success): ?>
      <h1>Thank You, <?php echo htmlspecialchars($name); ?>!</h1>
      <p>Your trip details have been submitted successfully.</p>

      <div class="summary">
        <h3> Trip Summary</h3>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
        <p><strong>Age:</strong> <?php echo htmlspecialchars($age); ?></p>
        <p><strong>Gender:</strong> <?php echo htmlspecialchars($gender); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($ph); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
        <p><strong>Destination:</strong> <?php echo htmlspecialchars($dest); ?></p>
        <p><strong>Date:</strong> <?php echo htmlspecialchars($date); ?></p>
        <p><strong>Notes:</strong> <?php echo nl2br(htmlspecialchars($desc)); ?></p>
      </div>
    <?php else: ?>
      <h1>Oops!</h1>
      <p>Something went wrong. Please try again.</p>
    <?php endif; ?>

    <form action="form.html">
      <button class="btn">⬅ Go Back</button>
    </form>
  </div>
</body>
</html>
