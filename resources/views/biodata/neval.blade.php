<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Biodata — neval</title>
    <style>
      :root {
        --bg: #f6f8fb;
        --card: #ffffff;
        --accent: #0066cc;
        --muted: #6b7280;
        --radius: 14px;
        font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      }
      * {
        box-sizing: border-box;
      }
      body {
        margin: 0;
        background: linear-gradient(180deg, var(--bg), #ffffff);
        color: #0051ff;
      }
      .wrap {
        max-width: 900px;
        margin: 36px auto;
        padding: 20px;
      }

      .card {
        background: var(--card);
        border-radius: var(--radius);
        box-shadow: 0 6px 20px rgba(13, 38, 76, 0.08);
        overflow: hidden;
        display: flex;
        gap: 24px;
        align-items: center;
        padding: 28px;
      }
      @media (max-width: 720px) {
        .card {
          flex-direction: column;
          text-align: center;
        }
      }

      .profile {
        width: 200px;
        flex: 0 0 200px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
      }
      .avatar {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 6px solid rgba(0, 0, 0, 0.06);
        background: linear-gradient(135deg, #4b49c7, #e92727);
        cursor: pointer;
      }
      .name {
        font-size: 20px;
        font-weight: 700;
      }
      .role {
        font-size: 13px;
        color: var(--muted);
      }

      .content {
        flex: 1;
        min-width: 0;
      }
      .section {
        margin-bottom: 16px;
      }
      .heading {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
      }
      .heading h3 {
        margin: 0;
        font-size: 14px;
      }
      .bio {
        color: var(--muted);
        line-height: 1.6;
      }

      .grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
      }
      @media (max-width: 720px) {
        .grid {
          grid-template-columns: 1fr;
        }
      }
      .item {
        background: #d1c8c8;
        padding: 12px;
        border-radius: 10px;
      }
      .item h4 {
        margin: 0 0 6px 0;
        font-size: 13px;
      }
      .item p {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
      }

      .socials {
        display: flex;
        gap: 12px;
        align-items: center;
      }
      .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
      }
      .btn-instagram {
        background: linear-gradient(45deg, #f58529, #dd2a7b);
        color: white;
      }

      footer {
        margin-top: 18px;
        color: var(--muted);
        font-size: 13px;
        text-align: right;
      }

      /* small helper for copy-to-clipboard */
      .copy {
        cursor: pointer;
        padding: 6px 8px;
        border-radius: 8px;
        border: 1px dashed rgba(0, 0, 0, 0.06);
        font-size: 13px;
      }
    </style>
  </head>
  <body>
    <div class="wrap">
      <div class="card">
        <div class="profile">
          <!-- Ganti profile.jpg dengan file foto Anda (nama file atau URL). Klik untuk memperbesar. -->
          <img id="avatar" class="avatar" src="/img/vallll.jpg" alt="Foto profil Neval" />
          <div class="name">Neval Dwian Juniarta</div>
          <div class="role">Pelajar</div>

          <a id="ig-link" class="btn btn-instagram" href="https://www.instagram.com/vallco.weswey?igsh=MXhhYmVnYzZrc3Nv" target="_blank" rel="noopener noreferrer">
            <!-- simple instagram icon (SVG) -->
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden>
              <rect x="2" y="2" width="20" height="20" rx="6" stroke="white" stroke-width="1.2" />
              <circle cx="12" cy="12" r="3.2" stroke="white" stroke-width="1.2" />
              <circle cx="17.5" cy="6.5" r="0.7" fill="white" />
            </svg>
            @Vallco.wesweyy
          </a>
        </div>

        <div class="content">
          <div class="section">
            <div class="heading"><h3>Ringkasan</h3></div>
            <p class="bio">Halo — saya <strong>neval</strong></p>
          </div>

          <div class="grid section">
            <div class="item">
              <h4>Kontak</h4>
              <p>Email: <span id="email">Neval juniarta@Gmail.com</span> <button class="copy" onclick="copyToClipboard('#email')">Salin</button></p>
              <p>Telepon: +62 895802816045</p>
            </div>

            <div class="item">
              <h4>Keahlian</h4>
              <p>HTML • CSS • Flutter • Git • UI/UX</p>
            </div>

            <div class="item">
              <h4>Pendidikan</h4>
              <p>2023-2026 — SMKN 1 GARUT</p>
            </div>

            <div class="item">
              <h4>Pengalaman</h4>
              <p>Pelajar</p>
            </div>
          </div>

          <div class="section">
            <div class="heading"><h3>Portofolio / Proyek</h3></div>
            :
          </div>
        </div>
        <div class="bio">
          - <strong>Biodata kelompok</strong>

          <footer>Terakhir diperbarui: <span id="updated"></span></footer>
        </div>
      </div>
    </div>

    <script>
      // isi tanggal pembaruan otomatis
      document.getElementById("updated").textContent = new Date().toLocaleDateString("id-ID", { year: "numeric", month: "long", day: "numeric" });

      // avatar click to open full-size in new tab (user should place photo file in same folder or use URL)
      document.getElementById("avatar").addEventListener("click", function () {
        const src = this.src;
        window.open(src, "_blank");
      });

      // copy helper
      function copyToClipboard(selector) {
        const el = document.querySelector(selector);
        if (!el) return;
        const text = el.textContent || el.value || el.innerText;
        navigator.clipboard
          ?.writeText(text)
          .then(() => {
            const old = event.target.innerText;
            event.target.innerText = "Disalin!";
            setTimeout(() => (event.target.innerText = old), 1200);
          })
          .catch(() => alert("Gagal menyalin"));
      }

      // replace the Instagram username shown on the button with the username from the href
      (function syncIG() {
        const a = document.getElementById("https://www.instagram.com/vallco.weswey?igsh=MXhhYmVnYzZrc3Nv");
        try {
          const u = new URL(a.href).pathname.replace(/\//g, "");
          if (u) a.querySelector("svg").nextSibling.textContent = " @" + u;
          // also set visible text
          a.childNodes[2].nodeValue = " @" + (u || "https://www.instagram.com/vallco.weswey?igsh=MXhhYmVnYzZrc3Nv");
        } catch (e) {
          /* ignore */
        }
      })();
    </script>
  </body>
</html>
