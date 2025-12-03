<?php
// Function to format currency (Reusing from Admin example)
function formatCurrency($amount) {
    return '$' . number_format($amount, 2);
}

// --- SIMULATED AGENT DATA ---
// Agent Sarah Johnson's fixed commission rate, set by Admin
$AGENT_RATE = 0.025; // 2.5%

// 10 Example Referrals specific to Sarah Johnson (simulated DB fetch)
$AGENT_REFERRALS = [
    // [Client, Price, Status, Date, Notes]
    ['Smith Family', 450000, 'Closed', '2025-10-15', 'Final payment processed.'],
    ['Garcia Estate', 610000, 'Closed', '2025-12-03', 'High-value sale.'],
    ['Nguyen Home', 285000, 'Pending', '2025-12-10', 'Waiting for appraisal.'],
    ['Wilson Estate', 750000, 'Pending', '2025-12-01', 'Large deal in escrow.'],
    ['Johnson Co', 399000, 'Closed', '2025-12-05', 'Final documentation signed.'],
    ['Peters Family', 520000, 'Pending', '2025-11-20', 'Client pre-approved.'],
    ['Clark Group', 350000, 'Closed', '2025-11-01', 'Standard close.'],
    ['Baker Trust', 680000, 'Pending', '2025-10-25', 'Mortgage application submitted.'],
    ['Davis Residence', 410000, 'Closed', '2025-09-15', 'Oldest closed deal.'],
    ['Lee Property', 290000, 'Cancelled', '2025-10-01', 'Client decided to wait.'],
];

$total_referrals = count($AGENT_REFERRALS);
$total_closed_sales_value = 0;
$total_earned_commission = 0;
$total_potential_commission = 0;
$closed_count = 0;

foreach ($AGENT_REFERRALS as $ref) {
    $commission = $ref[1] * $AGENT_RATE;
    if ($ref[2] === 'Closed') {
        $total_closed_sales_value += $ref[1];
        $total_earned_commission += $commission;
        $closed_count++;
    } elseif ($ref[2] === 'Pending') {
        $total_potential_commission += $commission;
    }
}

// Start HTML Output
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Dashboard - Sarah Johnson</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f4f9; color: #333; }
        .navbar-brand img { max-height: 40px; }
        .logo-text { font-family: 'serif'; font-weight: 300; font-size: 1.5rem; color: #333; }
        .summary-card { padding: 25px; border-radius: 8px; color: white; margin-bottom: 20px; text-align: center; }
        .summary-card h3 { font-size: 1rem; opacity: 0.8; margin-bottom: 0.5rem; }
        .summary-card p { font-size: 2.2rem; font-weight: bold; margin: 0; }
        .table-commission th { background-color: #007bff; color: white; }
        .table-success td { font-weight: bold; }
        .table-warning td { font-style: italic; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="https://storage.googleapis.com/msgsndr/lCCYZYAt0A3lrIKHRoNm/media/69303b150b0f9d33325c1eea.jpeg" alt="Logo" class="me-2">
                <span class="logo-text">Referral Agent Portal</span>
            </a>
            <div class="d-flex ms-auto">
                <span class="navbar-text me-3">Welcome, **Sarah Johnson**</span>
                <a class="btn btn-outline-danger" href="agent_login.html">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1 class="mb-4 text-primary">💰 My Commission Dashboard</h1>
        
        <div class="alert alert-info" role="alert">
            Your fixed commission rate is: **<?php echo $AGENT_RATE * 100 . '%'; ?>**. This rate is set by the Admin.
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="summary-card bg-success">
                    <h3>Total Commission Earned (Closed)</h3>
                    <p><?php echo formatCurrency($total_earned_commission); ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-card bg-warning text-dark">
                    <h3>Potential Commission (Pending)</h3>
                    <p><?php echo formatCurrency($total_potential_commission); ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-card bg-info">
                    <h3>Total Referrals Submitted</h3>
                    <p><?php echo $total_referrals; ?> (<?php echo $closed_count; ?> Closed)</p>
                </div>
            </div>
        </div>

        <h2 class="mt-4 mb-3">Referral History Details</h2>
        
        <div class="bg-white p-3 rounded shadow-sm">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Client Name</th>
                        <th>Sale Price</th>
                        <th>Status</th>
                        <th>Commission Rate</th>
                        <th>Commission Amount</th>
                        <th>Sale Date</th>
                        <th>Admin Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    foreach ($AGENT_REFERRALS as $ref): 
                        $price = $ref[1];
                        $status = $ref[2];
                        $commission = $price * $AGENT_RATE;
                        
                        $row_class = match($status) {
                            'Closed' => 'table-success',
                            'Pending' => 'table-warning',
                            'Cancelled' => 'table-danger',
                            default => ''
                        };
                    ?>
                    <tr class="<?php echo $row_class; ?>">
                        <td><?php echo $ref[0]; ?></td>
                        <td><?php echo formatCurrency($price); ?></td>
                        <td>**<?php echo $status; ?>**</td>
                        <td><?php echo $AGENT_RATE * 100 . '%'; ?></td>
                        <td>
                            <?php 
                                // Only display the earned amount if closed
                                if ($status === 'Closed') {
                                    echo formatCurrency($commission);
                                } elseif ($status === 'Pending') {
                                    echo '(Pot. ' . formatCurrency($commission) . ')';
                                } else {
                                    echo formatCurrency(0);
                                }
                            ?>
                        </td>
                        <td><?php echo $ref[3]; ?></td>
                        <td>
                            <span class="badge bg-secondary"><?php echo $ref[4]; ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>