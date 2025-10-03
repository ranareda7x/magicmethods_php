<?php
require_once "UserForm.php";

$result = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = new UserForm();
    $user->name = $_POST["name"] ?? "";
    $user->age  = $_POST["age"] ?? "";

    $result .= "<p><b>ToString:</b> $user</p>";
    $result .= "<p><b>Invoke:</b> " . $user() . "</p>";
    $result .= "<p><b>Call:</b> " . $user->doSomething("test") . "</p>";
    $result .= "<p><b>CallStatic:</b> " . UserForm::doOther() . "</p>";

    $cloneUser = clone $user;
    $result .= "<p><b>Clone:</b> $cloneUser</p>";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Magic Methods Form</title>
</head>

<body>
    <h2>📝 User Form</h2>
    <form method="POST">
        <label>Name: </label>
        <input type="text" name="name"><br><br>

        <label>Age: </label>
        <input type="number" name="age"><br><br>

        <button type="submit">Submit</button>
    </form>

    <h3>Results:</h3>
    <?= $result ?>
</body>

</html>