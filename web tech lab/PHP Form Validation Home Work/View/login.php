<?php
include "../Controller/validation.php"
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login Page</title>
</head>
<body>
    <h1>PHP Form Validation</h1>
    <form method="post" action="" onsubmit="return collect_data()">
        <p style="color:red">* required field</p>
        <table>
            <tr>
                <td><label for="name">Name: </label></td>
                <td><input type="text" name="name" id="name"> <span style="color:red">*</span>
                <?php echo $name ?>
            </td>
            </tr>
            <tr>
                <td><label for="email">Email: </label></td>
                <td><input type="email" name="email" id="email"> <span style="color:red">*</span>
                <?php echo $email ?>
            </td>
            </tr>
            <tr>
                <td><label for="website">Website: </label></td>
                <td><input type="text" name="website" id="website">
                <?php echo $website ?>
            </td>
            </tr>
            <tr>
                <td><label for="comment">Comment: </label></td>
                <td><textarea name="comment" id="comment" cols="50" rows="5"></textarea></td>
                <?php echo $comment ?>
            </tr>
            <tr>
                <td>Gender: </td>
                <td>
                    <input type="radio" name="gender" id="male" value="Male">
                    <label for="male">Male</label>
                    <input type="radio" name="gender" id="female" value="Female">
                    <label for="female">Female</label>
                    <input type="radio" name="gender" id="other" value="Other">
                    <label for="other">Other</label>
                    <span style="color:red">*</span>
                    <?php echo $gender ?>
                </td>
            </tr>
            <tr>
                <td>
                    <input type="submit" value="Submit" name="submit">
                    <input type="reset" value="Reset" name="reset">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>