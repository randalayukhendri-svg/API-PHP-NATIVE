<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Contract</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #e0f2fe, #f8fafc);
            font-family: "Poppins", sans-serif;
        }
        .title-box {
            text-align: center;
            margin: 40px 0;
        }
        .title-box h1 {
            font-weight: 700;
            letter-spacing: 1px;
            color: #0f172a;
        }
        .title-line {
            width: 90px;
            height: 4px;
            background: #2563eb;
            margin: 10px auto;
            border-radius: 5px;
        }
        .table-hover tbody tr:hover {
            background-color: #eff6ff;
        }
    </style>
</head>
<body>

<div class="container">

    <!-- Title -->
    <div class="title-box">
        <h1>API Contract</h1>
        <div class="title-line"></div>
    </div>

    <!-- Card -->
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>Method</th>
                        <th>Endpoint</th>
                        <th>Controller</th>
                    </tr>
                </thead>
                <tbody>

                    <!-- AUTO TABLE FROM ROUTES -->
                    <tr>
                        <td><span class="badge bg-success">GET</span></td>
                        <td>/api/v1/health</td>
                        <td>HealthController@show</td>
                    </tr>

                    <tr>
                        <td><span class="badge bg-success">GET</span></td>
                        <td>/api/v1/contract</td>
                        <td>HealthController@contract</td>
                    </tr>

                    <tr>
                        <td><span class="badge bg-success">GET</span></td>
                        <td>/api/v1/version</td>
                        <td>HealthController@version</td>
                    </tr>

                    <tr>
                        <td><span class="badge bg-primary">POST</span></td>
                        <td>/api/v1/auth/login</td>
                        <td>AuthController@login</td>
                    </tr>

                    <tr>
                        <td><span class="badge bg-success">GET</span></td>
                        <td>/api/v1/users</td>
                        <td>UserController@index</td>
                    </tr>

                    <tr>
                        <td><span class="badge bg-success">GET</span></td>
                        <td>/api/v1/users/{id}</td>
                        <td>UserController@show</td>
                    </tr>

                    <tr>
                        <td><span class="badge bg-primary">POST</span></td>
                        <td>/api/v1/users</td>
                        <td>UserController@store</td>
                    </tr>

                    <tr>
                        <td><span class="badge bg-warning text-dark">PUT</span></td>
                        <td>/api/v1/users/{id}</td>
                        <td>UserController@update</td>
                    </tr>

                    <tr>
                        <td><span class="badge bg-danger">DELETE</span></td>
                        <td>/api/v1/users/{id}</td>
                        <td>UserController@destroy</td>
                    </tr>

                    <tr>
                        <td><span class="badge bg-primary">POST</span></td>
                        <td>/api/v1/upload</td>
                        <td>UploadController@store</td>
                    </tr>

                </tbody>
            </table>

        </div>
    </div>
</div>

</body>
</html>
