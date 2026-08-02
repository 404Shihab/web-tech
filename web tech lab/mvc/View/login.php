<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login Page</title>
</head>
<body>
    <form>
        <table>
        <tr>
            <td><label for="uname">Username </label></td>
            <td><input type="text" name="uname" id="uname"></td>
        </tr>
        <tr>
            <td><label for="pass">Password</label></td>
            <td><input type="password" name="pass" id="pass"></td>
        </tr>
        </table>
    <input type="submit" value="LOGIN">
    <input type="reset" value="RESET">
    </form>
   
</body>
</html>

<?php
    echo("Bye World");
    echo "<br>Bye World"; //same output

    echo("<br>Hello Mars");

    $num1=78;
    $num2=89;
    echo "<br>".$num1+$num2;

    echo "<br>";


    $txt = "hmmm";
    echo $txt ." jani ami shob kiso e<br>";


    if($txt == "hmm")
        {
            echo "hmmmmmmmmmm";
        }
    else
        {
            echo "<h1>naaaaaaaaaa</h1>";
        }
 ?>