<?php
?>
<html>
    <head>
      
    <title> LOGIN FORM </title>
    <link rel="stylesheet" href="style.css">
    </head>
    
        <body>
        
        <form method = "post" action = "register.php">
            <div class = "container">
            
            <h1> REGISTRATION FORM </h1>
            <div class = "field">
            <label> Full Name: </label>
            <input type = "text" name = "fullname" placeholder = "Enter your full name" required> 
            </div>

            <div class = "field">
            <label> Phone Number: </label>
            <input type = "text" name = "phone" placeholder = "07xxxxxxxx" required> 
            </div>

            <div class = "field">
            <label> Role: </label>
            <select id = "role" name = "role" required>
              <option value = "" disabled selected> Select your role </option> 
              <option value = "Staff"> Staff </option>
              <option value = "Health Worker"> Health Worker </option>
              <option value = "VHT"> VHT </option>  </select>
            </div>

            <div class = "field">
            <label> District: </label>
            <select id = "district" name = "district" required>
              <option value = "" disabled selected> Select district </option> 
              <option value = "Masaka"> Masaka </option>
              <option value = "Bukomansimbi"> Bukomansimbi </option>
              <option value = "Kalungu"> Kalungu </option>
              <option value = "Lwengo"> Lwengo </option>
              <option value = "Rakai"> Rakai </option>
              <option value = "Kyotera"> Kyotera </option>  
              <option value = "Sembabule"> Sembabule </option>
              <option value = "Lyantonde"> Lyantonde </option>
              <option value = "Kalangala"> Kalangala </option>  </select>
            </div>

            <div class = "field">
            <label> Email: </label>
            <input type = "email" name = "email" placeholder = "Enter your email" required> 
            </div>

            <div class = "field">
            <label> Password: </label>
            <input type = "password" name = "password" placeholder = "Enter your password" required> 
            </div>
            <button type = "submit" name ="register"> REGISTER </button> 
            <p>Already have an account? <a href = "login_form.php">Sign In </a></p>   
        </div>  
        </form>
    
    </body>
    
</html>

