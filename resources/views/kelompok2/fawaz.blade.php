<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>biodata fawwaz</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: #0c0c2d;
      color: white;
      overflow-x: hidden;
    }

    header {
      position: absolute;
      top: 20px;
      left: 40px;
      font-size: 1.2rem;
      font-weight: bold;
    }

    header span {
      color: #ff3b3b;
    }

    .hero {
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 100vh;
      padding: 0 8%;
      position: relative;
      background: url('https://www.transparenttextures.com/patterns/dark-mosaic.png');
    }

    .hero-text {
      max-width: 600px;
      z-index: 2;
    }

    .hero-text h1 {
      font-size: 2.8rem;
      line-height: 1.3;
    }

    .hero-text h1 span {
      color: #ff3b3b;
    }

    .hero-text p {
      margin: 20px 0;
      color: #b8b8d4;
      line-height: 1.6;
      gap: 50px;
    }

    .btn {
      display: inline-block;
      padding: 12px 25px;
      background: #ff3b3b;
      color: #fff;
      border: none;
      border-radius: 4px;
      font-weight: bold;
      text-decoration: none;
      transition: 0.3s;
      margin-top: 20px;
    }

    .btn:hover {
      background: #e23232;
    }

    .hero-img img:hover{
      position: relative;
      z-index: 2;
      transform: scale(1.15);
      
    }

    .hero-img img {
      width: 330px;
      border-radius: 12px;
      position: relative;
      z-index: 2;
    }

   
    

    /* --- SOCIAL SIDEBAR --- */
    .social-sidebar {
  position: absolute;
  right: 20px;
  top: 50%;
  transform: translateY(-50%);
  display: flex;
  flex-direction: column;
  gap: 18px;
  z-index: 3;
}

.social-sidebar a {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 55px;
  height: 55px;
  background: rgba(255, 255, 255, 0.08); /* efek kaca */
  border-radius: 12px;
  backdrop-filter: blur(10px);
  box-shadow: 0 4px 20px rgba(0,0,0,0.3);
  transition: 0.3s;
}

.social-sidebar a img {
  width: 28px;
  height: 28px;
}

.social-sidebar a:hover {
  background: rgba(255, 59, 59, 0.7);
  transform: scale(1.15);
}

  </style>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://kit.fontawesome.com/5f6a5f5e5b.js" crossorigin="anonymous"></script>
</head>
<body>
  <header>
    Waz <span>Visuals.</span>
  </header>

  <!-- HERO SECTION -->
  <section class="hero">
    <div class="hero-text">
      <h1>Muhammad <span> fawaz</span></h1>
        <ul>
            <li><strong>Nama :</strong> Muhammad Fawwaz Al Fauzi</li>
            <li><strong>Sekolah :</strong> SMK Negeri 1 Garut</li>
            <li><strong>Jurusan :</strong> Rekayasa Perangkat Lunak (RPL)</li>
            <li><strong>Tanggal Lahir :</strong> 29 Desember 2008</li>
            <li><strong>Alamat :</strong> Leles-Garut, Jawa Barat</li>
            <li><strong>Email :</strong> wazcreativehub@gmaiS.com</li>
          </ul>
      <a href="#" class="btn">Kembali Ke Beranda →</a>
    </div>

    <div class="hero-img">
      <img src="src/profil.jpeg" alt="profile">
    </div>

    
  </section>

  

  <!-- SOCIAL SIDEBAR -->
  <!-- SOCIAL SIDEBAR -->
<div class="social-sidebar">
    <a href="https://github.com/WazVisuals" target="_blank">
      <img src="https://cdn-icons-png.flaticon.com/512/25/25231.png" alt="GitHub">
    </a>
    <a href="https://instagram.com/wazpict" target="_blank">
      <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" alt="Instagram">
    </a>
    <a href="https://pinterest.com/WazVisual" target="_blank">
      <img src="https://cdn-icons-png.flaticon.com/512/3536/3536559.png" alt="Pinterest">
    </a>
    <a href="https://linkedin.com/in/username" target="_blank">
      <img src="https://cdn-icons-png.flaticon.com/512/174/174857.png" alt="LinkedIn">
    </a>
  </div>
  
</body>
</html>
