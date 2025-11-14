<?php
session_start();
require_once 'settings.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

$conn = mysqli_connect($host, $user, $pwd, $sql_db);
$query = "SELECT * FROM user WHERE username = '$username'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$email = $row['email'];
mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
</head>
<body>
<h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>

<p><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></p>
<p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>

<hr>
<h3>Edit Profile</h3>
<form action="update_profile.php" method="post">
    <label>New Email:</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
    <input type="submit" value="Update">
</form>

<br>
</body>
</html>
