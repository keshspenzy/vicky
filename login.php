<?php

$msg = "";
session_start();
require "header.php";
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = mysqli_real_escape_string($conn,$_POST['password']);
    $login_query = "SELECT * FROM users WHERE username = '$username' and password = '$password' ";
    $login_query_exec = mysqli_query($conn,$login_query);

    if($login_query_exec){
        $num_user = mysqli_num_rows($login_query_exec);
        if($num_user == 1){
            //1 print
            $user = mysqli_fetch_assoc($login_query_exec);
            print_r($user);
            $_SESSION['user_id'] = $user ['id'];
            $_SESSION['username'] = $user['username'];
            echo "<script>
            window.location.href = 'dashboard';
            </script>";
          //  header("location: ../dashboard/index.php");
        }else if($num_user == 0){
            //no body
        }else{
            //possible dublicate account
        }
    }else{
        //something went wrong
    }
}
?>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <div
      class="position-relative overflow-hidden text-bg-light min-vh-100 d-flex align-items-center justify-content-center">
      <div class="d-flex align-items-center justify-content-center w-100">
        <div class="row justify-content-center w-100">
          <div class="col-md-8 col-lg-6 col-xxl-3">
            <div class="card mb-0">
              <div class="card-body">
                
                <div class="logo">
          <div class="dot">VS</div>
          <div>vicboi Sub</div>
        </div>
                
                <p class="text-center">Your Social Recharge</p>
                <form method="POST">
                  <?php $msg ?>
                  <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" name="username" id="exampleInputEmail1" aria-describedby="emailHelp">
                  </div>
                  <div class="mb-4">
                    <label for="exampleInputPassword1" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" name="password" id="exampleInputPassword1">
                  </div>
                  <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                      <input class="form-check-input primary" type="checkbox" value="" id="flexCheckChecked" checked>
                      <label class="form-check-label text-dark" for="flexCheckChecked">
                        Remeber this Device
                      </label>
                    </div>
                    <a class="text-primary fw-bold" href="">Forgot Password ?</a>
                  </div>
                   <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
                  
                </form>
              </div>
            </div>
            <p class="fs-4 mb-0 text-center fw-bold">New User?<a href="register.php">Sign uo</a></p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="./assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="./assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <!-- solar icons -->
  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
</body>

</html>