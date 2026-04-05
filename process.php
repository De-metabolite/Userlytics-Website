<?php
include 'db.php';

if($_SERVER ["REQUEST_METHOD"] === "POST"){
    $firstname = $_POST["firstname"];
    $lastname = $_POST["lastname"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $DOB = $_POST["DOB"];
    $country= $_POST["country"];
    
    if(empty($firstname) || empty($lastname) || empty($email) || empty($password)  || empty($DOB) || empty($country)){
        echo "All fields are required.";
    }else{
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo "Input a valid email";
    }else{
        $uppercase = preg_match("@[A-Z]@", $password);
    $lowercase= preg_match("@[a-z]@", $password);
    $specialchar= preg_match("@[^\w]@", $password);
    $numbers= preg_match("@[0-9]@", $password);

    if(!$uppercase || !$lowercase || !$specialchar || !$numbers || strlen($password) < 8){
        echo "Invalid Password.
             Note: Your password must contain :
             Uppercase
             Lowercase 
             Special character
             Number(s) 
             Must be less than 8 characters";
    }else{
        $stmt= $conn->prepare("SELECT id FROM userdetails WHERE email = ?" );
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result=$stmt->get_result();
    
    if($result->num_rows > 0){
        echo "The email is already exist in our database.";
    }else{

        $hash_password = password_hash($password,PASSWORD_DEFAULT);
        $insert= "INSERT into userdetails (firstname , lastname, email, password, DOB, country) VALUE (?,?,?,?,?,?)";
        $stmt = $conn->prepare($insert);
        $stmt->bind_param("ssssss", $firstname, $lastname, $email, $hash_password, $DOB, $country);
        
        if($stmt->execute()){
            echo "You have registered successfully";
        }
        else {
            echo "Reason: ".$stmt-> error;
        }
    }
    }
    
    }
    
    }
}

?>