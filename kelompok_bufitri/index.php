<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Murid Baru - SMKN 5 KOTA TANGERANG</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0066b3;
            --secondary: #e63946;
            --accent: #fca311;
            --light: #f1faee;
            --dark: #1d3557;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        /* Header Styles */
        header {
            background: linear-gradient(to right, var(--primary), var(--dark));
            color: white;
            padding: 1rem 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .school-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
        }
        
        .logo {
            width: 80px;
            height: 80px;
            background-color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            border: 3px solid var(--accent);
            padding: 5px;
        }
        
        .logo img {
            width: 75px;
            height: 75px;
            font-size: 40px;
            color: var(--primary);
            object-fit: contain;
            border-radius: 50%;
        }
        
        .school-info h1 {
            font-size: 1.8rem;
            margin-bottom: 5px;
        }
        
        .school-info p {
            font-size: 1rem;
            opacity: 0.9;
        }
        
        /* Navigation */
        nav {
            background-color: var(--dark);
            padding: 0.8rem 0;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
            justify-content: center;
        }
        
        .nav-links li a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1.5rem;
            display: block;
            transition: all 0.3s ease;
            border-radius: 4px;
            margin: 0 5px;
        }
        
        .nav-links li a:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3') no-repeat center center/cover;
            color: white;
            padding: 4rem 0;
            text-align: center;
        }
        
        .hero h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .hero p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto 2rem;
        }
        
        .cta-button {
            display: inline-block;
            background-color: var(--accent);
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        
        .cta-button:hover {
            background-color: #e59400;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
        }
        
        /* Form Section */
        .form-section {
            background: linear-gradient(rgba(255, 255, 255, 0.5), rgba(255, 255, 255, 0.5)), 
                url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3') no-repeat center center/cover;
            background-attachment: fixed;
            padding: 4rem 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 2rem;
            color: var(--primary);
            position: relative;
            padding-bottom: 15px;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background-color: var(--accent);
            border-radius: 2px;
        }
        
        .form-container {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(2px);
        } 
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 102, 179, 0.2);
        }
        
        .form-row {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .form-row .form-group {
            flex: 1;
            margin-bottom: 0;
        }
        
        .submit-btn {
            background: linear-gradient(to right, var(--primary), var(--dark));
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 6px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: block;
            width: 100%;
            margin-top: 1.5rem;
        }
        
        .submit-btn:hover {
            background: linear-gradient(to right, #005599, #152c50);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }
        
        .modal-content {
            background-color: #fff;
            margin: 10% auto;
            padding: 2rem;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            text-align: center;
            position: relative;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            position: absolute;
            right: 1rem;
            top: 0.5rem;
            cursor: pointer;
        }
        
        .close:hover {
            color: #000;
        }
        
        .modal-icon {
            font-size: 4rem;
            color: #4CAF50;
            margin-bottom: 1rem;
        }
        
        /* Footer */
        footer {
            background-color: var(--dark);
            color: white;
            padding: 3rem 0 1.5rem;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .footer-section h3 {
            font-size: 1.3rem;
            margin-bottom: 1.2rem;
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer-section h3:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background-color: var(--accent);
        }
        
        .contact-info {
            list-style: none;
        }
        
        .contact-info li {
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
        }
        
        .contact-info i {
            margin-right: 10px;
            color: var(--accent);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* Page Navigation Styles */
        .page {
            display: none;
            animation: fadeIn 0.5s ease-in-out;
        }
        
        .page.active {
            display: block;
        }
        
        .page-navigation {
            display: flex;
            justify-content: space-between;
            margin-top: 2rem;
        }
        
        .nav-btn {
            background: linear-gradient(to right, var(--primary), var(--dark));
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .nav-btn:hover {
            background: linear-gradient(to right, #005599, #152c50);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }
        
        .nav-btn:disabled {
            background: #cccccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        .page-indicator {
            text-align: center;
            margin-top: 1rem;
            font-weight: 500;
            color: var(--dark);
        }
        
        /* PERBAIKAN: CSS Selector yang benar */
        #page1 h3, #page2 h3, #page3 h3 {
            background-color: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            text-align: center;
            color: var(--primary);
            border-left: 4px solid var(--accent);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .school-header {
                flex-direction: column;
                text-align: center;
            }
            
            .logo-container {
                margin-bottom: 1rem;
                justify-content: center;
            }
            
            .nav-links {
                flex-direction: column;
                align-items: center;
            }
            
            .nav-links li {
                width: 100%;
                text-align: center;
            }
            
            .nav-links li a {
                margin: 5px 0;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .hero h2 {
                font-size: 2rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="school-header">
                <div class="logo-container">
                    <div class="logo">
                        <img src="download-removebg-preview.png">
                    </div>
                    <div class="school-info">
                        <h1>SMKN 5 KOTA TANGERANG</h1>
                        <p>Sekolah Unggulan Berbasis Teknologi dan Entrepreneurship</p>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <nav>
        <div class="container">
            <ul class="nav-links">
                <li><a href="#home"><i class="fas fa-home"></i> Beranda</a></li>
                <li><a href="#pendaftaran"><i class="fas fa-user-graduate"></i> Pendaftaran</a></li>
                <li><a href="#kontak"><i class="fas fa-phone"></i> Kontak</a></li>
            </ul>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero page active" id="home">
        <div class="container">
            <h2>Pendaftaran Murid Baru Tahun Ajaran 2025/2026</h2>
            <p>Terwujudnya lulusan yang bertakwa, berkarakter, kompeten, tangguh, cinta Tanah Air dan berwawasan lingkungan berlandaskan Pancasila</p>
            <a href="#" class="cta-button" id="startRegistration">Mulai Pendaftaran <i class="fas fa-arrow-right"></i></a>
        </div>
    </section>
    
    <!-- Form Section -->
    <section class="form-section page" id="pendaftaran">
        <div class="container">
            <h2 class="section-title">Formulir Pendaftaran Online</h2>
            <div class="form-container">
                <!-- PERBAIKAN: Form yang mencakup semua halaman -->
                <form id="registrationForm">
                    <!-- Page 1: Data Pribadi -->
                    <div class="page active" id="page1">
                        <h3>Data Pribadi</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nama">Nama Lengkap</label>
                                <input type="text" id="nama" name="nama" required>
                            </div>
                            <div class="form-group">
                                <label for="nisn">NISN</label>
                                <input type="text" id="nisn" name="nisn" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="tempat_lahir">Tempat Lahir</label>
                                <input type="text" id="tempat_lahir" name="tempat_lahir" required>
                            </div>
                            <div class="form-group">
                                <label for="tanggal_lahir">Tanggal Lahir</label>
                                <input type="date" id="tanggal_lahir" name="tanggal_lahir" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="jenis_kelamin">Jenis Kelamin</label>
                                <select id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="agama">Agama</label>
                                <select id="agama" name="agama" required>
                                    <option value="">Pilih Agama</option>
                                    <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Konghucu">Konghucu</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="alamat">Alamat Lengkap</label>
                            <textarea id="alamat" name="alamat" rows="3" required></textarea>
                        </div>
                        
                        <div class="page-navigation">
                            <button type="button" class="nav-btn" id="prevBtn1" disabled>Sebelumnya</button>
                            <button type="button" class="nav-btn" id="nextBtn1">Selanjutnya</button>
                        </div>
                        <div class="page-indicator">Halaman 1 dari 3</div>
                    </div>
                    
                    <!-- Page 2: Data Kontak dan Pendidikan -->
                    <div class="page" id="page2">
                        <h3>Data Kontak dan Pendidikan</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="no_hp">No. Telepon/HP</label>
                                <input type="tel" id="no_hp" name="no_hp" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="sekolah_asal">Sekolah Asal</label>
                                <input type="text" id="sekolah_asal" name="sekolah_asal" required>
                            </div>
                            <div class="form-group">
                                <label for="tahun_lulus">Tahun Lulus</label>
                                <input type="number" id="tahun_lulus" name="tahun_lulus" min="2000" max="2025" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="jurusan">Pilihan Jurusan</label>
                            <select id="jurusan" name="jurusan" required>
                                <option value="">Pilih Jurusan</option>
                                <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                                <option value="Teknik Komputer dan Jaringan">Teknik Komputer dan Jaringan</option>
                                <option value="Manajemen Perkantoran">Manajemen Perkantoran</option>
                                <option value="Desain Komunikasi Visual">Desain Komunikasi Visual</option>
                            </select>
                        </div>
                        
                        <div class="page-navigation">
                            <button type="button" class="nav-btn" id="prevBtn2">Sebelumnya</button>
                            <button type="button" class="nav-btn" id="nextBtn2">Selanjutnya</button>
                        </div>
                        <div class="page-indicator">Halaman 2 dari 3</div>
                    </div>
                    
                    <!-- PERBAIKAN: Halaman 3 yang lengkap dengan semua elemen -->
                    <!-- Page 3: Data Orang Tua -->
                    <div class="page" id="page3">
                        <h3>Data Orang Tua/Wali</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                            <label for="nama_ortu">Nama Orang Tua/Wali</label>
                            <input type="text" id="nama_ortu" name="nama_ortu" required>
                        </div>
        
                        <div class="form-group">
                            <label for="pekerjaan_ortu">Pekerjaan Orang Tua/Wali</label>
                            <input type="text" id="pekerjaan_ortu" name="pekerjaan_ortu" required>
                        </div>
                    </div>
    
                    <div class="form-group">
                        <label for="alamat_ortu">Alamat Orang Tua/Wali</label>
                        <textarea id="alamat_ortu" name="alamat_ortu" rows="3" required></textarea>
                    </div>
    
                    <div class="page-navigation">
                        <button type="button" class="nav-btn" id="prevBtn3">Sebelumnya</button>
                        <button type="submit" class="nav-btn" id="submitBtn">Kirim Pendaftaran</button>
                    </div>
                <div class="page-indicator">Halaman 3 dari 3</div>
            </div>
                </form>
            </div>
        </div>
    </section>
    
    <!-- Modal -->
    <div id="successModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <i class="fas fa-check-circle modal-icon"></i>
            <h2>Pendaftaran Berhasil!</h2>
            <p>Terima kasih telah mendaftar. Data Anda telah kami terima dan akan segera diproses.</p>
            <button id="modalCloseBtn" class="submit-btn" style="max-width: 200px; margin: 0 auto;">Tutup</button>
        </div>
    </div>
    
    <!-- Footer -->
    <footer id="kontak">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Kontak Kami</h3>
                    <ul class="contact-info">
                        <li><i class="fas fa-map-marker-alt"></i>JL. Tripraja No. 01 Tangerang</li>
                        <li><i class="fas fa-phone"></i> (021) 5578-0074</li>
                        <li><i class="fas fa-envelope"></i> smknegeri5tangerang@gmail.com</li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Jam Operasional</h3>
                    <ul class="contact-info">
                        <li><i class="fas fa-clock"></i> Senin - Jumat: 07:00 - 16:00</li>
                        <li><i class="fas fa-clock"></i> Sabtu: 08:00 - 14:00</li>
                        <li><i class="fas fa-clock"></i> Minggu: Tutup</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 SMKN 5 KOTA TANGERANG. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Page navigation variables
            const pages = document.querySelectorAll('.page');
            const homePage = document.getElementById('home');
            const registrationPage = document.getElementById('pendaftaran');
            const formPages = document.querySelectorAll('#pendaftaran .page');
            let currentPage = 0;
            
            // Navigation buttons
            const startBtn = document.getElementById('startRegistration');
            const nextBtn1 = document.getElementById('nextBtn1');
            const prevBtn1 = document.getElementById('prevBtn1');
            const nextBtn2 = document.getElementById('nextBtn2');
            const prevBtn2 = document.getElementById('prevBtn2');
            const prevBtn3 = document.getElementById('prevBtn3');
            const submitBtn = document.getElementById('submitBtn');
            
            // Modal elements
            const form = document.getElementById('registrationForm');
            const modal = document.getElementById('successModal');
            const closeBtn = document.querySelector('.close');
            const modalCloseBtn = document.getElementById('modalCloseBtn');
            
            // Start registration process
            startBtn.addEventListener('click', function(e) {
                e.preventDefault();
                showPage(registrationPage);
                showFormPage(0);
            });
            
            // Next and Previous buttons
            nextBtn1.addEventListener('click', function() {
                if (validatePage(0)) {
                    showFormPage(1);
                }
            });
            
            prevBtn1.addEventListener('click', function() {
                showFormPage(0);
            });
            
            nextBtn2.addEventListener('click', function() {
                if (validatePage(1)) {
                    showFormPage(2);
                }
            });
            
            prevBtn2.addEventListener('click', function() {
                showFormPage(0);
            });
            
            prevBtn3.addEventListener('click', function() {
                showFormPage(1);
            });
            
            // PERBAIKAN: Event listener yang benar (tanpa typo)
// PERBAIKAN: Event listener yang benar untuk submit
submitBtn.addEventListener('click', function(e) {
    e.preventDefault();
    console.log('Tombol submit diklik');

    if (validatePage(2)) {
        const formData = new FormData(form);
        
        // Debug: Tampilkan data yang akan dikirim
        console.log('Data yang akan dikirim:');
        for (let [key, value] of formData.entries()) {
            console.log(key + ': ' + value);
        }

        console.log('Mengirim data ke process.php...');

        // Tambahkan timeout untuk fetch
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 10000); // 10 detik timeout

        fetch('process.php', {
            method: 'POST',
            body: formData,
            signal: controller.signal
        })
        .then(response => {
            clearTimeout(timeoutId);
            console.log('Status response:', response.status);
            console.log('OK:', response.ok);
            return response.text();
        })
        .then(text => {
            console.log('Raw response:', text);
            
            // Coba parse JSON
            try {
                const data = JSON.parse(text);
                console.log('Parsed JSON:', data);
                
                if (data.success) {
                    console.log('Pendaftaran berhasil! No Pendaftaran:', data.no_pendaftaran);
                    modal.style.display = 'block';
                    form.reset();
                    showFormPage(0);
                } else {
                    alert('Gagal: ' + (data.message || 'Unknown error'));
                }
            } catch (err) {
                console.error('Error parsing JSON:', err);
                console.error('Raw text that failed to parse:', text);
                throw new Error('Response server tidak valid. Buka console untuk detail.');
            }
        })
        .catch(error => {
            clearTimeout(timeoutId);
            console.error('Fetch Error:', error);
            if (error.name === 'AbortError') {
                alert('Timeout: Server tidak merespons dalam 10 detik');
            } else {
                alert('Terjadi kesalahan: ' + error.message);
            }
        });
    }
});
            
            // Show specific page
            function showPage(page) {
                pages.forEach(p => {
                    p.classList.remove('active');
                });
                page.classList.add('active');
                
                // Scroll to top
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }
            
            // Show specific form page
            function showFormPage(pageIndex) {
                formPages.forEach((page, index) => {
                    if (index === pageIndex) {
                        page.classList.add('active');
                    } else {
                        page.classList.remove('active');
                    }
                });
                currentPage = pageIndex;
                
                // Update page indicators
                document.querySelectorAll('.page-indicator').forEach(indicator => {
                    indicator.textContent = `Halaman ${pageIndex + 1} dari 3`;
                });
                
                // Scroll to top of form
                document.querySelector('.form-container').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
            
            // Validate current page
            function validatePage(pageIndex) {
                let isValid = true;
                const currentFormPage = formPages[pageIndex];
                const inputs = currentFormPage.querySelectorAll('input, select, textarea');
                
                inputs.forEach(input => {
                    if (!input.value.trim()) {
                        isValid = false;
                        input.style.borderColor = 'red';
                    } else {
                        input.style.borderColor = '#ddd';
                    }
                });
                
                // Email validation for page 2
                if (pageIndex === 1) {
                    const emailInput = document.getElementById('email');
                    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailPattern.test(emailInput.value)) {
                        isValid = false;
                        emailInput.style.borderColor = 'red';
                        alert('Format email tidak valid.');
                    }
                }
                
                if (!isValid) {
                    alert('Harap lengkapi semua field yang diperlukan.');
                }
                
                return isValid;
            }
            
            // Close modal
            closeBtn.addEventListener('click', function() {
                modal.style.display = 'none';
            });
            
            modalCloseBtn.addEventListener('click', function() {
                modal.style.display = 'none';
                // Reset to home page after closing modal
                showPage(homePage);
                showFormPage(0);
            });
            
            window.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.style.display = 'none';
                    // Reset to home page after closing modal
                    showPage(homePage);
                    showFormPage(0);
                }
            });
            
            // Smooth scrolling for navigation links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 70,
                            behavior: 'smooth'
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>