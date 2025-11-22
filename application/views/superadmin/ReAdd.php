<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Member Registrations</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/jpg" sizes="32x32" href="<?php echo base_url('assets/Images/timeersbadmintonacademy_logo.jpg'); ?>">
    <style>
        :root {
            --accent: #ff4040;
            --accent-dark: #470000;
            --muted: #f4f6f8;
            --text-dark: #111111;
            --text-light: #ffffff;
        }

        body {
            background-color: var(--muted) !important;
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial !important;
            overflow-x: hidden;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 250px;
            background-color: #333;
            color: white;
            padding-top: 20px;
            z-index: 1000;
        }

        .sidebar.minimized {
            width: 60px;
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 250px;
            right: 0;
            padding: 10px;
            transition: left 0.3s ease-in-out, width 0.3s ease-in-out;
            background: white;
            z-index: 999;
        }

        .navbar.sidebar-minimized {
            left: 60px;
        }

        .content-wrapper {
            margin-left: 250px;
            padding: 10px 20px 20px 20px;
            transition: margin-left 0.3s ease-in-out;
        }

        .content-wrapper.minimized {
            margin-left: 60px;
        }

        .card {
            border: none;
            box-shadow: 0px 2px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .card-header {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%) !important;
            color: var(--text-light) !important;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }

        .form-control.is-invalid {
            border-color: var(--accent);
        }

        .invalid-feedback {
            color: var(--accent);
            display: block;
        }

        label {
            font-weight: 500;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%) !important;
            border: none !important;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        i.fas,
        i.far,
        i.fab {
            color: var(--accent) !important;
        }

        .nav-tabs .nav-link {
            color: var(--text-dark);
            font-weight: 500;
        }

        .nav-tabs .nav-link.active {
            color: var(--accent);
            border-bottom: 3px solid var(--accent);
        }

        .court-slot-block,
        .plan-block,
        .facility-block {
            border: 2px solid var(--accent);
            border-radius: 12px;
            padding: 15px 20px;
            margin-bottom: 15px;
            background: #fff;
            box-shadow: 0 4px 12px rgba(255, 64, 64, 0.15);
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
            flex: 1 1 22%;
            box-sizing: border-box;
            cursor: pointer;
        }

        .court-slot-block:hover,
        .plan-block:hover,
        .facility-block:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 20px rgba(255, 64, 64, 0.25);
            border-color: #ff0000;
        }

        .court-slot-block h5,
        .plan-block h5,
        .facility-block h5 {
            font-size: 1.05rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--accent);
        }

        .court-slot-block h5 small,
        .plan-block h5 small,
        .facility-block h5 small {
            color: #555;
            font-weight: 400;
        }

        .court-slot-block p,
        .plan-block p,
        .facility-block p {
            font-size: 0.9rem;
            color: #333;
        }

        #courtSlotsView,
        #facilityPreview,
        #slotPreview,
        #planPreview,
        #planSelection,
        #facilitySelection {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .slot-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .slot-box,
        .plan-box,
        .facility-box {
            min-width: 80px;
            padding: 6px 12px;
            border-radius: 8px;
            background: linear-gradient(135deg, #e6ffe6, #ccffcc);
            border: 1px solid #28a745;
            font-size: 0.85rem;
            color: #2c3e50;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .slot-box:hover,
        .plan-box:hover,
        .facility-box:hover {
            background: linear-gradient(135deg, #ccffcc, #b2f2b2);
            transform: scale(1.05);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
        }

        .slot-box.selected,
        .plan-box.selected,
        .facility-box.selected {
            background: linear-gradient(135deg, #ffcccc, #ff9999);
            border: 1px solid var(--accent);
        }

        .plan-block.selected,
        .facility-block.selected {
            background: linear-gradient(135deg, #fff5f5, #ffe6e6);
            border: 2px solid var(--accent-dark);
        }

        .payment-summary {
            background-color: var(--muted);
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
        }

        .payment-summary .row {
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }

        .payment-summary .total {
            font-weight: bold;
            font-size: 1.1rem;
            color: var(--accent);
        }

        .installment-details {
            background-color: #fff;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
            border: 1px solid #ddd;
            display: none;
        }

        .installment-table {
            width: 100%;
            margin-top: 10px;
        }

        .installment-table th {
            background-color: var(--muted);
            padding: 8px;
            text-align: left;
        }

        .installment-table td {
            padding: 8px;
            border-bottom: 1px solid #eee;
        }

        .member-type-toggle {
            display: flex;
            margin-bottom: 20px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .member-type-toggle button {
            flex: 1;
            padding: 12px 20px;
            border: none;
            background-color: #f8f9fa;
            font-weight: 500;
            transition: all 0.3s;
        }

        .member-type-toggle button.active {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
            color: white;
        }

        .member-type-toggle button:first-child {
            border-right: 1px solid #ddd;
        }

        .group-member-section {
            display: none;
            margin-top: 20px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f9f9f9;
        }

        .group-member-row {
            background-color: white;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            border-left: 4px solid var(--accent);
        }

        .facility-card {
            transition: all 0.3s ease;
            cursor: pointer;
            border-radius: 10px;
        }

        .facility-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .facility-card.selected {
            border: 2px solid #007bff !important;
            background-color: #f8f9ff;
        }

        .group-member-row h6 {
            color: var(--accent);
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .selected {
            border: 2px solid #007bff;
            background: #e9f5ff;
        }

        .installment-details {
            margin-top: 20px;
            display: none;
        }

        .installment-table {
            width: 100%;
            border-collapse: collapse;
        }

        .installment-table th,
        .installment-table td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        .payment-summary .row {
            padding: 5px 0;
        }

        .payment-summary .total {
            font-weight: bold;
            border-top: 2px solid #000;
            margin-top: 10px;
        }

        .remove-member {
            background-color: white;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .add-member-btn {
            margin-top: 10px;
        }

        .member-facility-row {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            border-left: 4px solid #007bff;
        }

        .assign-block {
            background: white;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .sidebar {
                left: -250px;
            }

            .sidebar.active {
                left: 0;
            }

            .navbar {
                left: 0;
            }

            .content-wrapper {
                margin-left: 0;
            }

            .court-slot-block,
            .plan-block,
            .facility-block {
                flex: 1 1 100%;
            }
        }
    </style>
</head>

<body>
    <?php $this->load->view('superadmin/Include/Sidebar') ?>
    <?php $this->load->view('superadmin/Include/Navbar') ?>
    <div class="content-wrapper" id="contentWrapper">
        <div class="container-fluid mt-4">
            <div class="card shadow">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Member Registration</h4>
                </div>
                <div class="card-body">
                    <div class="member-type-toggle">
                        <button type="button" class="active" id="individualBtn">Individual Registration</button>
                        <button type="button" id="groupBtn">Group Registration</button>
                    </div>
                    <h5 class="mb-3">Personal Details</h5>
                    <form id="memberForm">
                        <div id="individualForm">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="memberName" name="name" placeholder="Enter Full Name">
                                    <div class="invalid-feedback">Please enter member name.</div>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Gender <span class="text-danger">*</span></label>
                                    <select class="form-control" id="memberGender" name="gender">
                                        <option value="" selected disabled>Select Gender</option>
                                        <option>Male</option>
                                        <option>Female</option>
                                        <option>Other</option>
                                    </select>
                                    <div class="invalid-feedback">Please select gender.</div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="memberEmail" name="email" placeholder="Enter Email Address">
                                    <div class="invalid-feedback">Please enter a valid email address.</div>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Phone Number <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control" id="memberPhone" name="phone" placeholder="Enter 10-digit Phone Number" pattern="[0-9]{10}" maxlength="10" minlength="10"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10);">
                                    <div class="invalid-feedback">Please enter a valid phone number.</div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Date of Birth <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="memberDOB" name="dob">
                                    <div class="invalid-feedback">Please select date of birth.</div>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Blood Group</label>
                                    <select class="form-control" id="memberBloodGroup" name="blood_group">
                                        <option value="" selected disabled>Select Blood Group</option>
                                        <option>A+</option>
                                        <option>A-</option>
                                        <option>B+</option>
                                        <option>B-</option>
                                        <option>AB+</option>
                                        <option>AB-</option>
                                        <option>O+</option>
                                        <option>O-</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Address <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="memberAddress" name="address" rows="3" placeholder="Enter Full Address"></textarea>
                                    <div class="invalid-feedback">Please enter address.</div>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Alternate Mobile Number</label>
                                    <input type="tel" class="form-control" id="memberAltPhone" name="alt_phone" placeholder="Enter Alternate Phone Number"
                                        oninput="this.value=this.value.replace(/[^0-9]/g, '').slice(0,10);">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Joining Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="memberJoiningDate" name="joining_date">
                                    <div class="invalid-feedback">Please select joining date.</div>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Upload Document</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="documentUpload" name="document">
                                        <label class="custom-file-label" for="documentUpload">Choose file</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="groupForm" class="group-member-section">
                            <h5 class="mb-3">Group Members</h5>
                            <div id="groupMembersContainer"></div>
                            <button type="button" class="btn btn-outline-primary add-member-btn" id="addMemberBtn">Add Another Member</button>
                        </div>
                        <hr>
                        <ul class="nav nav-tabs" id="memberTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="subscription-tab" data-toggle="tab" href="#subscription" role="tab">Subscription</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="facility-tab" data-toggle="tab" href="#facility" role="tab">Facility Details</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="payment-tab" data-toggle="tab" href="#payment" role="tab">Payment Details</a>
                            </li>
                        </ul>
                        <div class="tab-content p-3 border border-top-0" id="memberTabsContent">
                            <div class="tab-pane fade show active" id="subscription" role="tabpanel">
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Select Center <span class="text-danger">*</span></label>
                                        <select class="form-control" id="centerSelect" name="venue_id">
                                            <option value="" selected disabled>Select Center</option>
                                        </select>
                                        <div class="invalid-feedback">Please select a center.</div>
                                    </div>
                                </div>
                                <div id="slotSelection" class="mt-4" style="display: none;">
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label>Choose Court <span class="text-danger">*</span></label>
                                            <select class="form-control" id="courtSelect" name="court_id">
                                                <option value="" selected disabled>Select Court</option>
                                            </select>
                                            <div class="invalid-feedback">Please select a court.</div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Choose Slot <span class="text-danger">*</span></label>
                                            <select class="form-control" id="slotSelect" name="slot_id">
                                                <option value="" selected disabled>Select Slot</option>
                                            </select>
                                            <div class="invalid-feedback">Please select a slot.</div>
                                        </div>
                                        <div class="form-group col-md-6">
    <label>Select Staff <span class="text-danger">*</span></label>
    <select class="form-control" id="staffSelect" name="staff_id">
        <option value="" selected disabled>Select Staff</option>
    </select>
    <div class="invalid-feedback">Please select a staff member.</div>
</div>

                                    </div>
                                    <div id="planSelection" class="mt-4" style="display: none;">
                                        <h6>Available Plans</h6>
                                        <div id="planPreview" class="mt-3"></div>
                                        <div class="invalid-feedback" id="planError" style="display: none;">Please select a plan.</div>
                                        <div class="form-row mt-4">
                                            <div class="form-group col-md-4">
                                                <label>Plan Start Date <span class="text-danger">*</span></label>
                                                <input type="date" class="form-control" id="planStartDate" name="plan_start_date">
                                                <div class="invalid-feedback">Please select plan start date.</div>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label>Plan End Date <span class="text-danger">*</span></label>
                                                <input type="date" class="form-control" id="planEndDate" name="plan_end_date">
                                                <div class="invalid-feedback">Please select plan start date first.</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="facility" role="tabpanel">
                                <div id="facilitySelection">
                                    <h6>Available Facilities</h6>
                                    <div id="facilityLoader" class="text-center mt-3" style="display: none;">
                                        <div class="spinner-border text-primary" role="status"></div>
                                        <p class="mt-2">Loading facilities...</p>
                                    </div>
                                    <div id="facilityPreview" class="mt-3 row"></div>
                                    <div id="groupFacilityAssignments" class="mt-4" style="display: none;">
                                        <h6>Assign Facilities to Group Members</h6>
                                        <div id="groupFacilityAssignmentsContainer"></div>
                                    </div>
                                    <div class="invalid-feedback" id="facilityError" style="display: none;">Please select a facility.</div>
                                </div>
                                <div id="individualFacilityDates" class="form-row mt-4">
                                    <div class="form-group col-md-4">
                                        <label>Facility Start Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="facilityStartDate" name="facility_start_date">
                                        <div class="invalid-feedback">Please select facility start date.</div>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Facility End Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="facilityEndDate" name="facility_end_date">
                                        <div class="invalid-feedback">Please select facility end date.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="payment" role="tabpanel">
                                <h6 class="mb-3">Invoice Details</h6>
                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label>Date</label>
                                        <input type="text" class="form-control" id="invoiceDate" name="invoice_date" readonly>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Invoice ID</label>
                                        <input type="text" class="form-control" id="invoiceId" name="invoice_id" readonly>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Payment Type <span class="text-danger">*</span></label>
                                        <select class="form-control" id="paymentType" name="payment_type">
                                            <option value="Full Payment">Full Payment</option>
                                            <option value="Installment">Installment</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Installment Section -->
                                <div id="installmentSection" style="display: none;">
                                    <h6 class="mt-4">Installment Plan</h6>
                                    <div class="text-right mb-2">
                                        <button type="button" class="btn btn-sm btn-success" id="addInstallment">
                                            <i class="fas fa-plus"></i> Add Installment
                                        </button>
                                    </div>
                                    <table class="table table-bordered installment-table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>#</th>
                                                <th>Amount (₹)</th>
                                                <th>Due Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="installmentTableBody"></tbody>
                                    </table>
                                    <div class="alert alert-info">
                                        <strong>Total Installments:</strong> ₹<span id="installmentTotal">0</span><br>
                                        <strong>Required Total:</strong> ₹<span id="requiredTotal">0</span>
                                        <div id="installmentMatchMsg"></div>
                                    </div>
                                </div>

                                <!-- Payment Summary -->
                                <div class="payment-summary">
                                    <h6>Payment Summary</h6>
                                    <div class="row">
                                        <div class="col-8">Plan Fees</div>
                                        <div class="col-4 text-right">₹ <span id="planFees">0</span></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-8">Facility Fee</div>
                                        <div class="col-4 text-right">₹ <span id="facilityFees">0</span></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-8">Discount</div>
                                        <div class="col-4 text-right">₹ <span id="discountAmount">0</span></div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-8"><strong>Subtotal</strong></div>
                                        <div class="col-4 text-right"><strong>₹ <span id="subtotal">0</span></strong></div>
                                    </div>
                                    <div class="row mt-2 total">
                                        <div class="col-8"><strong>Total Amount</strong></div>
                                        <div class="col-4 text-right"><strong>₹ <span id="totalAmount">0</span></strong></div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-end">
                                <button type="reset" class="btn btn-secondary mr-2">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Member</button>
                               

                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" id="selectedFacilities" name="selected_facilities">
    <input type="hidden" id="facilityRent" name="facility_rent">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.4/dist/sweetalert2.all.min.js"></script>
    <script>
        $(document).ready(function() {
            console.log("SweetAlert2 Loaded:", typeof Swal);
            if (typeof Swal === 'undefined') {
                alert("FATAL: SweetAlert2 failed to load! Check CDN or internet.");
                return;
            }

            let allVenues = [];
            let selectedPlanFees = 0;
            let selectedFacilityFees = 0;
            let discountPercent = 0;
            let groupMemberCount = 1;
            let memberCount = 0;
            window.activeAssignMemberId = null;
            window.currentFacilities = [];

            function animateTotalChange() {
                $("#subtotal, #totalAmount").fadeOut(100).fadeIn(200);
            }

            function updatePaymentSummary() {
                const planTotal = selectedPlanFees * groupMemberCount;
                const discountAmt = (planTotal + selectedFacilityFees) * discountPercent / 100;
                const subtotal = planTotal + selectedFacilityFees;
                const total = subtotal - discountAmt;
                $("#planFees").text(planTotal.toFixed(2));
                $("#facilityFees").text(selectedFacilityFees.toFixed(2));
                $("#discountAmount").text(discountAmt.toFixed(2));
                $("#subtotal").text(subtotal.toFixed(2));
                $("#totalAmount").text(total.toFixed(2));
                animateTotalChange();
            }

            $.ajax({
                url: "<?php echo base_url('VenueController/getAllVenues'); ?>",
                type: "GET",
                dataType: "json",
                success: function(res) {
                    if (res.status === "success") {
                        allVenues = res.data;
                        let opts = `<option value="" selected disabled>Select Center</option>`;
                        allVenues.forEach(v => opts += `<option value="${v.id}">${v.venue_name} - ${v.location}</option>`);
                        $("#centerSelect").html(opts);
                    }
                },
                error: function(xhr, status, err) {
                    console.error("AJAX Error:", xhr.responseText);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to load venues. Please try again.'
                    });
                }
            });
let allStaff = [];

function loadStaff() {
    $.ajax({
        url: "<?php echo base_url('Staff/all'); ?>",
        type: "GET",
        dataType: "json",
        success: function (res) {
            allStaff = res; 
            console.log("All Staff:", allStaff);
        },
        error: function () {
            console.error("Failed to load staff");
        }
    });
}

loadStaff();
$("#centerSelect").on("change", function() {
    const venue = allVenues.find(v => v.id == $(this).val());
    if (!venue) return;

    $("#slotSelection").show();

    // LOAD COURTS & SLOTS (Already exists)
    let courts = `<option value="" selected disabled>Select Court</option>`;
    venue.courts.forEach(c => courts += `<option value="${c.id}">${c.court_name}</option>`);
    $("#courtSelect").html(courts);

    let slots = `<option value="" selected disabled>Select Slot</option>`;
    venue.slots.forEach(s => slots += `<option value="${s.id}">${s.slot_name} (${s.from_time}-${s.to_time})</option>`);
    $("#slotSelect").html(slots);

    // 🔥 FILTER STAFF BY CENTER NAME
    const centerName = venue.venue_name.trim().toLowerCase();

    let filteredStaff = allStaff.filter(st =>
        st.centers.some(c => c.trim().toLowerCase() === centerName)
    );

    let staffOptions = `<option value="" disabled selected>Select Staff</option>`;
    filteredStaff.forEach(st => {
        staffOptions += `<option value="${st.id}">${st.name}</option>`;
    });

    $("#staffSelect").html(staffOptions);

    $("#slotSelection").data("venue", venue);
    loadFacilitiesForVenue(venue);
});


            function loadFacilitiesForVenue(venue) {
                const preview = $("#facilityPreview");
                let selected = new Set();
                let totalRent = 0;
                preview.empty();
                if (!venue.facilities?.length) {
                    $("#facilityLoader").hide();
                    preview.html(`<p class="text-muted">No facilities available.</p>`);
                    return;
                }
                $("#facilityLoader").hide();
                window.currentFacilities = venue.facilities;
                let html = "";
                venue.facilities.forEach(f => {
                    html += `
                    <div class="col-md-4 mb-3">
                        <div class="card h-100 shadow-sm facility-card" data-id="${f.id}" data-rent="${f.rent}">
                            <div class="card-body text-center">
                                <h6 class="card-title mb-1">${f.facility_name}</h6>
                                <p class="text-muted small mb-1">Type: ${f.facility_type || 'N/A'}</p>
                                <p class="text-primary mb-2">Rent: ₹${f.rent}</p>
                                <button type="button" class="btn btn-outline-primary btn-sm select-facility-btn">Select</button>
                            </div>
                        </div>
                    </div>`;
                });
                preview.html(html);
                $(".select-facility-btn").off().on("click", function() {
                    const card = $(this).closest(".facility-card");
                    const id = card.data("id");
                    const rent = parseFloat(card.data("rent"));
                    if (selected.has(id)) {
                        selected.delete(id);
                        totalRent -= rent;
                        card.removeClass("selected");
                        $(this).text("Select").removeClass("btn-primary").addClass("btn-outline-primary");
                    } else {
                        selected.add(id);
                        totalRent += rent;
                        card.addClass("selected");
                        $(this).text("Selected").removeClass("btn-outline-primary").addClass("btn-primary");
                    }
                    selectedFacilityFees = totalRent;
                    $("#facilityRent").val(totalRent);
                    $("#selectedFacilities").val(Array.from(selected).join(","));
                    updatePaymentSummary();
                });
            }

            function getFacilitiesOptionsHtml() {
                if (!window.currentFacilities.length) return '<option disabled>No facilities</option>';
                let h = '<option value="" selected disabled>Select Facility</option>';
                window.currentFacilities.forEach(f => h += `<option value="${f.id}" data-rent="${f.rent}">${f.facility_name} - ₹${f.rent}</option>`);
                return h;
            }

            $("#slotSelect").on("change", function() {
                const venue = $("#slotSelection").data("venue");
                if (!venue) return;
                $("#planSelection").show();
                let html = "";
                venue.plans.forEach(p => {
                    html += `
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="plan_id" id="plan_${p.id}"
                               data-fees="${p.total_fees}" data-duration="${p.duration}" data-period="${p.period}" value="${p.id}">
                        <label class="form-check-label" for="plan_${p.id}">
                            <strong>${p.membership_name}</strong> - ${p.duration} ${p.period}<br>
                            Reg: ₹${p.registration_fees}, Coaching: ₹${p.coaching_fees}, Total: ₹${p.total_fees}
                        </label>
                    </div>`;
                });
                $("#planPreview").html(html);
            });

            $(document).on("change", "input[name='plan_id']", function() {
                selectedPlanFees = parseFloat($(this).data("fees")) || 0;
                groupMemberCount = $('#groupForm').is(':visible') ? $('.group-member-row').length : 1;
                updatePaymentSummary();
                $("#planStartDate").off("change").on("change", function() {
                    const start = new Date($(this).val());
                    const dur = $("input[name='plan_id']:checked").data("duration");
                    const per = $("input[name='plan_id']:checked").data("period");
                    if (!dur || !per) return;
                    const end = new Date(start);
                    if (per === "Month") end.setMonth(end.getMonth() + parseInt(dur));
                    if (per === "Year") end.setFullYear(end.getFullYear() + parseInt(dur));
                    if (per === "Day") end.setDate(end.getDate() + parseInt(dur));
                    $("#planEndDate").val(end.toISOString().split("T")[0]);
                });
            });



            $("#paymentType").on("change", function() {
                if ($(this).val() === "Installment") {
                    $("#installmentDetails, #addPaymentBtn").show();
                } else {
                    $("#installmentDetails, #addPaymentBtn").hide();
                    $("#installmentTableBody").empty();
                }
            });

            $("#addPaymentBtn").on("click", () => {
                const n = $("#installmentTableBody tr").length + 1;
                $("#installmentTableBody").append(`
                <tr>
                    <td>Installment ${n}</td>
                    <td><input type="number" class="form-control installment-amount" min="1"></td>
                    <td><input type="date" class="form-control installment-date"></td>
                </tr>`);
            });

            $("#memberForm").on("submit", function(e) {
                e.preventDefault();
                const isGroup = $('#groupForm').is(':visible');
                groupMemberCount = isGroup ? $('.group-member-row').length : 1;
                const planTotal = selectedPlanFees * groupMemberCount;
                const groupId = isGroup ? 'GRP-' + Date.now() : null;
                const groupMembers = [];
                if (isGroup) {
                    $('.group-member-row').each(function() {
                        const row = $(this);
                        const rid = row.attr('id').replace('memberRow', '');
                        const member = {
                            name: row.find(`input[name='groupMemberName${rid}']`).val(),
                            gender: row.find(`select[name='groupMemberGender${rid}']`).val(),
                            email: row.find(`input[name='groupMemberEmail${rid}']`).val(),
                            phone: row.find(`input[name='groupMemberPhone${rid}']`).val(),
                            dob: row.find(`input[name='groupMemberDOB${rid}']`).val(),
                            blood_group: row.find(`select[name='groupMemberBloodGroup${rid}']`).val(),
                            address: row.find(`textarea[name='groupMemberAddress${rid}']`).val(),
                            facilities: []
                        };
                        $(`#assignMemberFacilities_${rid} .member-facility-row`).each(function() {
                            const fid = $(this).find("select").val();
                            if (fid) {
                                member.facilities.push({
                                    id: fid,
                                    start_date: $(this).find("input").eq(0).val(),
                                    end_date: $(this).find("input").eq(1).val(),
                                    rent: window.currentFacilities.find(f => f.id == fid)?.rent || 0
                                });
                            }
                        });
                        if (member.name) groupMembers.push(member);
                    });
                }
                const payload = isGroup ? {
                    group: true,
                    group_id: groupId,
                    venue_id: $("#centerSelect").val(),
                    court_id: $("#courtSelect").val(),
                    slot_id: $("#slotSelect").val(),
                        staff_id: $("#staffSelect").val(),  // ✅ ADD THIS LINE

                    plan_id: $("input[name='plan_id']:checked").val(),
                    plan_start_date: $("#planStartDate").val(),
                    plan_end_date: $("#planEndDate").val(),
                    plan_fees_per_member: selectedPlanFees,
                    total_plan_fees: planTotal,
                    members: groupMembers,
                    invoice_id: $("#invoiceId").val(),
                    total_fees: $("#total_fees").val(),
                    fees_paid: $("#fees_paid").val(),
                    remaining_fees: $("#remaining_fees").val(),
                    invoice_date: $("#invoiceDate").val(),
                    discount_percent: $("#discountPercent").val(),
                    payment_type: $("#paymentType").val(),
                    total_amount: $("#totalAmount").text(),
                    installments: $("#paymentType").val() === "Installment" ? $("#installmentTableBody tr").map(function() {
                        return {
                            amount: $(this).find(".installment-amount").val(),
                            due_date: $(this).find(".installment-date").val()
                        };
                    }).get() : []
                } : {
                    name: $("#memberName").val(),
                    gender: $("#memberGender").val(),
                    email: $("#memberEmail").val(),
                    phone: $("#memberPhone").val(),
                    dob: $("#memberDOB").val(),
                    blood_group: $("#memberBloodGroup").val(),
                    address: $("#memberAddress").val(),
                    alt_phone: $("#memberAltPhone").val(),
                    joining_date: $("#memberJoiningDate").val(),
                    document_path: $("#documentUpload")[0].files[0]?.name || '',
                    venue_id: $("#centerSelect").val(),
                    court_id: $("#courtSelect").val(),
                    slot_id: $("#slotSelect").val(),
                    staff_id: $("#staffSelect").val(),

                    plan_id: $("input[name='plan_id']:checked").val(),
                    plan_start_date: $("#planStartDate").val(),
                    plan_end_date: $("#planEndDate").val(),
                    plan_fees: selectedPlanFees,
                    facilities: $("#selectedFacilities").val().split(",").map(id => ({
                        id: id,
                        rent: selectedFacilityFees / $("#selectedFacilities").val().split(",").length,
                        start_date: $("#facilityStartDate").val(),
                        end_date: $("#facilityEndDate").val()
                    })),
                    invoice_id: $("#invoiceId").val(),
                    fees_paid: $("#fees_paid").val(),
                    remaining_fees: $("#remaining_fees").val(),
                    invoice_date: $("#invoiceDate").val(),
                    discount_percent: $("#discountPercent").val(),
                    payment_type: $("#paymentType").val(),
                    total_amount: $("#totalAmount").text(),
                    
                };

             $.ajax({
    url: "<?php echo base_url('api/member/register'); ?>",
    type: "POST",
    data: JSON.stringify(payload),
    contentType: "application/json",
        dataType: "json", // ✅ ADD THIS LINE

 success: function (res) {
    console.log("Member Register Response:", res);

    if (res.status === "success") {
        // ✅ Save payload to sessionStorage for receipt
        sessionStorage.setItem('receiptPayload', JSON.stringify(payload));
$.ajax({
    url: "<?php echo base_url('ReceiptController/sendReceiptEmail'); ?>",
    type: "POST",
    data: { receiptData: JSON.stringify(payload) },
    success: function(res) {
        console.log("Email Response:", res);
    }
});

        // ✅ Redirect to receipt page
        window.location.href = "<?php echo base_url('superadmin/Member_Reciept'); ?>";
    } else {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: res.message || 'Registration failed. Try again.'
        });
    }
},

});

            });

            $('#individualBtn').on('click', () => {
                $('#individualBtn').addClass('active');
                $('#groupBtn').removeClass('active');
                $('#individualForm').show();
                $('#groupForm').hide();
                groupMemberCount = 1;
                updatePaymentSummary();
            });

            $('#groupBtn').on('click', () => {
                $('#groupBtn').addClass('active');
                $('#individualBtn').removeClass('active');
                $('#individualForm').hide();
                $('#groupForm').show();
                if (!$('.group-member-row').length) addGroupMember();
                groupMemberCount = $('.group-member-row').length;
                updatePaymentSummary();
            });

            function addGroupMember() {
                memberCount++;
                const row = `
                <div class="group-member-row" id="memberRow${memberCount}">
                    <h6>Member ${memberCount} <button type="button" class="remove-member" data-id="${memberCount}"><i class="fas fa-trash"></i></button></h6>
                    <div class="form-row">
                        <div class="form-group col-md-6"><label>Name *</label><input type="text" class="form-control" name="groupMemberName${memberCount}" placeholder="Full Name"></div>
                        <div class="form-group col-md-6"><label>Gender *</label><select class="form-control" name="groupMemberGender${memberCount}"><option value="" selected disabled>Select</option><option>Male</option><option>Female</option><option>Other</option></select></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6"><label>Email *</label><input type="email" class="form-control" name="groupMemberEmail${memberCount}"></div>
                        <div class="form-group col-md-6"><label>Phone *</label><input type="tel" class="form-control" name="groupMemberPhone${memberCount}"></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6"><label>DOB *</label><input type="date" class="form-control" name="groupMemberDOB${memberCount}"></div>
                        <div class="form-group col-md-6"><label>Blood Group</label><select class="form-control" name="groupMemberBloodGroup${memberCount}"><option value="" selected disabled>Select</option><option>A+</option><option>A-</option><option>B+</option><option>B-</option><option>AB+</option><option>AB-</option><option>O+</option><option>O-</option></select></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-12"><label>Address *</label><textarea class="form-control" name="groupMemberAddress${memberCount}" rows="2"></textarea></div>
                    </div>
                </div>`;
                $('#groupMembersContainer').append(row);
                $(`#memberRow${memberCount} .remove-member`).on('click', function() {
                    $(this).closest('.group-member-row').remove();
                    groupMemberCount = $('.group-member-row').length;
                    updatePaymentSummary();
                    renderGroupFacilityAssignments();
                });
                groupMemberCount = $('.group-member-row').length;
                updatePaymentSummary();
                renderGroupFacilityAssignments();
            }

            $('#addMemberBtn').on('click', addGroupMember);

            const today = new Date();
            $('#invoiceDate').val(today.toISOString().split('T')[0]);
            $('#invoiceId').val(`INV-${today.getTime()}-${Math.floor(Math.random() * 1000)}`);

            $('a[data-toggle="tab"]').on('shown.bs.tab', e => {
                if ($(e.target).attr('id') === 'facility-tab') renderGroupFacilityAssignments();
            });

            function renderGroupFacilityAssignments() {
                const cont = $('#groupFacilityAssignmentsContainer');
                cont.empty();
                if (!$('.group-member-row').length) {
                    $('#groupFacilityAssignments').hide();
                    return;
                }
                $('#groupFacilityAssignments').show();
                $('.group-member-row').each(function() {
                    const el = $(this);
                    const rid = el.attr('id').replace('memberRow', '');
                    const name = el.find(`input[name='groupMemberName${rid}']`).val() || `Member ${rid}`;
                    cont.append(`
                    <div class="assign-block" id="assignMember_${rid}">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong>${name}</strong>
                            <button type="button" class="btn btn-sm btn-outline-secondary add-assignment" data-member-id="${rid}">Add Facility</button>
                        </div>
                        <div id="assignMemberFacilities_${rid}" class="mt-3"></div>
                    </div>`);
                });
                $('.add-assignment').off().on('click', function() {
                    window.activeAssignMemberId = $(this).data('member-id');
                    $('a#facility-tab').tab('show');
                    Swal.fire({
                        icon: 'info',
                        title: 'Click Facility',
                        text: 'Select a facility card',
                        timer: 2000
                    });
                    setTimeout(() => $('.facility-card').css('outline', '3px dashed #007bff'), 300);
                });
            }

            $(document).on('click', '.facility-card', function() {
                if (!window.activeAssignMemberId) return;
                const fid = $(this).data('id');
                const mid = window.activeAssignMemberId;
                const cont = $(`#assignMemberFacilities_${mid}`);
                const row = $(`
                <div class="member-facility-row d-flex align-items-center mb-2">
                    <select class="form-control mr-2" name="member_${mid}_facility[]">${getFacilitiesOptionsHtml()}</select>
                    <input type="date" class="form-control mr-2" name="member_${mid}_facility_start[]">
                    <input type="date" class="form-control mr-2" name="member_${mid}_facility_end[]">
                    <button type="button" class="btn btn-danger btn-sm remove-member-facility">X</button>
                </div>`);
                row.find('select').val(fid);
                row.find('.remove-member-facility').on('click', () => row.remove());
                cont.append(row);
                window.activeAssignMemberId = null;
                $('.facility-card').css('outline', '');
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Assigned!',
                    timer: 1500
                });
            });

            $('.custom-file-input').on('change', function() {
                const fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').addClass("selected").html(fileName);
            });
        });
        let installments = [];

        // Show/hide installment section
        $("#paymentType").on("change", function() {
            if ($(this).val() === "Installment") {
                $("#installmentSection").show();
                $("#requiredTotal").text($("#totalAmount").text());
                updateInstallmentTotal();
            } else {
                $("#installmentSection").hide();
                $("#installmentTableBody").empty();
                installments = [];
            }
        });

        // Add new installment row
        $(document).on("click", "#addInstallment", function() {
            const count = $("#installmentTableBody tr").length + 1;
            const row = `
        <tr>
            <td>${count}</td>
            <td><input type="number" class="form-control installment-amount" min="1" step="0.01" placeholder="0.00"></td>
            <td><input type="date" class="form-control installment-date"></td>
            <td><button type="button" class="btn btn-danger btn-sm remove-installment">X</button></td>
        </tr>`;
            $("#installmentTableBody").append(row);
        });

        // Remove row
        $(document).on("click", ".remove-installment", function() {
            $(this).closest("tr").remove();
            updateInstallmentTotal();
        });

        // Update total when amount/due date changes
        $(document).on("input change", ".installment-amount, .installment-date", function() {
            updateInstallmentTotal();
        });

        function updateInstallmentTotal() {
            let total = 0;
            let valid = true;
            installments = [];

            $("#installmentTableBody tr").each(function() {
                const amount = parseFloat($(this).find(".installment-amount").val()) || 0;
                const dueDate = $(this).find(".installment-date").val();

                if (amount > 0 && dueDate) {
                    total += amount;
                    installments.push({
                        amount,
                        due_date: dueDate
                    });
                } else if ($(this).find(".installment-amount").val() || dueDate) {
                    valid = false;
                }
            });

            $("#installmentTotal").text(total.toFixed(2));
            const required = parseFloat($("#totalAmount").text()) || 0;
            $("#requiredTotal").text(required.toFixed(2));

            if (installments.length === 0) {
                $("#installmentMatchMsg").html('<span class="text-warning">Add at least one installment.</span>');
            } else if (Math.abs(total - required) < 0.01) {
                $("#installmentMatchMsg").html('<span class="text-success"><i class="fas fa-check"></i> Installments match total!</span>');
            } else {
                $("#installmentMatchMsg").html(`<span class="text-danger">Mismatch: ₹${(required - total).toFixed(2)} off</span>`);
                valid = false;
            }

            return valid;
        }
  function saveInstallments(memberId) {
    const installmentsData = $("#installmentTableBody tr").map(function () {
        return {
            amount: $(this).find(".installment-amount").val(),
            due_date: $(this).find(".installment-date").val()
        };
    }).get();

    $.ajax({
        url: "<?php echo base_url('api/installment/save'); ?>",
        type: "POST",
        data: JSON.stringify({
            member_id: memberId,  // ✅ Send proper key
            installments: installmentsData
        }),
        contentType: "application/json",
        success: function (res) {
            console.log("Installment Save Response:", res);
            if (res.status === "success") {
                Swal.fire({
                    icon: "success",
                    title: "Member & Installments Saved!",
                    text: "Installment plan successfully saved.",
                    timer: 4000,
                    timerProgressBar: true
                }).then(() => location.reload());
            } else {
                Swal.fire({
                    icon: "success",
                    title: "Installment and Member Saved Successfully",
                });
            }
        },
        error: function (xhr) {
            console.error("Installment Save Error:", xhr.responseText);
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "Could not save installments."
            });
        }
    });
}
 </script>
</body>

</html>