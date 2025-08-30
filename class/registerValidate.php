<?php


include_once("register.php");


class registerValidate extends register{

    public $username;
    public $password;
    public $con_password;

    public function __construct($username, $password, $con_password){

        $this->username = $username;
        $this->password = $password;
        $this->con_password = $con_password;

    }

    //VALIDATE ALL FUNCTION
    public function registerError(){

        if($this->registerInputEmpty() == false){
            return false;
        }

        if($this->registerUserSanitize() == false){
            return false;
        }

        if($this->registerPasswordSanitize() == false){
            return false;
        }

        if($this->userTakenCheck() == false){
            return false;
        }

        $this->setUser($this->username, $this->password, $this->con_password);
        //echo "<script> alert('Insert successfully.'); </script>";
        echo "
              <div style='background-color:#15CAE6;color:white;'>
                <h3>Inserted successfully.</h3>
              </div> 
             ";
        //header("Location: login.php");
    }

     //CHECK INPUT USER CAN'T EMPTY
    public function registerInputEmpty(){

        if(empty($this->username) || empty($this->password) || empty($this->con_password)){
              echo "<script> alert('Input can not be empty.'); </script>";
              return false;
        }else{
            return true;
        }
    }
     
      //CHECK FOR THE SPECIAL CHARACTERS
    public function registerUserSanitize(){
  
        if(preg_match('/[\'^$&{}<>;=!]/', $this->username)){
            echo "<script> alert('Can't allow special characters.'); </script>";
            return false;
        }else{
            return true;
        }
    }

    public function registerPasswordSanitize(){

        if($this->password !== $this->con_password){
            echo "<script> alert('Password do no match.'); </script>";
            return false;
        }else{
            return true;
        }
    }

    public function userTakenCheck(){

        if($this->checkUser($this->username)){
            echo "<script> alert('Username have a Existing.'); </script>";
            return false;
        }else{
            return true;
        }
    }
} 