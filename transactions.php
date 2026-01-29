<?php

require "header.php";
?>


   <div class="containeraa">
    <div class="table-header">
        <h2>Transaction History</h2>

        <div class="search-box">
            <input type="text" placeholder="Search transactions...">
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Network</th>
                <th>User Id</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Reference</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $sql = "SELECT * FROM transactions ORDER BY id DESC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {

                    // Status badge styles
                    $statusClass = ($row['status'] == "success") ? "status-success" :
                                   ($row['status'] == "pending" ? "status-pending" : "status-failed");

                    echo "<tr>
                        <td data-label='Date'>" . $row['date_created'] . "</td>
                        <td data-label='Network'>" . $row['type'] . "</td>
                        <td data-label='User Id'>" . $row['user_id'] . "</td>
                        <td data-label='Amount'>₦" . number_format($row['amount']) . "</td>
                        <td data-label='Status'><span class='$statusClass'>" . $row['status'] . "</span></td>
                        <td data-label='Reference'>" . $row['ref'] . "</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No transactions found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.querySelector(".search-box input");
    const tableRows = document.querySelectorAll("tbody tr");

    searchInput.addEventListener("keyup", function () {
        const searchValue = this.value.toLowerCase();

        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();

            if (text.includes(searchValue)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    });
});
</script>










