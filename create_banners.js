import fs from 'fs';
import { execSync } from 'child_process';

const logoDarkB64 = fs.readFileSync('d:/xampp/htdocs/azolatekno/public/img/logo-dark-b64.txt', 'utf8').trim();

// Common SVG icons
const icons = {
  shieldAlert: `<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M12 8v4"></path><path d="M12 16h.01"></path></svg>`,
  terminal: `<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 17 10 11 4 5"></polyline><line x1="12" y1="19" x2="20" y2="19"></line></svg>`,
  bug: `<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="8" height="14" x="8" y="6" rx="4"></rect><path d="m19 7-3 2"></path><path d="m5 7 3 2"></path><path d="m19 19-3-2"></path><path d="m5 19 3-2"></path><path d="M20 13h-4"></path><path d="M4 13h4"></path><path d="m10 4 1 2"></path><path d="m14 4-1 2"></path></svg>`,
  checkCircle: `<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>`,
  cpu: `<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line><line x1="9" y1="20" x2="9" y2="23"></line><line x1="15" y1="20" x2="15" y2="23"></line><line x1="20" y1="9" x2="23" y2="9"></line><line x1="20" y1="14" x2="23" y2="14"></line><line x1="1" y1="9" x2="4" y2="9"></line><line x1="1" y1="14" x2="4" y2="14"></line></svg>`,
  alertTriangle: `<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>`,
  zap: `<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>`
};

