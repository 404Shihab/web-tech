<?php
    $something = "hello";
    // echo var_dump($something); //string(5) "hello"
    $anything = 1234;
    // echo var_dump($anything); //int(1234)

    echo '<br>writing "something"';
    echo '<br>';
    echo strlen($something); //5 - hello
    echo '<br>';

    echo str_word_count("Shihab Uddin Bhuiyan"); //3
?>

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
            <?php
        echo 'in html' 
    ?>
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