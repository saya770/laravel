<body>
    @include('layouts.header')
    
    <div class="container mt-5">
        <div class="page-title">
            KONTAK
        </div>

        <div class="contact-grid">
            <div class="contact-card">
                <div class="card-icon">📷</div>
                <h3 class="card-title">Instagram</h3>
                <p class="card-detail">@muh_z_gani</p>
                <a href="https://www.instagram.com/muh_z_gani?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" 
                   target="_blank" class="btn-instagram">
                    Follow Instagram
                </a>
            </div>
            <div class="contact-card form-container">
                <div class="card form-custom">
                    <div class="card-body">
                        <form action="{{ route('kontak.kirim') }}" method="POST">
                            @csrf
                            
                            <div class="mb-4">
                                <label for="nama" class="form-label">👤 Nama Lengkap</label>
                                <input type="text" class="form-control form-custom-input" id="nama" name="nama" required 
                                    placeholder="Masukkan nama lengkap Anda">
                            </div>
                            
                            <div class="mb-4">
                                <label for="email" class="form-label">📧 Email</label>
                                <input type="email" class="form-control form-custom-input" id="email" name="email" required 
                                    placeholder="contoh@email.com">
                            </div>
                            
                            <div class="mb-4">
                                <label for="no_hp" class="form-label">📱 Nomor WhatsApp</label>
                                <input type="string" class="form-control form-custom-input" id="no_hp" name="no_hp" required 
                                    placeholder="62 812-3456-7890">
                            </div>
                            
                            <div class="mb-4">
                                <label for="pesan" class="form-label">💭 Pesan</label>
                                <textarea class="form-control form-custom-input" id="pesan" name="pesan" rows="4" required 
                                        placeholder="Tulis pesan Anda di sini..."></textarea>
                            </div>
                            
                            <div class="text-center">
                                <button type="submit" class="btn btn-whatsapp">
                                    📤 Kirim ke WhatsApp
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="contact-card">
                <div class="card-icon">📧</div>
                <h3 class="card-title">Email</h3>
                <p class="card-detail">masgani883@gmail.com</p>
                <a href="mailto:masgani883@gmail.com" class="btn-email">
                    Kirim Email
                </a>
            </div>
        </div>
    </div>

    @include('layouts.footer')
    <style>
        body {
            background: 
                linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                url('https://images.unsplash.com/photo-1498050108023-c5249f4df085?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .page-title {
            text-align: center; 
            font-size: 2rem; 
            font-weight: bold; 
            color: white; 
            margin-bottom: 40px;
        }

        .contact-grid {
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); 
            gap: 30px; 
            margin-bottom: 40px;
            align-items: start;
        }

        .contact-card {
            background: rgba(99, 115, 189, 0.8); 
            padding: 30px; 
            border-radius: 15px; 
            backdrop-filter: blur(10px); 
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: transform 0.3s ease;
            height: auto;
            min-height: 350px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .contact-card:hover {
            transform: translateY(-5px);
        }

        .form-container {
            padding: 0;
            background: transparent;
            backdrop-filter: none;
            box-shadow: none;
            min-height: auto;
            height: auto;
        }

        .form-container:hover {
            transform: none;
        }

        .form-custom {
            background: rgba(99, 115, 189, 0.8);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin: 0;
            height: 100%;
            animation: fadeInUp 0.8s ease-out;
        }

        .form-custom .card-body {
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
        }

        .card-icon {
            font-size: 3rem; 
            margin-bottom: 20px;
        }

        .card-title {
            color: white; 
            font-size: 1.5rem; 
            margin-bottom: 15px;
            font-weight: bold;
        }

        .card-detail {
            color: white; 
            font-size: 1.1rem; 
            margin-bottom: 20px;
        }

        .btn-instagram {
            background: linear-gradient(45deg, #E1306C, #F77737); 
            color: white; 
            padding: 12px 25px; 
            border-radius: 25px; 
            text-decoration: none; 
            font-weight: bold;
            display: inline-block;
            transition: transform 0.3s ease;
            border: none;
        }

        .btn-email {
            background: #EA4335; 
            color: white; 
            padding: 12px 25px; 
            border-radius: 25px; 
            text-decoration: none; 
            font-weight: bold;
            display: inline-block;
            transition: transform 0.3s ease;
            border: none;
        }

        .btn-instagram:hover, .btn-email:hover {
            transform: scale(1.05);
            color: white;
            text-decoration: none;
        }

        .form-custom-input {
            background: rgba(255, 255, 255, 0.95);
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 12px 15px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-custom-input:focus {
            background: white;
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
            transform: translateY(-2px);
        }

        .form-custom-input::placeholder {
            color: #6b7280;
            opacity: 0.8;
        }

        .form-label {
            font-weight: 600;
            color: white;
            margin-bottom: 8px;
            font-size: 1rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }

        .btn-whatsapp {
            background: linear-gradient(135deg, #25D366, #128C7E);
            border: none;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            padding: 12px 30px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(37, 211, 102, 0.4);
            margin-top: 10px;
        }

        .btn-whatsapp:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(37, 211, 102, 0.6);
            background: linear-gradient(135deg, #128C7E, #25D366);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 15px;
            }
            
            .contact-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .contact-card {
                padding: 25px;
                min-height: 300px;
            }
            
            .form-custom .card-body {
                padding: 1.5rem;
            }
            
            .btn-whatsapp {
                width: 100%;
                padding: 15px;
            }
        }

        @media (max-width: 576px) {
            .form-custom .card-body {
                padding: 1rem;
            }
            
            .form-custom-input {
                padding: 10px 12px;
            }
            
            .card-icon {
                font-size: 2.5rem;
            }
            
            .card-title {
                font-size: 1.3rem;
            }
            
            .contact-card {
                min-height: 280px;
            }
        }
    </style>
</body>