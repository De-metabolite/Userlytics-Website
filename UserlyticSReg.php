<?php
include 'db.php';
//To print message
$errormess="";
$successmess="";

//To submit the form
if($_SERVER ["REQUEST_METHOD"] === "POST"){
    //Variable holding User input
    $firstname = $_POST["firstname"];
    $lastname = $_POST["lastname"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $DOB = $_POST["DOB"];
    $country= $_POST["country"];
    //User Authentication
    if(empty($firstname) || empty($lastname) || empty($email) || empty($password)  || empty($DOB) || empty($country)){
        $errormess= "All fields are required.";
    }else{
        //Email Validation
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errormess= "Invalid Email";
    }else{
        //Password pattern
        $uppercase = preg_match("@[A-Z]@", $password);
    $lowercase= preg_match("@[a-z]@", $password);
    $specialchar= preg_match("@[^\w]@", $password);
    $numbers= preg_match("@[0-9]@", $password);
        //Password Validation
    if(!$uppercase || !$lowercase || !$specialchar || !$numbers || strlen($password) > 8){
        $errormess= "Invalid Password.
             Note: Your password must contain :
             Uppercase
             Lowercase 
             Special character
             Number(s) 
             Must be less than 8 characters";
    }else{
        //Security measure to avoid unneccesary data injection into our database
        $stmt= $conn->prepare("SELECT id FROM userdetails WHERE email = ?" );
    $stmt->bind_param("s", $email);
    //Malicious activity prevention or cyber attack
    $stmt->execute();
    //Error check
    $result=$stmt->get_result();
    
    if($result->num_rows > 0){
        $errormess= "The email is already exist in our database.";
    }else{
        //To insert the user data
        $hash_password = password_hash($password,PASSWORD_DEFAULT);
        $insert= "INSERT into userdetails (firstname , lastname, email, password, DOB, country) VALUE (?,?,?,?,?,?)";
        $stmt = $conn->prepare($insert);
        $stmt->bind_param("ssssss", $firstname, $lastname, $email, $hash_password, $DOB, $country);
        
        if($stmt->execute()){
            $successmess= "You have registered successfully";
        }
        else {
            $errormess= "Reason: ".$stmt-> error;
        }
    }
    }
    
    }
    
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTRATION</title>
      <link rel="stylesheet" href="Userlytics.css">
    <script src="https://kit.fontawesome.com/7475fc1420.js" crossorigin="anonymous"></script>
    
</head>
<body>
   <header class="header">
        <img class="userlogo" src="IMG/UserlyticsLogo.png" alt="userlytics-logo">
            <nav>
                <a href="">Overview</a>
                <a href="">Product & Sevices</a>
                <a href="">Resources</a>
                <a href="">Pricing</a>
            
            <button class="schedule">Schedule a Free Demo</button>
            <button class="Register">Get Paid to Test</button>
            <a href="UserlyticsLogin.php">Login</a>
         <i class="fa-solid fa-magnifying-glass fa-rotate-by" style="--fa-rotate-angle: 2deg;"></i>
            </nav>
    </header>
    <div class="europe">
        <p class="euro">100% European-owned. 100% of data hosted & processed in Europe
Skip to content
</p>
    </div> 
     <div class="main">
        <div class="join">
            <h1>Join Us and Shape the Future of User Experience</h1>
            <div class="imagesign">
                <div class="earn">
                    <img class="earn-money" src="IMG/test_earn_repeat_2-1.webp" alt="earn-money">
                    <p>Become a vital part of our global community dedicated to enhancing usability worldwide. 
                       <span>User Testing Software</span>  has never been easier whether you are at home, 
                        on the go, or wherever you prefer, you can contribute your insights using your phone, tablet, or computer.</p>

                        <div class="btnfaq">
                            <button type="submit" class="log-in"><a class="login" href="UserlyticsLogin.php">Log in</a></button>
                            <button type="submit" class="faq"><a class="FAQ" href="UserlyticsLogin.php">FAQ</a></button>
                        </div>
                </div>
                <form method="post">
                    <?php if(isset($errormess)) echo"<p class='error' style='color:red;'>$errormess</p>"; ?>
                    <?php if(isset($successmess)) echo"<p class='success' style='color:green;'>$successmess</p>"; ?>
                    <h3>Sign up now!</h3>
                    <input class="Firstname" name="firstname" type="text" placeholder="Input your first name"><br>
                    
                    <input class="Lastname" name="lastname" type="text" placeholder="Input your Last name" ><br>
                    <input class="email" name="email" type="email" placeholder="Input your email"><br>
                    <input class="password" name="password" type="password" placeholder="Input your password"><br>
                    <label for= date class="dateof">Date of Birth </label><br>
                    <input class="dob" name="DOB" type="date" placeholder="Input your date of birth." require><br>
                    <input class="country" name="country"  type="text" placeholder="Input your country name"><br>
                    <p><input class="box" type="checkbox" required>  I’m 16 years old or older.</p><br>
                    <p><input class="box" type="checkbox" required> I agree to the terms of use and the privacy policy.</p><br>
                    
                     <button type="submit" class="Sub" >Submit</button>
                    
                </form>
            </div>
        </div>
       
        </div>

          <footer>
        <div class="footer">
            <div class="userlytic">
                <img src="IMG/UserlyticsLogo.png">
                <div class="Analytics">
                <p>Analytics tells you <span>what</span>,
Userlytics tells you <span>why</span>.

</p>
</div>
            </div>
              <div class="titles"> 
                     <h4>Get in Touch</h4>
                     <h4>Legal & Documentation</h4>
                     <h4>Notable Recognitions</h4>

                </div>
            <div class="all">
                <div class="conlo">
            <div class="contact">
               
                <div class="phone1"> 
                <div class="USA">
                <i class="fa-solid fa-phone"></i>
                <p>USA & Canada <br> <span class="con">+1 888 809 0047</span></p>   
                </div> 
                <div class="France">
                <i class="fa-solid fa-phone"></i>
               <p> France <br> <span class="con">+33 411 920 680</span></p>   
                </div>

                <div class="germany">
                    <i class="fa-solid fa-phone"></i>
                    <p>Germany <br> <span class="con"> +49 800 001 0206</span></p>
                </div>
                </div>
                
                  <div class="phone2">
                <div class="UK">
                    <i class="fa-solid fa-phone"></i>
                    <p>UK <br> <span class="con">+44 203 966 0575<span></p>
                </div>
                
                <div class="spain">
                 <i class="fa-solid fa-phone"></i>
                 <P>Spain <br> <span class="con">+34 919 011 741</span></P>
                </div>
                <div class="italy">
                <i class="fa-solid fa-phone"></i>
                <p>Italy <br> <span class="con">+39 039 930 0251</span></p>
                </div>
               
                </div>
                </div>
                <div class="location">
                      <div class="miami">
                      <i class="fa-solid fa-location-dot fa-xl"></i>
                      <p>1200 Brickell Avenue, Suite 1950 ,<br>
                        Miami, Florida, USA, 33131 </p>
                        </div>
                      <div class="madrid">
                        <i class="fa-solid fa-location-dot fa-xl"></i>
                        <p>Calle Pedro Heredia, 8,<br>
                            28036, Madrid, Spain </p>   
                        </div>
                    
                      <div class= "canada">
                        <i class="fa-solid fa-location-dot fa-xl"></i>
                        <p>1270 Central Parkway West, Unit 102,<br>
                            Mississauga, Ontario, L5C4P4, Canada </p>   
                        </div>
                    
                     <div class="mail">
                        <i class="fa-regular fa-envelope" style="color: black ;"></i>
                       <p> <span class="email">Email Us: </span> <span>info@userlytics.com</span></p>
                        </div>
                   
                   
                         </div>
                         </div>
                         
                
                <div class="legal">
                    
                        <p>Client Terms of Services</p>
                        <p>Client Privacy Policy</p>
                        <p>Testers Terms of Services</p>
                        <p>Testers Privacy Policy</p>
                        <p>Information Security Policy</p>
                        <p>Cookie Policy</p>
                        <p>AI oriented Privacy Policy</p>
                        <p>Google Calendar Integration</p>
                        <p>Security Portal</p>
                        <p>AI Data Usage Information</p>
                    
                

                </div>
                <div  class="notable">
                    <div class="trust">
                        <img src="IMG/Badges-43-1-100x0.png" alt="trust logo">
                        <img src="IMG/Badges-45-1-100x0.png" alt="trust logo">
                        <img src="IMG/Badges-47-1-100x0.png" alt="trust logo">
                    </div>
                    <div class="feedback">
                        <h4>Website Feedback</h4>
                        <p>Help us improve the content on our website or tell us what is working really well.</p>
                        <button class="feed">Leave your feedback</button>

                    </div>

                    </div>
                </div>
            </div>
            </div>
            <div class="copyright">
                <p>Userlytics© Corporation 2025</p>
                <div class="media">
                    <i class="fa-brands fa-facebook-f"></i>
                    <i class="fa-brands fa-x-twitter"></i>
                    <i class="fa-brands fa-instagram"></i>
                    <i class="fa-brands fa-youtube"></i>
                    <i class="fa-brands fa-linkedin-in"></i>
                </div>
            </div>
        

        
    
    </footer>
    
</body>
</html>