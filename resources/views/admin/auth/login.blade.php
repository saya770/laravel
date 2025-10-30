<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<title>Login Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="form-container">
        <div class="card form-custom">
            <div class="card-body">
                <h2 class="text-center mb-4 form-title">🔐 Login Admin</h2>
                 @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first('email') }}
                    </div>
                @endif
                <form method="POST" action="{{ route('admin.login.submit') }}">
                    @csrf
                    <div class="mb-4">
                        <label for="email" class="form-label">📧 Email</label>
                        <input type="email" class="form-control form-custom-input" id="email" 
                               name="email" required placeholder="Masukkan email admin">
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">🔒 Password</label>
                        <input type="password" class="form-control form-custom-input" id="password" 
                               name="password" required placeholder="Masukkan password">
                    </div>
                    <button type="submit" class="btn btn-login">🚀 LOGIN</button>
                </form>
            </div>
        </div>
    </div>
</div>
<style>
    body {
        background-image:
            linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
            url('/images/background.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        min-height: 100vh;
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    /* box */
    .container {
        max-width: 500px;
        width: 100%;
        padding: 0 20px;
    }

    .form-container {
        width: 100%;
    }
    .form-custom {
        background: rgba(59, 130, 246, 0.85);
        backdrop-filter: blur(10px);
        border: none;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        overflow: hidden;
        animation: fadeInUp 0.8s ease-out;
    }
    .form-custom .card-body {
        padding: 2.5rem;
    }
    .form-title {
        color: white;
        font-weight: 700;
        font-size: 1.8rem;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        margin-bottom: 2rem !important;
    }
    /* input */
    .form-custom-input {
        background: rgba(255, 255, 255, 0.95);
        border: 2px solid rgba(29, 62, 116, 0.85);
        border-radius: 50px;
        padding: 14px 18px;
        font-size: 1rem;
        width: 100%;
        margin-bottom: 5px;
    }
    .form-custom-input::placeholder {
        color: #6b7280;
        opacity: 0.7;
    }
    .form-label {
        font-weight: 600;
        color: white;
        margin-bottom: 10px;
        font-size: 1.1rem;
    }
    /* tombol login*/
    .btn-login {
        background: linear-gradient(135deg, #10b981, #059669);
        border: none;
        border-radius: 50px;
        color: white;
        font-weight: 700;
        padding: 14px 40px;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.4);
        width: 100%;
        margin-top: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    /* ketika tombol di hover */
    .btn-login:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 25px rgba(16, 185, 129, 0.6);
        background: linear-gradient(135deg, #059669, #10b981);
        color: white;
    }
    .alert-danger {
        background: rgba(220, 53, 69, 0.9);
        border: none;
        border-radius: 10px;
        color: white;
        font-weight: 500;
        margin-bottom: 1.5rem;
    }
</style>
</body>
</html>