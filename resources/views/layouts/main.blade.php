<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TwibbonX</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background: #CFF7EE;
        }

        /* ===== HEADER ===== */
        header {
            padding: 15px 30px;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        header h1 {
            color: #53E0C2;
            margin: 0;
            font-weight: 600;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-right span {
            font-size: 14px;
            color: #1E2D2F;
        }

        .logout-btn {
            background: #F05454;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.2s;
        }

        .logout-btn:hover {
            opacity: 0.9;
            transform: scale(1.03);
        }

        /* ===== CONTENT ===== */
        .content {
            padding: 30px;
        }

        /* ===== FOOTER ===== */
        footer {
            text-align: center;
            padding: 10px;
            font-size: 14px;
            color: #1E2D2F;
            margin-top: 40px;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header>
        <h1>TwibbonX</h1>

        @auth
        <div class="header-right">
            <span>Hi, {{ Auth::user()->name }}</span>

            <form action="/logout" method="GET" style="margin:0;">
                <button type="submit" class="logout-btn">
                    Logout
                </button>
            </form>
        </div>
        @endauth
    </header>

    <!-- CONTENT -->
    <div class="content">
        @yield('content')
    </div>

    <!-- FOOTER -->
    <footer>
        © 2025 TwibbonX — All Rights Reserved
    </footer>

</body>
</html>
