<?php
session_start();
$session_id = session_id();

if(isset($_SESSION["username"])){
    header("location: login.php");
    exit();
}       
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome Page</title>
</head>
<body>
    <h2> Welcome Page</h2>
    <p>Hi <?php echo $_SESSION["username"]; ?></p>

    <a href="logout.php">Log out</a>
    
</body>
<script>
    let phpSessionid = "<?php echo $session_id; ?>";
    sessionStorage.setItem("PHP_SESSION_ID", phpSessionid);
    console.log("Session ID: " + phpSessionid);
</script>   
</html>