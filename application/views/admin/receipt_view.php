<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Receipt</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
        body {
            background: #f4f6f9;
            font-family: "Segoe UI", Roboto, Arial, sans-serif;
        }

        .receipt-container {
            max-width: 850px;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            padding: 35px 50px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
        }

        .receipt-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px solid #ff4040;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .receipt-header img {
            height: 70px;
        }

        .receipt-header h2 {
            color: #ff4040;
            font-weight: 700;
            font-size: 1.8rem;
            text-transform: uppercase;
        }

        h5 {
            color: #333;
            font-weight: 600;
            margin-top: 25px;
            margin-bottom: 10px;
        }

        .line {
            border-bottom: 2px dashed #ccc;
            margin: 15px 0;
        }

        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        .table td, .table th {
            vertical-align: middle !important;
            font-size: 15px;
        }

        .summary-total {
            font-weight: 700;
            font-size: 1.1rem;
            color: #ff4040;
        }

        .footer-note {
            text-align: center;
            color: #666;
            font-size: 0.9rem;
            margin-top: 25px;
            border-top: 1px dashed #ccc;
            padding-top: 10px;
        }

        .btn-print {
            background: linear-gradient(135deg, #ff4040, #a60000);
            color: #fff;
            border: none;
        }

        .btn-print:hover {
            background: linear-gradient(135deg, #a60000, #ff4040);
        }
    </style>
</head>
<body>

<div class="receipt-container">

    <!-- Header with Logo and Title -->
    <div class="receipt-header">
        <div>
            <img src="<?php echo base_url('assets/Images/timeersbadmintonacademy_logo.jpg'); ?>" alt="Academy Logo">
        </div>
        <div class="text-right">
            <h2>Payment Receipt</h2>
            <p class="mb-0"><strong>Date:</strong> <span id="receiptDate"></span></p>
        </div>
    </div>

    <!-- Personal Details -->
    <h5>Personal Details</h5>
    <table class="table table-bordered">
        <tbody id="personalDetails"></tbody>
    </table>

    <!-- Plan Details -->
    <h5>Plan Details</h5>
    <table class="table table-bordered">
        <tbody id="planDetails"></tbody>
    </table>

    <!-- Facility Details -->
    <h5>Facility Details</h5>
    <table class="table table-bordered">
        <tbody id="facilityDetails"></tbody>
    </table>

    <!-- Payment Summary -->
    <h5>Payment Summary</h5>
    <table class="table table-bordered">
        <tbody id="paymentSummary"></tbody>
    </table>

    <!-- Buttons -->
    <div class="text-center mt-4">
        <button class="btn btn-print px-4" onclick="window.print()"><i class="fas fa-print mr-2"></i>Print Receipt</button>
        <a href="<?php echo base_url('superadmin/memberRegistration'); ?>" class="btn btn-secondary ml-2 px-4">Back</a>
    </div>

    <!-- Footer -->
    <div class="footer-note">
        <p>Thank you for joining <strong>Timeers Badminton Academy</strong>!<br>
        This is a computer-generated receipt and does not require a signature.</p>
    </div>

</div>

<!-- JS Section -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script>
    // ✅ Declare data only once
    const data = JSON.parse(sessionStorage.getItem('receiptPayload'));

    document.getElementById("receiptDate").textContent = new Date().toLocaleDateString();

    // Personal Details
    const pd = document.getElementById("personalDetails");
    pd.innerHTML = `
        <tr><th>Name</th><td>${data.name || 'N/A'}</td></tr>
        <tr><th>Email</th><td>${data.email || 'N/A'}</td></tr>
        <tr><th>Phone</th><td>${data.phone || 'N/A'}</td></tr>
        <tr><th>Gender</th><td>${data.gender || 'N/A'}</td></tr>
        <tr><th>DOB</th><td>${data.dob || 'N/A'}</td></tr>
        <tr><th>Address</th><td>${data.address || 'N/A'}</td></tr>
    `;

    // Plan Details
    const pl = document.getElementById("planDetails");
    pl.innerHTML = `
        <tr><th>Plan ID</th><td>${data.plan_id || 'N/A'}</td></tr>
        <tr><th>Start Date</th><td>${data.plan_start_date || 'N/A'}</td></tr>
        <tr><th>End Date</th><td>${data.plan_end_date || 'N/A'}</td></tr>
        <tr><th>Fees</th><td>₹${data.plan_fees || 0}</td></tr>
    `;

    // Facility Details
    const fc = document.getElementById("facilityDetails");
    if (data.facilities && data.facilities.length > 0) {
        data.facilities.forEach(f => {
            fc.innerHTML += `<tr>
                <td>${f.id}</td>
                <td>₹${f.rent}</td>
                <td>${f.start_date} → ${f.end_date}</td>
            </tr>`;
        });
    } else {
        fc.innerHTML = `<tr><td colspan="3" class="text-center text-muted">No facilities selected</td></tr>`;
    }

    // Payment Summary
    const pay = document.getElementById("paymentSummary");
    pay.innerHTML = `
        <tr><th>Invoice ID</th><td>${data.invoice_id}</td></tr>
        <tr><th>Payment Type</th><td>${data.payment_type}</td></tr>
        <tr><th class="summary-total">Total Amount</th><td class="summary-total">₹${data.total_amount}</td></tr>
    `;

    // ✅ Send email automatically after showing receipt
    fetch("<?php echo base_url('ReceiptController/sendReceiptEmail'); ?>", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "receiptData=" + encodeURIComponent(JSON.stringify(data))
    })
    .then(res => res.json())
    .then(response => {
        if (response.status === "success") {
            console.log("✅ " + response.message);
        } else {
            console.error("❌ Email failed: ", response.message);
        }
    })
    .catch(err => console.error("Error:", err));
</script>

</body>
</html>
