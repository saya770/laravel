<body>
    @include('layouts.header')
    
    <div class="container mt-5">
        
        <div style="flex: 1; text-align: center; font-size: 2rem; font-weight: bold; color: rgb(255, 255, 255); font-family: Arial, sans-serif; margin-bottom: 30px;">
            DATA DIRI
        </div>

        
        <div style="display: flex; align-items: center; gap: 30px; margin-bottom: 40px;">
            
            <div>
                <img src="/images/port.JPG" alt="Foto Profil"
                     style="width: 250px; height: 300px; object-fit: cover; border-radius: 15px; border: 4px solid white;">
            </div>

            
<div style="flex: 1; line-height: 1.6; max-width: 600px; margin-left: auto;">
    <div style="background: rgba(99, 115, 189, 0.8); padding: 25px; border-radius: 20px; backdrop-filter: blur(1px);">
        <table style="width: 100%; color: white; border-collapse: collapse;">
            <tr>
                <td style="padding: 10px 0; width: 30%;"><strong>Nama</strong></td>
                <td style="padding: 10px 0;">: Muhammad Zhaahira Ghaniy</td>
            </tr>
            <tr>
                <td style="padding: 10px 0;"><strong>NIM</strong></td>
                <td style="padding: 10px 0;">: 2023150128</td>
            </tr>
            <tr>
                <td style="padding: 10px 0;"><strong>Program Pendidikan</strong></td>
                <td style="padding: 10px 0;">: Teknik Informatika</td>
            </tr>
            <tr>
                <td style="padding: 10px 0;"><strong>Tempat/tanggal Lahir</strong></td>
                <td style="padding: 10px 0;">: Wonosobo, 30 Mei 2005</td>
            </tr>
            <tr>
                <td style="padding: 10px 0;"><strong>Alamat</strong></td>
                <td style="padding: 10px 0;">: Larangan Kulon, Mojotengah, Wonosobo</td>
            </tr>
        </table>
    </div>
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
            
            div[style*="margin-left: auto"] {
                margin-left: 0 !important;
            }
            
            img {
                width: 200px !important;
                height: 250px !important;
                margin: 0 auto;
            }
        }
    </style>
</body> 