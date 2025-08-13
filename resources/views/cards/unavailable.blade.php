<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Card Not Available</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .error-container {
            text-align: center;
            padding: 40px;
            border-radius: 10px;
            background-color: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 90%;
            border-left: 5px solid #dc3545;
        }
        h1 {
            color: #dc3545;
            font-size: 28px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .icon {
            font-size: 60px;
            color: #dc3545;
            margin-bottom: 20px;
        }
        .message {
            font-size: 18px;
            color: #6c757d;
            margin-bottom: 30px;
            line-height: 1.6;
        }
         .btn {
            display: inline-block;
            padding: 10px 25px;
            background-color: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
            font-family: inherit;
            font-size: 16px;
        }
        .btn:hover {
            background-color: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="icon">!</div>
        <h1>Sorry, this card isn't available right now</h1>
        <p class="message">The business card you're looking for may have been removed or disabled. Please try again later or contact support if the problem persists.</p>
        <button onclick="goBack()" class="btn">Return to Previous Page</button>
    </div>
<script>
          function goBack() {
           window.history.back();
        }
</script>
</body>
</html>