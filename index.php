<?php
$host = "localhost";
$user = "devopsuser";
$password = "DevOps@2024";
$database = "devops_project";
$conn = mysqli_connect($host, $user, $password, $database);
$sql = "SELECT * FROM server_info";
$result = mysqli_query($conn, $sql);
$rows = [];
while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My LAMP Server — Live Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;700&family=Syne:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0a0e1a;
            --surface: #111827;
            --border: #1e2d40;
            --accent: #00d4ff;
            --accent2: #00ff88;
            --accent3: #ff6b35;
            --text: #e2e8f0;
            --muted: #64748b;
            --card: #0d1526;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'JetBrains Mono', monospace;
            min-height: 100vh;
        }
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(0,212,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0,212,255,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            animation: gridMove 20s linear infinite;
            pointer-events: none;
            z-index: 0;
        }
        @keyframes gridMove {
            0% { transform: translateY(0); }
            100% { transform: translateY(40px); }
        }
        .container { max-width: 1100px; margin: 0 auto; padding: 2rem; position: relative; z-index: 1; }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 0;
            border-bottom: 1px solid var(--border);
            margin-bottom: 3rem;
        }
        .logo { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 1.3rem; }
        .logo span { color: var(--accent); }
        .status-badge {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(0,255,136,0.08);
            border: 1px solid rgba(0,255,136,0.2);
            padding: 0.4rem 1rem;
            border-radius: 100px;
            font-size: 0.75rem;
            color: var(--accent2);
        }
        .status-dot {
            width: 7px; height: 7px;
            background: var(--accent2);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.8); }
        }
        .hero { margin-bottom: 3rem; }
        .hero-tag { font-size: 0.7rem; color: var(--accent); letter-spacing: 3px; text-transform: uppercase; margin-bottom: 1rem; }
        .hero h1 {
            font-family: 'Syne', sans-serif;
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 800;
            line-height: 1.05;
            margin-bottom: 1.2rem;
            background: linear-gradient(135deg, #fff 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero p { color: var(--muted); font-size: 0.9rem; max-width: 500px; line-height: 1.8; }
        .section-title { font-size: 0.7rem; color: var(--muted); text-transform: uppercase; letter-spacing: 3px; margin-bottom: 1rem; }
        .db-table-wrap {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 2rem;
        }
        .db-table-header {
            background: var(--surface);
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border);
            font-size: 0.7rem;
            color: var(--accent2);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            padding: 1rem 1.5rem;
            text-align: left;
            font-size: 0.65rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 2px;
            border-bottom: 1px solid var(--border);
        }
        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.2s;
        }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: rgba(0,212,255,0.03); }
        tbody td {
            padding: 1rem 1.5rem;
            font-size: 0.8rem;
            color: var(--text);
        }
        .badge {
            display: inline-block;
            padding: 0.2rem 0.7rem;
            border-radius: 100px;
            font-size: 0.65rem;
            background: rgba(0,255,136,0.08);
            border: 1px solid rgba(0,255,136,0.2);
            color: var(--accent2);
        }
        .component-name { color: var(--accent); font-weight: 700; }
        footer {
            border-top: 1px solid var(--border);
            padding: 1.5rem 0;
            display: flex;
            justify-content: space-between;
            font-size: 0.7rem;
            color: var(--muted);
        }
        .footer-links { display: flex; gap: 1.5rem; }
        .footer-links span { color: var(--accent); }
    </style>
</head>
<body>
<div class="container">
    <header>
        <div class="logo">LAMP<span>//</span>SERVER</div>
        <div class="status-badge">
            <div class="status-dot"></div>
            All Systems Operational
        </div>
    </header>
    <section class="hero">
        <div class="hero-tag">// DevOps Project — LAMP Stack</div>
        <h1>My Web Server<br>is Live on AWS</h1>
        <p>A production-grade LAMP stack running on AWS EC2. Live data below is pulled directly from MySQL database in real time.</p>
    </section>
    <p class="section-title">// Live Database — server_info table</p>
    <div class="db-table-wrap">
        <div class="db-table-header">
            📡 Live data from MySQL — devops_project database
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Component</th>
                    <th>Version</th>
                    <th>Status</th>
                    <th>Installed Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td class="component-name"><?= $row['component'] ?></td>
                    <td><?= $row['version'] ?></td>
                    <td><span class="badge"><?= $row['status'] ?></span></td>
                    <td><?= $row['installed_data'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <footer>
        <div>Built by <span style="color:var(--accent)">gollashiny</span> · DevOps Learning Journey · B.Tech 3rd Year</div>
        <div class="footer-links">
            <span>Linux</span>
            <span>AWS EC2</span>
            <span>LAMP Stack</span>
        </div>
    </footer>
</div>
</body>
</html>
```
Save with **CTRL + X, Y, Enter**

Now visit in your browser:
```
http://YOUR_SERVER_IP
```

---

## Step 7 — Delete the Test File

Now that everything is working, delete the test file for security:
```
sudo rm /var/www/html/test.php
