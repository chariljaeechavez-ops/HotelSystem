<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hotel System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h3>Create Hotel</h3>

        </div>

        <div class="card-body">

            <form id="hotelForm">

                <div class="mb-3">

                    <label class="form-label">Hotel Name</label>

                    <input
                        type="text"
                        name="hotel_name"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Hotel Address</label>

                    <input
                        type="text"
                        name="hotel_address"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Employee Name</label>

                    <select
                        class="form-select"
                        id="employeeDropdown"
                        name="employee_id">

                        <option value="">Loading Employees...</option>

                    </select>

                </div>

                <button
                    class="btn btn-success">

                    Save Hotel

                </button>

            </form>

        </div>

    </div>

</div>

<script src="js/script.js"></script>

</body>

</html>