<?php
    $name ="";
    $password="";

    if($_SERVER["REQUEST_METHOD"] == "POST")
        {
            $name = trim($_POST["name"] ?? "");
            $password = trim($_POST["password"] ?? "");

            $valid = false;

            if(!empty($name) && strlen($name)>=5)
                {
                    echo "Username: ". $name;
                    echo "<br>";
                    $valid=true;
                }
            else{
                echo "Name must be at least 5 characters";
                echo "<br>";
                $valid =false;
            }
            if(!empty($password) && strlen($password)>=5)
                {
                    echo "Password: ". $password;
                    echo "<br>";
                    $valid=true;
                }
            else
                {
                    echo "Password must be at least 5 characters";
                    echo "<br>";
                    $valid =false;
                }
        }
 ?>