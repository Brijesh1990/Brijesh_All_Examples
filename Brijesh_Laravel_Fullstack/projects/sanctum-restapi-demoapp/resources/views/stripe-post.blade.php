<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .success-box {
            background: #fff;
            padding: 40px 50px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            text-align: center;
        }

        .success-icon {
            font-size: 60px;
            color: #28a745;
            margin-bottom: 15px;
        }

        h1 {
            margin-bottom: 10px;
            color: #333;
        }

        p {
            color: #555;
            font-size: 16px;
            margin-bottom: 25px;
        }

        .btn-home {
            display: inline-block;
            padding: 12px 25px;
            background: #28a745;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 16px;
        }

        .btn-home:hover {
            background: #218838;
        }
    </style>
</head>
<body>

    <div class="success-box">
        <div class="success-icon">✔</div>

        <h1>Payment Successful!</h1>

        <p>Your payment has been processed successfully.<br>
        Thank you for your purchase.</p>

        <a href="/" class="btn-home">Go to Homepage</a>
    </div>

</body>
</html>
