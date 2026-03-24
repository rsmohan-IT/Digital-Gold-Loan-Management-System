<?php
require_once __DIR__ . '/../config/db.php';
checkLogin();

if (!isset($_GET['id'])) die("Receipt ID missing");

$stmt = $pdo->prepare("SELECT r.*, l.loan_no, c.full_name, c.mobile FROM repayments r JOIN loans l ON r.loan_id = l.id JOIN customers c ON l.customer_id = c.id WHERE r.id = ?");
$stmt->execute([$_GET['id']]);
$receipt = $stmt->fetch();

if (!$receipt) die("Receipt not found");

$settings = getSettings();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Payment Receipt - <?php echo $receipt['receipt_no']; ?></title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        .receipt-box {
            max-width: 800px;
            margin: auto;
            border: 2px solid #eee;
            padding: 30px;
            border-radius: 10px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #D4AF37;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .company-info h2 {
            margin: 0;
            color: #0F3057;
        }

        .company-info p {
            margin: 5px 0;
            font-size: 14px;
        }

        .receipt-title {
            text-align: center;
            text-transform: uppercase;
            font-weight: bold;
            font-size: 20px;
            margin-bottom: 30px;
            color: #D4AF37;
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 40px;
        }

        .detail-item b {
            display: block;
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
        }

        .detail-item span {
            font-size: 16px;
            font-weight: 600;
        }

        .amount-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }

        .amount-table th,
        .amount-table td {
            border-bottom: 1px solid #eee;
            padding: 15px;
            text-align: left;
        }

        .amount-table th {
            background: #f9f9f9;
            color: #0F3057;
        }

        .total-row {
            background: #0F3057 !important;
            color: white !important;
        }

        .footer {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }

        .signature-box {
            text-align: center;
            width: 200px;
        }

        .signature-line {
            border-top: 1px solid #333;
            margin-top: 50px;
            padding-top: 5px;
            font-weight: bold;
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
        <button onclick="window.print()" style="padding: 10px 20px; background: #D4AF37; color: white; border: none; border-radius: 5px; cursor: pointer;">Print Receipt</button>
    </div>

    <div class="receipt-box">
        <div class="header">
            <div class="company-info">
                <h2><?php echo $settings['company_name']; ?></h2>
                <p><?php echo nl2br($settings['address']); ?></p>
            </div>
            <div style="text-align: right;">
                <p><b>Receipt No:</b> <?php echo $receipt['receipt_no']; ?></p>
                <p><b>Date:</b> <?php echo formatDate($receipt['payment_date']); ?></p>
            </div>
        </div>

        <div class="receipt-title">Payment Acknowledgment</div>

        <div class="details-grid">
            <div class="detail-item">
                <b>Customer Name</b>
                <span><?php echo $receipt['full_name']; ?></span>
            </div>
            <div class="detail-item">
                <b>Loan Account No</b>
                <span><?php echo $receipt['loan_no']; ?></span>
            </div>
            <div class="detail-item">
                <b>Mobile Number</b>
                <span><?php echo $receipt['mobile']; ?></span>
            </div>
            <div class="detail-item">
                <b>Payment Mode</b>
                <span><?php echo $receipt['payment_mode']; ?></span>
            </div>
        </div>

        <table class="amount-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th style="text-align: right;">Amount (₹)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Interest Payment</td>
                    <td style="text-align: right;"><?php echo number_format($receipt['interest_amount'], 2); ?></td>
                </tr>
                <tr>
                    <td>Principal Repayment</td>
                    <td style="text-align: right;"><?php echo number_format($receipt['principal_amount'], 2); ?></td>
                </tr>
                <tr class="total-row">
                    <td style="font-weight: bold;">TOTAL RECEIVED</td>
                    <td style="text-align: right; font-weight: bold; font-size: 18px;"><?php echo formatCurrency($receipt['total_paid']); ?></td>
                </tr>
            </tbody>
        </table>

        <p><b>Remarks:</b> <?php echo $receipt['remarks'] ?: 'N/A'; ?></p>

        <div class="footer">
            <div class="signature-box">
                <div class="signature-line">Customer Signature</div>
            </div>
            <div class="signature-box">
                <div class="signature-line">Authorized Signatory</div>
            </div>
        </div>
    </div>

</body>

</html>