// 1. WhatsApp Status Template (1080 x 1920) - Fine-tuned height & paddings
const htmlWA = `<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>PHP2Shell Security Bulletin - WhatsApp Status (1080x1920)</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap');
    
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }
    
    body {
      width: 1080px;
      height: 1920px;
      background-color: #06090E;
      font-family: 'Plus Jakarta Sans', sans-serif;
      color: #F8FAFC;
      position: relative;
      overflow: hidden;
    }

    .cyber-bg {
      position: absolute;
      inset: 0;
      background: 
        radial-gradient(circle at 85% 10%, rgba(20, 214, 69, 0.22) 0%, transparent 48%),
        radial-gradient(circle at 10% 40%, rgba(239, 68, 68, 0.16) 0%, transparent 42%),
        radial-gradient(circle at 85% 85%, rgba(20, 214, 69, 0.18) 0%, transparent 50%),
        linear-gradient(180deg, #06090E 0%, #0A101A 45%, #06090E 100%);
      z-index: 1;
    }

    .grid-overlay {
      position: absolute;
      inset: 0;
      background-image: 
        linear-gradient(rgba(20, 214, 69, 0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(20, 214, 69, 0.05) 1px, transparent 1px);
      background-size: 54px 54px;
      z-index: 2;
      opacity: 0.85;
    }

    .main-container {
      position: relative;
      z-index: 10;
      width: 1080px;
      height: 1920px;
      padding: 44px 52px 38px 52px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    /* Header */
    .header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      padding-bottom: 18px;
    }

    .logo-card {
      background: rgba(15, 23, 42, 0.85);
      border: 1px solid rgba(20, 214, 69, 0.35);
      padding: 10px 24px;
      border-radius: 18px;
      display: flex;
      align-items: center;
      backdrop-filter: blur(12px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    }

    .logo-img {
      height: 48px;
      width: auto;
      object-fit: contain;
    }

    .alert-pill {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: rgba(239, 68, 68, 0.16);
      border: 1px solid rgba(239, 68, 68, 0.45);
      padding: 10px 22px;
      border-radius: 999px;
      color: #FCA5A5;
      font-size: 19px;
      font-weight: 800;
      letter-spacing: 0.8px;
      text-transform: uppercase;
    }

    .pulse-dot {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background: #EF4444;
      box-shadow: 0 0 14px #EF4444;
    }

    /* Hero */
    .hero {
      margin-top: 4px;
    }

    .pre-title {
      font-family: 'JetBrains Mono', monospace;
      color: #14D645;
      font-size: 21px;
      font-weight: 700;
      letter-spacing: 2px;
      text-transform: uppercase;
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 8px;
    }

    .hero-title {
      font-size: 72px;
      font-weight: 900;
      line-height: 1.04;
      letter-spacing: -1.5px;
      color: #FFFFFF;
      margin-bottom: 10px;
    }

    .hero-highlight {
      background: linear-gradient(135deg, #14D645 0%, #00FF9D 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      text-shadow: 0 0 35px rgba(20, 214, 69, 0.35);
    }

    .hero-desc {
      font-size: 22px;
      color: #E2E8F0;
      font-weight: 500;
      line-height: 1.35;
      margin-bottom: 12px;
    }

    .badges-row {
      display: flex;
      gap: 14px;
      align-items: center;
      flex-wrap: wrap;
    }

    .cvss-badge {
      background: linear-gradient(135deg, #EF4444 0%, #B91C1C 100%);
      color: #FFFFFF;
      padding: 8px 20px;
      border-radius: 12px;
      font-weight: 800;
      font-size: 21px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      box-shadow: 0 8px 24px rgba(239, 68, 68, 0.35);
    }

    .rce-badge {
      background: rgba(20, 214, 69, 0.12);
      border: 1px solid rgba(20, 214, 69, 0.45);
      color: #14D645;
      padding: 8px 18px;
      border-radius: 12px;
      font-weight: 700;
      font-size: 20px;
      font-family: 'JetBrains Mono', monospace;
    }

    .date-badge {
      color: #94A3B8;
      font-size: 19px;
      font-weight: 600;
    }

    /* Content Cards */
    .card {
      background: rgba(15, 23, 42, 0.72);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 20px;
      padding: 22px 26px;
      backdrop-filter: blur(16px);
      box-shadow: 0 16px 36px rgba(0, 0, 0, 0.3);
    }

    .card.accent-green {
      border: 1px solid rgba(20, 214, 69, 0.35);
      background: linear-gradient(180deg, rgba(20, 214, 69, 0.07) 0%, rgba(15, 23, 42, 0.8) 100%);
    }

    .card.accent-red {
      border: 1px solid rgba(239, 68, 68, 0.35);
      background: linear-gradient(180deg, rgba(239, 68, 68, 0.07) 0%, rgba(15, 23, 42, 0.8) 100%);
    }

    .card-title {
      font-size: 22px;
      font-weight: 800;
      color: #F8FAFC;
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 12px;
    }

    .icon {
      width: 28px;
      height: 28px;
      display: inline-block;
      vertical-align: middle;
      flex-shrink: 0;
    }

    .icon-green {
      stroke: #14D645;
    }

    .icon-red {
      stroke: #EF4444;
    }

    /* Vulnerability Details */
    .cve-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
      margin-bottom: 12px;
    }

    .cve-box {
      background: rgba(0, 0, 0, 0.45);
      border: 1px solid rgba(255, 255, 255, 0.08);
      border-radius: 14px;
      padding: 14px 16px;
    }

    .cve-code {
      font-family: 'JetBrains Mono', monospace;
      font-size: 19px;
      font-weight: 700;
      color: #38BDF8;
      margin-bottom: 4px;
    }

    .cve-desc {
      font-size: 16.5px;
      color: #CBD5E1;
      line-height: 1.35;
    }

    .danger-callout {
      background: rgba(239, 68, 68, 0.12);
      border-left: 5px solid #EF4444;
      padding: 12px 16px;
      border-radius: 10px;
      font-size: 18px;
      line-height: 1.4;
      color: #FEE2E2;
    }

    .danger-callout strong {
      color: #FFFFFF;
    }

    /* Versions Targets */
    .version-targets {
      display: flex;
      align-items: center;
      gap: 16px;
      background: rgba(0, 0, 0, 0.35);
      border-radius: 14px;
      padding: 12px 18px;
      border: 1px solid rgba(255, 255, 255, 0.06);
    }

    .v-chip-red {
      background: rgba(239, 68, 68, 0.22);
      border: 1px solid #EF4444;
      color: #FCA5A5;
      padding: 6px 14px;
      border-radius: 10px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 19px;
      font-weight: 800;
      flex-shrink: 0;
    }

    .target-desc {
      font-size: 18px;
      color: #E2E8F0;
      line-height: 1.35;
    }

    /* Remediation Checklist */
    .remedy-grid {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .remedy-item {
      display: flex;
      gap: 14px;
      align-items: flex-start;
      background: rgba(0, 0, 0, 0.38);
      border: 1px solid rgba(20, 214, 69, 0.2);
      border-radius: 14px;
      padding: 12px 16px;
    }

    .step-number {
      background: linear-gradient(135deg, #14D645 0%, #059669 100%);
      color: #000000;
      font-weight: 900;
      font-size: 17px;
      width: 32px;
      height: 32px;
      border-radius: 9px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .remedy-content h4 {
      font-size: 19px;
      font-weight: 800;
      color: #FFFFFF;
      margin-bottom: 3px;
    }

    .remedy-content p {
      font-size: 16px;
      color: #94A3B8;
      line-height: 1.35;
    }

    .patch-chips {
      display: flex;
      gap: 8px;
      margin-top: 6px;
      flex-wrap: wrap;
    }

    .patch-tag {
      background: rgba(20, 214, 69, 0.15);
      border: 1px solid rgba(20, 214, 69, 0.45);
      color: #14D645;
      padding: 4px 10px;
      border-radius: 7px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 16px;
      font-weight: 700;
    }

    .code-inline {
      font-family: 'JetBrains Mono', monospace;
      background: #000000;
      color: #38BDF8;
      padding: 2px 7px;
      border-radius: 6px;
      font-size: 15.5px;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Footer */
    .footer {
      border-top: 1px solid rgba(255, 255, 255, 0.12);
      padding-top: 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .footer-text {
      display: flex;
      flex-direction: column;
      gap: 3px;
    }

    .footer-title {
      font-size: 20px;
      font-weight: 800;
      color: #FFFFFF;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .footer-desc {
      font-size: 15.5px;
      color: #94A3B8;
    }

    .footer-brand-pill {
      background: rgba(20, 214, 69, 0.1);
      border: 1px solid rgba(20, 214, 69, 0.35);
      padding: 8px 22px;
      border-radius: 14px;
      text-align: right;
    }

    .footer-url {
      font-family: 'JetBrains Mono', monospace;
      font-size: 19px;
      font-weight: 800;
      color: #14D645;
    }

    .footer-tagline {
      font-size: 13px;
      color: #64748B;
      letter-spacing: 0.5px;
    }
  </style>
</head>
<body>
  <div class="cyber-bg"></div>
  <div class="grid-overlay"></div>
  
  <div class="main-container">
    <!-- Top Bar -->
    <header class="header">
      <div class="logo-card">
        <img src="data:image/png;base64,${logoDarkB64}" class="logo-img" alt="azolatekno">
      </div>
      <div class="alert-pill">
        <span class="pulse-dot"></span>
        SECURITY ADVISORY
      </div>
    </header>

    <!-- Hero Title -->
    <section class="hero">
      <div class="pre-title">
        <span style="stroke: #14D645;">${icons.terminal}</span>
        CYBER DEFENSE BULLETIN • OKTOBER 2026
      </div>
      <h1 class="hero-title">
        Celah Kritis <br>
        <span class="hero-highlight">PHP2Shell</span>
      </h1>
      <p class="hero-desc">
        Ancaman Eksekusi Kode Jarak Jauh (RCE) Tanpa Otentikasi Mengintai Jutaan Server Web PHP
      </p>
      
      <div class="badges-row">
        <span class="cvss-badge">
          ${icons.alertTriangle}
          CVSS 9.2 CRITICAL
        </span>
        <span class="rce-badge">UNAUTHENTICATED RCE</span>
        <span class="date-badge">⚠️ Active Exploitation Detected</span>
      </div>
    </section>

    <!-- What Happened / Vulnerability Detail -->
    <div class="card accent-red">
      <div class="card-title">
        <span class="icon-red">${icons.bug}</span>
        2 Titik Celah yang Dieksploitasi
      </div>

      <div class="cve-grid">
        <div class="cve-box">
          <div class="cve-code">CVE-2026-109618</div>
          <div class="cve-desc">
            <strong>OOM Memory Corruption:</strong> Eksekusi gagal saat parsing multipart memicu loncatan <span class="code-inline">longjmp()</span> yang merusak pointer memori heap.
          </div>
        </div>

        <div class="cve-box">
          <div class="cve-code">CVE-2026-109619</div>
          <div class="cve-desc">
            <strong>Use-After-Free State:</strong> Terjadi pada fitur bawaan PHP <span class="code-inline">session.upload_progress</span> yang aktif secara default.
          </div>
        </div>
      </div>

      <div class="danger-callout">
        <strong>💥 Dampak Fatal:</strong> Hacker dapat mengirimkan HTTP payload khusus untuk <strong>menjalankan script shell secara langsung</strong> di server target, mengunduh malware, serta membocorkan file <span class="code-inline">.env</span>, database, dan token API.
      </div>
    </div>

    <!-- Affected Versions -->
    <div class="card">
      <div class="card-title" style="margin-bottom: 10px;">
        <span class="icon-red">${icons.cpu}</span>
        Sistem & Versi yang Terdampak
      </div>
      <div class="version-targets">
        <div class="v-chip-red">PHP 5.4 s.d. 8.5</div>
        <div class="target-desc">
          Semua aplikasi berbasis PHP (<strong>WordPress, Laravel, CodeIgniter, CMS</strong>) yang menggunakan runtime belum ter-patch berisiko tinggi dieksploitasi.
        </div>
      </div>
    </div>

    <!-- Urgent Action Steps -->
    <div class="card accent-green">
      <div class="card-title">
        <span class="icon-green">${icons.shieldAlert}</span>
        Tindakan & Solusi Cepat (Action Plan)
      </div>

      <div class="remedy-grid">
        <!-- Step 1 -->
        <div class="remedy-item">
          <div class="step-number">1</div>
          <div class="remedy-content" style="flex: 1;">
            <h4>Update PHP Runtime ke Versi Aman (Rilis 21 Okt 2026)</h4>
            <p>Segera perbarui package PHP server Anda ke versi resmi yang telah ditambal:</p>
            <div class="patch-chips">
              <span class="patch-tag">PHP 8.5 ➔ 8.5.12+</span>
              <span class="patch-tag">PHP 8.4 ➔ 8.4.27+</span>
              <span class="patch-tag">PHP 8.3 ➔ 8.3.36+</span>
              <span class="patch-tag">PHP 8.2 ➔ 8.2.35+</span>
            </div>
          </div>
        </div>

        <!-- Step 2 -->
        <div class="remedy-item">
          <div class="step-number">2</div>
          <div class="remedy-content">
            <h4>Workaround Cepat (Jika Belum Bisa Update Segera)</h4>
            <p>Nonaktifkan fitur upload progress pada berkas <span class="code-inline">php.ini</span>:</p>
            <div style="margin-top: 6px;">
              <span class="code-inline" style="color: #14D645; font-size: 16.5px; background: #0A0F1D; border-color: rgba(20,214,69,0.3); display: inline-block; padding: 4px 12px;">session.upload_progress.enabled = Off</span>
            </div>
          </div>
        </div>

        <!-- Step 3 -->
        <div class="remedy-item">
          <div class="step-number">3</div>
          <div class="remedy-content">
            <h4>Restart Web Service & Aktifkan WAF Rules</h4>
            <p>Jalankan <span class="code-inline">systemctl restart php-fpm</span> dan pastikan WAF (Cloudflare/AWS/ModSecurity) aktif memblokir anomali request multipart.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
      <div class="footer-text">
        <div class="footer-title">
          <span style="stroke: #14D645;">${icons.checkCircle}</span>
          Lindungi Aset Digital & Web Bisnis Anda
        </div>
        <div class="footer-desc">
          Konsultasi & Audit Keamanan Server oleh Tim Cyber Azolatekno
        </div>
      </div>

      <div class="footer-brand-pill">
        <div class="footer-url">azolatekno.com</div>
        <div class="footer-tagline">Human. Code. Intelligence.</div>
      </div>
    </footer>
  </div>
</body>
</html>`;

