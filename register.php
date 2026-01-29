<?php
require "header.php";
	
	$msg = "";

if (isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $password_confirmation = $_POST['password_confirmation'];

    ///validation
    

    if(strlen(trim($name) > 2)){
            
                if (filter_var($email,FILTER_VALIDATE_EMAIL)) {

                            if (strlen(trim($password) > 5)) {

                        if ($password == $password_confirmation) {
                            ///good data

                            ///check if username already exist
                            $check_username_exixst_sql = "SELECT * FROM users WHERE username = '$username'";
                            $check_username_exixst_sql = mysqli_query($conn,$check_username_exixst_sql);
                            $num_users = mysqli_num_rows($check_username_exixst_sql);
                            if ($num_users == 0) {
                                //no user has same username
                                $create_user_sql = "INSERT INTO users(name,email,username,password) VALUES ('$name', '$email','$username', '$password')";

                                $creat_user_exe = mysqli_query($conn,$create_user_sql);
                                if ($creat_user_exe) {
                                    $msg = "<div class='alert alert-success'>user created successfully, please login</div>";
                                } else {
                                    $error = mysqli_error($conn);
                                    $msg = "<div class='alert alert-danger'>failed to register: $error</div>";
                                }
                                
                            }else {
                                $msg = "<div class='alert alert-danger'>username already exist</div>";
                            }
          } else {
            $msg = "<div class='alert alert-danger'>password did not match</div>";
        }
            
        } else {
            $msg = "<div class='alert alert-danger'>password  too short</div>";
        }

        } else {
            $msg = "<div class='alert alert-danger'>invalid email</div>";
        }
    }else {
        $msg = "<div class='alert alert-danger'>full name too short</div>";
    }
}
?>
 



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
                <?= $msg?>
               
                <div class="logo">
          <div class="dot">VS</div>
          <div>vicboi Sub</div>
        </div>
               
                <p class="text-center">Your Social Campaigns</p>
                  <form method="POST">
                 
                  <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">name</label>
                    <input type="text" class="form-control" name="name" id="exampleInputEmail1" aria-describedby="emailHelp">
                  </div>
                   <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">username</label>
                    <input type="text" class="form-control" name="username" id="exampleInputEmail1" aria-describedby="emailHelp">
                  </div>
                  <div class="mb-4">
                    <label for="exampleInputPassword1" class="form-label">email</label>
                    <input type="email" class="form-control" name="email" id="exampleInputPassword1">
                  </div>
                  <div class="mb-4">
                    <label for="exampleInputPassword1" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" id="exampleInputPassword1">
                  </div>
                  <div class="mb-4">
                    <label for="exampleInputPassword1" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password_confirmation" id="exampleInputPassword1">
                  </div>
                  <div class="d-flex align-items-center justify-content-between mb-4">
                   <button type="submit" name="register" class="btn btn-primary w-100">Register</button>
                  <div class="d-flex align-items-center justify-content-center">
                  </div>
                </form>
              </div>
            </div>
            <p class="fs-4 mb-0 text-center fw-bold">already have an account?<a href="login.php">login</a></p>
            
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="./assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="./assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <!-- solar icons -->
  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>

 

 