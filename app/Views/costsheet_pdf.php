<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 12px;
        }

        .top-header {
            text-align: center;
            margin-bottom: 10px;
        }

        .project-title {
            border: 2px solid #c00000;
            color: #c00000;
            font-weight: bold;
            padding: 6px 20px;
            display: inline-block;
            border-radius: 20px;
            font-size: 16px;
        }

        .location {
            font-weight: bold;
            margin-top: 5px;
        }

        .customer-info {
            margin: 10px 0;
            font-size: 13px;
        }

        .section-title {
            background: #333;
            color: #fff;
            text-align: center;
            padding: 8px;
            font-weight: bold;
            margin-top: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0;
        }

        td {
            border: 1px solid #444;
            padding: 8px;
        }
        .divider {
    border-top: 2px solid #333;
    margin: 30px 0 30px 0;
        }


        .label {
            background: #f8dada;
            font-weight: bold;
            width: 70%;
        }

        .value {
            width: 30%;
            text-align: right;
            background: #fff;
        }

        .highlight {
            background: #f2a0a0;
            font-weight: bold;
        }

        .total {
            background: #e0e0e0;
            font-weight: bold;
        }

        .footer {
            margin-top: 15px;
            font-size: 10px;
        }

        .footer ol {
            padding-left: 15px;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="top-header">
    <div class="project-title">GANGA FERNHILL PHASE</div>
    <div class="location">UNDRI</div>
</div>

<!-- CUSTOMER INFO -->
<div class="customer-info">
    <strong>Customer Name:</strong> <?= esc($record['customer_name']) ?><br>
    <strong>Mobile Number:</strong> <?= esc($record['mobile_number']) ?><br>
    <strong>Flat:</strong> <?= esc($record['flat_no']) ?>
</div>

<!-- TITLE -->
<div class="section-title">COSTSHEET DETAILS & CALCULATIONS</div>

<!-- TABLE -->
<table>
    <tr>
        <td class="label" style="text-align:center;background:#e31b23;color:#fff;">Type</td>
        <td class="value" style="text-align:center;background:#e31b23;color:#fff;">
            <?= esc($record['type']) ?>
        </td>
    </tr>

    <tr><td class="label">Area</td><td class="value"><?= esc($record['area']) ?></td></tr>
    <tr><td class="label">Rate</td><td class="value"><?= esc($record['rate']) ?></td></tr>
    <tr><td class="label">Carpet Area</td><td class="value"><?= esc($record['carpet_area']) ?></td></tr>
    <tr><td class="label">Agr. Cost</td><td class="value"><?= esc($record['agr_cost']) ?></td></tr>
    <tr><td class="label">MSEB</td><td class="value"><?= esc($record['mseb']) ?></td></tr>
    <tr><td class="label">Society Formation</td><td class="value"><?= esc($record['society_formation']) ?></td></tr>
    <tr><td class="label">Club House Charges</td><td class="value"><?= esc($record['club_house']) ?></td></tr>

    <tr>
        <td class="label highlight">Total Amount Paid to Developer</td>
        <td class="value highlight"><?= esc($record['total_paid']) ?></td>
    </tr>

    <tr><td class="label">Stamp Duty</td><td class="value"><?= esc($record['stamp_duty']) ?></td></tr>
    <tr><td class="label">Maintenance</td><td class="value"><?= esc($record['maintenance']) ?></td></tr>
    <tr><td class="label">Registration</td><td class="value"><?= esc($record['registration']) ?></td></tr>
    <tr><td class="label">GST</td><td class="value"><?= esc($record['gst']) ?></td></tr>

    <tr>
        <td class="label total">Total Cost</td>
        <td class="value total"><?= esc($record['total_cost']) ?></td>
    </tr>
</table>

<div class="divider"></div>
    

<!-- FOOTER / NOTES -->
<div class="footer">
    <strong>Note :</strong>
    <ol>
        <li>Cheque should be drawn in favor of <b>"Meenamani Ganga Builder LLP"</b></li>
        <li>1% TDS will be applicable for agreement value more than 50 Lac</li>
        <li>GST 12% on Agreement Cost, GST 18% on Maintenance Cost</li>
        <li>Rates are subject to change without prior notice</li>
        <li>Govt. taxes may vary as per govt. policies and are to be paid as per actual</li>
        <li>Rates calculated after giving ₹200/- per sqft GST discount</li>
        <li>Legal charges of ₹10,000/- to be paid at the time of Agreement Registration</li>
    </ol>
</div>

</body>
</html>
