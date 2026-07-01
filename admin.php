<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin — Messages | Elvis Kahwai</title>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg: #0a0a0f; --surface: #13131a; --border: #1e1e2e;
      --accent: #6c63ff; --accent2: #00d4aa; --danger: #ff6b6b;
      --text: #e8e8f0; --muted: #6b6b80;
      --display: 'Syne', sans-serif; --body: 'Space Grotesk', sans-serif;
    }
    body { background:var(--bg); color:var(--text); font-family:var(--body); min-height:100vh; padding-bottom:4rem; }

    nav { display:flex; justify-content:space-between; align-items:center; padding:1rem 5vw; background:var(--surface); border-bottom:1px solid var(--border); flex-wrap:wrap; gap:1rem; }
    .logo { font-family:var(--display); font-weight:800; font-size:1.2rem; text-decoration:none; color:var(--text); }
    .logo span { color:var(--accent); }
    .nav-right { display:flex; align-items:center; gap:1rem; }
    .unread-badge { background:var(--accent); color:#fff; font-size:0.72rem; font-weight:700; border-radius:20px; padding:0.2rem 0.6rem; }
    .view-form { font-size:0.82rem; color:var(--muted); text-decoration:none; }
    .view-form:hover { color:var(--text); }

    .container { max-width:900px; margin:0 auto; padding:2.5rem 5vw; }
    .page-title { font-family:var(--display); font-size:clamp(1.6rem,3vw,2.2rem); font-weight:800; letter-spacing:-0.02em; margin-bottom:0.3rem; }
    .page-sub { color:var(--muted); font-size:0.88rem; margin-bottom:2rem; }

    .filter-row { display:flex; gap:0.5rem; margin-bottom:1.5rem; }
    .filter-tab { padding:0.45rem 1rem; border-radius:6px; border:1px solid var(--border); background:transparent; font-family:var(--body); font-size:0.82rem; font-weight:600; color:var(--muted); cursor:pointer; transition:all 0.2s; }
    .filter-tab.active { background:var(--accent); border-color:var(--accent); color:#fff; }

    .messages-list { display:flex; flex-direction:column; gap:0.8rem; }

    .msg-card { background:var(--surface); border:1px solid var(--border); border-radius:12px; overflow:hidden; transition:border-color 0.2s; }
    .msg-card.unread { border-color:var(--accent); }
    .msg-card:hover { border-color:var(--accent); }

    .msg-header { display:flex; justify-content:space-between; align-items:center; padding:1.1rem 1.4rem; cursor:pointer; gap:1rem; }
    .msg-header-left { display:flex; align-items:center; gap:0.9rem; flex:1; min-width:0; }
    .unread-dot { width:8px; height:8px; border-radius:50%; background:var(--accent); flex-shrink:0; }
    .read-dot { width:8px; height:8px; border-radius:50%; background:transparent; border:1px solid var(--border); flex-shrink:0; }

    .msg-sender { font-weight:700; font-size:0.9rem; white-space:nowrap; }
    .msg-subject { font-size:0.82rem; color:var(--muted); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .msg-date { font-size:0.72rem; color:var(--muted); white-space:nowrap; flex-shrink:0; }

    .msg-actions { display:flex; gap:0.5rem; flex-shrink:0; }
    .btn-read, .btn-del-msg {
      padding:0.3rem 0.7rem; border-radius:5px; border:1px solid var(--border);
      font-family:var(--body); font-size:0.72rem; font-weight:600; cursor:pointer; transition:all 0.2s;
    }
    .btn-read { background:transparent; color:var(--accent2); border-color:var(--accent2); }
    .btn-read:hover { background:rgba(0,212,170,0.1); }
    .btn-del-msg { background:transparent; color:var(--danger); border-color:var(--danger); }
    .btn-del-msg:hover { background:rgba(255,107,107,0.1); }

    .msg-body { display:none; padding:0 1.4rem 1.4rem; border-top:1px solid var(--border); }
    .msg-body.open { display:block; }
    .msg-email { font-size:0.8rem; color:var(--accent2); margin-bottom:0.8rem; margin-top:1rem; }
    .msg-text { font-size:0.9rem; color:var(--muted); line-height:1.75; white-space:pre-wrap; }

    .empty-state { text-align:center; padding:3rem; color:var(--muted); font-size:0.88rem; }

    .toast { position:fixed; bottom:1.5rem; right:1.5rem; background:var(--surface); border:1px solid var(--border); border-left:3px solid var(--accent2); border-radius:8px; padding:0.8rem 1.2rem; font-size:0.85rem; opacity:0; transform:translateY(10px); transition:all 0.3s; pointer-events:none; z-index:999; }
    .toast.show { opacity:1; transform:translateY(0); }
  </style>
</head>
<body>

<nav>
  <a href="../index.html" class="logo">Elvis<span>.</span> <small style="font-size:0.65rem;color:var(--muted);font-family:var(--body);font-weight:400;">Admin</small></a>
  <div class="nav-right">
    <span class="unread-badge" id="unreadBadge">0 unread</span>
    <a href="index.php" class="view-form">View contact form →</a>
  </div>
</nav>

<div class="container">
  <div class="page-title">Inbox</div>
  <p class="page-sub">All messages submitted through your contact form.</p>

  <div class="filter-row">
    <button class="filter-tab active" onclick="setFilter('all',this)">All</button>
    <button class="filter-tab" onclick="setFilter('unread',this)">Unread</button>
    <button class="filter-tab" onclick="setFilter('read',this)">Read</button>
  </div>

  <div class="messages-list" id="messagesList">
    <div class="empty-state">Loading messages…</div>
  </div>
</div>

<div class="toast" id="toast"></div>

<script>
  let currentFilter = 'all';
  let openId = null;

  async function loadMessages() {
    try {
      const res = await fetch(`api.php?action=list&filter=${currentFilter}`);
      const data = await res.json();
      document.getElementById('unreadBadge').textContent = `${data.unread} unread`;
      renderMessages(data.messages);
    } catch { showToast('Failed to load messages.'); }
  }

  function renderMessages(msgs) {
    const el = document.getElementById('messagesList');
    if (!msgs.length) { el.innerHTML = '<div class="empty-state">No messages found.</div>'; return; }

    el.innerHTML = msgs.map(m => `
      <div class="msg-card ${m.is_read == 0 ? 'unread' : ''}" id="card-${m.id}">
        <div class="msg-header" onclick="toggleMsg(${m.id})">
          <div class="msg-header-left">
            <div class="${m.is_read == 0 ? 'unread-dot' : 'read-dot'}"></div>
            <div>
              <div class="msg-sender">${esc(m.name)}</div>
              <div class="msg-subject">${esc(m.subject)}</div>
            </div>
          </div>
          <div class="msg-date">${formatDate(m.created_at)}</div>
          <div class="msg-actions" onclick="event.stopPropagation()">
            ${m.is_read == 0 ? `<button class="btn-read" onclick="markRead(${m.id})">Mark read</button>` : ''}
            <button class="btn-del-msg" onclick="deleteMsg(${m.id})">Delete</button>
          </div>
        </div>
        <div class="msg-body ${openId === m.id ? 'open' : ''}" id="body-${m.id}">
          <div class="msg-email">📧 ${esc(m.email)}</div>
          <div class="msg-text">${esc(m.message)}</div>
        </div>
      </div>
    `).join('');
  }

  function toggleMsg(id) {
    const body = document.getElementById(`body-${id}`);
    const isOpen = body.classList.contains('open');
    document.querySelectorAll('.msg-body').forEach(b => b.classList.remove('open'));
    if (!isOpen) { body.classList.add('open'); openId = id; markRead(id); }
    else openId = null;
  }

  async function markRead(id) {
    try {
      await fetch(`api.php?action=read&id=${id}`, { method: 'PUT' });
      loadMessages();
    } catch {}
  }

  async function deleteMsg(id) {
    if (!confirm('Delete this message?')) return;
    try {
      await fetch(`api.php?action=delete&id=${id}`, { method: 'DELETE' });
      showToast('Message deleted.');
      loadMessages();
    } catch { showToast('Delete failed.'); }
  }

  function setFilter(f, el) {
    currentFilter = f;
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
    loadMessages();
  }

  function esc(s) { return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
  function formatDate(s) { return new Date(s).toLocaleDateString('en-US', { month:'short', day:'numeric', year:'numeric', hour:'2-digit', minute:'2-digit' }); }

  let toastTimer;
  function showToast(msg) {
    const t = document.getElementById('toast');
    t.textContent = msg; t.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => t.classList.remove('show'), 3000);
  }

  loadMessages();
</script>
</body>
</html>
