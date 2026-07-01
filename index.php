<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact | Elvis Kahwai</title>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg: #1a0410; --surface: #200814; --border: #3d0820;
      --accent: #e05070; --accent2: #f08da0; --danger: #ff6b6b;
      --text: #fce8ec; --muted: #a06070;
      --display: 'Syne', sans-serif; --body: 'Space Grotesk', sans-serif;
    }
    body { background: var(--bg); color: var(--text); font-family: var(--body); min-height: 100vh; display: flex; flex-direction: column; }

    nav { display:flex; justify-content:space-between; align-items:center; padding:1rem 5vw; background:var(--surface); border-bottom:1px solid var(--border); }
    .logo { font-family:var(--display); font-weight:800; font-size:1.2rem; text-decoration:none; color:var(--text); }
    .logo span { color:var(--accent); }
    .back { font-size:0.82rem; color:var(--muted); text-decoration:none; }
    .back:hover { color:var(--text); }

    .page { flex:1; display:grid; grid-template-columns:1fr 1fr; max-width:1000px; margin:0 auto; width:100%; padding:4rem 5vw; gap:4rem; align-items:center; }

    .left-info .eyebrow { font-size:0.75rem; font-weight:700; letter-spacing:0.15em; text-transform:uppercase; color:var(--accent2); margin-bottom:0.8rem; display:flex; align-items:center; gap:0.5rem; }
    .left-info .eyebrow::before { content:''; display:block; width:1.5rem; height:2px; background:var(--accent2); }
    .left-info h1 { font-family:var(--display); font-size:clamp(2rem,4vw,3rem); font-weight:800; letter-spacing:-0.02em; margin-bottom:1rem; line-height:1.1; }
    .left-info h1 span { background:linear-gradient(135deg,var(--accent),var(--accent2)); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
    .left-info p { color:var(--muted); font-size:0.95rem; line-height:1.75; margin-bottom:2rem; }

    .contact-detail { display:flex; align-items:center; gap:0.8rem; margin-bottom:1rem; }
    .contact-detail .icon { width:36px; height:36px; background:var(--surface); border:1px solid var(--border); border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:1rem; flex-shrink:0; }
    .contact-detail .info .label { font-size:0.7rem; color:var(--muted); font-weight:600; text-transform:uppercase; letter-spacing:0.08em; }
    .contact-detail .info .val { font-size:0.88rem; color:var(--text); }

    
    .form-card { background:var(--surface); border:1px solid var(--border); border-radius:16px; padding:2rem; }
    .form-card h2 { font-family:var(--display); font-size:1.2rem; font-weight:800; margin-bottom:1.5rem; }

    .form-row { display:grid; grid-template-columns:1fr 1fr; gap:0.8rem; }
    .form-group { margin-bottom:1rem; }
    .form-group label { display:block; font-size:0.73rem; font-weight:700; color:var(--muted); margin-bottom:0.4rem; text-transform:uppercase; letter-spacing:0.08em; }
    .form-group input, .form-group textarea {
      width:100%; background:var(--bg); border:1px solid var(--border); border-radius:8px;
      padding:0.75rem 0.9rem; font-family:var(--body); font-size:0.9rem; color:var(--text);
      outline:none; transition:border-color 0.2s; resize:none;
    }
    .form-group input:focus, .form-group textarea:focus { border-color:var(--accent); }
    .form-group input::placeholder, .form-group textarea::placeholder { color:var(--muted); }

    .btn-send { width:100%; padding:0.9rem; background:var(--accent); color:#fff; border:none; border-radius:8px; font-family:var(--body); font-size:0.92rem; font-weight:700; cursor:pointer; transition:background 0.2s,transform 0.15s; display:flex; align-items:center; justify-content:center; gap:0.5rem; }
    .btn-send:hover { background:#7b73ff; transform:translateY(-1px); }
    .btn-send:disabled { opacity:0.6; cursor:not-allowed; transform:none; }

    .error-msg { color:var(--danger); font-size:0.8rem; margin-top:0.5rem; }

    
    .success-state { text-align:center; padding:2rem 1rem; display:none; }
    .success-state .check { font-size:3rem; margin-bottom:1rem; }
    .success-state h3 { font-family:var(--display); font-size:1.3rem; font-weight:800; margin-bottom:0.5rem; color:var(--accent2); }
    .success-state p { color:var(--muted); font-size:0.88rem; line-height:1.7; margin-bottom:1.5rem; }
    .btn-again { background:transparent; border:1px solid var(--border); color:var(--text); border-radius:8px; padding:0.6rem 1.2rem; font-family:var(--body); font-size:0.85rem; font-weight:600; cursor:pointer; transition:border-color 0.2s; }
    .btn-again:hover { border-color:var(--accent); color:var(--accent); }

    @media(max-width:680px) {
      .page { grid-template-columns:1fr; gap:2rem; padding:2rem 5vw; }
      .form-row { grid-template-columns:1fr; }
    }
  </style>
</head>
<body>

<nav>
  <a href="../index.html" class="logo">Elvis<span>.</span></a>
  <a href="http://localhost/portfolio/index.html" style="font-size:0.82rem;color:var(--muted);text-decoration:none;border:1px solid var(--border);border-radius:6px;padding:0.35rem 0.8rem;">← Portfolio</a>
</nav>

<div class="page">
  <div class="left-info">
    <div class="eyebrow">Get in touch</div>
    <h1>Let's build something <span>great.</span></h1>
    <p>Whether you're hiring, collaborating, or just want to connect — I'd love to hear from you. I'll get back to you within 24 hours.</p>

    <div class="contact-detail">
      <div class="icon">📍</div>
      <div class="info">
        <div class="label">Location</div>
        <div class="val">Nairobi, Kenya</div>
      </div>
    </div>
    <div class="contact-detail">
      <div class="icon">💼</div>
      <div class="info">
        <div class="label">Status</div>
        <div class="val">Open to work · Full-time roles</div>
      </div>
    </div>
    <div class="contact-detail">
      <div class="icon">⚡</div>
      <div class="info">
        <div class="label">Response time</div>
        <div class="val">Usually within 24 hours</div>
      </div>
    </div>
  </div>

  <div class="form-card">
    <h2>Send a message</h2>

    <div id="formWrap">
      <div class="form-row">
        <div class="form-group">
          <label>Your Name</label>
          <input type="text" id="fName" placeholder="John Doe"/>
        </div>
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" id="fEmail" placeholder="john@example.com"/>
        </div>
      </div>
      <div class="form-group">
        <label>Subject</label>
        <input type="text" id="fSubject" placeholder="e.g. Job opportunity at Acme Corp"/>
      </div>
      <div class="form-group">
        <label>Message</label>
        <textarea id="fMessage" rows="5" placeholder="Tell me what's on your mind…"></textarea>
      </div>
      <p class="error-msg" id="formError"></p>
      <button class="btn-send" id="sendBtn" onclick="sendMessage()">Send Message →</button>
    </div>

    <div class="success-state" id="successState">
      <div class="check">✅</div>
      <h3>Message sent!</h3>
      <p>Thanks for reaching out. I'll get back to you as soon as possible.</p>
      <button class="btn-again" onclick="resetForm()">Send another message</button>
    </div>
  </div>
</div>

<script>
  async function sendMessage() {
    const name    = document.getElementById('fName').value.trim();
    const email   = document.getElementById('fEmail').value.trim();
    const subject = document.getElementById('fSubject').value.trim();
    const message = document.getElementById('fMessage').value.trim();
    const errEl   = document.getElementById('formError');
    const btn     = document.getElementById('sendBtn');

    if (!name)    { errEl.textContent = 'Please enter your name.'; return; }
    if (!email)   { errEl.textContent = 'Please enter your email.'; return; }
    if (!subject) { errEl.textContent = 'Please enter a subject.'; return; }
    if (!message) { errEl.textContent = 'Please write a message.'; return; }
    errEl.textContent = '';

    btn.disabled = true;
    btn.textContent = 'Sending…';

    try {
      const res = await fetch('api.php?action=submit', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ name, email, subject, message })
      });
      const data = await res.json();
      if (data.error) { errEl.textContent = data.error; btn.disabled=false; btn.textContent='Send Message →'; return; }
      document.getElementById('formWrap').style.display = 'none';
      document.getElementById('successState').style.display = 'block';
    } catch {
      errEl.textContent = 'Something went wrong. Please try again.';
      btn.disabled = false;
      btn.textContent = 'Send Message →';
    }
  }

  function resetForm() {
    ['fName','fEmail','fSubject','fMessage'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('formWrap').style.display = 'block';
    document.getElementById('successState').style.display = 'none';
    document.getElementById('sendBtn').disabled = false;
    document.getElementById('sendBtn').textContent = 'Send Message →';
  }
</script>
</body>
</html>
