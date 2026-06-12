<?php require "initialize.php" ?>
<!DOCTYPE html>
<head>
    <title>Login</title>
    <link rel="icon" type="image/ico" href="favicon.ico">
    <link rel="stylesheet" type="text/css" href="login/style.css">
    <link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://kit.fontawesome.com/a81368914c.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body>
        <img class="wave" src="login/wave3.png">
    <div class="container">
        <div class="img">
            <img class="oblation" src="login/oblation.svg">
        </div>
        <div class="login-content">
            <form class = "login-form" action="" method="POST">
                <img src="login\logo.png">
                <h2 class="title">Welcome</h2>
                <div>
                     <div class="input-div one" style="margin: 0">

                   <div class="i">
                        <i class="fas fa-user"></i>
                   </div>
                   
                   <div class="form-group div">
                        <h5>Username</h5>
                        <input type="text" name="username" class="input form-control">
           
                    </div>

                </div>
                <div class="input-invalid" id="username" style="padding: 0; font-size: 15px; text-align: left; color: red">Invalid Input!</div>
                </div>
                <div>
                    <div class="input-div pass" style="margin: 0; margin-top: 10px;">
                   <div class="i"> 
                        <i class="fas fa-lock"></i>
                   </div>

                   <div class="form-group div">
                        <h5>Password</h5>
                        <input type="password" name="password" class="input form-control">
    
               </div>
                </div>
                <div class="input-invalid" id="password" style="padding: 0; font-size: 15px; text-align: left; color: red">Invalid Input!</div>
                </div>
                
                <a href="mailto:admin-email@up.edu.ph?&subject=Request To Reset Password">Forgot Password?</a>
                <input type="submit" class="btn" value="Login">
            </form>
        </div>
    </div>
    <script type="text/javascript" src="login/main.js"></script>
    <script type="text/javascript">
        $(".input-invalid").hide();
    </script>
</body>
</html>