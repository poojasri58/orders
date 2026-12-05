<?php
require_once __DIR__ . '/auth_guard.php';
include 'db.php';

$result = mysqli_query($conn, "SELECT * FROM customers");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BVR Brothers - Customers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --emerald: #063c32;
            --emerald-dark: #022b24;
            --gold: #d9a441;
            --gold-light: #e8c978;
            --ivory: #faf7ef;
            --text: #24332f;
            --muted: #71807b;
            --border: #ded8ca;
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 34px;
            background: radial-gradient(circle at 10% 0%, rgba(217,164,65,.08), transparent 28%),
                        linear-gradient(135deg, #f8f5ed 0%, #f1ede2 100%);
            color: var(--text);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .container-box {
            max-width: 1500px;
            margin: 0 auto;
            padding: 28px;
            background: rgba(255,255,255,.96);
            border: 1px solid rgba(217,164,65,.25);
            border-radius: 18px;
            box-shadow: 0 14px 40px rgba(2,43,36,.10);
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border);
        }

        .page-title {
            margin: 0;
            color: var(--emerald);
            font-family: Georgia, "Times New Roman", serif;
            font-size: 30px;
            font-weight: 600;
        }

        .page-title i { margin-right: 8px; color: var(--gold); }
        .header-actions { display: flex; flex-wrap: wrap; gap: 10px; }

        .btn { border-radius: 9px; }
        .btn-dashboard {
            color: #fff;
            background: var(--emerald);
            border-color: var(--emerald);
        }
        .btn-dashboard:hover { color: #fff; background: var(--emerald-dark); border-color: var(--emerald-dark); }
        .btn-add {
            color: var(--emerald-dark);
            background: linear-gradient(135deg, var(--gold-light), var(--gold));
            border-color: var(--gold);
            font-weight: 600;
        }
        .btn-add:hover { color: var(--emerald-dark); background: var(--gold-light); border-color: var(--gold-light); }

        .table-wrap { overflow-x: auto; border: 1px solid var(--border); border-radius: 12px; }
        .table { min-width: 950px; margin: 0; vertical-align: middle; }
        .table > :not(caption) > * > * { padding: 12px; border-color: var(--border); }
        .table thead th {
            color: #fff;
            background: var(--emerald);
            border-color: #0b4a3d;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }
        .table tbody tr:nth-child(even) > * { background-color: #fbfaf5; }
        .table tbody tr:hover > * { background-color: #f5efdf; }
        .action-buttons { display: flex; gap: 7px; white-space: nowrap; }

        @media (max-width: 700px) {
            body { padding: 16px; }
            .container-box { padding: 20px 16px; border-radius: 14px; }
            .page-header { align-items: flex-start; flex-direction: column; }
            .page-title { font-size: 26px; }
        }
    </style>
</head>
<body>
    <main class="container-box">
        <header class="page-header">
            <h1 class="page-title"><i class="bi bi-people-fill"></i>Customers</h1>
            <div class="header-actions">
                <a href="<?php echo htmlspecialchars($dashboardUrl, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-dashboard"><i class="bi bi-grid me-1"></i>Dashboard</a>
                <a href="add_customer.php" class="btn btn-add"><i class="bi bi-person-plus me-1"></i>Add Customer</a>
            </div>
        </header>

        <div class="table-wrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Client ID</th>
                        <th>Client Name</th>
                        <th>Branch</th>
                        <th>Address</th>
                        <th>Pincode</th>
                        <th>GST</th>
                        <th>Registration No</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['client_id']; ?></td>
                        <td><?php echo $row['client_name']; ?></td>
                        <td><?php echo $row['branch_name']; ?></td>
                        <td><?php echo $row['address']; ?></td>
                        <td><?php echo $row['pincode']; ?></td>
                        <td><?php echo $row['gst']; ?></td>
                        <td><?php echo $row['registration_number']; ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="edit_customer.php?id=<?php echo $row['client_id']; ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
                                <a href="delete_customer.php?id=<?php echo $row['client_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete Customer?')"><i class="bi bi-trash me-1"></i>Delete</a>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
