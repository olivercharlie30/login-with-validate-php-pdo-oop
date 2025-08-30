<?php
   if(isset($_POST['create-acount'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $con_password = $_POST['con-password'];

    include_once("core/config.php");
    $con = new config();
    $con->connect();

    include_once("class/registerValidate.php");
    $reg = new registerValidate($username, $password, $con_password);
    $reg->registerError();
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"    rel="stylesheet" integrity="sha384-EVSTQN3/        azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>


    <form action="index.php" method="post">
        <label for="username">username</label>
        <input class="input-text" type="text" name="username" placeholder="Enter username" id="username">
        <label for="password">password</label>
        <input class="input-text" type="password" name="password" placeholder="password" id="password">
        <label for="con-password">confirm password</label>
        <input class="input-text" type="password" name="con-password"  placeholder="confirm password" id="con-password">
        <input class="input-submit" type="submit" name="create-acount" value="create acount">
    </form>


    <style>
        *{
            margin:0;
            padding:0;
        }
        body{
            display:flex;
            flex-direction: column;
            justify-content:center;
            align-items:center;
        }
        form{
            display: flex;
            flex-direction: column;
            gap: 5px;

            margin-top:50px;
        }
        form > label{
            font-size: large;
        }
        form .input-text{
            padding: 10px;
            border: none;
            border-bottom: 1px solid black;
        }
        form .input-submit{
            padding: 10px;
            border: none;
            background-color: green;
            color: white;
            border-radius: 5px;
        }
    </style>
    
</body>
</html>