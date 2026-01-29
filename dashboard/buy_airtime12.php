<?php 
require "header.php";
?>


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
