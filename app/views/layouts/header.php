<!DOCTYPE html>
<html>
<head>
    <title>Loan Management System</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial;
        }

        body {
            background: #f4f6f9;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: #1e293b;
            color: white;
            transition: 0.3s;
            overflow: hidden;
        }

        .sidebar.min {
            width: 80px;
        }

        .logo {
            padding: 20px;
            font-size: 20px;
            text-align: center;
            border-bottom: 1px solid #334155;
        }

        .menu {
            padding: 20px 0;
        }

        .menu a {
            display: flex;
            gap: 15px;
            padding: 15px 20px;
            color: white;
            text-decoration: none;
        }

        .menu a:hover {
            background: #334155;
        }

        .text {
            transition: 0.3s;
        }

        .sidebar.min .text {
            display: none;
        }

        /* TOPBAR */
        .topbar {
            margin-left: 250px;
            height: 60px;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .topbar.expanded {
            margin-left: 80px;
        }

        .toggle {
            font-size: 26px;
            cursor: pointer;
        }

        /* CONTENT */
        .content {
            margin-left: 250px;
            padding: 20px;
            transition: 0.3s;
        }

        .content.expanded {
            margin-left: 80px;
        }

        .cards {
            margin-top: 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

    </style>
</head>
<body>