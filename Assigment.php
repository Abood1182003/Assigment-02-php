<?php
session_start();

$hash = "";
$result = "";

if (isset($_POST["hash"])) {
    $password = $_POST["password"];
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $_SESSION["hash"] = $hash;
}

if (isset($_POST["verify"])) {
    $password = $_POST["password"];
    if (isset($_SESSION["hash"])) {
        if (password_verify($password, $_SESSION["hash"])) {
            $result = "match";
        } else {
            $result = "no match";
        }
        $hash = $_SESSION["hash"];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Password Hashing</title>
</head>
<body>

<form method="post">
    <input type="password" name="password" required>
    <br><br>
    <input type="submit" name="hash" value="Hash">
    <input type="submit" name="verify" value="Verify">
</form>

<br>

<?php if ($hash != "") { ?>
    <strong>Hash:</strong><br>
    <?php echo $hash; ?>
    <br><br>
<?php } ?>

<?php if ($result != "") { ?>
    <strong>Result:</strong><br>
    <?php echo $result; ?>
<?php } ?>

</body>
</html>
