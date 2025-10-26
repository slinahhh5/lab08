<?php include 'header.inc'; ?>

<h2>Login Form</h2>

<?php
if (isset($_GET['error']) && $_GET['error'] == 1) {
    echo "<p style='color:red;'>Invalid username or password!</p>";
}
?>

<form action="process.php" method="POST">
    <label for="username">Username:</label>
    <input type="text" id="username" name="na5thapr" required><br><br>

    <label for="password">Password:</label>
    <input type="password" id="password" name="sws01187" required><br><br>

    <input type="hidden" name="token" value="Y1234567">

    <input type="submit" value="Login">
</form>

<?php include 'footer.inc'; ?>
