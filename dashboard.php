<?php

/* =========================================================
   SESSION SECURITY
========================================================= */

session_start();

/*
   Prevent browser from caching the dashboard.
   This helps prevent the dashboard from being
   displayed after logout using the Back button.
*/

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");


/* =========================================================
   CHECK LOGIN SESSION
========================================================= */

if (
    !isset($_SESSION["logged_in"]) ||
    $_SESSION["logged_in"] !== true
) {

    header("Location: Login.php");

    exit;
}


/* =========================================================
   DATABASE CONNECTION
========================================================= */

include "db.php";

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>
BVR Brothers Dashboard
</title>


<link
    rel="stylesheet"
    href="jewelry-theme.css"
>


<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
>


<style>

/* =========================================================
   GLOBAL
========================================================= */

*
{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}


body
{
    background-color: #f4f5f7;
    color: #333;
}


.dashboard-container
{
    display: flex;
    min-height: 100vh;
}


/* =========================================================
   SIDEBAR
========================================================= */

.sidebar
{
    width: 250px;
    min-height: 100vh;
    background-color: #202b38;
    color: white;
    padding: 25px 18px;
}


.company-name
{
    text-align: center;
    padding-bottom: 25px;
    border-bottom: 1px solid #53606d;
}


.company-name h2
{
    color: #f5c86b;
    font-size: 22px;
}


.company-name p
{
    color: #d8d8d8;
    font-size: 13px;
    margin-top: 6px;
}


/* =========================================================
   MENU
========================================================= */

.menu
{
    margin-top: 25px;
}


.menu a
{
    display: flex;
    align-items: center;
    gap: 12px;

    text-decoration: none;

    color: white;

    padding: 13px 15px;

    margin-bottom: 8px;

    border-radius: 7px;

    transition: 0.3s;
}


.menu a:hover
{
    background-color: #d6a83e;
    color: #202b38;
}


.menu .active
{
    background-color: #d6a83e;
    color: #202b38;
    font-weight: bold;
}


/* =========================================================
   ORDERS DROPDOWN
========================================================= */

.orders-menu
{
    margin-bottom: 8px;
}


.orders-button
{
    width: 100%;

    display: flex;

    justify-content: space-between;

    align-items: center;

    background-color: transparent;

    color: white;

    border: none;

    padding: 13px 15px;

    border-radius: 7px;

    cursor: pointer;

    font-size: 16px;
}


.orders-button:hover
{
    background-color: #d6a83e;
    color: #202b38;
}


.orders-button span
{
    display: flex;
    align-items: center;
    gap: 12px;
}


.orders-submenu
{
    display: none;
    margin-left: 18px;
}


.orders-submenu.show
{
    display: block;
}


.orders-submenu a
{
    font-size: 14px;
    color: #d8d8d8;
}


/* =========================================================
   MAIN CONTENT
========================================================= */

.main-content
{
    flex: 1;

    min-width: 0;

    padding: 25px 35px;
}


.top-header
{
    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 25px;
}


.top-header h1
{
    font-size: 28px;
}


/* =========================================================
   ACCOUNT BUTTON
========================================================= */

.account-button
{
    background-color: #202b38;

    color: white;

    padding: 10px 18px;

    border-radius: 7px;

    display: flex;

    align-items: center;

    gap: 8px;

    border: 1px solid rgba(217, 164, 65, 0.45);

    cursor: pointer;
}


.account-button:hover
{
    background-color: #d6a83e;

    color: #202b38;
}


/* =========================================================
   ACCOUNT DROPDOWN
========================================================= */

.account-menu
{
    position: relative;
}


.account-arrow
{
    font-size: 12px;

    transition: transform 0.2s ease;
}


.account-menu.open .account-arrow
{
    transform: rotate(180deg);
}


.account-dropdown
{
    display: none;

    position: absolute;

    right: 0;

    top: calc(100% + 8px);

    min-width: 210px;

    background-color: white;

    border: 1px solid #e2dccf;

    border-radius: 10px;

    box-shadow:
        0 10px 28px
        rgba(6, 60, 50, 0.16);

    padding: 8px;

    z-index: 1000;
}


.account-menu.open .account-dropdown
{
    display: block;
}


.account-role
{
    display: flex;

    align-items: center;

    gap: 10px;

    padding: 10px 12px;

    border-radius: 7px;

    color: #6b5a2a;

    font-size: 14px;

    font-weight: 600;
}


