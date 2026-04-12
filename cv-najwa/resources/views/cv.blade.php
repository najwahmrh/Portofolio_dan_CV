<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Curriculum Vitae — Najwa Humairah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Playfair+Display:italic,wght@400;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        :root {
            --bg: #ffffff;
            --surface: rgba(255, 255, 255, 0.7);
            --surface2: #f4f4f9;
            --accent: #e0a3a3; 
            --accent-dim: #d18d8d;
            --text: #1a1a1a;
            --muted: #71717a;
            --border: rgba(224, 163, 163, 0.3);
            --radius: 24px;
            --ff-head: 'Playfair Display', serif;
            --ff-body: 'Plus Jakarta Sans', sans-serif;
            --ff-mono: 'JetBrains Mono', monospace;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: var(--ff-body); 
            background: var(--bg); 
            color: var(--text); 
            line-height: 1.6;
            overflow-x: hidden;
        }

        .bg-glow { position: fixed; inset: 0; pointer-events: none; z-index: -1; }
        .glow { position: absolute; width: 500px; height: 500px; background: var(--accent); filter: blur(120px); opacity: 0.12; border-radius: 50%; }

        .container { max-width: 1050px; margin: 40px auto; padding: 0 24px; }

        .glass-card {
            background: var(--surface);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 35px;
            margin-bottom: 24px;
            box-shadow: 0 4px 24px -1px rgba(0,0,0,0.02);
        }

        .header-grid {
            display: grid;
            grid-template-columns: auto 1fr 1.2fr;
            align-items: center;
            gap: 40px;
        }

        .profile-img-container {
            width: 130px; height: 130px;
            border-radius: 50%;
            border: 4px solid var(--accent);
            overflow: hidden;
            background: var(--surface2);
            flex-shrink: 0;
        }
        .profile-img-container img { width: 100%; height: 100%; object-fit: cover; }

        .profile-info h1 {
            font-family: var(--ff-head);
            font-size: 2.8rem;
            line-height: 1.1;
            margin-bottom: 5px;
        }
        .profile-info p {
            font-family: var(--ff-mono);
            color: var(--accent);
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: 700;
            font-size: 0.85rem;
        }

        .profile-desc-box {
            border-left: 2px solid var(--border);
            padding-left: 30px;
            font-size: 0.95rem;
            color: var(--muted);
            text-align: justify;
        }

        .grid-layout { display: grid; grid-template-columns: 1fr 2fr; gap: 24px; }

        h2 {
            font-family: var(--ff-head);
            font-size: 1.3rem;
            margin-bottom: 24px;
            display: flex; align-items: center; gap: 12px;
            color: var(--text);
        }
        h2::after { content: ''; flex: 1; height: 1px; background: var(--border); }

        .info-item { margin-bottom: 18px; }
        .info-label { color: var(--accent); font-weight: 700; display: block; font-size: 0.7rem; text-transform: uppercase; margin-bottom: 2px; }

        .tag-container { display: flex; flex-wrap: wrap; gap: 8px; }
        .tag { background: var(--surface2); border: 1px solid var(--border); padding: 5px 12px; border-radius: 10px; font-size: 0.75rem; font-weight: 600; }

        .timeline-item {
            position: relative; padding-left: 28px;
            border-left: 1px solid var(--border); margin-bottom: 30px;
        }
        .timeline-item::before {
            content: ''; position: absolute; left: -6px; top: 8px;
            width: 11px; height: 11px; background: var(--accent);
            border-radius: 50%; box-shadow: 0 0 0 4px var(--bg);
        }
        .time-date { font-weight: 700; font-size: 0.8rem; color: var(--accent); }
        .time-title { font-family: var(--ff-head); font-weight: 700; font-size: 1.15rem; margin: 4px 0; }
        .time-desc { font-size: 0.9rem; color: var(--muted); text-align: justify; }

        .btn-print {
            background: var(--text); color: var(--bg); border: none;
            padding: 10px 20px; border-radius: 100px; font-weight: 700;
            cursor: pointer; transition: 0.3s; font-size: 0.75rem;
            display: inline-flex; align-items: center; gap: 8px; margin-bottom: 20px;
        }

        @media (max-width: 900px) {
            .header-grid { grid-template-columns: 1fr; text-align: center; gap: 20px; }
            .profile-desc-box { border-left: none; padding-left: 0; }
            .grid-layout { grid-template-columns: 1fr; }
            .profile-img-container { margin: 0 auto; }
        }

        /* FIX MODE PDF */
        @media print {
            @page { size: A4; margin: 0; }
            .no-print, .bg-glow { display: none !important; }
            body { background: white !important; color: black !important; padding: 0 !important; }
            .container { margin: 0 !important; max-width: 100% !important; width: 100% !important; padding: 40px !important; }
            
            .glass-card { 
                border: none !important; 
                box-shadow: none !important; 
                background: white !important; 
                padding: 15px 0 !important; 
                margin-bottom: 15px !important;
                backdrop-filter: none !important;
                border-bottom: 1px solid #f0f0f0 !important;
                border-radius: 0 !important;
                page-break-inside: avoid;
            }

            .header-grid { 
                display: flex !important; 
                flex-direction: row !important; 
                justify-content: space-between !important;
                align-items: center !important;
                gap: 20px !important;
            }

            .profile-desc-box { 
                border-left: 1px solid #ddd !important; 
                padding-left: 20px !important;
                flex: 1.5 !important;
            }
            
            .profile-info { flex: 1 !important; }

            .grid-layout { 
                display: grid !important; 
                grid-template-columns: 1fr 2.5fr !important; 
                gap: 30px !important; 
            }
            
            h2::after { background: #eee !important; }
            .tag { border: 1px solid #eee !important; background: #fafafa !important; }
            .timeline-item { page-break-inside: avoid; }
        }
    </style>
</head>
<body>

    <div class="bg-glow">
        <div class="glow" style="top: -10%; left: -10%;"></div>
        <div class="glow" style="bottom: -10%; right: -10%;"></div>
    </div>

    <div class="container">
        <div style="text-align: right;" class="no-print">
            <button class="btn-print" onclick="window.print()"><i class="bi bi-printer"></i> PDF Mode</button>
        </div>

        <header class="glass-card">
            <div class="header-grid">
                <div class="profile-img-container">
                    <img src="{{ asset('assets/profile_najwa.png') }}" alt="Najwa Humairah">
                </div>
                <div class="profile-info">
                    <h1>Najwa<br>Humairah</h1>
                    <p>UI/UX Designer</p>
                </div>
                <div class="profile-desc-box">
                    Saya, Najwa Humairah, adalah mahasiswa aktif S1 Teknik Informatika yang penuh semangat dan siap untuk membawa energi positif ke kehidupan bermasyarakat. Memiliki kemampuan komunikasi yang baik, suka bersosialisasi, dan siap beradaptasi dalam lingkungan tim untuk mencapai tujuan bersama melalui solusi desain yang inovatif.
                </div>
            </div>
        </header>

        <div class="grid-layout">
            <aside>
                <section class="glass-card">
                    <h2>Kontak</h2>
                    <div class="info-list">
                        <div class="info-item">
                            <span class="info-label">TTL</span>
                            <span class="info-val">Bukittinggi, 03 Mei 2005</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">WhatsApp</span>
                            <span class="info-val">+62 882-2418-4946</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Email</span>
                            <span class="info-val">humairahnajwa3@gmail.com</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Alamat</span>
                            <span class="info-val">Purwokerto Selatan, ID 53144</span>
                        </div>
                    </div>
                </section>

                <section class="glass-card">
                    <h2>Kemampuan</h2>
                    <div class="tag-container">
                        <span class="tag">UI/UX Design</span>
                        <span class="tag">User Research</span>
                        <span class="tag">Figma</span>
                        <span class="tag">Laravel</span>
                        <span class="tag">Public Speaking</span>
                        <span class="tag">Team Management</span>
                    </div>
                </section>
            </aside>

            <main>
                <section class="glass-card">
                    <h2>Pengalaman Magang</h2>
                    <div class="timeline-item">
                        <div class="time-date">Januari 2026 — Maret 2026</div>
                        <div class="time-title">PT Aliqa Muslim Indonesia</div>
                        <div class="time-desc">
                            Bekerja sebagai UI/UX Designer Intern yang bertanggung jawab merancang solusi desain untuk ekosistem platform digital perusahaan. Fokus pada pengembangan portal karir, sistem presensi komunitas, dan penyusunan Design System yang konsisten untuk efisiensi pengembangan aplikasi.
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="time-date">Juni 2025</div>
                        <div class="time-title">FundEx (Rakamin Academy)</div>
                        <div class="time-desc">
                            Menyelesaikan program magang berbasis projek sebagai UI/UX Designer dengan fokus pada produk finansial. Merancang wireframe dan prototype interaktif berdasarkan riset pengguna yang mendalam.
                        </div>
                    </div>
                </section>

                <section class="glass-card">
                    <h2>Pengalaman Organisasi</h2>
                    <div class="timeline-item">
                        <div class="time-date">2024 — 2025</div>
                        <div class="time-title">BEM KEMA Telkom University</div>
                        <div class="time-desc">
                            Aktif sebagai Staff Humas dan Sponsorship. Mengelola proposal strategis, menjalin kemitraan eksternal untuk PORSEMA 2025, serta mengkoordinasikan publikasi acara besar seperti Ramadhan Festival.
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="time-date">2021 — 2023</div>
                        <div class="time-title">Pramuka & Paskibraka</div>
                        <div class="time-desc">Terlibat aktif dalam kegiatan kepemimpinan dan disiplin di tingkat sekolah menengah.</div>
                    </div>
                </section>

                <section class="glass-card">
                    <h2>Pendidikan</h2>
                    <div class="timeline-item">
                        <div class="time-date">2023 — Sekarang</div>
                        <div class="time-title">Telkom University Purwokerto</div>
                        <div class="time-desc">Mahasiswa S1 Teknik Informatika (Semester 5). Fokus pada interaksi manusia dan komputer.</div>
                    </div>
                </section>
            </main>
        </div>
    </div>
</body>
</html>