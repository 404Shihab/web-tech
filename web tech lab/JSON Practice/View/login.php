<?php include "../Controller/LoginValidation.php" ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login page</title>
    <script>
        function collect_data()
        {
            let name  = document.getElementById("name").value.trim();
            let password = document.getElementById("password").value.trim();

            let valid = true;
            let message = "";

            if(name.length <5)
            {
                message+="Name can no be less than 5 character\n";
                valid = false;
            }
            if(password.length < 5 ){
                message+="Password can not be less than 5 character\n";
                valid = false;
            }
            if(!valid){
                alert(message);
            }

            return valid;
        }
    </script>
</head>
<body>
    <form action="" method="post" onsubmit="return collect_data()" >
        <table>
            <tr>
                <td><label for="username">Username</label></td>
                <td><input type="text" name="name" id="name">
                <?php echo $name ?>
            </td>
                
            </tr>
            <tr>
                <td><label for="password">Password</label></td>
                <td><input type="password" name="password" id="password">
                <?php echo $password ?>
            </td>
            </tr>
            <tr>
                <td colspan="2">
                    <input type="checkbox" name="remember" id="remember" value="1" <?php echo (!empty($_COOKIE["remember_user"])) ? "checked" : "";  ?>>
                    <label for="remember">Remember me</label>
                </td>
                
            </tr>
        </table>
        <input type="submit" value="LOGIN">
        <input type="reset" value="RESET">
    </form>
</body>
</html>