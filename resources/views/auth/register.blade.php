<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Register</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f9fc;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        form {
            background: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 340px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 8px 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #1e7e34;
        }

        .note {
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
        }

        .note a {
            color: #28a745;
            text-decoration: none;
        }

        .note a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <form method="POST" action="/register">
        @csrf
        <h2>Form Register</h2>

        <label>Nama:</label>
        <input type="text" name="name" placeholder="Nama Lengkap" required>

        <label>Email:</label>
        <input type="email" name="email" placeholder="Alamat Email" required>

        <label>Password:</label>
        <input type="password" name="password" placeholder="Kata Sandi" required>

        <label>Konfirmasi Password:</label>
        <input type="password" name="password_confirmation" placeholder="Ulangi Kata Sandi" required>

        <label>Role:</label>
        <select name="role" required>
            <option value="">-- Pilih Role --</option>
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>

        <button type="submit">Daftar</button>

        <div class="note">
            Sudah punya akun? <a href="/login">Login</a>
        </div>
    </form>
</body>
</html>
