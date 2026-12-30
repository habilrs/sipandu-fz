{{-- ===================== STYLE (self-contained) ===================== --}}
<style>
    .sp-landing { --p:#0F2A4A; --p2:#163B63; --ac:#0D9488; --ac2:#1D63DC; --tx:#1E293B; --mu:#475569; --bg:#F8FAFC; --r:16px;
        font-family:'Manrope',system-ui,sans-serif; color:var(--tx); background:var(--bg); }
    body.landing-body { background:#F8FAFC; color:#1E293B; }
    .sp-landing :is(a,button,input):focus-visible { outline:3px solid #1D63DC; outline-offset:3px; }
    .sp-nav :is(a,button):focus-visible,
    .sp-footer :is(a,button):focus-visible { outline-color:#0D9488; }

    /* NAVBAR */
    .sp-nav { position:fixed; inset:0 0 auto 0; z-index:1030; background:rgba(15,42,74,.97); backdrop-filter:blur(12px);
        border-bottom:1px solid rgba(226,232,240,.14); transition:box-shadow .3s; }
    .sp-nav.scrolled { box-shadow:0 6px 24px rgba(15,42,74,.2); }
    .sp-nav-inner { display:flex; align-items:center; justify-content:space-between; gap:1rem; padding:.7rem 0; }
    .sp-brand { display:flex; align-items:center; gap:.7rem; text-decoration:none; }
    .sp-brand img { height:44px; width:auto; background:#fff; border-radius:10px; padding:2px; }
    .sp-brand b { font-size:1.15rem; font-weight:800; color:#fff; letter-spacing:.02em; }
    .sp-brand small { display:block; font-size:.68rem; color:#CBD5E1; font-weight:600; }
    .sp-links { display:flex; gap:.4rem; list-style:none; margin:0; padding:0; }
    .sp-links a { display:block; padding:.55rem 1rem; border-radius:999px; font-size:.9rem; font-weight:600; color:#F8FAFC; text-decoration:none; transition:.2s; }
    .sp-links a:hover { color:#fff; background:rgba(29,99,220,.3); }
    .sp-nav-cta { display:inline-flex; align-items:center; gap:.5rem; padding:.65rem 1.3rem; border-radius:999px;
        background:var(--ac2); color:#fff!important; font-weight:700; font-size:.9rem; text-decoration:none; transition:.25s; box-shadow:0 8px 20px rgba(29,99,220,.28); }
    .sp-nav-cta:hover { background:#1A56C4; transform:translateY(-2px); }
    .sp-burger { border:0; background:none; font-size:1.6rem; color:#fff; transition:color .2s, transform .2s; }
    .sp-burger:hover { color:#0D9488; transform:scale(1.05); }

    /* HERO */
    .sp-hero { position:relative; overflow:hidden; padding:8.5rem 0 4.5rem;
        background:linear-gradient(140deg,var(--p) 0%,var(--p2) 55%,#0B3158 100%); color:#fff; }
    .sp-hero::before { content:''; position:absolute; width:560px; height:560px; border-radius:50%;
        background:radial-gradient(circle,rgba(13,148,136,.22),transparent 70%); top:-180px; right:-120px; }
    .sp-hero::after { content:''; position:absolute; width:400px; height:400px; border-radius:50%;
        border:1.5px dashed rgba(255,255,255,.14); bottom:-160px; left:-120px; }
    .sp-wave { position:absolute; inset:auto 0 -1px; height:120px; z-index:1; overflow:hidden; pointer-events:none; }
    .sp-wave-track { position:absolute; left:0; bottom:0; display:block; width:200%; max-width:none; transform-box:border-box; }
    .sp-wave-back { height:100%; opacity:.22; animation:spWaveDrift 12s linear infinite; }
    .sp-wave-front { height:88%; animation:spWaveDrift 8s linear infinite; }
    @keyframes spWaveDrift { from { transform:translateX(-50%); } to { transform:translateX(0); } }
    .sp-hero-grid { position:relative; z-index:2; display:grid; grid-template-columns:1.15fr .85fr; gap:3rem; align-items:center; }
    .sp-hero-badge { display:inline-flex; align-items:center; gap:.5rem; padding:.45rem 1rem; border-radius:999px;
        background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.2); font-size:.8rem; font-weight:700; margin-bottom:1.4rem; }
    .sp-hero-badge i { color:#0D9488; }
    .sp-hero h1 { font-size:clamp(2.1rem,4.2vw,3.4rem); font-weight:800; line-height:1.15; margin-bottom:1.2rem; }
    .sp-hero h1 .hl { position:relative; color:#0D9488; }
    .sp-hero p.lead { font-size:1.05rem; color:rgba(255,255,255,.82); max-width:520px; line-height:1.7; margin-bottom:2rem; }
    .sp-hero-btns { display:flex; flex-wrap:wrap; gap:.9rem; margin-bottom:2.2rem; }
    .sp-btn { display:inline-flex; align-items:center; gap:.55rem; padding:.95rem 1.8rem; border-radius:14px; font-weight:700; font-size:.95rem; text-decoration:none; transition:.25s; }
    .sp-btn-lime { background:var(--ac2); color:#fff; box-shadow:0 10px 26px rgba(29,99,220,.28); }
    .sp-btn-lime:hover { transform:translateY(-3px); background:#1A56C4; color:#fff; }
    .sp-btn-ghost { background:rgba(255,255,255,.1); color:#fff; border:1.5px solid rgba(255,255,255,.3); }
    .sp-btn-ghost:hover { background:rgba(255,255,255,.2); color:#fff; transform:translateY(-3px); }
    .sp-hero-trust { display:flex; flex-wrap:wrap; gap:1.6rem; padding-top:1.4rem; border-top:1px solid rgba(255,255,255,.15); }
    .sp-hero-trust span { display:flex; align-items:center; gap:.5rem; font-size:.85rem; color:rgba(255,255,255,.85); font-weight:600; }
    .sp-hero-trust i { color:#0D9488; font-size:1.05rem; }

    /* HERO CARD */
    .sp-hero-card { background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.18); backdrop-filter:blur(14px);
        border-radius:22px; padding:1.8rem; box-shadow:0 30px 60px rgba(0,0,0,.25); }
    .sp-hc-head { display:flex; justify-content:space-between; align-items:center; padding-bottom:1rem; border-bottom:1px solid rgba(255,255,255,.12); }
    .sp-hc-head .t { display:flex; align-items:center; gap:.6rem; font-weight:700; font-size:.92rem; }
    .sp-hc-head .t img { width:34px; height:34px; border-radius:50%; background:#fff; padding:2px; }
    .sp-hc-live { display:inline-flex; align-items:center; gap:.35rem; font-size:.7rem; font-weight:700; color:#0D9488;
        background:rgba(13,148,136,.2); padding:.3rem .7rem; border-radius:999px; }
    .sp-hc-live i { font-size:.45rem; animation:spBlink 1.6s infinite; }
    @keyframes spBlink { 50%{opacity:.3;} }
    .sp-hc-body { display:flex; justify-content:space-between; align-items:flex-start; gap:1rem; padding:1.2rem 0; }
    .sp-hc-body .kick { font-size:.68rem; letter-spacing:.12em; font-weight:800; color:#0D9488; text-transform:uppercase; }
    .sp-hc-body strong { display:block; font-size:1.15rem; margin:.4rem 0 .3rem; }
    .sp-hc-body small { color:rgba(255,255,255,.7); font-size:.8rem; }
    .sp-hc-metric { flex:0 0 auto; text-align:center; background:#CCFBF1; color:#0F2A4A;
        border-radius:16px; padding:1rem 1.2rem; min-width:86px; }
    .sp-hc-metric b { font-size:1.9rem; display:block; line-height:1; }
    .sp-hc-metric span { font-size:.68rem; font-weight:700; }
    .sp-hc-flow { display:flex; align-items:center; justify-content:space-between; gap:.2rem; background:rgba(0,0,0,.18); border-radius:14px; padding:.9rem .7rem; }
    .sp-hc-flow .step { text-align:center; flex:1; }
    .sp-hc-flow .step i { display:grid; place-items:center; width:34px; height:34px; margin:0 auto .3rem; border-radius:10px;
        background:rgba(13,148,136,.2); color:#0D9488; font-size:.95rem; }
    .sp-hc-flow .step small { font-size:.62rem; color:rgba(255,255,255,.75); font-weight:600; }
    .sp-hc-flow .arr { color:rgba(255,255,255,.4); font-size:.8rem; }
    .sp-hc-foot { display:flex; align-items:center; gap:.5rem; margin-top:1rem; font-size:.78rem; color:rgba(255,255,255,.8); }
    .sp-hc-foot i { color:#0D9488; }

    /* SECTIONS */
    .sp-sec { padding:4.5rem 0; }
    .sp-sec-head { text-align:center; max-width:640px; margin:0 auto 2.8rem; }
    .sp-tag { display:inline-flex; align-items:center; gap:.45rem; font-size:.75rem; font-weight:800; letter-spacing:.1em; text-transform:uppercase;
        color:var(--p); background:#CCFBF1; padding:.4rem 1rem; border-radius:999px; margin-bottom:.9rem; }
    .sp-tag.on-dark { background:rgba(255,255,255,.14); color:#fff; }
    .sp-sec-head h2 { font-size:clamp(1.5rem,2.6vw,2.1rem); font-weight:800; color:var(--p); margin-bottom:.6rem; }
    .sp-sec-head p { color:var(--mu); font-size:.98rem; line-height:1.7; }

    /* STATS */
    .sp-stats { display:grid; grid-template-columns:repeat(4,1fr); gap:1.2rem; margin-top:-3.2rem; position:relative; z-index:5; }
    .sp-stat { display:flex; align-items:center; gap:1rem; background:#fff; border:1px solid #E2E8F0; border-radius:var(--r);
        padding:1.3rem 1.4rem; box-shadow:0 12px 30px rgba(15,42,74,.06); transition:.3s; }
    .sp-stat .ic { width:48px; height:48px; border-radius:13px; display:grid; place-items:center; font-size:1.3rem; flex:0 0 48px; }
    .sp-stat b { font-size:1.7rem; font-weight:800; color:var(--p); display:block; line-height:1.1; }
    .sp-stat span { font-size:.72rem; font-weight:700; color:var(--mu); text-transform:uppercase; letter-spacing:.04em; }

    /* QUICK CARDS */
    .sp-quick { display:grid; grid-template-columns:repeat(4,1fr); gap:1.2rem; }
    .sp-qcard { background:#fff; border:1px solid #E2E8F0; border-radius:var(--r); padding:1.7rem; transition:.3s; text-decoration:none; color:var(--tx); display:block; }
    .sp-qcard .ic { width:52px; height:52px; border-radius:14px; background:#CCFBF1; color:var(--ac); display:grid; place-items:center; font-size:1.4rem; margin-bottom:1.1rem; }
    .sp-qcard h3 { font-size:1.02rem; font-weight:800; color:var(--p); margin-bottom:.4rem; }
    .sp-qcard p { font-size:.85rem; color:var(--mu); line-height:1.6; margin-bottom:1rem; }
    .sp-qcard .go { font-size:.82rem; font-weight:800; color:var(--p); }

    /* CTA BANNER */
    .sp-cta { background:linear-gradient(120deg,var(--p),var(--p2)); border-radius:24px; padding:2.6rem 3rem; color:#fff;
        display:flex; align-items:center; justify-content:space-between; gap:2rem; flex-wrap:wrap; position:relative; overflow:hidden; }
    .sp-cta::after { content:''; position:absolute; width:300px; height:300px; border-radius:50%; background:rgba(13,148,136,.2); right:-80px; top:-100px; }
    .sp-cta h3 { font-size:1.5rem; font-weight:800; margin:0 0 .4rem; }
    .sp-cta p { margin:0; color:rgba(255,255,255,.8); font-size:.95rem; }
    .sp-cta .sp-btn { position:relative; z-index:2; }

    /* FEATURES */
    .sp-feat { display:grid; grid-template-columns:repeat(3,1fr); gap:1.3rem; }
    .sp-fcard { background:#fff; border:1px solid #E2E8F0; border-radius:var(--r); padding:1.8rem; transition:.3s; position:relative; overflow:hidden; }
    .sp-fcard::before { content:''; position:absolute; inset:0 auto 0 0; width:4px; background:linear-gradient(var(--ac),var(--ac2)); transform:scaleY(0); transform-origin:top; transition:transform .3s; }
    .sp-fcard .ic { width:50px; height:50px; border-radius:14px; background:#CCFBF1; color:var(--ac); display:grid; place-items:center; font-size:1.35rem; margin-bottom:1.1rem; }
    .sp-fcard h3 { font-size:1rem; font-weight:800; color:var(--p); margin-bottom:.45rem; }
    .sp-fcard p { font-size:.85rem; color:var(--mu); line-height:1.65; margin:0; }

    /* STEPS */
    .sp-steps { display:grid; grid-template-columns:repeat(4,1fr); gap:1.3rem; }
    .sp-step { background:#fff; border:1px solid #E2E8F0; border-radius:var(--r); padding:1.7rem; position:relative; transition:.3s; }
    .sp-step .num { position:absolute; top:1.1rem; right:1.3rem; font-size:2.6rem; font-weight:800; color:rgba(13,148,136,.18); line-height:1; }
    .sp-step .ic { width:50px; height:50px; border-radius:14px; background:#CCFBF1; color:var(--ac); display:grid; place-items:center; font-size:1.3rem; margin-bottom:1.1rem; }
    .sp-step h3 { font-size:.98rem; font-weight:800; color:var(--p); margin-bottom:.4rem; }
    .sp-step p { font-size:.83rem; color:var(--mu); line-height:1.6; margin:0; }

    /* TRACKING */
    .sp-track { background:#fff; border:1px solid #E2E8F0; border-radius:20px; padding:2rem; box-shadow:0 14px 36px rgba(15,42,74,.06); }
    .sp-track-row { display:flex; gap:.8rem; flex-wrap:wrap; }
    .sp-track-input { flex:1; min-width:240px; position:relative; }
    .sp-track-input i { position:absolute; left:1.1rem; top:50%; transform:translateY(-50%); color:var(--ac); }
    .sp-track-input input { width:100%; padding:.95rem 1rem .95rem 2.9rem; border:1.5px solid #E2E8F0; border-radius:14px; font-size:.95rem; color:var(--tx); }
    .sp-track-input input::placeholder { color:#64748B; opacity:1; }
    .sp-track-input input:focus { outline:none; border-color:var(--ac2); box-shadow:0 0 0 4px rgba(29,99,220,.14); }
    .sp-track-btn { padding:.95rem 1.8rem; border:0; border-radius:14px; background:var(--ac2); color:#fff; font-weight:700; cursor:pointer; transition:.25s; }
    .sp-track-btn:hover { background:#1A56C4; box-shadow:0 6px 16px rgba(29,99,220,.22); }
    .sp-result { margin-top:1.6rem; border:1px solid #E2E8F0; border-radius:18px; overflow:hidden; }
    .sp-result-head { background:var(--p); color:#fff; padding:1.2rem 1.5rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.8rem; }
    .sp-result-head small { opacity:.7; text-transform:uppercase; font-size:.68rem; letter-spacing:.08em; font-weight:700; }
    .sp-result-head b { font-size:1.15rem; }
    .sp-pill { display:inline-flex; align-items:center; gap:.4rem; padding:.4rem .9rem; border-radius:999px; font-size:.78rem; font-weight:700; }
    .sp-pill { border:1px solid transparent; }
    .sp-pill.ok { background:#DCFCE7; border-color:#16A34A; color:#166534; }
    .sp-pill.info { background:#EFF6FF; border-color:#1D63DC; color:#1E40AF; }
    .sp-pill.warn { background:#FFFBEB; border-color:#F59E0B; color:#92400E; }
    .sp-pill.err { background:#FEF2F2; border-color:#DC2626; color:#991B1B; }
    .sp-result-meta { display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; padding:1.4rem 1.5rem; background:#F8FAFC; border-bottom:1px solid #E2E8F0; }
    .sp-result-meta small { display:block; font-size:.68rem; text-transform:uppercase; letter-spacing:.06em; color:var(--mu); font-weight:700; margin-bottom:.2rem; }
    .sp-result-meta strong, .sp-result-meta span { font-size:.88rem; color:var(--tx); }
    .sp-stepper { position:relative; display:flex; justify-content:space-between; padding:2rem 1.5rem 1.4rem; }
    .sp-stepper::before { content:''; position:absolute; top:2.7rem; left:2.5rem; right:2.5rem; height:4px; background:#E2E8F0; border-radius:2px; }
    .sp-stepper .bar { position:absolute; top:2.7rem; left:2.5rem; height:4px; background:var(--ac); border-radius:2px; transition:width .6s ease; }
    .sp-node { position:relative; z-index:2; text-align:center; flex:1; }
    .sp-node .dot { width:40px; height:40px; margin:0 auto .5rem; border-radius:50%; background:#fff; border:3px solid #E2E8F0; display:grid; place-items:center; color:#94A3B8; font-size:1rem; transition:.3s; }
    .sp-node.done .dot { background:var(--ac); border-color:var(--ac); color:#fff; }
    .sp-node.active .dot { border-color:var(--ac2); color:var(--ac2); animation:spPulse 1.8s infinite; }
    @keyframes spPulse { 50%{box-shadow:0 0 0 8px rgba(29,99,220,.18);} }
    .sp-node small { font-size:.66rem; font-weight:700; color:var(--mu); display:block; max-width:90px; margin:0 auto; }
    .sp-node.done small, .sp-node.active small { color:var(--p); }
    .sp-hist { padding:1.4rem 1.5rem; border-top:1px solid #E2E8F0; }
    .sp-hist h6 { font-weight:800; color:var(--p); display:flex; align-items:center; gap:.5rem; margin-bottom:1rem; }
    .sp-hist h6 i { color:var(--ac); }
    .sp-hist-item { background:#F8FAFC; border-left:3px solid var(--ac); border-radius:10px; padding:.9rem 1.1rem; margin-bottom:.7rem; }
    .sp-hist-item .r { display:flex; justify-content:space-between; align-items:center; margin-bottom:.35rem; }
    .sp-hist-item .st { display:inline-flex; font-size:.72rem; font-weight:800; padding:.2rem .7rem; border:1px solid transparent; border-radius:999px; }
    .sp-hist-item .st.ok { color:#166534; background:#DCFCE7; border-color:#16A34A; }
    .sp-hist-item .st.info { color:#1E40AF; background:#EFF6FF; border-color:#1D63DC; }
    .sp-hist-item .st.warn { color:#92400E; background:#FFFBEB; border-color:#F59E0B; }
    .sp-hist-item .st.err { color:#991B1B; background:#FEF2F2; border-color:#DC2626; }
    .sp-hist-item .dt { font-size:.72rem; color:var(--mu); }
    .sp-hist-item p { margin:0; font-size:.83rem; color:#475569; }
    .sp-done-banner { margin:0 1.5rem 1.5rem; padding:1.1rem 1.3rem; border-radius:14px; background:#F0FDFA; border:1px solid #99F6E4; display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap:wrap; }
    .sp-done-banner .l { display:flex; align-items:center; gap:.8rem; }
    .sp-done-banner .l i { font-size:1.8rem; color:var(--ac); }
    .sp-done-banner b { color:var(--p); display:block; }
    .sp-done-banner small { color:var(--mu); }
    .sp-done-banner a { padding:.6rem 1.2rem; border-radius:11px; background:var(--ac2); color:#fff; font-weight:700; font-size:.85rem; text-decoration:none; transition:.2s; }
    .sp-done-banner a:hover { background:#1A56C4; }

    /* OPD */
    .sp-opd { display:grid; grid-template-columns:repeat(4,1fr); gap:1.2rem; }
    .sp-opdcard { background:#fff; border:1px solid #E2E8F0; border-radius:var(--r); padding:1.5rem; transition:.3s; }
    .sp-opdcard .ic { width:44px; height:44px; border-radius:12px; background:#CCFBF1; color:var(--ac); display:grid; place-items:center; font-size:1.2rem; margin-bottom:.9rem; }
    .sp-opdcard h3 { font-size:.9rem; font-weight:800; color:var(--p); margin-bottom:.15rem; line-height:1.35; }
    .sp-opdcard .al { font-size:.72rem; color:var(--ac); font-weight:800; margin-bottom:.9rem; }
    .sp-opdcard .ct { display:flex; align-items:flex-start; gap:.5rem; font-size:.76rem; color:var(--mu); margin-bottom:.4rem; }
    .sp-opdcard .ct i { color:var(--ac); margin-top:.15rem; }

    /* FAQ */
    .sp-faq { max-width:760px; margin:0 auto; }
    .sp-faq-item { background:#fff; border:1px solid #E2E8F0; border-radius:14px; margin-bottom:.9rem; overflow:hidden; }
    .sp-faq-q { width:100%; display:flex; align-items:center; gap:.7rem; padding:1.15rem 1.3rem; border:0; background:none; font-size:.95rem; font-weight:700; color:var(--p); text-align:left; cursor:pointer; }
    .sp-faq-q:hover { background:#F1F5F9; }
    .sp-faq-q i.q { color:var(--ac); font-size:1.1rem; }
    .sp-faq-q .chev { margin-left:auto; transition:transform .3s; color:var(--mu); }
    .sp-faq-q[aria-expanded="true"] .chev { transform:rotate(180deg); }
    .sp-faq-a { padding:0 1.3rem 1.2rem 3.1rem; font-size:.88rem; color:var(--mu); line-height:1.7; }

    /* FOOTER */
    .sp-footer { background:var(--p); color:#fff; padding:4rem 0 0; }
    .sp-fgrid { display:grid; grid-template-columns:2fr 1fr 1.4fr; gap:3rem; padding-bottom:2.5rem; }
    .sp-fbrand { display:flex; align-items:center; gap:.7rem; margin-bottom:1rem; }
    .sp-fbrand img { height:44px; background:#fff; border-radius:10px; padding:2px; }
    .sp-fbrand b { font-size:1.15rem; font-weight:800; }
    .sp-footer p.fd { font-size:.85rem; color:rgba(255,255,255,.65); line-height:1.7; margin-bottom:1.2rem; }
    .sp-social { display:flex; gap:.6rem; }
    .sp-social a { width:36px; height:36px; border-radius:50%; background:rgba(255,255,255,.1); display:grid; place-items:center; color:#fff; text-decoration:none; transition:.25s; }
    .sp-social a:hover { background:var(--ac); color:#fff; transform:translateY(-3px); }
    .sp-footer h4 { font-size:.95rem; font-weight:800; margin-bottom:1.1rem; }
    .sp-fnav { list-style:none; padding:0; margin:0; }
    .sp-fnav li { margin-bottom:.6rem; }
    .sp-fnav a { color:rgba(255,255,255,.7); text-decoration:none; font-size:.87rem; transition:.2s; }
    .sp-fnav a:hover { color:#0D9488; padding-left:4px; }
    .sp-fnav a i { margin-right:.4rem; font-size:.7rem; color:var(--ac); }
    .sp-fct { list-style:none; padding:0; margin:0; }
    .sp-fct li { display:flex; gap:.7rem; font-size:.85rem; color:rgba(255,255,255,.75); margin-bottom:.8rem; line-height:1.5; }
    .sp-fct i { color:#0D9488; margin-top:.15rem; }
    .sp-fct a { color:inherit; text-decoration:none; }
    .sp-fbot { border-top:1px solid rgba(255,255,255,.12); padding:1.4rem 0; display:flex; justify-content:space-between; flex-wrap:wrap; gap:.6rem; font-size:.8rem; color:rgba(255,255,255,.55); }

    /* FAB */
    .sp-fab { position:fixed; right:1.6rem; width:54px; height:54px; border-radius:50%; display:grid; place-items:center; color:#fff; font-size:1.4rem; text-decoration:none; box-shadow:0 12px 28px rgba(0,0,0,.25); z-index:1040; transition:.3s; }
    .sp-fab:hover { transform:translateY(-4px) scale(1.05); color:#fff; filter:brightness(.9); }
    .sp-fab.phone { bottom:1.6rem; background:#25d366; }
    .sp-fab.top { bottom:5.4rem; background:var(--p); opacity:0; pointer-events:none; }
    .sp-fab.top.show { opacity:1; pointer-events:auto; }
    .offcanvas .btn-success { background:var(--ac2); border-color:var(--ac2); color:#fff; transition:.2s; }
    .offcanvas .btn-success:hover { background:#1A56C4; border-color:#1A56C4; }

    /* RESPONSIVE */
    @media (max-width:1199px){ .sp-opd{grid-template-columns:repeat(3,1fr);} }
    @media (max-width:991px){
        .sp-hero-grid{grid-template-columns:1fr;} .sp-stats,.sp-quick{grid-template-columns:repeat(2,1fr);}
        .sp-feat,.sp-steps{grid-template-columns:repeat(2,1fr);} .sp-opd{grid-template-columns:repeat(2,1fr);}
        .sp-fgrid{grid-template-columns:1fr 1fr;} .sp-links{display:none;}
        .sp-result-meta{grid-template-columns:repeat(2,1fr);}
    }
    @media (max-width:575px){
        .sp-stats,.sp-quick,.sp-feat,.sp-steps,.sp-opd,.sp-fgrid{grid-template-columns:1fr;}
        .sp-cta{padding:2rem 1.6rem;} .sp-node small{font-size:.58rem;}
        .sp-result-meta{grid-template-columns:1fr;}
    }

    /* ===== LOGO FINAL: utuh di semua tempat ===== */
    .sp-brand {
        display: inline-flex !important;
        align-items: center !important;
        gap: .8rem !important;
        padding: .3rem .9rem .3rem .3rem !important;
        background: rgba(255,255,255,.1) !important;
        border: 1px solid rgba(255,255,255,.18) !important;
        border-radius: 16px !important;
        overflow: visible !important;
    }
    .sp-brand img {
        height: 56px !important;
        width: auto !important;
        max-width: none !important;
        object-fit: contain !important;
        background: #fff !important;
        border-radius: 12px !important;
        padding: 3px 4px !important;
        box-shadow: 0 3px 10px rgba(15,42,74,.18) !important;
    }
    .sp-hc-head .t img {
        height: 42px !important;
        width: auto !important;
        object-fit: contain !important;
        border-radius: 10px !important;
        padding: 2px 3px !important;
    }
    .sp-fbrand img {
        height: 50px !important;
        width: auto !important;
        max-width: none !important;
        object-fit: contain !important;
        background: transparent !important;
        border-radius: 0 !important;
        padding: 0 !important;
        box-shadow: none !important;
    }
    .offcanvas-header img {
        height: 38px !important;
        width: auto !important;
        object-fit: contain !important;
        border-radius: 9px !important;
        padding: 2px 3px !important;
    }

    /* ===== HERO CARD LOGO: utuh, tanpa kotak mencolok ===== */
    .sp-hc-head .t img {
        height: 50px !important;
        width: auto !important;
        object-fit: contain !important;
        border-radius: 0 !important;
        background: transparent !important;  /* ← dihapus */
        padding: 0 !important;
        box-shadow: none !important;
        filter: drop-shadow(0 2px 6px rgba(0,0,0,.35));  /* biar tidak tenggelam di latar gelap */
    }

    /* ===== LOGO TANPA BACKGROUND ===== */
    .sp-brand {
        background: transparent !important;
        border: 0 !important;
        padding: 0 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        backdrop-filter: none !important;
    }
    .sp-brand img {
        background: transparent !important;
        border-radius: 0 !important;
        padding: 0 !important;
        box-shadow: none !important;
        height: 52px !important;
        filter: drop-shadow(0 2px 4px rgba(0,0,0,.15));
    }

    .sp-landing section[id] {
        scroll-margin-top: 6rem;
    }

    @media (hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference) {
        .sp-spotlight-card {
            position: relative;
            isolation: isolate;
            overflow: hidden;
        }

        .sp-hero-card.sp-spotlight-card::before,
        .sp-stat.sp-spotlight-card::before,
        .sp-qcard.sp-spotlight-card::before,
        .sp-step.sp-spotlight-card::before,
        .sp-fcard.sp-spotlight-card::after {
            content: '';
            position: absolute;
            inset: 0;
            z-index: 0;
            border-radius: inherit;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease;
        }

        .sp-hero-card.sp-spotlight-card::before {
            background: radial-gradient(
                circle 380px at var(--mouse-x, 50%) var(--mouse-y, 50%),
                rgba(45, 212, 191, 0.16),
                rgba(255, 255, 255, 0.07) 36%,
                transparent 76%
            );
        }

        .sp-stat.sp-spotlight-card::before,
        .sp-qcard.sp-spotlight-card::before,
        .sp-step.sp-spotlight-card::before,
        .sp-fcard.sp-spotlight-card::after {
            background: radial-gradient(
                circle 380px at var(--mouse-x, 50%) var(--mouse-y, 50%),
                rgba(29, 99, 220, 0.12),
                rgba(13, 148, 136, 0.1) 36%,
                transparent 76%
            );
        }

        .sp-spotlight-card > * {
            position: relative;
            z-index: 1;
        }

        .sp-hero-card.sp-spotlight-card:hover::before,
        .sp-stat.sp-spotlight-card:hover::before,
        .sp-qcard.sp-spotlight-card:hover::before,
        .sp-step.sp-spotlight-card:hover::before,
        .sp-fcard.sp-spotlight-card:hover::after {
            opacity: 1;
        }

        .sp-qcard.sp-spotlight-card:hover {
            transform: translateY(-7px);
            border-color: rgba(29, 99, 220, 0.45);
            box-shadow: 0 20px 42px rgba(15, 42, 74, 0.14);
        }

        .sp-landing.sp-motion-ready .sp-qcard.sp-spotlight-card:hover {
            transform: translateY(-7px);
        }

        .sp-stat.sp-spotlight-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 40px rgba(15, 42, 74, 0.12);
        }

        .sp-landing.sp-motion-ready .sp-stat.sp-spotlight-card:hover {
            transform: translateY(-6px);
        }

        .sp-qcard.sp-spotlight-card .go i {
            transition: transform 0.25s ease;
        }

        .sp-qcard.sp-spotlight-card:hover .go i {
            transform: translateX(5px);
        }

        .sp-fcard.sp-spotlight-card:hover {
            transform: translateY(-7px);
            border-color: rgba(29, 99, 220, 0.35);
            box-shadow: 0 20px 44px rgba(15, 42, 74, 0.14);
        }

        .sp-landing.sp-motion-ready .sp-fcard.sp-spotlight-card:hover {
            transform: translateY(-7px);
        }

        .sp-fcard.sp-spotlight-card:hover::before {
            transform: scaleY(1);
        }

        .sp-step.sp-spotlight-card:hover {
            transform: translateY(-7px);
            border-color: rgba(13, 148, 136, 0.38);
            box-shadow: 0 18px 40px rgba(15, 42, 74, 0.12);
        }

        .sp-landing.sp-motion-ready .sp-step.sp-spotlight-card:hover {
            transform: translateY(-7px);
        }

        .sp-opdcard:hover {
            transform: translateY(-6px);
            border-color: rgba(13, 148, 136, 0.4);
            box-shadow: 0 16px 36px rgba(15, 42, 74, 0.08);
        }

        .sp-landing.sp-motion-ready .sp-opdcard:hover {
            transform: translateY(-6px);
        }
    }

    .sp-landing.sp-motion-ready .sp-reveal {
        opacity: 0;
        transform: translateY(18px);
        transition: opacity .45s ease, transform .45s ease;
        transition-delay: var(--sp-reveal-delay, 0ms);
    }

    .sp-landing.sp-motion-ready .sp-reveal.sp-visible {
        opacity: 1;
        transform: translateY(0);
    }

    .sp-fcard {
        --sp-tilt-x: 0deg;
        --sp-tilt-y: 0deg;
        transform-style: preserve-3d;
    }

    .sp-fcard::before {
        z-index: 2;
    }

    @media (hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference) and (min-width: 768px) {
        .sp-magnetic {
            --sp-magnet-x: 0px;
            --sp-magnet-y: 0px;
            transition: transform .18s ease, filter .18s ease;
        }

        .sp-magnetic:hover {
            transform: translate3d(var(--sp-magnet-x), var(--sp-magnet-y), 0) translateY(-2px) scale(1.02);
            filter: brightness(1.05);
        }

        .sp-magnetic:active {
            transform: translate3d(var(--sp-magnet-x), var(--sp-magnet-y), 0) scale(.98);
        }

        .sp-fcard {
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }

        .sp-fcard:hover {
            transform: perspective(900px) rotateX(var(--sp-tilt-x)) rotateY(var(--sp-tilt-y)) translateY(-7px);
            box-shadow: 0 20px 44px rgba(15,42,74,.14);
            border-color: rgba(29, 99, 220, 0.35);
        }

        .sp-landing.sp-motion-ready .sp-fcard.sp-spotlight-card:hover {
            transform: perspective(900px) rotateX(var(--sp-tilt-x)) rotateY(var(--sp-tilt-y)) translateY(-7px);
        }
    }

    @media (hover: none), (pointer: coarse) {
        .sp-fcard,
        .sp-fcard:hover {
            transform: none;
            transform-style: flat;
        }

        .sp-fcard::after,
        .sp-fcard:hover::after {
            opacity: 0;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .sp-landing.sp-motion-ready .sp-reveal,
        .sp-landing.sp-motion-ready .sp-reveal.sp-visible {
            opacity: 1;
            transform: none;
            transition: none;
        }

        .sp-wave-track {
            animation: none;
        }
    }

    @media (max-width: 768px) {
        .sp-hero {
            padding: 7.25rem 0 2.5rem;
        }

        .sp-hero-grid {
            gap: 1.6rem;
        }

        .sp-hero-grid > div {
            min-width: 0;
        }

        .sp-hero-badge {
            max-width: 100%;
            margin-bottom: 1rem;
            white-space: normal;
        }

        .sp-hero h1 {
            margin-bottom: 0.85rem;
            font-size: clamp(1.8rem, 7.5vw, 2.5rem);
            line-height: 1.16;
        }

        .sp-hero p.lead {
            margin-bottom: 1.25rem;
            font-size: 0.98rem;
            line-height: 1.6;
        }

        .sp-hero-btns {
            align-items: flex-start;
            gap: 0.65rem;
            margin-bottom: 1.4rem;
        }

        .sp-hero-btns .sp-btn {
            min-height: 48px;
            max-width: 100%;
            padding: 0.75rem 1.1rem;
            border-radius: 12px;
            font-size: 0.9rem;
        }

        .sp-hero-trust {
            gap: 0.75rem 1rem;
            padding-top: 1rem;
        }

        .sp-hero-trust span {
            min-width: 0;
            align-items: flex-start;
            line-height: 1.4;
        }

        .sp-hero-trust i {
            flex: 0 0 1.1rem;
            margin-top: 0.1em;
            text-align: center;
        }

        .sp-hero-card {
            padding: 1.1rem;
            border-radius: 18px;
        }

        .sp-hc-head {
            flex-wrap: wrap;
            align-items: flex-start;
            gap: 0.65rem;
        }

        .sp-hc-head .t {
            flex: 1 1 180px;
            min-width: 0;
            align-items: flex-start;
            line-height: 1.35;
        }

        .sp-hc-head .t img {
            flex: 0 0 42px;
            width: 42px !important;
            height: 42px !important;
            max-width: 42px;
        }

        .sp-hc-live {
            flex: 0 1 auto;
            max-width: 100%;
            white-space: normal;
            line-height: 1.25;
        }

        .sp-hc-body {
            align-items: center;
            gap: 0.75rem;
            padding: 0.9rem 0;
        }

        .sp-hc-body > div:first-child {
            flex: 1 1 165px;
            min-width: 0;
        }

        .sp-hc-body strong {
            font-size: 1rem;
            line-height: 1.35;
        }

        .sp-hc-body small {
            display: block;
            line-height: 1.45;
        }

        .sp-hc-metric {
            display: flex;
            align-items: baseline;
            gap: 0.35rem;
            min-width: 0;
            padding: 0.5rem 0.7rem;
            border-radius: 999px;
        }

        .sp-hc-metric b {
            font-size: 1.2rem;
        }

        .sp-hc-metric span {
            font-size: 0.62rem;
            white-space: nowrap;
        }

        .sp-hc-flow {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.5rem;
            padding: 0.75rem;
        }

        .sp-hc-flow .step {
            min-width: 0;
            padding: 0.3rem;
        }

        .sp-hc-flow .step small {
            font-size: 0.7rem;
            line-height: 1.3;
        }

        .sp-hc-flow .arr {
            display: none;
        }

        .sp-fab {
            right: calc(1rem + env(safe-area-inset-right, 0px));
        }

        .sp-fab.phone {
            bottom: calc(1rem + env(safe-area-inset-bottom, 0px));
        }

        .sp-fab.top {
            bottom: calc(1rem + env(safe-area-inset-bottom, 0px) + 54px + 0.75rem);
        }
    }

    @media (max-width: 430px) {
        .sp-hero-trust {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: start;
        }

        .sp-hero-trust span {
            gap: 0.4rem;
            font-size: 0.76rem;
        }

        .sp-hero-trust span:first-child {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 575px) {
        .sp-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.65rem;
            margin-top: -1.4rem;
        }

        .sp-stat {
            min-width: 0;
            min-height: 82px;
            gap: 0.55rem;
            padding: 0.75rem 0.65rem;
            border-radius: 14px;
        }

        .sp-stat .ic {
            width: 38px;
            height: 38px;
            flex-basis: 38px;
            border-radius: 11px;
            font-size: 1.05rem;
        }

        .sp-stat > div:last-child {
            min-width: 0;
        }

        .sp-stat b {
            font-size: clamp(1.25rem, 6vw, 1.6rem);
        }

        .sp-stat span {
            display: block;
            font-size: 0.64rem;
            line-height: 1.3;
            letter-spacing: 0.02em;
            overflow-wrap: anywhere;
        }
    }
</style>

{{-- ===================== MARKUP ===================== --}}
<div class="sp-landing">

    {{-- ===== NAVBAR ===== --}}
    <header class="sp-nav" id="spNav">
        <div class="container">
            <div class="sp-nav-inner">
                <a href="#hero" class="sp-brand">
                    <img src="{{ $systemSettings->logoUrl() }}" alt="Logo {{ $systemSettings->app_name }}">
                    <span><b>{{ $systemSettings->app_name }}</b><small>DPMPTSP SOLOK SELATAN</small></span>
                </a>
                <ul class="sp-links">
                    <li><a href="#hero">Beranda</a></li>
                    <li><a href="#alur">Alur Layanan</a></li>
                    <li><a href="#opd">OPD</a></li>
                    <li><a href="#faq">FAQ</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="sp-nav-cta sp-magnetic d-none d-sm-inline-flex">
                            <i class="bi bi-grid-fill"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="sp-nav-cta sp-magnetic d-none d-sm-inline-flex">
                            <i class="bi bi-box-arrow-in-right"></i> Masuk
                        </a>
                    @endauth
                    <button class="sp-burger d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#spMobile">
                        <i class="bi bi-list"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    {{-- Mobile menu --}}
    <div class="offcanvas offcanvas-end text-bg-dark" tabindex="-1" id="spMobile">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title d-flex align-items-center gap-2">
                <img src="{{ $systemSettings->logoUrl() }}" width="30"><b>{{ $systemSettings->app_name }}</b>
            </h5>
            <button class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between">
            <ul class="nav flex-column gap-1">
                <li><a href="#hero" class="nav-link text-white py-2" data-bs-dismiss="offcanvas"><i class="bi bi-house me-2"></i>Beranda</a></li>
                <li><a href="#lacak" class="nav-link text-white py-2" data-bs-dismiss="offcanvas"><i class="bi bi-search me-2"></i>Lacak Permohonan</a></li>
                <li><a href="#alur" class="nav-link text-white py-2" data-bs-dismiss="offcanvas"><i class="bi bi-diagram-3 me-2"></i>Alur Layanan</a></li>
                <li><a href="#opd" class="nav-link text-white py-2" data-bs-dismiss="offcanvas"><i class="bi bi-building me-2"></i>Direktori OPD</a></li>
                <li><a href="#faq" class="nav-link text-white py-2" data-bs-dismiss="offcanvas"><i class="bi bi-question-circle me-2"></i>FAQ</a></li>
            </ul>
            <div class="d-grid pt-3 border-top border-secondary border-opacity-25">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-success fw-bold py-2"><i class="bi bi-grid-fill me-2"></i>Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-light fw-bold py-2"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk / Ajukan Izin</a>
                @endauth
            </div>
        </div>
    </div>

    {{-- ===== HERO ===== --}}
    <section class="sp-hero" id="hero">
        <div class="container">
            <div class="sp-hero-grid">
                <div>
                    <span class="sp-hero-badge"><i class="bi bi-patch-check-fill"></i> Portal Resmi Pemkab Solok Selatan</span>
                    <h1>Perizinan Solok Selatan,<br><span class="hl">lebih mudah</span> dari satu portal</h1>
                    <p class="lead">Ajukan izin, unggah persyaratan, dan pantau prosesnya secara online melalui {{ $systemSettings->app_name }} DPMPTSP Kabupaten Solok Selatan.</p>
                    <div class="sp-hero-btns">
                        @auth
                            @if ($user?->isPemohon())
                                <a href="{{ route('permohonan.create') }}" class="sp-btn sp-btn-lime sp-magnetic">
                                    Ajukan Permohonan <i class="bi bi-arrow-right"></i>
                                </a>
                            @else
                                <a href="{{ route('permohonan.index') }}" class="sp-btn sp-btn-lime sp-magnetic">
                                    Lihat Permohonan <i class="bi bi-arrow-right"></i>
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="sp-btn sp-btn-lime sp-magnetic">Ajukan Permohonan <i class="bi bi-arrow-right"></i></a>
                        @endauth
                        <a href="#lacak" class="sp-btn sp-btn-ghost"><i class="bi bi-search"></i> Lacak Permohonan</a>
                    </div>
                    <div class="sp-hero-trust">
                        <span><i class="bi bi-file-earmark-check-fill"></i> Penerbitan SK Izin Resmi</span>
                        <span><i class="bi bi-buildings-fill"></i> {{ number_format($totalOpd, 0, ',', '.') }} OPD Teknis Terhubung</span>
                        <span><i class="bi bi-shield-lock-fill"></i> {{ number_format($totalJenisIzin, 0, ',', '.') }} Jenis Layanan</span>
                    </div>
                </div>
                <div>
                    <div class="sp-hero-card sp-spotlight-card">
                        <div class="sp-hc-head">
                            <span class="t"><img src="{{ $systemSettings->logoUrl() }}" alt=""> Pelayanan Perizinan Terpadu</span>
                            <span class="sp-hc-live"><i class="bi bi-circle-fill"></i> Portal resmi</span>
                        </div>
                        <div class="sp-hc-body">
                            <div>
                                <span class="kick">{{ $systemSettings->app_name }} · DPMPTSP</span>
                                <strong>Semua proses izin, dalam satu alur.</strong>
                                <small>Mulai dari pengajuan hingga surat keputusan terbit.</small>
                            </div>
                            <div class="sp-hc-metric"><b>{{ number_format($totalJenisIzin, 0, ',', '.') }}</b><span>jenis layanan</span></div>
                        </div>
                        <div class="sp-hc-flow">
                            <div class="step"><i class="bi bi-file-earmark-plus"></i><small>Ajukan</small></div>
                            <i class="bi bi-arrow-right arr"></i>
                            <div class="step"><i class="bi bi-check2-square"></i><small>Verifikasi</small></div>
                            <i class="bi bi-arrow-right arr"></i>
                            <div class="step"><i class="bi bi-buildings"></i><small>OPD</small></div>
                            <i class="bi bi-arrow-right arr"></i>
                            <div class="step"><i class="bi bi-patch-check"></i><small>Izin terbit</small></div>
                        </div>
                        <div class="sp-hc-foot"><i class="bi bi-file-earmark-check"></i> SK Izin Sah &amp; Terverifikasi</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="sp-wave" aria-hidden="true">
            <svg class="sp-wave-track sp-wave-back" viewBox="0 0 2880 120" preserveAspectRatio="none">
                <path fill="#CCFBF1" d="M0 52 C240 92 480 92 720 52 C960 12 1200 12 1440 52 C1680 92 1920 92 2160 52 C2400 12 2640 12 2880 52 V120 H0 Z"></path>
            </svg>
            <svg class="sp-wave-track sp-wave-front" viewBox="0 0 2880 120" preserveAspectRatio="none">
                <path fill="#F8FAFC" d="M0 72 C240 100 480 100 720 72 C960 44 1200 44 1440 72 C1680 100 1920 100 2160 72 C2400 44 2640 44 2880 72 V120 H0 Z"></path>
            </svg>
        </div>
    </section>

    {{-- ===== STATS ===== --}}
    <div class="container">
        <div class="sp-stats">
            <div class="sp-stat sp-spotlight-card"><div class="ic" style="background:#CCFBF1;color:#0D9488;"><i class="bi bi-folder-check"></i></div><div><b>{{ number_format($totalPermohonan, 0, ',', '.') }}</b><span>Permohonan</span></div></div>
            <div class="sp-stat sp-spotlight-card"><div class="ic" style="background:#DCFCE7;color:#16A34A;"><i class="bi bi-patch-check"></i></div><div><b>{{ number_format($totalIzinTerbit, 0, ',', '.') }}</b><span>Izin Terbit</span></div></div>
            <div class="sp-stat sp-spotlight-card"><div class="ic" style="background:#CCFBF1;color:#0D9488;"><i class="bi bi-building-check"></i></div><div><b>{{ number_format($totalOpd, 0, ',', '.') }}</b><span>OPD Terdaftar</span></div></div>
            <div class="sp-stat sp-spotlight-card"><div class="ic" style="background:#CCFBF1;color:#0D9488;"><i class="bi bi-file-earmark-medical"></i></div><div><b>{{ number_format($totalJenisIzin, 0, ',', '.') }}</b><span>Layanan Izin</span></div></div>
        </div>
    </div>

    {{-- ===== QUICK ACTIONS ===== --}}
    <section class="sp-sec">
        <div class="container">
            <div class="sp-sec-head">
                <span class="sp-tag">Selamat Datang</span>
                <span class="visually-hidden">Layanan Perizinan Online</span>
                <h2>{{ $systemSettings->app_name }} — Portal Perizinan Terpadu</h2>
                <p>Semua kebutuhan perizinan Anda dalam satu pintu, dari pengajuan sampai dokumen resmi terbit.</p>
            </div>
            <div class="sp-quick">
                <a href="{{ route('login') }}" class="sp-qcard sp-spotlight-card">
                    <div class="ic"><i class="bi bi-file-earmark-plus"></i></div>
                    <h3>Ajukan Izin Baru</h3><p>Isi formulir, unggah persyaratan, dan pantau prosesnya tanpa ke kantor.</p>
                    <span class="go">Mulai Sekarang <i class="bi bi-arrow-right"></i></span>
                </a>
                <a href="#lacak" class="sp-qcard sp-spotlight-card">
                    <div class="ic"><i class="bi bi-search"></i></div>
                    <h3>Lacak Permohonan</h3><p>Cek posisi berkas Anda kapan saja dengan nomor registrasi.</p>
                    <span class="go">Lacak Sekarang <i class="bi bi-arrow-right"></i></span>
                </a>
                <a href="#opd" class="sp-qcard sp-spotlight-card">
                    <div class="ic"><i class="bi bi-building"></i></div>
                    <h3>Direktori OPD</h3><p>Kenali dinas teknis yang menangani rekomendasi izin Anda.</p>
                    <span class="go">Lihat OPD <i class="bi bi-arrow-right"></i></span>
                </a>
                <a href="#faq" class="sp-qcard sp-spotlight-card">
                    <div class="ic"><i class="bi bi-question-circle"></i></div>
                    <h3>Pusat Bantuan</h3><p>Jawaban cepat untuk pertanyaan seputar prosedur perizinan.</p>
                    <span class="go">Baca FAQ <i class="bi bi-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </section>

    {{-- ===== CTA BANNER ===== --}}
    <section class="pb-2">
        <div class="container">
            <div class="sp-cta">
                <div>
                    <h3>Siap mengurus izin tanpa antre?</h3>
                    <p>Proses online, transparan, dan SK resmi bisa diunduh langsung dari akun Anda.</p>
                </div>
                <a href="{{ route('login') }}" class="sp-btn sp-btn-lime sp-magnetic">Ajukan Izin Sekarang <i class="bi bi-arrow-up-right"></i></a>
            </div>
        </div>
    </section>

    {{-- ===== KEUNGGULAN ===== --}}
    <section class="sp-sec">
        <div class="container">
            <div class="sp-sec-head">
                <span class="sp-tag">Keunggulan Layanan</span>
                <h2>Mengapa Memilih Portal {{ $systemSettings->app_name }}?</h2>
                <p>Transformasi digital perizinan Pemkab Solok Selatan untuk pelayanan yang cepat, akuntabel, dan bebas pungli.</p>
            </div>
            <div class="sp-feat">
                <div class="sp-fcard sp-spotlight-card"><div class="ic"><i class="bi bi-file-earmark-check-fill"></i></div><h3>SK Izin Setelah Verifikasi</h3><p>Surat Keputusan diunduh setelah Kepala Dinas membubuhkan tanda tangan elektronik.</p></div>
                <div class="sp-fcard sp-spotlight-card"><div class="ic"><i class="bi bi-cash-coin"></i></div><h3>Proses Transparan</h3><p>Pantau tahapan verifikasi dan tindak lanjut permohonan secara real-time.</p></div>
                <div class="sp-fcard sp-spotlight-card"><div class="ic"><i class="bi bi-geo-alt-fill"></i></div><h3>Integrasi Peta Geospasial</h3><p>Tandai titik koordinat lokasi usaha secara interaktif untuk identifikasi tata ruang.</p></div>
                <div class="sp-fcard sp-spotlight-card"><div class="ic"><i class="bi bi-buildings"></i></div><h3>Kolaborasi Lintas OPD</h3><p>Rekomendasi teknis antar instansi dilakukan online tanpa bolak-balik kantor dinas.</p></div>
                <div class="sp-fcard sp-spotlight-card"><div class="ic"><i class="bi bi-bell-fill"></i></div><h3>Pelacakan Realtime</h3><p>Ikuti setiap perkembangan berkas lewat nomor registrasi dan catatan petugas.</p></div>
                <div class="sp-fcard sp-spotlight-card"><div class="ic"><i class="bi bi-headset"></i></div><h3>Helpdesk Responsif</h3><p>Konsultasi via WhatsApp dan tatap muka di Kantor DPMPTSP Solok Selatan.</p></div>
            </div>
        </div>
    </section>

    {{-- ===== ALUR LAYANAN ===== --}}
    <section class="sp-sec" id="alur" style="background:#fff;">
        <div class="container">
            <div class="sp-sec-head">
                <span class="sp-tag">Prosedur Pelayanan</span>
                <h2>4 Langkah Mudah Pengurusan Izin</h2>
                <p>Tanpa antre di loket, tanpa berkas kertas menumpuk.</p>
            </div>
            <div class="sp-steps">
                <div class="sp-step sp-spotlight-card"><span class="num">01</span><div class="ic"><i class="bi bi-person-plus-fill"></i></div><h3>Daftar &amp; Masuk</h3><p>Buat akun online dengan NIK, nama, WhatsApp, dan email aktif.</p></div>
                <div class="sp-step sp-spotlight-card"><span class="num">02</span><div class="ic"><i class="bi bi-cloud-arrow-up-fill"></i></div><h3>Pilih Izin &amp; Unggah</h3><p>Pilih jenis izin, tandai lokasi di peta, unggah dokumen PDF/gambar.</p></div>
                <div class="sp-step sp-spotlight-card"><span class="num">03</span><div class="ic"><i class="bi bi-building-check"></i></div><h3>Verifikasi &amp; Rekomendasi</h3><p>DPMPTSP cek administrasi; OPD teknis melakukan survei &amp; rekomendasi.</p></div>
                <div class="sp-step sp-spotlight-card"><span class="num">04</span><div class="ic"><i class="bi bi-file-earmark-check"></i></div><h3>Terbit SK Izin Resmi</h3><p>Kepala Dinas menandatangani SK; pemohon langsung mengunduh dokumen.</p></div>
            </div>
        </div>
    </section>

    {{-- ===== LACAK PERMOHONAN ===== --}}
    <section class="sp-sec" id="lacak">
        <div class="container">
            <div class="sp-sec-head">
                <span class="sp-tag"><i class="bi bi-compass"></i> Transparansi Publik</span>
                <h2>Lacak Status Permohonan Anda</h2>
                <p>Ketahui posisi dan tahapan berkas izin Anda secara transparan tanpa perlu datang ke kantor.</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="sp-track">
                        <form wire:submit="trackPermohonan">
                            <div class="sp-track-row">
                                <div class="sp-track-input">
                                    <i class="bi bi-search"></i>
                                    <input type="text" wire:model="trackingQuery" placeholder="Masukkan Nomor Registrasi (Contoh: REG-202610-0001)..." aria-label="Nomor Registrasi">
                                </div>
                                <button type="submit" class="sp-track-btn" wire:loading.attr="disabled">
                                    <span wire:loading.remove wire:target="trackPermohonan"><i class="bi bi-search me-1"></i>Lacak Sekarang</span>
                                    <span wire:loading wire:target="trackPermohonan"><span class="spinner-border spinner-border-sm me-1"></span>Mencari...</span>
                                </button>
                            </div>
                        </form>
                        @if($trackingError)
                            <div class="alert alert-warning mt-3 mb-0 rounded-3 d-flex align-items-center gap-3">
                                <i class="bi bi-exclamation-triangle-fill fs-4 text-warning"></i><div class="small">{{ $trackingError }}</div>
                            </div>
                        @endif
                    </div>

                    @if($trackedPermohonan)
                        @php
                            $status = $trackedPermohonan['status'];
                            $c1 = true;
                            $c2 = in_array($status, ['Survei Lapangan','Survey Lapangan','Pengecekan Akhir','Approval Kabid','Menunggu Tanda Tangan Kepala Dinas','Izin Terbit','Terbit']);
                            $c3 = in_array($status, ['Pengecekan Akhir','Approval Kabid','Menunggu Tanda Tangan Kepala Dinas','Izin Terbit','Terbit']);
                            $c4 = in_array($status, ['Menunggu Tanda Tangan Kepala Dinas','Izin Terbit','Terbit']);
                            $c5 = in_array($status, ['Izin Terbit','Terbit']);
                            $prog = 16; if($c2) $prog=32; if($c3) $prog=50; if($status==='Approval Kabid') $prog=67; if($c4) $prog=83; if($c5) $prog=100;
                            $pill = match($status){ 'Izin Terbit','Terbit'=>'ok', 'Survei Lapangan','Survey Lapangan','Pengecekan Akhir','Approval Kabid'=>'info', 'Perlu Revisi Dokumen','Ditolak'=>'err', default=>'warn' };
                            $historyPill = static fn (string $historyStatus): string => match($historyStatus) {
                                'Izin Terbit', 'Terbit' => 'ok',
                                'Survei Lapangan', 'Survey Lapangan', 'Pengecekan Akhir', 'Approval Kabid' => 'info',
                                'Perlu Revisi Dokumen', 'Ditolak' => 'err',
                                default => 'warn',
                            };
                        @endphp
                        <div class="sp-result mt-4">
                            <div class="sp-result-head">
                                <div><small>Nomor Registrasi</small><b>{{ $trackedPermohonan['no_registrasi'] }}</b></div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="sp-pill {{ $pill }}"><i class="bi bi-record-circle-fill"></i>{{ $status === 'Approval Kabid' ? 'Persetujuan Kepala Bidang' : $status }}</span>
                                    <button wire:click="resetTracking" class="btn btn-sm btn-outline-light rounded-circle" style="width:32px;height:32px;"><i class="bi bi-x-lg"></i></button>
                                </div>
                            </div>
                            <div class="sp-result-meta">
                                <div><small>Nama Usaha</small><strong>{{ $trackedPermohonan['nama_usaha'] }}</strong></div>
                                <div><small>Jenis Izin</small><strong>{{ $trackedPermohonan['jenis_izin_nama'] }}</strong></div>
                                <div><small>OPD Pembina</small><strong>{{ $trackedPermohonan['opd_nama'] }}</strong></div>
                                <div><small>Tanggal Pengajuan</small><span>{{ $trackedPermohonan['tanggal_pengajuan'] }} WIB</span></div>
                                <div><small>Lokasi Izin</small><span class="text-truncate d-block">{{ $trackedPermohonan['lokasi_izin'] }}</span></div>
                                <div><small>Klasifikasi</small><span class="sp-pill" style="background:#F1F5F9;color:#334155;border-color:#E2E8F0;">{{ $trackedPermohonan['klasifikasi'] }}</span></div>
                            </div>
                            <div class="sp-stepper">
                                <div class="bar" style="width: calc({{ $prog }}% - 2rem);"></div>
                                <div class="sp-node {{ $c1 ? 'done' : '' }}"><div class="dot"><i class="bi bi-file-earmark-check-fill"></i></div><small>1. Diajukan</small></div>
                                <div class="sp-node {{ $c2 ? 'done' : ($status=='Verifikasi Administrasi' ? 'active':'') }}"><div class="dot"><i class="bi bi-person-check-fill"></i></div><small>2. Verifikasi</small></div>
                                <div class="sp-node {{ $c3 ? 'done' : (in_array($status,['Survei Lapangan','Survey Lapangan']) ? 'active':'') }}"><div class="dot"><i class="bi bi-geo-alt-fill"></i></div><small>3. Survei OPD</small></div>
                                <div class="sp-node {{ $c4 ? 'done' : ($status==='Approval Kabid' ? 'active':'') }}"><div class="dot"><i class="bi bi-person-badge-fill"></i></div><small>4. Kabid</small></div>
                                <div class="sp-node {{ $c5 ? 'done' : ($status==='Menunggu Tanda Tangan Kepala Dinas' ? 'active':'') }}"><div class="dot"><i class="bi bi-pen-fill"></i></div><small>5. TTD Kadis</small></div>
                                <div class="sp-node {{ $c5 ? 'done' : '' }}"><div class="dot"><i class="bi bi-patch-check-fill"></i></div><small>6. Izin Terbit</small></div>
                            </div>
                            <div class="sp-hist">
                                <h6><i class="bi bi-clock-history"></i> Riwayat Jejak Audit</h6>
                                @forelse($trackedPermohonan['riwayat'] as $h)
                                    <div class="sp-hist-item">
                                        <div class="r"><span class="st {{ $historyPill($h['status']) }}">{{ $h['status'] }}</span><span class="dt">{{ $h['created_at'] }} WIB</span></div>
                                        <p>{{ $h['catatan'] }}</p>
                                    </div>
                                @empty
                                    <p class="text-muted small mb-0">Belum ada catatan riwayat tambahan.</p>
                                @endforelse
                            </div>
                            @if($c5)
                                <div class="sp-done-banner">
                                    <div class="l"><i class="bi bi-patch-check-fill"></i><div><b>Dokumen Izin Resmi Telah Terbit!</b><small>SK telah ditandatangani Kepala Dinas DPMPTSP.</small></div></div>
                                    @auth
                                        <a href="{{ route('permohonan.index') }}"><i class="bi bi-cloud-arrow-down me-1"></i>Unduh Izin</a>
                                    @else
                                        <a href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right me-1"></i>Masuk untuk Unduh</a>
                                    @endauth
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- ===== OPD ===== --}}
    <section class="sp-sec" id="opd" style="background:#fff;">
        <div class="container">
            <div class="sp-sec-head">
                <span class="sp-tag"><i class="bi bi-building"></i> Sinergi Pemerintahan</span>
                <h2>Direktori OPD Teknis Terintegrasi</h2>
                <p>Dinas yang terhubung dalam sistem rekomendasi perizinan {{ $systemSettings->app_name }}.</p>
            </div>
            <div class="sp-opd">
                @forelse($opdList as $opd)
                    <div class="sp-opdcard">
                        <div class="ic"><i class="bi bi-bank2"></i></div>
                        <h3>{{ $opd->nama }}</h3>
                        <div class="al">{{ $opd->singkatan ?? 'OPD' }}</div>
                        <div class="ct"><i class="bi bi-geo-alt"></i><span>{{ Str::limit($opd->alamat ?? 'Komplek Perkantoran Solok Selatan', 34) }}</span></div>
                        <div class="ct"><i class="bi bi-telephone"></i><span>{{ $opd->telepon ?? $systemSettings->office_phone }}</span></div>
                        <div class="ct"><i class="bi bi-envelope"></i><span>{{ $opd->email ?? 'opd@solselkab.go.id' }}</span></div>
                    </div>
                @empty
                    <p class="text-center text-muted">Data OPD sedang dimuat.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ===== FAQ ===== --}}
    <section class="sp-sec" id="faq">
        <div class="container">
            <div class="sp-sec-head">
                <span class="sp-tag"><i class="bi bi-question-circle-fill"></i> Pusat Bantuan</span>
                <h2>Pertanyaan yang Sering Diajukan</h2>
                <p>Jawaban cepat seputar prosedur perizinan online di Kabupaten Solok Selatan.</p>
            </div>
            <div class="sp-faq">
                @php $faqs = [
                    ['Bagaimana cara memantau proses perizinan melalui '.$systemSettings->app_name.'?','Masuk ke akun pemohon, buka menu <strong>Riwayat Permohonan</strong>, lalu pilih detail permohonan untuk melihat tahap pemeriksaan sampai izin diterbitkan.'],
                    ['Kapan SK izin bisa diunduh?','SK diterbitkan setelah pemeriksaan selesai dan ditandatangani Kepala Dinas. Pemohon dapat mengunduh dokumen melalui akun '. $systemSettings->app_name .'.'],
                    ['Bagaimana jika berkas yang saya unggah dinyatakan belum lengkap?','Permohonan tidak langsung digugurkan. Status berubah menjadi <em>Perlu Revisi Dokumen</em> disertai catatan spesifik, dan Anda dapat mengunggah perbaikan.'],
                    ['Berapa lama estimasi waktu penerbitan izin?','Mengikuti ketentuan tiap jenis izin, termasuk waktu pemeriksaan OPD teknis. Perkiraan proses ditampilkan pada detail permohonan Anda.'],
                    ['Apakah saya harus datang ke kantor dinas untuk mengambil surat izin?','<strong>Tidak perlu.</strong> Dokumen izin berbentuk PDF digital resmi yang dapat diunduh dan dicetak mandiri kapan saja.'],
                ]; @endphp
                <div class="accordion" id="spFaq">
                    @foreach($faqs as $i => $f)
                        <div class="sp-faq-item">
                            <button class="sp-faq-q" data-bs-toggle="collapse" data-bs-target="#spFaq{{ $i }}" aria-expanded="{{ $i===0?'true':'false' }}">
                                <i class="bi bi-question-circle q"></i><span>{{ $f[0] }}</span><i class="bi bi-chevron-down chev"></i>
                            </button>
                            <div id="spFaq{{ $i }}" class="accordion-collapse collapse {{ $i===0?'show' : '' }}" data-bs-parent="#spFaq">
                                <div class="sp-faq-a">{!! $f[1] !!}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ===== FOOTER ===== --}}
    <footer class="sp-footer">
        <div class="container">
            <div class="sp-fgrid">
                <div>
                    <div class="sp-fbrand"><img src="{{ $systemSettings->logoUrl() }}" alt=""><b>{{ strtoupper($systemSettings->app_name) }}</b></div>
                    <p class="fd">Sistem Informasi Perizinan Terpadu DPMPTSP Kabupaten Solok Selatan. Pelayanan izin online yang transparan, akuntabel, dan terpadu.</p>
                    <div class="sp-social">
                        @foreach($systemSettings->social_links ?? [] as $sl)
                            @php $ic = match(strtolower($sl['platform']??'')){ 'facebook'=>'bi-facebook','instagram'=>'bi-instagram','youtube'=>'bi-youtube','tiktok'=>'bi-tiktok','whatsapp'=>'bi-whatsapp','x'=>'bi-twitter-x', default=>'bi-globe' }; @endphp
                            <a href="{{ $sl['url'] }}" target="_blank" rel="noopener"><i class="bi {{ $ic }}"></i></a>
                        @endforeach
                    </div>
                </div>
                <div>
                    <h4>Navigasi</h4>
                    <ul class="sp-fnav">
                        <li><a href="#hero"><i class="bi bi-chevron-right"></i>Beranda</a></li>
                        <li><a href="#lacak"><i class="bi bi-chevron-right"></i>Lacak Status</a></li>
                        <li><a href="#alur"><i class="bi bi-chevron-right"></i>Alur Prosedur</a></li>
                        <li><a href="#opd"><i class="bi bi-chevron-right"></i>Direktori OPD</a></li>
                        <li><a href="#faq"><i class="bi bi-chevron-right"></i>FAQ</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Kantor DPMPTSP</h4>
                    <ul class="sp-fct">
                        <li><i class="bi bi-geo-alt-fill"></i><span>{{ $systemSettings->office_location }}</span></li>
                        <li><i class="bi bi-telephone-fill"></i><a href="{{ $systemSettings->officePhoneHref() }}">{{ $systemSettings->office_phone }}</a></li>
                        <li><i class="bi bi-envelope-fill"></i><a href="mailto:{{ $systemSettings->office_email }}">{{ $systemSettings->office_email }}</a></li>
                        <li><i class="bi bi-clock-fill"></i><span>{{ $systemSettings->office_hours }}</span></li>
                    </ul>
                </div>
            </div>
            <div class="sp-fbot">
                <span>&copy; {{ date('Y') }} <strong>{{ $systemSettings->app_name }}</strong> · DPMPTSP Kab. Solok Selatan</span>
                <span>Pemerintah Kabupaten Solok Selatan · SPBE</span>
            </div>
        </div>
    </footer>

    {{-- FAB --}}
    <a href="{{ $systemSettings->officePhoneHref() }}" class="sp-fab phone" title="Telepon Kantor"><i class="bi bi-telephone-fill"></i></a>
    <a href="#hero" class="sp-fab top" id="spTop" title="Kembali ke atas"><i class="bi bi-arrow-up"></i></a>
</div>

<script>
    (function(){
        const page = document.querySelector('.sp-landing');
        if (!page) {
            return;
        }

        const nav = page.querySelector('#spNav');
        const top = page.querySelector('#spTop');
        let scrollFrame = null;

        const updateScrollState = () => {
            if (scrollFrame !== null) {
                return;
            }

            scrollFrame = window.requestAnimationFrame(() => {
                nav?.classList.toggle('scrolled', window.scrollY > 40);
                top?.classList.toggle('show', window.scrollY > 300);
                scrollFrame = null;
            });
        };

        window.addEventListener('scroll', updateScrollState, { passive: true });
        updateScrollState();

        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        page.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', event => {
                const targetId = anchor.getAttribute('href');
                const target = targetId && targetId !== '#' ? document.querySelector(targetId) : null;

                if (target) {
                    event.preventDefault();
                    target.scrollIntoView({
                        behavior: reducedMotion ? 'auto' : 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        const revealItems = page.querySelectorAll('.sp-sec-head, .sp-stat, .sp-qcard, .sp-cta, .sp-fcard, .sp-step, .sp-track, .sp-opdcard, .sp-faq-item');
        if (!reducedMotion && 'IntersectionObserver' in window) {
            const revealObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('sp-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -32px 0px' });

            revealItems.forEach((element, index) => {
                element.classList.add('sp-reveal');
                element.style.setProperty('--sp-reveal-delay', `${Math.min(index % 4, 3) * 55}ms`);
                revealObserver.observe(element);
            });
            page.classList.add('sp-motion-ready');
        }

        const canUseCursorEffects = window.matchMedia('(hover: hover) and (pointer: fine) and (min-width: 768px)').matches;
        const canUseSpotlight = window.matchMedia('(hover: hover) and (pointer: fine)').matches && !reducedMotion;

        if (canUseSpotlight) {
            page.querySelectorAll('.sp-spotlight-card').forEach(card => {
                card.addEventListener('pointermove', event => {
                    const bounds = card.getBoundingClientRect();
                    card.style.setProperty('--mouse-x', `${event.clientX - bounds.left}px`);
                    card.style.setProperty('--mouse-y', `${event.clientY - bounds.top}px`);
                });
                card.addEventListener('pointerleave', () => {
                    card.style.removeProperty('--mouse-x');
                    card.style.removeProperty('--mouse-y');
                });
            });
        }

        if (canUseCursorEffects && !reducedMotion) {
            page.querySelectorAll('.sp-magnetic').forEach(button => {
                button.addEventListener('pointermove', event => {
                    const bounds = button.getBoundingClientRect();
                    const offsetX = (event.clientX - bounds.left - bounds.width / 2) * 0.12;
                    const offsetY = (event.clientY - bounds.top - bounds.height / 2) * 0.16;
                    button.style.setProperty('--sp-magnet-x', `${offsetX}px`);
                    button.style.setProperty('--sp-magnet-y', `${offsetY}px`);
                });
                button.addEventListener('pointerleave', () => {
                    button.style.removeProperty('--sp-magnet-x');
                    button.style.removeProperty('--sp-magnet-y');
                });
            });

            page.querySelectorAll('.sp-fcard').forEach(card => {
                card.addEventListener('pointermove', event => {
                    const bounds = card.getBoundingClientRect();
                    const x = event.clientX - bounds.left;
                    const y = event.clientY - bounds.top;
                    const rotateY = ((x / bounds.width) - 0.5) * 8;
                    const rotateX = (0.5 - (y / bounds.height)) * 8;

                    card.style.setProperty('--sp-tilt-x', `${rotateX}deg`);
                    card.style.setProperty('--sp-tilt-y', `${rotateY}deg`);
                });
                card.addEventListener('pointerleave', () => {
                    card.style.removeProperty('--sp-tilt-x');
                    card.style.removeProperty('--sp-tilt-y');
                });
            });
        }
    })();
</script>