<?php
include "../Controller/validation.php"
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login Page</title>
    <script>
        function collect_data(){
            let name = document.getElementById("name").value.trim();
            let email = document.getElementById("email").value.trim();
            let website = document.getElementById("website").value.trim();
            let comment = document.getElementById("comment").value.trim();
            let genderInput = document.querySelector('input[name="gender"]:checked');
            let gender = "";

            if (genderInput)
                {
                    gender = genderInput.value;
                } 
            else
                {
                    gender = "";
                }
            
            let valid = true;
            let massage = "";


            if(name.length<5)
            {
                massage+="User name should be 5 character\n";
                valid = false;
            }
            if(email=="")
            {
                massage+="Email cannot be empty\n";
                valid= false;
            }
            if(website=="")
            {
                massage+="Website cannot be empty\n";
                valid = false;
            }
            if(comment.length<10)
            {
                massage+="Comment should be 10 character\n";
                valid =false;
            }
            if(gender=="")
            {
                massage+="Gender should be selected\n";
                valid=false;
            }
            if(!valid)
            {
                alert(massage);
            }
            return valid;
        }
    </script>
</head>
<body>
    <?php if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) 
    {
        echo "<h2>Welcome, " . $_SESSION["username"] . "!</h2>";
    } ?>

    <?php if (!empty($message)) 
    {
        echo "<h3>" . $message . "</h3>";
    } ?>
    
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
                <td><textarea name="comment" id="comment" cols="50" rows="5"></textarea>
                <?php echo $comment ?>
            </td>
                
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
                <td colspan="2">
                    <input type="checkbox" name="remember"  id="remember" value="1" <?php echo (!empty ($_COOKIE["remember_user"])) ? "checked" : ""; ?>>
                    <label for="remember">Remember me</label>
                </td>
            </tr>
            <tr>
                <td>
                    <input type="submit" value="Submit" name="submit">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>