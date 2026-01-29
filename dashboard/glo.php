<?php

require "header.php";

$msg = "";
$status = "";

if (isset($_POST['buy_data'])) {

    $datasize = $_POST['datasize'];
    $network = $_POST['network'];
    $phone_number = $_POST['phone_number'];

    // Default amount
    $amount = 100000;

    if($datasize == "500"){
        $amount = 500;
    }elseif($datasize == "1000"){
        $amount = 1000;
    }elseif($datasize == "3000"){
        $amount = 3000;
    }elseif($datasize == "5000"){
        $amount = 5000;
    }elseif($datasize == "10000"){
        $amount = 10000;
    }

    if ($balance >= $amount) {

        // Deduct balance
        $sql = "UPDATE users SET balance = balance - $amount WHERE id = '$user_id'";
        $exec = mysqli_query($conn, $sql);

        if ($exec) {

            // Generate reference
            $bytes = random_bytes(8);
            $ref = rtrim(strtr(base64_encode($bytes), '+/', '-_'), '=');

            // Correct API URL for GLO
            $url = "https://mobileairtimeng.com/httpapi/glo_data_share?userid=09029849680&pass=4ed4f92ae7d9ea494fe06c&phone=$phone_number&datasize=$datasize&jsn=json&user_ref=$ref";

            // Call API
            $request = file_get_contents($url);
            $result = json_decode($request, true);

            if (!$result || !isset($result['code'])) {
                $status = "failed";
                $code = 0;
                $msg = "API error — no response";
            } else {

                $code = $result['code'];

                if ($code == 100) {
                    $status = "success";
                    $msg = $result['message'];
                } else {
                    $status = "failed";
                    $msg = $result['message'];
                }
            }

            // Insert into transactions
            $tans_sql = "INSERT INTO transactions(user_id, amount, type, status, ref, phone, datasize, code)
                VALUES ('$user_id', '$amount', 'glo_data_purchase', '$status', '$ref', '$phone_number', '$datasize', '$code')";

            if (mysqli_query($conn, $tans_sql)) {
                // echo "Transaction saved successfully";
            } else {
                echo "SQL Insert Error: " . mysqli_error($conn);
            }

        } else {
            echo "Error deducting balance: " . mysqli_error($conn);
        }

    } else {
        $msg = "Insufficient funds";
    }
}