.account-dropdown a
{
    display: flex;

    align-items: center;

    gap: 10px;

    padding: 10px 12px;

    border-radius: 7px;

    text-decoration: none;

    color: #202b38;

    font-size: 14px;
}


.account-dropdown a:hover
{
    background-color: #f5f1e8;
}


.account-divider
{
    height: 1px;

    background-color: #e2dccf;

    margin: 4px 0;
}


/* =========================================================
   TOP CARDS
========================================================= */

.top-cards
{
    display: grid;

    grid-template-columns:
        repeat(4, minmax(0, 1fr));

    gap: 20px;

    margin-bottom: 25px;
}


.card
{
    background-color: white;

    padding: 22px;

    border-radius: 10px;

    box-shadow:
        0 3px 10px
        rgba(0,0,0,0.08);

    border-left:
        5px solid #d6a83e;
}


.card h3
{
    margin-bottom: 15px;
}


.card a
{
    color: #c18b16;

    text-decoration: none;

    font-weight: bold;
}


/* =========================================================
   RECENT ORDERS
========================================================= */

.orders-section
{
    background-color: white;

    padding: 22px;

    border-radius: 10px;

    box-shadow:
        0 3px 10px
        rgba(0,0,0,0.08);

    margin-bottom: 25px;
}


.orders-section h2
{
    margin-bottom: 18px;
}


.table-container
{
    overflow-x: auto;
}


table
{
    width: 100%;

    min-width: 950px;

    border-collapse: collapse;
}


th
{
    background-color: #202b38;

    color: white;
}


th,
td
{
    padding: 13px;

    text-align: center;

    border:
        1px solid #dddddd;
}


tr:nth-child(even)
{
    background-color: #f7f7f7;
}


.progress-status
{
    background-color: #ffc107;

    color: #202b38;

    padding: 6px 12px;

    border-radius: 15px;

    font-weight: bold;
}


/* =========================================================
   BOTTOM CARDS
========================================================= */

.bottom-cards
{
    display: grid;

    grid-template-columns:
        repeat(4, minmax(0, 1fr));

    gap: 20px;
}


.bottom-card
{
    background-color: white;

    padding: 25px 20px;

    text-align: center;

    border-radius: 10px;

    box-shadow:
        0 3px 10px
        rgba(0,0,0,0.08);

    border-top:
        5px solid #d6a83e;
}


.bottom-card i
{
    font-size: 30px;

    color: #d6a83e;

    display: block;

    margin-bottom: 12px;
}


.bottom-card h3
{
    margin-bottom: 15px;
}


.bottom-card a
{
    color: #c18b16;

    text-decoration: none;

    font-weight: bold;
}


/* =========================================================
   LOGOUT
========================================================= */

.logout-link
{
    color: #ffdddd !important;
}


.logout-link:hover
{
    background-color: #d9534f !important;

    color: white !important;
}


/* =========================================================
   RESPONSIVE
========================================================= */

/* Laptop / Zoomed-in screens */

@media (max-width: 1600px)
{
    .top-cards
    {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }


    .bottom-cards
    {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }


    .main-content
    {
        min-width: 0;
    }
}


/* Smaller screens */

@media (max-width: 900px)
{
    .top-cards
    {
        grid-template-columns: 1fr;
    }


    .bottom-cards
    {
        grid-template-columns: 1fr;
    }


    .main-content
    {
        padding: 20px;

        min-width: 0;
    }
}


/* Mobile */

@media (max-width: 700px)
{
    .dashboard-container
    {
        flex-direction: column;
    }


    .sidebar
    {
        width: 100%;

        min-height: auto;
    }


    .main-content
    {
        width: 100%;

        padding: 20px;
    }


    .top-cards
    {
        grid-template-columns: 1fr;
    }


    .bottom-cards
    {
        grid-template-columns: 1fr;
    }
}

</style>

</head>


<body>


<div class="dashboard-container">


<!-- =====================================================
     SIDEBAR
====================================================== -->

<aside class="sidebar">


<div class="company-name">

<h2>
BVR Brothers
</h2>

<p>
Jewellery & Works
</p>

</div>


<nav class="menu">


<!-- DASHBOARD -->

<a
    href="dashboard.php"
    class="active"
>

<i class="bi bi-grid"></i>

Dashboard

</a>


<!-- CUSTOMERS -->

<a href="customers.php">

