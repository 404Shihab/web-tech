<?php
    session_start();
    $name ="";
    $password="";
    $remember =false;

    if(isset($_COOKIE["remember_user"]))
        {
            $name = $_COOKIE["remember_user"];
            $remember = true;
        }
    $valid = true;
    if($_SERVER["REQUEST_METHOD"] == "POST")
        {
            $name = trim($_POST["name"] ?? "");
            $password = trim($_POST["password"] ?? "");
            $remember = isset($_POST["remember"]) && $_POST["remember"] === "1";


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
            if($valid)
                {
                    $_SESSION["logged_in"] = true;
                    $_SESSION["username"] = $name;
                    $message = "Session Created";
                    if($remember)
                        {
                            setcookie("remember_user", $name, time()+86400*30, "/");
                        }
                    else
                        {
                            setcookie("remember_user", "", time()-3600, "/");
                        }
                    $jsonFile = "../Model/user.json";
                    $users=[];
                    if(file_exists($jsonFile))
                        {
                            $jsonData = file_get_contents($jsonFile);
                            $users = json_decode($jsonData,true) ?? [];


                            $users []=[
                                'username'=>$name,
                                'password'=> password_hash($password, PASSWORD_DEFAULT),
                                'time'=> time()
                            ];
                            file_put_contents($jsonFile, json_encode($users, JSON_PRETTY_PRINT));
                        }
                }
        }
 ?>