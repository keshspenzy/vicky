<?php
require "../conn.php";
session_start();
if(!isset($_SESSION['user_id']) || !isset($_SESSION['username'])){
    // header("location:../login.php");
    exit;
    
}


$user_id = $_SESSION["user_id"];
$get_user_sql = "SELECT * FROM users WHERE id='$user_id'";
$get_user_sql = mysqli_query($conn, $get_user_sql);
$user = mysqli_fetch_assoc($get_user_sql);

    $name = $user['name'];
    $username = $user['username'];
    $email = $user['email'];
    $password = $user['password'];
    $balance = $user['balance'];
?>







<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Flexy Free Bootstrap Admin Template by WrapPixel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="shortcut icon" type="image/png" href="./assets/images/logos/favicon.png" />
  <link rel="stylesheet" href="./assets/css/styles.min.css" />
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <style>
           /* Main Content */
    .main-content {
      margin-left: 250px;
      padding: 20px;
    }

    .topbar {
      background-color: #fff;
      border-bottom: 1px solid #e0e0e0;
      padding: 10px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 10;
    }

    .topbar .search-box {
      display: flex;
      align-items: center;
      background-color: #f1f3f5;
      border-radius: 25px;
      padding: 5px 15px;
    }

    .topbar input {
      border: none;
      background: transparent;
      outline: none;
      width: 200px;
      margin-left: 10px;
    }

    .card-box {
      background: #fff;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }

    .card-title {
      font-size: 1rem;
      color: #555;
    }

    .card-value {
      font-size: 1.5rem;
      font-weight: 600;
      color: #333;
    }
    
    .text-success {
      font-size: 0.85rem;
    }
    .topbar input {
      border: none;
      background: transparent;
      outline: none;
      width: 200px;
      margin-left: 10px;
    }
    /* add funds */

    body {
      background-color: #f8f9fa;
    }
 .card-custom {
      background: white;
      border-radius: 15px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
      padding: 30px;
    }
    .method-card {
      border: 1px solid #ddd;
      border-radius: 10px;
      padding: 15px;
      text-align: center;
      transition: all 0.2s;
      cursor: pointer;
    }
    .method-card:hover {
      background-color: #f8f9fa;
      border-color: #007bff;
      transform: scale(1.03);
    }
    .method-card i {
      font-size: 2rem;
      color: #007bff;
    }
    .btn-primary {
      background: #007bff;
      border: none;
      border-radius: 8px;
    }

    /* PROVIDER BILLS */

    .provider-card {
      border: 1px solid #ddd;
      border-radius: 10px;
      text-align: center;
      padding: 20px;
      transition: transform 0.2s ease-in-out;
      background-color: #fff;
    }
    .provider-card:hover {
      transform: scale(1.05);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    .provider-logo {
      width: 60px;
      height: 60px;
      object-fit: contain;
      margin-bottom: 10px;
    }
    .section-title {
      margin: 30px 0 15px;
      font-weight: 600;
      font-size: 1.25rem;
    }

    /* PAY BILLS */

    body {
      background-color: #f8f9fa;
    }
    .card {
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      cursor: pointer;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
    }
    .icon {
      font-size: 2rem;
      color: #6c63ff;
    }

    /* mtn  */
   
    .provider-btn {
      border: none;
      border-radius: 12px;
      padding: 10px;
      background-color: #fff;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
      transition: all 0.2s ease;
      width: 70px;
      height: 70px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .provider-btn img {
      width: 45px;
      height: auto;
    }
    .provider-btn:hover,
    .provider-btn.active {
      transform: translateY(-3px);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    .form-select, .form-control {
      border-radius: 10px;
    }
    .btn-disabled {
      background-color: #ddd;
      border: none;
      cursor: not-allowed;
      color: #777;
    }

     body { background: #eceff3; }

    .card-section {
        background: #fff;
        border-radius: 10px;
        padding: 20px;
    }

    .wallet-amount {
        font-size: 22px;
        font-weight: 700;
        color: #0b4da3;
    }

    .fund-btn {
        background: #0b4da3;
        color: #fff;
        border: none;
        padding: 7px 14px;
        border-radius: 6px;
    }

    .network-logo {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        background: #f8f8f8;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        transition: 0.2s;
    }

    .purchase-btn {
        background: #0b4da3;
        color: #fff;
        width: 100%;
        padding: 12px;
        border-radius: 30px;
        font-weight: 600;
        border: none;
    }

    .ussd-item {
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 12px;
        font-weight: 600;
        color: #fff;
    }

    .mtn { background: #ffca28; color: #222; }
    .airtel { background: #e91c24; }
    .mobile9 { background: #8bc34a; }
    .glo { background: #1b7a3a; }

  /* Main container */
.containeraa {
    width: 100%;
    padding: 20px;
}

/* Table header */
.table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.table-header h2 {
    margin: 0;
    font-size: 22px;
}

.search-box input {
    padding: 8px 12px;
    width: 250px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

/* TABLE STYLING */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 8px;
    overflow: hidden;
}

thead {
    background: #f5f5f5;
}

thead th {
    padding: 12px;
    text-align: left;
    font-size: 23px;
    color: blue;
    border-bottom: 1px solid #ddd;
}

/* Horizontal row design */
tbody tr {
    border-bottom: 1px solid #eee;
}

tbody td {
    padding: 12px;
    font-size: 14px;
    color: #333;
}

/* Hover effect */
tbody tr:hover {
    background: #f9f9f9;
}

/* Status colors */
.status-success {
    background: rgba(0, 200, 0, 0.15);
    color: green;
    padding: 4px 10px;
    border-radius: 5px;
    font-weight: 600;
}

.status-pending {
    background: rgba(255, 165, 0, 0.15);
    color: #ff9900;
    padding: 4px 10px;
    border-radius: 5px;
    font-weight: 600;
}

.status-failed {
    background: rgba(255, 0, 0, 0.15);
    color: red;
    padding: 4px 10px;
    border-radius: 5px;
    font-weight: 600;
}

/* Responsive (Mobile View) */
@media (max-width: 768px) {
    table thead {
        display: none;
    }

    table, table tbody, table tr, table td {
        display: block;
        width: 100%;
    }

    tbody tr {
        margin-bottom: 12px;
        background: white;
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #eee;
    }

    td {
        text-align: right;
        padding: 10px 0;
        position: relative;
    }

    td::before {
        content: attr(data-label);
        position: absolute;
        left: 0;
        font-weight: bold;
        color: #555;
    }
}


    .card-section {
        background: #fff;
        border-radius: 10px;
        padding: 20px;
    }

    .wallet-amount {
        font-size: 22px;
        font-weight: 700;
        color: #0b4da3;
    }

    .fund-btn {
        background: #0b4da3;
        color: #fff;
        border: none;
        padding: 7px 14px;
        border-radius: 6px;
    }

    .network-logo {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        background: #f8f8f8;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        transition: 0.2s;
    }

    .purchase-btn {
        background: #0b4da3;
        color: #fff;
        width: 100%;
        padding: 12px;
        border-radius: 30px;
        font-weight: 600;
        border: none;
    }

    .ussd-item {
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 12px;
        font-weight: 600;
        color: #fff;
    }

    .mtn { background: #ffca28; color: #222; }
    .airtel { background: #e91c24; }
    .mobile9 { background: #8bc34a; }
    .glo { background: #1b7a3a; }

  </style>
</head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<body>
 
    