<i class="bi bi-people"></i>

Customers

</a>


<!-- ORDERS DROPDOWN -->

<div class="orders-menu">


<button
    type="button"
    class="orders-button"
    onclick="toggleOrders()"
>


<span>

<i class="bi bi-box-seam"></i>

Orders

</span>


<i
    class="bi bi-chevron-down"
    id="orderArrow"
>
</i>


</button>


<div
    class="orders-submenu"
    id="ordersSubmenu"
>


<a href="index.php">

<i class="bi bi-list-ul"></i>

Current Orders

</a>


<a href="previous_orders.php">

<i class="bi bi-clock-history"></i>

Previous Orders

</a>


</div>


</div>


<!-- WORKERS -->

<a href="workers.php">

<i class="bi bi-person-gear"></i>

Workers

</a>


<!-- ITEMS -->

<a href="items.php">

<i class="bi bi-gem"></i>

Item Section

</a>


<!-- STONE CHARGE -->

<a href="stone_charge.php">

<i class="bi bi-gem"></i>

Stone Charge

</a>


<!-- HM CHARGE -->

<a href="hm_charge.php">

<i class="bi bi-cash-stack"></i>

HM Charge

</a>


<!-- BILLING -->

<a href="billing.php">

<i class="bi bi-receipt"></i>

Billing

</a>


<!-- PROFIT & LOSS -->

<a href="profit_loss.php">

<i class="bi bi-graph-up-arrow"></i>

Profit & Loss

</a>


<!-- SETTINGS -->

<a href="settings.php">

<i class="bi bi-gear"></i>

Settings

</a>


<!-- LOGOUT -->

<a
    href="logout.php"
    class="logout-link"
>

<i class="bi bi-box-arrow-right"></i>

Logout

</a>


</nav>


</aside>


<!-- =====================================================
     MAIN CONTENT
====================================================== -->

<main class="main-content">


<div class="top-header">


<h1>
Dashboard
</h1>


<!-- =====================================================
     LOGGED-IN ADMIN USER
====================================================== -->

<div class="account-menu">


<button
    type="button"
    class="account-button"
    onclick="toggleAccountMenu()"
    aria-expanded="false"
    aria-controls="accountDropdown"
>


<i class="bi bi-person-circle"></i>


<span>

<?php

echo htmlspecialchars(
    $_SESSION["username"] ?? "Account"
);

?>

</span>


<i
    class="bi bi-chevron-down account-arrow"
>
</i>


</button>


<div
    class="account-dropdown"
    id="accountDropdown"
>


<div class="account-role">

<i class="bi bi-shield-check"></i>

Administrator

</div>


<div class="account-divider">
</div>


<a href="settings.php">

<i class="bi bi-gear"></i>

Settings

</a>


<a href="logout.php">

<i class="bi bi-box-arrow-right"></i>

Logout

</a>


</div>


</div>


</div>


<!-- =====================================================
     TOP CARDS
====================================================== -->

<section class="top-cards">


<!-- CUSTOMERS -->

<div class="card">


<h3>

<i class="bi bi-people"></i>

Customers

</h3>


<a href="customers.php">

View

</a>


</div>


<!-- WORKERS -->

<div class="card">


<h3>

<i class="bi bi-person-workspace"></i>

Workers

</h3>


<a href="workers.php">

View

</a>


</div>


<!-- ITEMS -->

<div class="card">


<h3>

<i class="bi bi-gem"></i>

Item Section

</h3>


<a href="items.php">

View

</a>


</div>


<!-- STONE CHARGE -->

<div class="card">


<h3>

<i class="bi bi-gem"></i>

Stone Charge

</h3>


<a href="stone_charge.php">

View

</a>


</div>


</section>


<!-- =====================================================
     RECENT ORDERS
====================================================== -->

<section class="orders-section">


<h2>

Recent Orders

</h2>


<div class="table-container">


<table>


<thead>


<tr>


<th>

S.No

</th>


<th>

Order ID

</th>


<th>

Client ID

</th>


<th>

Client Name

</th>


<th>

Branch

</th>


<th>

Item Code

</th>


<th>

Expected Delivery Date

</th>


<th>

Status

</th>


<th>

Action

</th>


</tr>


</thead>


<tbody
    id="recentOrdersData"
>
</tbody>


</table>


</div>


</section>


<!-- =====================================================
     BOTTOM CARDS
====================================================== -->

