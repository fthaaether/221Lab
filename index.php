<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register & LogIn</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>
    <div class="header">
    <h1 id="title">
        221
        Math
        <span>Lab</span></h1>
    </div>

    <div class="container" id="signup" style="display:none">
        <h3 class="form-title">Register</h3>
        <form method="post" action="register.php">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="fName" id="fName" placeholder="First Name" required>
                <label for="fName">First Name</label>
            </div>

            <div class="input-group">
                <i class= "fas fa-user"></i>
                <input type="text" name="lName" id="lName" placeholder="Last Name" required>
                <label for="lName">Last Name</label>
            </div>

            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" id="email" placeholder="Email" required name="email">
                <label for="email">Email</label>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" id="password" placeholder="Password" required name="password">
                <label for="password">Password</label>
            </div>
            <input type="submit" class="btn" value="Sign Up" name="signUp">
        </form>

        <p class="or">
            ----------or----------
        </p>

        <div class="icons">
            <a href="maintenance.php">
                <i class="fab fa-google"></i>
            </a>
            <a href="maintenance.php">
                <i class="fab fa-facebook"></i>
            </a>
        </div>

        <div class="links">
            <p>Already Have Account ?</p>
            <button id="signInButton"> Sign In </button>
        </div>
    </div>




    <div class="container" id="signIn">
        <h3 class="form-title"> Sign In </h3>
        <form method="post" action="register.php">


            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" id="email" placeholder="Email" required name="email">
                <label for="email">Email</label>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" id="password" placeholder="Password" required name="password">
                <label for="password">Password</label>
            </div>

            <p class="recover">
                <a href="passMaintenance.php">Recover Password</a>
            </p>

            <input type="submit" class="btn" value="Sign In" name="signIn">
        </form>

        <p class="or">
            ----------or----------
        </p>

        <div class="icons">
            <a href="maintenance.php">
                <i class="fab fa-google"></i>
            </a>
            <a href="maintenance.php">
                <i class="fab fa-facebook"></i>
            </a>
        </div>

        <div class="links">
            <p>Don't have account yet ?</p>
            <button id="signUpButton"> Sign Up </button>
        </div>
    </div>
    <script src="js/login.js"></script>
</body>
</html>