// 2. Feed Post Template (1080 x 1080)
const htmlFeed = `<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>PHP2Shell Security Bulletin - Feed Post (1080x1080)</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap');
    
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }
    
    body {
      width: 1080px;
      height: 1080px;
      background-color: #06090E;
      font-family: 'Plus Jakarta Sans', sans-serif;
      color: #F8FAFC;
      position: relative;
      overflow: hidden;
    }

    .cyber-bg {
      position: absolute;
      inset: 0;
      background: 
        radial-gradient(circle at 85% 15%, rgba(20, 214, 69, 0.22) 0%, transparent 48%),
        radial-gradient(circle at 10% 85%, rgba(239, 68, 68, 0.18) 0%, transparent 45%),
        linear-gradient(180deg, #06090E 0%, #0A111D 100%);
      z-index: 1;
    }

    .grid-overlay {
      position: absolute;
      inset: 0;
      background-image: 
        linear-gradient(rgba(20, 214, 69, 0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(20, 214, 69, 0.05) 1px, transparent 1px);
      background-size: 50px 50px;
      z-index: 2;
    }

    .main-container {
      position: relative;
      z-index: 10;
      width: 1080px;
      height: 1080px;
      padding: 44px 50px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      padding-bottom: 16px;
    }

    .logo-card {
      background: rgba(15, 23, 42, 0.85);
      border: 1px solid rgba(20, 214, 69, 0.35);
      padding: 8px 22px;
      border-radius: 16px;
      display: flex;
      align-items: center;
      backdrop-filter: blur(12px);
    }

    .logo-img {
      height: 42px;
      width: auto;
      object-fit: contain;
    }

    .alert-pill {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(239, 68, 68, 0.15);
      border: 1px solid rgba(239, 68, 68, 0.45);
      padding: 8px 18px;
      border-radius: 999px;
      color: #FCA5A5;
      font-size: 16px;
      font-weight: 800;
      letter-spacing: 0.6px;
    }

    .pulse-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background: #EF4444;
      box-shadow: 0 0 12px #EF4444;
    }

    /* Hero */
    .hero {
      margin-top: 4px;
    }

    .pre-tag {
      font-family: 'JetBrains Mono', monospace;
      font-size: 17px;
      font-weight: 700;
      color: #14D645;
      letter-spacing: 1.5px;
      margin-bottom: 4px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .hero-title {
      font-size: 56px;
      font-weight: 900;
      line-height: 1.08;
      letter-spacing: -1px;
      margin-bottom: 8px;
    }

    .hero-highlight {
      background: linear-gradient(135deg, #14D645 0%, #00FF9D 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      text-shadow: 0 0 30px rgba(20, 214, 69, 0.3);
    }

    .hero-subtitle {
      font-size: 19.5px;
      color: #CBD5E1;
      font-weight: 500;
      margin-bottom: 16px;
    }

    .stats-row {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
      margin-bottom: 18px;
    }

    .stat-card {
      background: rgba(15, 23, 42, 0.72);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 16px;
      padding: 14px 18px;
      backdrop-filter: blur(12px);
    }

    .stat-card.red {
      border-color: rgba(239, 68, 68, 0.45);
      background: rgba(239, 68, 68, 0.08);
    }

    .stat-card.green {
      border-color: rgba(20, 214, 69, 0.45);
      background: rgba(20, 214, 69, 0.08);
    }

    .stat-label {
      font-size: 13px;
      color: #94A3B8;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 4px;
    }

    .stat-value {
      font-size: 24px;
      font-weight: 800;
      font-family: 'JetBrains Mono', monospace;
      color: #FFFFFF;
    }

    .stat-value.red {
      color: #F87171;
    }

    .stat-value.green {
      color: #14D645;
    }

    /* Info Grid */
    .info-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 18px;
      margin-bottom: 14px;
    }

    .card {
      background: rgba(15, 23, 42, 0.72);
      border-radius: 18px;
      padding: 18px 22px;
      backdrop-filter: blur(14px);
    }

    .card.threat {
      border: 1px solid rgba(239, 68, 68, 0.35);
      background: linear-gradient(180deg, rgba(239, 68, 68, 0.07) 0%, rgba(15, 23, 42, 0.8) 100%);
    }

    .card.solution {
      border: 1px solid rgba(20, 214, 69, 0.35);
      background: linear-gradient(180deg, rgba(20, 214, 69, 0.07) 0%, rgba(15, 23, 42, 0.8) 100%);
    }

    .card-head {
      font-size: 19px;
      font-weight: 800;
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 12px;
    }

    .card-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .card-list li {
      font-size: 15.5px;
      line-height: 1.35;
      color: #E2E8F0;
      display: flex;
      gap: 10px;
      align-items: flex-start;
    }

    .bullet-red {
      color: #EF4444;
      font-size: 18px;
      line-height: 1;
      font-weight: bold;
    }

    .bullet-green {
      color: #14D645;
      font-size: 18px;
      line-height: 1;
      font-weight: bold;
    }

    .code-badge {
      font-family: 'JetBrains Mono', monospace;
      font-size: 14.5px;
      background: #000000;
      color: #14D645;
      padding: 2px 7px;
      border-radius: 6px;
      border: 1px solid rgba(20, 214, 69, 0.3);
    }

    /* Footer */
    .footer {
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      padding-top: 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .footer-left {
      font-size: 17px;
      font-weight: 700;
      color: #FFFFFF;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .footer-right {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .footer-url {
      font-family: 'JetBrains Mono', monospace;
      font-size: 18px;
      font-weight: 800;
      color: #14D645;
    }

    .footer-tagline {
      font-size: 13.5px;
      color: #64748B;
    }

    .icon {
      width: 24px;
      height: 24px;
      display: inline-block;
      flex-shrink: 0;
    }
  </style>
</head>
<body>
  <div class="cyber-bg"></div>
  <div class="grid-overlay"></div>

  <div class="main-container">
    <!-- Header -->
    <header class="header">
      <div class="logo-card">
        <img src="data:image/png;base64,${logoDarkB64}" class="logo-img" alt="azolatekno">
      </div>
      <div class="alert-pill">
        <span class="pulse-dot"></span>
        SECURITY ADVISORY • OKT 2026
      </div>
    </header>

    <!-- Hero Title -->
    <section class="hero">
      <div class="pre-tag">
        <span style="stroke: #14D645;">${icons.shieldAlert}</span>
        CRITICAL VULNERABILITY ALERT
      </div>
      <h1 class="hero-title">
        Waspada Celah <span class="hero-highlight">PHP2Shell</span>
      </h1>
      <p class="hero-subtitle">
        Celah Remote Code Execution (RCE) Kritis pada Inti PHP Engine Memungkinkan Penyerang Ambil Alih Server Tanpa Login.
      </p>

      <div class="stats-row">
        <div class="stat-card red">
          <div class="stat-label">Tingkat Bahaya</div>
          <div class="stat-value red">CVSS 9.2</div>
        </div>
        <div class="stat-card">
          <div class="stat-label">Jenis Celah</div>
          <div class="stat-value" style="font-size: 20px; color: #38BDF8;">RCE Unauth</div>
        </div>
        <div class="stat-card green">
          <div class="stat-label">Versi Terdampak</div>
          <div class="stat-value green" style="font-size: 20px;">PHP 5.4 - 8.5</div>
        </div>
      </div>
    </section>

    <!-- Info Grid -->
    <div class="info-grid">
      <!-- Card Left: Dampak -->
      <div class="card threat">
        <div class="card-head" style="color: #FCA5A5;">
          ${icons.alertTriangle}
          Apa yang Terjadi?
        </div>
        <ul class="card-list">
          <li>
            <span class="bullet-red">▸</span>
            <span><strong>CVE-2026-109618:</strong> Heap corruption saat parsing multipart / OOM fatal error.</span>
          </li>
          <li>
            <span class="bullet-red">▸</span>
            <span><strong>CVE-2026-109619:</strong> Use-After-Free pada fitur default <span class="code-badge">upload_progress</span>.</span>
          </li>
          <li>
            <span class="bullet-red">▸</span>
            <span><strong>Dampak Fatal:</strong> Eksekusi arbitrary shell command & kebocoran memori (database & API key).</span>
          </li>
        </ul>
      </div>

      <!-- Card Right: Solusi -->
      <div class="card solution">
        <div class="card-head" style="color: #4ADE80;">
          ${icons.shieldAlert}
          Solusi & Penanganan
        </div>
        <ul class="card-list">
          <li>
            <span class="bullet-green">✓</span>
            <span><strong>Update PHP Sekarang:</strong> Upgrade ke versi aman: <strong style="color: #14D645;">8.5.12+, 8.4.27+, 8.3.36+, 8.2.35+</strong></span>
          </li>
          <li>
            <span class="bullet-green">✓</span>
            <span><strong>Workaround:</strong> Set <span class="code-badge">session.upload_progress.enabled = Off</span> di php.ini</span>
          </li>
          <li>
            <span class="bullet-green">✓</span>
            <span><strong>Restart Service:</strong> Restart PHP-FPM & aktifkan aturan proteksi WAF.</span>
          </li>
        </ul>
      </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
      <div class="footer-left">
        <span style="stroke: #14D645;">${icons.checkCircle}</span>
        Periksa & Amankan Server Web Anda Sekarang!
      </div>
      <div class="footer-right">
        <div style="text-align: right;">
          <div class="footer-url">azolatekno.com</div>
          <div class="footer-tagline">Human. Code. Intelligence.</div>
        </div>
      </div>
    </footer>
  </div>
</body>
</html>`;

fs.writeFileSync('d:/xampp/htdocs/azolatekno/public/banner-wa-status.html', htmlWA);
fs.writeFileSync('d:/xampp/htdocs/azolatekno/public/banner-feed-post.html', htmlFeed);
console.log('Updated HTML files successfully.');
