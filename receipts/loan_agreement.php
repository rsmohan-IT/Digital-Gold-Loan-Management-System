<?php
require_once __DIR__ . '/../config/db.php';
checkLogin();

if (!isset($_GET['id'])) die("Loan ID missing");

$stmt = $pdo->prepare("SELECT l.*, c.full_name, c.mobile, c.aadhaar_no, c.address FROM loans l JOIN customers c ON l.customer_id = c.id WHERE l.id = ?");
$stmt->execute([$_GET['id']]);
$loan = $stmt->fetch();

if (!$loan) die("Loan not found");

$stmt_items = $pdo->prepare("SELECT * FROM loan_items WHERE loan_id = ?");
$stmt_items->execute([$loan['id']]);
$items = $stmt_items->fetchAll();

$settings = getSettings();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Loan Agreement - <?php echo $loan['loan_no']; ?></title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            line-height: 1.6;
            padding: 40px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }

        .agreement-title {
            text-align: center;
            text-decoration: underline;
            font-weight: bold;
            font-size: 22px;
            margin-bottom: 30px;
        }

        .section {
            margin-bottom: 20px;
        }

        .section-title {
            font-weight: bold;
            border-left: 5px solid #D4AF37;
            padding-left: 10px;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #f5f5f5;
        }

        .footer {
            margin-top: 100px;
            display: flex;
            justify-content: space-between;
        }

        .sign {
            border-top: 1px solid #333;
            width: 200px;
            text-align: center;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #0F3057; color: white; border: none; cursor: pointer;">Print Agreement</button>
    </div>

    <div class="header">
        <h1><?php echo $settings['company_name']; ?></h1>
        <p><?php echo $settings['address']; ?></p>
    </div>

    <div class="agreement-title">GOLD PLEDGE CUM LOAN AGREEMENT</div>

    <div class="section">
        <p>This agreement is made on this <b><?php echo date('d-m-Y', strtotime($loan['loan_date'])); ?></b> between <b><?php echo $settings['company_name']; ?></b> (hereinafter called the Lender) and <b><?php echo $loan['full_name']; ?></b> (hereinafter called the Borrower).</p>
    </div>

    <div class="section">
        <div class="section-title">BORROWER DETAILS</div>
        <p><b>Name:</b> <?php echo $loan['full_name']; ?><br>
            <b>Mobile:</b> <?php echo $loan['mobile']; ?><br>
            <b>ID Proof (Aadhaar):</b> <?php echo $loan['aadhaar_no']; ?><br>
            <b>Address:</b> <?php echo $loan['address']; ?>
        </p>
    </div>

    <div class="section">
        <div class="section-title">LOAN & SECURITY DETAILS</div>
        <table>
            <tr>
                <th>Loan Number</th>
                <td><?php echo $loan['loan_no']; ?></td>
                <th>Interest Rate</th>
                <td><?php echo $loan['interest_percent']; ?>% per month</td>
            </tr>
            <tr>
                <th>Gross Weight</th>
                <td><?php echo $loan['gross_weight']; ?> g</td>
                <th>Net Weight</th>
                <td><?php echo $loan['net_weight']; ?> g</td>
            </tr>
            <tr>
                <th>Loan Amount</th>
                <td colspan="3" style="font-size: 18px; font-weight: bold;">₹ <?php echo number_format($loan['loan_amount'], 2); ?></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">LIST OF PLEDGED ORNAMENTS</div>
        <table>
            <thead>
                <tr>
                    <th>Sl.No</th>
                    <th>Item Category</th>
                    <th>Quantity</th>
                    <th>Actual Weight (g)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $idx => $item): ?>
                    <tr>
                        <td><?php echo $idx + 1; ?></td>
                        <td><?php echo $item['item_name']; ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td><?php echo $item['weight']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="section">
        <div class="section-title">TERMS & CONDITIONS</div>
        <ol>
            <li>The Borrower pledges the above mentioned gold ornaments as security for the loan amount.</li>
            <li>The loan period is <?php echo $loan['loan_period_months']; ?> months.</li>
            <li>Interest shall be paid monthly. Failure to pay interest for 3 months may lead to auction.</li>
            <li>The Lender is not responsible for loss due to government policy changes or market fluctuations.</li>
        </ol>
    </div>

    <div class="footer">
        <div class="sign">Borrower's Signature</div>
        <div class="sign">Authorized Signatory</div>
    </div>

</body>

</html>