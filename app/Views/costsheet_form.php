<!DOCTYPE html>
<html>
<head>
    <title>Costsheet Entry</title>

    <!-- Bootstrap -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #f6f8fb, #e9eff5);
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        .main-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            padding: 30px;
        }

        .form-header {
            background: linear-gradient(90deg, #c00000, #e31b23);
            color: #fff;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 25px;
        }

        .form-header h3 {
            margin: 0;
            font-weight: 600;
            letter-spacing: 1px;
        }

        label {
            font-weight: 600;
            font-size: 13px;
            color: #333;
        }

        .form-control {
            border-radius: 6px;
        }

        .form-control:focus {
            border-color: #c00000;
            box-shadow: 0 0 0 0.2rem rgba(192, 0, 0, 0.15);
        }

        .btn-submit {
            background: linear-gradient(90deg, #28a745, #34c759);
            border: none;
            font-weight: 600;
            padding: 10px 25px;
            border-radius: 25px;
        }

        .btn-submit:hover {
            background: linear-gradient(90deg, #218838, #28a745);
        }

        .section-divider {
            border-top: 1px dashed #ddd;
            margin: 20px 0;
        }
    </style>
</head>

<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-11">

            <div class="main-card">

                <!-- HEADER -->
                <div class="form-header">
                    <h3>COSTSHEET ENTRY</h3>
                </div>

                <form method="post" action="<?= site_url('costsheet/save') ?>">

                    <!-- CUSTOMER INFO -->
                    <div class="row">
                        <div class="col-md-4">
                            <label>Customer Name</label>
                            <input class="form-control" name="customer_name">
                        </div>
                        <div class="col-md-4">
                            <label>Mobile</label>
                            <input class="form-control" name="mobile_number">
                        </div>
                        <div class="col-md-4">
                            <label>Flat No</label>
                            <input class="form-control" name="flat_no">
                        </div>
                    </div>

                    <div class="section-divider"></div>

                    <!-- PROPERTY DETAILS -->
                    <div class="row">
                        <div class="col-md-3"><label>Type</label><input class="form-control" name="type"></div>
                        <div class="col-md-3"><label>Area</label><input class="form-control" name="area"></div>
                        <div class="col-md-3"><label>Rate</label><input class="form-control" name="rate"></div>
                        <div class="col-md-3"><label>Carpet Area</label><input class="form-control" name="carpet_area"></div>
                    </div>

                     <div class="row mt-3">
                        <div class="col-md-3"><label>Agr Cost</label><input class="form-control" name="agr_cost"></div>
                        <div class="col-md-3"><label>MSEB</label><input class="form-control" name="mseb"></div>
                        <div class="col-md-3"><label>Society Formation</label><input class="form-control" name="society_formation"></div>
                        <div class="col-md-3"><label>Club House Charges</label><input class="form-control" name="club_house"></div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-3"><label>Total Amount Paid to Developer</label><input class="form-control" name="total_paid"></div>
                        <div class="col-md-3"><label>Stamp Duty</label><input class="form-control" name="stamp_duty"></div>
                        <div class="col-md-3"><label>Maintenance</label><input class="form-control" name="maintenance"></div>
                        <div class="col-md-3"><label>Registration</label><input class="form-control" name="registration"></div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-3"><label>GST</label><input class="form-control" name="gst"></div>
                        <div class="col-md-3"><label>Total Cost</label><input class="form-control" name="total_cost"></div>
                    </div>

                    <!-- BUTTON -->
                    <div class="text-center mt-4">
                        <button class="btn btn-submit">
                            Save & Generate PDF
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

</body>
</html>
