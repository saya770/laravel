<body>
    @include('layouts.header')
    
    <div class="container mt-5">
        
        <div style="flex: 1; text-align: center; font-size: 2rem; font-weight: bold; 
        color: rgb(255, 255, 255); font-family: Arial, sans-serif; margin-bottom: 30px;">
            BERANDA
        </div>

        
        <div style="display: flex; align-items: center; gap: 30px; margin-bottom: 40px;">
            
            <div>
    <img src="/images/port.JPG" alt="Foto Profil"
         style="width: 250px; height: 300px; object-fit: cover; border-radius: 15px; 
         border: 4px solid white;">
</div>

          
            <div style="flex: 1; text-align: right; line-height: 1.6; max-width: 600px; margin-left: auto;">
                <p style="font-size: 1.1rem; color: #ffffff; background-color: rgba(99, 115, 189, 0.8); 
                padding: 25px; border-radius: 10px; margin: 0; backdrop-filter: blur(5px);">
                    Mahasiswa Teknik Informatika yang menyukai Desain (UI/UX) dan Kode (Front-End). 
                    Saya bersemangat mengubah wireframe menjadi produk digital yang fungsional dan indah 
                    menggunakan React (atau Vue/Angular) dan Tailwind CSS. Fokus utama saya adalah 
                    membangun antarmuka yang responsif, memiliki performa tinggi, dan memberikan 
                    pengalaman bagi pengguna.
                </p>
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
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

       
        @media (max-width: 768px) {
            .container {
                padding: 0 15px;
            }
            
            div[style*="display: flex"] {
                flex-direction: column;
                text-align: center;
            }
            
            div[style*="text-align: right"] {
                text-align: center !important;
                margin-left: 0 !important;
            }
            
            img[src="port.JPG"] {
                width: 150px !important;
                height: 200px !important;
                margin: 0 auto;
            }
        }
    </style>
</body>