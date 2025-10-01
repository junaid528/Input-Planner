<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "ustrip"; // Your database name

// Establish database connection
$con = mysqli_connect($server, $username, $password, $database);
if (!$con) {
    die("Connection to this database failed due to: " . mysqli_connect_error());
}
//echo "Successfully connected to DB";

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $age = isset($_POST['age']) ? (int)$_POST['age'] : 0;
    $gender = isset($_POST['gender']) ? trim($_POST['gender']) : '';
    $department = isset($_POST['department']) ? trim($_POST['department']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $information = isset($_POST['information']) ? trim($_POST['information']) : '';

    // Basic validation to prevent empty submissions
    if (empty($name) || empty($age) || empty($gender) || empty($department) || empty($email) || empty($phone)) {
        echo "<p class='error-message'>Error: All fields except 'Additional Information' are required.</p>";
    } else {
        // Use prepared statements to prevent SQL injection
        $stmt = $con->prepare("INSERT INTO `ustripdetails` (`name`, `age`, `gender`, `department`, `email`, `phone`, `information`) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt === false) {
            echo "<p class='error-message'>Error preparing statement: " . $con->error . "</p>";
        } else {
            $stmt->bind_param("sisssss", $name, $age, $gender, $department, $email, $phone, $information);
            if ($stmt->execute()) {
                echo "<p class='success-message' id='success-message'>Successfully inserted! Thanks for submitting your details, we heartily welcome you to the journey!</p>";
            } else {
                echo "<p class='error-message'>Error: " . $stmt->error . "</p>";
            }
            $stmt->close();
        }
    }
}

// Close the database connection
$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome to Travel Form</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <img class="bg" src="bg.jpg" alt="MIT Mysore">
  <div class="container">
    <h1>Welcome to MIT Mysore US Travel Form</h1>
    <p>Enter your Details to confirm your participation</p>
    
    <form action="index.php" method="post">
      <input type="text" name="name" id="name" placeholder="Enter your name" required>
      <input type="number" name="age" id="age" placeholder="Enter your age" required>
      <select name="gender" id="gender">
        <option value="" disabled selected>Select your Gender</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
        <option value="others">Others</option>
      </select>
      
<select name="department" id="department">
        <option value="" disabled selected>Select your Department</option>
        <option value="computer_science">Computer Science and Engineering</option>
        <option value="information_science">Information Science and Engineering</option>
        <option value="cse_data_science">CSE(Data Science)</option>
        <option value="cse_ai">CSE(AI)</option>
        <option value="cse_business_system">CSE (Business System)</option>
        <option value="electronics_communication">Electronics and Communication</option>
        <option value="civil_engineering">Civil Engineering</option>
        <option value="mechanical_engineering">Mechanical Engineering</option>
      </select>
      <input type="email" name="email" id="email" placeholder="Enter your E-mail" required>
      <input type="tel" name="phone" id="phone" placeholder="Enter your Phone no" required>
      <textarea name="information" id="information" cols="30" rows="8" placeholder="Drop your plans on trip here"></textarea>
      <button type="submit" class="btn">Submit</button>
    </form>
  </div>
  <script src="index.js"></script>
</body>
</html>