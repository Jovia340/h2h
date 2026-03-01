<?php
?>
<html>
    <head>
        
    <title> LOGIN FORM </title>
    <link rel="stylesheet" href="style.css">
    </head>

    <body>
         <form method = "post" action = "login.php">
     <div class = "container">
    
     
     <h1> REGISTRATION FORM </h1>
     <div class = "field">
            <label> Role: </label>
            <select id = "role" name = "role" onchange="fetchEmails()" required>
              <option value = "" disabled selected> Select your role </option> 
              <option value = "Staff"> Staff </option>
              <option value = "Health Worker"> Health Worker </option>
              <option value = "VHT"> VHT </option>  </select>
            </div>

               <div class = "field">
            <label> District: </label>
            <select id = "district" name = "district" onchange="fetchEmails()" required>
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
            <select id = "email" name = "email" required> 
            <option value = "" disabled selected> Select your email </option> 
            </select>
            </div>

            <div class = "field">
            <label> Password: </label>
            <input type = "password" name = "password" placeholder = "Enter your password" required> 
            </div>

            <button type = "submit" name = "login"> LOG IN </button>
            <p>Don't have an account? <a href = "signin.php">Register</a></p>
        
    </div>
    </form>
    <script>
       document.getElementById('district').addEventListener('change', fetchEmails);
       document.getElementById('role').addEventListener('change', fetchEmails);

       function fetchEmails() {
           let role = document.getElementById('role').value;
           let district = document.getElementById('district').value;

           if(role && district){
               fetch(`get_emails.php?role=${role}&district=${district}`)
               .then(response => response.json())
               .then(data => {
                    let emailSelect = document.getElementById('email');
                    emailSelect.innerHTML = '<option value="">Select Email</option>';
                    data.forEach(email => {
                        let option = document.createElement('option');
                        option.value = email;
                        option.textContent = email;
                        emailSelect.appendChild(option);
                    });
                });
            }
        }
</script>

    </body>
</html>