<section class="bottom-cards">


<!-- HM CHARGE -->

<div class="bottom-card">


<i class="bi bi-cash-coin"></i>


<h3>

HM Charge

</h3>


<a href="hm_charge.php">

View

</a>


</div>


<!-- BILLING -->

<div class="bottom-card">


<i class="bi bi-receipt"></i>


<h3>

Billing

</h3>


<a href="billing.php">

View

</a>


</div>


<!-- PROFIT & LOSS -->

<div class="bottom-card">


<i class="bi bi-graph-up-arrow"></i>


<h3>

Profit & Loss

</h3>


<a href="profit_loss.php">

View

</a>


</div>


<!-- SETTINGS -->

<div class="bottom-card">


<i class="bi bi-gear"></i>


<h3>

Settings

</h3>


<a href="settings.php">

View

</a>


</div>


</section>


</main>


</div>


<script>

/* =========================================================
   PREVENT DASHBOARD FROM GOING BACK
========================================================= */

(function () {

    /*
       Create an extra Dashboard history entry.
       When Back is pressed, the browser moves to
       the previous Dashboard history entry instead
       of returning to Login.
    */

    history.pushState(
        { dashboardGuard: true },
        "",
        location.href
    );


    /*
       When the Back button is pressed, immediately
       create the Dashboard state again.
    */

    window.addEventListener(
        "popstate",
        function () {

            history.pushState(
                { dashboardGuard: true },
                "",
                location.href
            );

        }
    );


    /*
       Protect the Dashboard if the browser restores
       the page from its back/forward cache.
    */

    window.addEventListener(
        "pageshow",
        function (event) {

            if (event.persisted) {

                history.pushState(
                    { dashboardGuard: true },
                    "",
                    location.href
                );

            }

        }
    );

})();


/* =========================================================
   ACCOUNT DROPDOWN
========================================================= */

function toggleAccountMenu()
{

    const menu =
        document.querySelector(
            ".account-menu"
        );


    if (!menu)
    {
        return;
    }


    const button =
        menu.querySelector(
            ".account-button"
        );


    const isOpen =
        menu.classList.toggle(
            "open"
        );


    if (button)
    {

        button.setAttribute(
            "aria-expanded",
            isOpen
                ? "true"
                : "false"
        );

    }

}


/* =========================================================
   CLOSE ACCOUNT DROPDOWN
   WHEN CLICKING OUTSIDE
========================================================= */

document.addEventListener(
    "click",
    function (event)
    {

        const menu =
            document.querySelector(
                ".account-menu"
            );


        if (!menu)
        {
            return;
        }


        if (!menu.contains(event.target))
        {

            menu.classList.remove(
                "open"
            );


            const button =
                menu.querySelector(
                    ".account-button"
                );


            if (button)
            {

                button.setAttribute(
                    "aria-expanded",
                    "false"
                );

            }

        }

    }
);


/* =========================================================
   ORDERS DROPDOWN
========================================================= */

function toggleOrders()
{

    var submenu =
        document.getElementById(
            "ordersSubmenu"
        );


    var arrow =
        document.getElementById(
            "orderArrow"
        );


    if (!submenu || !arrow)
    {
        return;
    }


    submenu.classList.toggle(
        "show"
    );


    arrow.classList.toggle(
        "bi-chevron-down"
    );


    arrow.classList.toggle(
        "bi-chevron-up"
    );

}


/* =========================================================
   LOAD RECENT ORDERS
========================================================= */

function loadRecentOrders()
{

    fetch(
        "recent_orders.php"
    )

    .then(
        function (response)
        {

            return response.text();

        }
    )

    .then(
        function (data)
        {

            const tableBody =
                document.getElementById(
                    "recentOrdersData"
                );


            if (tableBody)
            {

                tableBody.innerHTML =
                    data;

            }

        }
    )

    .catch(
        function (error)
        {

            console.log(
                "Recent orders error:",
                error
            );

        }
    );

}


/* =========================================================
   LOAD RECENT ORDERS WHEN PAGE OPENS
========================================================= */

loadRecentOrders();


/* =========================================================
   AUTO REFRESH EVERY 5 SECONDS
========================================================= */

setInterval(
    loadRecentOrders,
    5000
);

</script>

<script>
window.addEventListener("pageshow", function (event) {
    if (event.persisted) {
        window.location.reload();
    }
});
</script>

</body>

</html>