<?php
session_start();
include "db/config.php";
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glassmorphism Login Form</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Login To Wisata Lombok</h2>
                <p>Sign in to your account</p>
            </div>
            
            <form class="login-form" id="loginForm" method="post" action="login.php">
                <div class="form-group">
                    <div class="input-wrapper">
                        <input type="text" id="email" name="username" required>
                        <label for="email">username</label>
                        <span class="focus-border"></span>
                    </div>
                    <span class="error-message" id="emailError"></span>
                </div>

                <div class="form-group">
                    <div class="input-wrapper password-wrapper">
                        <input type="password" id="password" name="password" required autocomplete="current-password">
                        <label for="password">Password</label>
                        <button type="button" class="password-toggle" id="passwordToggle" aria-label="Toggle password visibility">
                            <span class="eye-icon"></span>
                        </button>
                        <span class="focus-border"></span>
                    </div>
                    <span class="error-message" id="passwordError"></span>
                </div>

                <div class="form-options">
                    <label class="remember-wrapper">
                        <input type="checkbox" id="remember" name="remember">
                        <span class="checkbox-label">
                            <span class="checkmark"></span>
                            Remember me
                        </span>
                    </label>
                    <a href="#" class="forgot-password">Forgot password?</a>
                </div>

                <button type="submit" name="yogas" class="login-btn btn">
                    <span class="btn-text">Sign In</span>
                    <span class="btn-loader"></span>
                </button>
            </form>

            <div class="success-message" id="successMessage">
                <div class="success-icon">✓</div>
                <h3>Login Successful!</h3>
                <p>Redirecting to your dashboard...</p>
            </div>
        </div>
    </div>

</body>
</html>


<?php
if(isset($_POST['yogas'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $que = mysqli_query($koneksi,"SELECT * FROM tb_userr WHERE username='$username' AND password = '$password'");
    $cekjumlahrows = mysqli_num_rows($que);

    if($cekjumlahrows > 0){
        $inidata = mysqli_fetch_assoc($que);
            $_SESSION['username'] = $username;
            $_SESSION['level'] = 1;
            echo "
            <script> 
                alert('behh berhasil log in to agama islam mas..'); 
                location.href = 'admin.php'; 
            </script>
            ";
        // if($inidata['level'] == 1){
        //     $_SESSION['username'] = $username;
        //     $_SESSION['level'] = 1;
        //     echo "
        //     <script> alert('behh berhasil log in to agama islam mas..'); location.href = 'admin.php' </script>
        //     ";
        // }elseif($inidata['level'] == 0){
        //     $_SESSION['username'] = $username;
        //     $_SESSION['level'] = 0;
        //     echo "
        //     <script> alert('behh berhasil log in to agama islam mas.. tapi versi operator'); location.href= 'user.php'</script>
        //     ";
        // }
    }else{
          echo "
            <script> alert('waduh gagal mas'); </script>
            ";
    }
}

?>