<?php
$name = "";
$email = "";
$website = "";
$comment = "";
$gender = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") 
    {

        $name = trim($_POST["name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $website = trim($_POST["website"] ?? "");
        $comment = trim($_POST["comment"] ?? "");
        $gender = trim($_POST["gender"] ?? "");

        if(!empty($name) && strlen($name)>=5)
            {
                echo "Username: ".$name;
                echo "<br>";
            }
        else
            {
                echo "Username must be at least 5 Characters";
                echo "<br>";
                
            }

        if(!empty($email) && str_contains($email, "@"))
            {
                echo "Email: ".$email;
                echo "<br>";
            }
        else
            {
                echo "Email must be contains '@'";
                echo "<br>";
            }
        if(!empty($website) && str_contains($website,"."))
            {
                echo "Website: ".$website;
                echo "<br>";
            }
        else
            {
                echo "Website cannot be empty and must contain '.'";
                echo"<br>";
            }
        if(!empty($comment) && strlen($comment)>=10)
            {
                echo "Comment: ".$comment;
                echo "<br>";
            }
        else
            {
                echo "Comment must be at least 10 character";
                echo "<br>";
            }
        if(!empty($gender))
            {
                echo "Gender: ".$gender;
                echo "<br>";
            }
        else
            {
                echo "Gender should be selected";
                echo "<br>";
            }
        
}
?>