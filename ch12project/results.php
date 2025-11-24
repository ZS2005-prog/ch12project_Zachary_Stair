<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Results</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <?php 
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $email = trim($_POST['email'] ?? '');
        $sanitized_email = filter_var($email, FILTER_SANITIZE_EMAIL);

    $servername = "localhost"; 
    $username = "root";
    $password = "mysql";
    $dbname = "taus_data";

    $conn = mysqli_connect($servername, $username, $password, $dbname);

    if (!$conn) {
        die("connection has failed:" . mysqli_connect_error());
    }

    $sql = "SELECT full_name, email FROM tbl_student WHERE email = ?"; 

    $stmt = mysqli_prepare($conn, $sql); 
    mysqli_stmt_bind_param($stmt, "s", $sanitized_email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt); 

    echo '<div class="message">';

    if ($row = mysqli_fetch_assoc($result)) {
        echo "Student has been found: **" . htmlspecialchars($row['full_name']) . "** - **" . htmlspecialchars($row['email']) . "**";
    } else {
        echo "**Message:** The Email address that you have inputted was not found.";
    }
    echo '</div>';

    mysqli_close($conn); 

} else {
    echo '<div class="message">Invalid request method.</div>';
}
    ?>
    <a href="index.php">Return to Homepage</a>
</body>
</html>