<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quote Built Successfully</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .email-wrapper {
            width: 100%;
            background: #f4f6f9;
            padding: 40px 0;
        }
        .email-container {
            max-width: 600px;
            background: #ffffff;
            margin: 0 auto;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .email-header {
            background: #2563eb;
            color: #fff;
            padding: 20px;
            text-align: center;
        }
        .email-header h1 {
            margin: 0;
            font-size: 22px;
        }
        .email-body {
            padding: 30px;
        }
        .email-body h2 {
            font-size: 18px;
            margin-bottom: 15px;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .details-table th, .details-table td {
            text-align: left;
            padding: 12px;
            border: 1px solid #ddd;
        }
        .details-table th {
            background: #f9fafb;
            font-weight: bold;
        }
        .btn {
            display: inline-block;
            background: #2563eb;
            color: #fff !important;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
            margin-top: 20px;
        }
        .btn:hover {
            background: #1d4ed8;
        }
        .email-footer {
            padding: 20px;
            text-align: center;
            font-size: 14px;
            color: #888;
            background: #f9fafb;
        }
    </style>
</head>
<body>
<div class="email-wrapper">
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <h1>Hello {{ $quote->client_name }},</h1>
        </div>

        <!-- Body -->
        <div class="email-body">
            <p>Your quote has been built successfully. Below are the details:</p>

            <h2>Quote Details</h2>
            <table class="details-table">
                <tr>
                    <th>Company</th>
                    <td>{{ $quote->company_name }}</td>
                </tr>
                <tr>
                    <th>Service Type</th>
                    <td>{{ $quoteBuilder->service_type }}</td>
                </tr>
                <tr>
                    <th>Guard Grade</th>
                    <td>{{ $quoteBuilder->guard_grade }}</td>
                </tr>
                <tr>
                    <th>Site Location</th>
                    <td>{{ $quoteBuilder->site_location }}</td>
                </tr>
            </table>
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <p>Thanks,<br>{{ config('app.name') }}</p>
        </div>
    </div>
</div>
</body>
</html>
