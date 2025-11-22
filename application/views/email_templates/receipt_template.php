<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Receipt</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; }
        .container { max-width: 800px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; }
        h2 { color: #ff4040; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>
<div class="container">
    <h2>Payment Receipt</h2>
    <p><strong>Date:</strong> <?= date('d-m-Y') ?></p>
    
    <h4>Personal Details</h4>
    <table>
        <tr><th>Name</th><td><?= $name ?></td></tr>
        <tr><th>Email</th><td><?= $email ?></td></tr>
        <tr><th>Phone</th><td><?= $phone ?></td></tr>
        <tr><th>Gender</th><td><?= $gender ?></td></tr>
        <tr><th>DOB</th><td><?= $dob ?></td></tr>
        <tr><th>Address</th><td><?= $address ?></td></tr>
    </table>

    <h4>Plan Details</h4>
    <table>
        <tr><th>Plan ID</th><td><?= $plan_id ?></td></tr>
        <tr><th>Start Date</th><td><?= $plan_start_date ?></td></tr>
        <tr><th>End Date</th><td><?= $plan_end_date ?></td></tr>
        <tr><th>Fees</th><td>₹<?= $plan_fees ?></td></tr>
    </table>

    <h4>Payment Summary</h4>
    <table>
        <tr><th>Invoice ID</th><td><?= $invoice_id ?></td></tr>
        <tr><th>Payment Type</th><td><?= $payment_type ?></td></tr>
        <tr><th>Total Amount</th><td><strong>₹<?= $total_amount ?></strong></td></tr>
    </table>

    <p style="text-align:center; font-size:0.9rem; color:#555;">
        Thank you for joining <strong>Timeers Badminton Academy</strong>!<br>
        This is a system-generated receipt and does not require a signature.
    </p>
</div>
</body>
</html>
