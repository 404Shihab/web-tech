<?php
session_start();
$name = "";
$email = "";
$website = "";
$comment = "";
$gender = "";
$remember = false;
$message="";

if(isset($_COOKIE["remember_user"]))
    {
        $name=$_COOKIE["remember_user"];
    }


if ($_SERVER["REQUEST_METHOD"] == "POST") 
    {

        $name = trim($_POST["name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $website = trim($_POST["website"] ?? "");
        $comment = trim($_POST["comment"] ?? "");
        $gender = trim($_POST["gender"] ?? "");

        $remember=isset($_POST["remember"]) && $_POST["remember"] == "1";
        $valid = true;


        if(!empty($name) && strlen($name)>=5)
            {
                echo "Username: ".$name;
                echo "<br>";
            }
        else
            {
                echo "Username must be at least 5 Characters";
                echo "<br>";
                $valid = false;
                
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
                $valid = false;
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
                $valid = false;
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
                $valid = false;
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
                $valid = false;
            }
        if($valid)
            {
                $_SESSION["logged_in"]=true;
                $_SESSION["username"]=$name;
                $message="Log In Successful! Session Created";

                if($remember){
                    setcookie("remember_user", $name, time() + 86400*30, "/");
                }
                else{
                    setcookie("remember_user", "", time() - 3600, "/");
                }

                $jsonfile = "../Model/user.json";
                $users =[];
                if(file_exists($jsonfile))
                    {
                        $jsonData = file_get_contents($jsonfile);
                        $users = json_decode($jsonData, true) ?? [];

                        $users[]=[
                            'username' => $name,
                            'email' => $email,
                            'website' => $website,
                            'comment' => $comment,
                            'gender' => $gender,
                            'timestamp' => time()
                        ];

                        file_put_contents($jsonfile, json_encode($users , JSON_PRETTY_PRINT));
                    }
            }
    }

?>