<?php
include 'header.php';
generate_admin_header('Add New Agent');
?>

<h1 class="mb-4">👥 Add New Referral Agent</h1>

<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="content-section bg-light">
            <form action="#" method="POST"> <div class="mb-3">
                    <label for="agent_name" class="form-label fw-bold">Agent Full Name:</label>
                    <input type="text" id="agent_name" name="agent_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="agent_email" class="form-label fw-bold">Email (Login):</label>
                    <input type="email" id="agent_email" name="agent_email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label fw-bold">Initial Password:</label>
                    <input type="text" id="password" name="password" class="form-control" value="Welcome123" required>
                    <div class="form-text">Agents can change this after first login.</div>
                </div>
                <div class="mb-3">
                    <label for="commission_rate" class="form-label fw-bold">Default Commission Rate (%)</label>
                    <input type="number" id="commission_rate" name="commission_rate" class="form-control" step="0.1" min="0" max="10" placeholder="e.g., 2.5" required>
                </div>
                <button type="submit" class="btn btn-info mt-3">Create Agent Account</button>
            </form>
        </div>
    </div>
</div>

<?php generate_admin_footer(); ?>