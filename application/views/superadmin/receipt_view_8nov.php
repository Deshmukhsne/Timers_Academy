<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Receipt - <?php echo $invoice_id; ?></title>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f7f7f7; font-family: 'Segoe UI', sans-serif; }
.receipt-container { background:white; max-width:800px; margin:40px auto; padding:30px; border-radius:10px; box-shadow:0 0 15px rgba(0,0,0,0.1); }
.header { text-align:center; margin-bottom:30px; }
.header h2 { color:#333; }
.table td, .table th { padding:8px !important; }
.total-row { font-weight:bold; font-size:1.1em; }
.footer { text-align:center; margin-top:30px; font-size:0.9em; color:#555; }
.btn-print { float:right; }
hr { border-top:2px solid #eee; }
</style>
</head>
<body>
<div class="receipt-container">
    <div class="header">
        <h2>Membership Receipt</h2>
        <p><strong>Invoice ID:</strong> <?php echo $invoice_id; ?> &nbsp; | &nbsp;
           <strong>Date:</strong> <?php echo $invoice_date; ?></p>
    </div>

    <h5>Member Details</h5>
    <table class="table table-bordered">
        <tr><th>Name</th><td><?php echo $member_name; ?></td></tr>
        <tr><th>Email</th><td><?php echo $member_email; ?></td></tr>
        <tr><th>Phone</th><td><?php echo $member_phone; ?></td></tr>
        <tr><th>Gender</th><td><?php echo $member_gender; ?></td></tr>
        <tr><th>Address</th><td><?php echo $member_address; ?></td></tr>
    </table>

    <h5>Plan & Facility Details</h5>
    <table class="table table-bordered">
        <tr><th>Plan</th><td><?php echo $plan_name; ?></td></tr>
        <tr><th>Start Date</th><td><?php echo $plan_start; ?></td></tr>
        <tr><th>End Date</th><td><?php echo $plan_end; ?></td></tr>
        <tr><th>Facility</th><td><?php echo $facility_names ?: 'N/A'; ?></td></tr>
    </table>

    <h5>Payment Summary</h5>
    <table class="table table-bordered">
        <tr><th>Payment Type</th><td><?php echo $payment_type; ?></td></tr>
        <tr><th>Plan Fees</th><td>₹ <?php echo number_format($plan_fees, 2); ?></td></tr>
        <tr><th>Facility Fees</th><td>₹ <?php echo number_format($facility_fees, 2); ?></td></tr>
        <tr><th>Discount</th><td>₹ <?php echo number_format($discount, 2); ?></td></tr>
        <tr class="total-row"><th>Total Amount</th><td>₹ <?php echo number_format($total_amount, 2); ?></td></tr>
    </table>

    <?php if (!empty($installments)) { ?>
    <h5>Installment Schedule</h5>
    <table class="table table-bordered">
        <thead class="thead-light">
            <tr><th>#</th><th>Amount (₹)</th><th>Due Date</th><th>Status</th></tr>
        </thead>
        <tbody>
            <?php foreach($installments as $i => $inst) { ?>
                <tr>
                    <td><?php echo $i+1; ?></td>
                    <td><?php echo number_format($inst['amount'], 2); ?></td>
                    <td><?php echo $inst['due_date']; ?></td>
                    <td><?php echo ucfirst($inst['status']); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <?php } ?>

    <div class="footer">
        <p>Thank you for registering with <strong>Timers Badminton Academy</strong>!</p>
        <button class="btn btn-primary btn-print" onclick="window.print()">Print Receipt</button>
    </div>
</div>
</body>
</html>
