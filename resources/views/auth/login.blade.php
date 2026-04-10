<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Admin</title>

<link rel="stylesheet" href="{{ asset('assets/css/adminlte.min.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<style>

body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(120deg,#2c7be5,#00b894);
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* container */
.login-wrapper{
    width:430px;
}

/* judul */
.login-header{
    text-align:center;
    color:white;
    margin-bottom:25px;
}

.login-header h1{
    font-size:28px;
    font-weight:700;
    letter-spacing:1px;
    margin-bottom:5px;
}

.login-header p{
    font-size:14px;
    opacity:0.9;
}

/* card */
.login-card{
    background:white;
    border-radius:14px;
    padding:35px;
    box-shadow:0 12px 35px rgba(0,0,0,0.2);
}

/* input */
.form-control{
    border-radius:8px;
    padding:12px;
}

/* button */
.btn-login{
    margin-top:10px;
    border-radius:8px;
    padding:10px;
    font-weight:600;
}

/* icon input */
.input-group-text{
    background:#f4f6f9;
    border-radius:8px 0 0 8px;
}

</style>

</head>

<body>

<div class="login-wrapper">

    <div class="login-header">
        <h1>LOGIN ADMIN DESA MARGAHAYU SELATAN</h1>
        <p>Sistem Antrian Bantuan Sosial</p>
    </div>

    <div class="login-card">

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Username</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">
                        <i class="fas fa-user"></i>
                    </span>
                </div>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username">
            </div>
        </div>

        <div class="form-group">
            <label>Password</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">
                        <i class="fas fa-lock"></i>
                    </span>
                </div>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password">
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-login">
            <i class="fas fa-sign-in-alt"></i> LOGIN
        </button>

        </form>

    </div>

</div>

</body>
</html>