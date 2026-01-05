<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
        }

        .container {
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            animation: fadeIn 0.8s ease-out;
        }

        h1 {
            font-size: 7rem;
            font-weight: 600;
            color: #6366f1;
            margin-bottom: 16px;
            line-height: 1;
        }

        h2 {
            font-size: 1.8rem;
            margin-bottom: 16px;
            color: #1e293b;
        }

        p {
            color: #64748b;
            margin-bottom: 32px;
            line-height: 1.6;
        }

        a.button {
            display: inline-block;
            padding: 12px 28px;
            background-color: #6366f1;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }

        a.button:hover {
            background-color: #4f46e5;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 480px) {
            h1 { font-size: 5rem; }
            h2 { font-size: 1.5rem; }
            .container { padding: 30px; margin: 20px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>404</h1>
        <h2>Oops! Page Not Found</h2>
        <p>The page you're looking for doesn't exist or has been moved. Don't worry, we'll help you get back on track.</p>
        <a href="index.php" class="button">Go Back Home</a>
    </div>
</body>
</html>