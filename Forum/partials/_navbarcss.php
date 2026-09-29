<?php
echo '.navbar {
            background-color: #1f51ff;
            /* Navbar background color */
            padding-top: 10px;
            padding-bottom: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, .1);
            /* Adds a subtle shadow to the navbar */
        }

        .navbar-brand,
        .navbar-nav .nav-link {
            color: #ffffff !important;
            /* Light text color for better contrast */
            font-weight: bold;
            /* Makes the text bold */
        }

        .navbar-nav .nav-link {
            margin-right: 40px;
            /* Adds spacing between nav items */
            margin-left: 40px;
            /* Adds spacing between nav items */
        }

        .navbar-nav .nav-link:hover,
        .dropdown-item:hover {
            background-color: #1633b5;
            /* Darker shade for hover effect */
            border-radius: 5px;
            /* Rounded corners for hover effect */
        }

        .navbar-toggler {
            background-color: #1633b5;
            /* Color for the toggle button */
        }

        /* Adjustments for the dropdown menu */
        .dropdown-menu {
            background-color: #1f51ff;
            /* Matching the navbar background */
        }

        .dropdown-item {
            color: #ffffff !important;
            /* Ensures dropdown items are styled */
            font-weight: bold;
            /* Makes the dropdown item text bold */
        }

        .dropdown-item:hover {
            background-color: #1633b5;
            /* Consistent hover effect with nav items */
        }';
?>