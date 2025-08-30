<?php

include_once("core/config.php");

class register extends config{

    public function setUser($username, $password){

        try {
            $pdo = $this->connect();

            $query = "INSERT INTO `acount` (`username`, `password`) VALUES (:username, :password) ";
            $stmt = $pdo->prepare($query);
            $hashedPwd = password_hash($password, PASSWORD_DEFAULT);

            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':password', $hashedPwd);
            $stmt->execute();

        } catch (PDOException $e) {
            die("register failed." .$e->getMessage());
        }
    }


    public function checkUser($username){
        try {
            $pdo = $this->connect();

            $query = "SELECT * FROM `acount` WHERE username = :username ";
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->execute();
           
             if($stmt->rowCount() > 0){
                
                return true;
             }else{
                return false;
             }      

        } catch (PDOException $e) {
            die("check user failed." .$e->getMessage());
        }
    }

}

// $insert = new register();
// $insert->setUser("oliver", "password123");