<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Receipt</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body { background: #f4f6f9; font-family: "Segoe UI", Roboto, Arial, sans-serif; }
        .receipt-container { max-width: 900px; margin: 40px auto; background: #fff; border-radius: 12px; padding: 35px 50px; box-shadow: 0 5px 25px rgba(0,0,0,0.1); }
        .receipt-header { display: flex; align-items: center; justify-content: space-between; border-bottom: 3px solid #ff4040; padding-bottom: 15px; margin-bottom: 25px; }
        .receipt-header img { height: 70px; }
        .receipt-header h2 { color: #ff4040; font-weight: 700; font-size: 1.8rem; text-transform: uppercase; }
        h5 { color: #333; font-weight: 600; margin-top: 25px; margin-bottom: 10px; }
        .line { border-bottom: 2px dashed #ccc; margin: 15px 0; }
        .table th { background-color: #f8f9fa; font-weight: 600; }
        .table td, .table th { vertical-align: middle !important; font-size: 15px; }
        .summary-total { font-weight: 700; font-size: 1.1rem; color: #ff4040; }
        .footer-note { text-align: center; color: #666; font-size: 0.9rem; margin-top: 25px; border-top: 1px dashed #ccc; padding-top: 10px; }
        .btn-print { background: linear-gradient(135deg, #ff4040, #a60000); color: #fff; border: none; }
        .btn-print:hover { background: linear-gradient(135deg, #a60000, #ff4040); }
        .member-table th { background: #f9f9f9; }
        .subheading { color: #ff4040; font-weight: 600; }
    </style>
</head>
<body>

<div class="receipt-container">
    <div class="receipt-header">
        <div>
            <img src="<?php echo base_url('assets/Images/timeersbadmintonacademy_logo.jpg'); ?>" alt="Academy Logo">
        </div>
        <div class="text-right">
            <h2>Payment Receipt</h2>
            <p class="mb-0"><strong>Date:</strong> <span id="receiptDate"></span></p>
        </div>
    </div>

    <!-- Dynamic Receipt Content -->
    <div id="receiptContent"></div>

    <div class="text-center mt-4">
        <button class="btn btn-print px-4" onclick="window.print()"><i class="fas fa-print mr-2"></i>Print Receipt</button>
        <a href="<?php echo base_url('superadmin/memberRegistration'); ?>" class="btn btn-secondary ml-2 px-4">Back</a>
    </div>

    <div class="footer-note">
        <p>Thank you for joining <strong>Timeers Badminton Academy</strong>!<br>
        This is a computer-generated receipt and does not require a signature.</p>
    </div>
</div>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const data = JSON.parse(sessionStorage.getItem('receiptPayload'));
    document.getElementById("receiptDate").textContent = new Date().toLocaleDateString();

    const content = document.getElementById("receiptContent");
    let html = "";

    // ✅ GROUP RECEIPT
    if (data.group) {
        html += `
            <h5>Group Details</h5>
            <table class="table table-bordered">
                <tr><th>Group ID</th><td>${data.group_id}</td></tr>
                <tr><th>Center ID</th><td>${data.venue_id}</td></tr>
                <tr><th>Court ID</th><td>${data.court_id}</td></tr>
                <tr><th>Slot ID</th><td>${data.slot_id}</td></tr>
                <tr><th>Staff ID</th><td>${data.staff_id}</td></tr>
                <tr><th>Plan ID</th><td>${data.plan_id}</td></tr>
                <tr><th>Plan Duration</th><td>${data.plan_start_date} → ${data.plan_end_date}</td></tr>
            </table>

            <h5>Group Members</h5>
        `;

        data.members.forEach((member, i) => {
            html += `
                <div class="mt-3">
                    <h6 class="subheading">Member ${i+1}: ${member.name}</h6>
                    <table class="table table-bordered member-table">
                        <tr><th>Email</th><td>${member.email}</td></tr>
                        <tr><th>Phone</th><td>${member.phone}</td></tr>
                        <tr><th>Gender</th><td>${member.gender}</td></tr>
                        <tr><th>DOB</th><td>${member.dob}</td></tr>
                        <tr><th>Address</th><td>${member.address}</td></tr>
                    </table>
            `;

            if (member.facilities && member.facilities.length > 0) {
                html += `
                    <table class="table table-bordered">
                        <thead><tr><th>Facility ID</th><th>Rent</th><th>Start → End</th></tr></thead>
                        <tbody>
                        ${member.facilities.map(f => `
                            <tr><td>${f.id}</td><td>₹${f.rent}</td><td>${f.start_date} → ${f.end_date}</td></tr>
                        `).join("")}
                        </tbody>
                    </table>
                `;
            } else {
                html += `<p class="text-muted ml-3">No facilities selected</p>`;
            }
            html += `</div>`;
        });

        html += `
            <h5>Payment Summary</h5>
            <table class="table table-bordered">
                <tr><th>Invoice ID</th><td>${data.invoice_id}</td></tr>
                <tr><th>Payment Type</th><td>${data.payment_type}</td></tr>
                <tr><th>Plan Fees (per member)</th><td>₹${data.plan_fees_per_member}</td></tr>
                <tr><th>Total Plan Fees</th><td>₹${data.total_plan_fees}</td></tr>
                <tr><th class="summary-total">Total Amount</th><td class="summary-total">₹${data.total_amount}</td></tr>
            </table>
        `;

        if (data.installments?.length > 0) {
            html += `
                <h5>Installment Plan</h5>
                <table class="table table-bordered">
                    <thead><tr><th>#</th><th>Amount</th><th>Due Date</th></tr></thead>
                    <tbody>
                        ${data.installments.map((inst, i) => `
                            <tr><td>${i+1}</td><td>₹${inst.amount}</td><td>${inst.due_date}</td></tr>
                        `).join("")}
                    </tbody>
                </table>
            `;
        }
    }

    // ✅ INDIVIDUAL RECEIPT
    else {
        html += `
            <h5>Personal Details</h5>
            <table class="table table-bordered">
                <tr><th>Name</th><td>${data.name}</td></tr>
                <tr><th>Email</th><td>${data.email}</td></tr>
                <tr><th>Phone</th><td>${data.phone}</td></tr>
                <tr><th>Gender</th><td>${data.gender}</td></tr>
                <tr><th>DOB</th><td>${data.dob}</td></tr>
                <tr><th>Address</th><td>${data.address}</td></tr>
            </table>

            <h5>Plan Details</h5>
            <table class="table table-bordered">
                <tr><th>Plan ID</th><td>${data.plan_id}</td></tr>
                                <tr><th>Staff ID</th><td>${data.staff_id}</td></tr>

                <tr><th>Start Date</th><td>${data.plan_start_date}</td></tr>
                <tr><th>End Date</th><td>${data.plan_end_date}</td></tr>
                <tr><th>Plan Fees</th><td>₹${data.plan_fees}</td></tr>
            </table>

            <h5>Facility Details</h5>
            <table class="table table-bordered">
                <thead><tr><th>Facility ID</th><th>Rent</th><th>Start → End</th></tr></thead>
                <tbody>
                    ${data.facilities?.length > 0 ? 
                        data.facilities.map(f => `<tr><td>${f.id}</td><td>₹${f.rent}</td><td>${f.start_date} → ${f.end_date}</td></tr>`).join("")
                        : `<tr><td colspan="3" class="text-center text-muted">No facilities selected</td></tr>`}
                </tbody>
            </table>

            <h5>Payment Summary</h5>
            <table class="table table-bordered">
                <tr><th>Invoice ID</th><td>${data.invoice_id}</td></tr>
                <tr><th>Payment Type</th><td>${data.payment_type}</td></tr>
                <tr><th class="summary-total">Total Amount</th><td class="summary-total">₹${data.total_amount}</td></tr>
            </table>
        `;
    }

    content.innerHTML = html;

    // ✅ Auto-send receipt via email (optional)
    fetch("<?php echo base_url('ReceiptController/sendReceiptEmail'); ?>", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "receiptData=" + encodeURIComponent(JSON.stringify(data))
    })
    .then(res => res.json())
    .then(resp => console.log("Email:", resp))
    .catch(err => console.error("Email send error:", err));
});
</script>
</body>
</html>