?>
<?php if(!empty($msg)): ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    <?php if($status === "success"): ?>
        Swal.fire({
            icon: "success",
            title: "Payment Successful!",
            text: "<?= addslashes($msg) ?>",
            confirmButtonColor: "#3085d6",
            timer: 4000,
            timerProgressBar: true
        });
    <?php else: ?>
        Swal.fire({
            icon: "error",
            title: "Payment Failed!",
            text: "<?= addslashes($msg) ?>",
            confirmButtonColor: "#d33",
            timer: 4000,
            timerProgressBar: true
        });
    <?php endif; ?>
});
</script>
<?php endif; ?>






 <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">

    <!--  App Topstrip -->
    <div class="app-topstrip bg-dark py-6 px-3 w-100 d-lg-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center justify-content-center gap-5 mb-2 mb-lg-0">
        <a class="d-flex justify-content-center" href="#">
          <img src="assets/images/logos/logo-wrappixel.svg" alt="" width="150">
        </a>

        
      </div>

      <div class="d-lg-flex align-items-center gap-2">
        <h3 class="text-white mb-2 mb-lg-0 fs-5 text-center">VICBOI SUB</h3>
        <div class="d-flex align-items-center justify-content-center gap-2">
          
          
        </div>
      </div>

    </div>
    <!-- Sidebar Start -->
    <aside class="left-sidebar">
      <!-- Sidebar scroll-->
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="./index.php" class="text-nowrap logo-img">
            <!-- <img src="assets/images/logos/logo.svg" alt="" /> -->
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-6"></i>
          </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
            <li class="nav-small-cap">
              <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
              <span class="hide-menu">Home</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="index.php" aria-expanded="false">
                <i class="ti ti-atom"></i>
                <span class="hide-menu">Dashboard</span>
              </a>
            </li>
            <!-- ---------------------------------- -->
            <!-- Dashboard -->
            <!-- ---------------------------------- -->
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between"  
                href="add-fund.php" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-aperture"></i>
                  </span>
                  <span class="hide-menu">Add Funds</span>
                </div>
                
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between"  
                href="pay-bills.php" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-shopping-cart"></i>
                  </span>
                  <span class="hide-menu">Pay Bills</span>
                </div>
                
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between"  
                href="transactions.php" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-shopping-cart"></i>
                  </span>
                  <span class="hide-menu">Transactions</span>
                </div>
                
              </a>
            </li>
         
             
         
            
        </nav>
        <!-- End Sidebar navigation -->
      </div>
      <!-- End Sidebar scroll-->
    </aside>
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  Header Start -->
      <header class="app-header">
        <nav class="navbar navbar-expand-lg navbar-light">
          <ul class="navbar-nav">
            <li class="nav-item d-block d-xl-none">
              <a class="nav-link sidebartoggler " id="headerCollapse" href="javascript:void(0)">
                <i class="ti ti-menu-2"></i>
              </a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link " href="javascript:void(0)" id="drop1" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="ti ti-bell"></i>
                <div class="notification bg-primary rounded-circle"></div>
              </a>
              <div class="dropdown-menu dropdown-menu-animate-up" aria-labelledby="drop1">
                <div class="message-body">
                  <a href="javascript:void(0)" class="dropdown-item">
                    Item 1
                  </a>
                  <a href="javascript:void(0)" class="dropdown-item">
                    Item 2
                  </a>
                </div>
              </div>
            </li>
          </ul>
          <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
               
              <li class="nav-item dropdown">
                <a class="nav-link " href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
                  aria-expanded="false">
                  <img src="./assets/images/profile/user-1.jpg" alt="" width="35" height="35" class="rounded-circle">
                  <span>logged as: <?= $username ?></span>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                  <div class="message-body">
                    <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-user fs-6"></i>
                      <p class="mb-0 fs-3">My Profile</p>
                    </a>
                    <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-mail fs-6"></i>
                      <p class="mb-0 fs-3">My Account</p>
                    </a>
                    <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-list-check fs-6"></i>
                      <p class="mb-0 fs-3">My Task</p>
                    </a>
                    <a href="./authentication-login.html" class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </nav>
      </header>

     
 
      <br><br>
      <br><br>
      <br><br>
      <br><br>
    <!-- Dashboard -->
    
                <div class="card-custom">
  <h4 class="fw-bold mb-3"><i class="bi bi-wifi me-2"></i>GLO Data Purchase</h4>
  <p class="text-muted">Purchase data bundles instantly for yourself or others across all networks.</p>

    <form class="mt-4" method="POST">
      <?= $msg ?>
      <div>
        <img src="../images/glo unlimited.png" alt="">
      </div>
    <div class="mb-3">
      <label class="form-label fw-semibold">Phone Number</label>
      <input type="number" class="form-control form-control-lg" name="phone_number" placeholder="Enter phone number" required>
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold">Select Network</label>
      <select class="form-select form-select-lg" name="network">
        <option value="">Network</option>
        <option value="Glo">Glo</option>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold">Amount of data</label>
      <select class="form-select form-select-lg" name="datasize">
        <option value="">Data</option>
        <option value="500">500 MB</option>
        <option value="1000">1 GB</option>
        <option value="3000">3 GB</option>
        <option value="5000">5 GB</option>
        <option value="10000">10 GB</option>
      </select>
    </div>

    <div class="text-center mt-4">
      <button type="submit" name="buy_data" class="btn btn-primary btn-lg w-50">
        <i class="bi bi-lightning-fill me-2"></i>Buy Data
      </button>
    </div>
  </form>
</div>
</main>
</div>







  


          <div class="py-6 px-6 text-center">
            <p class="mb-0 fs-4">Design and Developed by <a href="#"
                class="pe-1 text-primary text-decoration-underline">Wrappixel.com</a> Distributed by <a href="https://themewagon.com" target="_blank" >ThemeWagon</a></p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="./assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="./assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="./assets/js/sidebarmenu.js"></script>
  <script src="./assets/js/app.min.js"></script>
  <script src="./assets/libs/apexcharts/dist/apexcharts.min.js"></script>
  <script src="./assets/libs/simplebar/dist/simplebar.js"></script>
  <script src="./assets/js/dashboard.js"></script>
  <!-- solar icons -->
  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
  
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>