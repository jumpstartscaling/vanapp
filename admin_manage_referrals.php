<?php
include 'header.php';

// --- 10 EXAMPLE AGENT DATA POINTS FOR TABLE DISPLAY ---
$agents = [
    [101, 'Sarah Johnson', 'sarah@mail.com', 0.025, 4, formatCurrency(30750), 3],
    [102, 'David Lee', 'david@mail.com', 0.030, 4, formatCurrency(40500), 3],
    [103, 'Emily Chen', 'emily@mail.com', 400, 0.020, formatCurrency(0), 0], // New agent with no closed deals
    [104, 'Michael B.', 'mike@mail.com', 0.022, 2, formatCurrency(12000), 1],
    [105, 'Jessica P.', 'jessica@mail.com', 0.028, 1, formatCurrency(8400), 1],
    [106, 'Ryan T.', 'ryan@mail.com', 0.020, 0, formatCurrency(0), 0],
    [107, 'Vanessa C.', 'vanessa@mail.com', 0.025, 3, formatCurrency(20000), 2],
    [108, 'Alex K.', 'alex@mail.com', 0.032, 1, formatCurrency(16000), 1],
    [109, 'Laura M.', 'laura@mail.com', 0.021, 5, formatCurrency(35000), 4],
    [110, 'Chris Z.', 'chris@mail.com', 0.027, 2, formatCurrency(15000), 1],
];

generate_admin_header('Manage Agents');
?>

<h1 class="mb-4">👤 Agent Accounts & Commission Rates</h1>

<div class="row">
    <div class="col-md-12">
        <div class="content-section bg-white">
            <table class="table table-striped table-hover table-commission">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Commission Rate</th>
                        <th>Total Referrals</th>
                        <th>Closed Referrals</th>
                        <th>Total Commission Paid</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($agents as $agent): ?>
                    <tr>
                        <td><?php echo $agent[0]; ?></td>
                        <td><?php echo $agent[1]; ?></td>
                        <td><?php echo $agent[2]; ?></td>
                        <td>**<?php echo $agent[3] * 100 . '%'; ?>**</td>
                        <td><?php echo $agent[4]; ?></td>
                        <td><?php echo $agent[6]; ?></td>
                        <td><?php echo $agent[5]; ?></td>
                        <td>
                            <button class="btn btn-sm btn-primary">Edit/Set Rate</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php generate_admin_footer(); ?>