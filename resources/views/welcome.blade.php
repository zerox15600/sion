<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Almuerzo Escolar — I.E. Felipe de Restrepo</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=Fraunces:opsz,wght@9..144,700;9..144,900&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --green:    #3a8c4c;
      --green-lt: #e8f5eb;
      --green-dk: #2e7040;
      --yellow:   #f5c842;
      --orange:   #f07d2e;
      --cream:    #fdf8f0;
      --white:    #ffffff;
      --text:     #2e2a22;
      --muted:    #7a7060;
      --border:   #e8e0d0;
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'Nunito', sans-serif;
      background: var(--cream);
      color: var(--text);
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* blobs */
    .blob {
      position: fixed;
      border-radius: 50%;
      filter: blur(80px);
      pointer-events: none;
      z-index: 0;
      opacity: 0.45;
    }
    .b1 { width: 500px; height: 500px; background: #c8e6cf; top: -150px; left: -150px; }
    .b2 { width: 400px; height: 400px; background: #fff3c4; bottom: -100px; right: -100px; }
    .b3 { width: 300px; height: 300px; background: #ffe0cc; top: 40%; left: 60%; }

    /* NAV */
    nav {
      position: fixed; top: 0; left: 0; right: 0; z-index: 200;
      display: flex; align-items: center; justify-content: space-between;
      padding: 1rem 2.5rem;
      background: rgba(253,248,240,0.88);
      backdrop-filter: blur(14px);
      border-bottom: 1.5px solid var(--border);
    }
    .nav-brand { display: flex; align-items: center; gap: 10px; }
    .nav-icon {
      width: 40px; height: 40px; border-radius: 12px;
      background: var(--green);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.2rem; flex-shrink: 0;
      box-shadow: 0 4px 12px rgba(58,140,76,0.25);
    }
    .nav-name { display: flex; flex-direction: column; line-height: 1.2; }
    .nav-name strong { font-size: 0.95rem; font-weight: 800; color: var(--green); }
    .nav-name span   { font-size: 0.7rem;  font-weight: 600; color: var(--muted); }
    .nav-cta {
      display: inline-flex; align-items: center; gap: 7px;
      padding: 0.6rem 1.4rem;
      background: var(--green); color: white;
      font-family: 'Nunito', sans-serif;
      font-size: 0.85rem; font-weight: 800;
      text-decoration: none; border-radius: 100px;
      box-shadow: 0 4px 14px rgba(58,140,76,0.28);
      transition: background 0.2s, transform 0.15s;
    }
    .nav-cta:hover { background: var(--green-dk); transform: translateY(-1px); }

    /* HERO */
    .hero {
      position: relative; z-index: 1;
      min-height: 100vh;
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      text-align: center;
      padding: 8rem 1.5rem 4rem;
    }
    .floaties { position: absolute; inset: 0; pointer-events: none; overflow: hidden; }
    .floaty {
      position: absolute; font-size: 2rem;
      opacity: 0.18; user-select: none;
      animation: float 6s ease-in-out infinite;
    }
    .floaty:nth-child(1){ top:12%; left:5%;   animation-delay:0s;   animation-duration:7s; }
    .floaty:nth-child(2){ top:20%; right:6%;  animation-delay:1.5s; animation-duration:5.5s; }
    .floaty:nth-child(3){ top:65%; left:3%;   animation-delay:0.8s; animation-duration:8s; }
    .floaty:nth-child(4){ top:70%; right:4%;  animation-delay:2.2s; animation-duration:6.5s; }
    .floaty:nth-child(5){ top:40%; left:8%;   animation-delay:3s;   animation-duration:7.5s; }
    .floaty:nth-child(6){ top:50%; right:8%;  animation-delay:1s;   animation-duration:9s; }

    @keyframes float {
      0%,100% { transform: translateY(0)   rotate(-5deg); }
      50%      { transform: translateY(-18px) rotate(5deg); }
    }

    .pill {
      display: inline-flex; align-items: center; gap: 8px;
      background: var(--green-lt);
      color: var(--green);
      font-size: 0.78rem; font-weight: 700;
      letter-spacing: 0.05em; text-transform: uppercase;
      padding: 6px 16px; border-radius: 100px;
      border: 1.5px solid #b6d9bc;
      margin-bottom: 1.8rem;
      opacity: 0; animation: pop-in 0.6s 0.1s cubic-bezier(.34,1.56,.64,1) forwards;
    }

    h1 {
      font-family: 'Fraunces', serif;
      font-size: clamp(2.6rem, 7vw, 5rem);
      font-weight: 900; line-height: 1.08;
      color: var(--text);
      margin-bottom: 1.3rem; max-width: 780px;
      opacity: 0; animation: fade-up 0.7s 0.25s forwards;
    }
    h1 .g { color: var(--green); }
    h1 .o { color: var(--orange); }

    .hero-sub {
      font-size: 1.05rem; font-weight: 500;
      color: var(--muted); max-width: 520px;
      line-height: 1.8; margin-bottom: 2.8rem;
      opacity: 0; animation: fade-up 0.7s 0.4s forwards;
    }

    /* CTA CARD */
    .card {
      background: white; border-radius: 24px;
      padding: 2.4rem 2.8rem; max-width: 460px; width: 100%;
      border: 1.5px solid var(--border);
      box-shadow: 0 8px 40px rgba(60,50,30,0.08);
      text-align: left;
      opacity: 0; animation: fade-up 0.7s 0.55s forwards;
    }
    .card-head { display: flex; align-items: center; gap: 14px; margin-bottom: 1.4rem; }
    .card-emo {
      width: 52px; height: 52px; border-radius: 16px;
      background: var(--green-lt);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.6rem; flex-shrink: 0;
      border: 2px solid #b6d9bc;
    }
    .card-ttl { font-family: 'Fraunces', serif; font-size: 1.2rem; font-weight: 700; line-height: 1.2; }
    .card-ttl small { display: block; font-family: 'Nunito', sans-serif; font-size: 0.76rem; font-weight: 600; color: var(--muted); margin-top: 3px; }

    .info-list { display: flex; flex-direction: column; gap: 9px; margin-bottom: 1.6rem; }
    .info-row  { display: flex; align-items: center; gap: 10px; font-size: 0.88rem; font-weight: 600; color: var(--muted); }
    .dot       { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
    .dg { background: var(--green); }
    .dy { background: var(--yellow); }
    .do { background: var(--orange); }

    .btn {
      display: flex; align-items: center; justify-content: center; gap: 10px;
      width: 100%; padding: 1rem 1.5rem;
      background: var(--green); color: white;
      font-family: 'Nunito', sans-serif;
      font-size: 1rem; font-weight: 800;
      text-decoration: none; border-radius: 14px;
      box-shadow: 0 6px 20px rgba(58,140,76,0.3);
      transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
    }
    .btn:hover { background: var(--green-dk); transform: translateY(-2px); box-shadow: 0 10px 28px rgba(58,140,76,0.38); }
    .btn:active { transform: translateY(0); }
    .url-hint { text-align: center; margin-top: 0.9rem; font-size: 0.72rem; font-weight: 600; color: var(--muted); font-family: monospace; }

    /* WAVE */
    .wave { position: relative; z-index: 1; width: 100%; overflow: hidden; line-height: 0; margin-top: -2px; }
    .wave svg { display: block; width: 100%; }

    /* FEATURES */
    .feats { position: relative; z-index: 1; background: var(--green); padding: 4rem 2rem 5rem; }
    .feats-inner { max-width: 900px; margin: 0 auto; }
    .feats h2 {
      font-family: 'Fraunces', serif;
      font-size: 2rem; font-weight: 900; color: white;
      text-align: center; margin-bottom: 2.4rem;
    }
    .feat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.2rem; }
    .feat {
      background: rgba(255,255,255,0.12);
      border: 1.5px solid rgba(255,255,255,0.2);
      border-radius: 20px; padding: 1.6rem 1.4rem;
      backdrop-filter: blur(8px);
      transition: background 0.2s, transform 0.2s;
    }
    .feat:hover { background: rgba(255,255,255,0.2); transform: translateY(-3px); }
    .feat-emo  { font-size: 2rem; margin-bottom: 0.8rem; display: block; }
    .feat-name { font-size: 1rem; font-weight: 800; color: white; margin-bottom: 0.3rem; }
    .feat-desc { font-size: 0.83rem; font-weight: 500; color: rgba(255,255,255,0.75); line-height: 1.55; }

    /* FOOTER */
    footer {
      position: relative; z-index: 1;
      background: var(--text); color: rgba(255,255,255,0.6);
      text-align: center; padding: 2rem 1.5rem;
      font-size: 0.8rem; font-weight: 500; line-height: 1.7;
    }
    footer strong { color: rgba(255,255,255,0.92); }
    footer .flag  { font-size: 1.2rem; display: block; margin-bottom: 0.4rem; }

    /* ANIMS */
    @keyframes fade-up {
      from { opacity: 0; transform: translateY(22px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes pop-in {
      from { opacity: 0; transform: scale(0.8); }
      to   { opacity: 1; transform: scale(1); }
    }

    /* RESPONSIVE */
    @media (max-width: 560px) {
      nav { padding: 0.9rem 1.2rem; }
      .nav-name span { display: none; }
      .card { padding: 1.8rem 1.4rem; }
    }
  </style>
</head>
<body>

  <div class="blob b1"></div>
  <div class="blob b2"></div>
  <div class="blob b3"></div>

  <nav>
    <div class="nav-brand">
      <div class="nav-icon">🏫</div>
      <div class="nav-name">
        <strong>I.E. Felipe de Restrepo</strong>
        <span>Almuerzo Escolar</span>
      </div>
    </div>
    <a class="nav-cta" href="http://127.0.0.1:8000/admin">🔐 Ingresar</a>
  </nav>

<section class="hero">
  <div class="floaties">
    <span class="floaty">
      <img src="https://png.pngtree.com/png-clipart/20201225/ourmid/pngtree-hand-painted-gourmet-japanese-bento-box-png-image_2598063.jpg" 
           alt="bento" style="width:40px; height:40px;">
    </span>

    <span class="floaty">
      <img src="https://images.emojiterra.com/google/android-12l/512px/1f957.png" 
           alt="ensalada" style="width:40px; height:40px;">
    </span>

    <span class="floaty">
      <img src="https://www.vhv.rs/dpng/d/226-2261621_red-apple-icon-noto-emoji-food-drink-iconset.png" 
           alt="manzana" style="width:40px; height:40px;">
    </span>

    <span class="floaty">
      <img src="https://images.emojiterra.com/twitter/v13.1/512px/1f955.png" 
           alt="zanahoria" style="width:40px; height:40px;">
    </span>

    <span class="floaty">
      <img src="https://images.emojiterra.com/google/noto-emoji/unicode-17.0/color/1024px/1fad8.png" 
           alt="frijoles" style="width:40px; height:40px;">
    </span>

    <span class="floaty">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSIONVwpfd5D6k-_4-bmUgN7JkDL05JnXnSxQ&s" 
           alt="maíz" style="width:40px; height:40px;">
    </span>
  </div>

    <div class="pill">
  <img src="https://www.vhv.rs/dpng/d/45-457529_herb-emoji-png-transparent-png.png" 
       alt="hoja" 
       style="width: 18px; height: 18px; vertical-align: middle; margin-right: 5px;">
  Alimentación saludable
</div>

    <h1>El almuerzo que<br><span class="g">nutre</span> y <span class="o">une</span><br>a nuestra comunidad</h1>

    <p class="hero-sub">
      Gestión del programa de almuerzo escolar de la
      <strong>Institución Educativa Felipe de Restrepo</strong>.
      Nutritivo, organizado y pensado para cada estudiante.
    </p>

    <div class="card">
      <div class="card-head">
        <div class="card-emo">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRgftt-8DxkDanHZ9GjKu6oj0uKmr_eZQhxXw&s" 
           alt="panel" 
           style="width: 28px; height: 28px;">
        </div>  
        <div class="card-ttl">
          Panel Administrativo
          <small>Acceso para docentes y coordinadores</small>
        </div>
      </div>

      <div class="info-list">
        <div class="info-row"><div class="dot dg"></div>Registro de beneficiarios</div>
        <div class="info-row"><div class="dot dy"></div>Control de raciones diarias</div>
        <div class="info-row"><div class="dot do"></div>Reportes y seguimiento PAE</div>
      </div>

      <a class="btn" href="http://127.0.0.1:8000/admin">
  <img src="https://hexmos.com/freedevtools/public/emojis/locked-with-key/locked_with_key_3d.png" 
       alt="candado" 
       style="width:20px; height:20px; vertical-align:middle; margin-right:6px;">
  Entrar al panel
  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
    <path d="M5 12h14M13 6l6 6-6 6"/>
  </svg>
</a>

<p class="url-hint">127.0.0.1:8000/admin</p>
    </div>
  </section>

  <div class="wave">
    <svg viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
      <path d="M0,30 C360,60 1080,0 1440,30 L1440,60 L0,60 Z" fill="#3a8c4c"/>
    </svg>
  </div>

  <section class="feats">
    <div class="feats-inner">
      <h2>¿Qué gestionamos? 🌱</h2>
      <div class="feat-grid">
        <div class="feat">
          <span class="feat-emo">👦👧</span>
          <div class="feat-name">Beneficiarios</div>
          <div class="feat-desc">Registro de estudiantes inscritos en el programa de alimentación escolar.</div>
        </div>
        <div class="feat">
          <span class="feat-emo">📋</span>
          <div class="feat-name">Minutas</div>
          <div class="feat-desc">Planificación semanal del menú con información nutricional de cada preparación.</div>
        </div>
        <div class="feat">
          <span class="feat-emo">✅</span>
          <div class="feat-name">Asistencia</div>
          <div class="feat-desc">Control diario de raciones entregadas y seguimiento por grupo y sede.</div>
        </div>
        <div class="feat">
          <span class="feat-emo">📊</span>
          <div class="feat-name">Reportes</div>
          <div class="feat-desc">Informes para la secretaría y los operadores del programa PAE.</div>
        </div>
      </div>
    </div>
  </section>

  <footer>
    <span class="flag">🇨🇴</span>
    <p><strong>Institución Educativa Felipe de Restrepo</strong><br>Programa de Almuerzo Escolar · Antioquia, Colombia</p>
  </footer>

</body>
</html>