<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Biodata Fabian Satria A</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg:#0f1724; /* deep navy */
      --card:#0b1220aa; /* translucent card */
      --glass: rgba(255,255,255,0.06);
      --accent1: #7c5cff;
      --accent2: #3ddc97;
      --muted: #9aa4b2;
      --white: #ecf0f6;
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      font-family: Inter, Poppins, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      background: radial-gradient(1000px 500px at 10% 10%, rgba(124,92,255,0.12), transparent),
                  radial-gradient(800px 400px at 90% 80%, rgba(61,220,151,0.06), transparent),
                  var(--bg);
      color:var(--white);
      -webkit-font-smoothing:antialiased;
      padding:40px 20px;
    }

    .container{
      max-width:1000px;
      margin:0 auto;
      display:grid;
      grid-template-columns: 320px 1fr;
      gap:28px;
    }

    .card{
      background: linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.02));
      border-radius:18px;
      padding:22px;
      box-shadow: 0 6px 30px rgba(2,6,23,0.6);
      backdrop-filter: blur(8px) saturate(120%);
      border: 1px solid rgba(255,255,255,0.04);
    }

    /* Left column */
    .profile{
      text-align:center;
    }
    .avatar{
      width:140px;height:140px;border-radius:18px;overflow:hidden;margin:0 auto 14px;
      border:4px solid linear-gradient(90deg,var(--accent1),var(--accent2));
      background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      display:flex;align-items:center;justify-content:center;
    }
    .avatar img{width:100%;height:100%;object-fit:cover;display:block}

    h1{font-size:20px;margin:6px 0 2px;font-weight:700}
    .sub{color:var(--muted);font-size:13px;margin-bottom:8px}
    .bio-text{font-size:13px;color:var(--muted);line-height:1.45;padding:0 8px}

    .stats{display:flex;gap:10px;justify-content:center;margin-top:14px}
    .stat{background:var(--glass);padding:8px 12px;border-radius:10px;font-weight:600}

    .contact{margin-top:16px;text-align:left}
    .contact a{display:flex;align-items:center;gap:10px;padding:8px;border-radius:10px;text-decoration:none;color:var(--white);background:linear-gradient(90deg, rgba(255,255,255,0.02), transparent);margin-bottom:8px}
    .badge{display:inline-block;padding:6px 10px;border-radius:999px;background:linear-gradient(90deg,var(--accent1),var(--accent2));font-weight:600;font-size:12px}

    /* Right column */
    .right-header{display:flex;align-items:center;justify-content:space-between}
    .pill{background:rgba(255,255,255,0.03);padding:8px 12px;border-radius:999px;font-weight:600}

    .section{margin-top:18px}
    .section h3{margin:0 0 10px;font-size:15px}
    .skills{display:flex;gap:8px;flex-wrap:wrap}
    .skill{background:rgba(255,255,255,0.03);padding:6px 10px;border-radius:8px;font-size:13px}

    .education .item{padding:10px;border-radius:10px;background:linear-gradient(180deg, rgba(255,255,255,0.01), transparent);margin-bottom:8px}
    .timeline{border-left:2px dashed rgba(255,255,255,0.04);padding-left:12px}
    .timeline .entry{position:relative;padding:8px 0}
    .timeline .entry:before{content:"";width:10px;height:10px;border-radius:50%;background:var(--accent1);position:absolute;left:-21px;top:12px}

    /* Actions */
    .actions{display:flex;gap:10px;align-items:center}
    .btn{background:transparent;border:1px solid rgba(255,255,255,0.06);padding:8px 12px;border-radius:10px;cursor:pointer;font-weight:600}
    .btn.primary{background:linear-gradient(90deg,var(--accent1),var(--accent2));border:none;color:#05201a}

    /* responsive */
    @media (max-width:880px){
      .container{grid-template-columns:1fr;}
      .avatar{width:120px;height:120px}
    }

    /* simple print styles */
    @media print{
      body{background:white;color:black}
      .card{box-shadow:none;border:none}
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- LEFT -->
    <aside class="card profile">
      <div class="avatar" id="avatarWrap">
        <img id="avatarImg" src="src/profile.png" alt="Foto Siswa">
      </div>
      <h1 id="nameDisplay">Fabian Satria A</h1>
      <div class="sub" id="classDisplay">Kelas XI — Siswa SMKN 1 Garut</div>
      <div class="bio-text" id="bioDisplay">Siswa yang rajin, gemar belajar, dan gantenk banget cuaks.</div>

      <div class="stats" style="margin-top:16px">
        <div class="stat">Nilai Rata-rata: <strong id="gpa">100</strong></div>
        <div class="stat">Umur: <strong id="age">16</strong></div>
      </div>

      <div class="contact">
        <a href="#" id="emailLink"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" style="opacity:.9"><path d="M3 7.5v9A2.5 2.5 0 0 0 5.5 19h13A2.5 2.5 0 0 0 21 16.5v-9" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span id="emailDisplay">fbyansatria03@email.com</span></a>
        <a href="#" id="phoneLink"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" style="opacity:.9"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.86 19.86 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.86 19.86 0 0 1 2.08 4.18 2 2 0 0 1 4 2h3a2 2 0 0 1 2 1.72c.12 1.05.38 2.07.78 3.02a2 2 0 0 1-.45 2.11L8.7 10.7a16 16 0 0 0 6 6l1.86-1.86a2 2 0 0 1 2.11-.45c.95.4 1.97.66 3.02.78A2 2 0 0 1 22 16.92z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg><span id="phoneDisplay">+62 895-6198-16477</span></a>
      </div>

      <div style="margin-top:16px;display:flex;gap:8px;justify-content:center">
        <button class="btn" onclick="document.getElementById('uploader').click()">Ganti Foto</button>
        <button class="btn primary" id="downloadVcard">Download vCard</button>
      </div>

      <input type="file" id="uploader" accept="image/*" style="display:none">
    </aside>

    <!-- RIGHT -->
    <main>
      <div class="card">
        <div class="right-header">
          <div>
            <div class="pill">Biodata Siswa</div>
            <div style="color:var(--muted);font-size:13px;margin-top:6px">ID: <strong id="studentId">SIS-2025-001</strong></div>
          </div>
          <div class="actions">
            <button class="btn" id="printBtn">Print</button>
            <button class="btn" id="darkToggle">Mode Gelap</button>
          </div>
        </div>

        <div class="section">
          <h3>Ringkasan</h3>
          <p class="bio-text">"Bersemangat belajar ilmu komputer, gemar coding, aktif di Ekstrakulikuler."</p>
        </div>

        <div class="section skills">
          <div style="flex:1">
            <h3>Keahlian</h3>
            <div class="skills" id="skillsList">
              <div class="skill">Global 1 Granger</div>
              <div class="skill">Retri God</div>
            </div>
          </div>

          <div style="width:220px">
            <h3>Prestasi</h3>
            <div class="education">
              <div class="item"><strong>Juara 1 MLBB Rising Star</strong><div style="color:var(--muted);font-size:13px;margin-top:6px">2025 Hari Sabtu — Tingkat Kota</div></div>
            </div>
          </div>
        </div>

        <div class="section">
          <h3>Pendidikan</h3>
          <div class="education">
            <div class="item"><strong>Sekolah Menengah Kejurusan (SMK) — SMK Negri 1 Garut</strong><div style="color:var(--muted);font-size:13px;margin-top:6px">2024-2027</div></div>
            <div class="item"><strong>Sekolah Menengah Pertama (SMP) — SMP Negri 1 Tarogong Kaler</strong><div style="color:var(--muted);font-size:13px;margin-top:6px">2021 — 2024</div></div>
          </div>
        </div>

        <div class="section">
          <h3>Ekstrakulikuler</h3>
          <div class="timeline">
            <div class="entry"><strong>Hockey</strong><div style="color:var(--muted);font-size:13px">2024 — Sekarang</div></div>
            <div class="entry"><strong>Esport</strong><div style="color:var(--muted);font-size:13px">2024 — Sekarang</div></div>
          </div>
        </div>

        <div class="section" style="display:flex;gap:12px;align-items:center;justify-content:space-between">
          <div>
            <h3>Kontak Pendukung</h3>
            <div style="color:var(--muted);font-size:13px">Alamat: <span id="address">Jl. Rancabango, Tarogong Kaler, Garut</span></div>
          </div>
          <div style="text-align:right">
            <div class="badge">Siswa Aktif</div>
          </div>
        </div>

      </div>
    </main>
  </div>

  <script>
    // Interactive features: photo upload preview, dark toggle (switch text), print, vCard download
    const uploader = document.getElementById('uploader');
    const avatarImg = document.getElementById('avatarImg');
    uploader.addEventListener('change', (e)=>{
      const f = e.target.files[0];
      if(!f) return;
      const url = URL.createObjectURL(f);
      avatarImg.src = url;
    });

    document.getElementById('printBtn').addEventListener('click', ()=> window.print());

    const darkToggle = document.getElementById('darkToggle');
    darkToggle.addEventListener('click', ()=>{
      if(document.documentElement.style.getPropertyValue('--bg') === '#ffffff'){
        // already light — switch to dark
        document.documentElement.style.setProperty('--bg', '#0f1724');
        darkToggle.textContent = 'Mode Gelap';
      } else {
        document.documentElement.style.setProperty('--bg', '#ffffff');
        darkToggle.textContent = 'Mode Terang';
      }
    });

    // vCard generator (simple)
    document.getElementById('downloadVcard').addEventListener('click', ()=>{
      const name = document.getElementById('nameDisplay').textContent;
      const phone = document.getElementById('phoneDisplay').textContent;
      const email = document.getElementById('emailDisplay').textContent;
      const org = document.getElementById('classDisplay').textContent;
      const adr = document.getElementById('address').textContent;
      const vcard = `BEGIN:VCARD\nVERSION:3.0\nFN:${name}\nORG:${org}\nTEL;TYPE=CELL:${phone}\nEMAIL:${email}\nADR;TYPE=HOME:;;${adr};;;;\nEND:VCARD`;
      const blob = new Blob([vcard], {type: 'text/vcard'});
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a'); a.href = url; a.download = `${name.replace(/\s+/g,'_')}.vcf`; a.click();
      URL.revokeObjectURL(url);
    });

    // Small helper: fill form fields from page param ?name=...
    (function prefillFromQuery(){
      const qs = new URLSearchParams(location.search);
      if(qs.has('name')) document.getElementById('nameDisplay').textContent = qs.get('name');
      if(qs.has('email')) document.getElementById('emailDisplay').textContent = qs.get('email');
      if(qs.has('phone')) document.getElementById('phoneDisplay').textContent = qs.get('phone');
      if(qs.has('class')) document.getElementById('classDisplay').textContent = qs.get('class');
    })();
  </script>
</body>
</html>
