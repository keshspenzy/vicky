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
          <h2 class="fw-bold ">vicfooty</h2>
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
    <!-- Dashboard -->
 



<div id="layoutSidenav_content" >
                <main>


<div class="container-fluid p-4">

    <h4 class="fw-bold mb-3">
        <i class="bi bi-telephone-fill me-2"></i>Buy Airtime
    </h4>

    <div class="row g-4">

        <!-- Left Side -->
        <div class="col-lg-7">

            <!-- Wallet Section -->
            <div class="card-section mb-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Wallet Balance</small>
                        <div class="wallet-amount">₦<?php echo number_format($balance,2); ?></div>
                    </div>

                    <button class="fund-btn">Fund +</button>
                </div>
            </div>

            <!-- Airtime Form -->
            <div class="card-section">

                <h6 class="mb-3">Select Network Provider</h6>

                <form id="airtimeForm">

                    <!-- Network + Logo -->
                    <div class="mb-3 d-flex align-items-center">

                        <div class="network-logo" id="networkLogoBox">
                            <img id="networkLogo" src="../images/logo.png" width="30">
                        </div>

                        <select class="form-select" id="networkSelect" name="network" required>
                            <option value="">-- Select Network --</option>
                            <option value="MTN">MTN - 1% Discount</option>
                            <option value="AIRTEL">Airtel - 1% Discount</option>
                            <option value="9MOBILE">9Mobile - 1% Discount</option>
                            <option value="GLO">GLO - 1% Discount</option>
                        </select>
                    </div>

                    <!-- Phone Number -->
                    <label class="form-label">Enter Phone Number</label>
                    <input type="text" class="form-control mb-3" name="phone" placeholder="Phone Number" required>

                    <!-- Amount -->
                    <label class="form-label">Amount (₦)</label>
                    <input type="number" class="form-control mb-3" name="amount" placeholder="Amount" required>

                    <!-- Submit -->
                    <button type="submit" id="submitBtn" class="purchase-btn">
                        <span class="default-text">Purchase</span>
                        <span class="loading-spinner d-none spinner-border spinner-border-sm"></span>
                    </button>

                </form>

            </div>

        </div>

        <!-- Right Side -->
        <div class="col-lg-5">

            <div class="card-section">

                <h6 class="mb-3">Check Airtime Balance</h6>

                <div class="ussd-item mtn">MTN = *310#</div>
                <div class="ussd-item airtel">AIRTEL = *310#</div>
                <div class="ussd-item mobile9">9MOBILE = *310#</div>
                <div class="ussd-item glo">GLO = *310#</div>

            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
const form = document.getElementById("airtimeForm");
const btn  = document.getElementById("submitBtn");
const logo = document.getElementById("networkLogo");
const networkSelect = document.getElementById("networkSelect");

// ================= NETWORK LOGO =================
networkSelect.addEventListener("change", () => {
    const logos = {
        MTN: "../images/mtnn.png",
        AIRTEL: "../images/aritel red.png",
        "9MOBILE": "../images/9mobile.png",
        GLO: "../images/glo unlimited.png"
    };
    logo.src = logos[networkSelect.value] || "../images/logo.png";
});

// ================= FORM SUBMIT =================
form.addEventListener("submit", (e) => {
    e.preventDefault();

    const phone   = form.phone.value.trim();
    const network = form.network.value;
    const amount  = Number(form.amount.value);

    // ===== CLIENT VALIDATION =====
    if (!network) {
        Swal.fire("Error", "Please select a network", "error");
        return;
    }

    if (!/^\d{11}$/.test(phone)) {
        Swal.fire("Error", "Enter a valid 11-digit phone number", "error");
        return;
    }

    if (amount < 50) {
        Swal.fire("Error", "Minimum airtime is ₦50", "error");
        return;
    }

    Swal.fire({
        title: "Confirm Purchase",
        html: `
            <b>Phone:</b> ${phone}<br>
            <b>Network:</b> ${network}<br>
            <b>Amount:</b> ₦${amount}
        `,
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Proceed"
    }).then(res => {
        if (res.isConfirmed) {
            processPurchase();
        }
    });
});

// ================= PROCESS PURCHASE =================
function processPurchase() {

    btn.disabled = true;
    btn.querySelector(".default-text").classList.add("d-none");
    btn.querySelector(".loading-spinner").classList.remove("d-none");

    const controller = new AbortController();
    const timeout = setTimeout(() => controller.abort(), 30000);

    fetch("./process_airtime.php", {
        method: "POST",
        body: new FormData(form),
        signal: controller.signal
    })
    .then(res => {
        if (!res.ok) throw new Error("Server error");
        return res.text();
    })
    .then(text => {
        let data;
        try {
            data = JSON.parse(text);
        } catch {
            throw new Error(text);
        }

        if (data.status === "success") {
            Swal.fire("Success", data.message, "success");
            form.reset();
            logo.src = "../images/logo.png";
        } else {
            Swal.fire("Error", data.message || "Transaction failed", "error");
        }
    })
    .catch(err => {
        if (err.name === "AbortError") {
            Swal.fire("Timeout", "Server took too long to respond", "error");
        } else {
            Swal.fire("Error", err.message || "Unable to reach server", "error");
        }
        console.error(err);
    })
    .finally(() => {
        clearTimeout(timeout);
        btn.disabled = false;
        btn.querySelector(".default-text").classList.remove("d-none");
        btn.querySelector(".loading-spinner").classList.add("d-none");
    });
}
</script>


  


          <div class="py-6 px-6 text-center">
            <p class="mb-0 fs-4">Design and Developed by <a href="#"
                class="pe-1 text-primary text-decoration-underline">vicfooty.com</p>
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