<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar PHP & Database</title>
    <style>
        /* Mengatur font dasar dan margin */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            line-height: 1.6;
            background-color: #f4f4f9;
            color: #333;
        }

        /* Mengatur Header agar Login & Register berada di kanan */
        header {
            background-color: #d62f11ff;
            color: white;
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h3 {
            margin: 0;
        }

        header a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            padding: 5px 10px;
            border: 1px solid white;
            border-radius: 4px;
            transition: 0.3s;
        }

        header a:hover {
            background-color: white;
            color: #2c3e50;
        }

        /* Mengatur area konten utama */
        main {
            padding: 40px 5%;
            min-height: 200px;
            text-align: center;
        }

        /* Mengatur Footer */
        footer {
            text-align: center;
            padding: 20px;
            color: #777;
        }

        hr {
            border: 0;
            border-top: 1px solid #ddd;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <header>
        <h3>TIFOSI INDONESIA</h3>
        <div>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </div>
    </header>

    <main>
        <p>Halo Para Tifosi, Selamat Datang</p>
    </main>

    <footer>
        <hr />
        <i>dibuat oleh @ainmarthin</i>
    </footer>

</body>
</html>