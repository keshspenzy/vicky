<?php

require "header.php";
?>

 <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">

    <!--  App Topstrip -->
    <div class="app-topstrip bg-dark py-6 px-3 w-100 d-lg-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center justify-content-center gap-5 mb-2 mb-lg-0">
        <a class="d-flex justify-content-center" href="#">
          <h4 class="text-primary fw-bold"><a href="../index.php"><i class="bi bi-wallet2"></a></h4>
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
                    <a href="../index.php" class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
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
      
 
      
    <!-- Dashboard -->
<div id="layoutSidenav_content" >
                <main>
<div class="container mt-5 mb-5">
  <div class="card-custom">
    <h4 class="fw-bold mb-3"><i class="bi bi-wallet2 me-2"></i>Fund Wallet</h4>
    <p class="text-muted">Add money to your wallet easily using any of the options below.</p>

    <!-- Amount Input -->
    <form class="mt-4" id="paymentForm">
      <div class="mb-3">
        <label for="amount" class="form-label fw-semibold">Enter Amount (₦)</label>
        <input type="number" class="form-control form-control-lg" id="amount" placeholder="e.g. 2000" required>
      </div>

      <!-- Payment Method Section -->
      <h6 class="fw-bold mt-4 mb-3">Choose Payment Method</h6>
      <div class="row g-3">
        <div class="col-md-4 " >
          <div  id="cardMethod" class="method-card" onclick="selectMethod('card')">
            <i class="bi bi-credit-card-fill"></i>
            <p class="fw-semibold mt-2 mb-0">Fund via Card</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="method-card">
            <i class="bi bi-bank"></i>
            <p class="fw-semibold mt-2 mb-0">Bank Transfer</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="method-card">
            <i class="bi bi-phone"></i>
            <p class="fw-semibold mt-2 mb-0">USSD Payment</p>
          </div>
        </div>
      </div>

      <!-- Card Payment Fields -->
      

      <div class="text-center mt-4">
        <button type="submit" class="btn btn-primary btn-lg w-50" onclick="payWithPaystack()" id="">
          <i class="bi bi-arrow-up-circle me-2"></i>Fund Wallet
        </button>
      </div>
      <script src="https://js.paystack.co/v2/inline.js"></script>
    </form>
  </div>
</div>
<main>
    </div>

  <script>
    const paymentForm = document.getElementById('paymentForm');
    paymentForm.addEventListener('submit', payWithPaystack, false);

    function payWithPaystack(e) {
        e.preventDefault();
        var amount = parseFloat(document.getElementById('amount').value);

        let handler = PaystackPop.setup({
            key: 'pk_test_e363330252855109cc3cc7df97c1286ab915c27f', // your public key here
            email: "<?php echo $email ?>",
            amount: amount * 100,
            firstname: "first name",
            lastname: "last name",
            ref: '' +  Math.floor((Math.random() * 1000000000) + 1),
            // generates a pseudo-unique reference. Please replace with a reference you generated.
            // or remove the line entirely so our API will generate one for you
            // label: "Optional string that replaces customer_email",
            onClose: function () {
                alert("Window closed.");
            },
            callback: function (response) {
                // alert("gggg");
               // alert(document.getElementById('oid').value + " amount= " + amount + " " + response.reference);



                             // Collect form data
          var formData = {
            
            amount: amount,
            ref: response.reference,
            paid: "paid"
          };

          // Send AJAX POST request
          $.ajax({
            url: "payment_process.php", // your route or endpoint
            type: "POST",
            data: formData,
            success: function(response) {
              alert(response);
            if(response == "success"){
              alert("Form submitted successfully!");

            }else {
              alert(response);
              
            }
              
            },
            error: function(xhr, status, error) {
              console.error(error);
              alert("Something went wrong!");
            }
          });














            }
        });

        handler.openIframe();
    }
</script>





  <script>
  let selectedMethod = 'card';

  function selectMethod(method) {
    selectedMethod = method;
    document.getElementById('cardMethod').classList.remove('active');
    document.getElementById('bankMethod').classList.remove('active');
    document.getElementById('ussdMethod').classList.remove('active');
    document.getElementById(method + 'Method').classList.add('active');

    // Show or hide card fields
    document.getElementById('cardFields').style.display = method === 'card' ? 'block' : 'none';
  }
</script>






























































          <div class="py-6 px-6 text-center">
            <p class="mb-0 fs-4">Design and Developed by <a href="#"
                class="pe-1 text-primary text-decoration-underline">victor</a></p>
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