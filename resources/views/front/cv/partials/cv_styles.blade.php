<style>
/* ============================================================
   UNIFIED TOPWORK CV SHEET STYLES (8 LAYOUTS / 18 TEMPLATES)
   Shared across Builder, Online Preview, and A4 PDF Print
   ============================================================ */
.cv-a4, .cv-a4 * {
  box-sizing: border-box;
  -webkit-print-color-adjust: exact !important;
  print-color-adjust: exact !important;
}
.cv-a4 span {
  font-size: inherit;
}
.cv-a4 h1, .cv-a4 h2, .cv-a4 h3, .cv-a4 h4, .cv-a4 h5, .cv-a4 h6 {
  padding: 0;
  margin: 0;
}
.cv-a4 h2::after {
  display: none !important;
}

.cv-a4 {
  width: 794px;
  min-height: 1123px;
  background: #ffffff;
  box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12);
  display: flex;
  font-size: 12.5px;
  line-height: 1.55;
  color: #1e293b;
  --cv-theme: #00b14f;
  --cv-sidebar-bg: #00b14f;
  --cv-accent: #4ade80;
  position: relative;
  overflow: hidden;
  transform-origin: top center;
  transition: transform 0.15s ease;
  flex-shrink: 0;
  word-break: break-word;
  overflow-wrap: anywhere;
}

/* Common Entry & Typography */
.cva-item { margin-bottom: 11px; page-break-inside: avoid; }
.cva-item:last-child { margin-bottom: 4px; }
.cva-item-head { display: flex; justify-content: space-between; align-items: baseline; gap: 8px; flex-wrap: wrap; }
.cva-item-title { font-size: 13px; font-weight: 700; color: #0f172a; margin-bottom: 1px; }
.cva-item-sub { font-size: 12px; color: var(--cv-theme); font-weight: 600; margin-bottom: 2px; }
.cva-item-period { font-size: 11px; color: #64748b; font-weight: 500; margin-bottom: 3px; white-space: nowrap; }
.cva-item-desc { font-size: 11.8px; color: #334155; line-height: 1.58; white-space: pre-wrap; word-break: break-word; overflow-wrap: anywhere; }
.cva-objective { font-size: 12px; color: #334155; line-height: 1.62; white-space: pre-wrap; margin-bottom: 14px; }
.cva-sec-block { margin-bottom: 14px; }

/* Common Section Heading (Main White Area) */
.cva-sec-title {
  font-size: 12px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: #0f172a;
  border-bottom: 2px solid var(--cv-theme);
  padding-bottom: 4px;
  margin: 14px 0 9px;
  display: flex;
  align-items: center;
  gap: 7px;
}
.cva-sec-title:first-child { margin-top: 0; }
.cva-sec-title::before {
  content: '';
  display: inline-block;
  width: 7px;
  height: 7px;
  border-radius: 2px;
  background: var(--cv-theme);
  flex-shrink: 0;
}

/* ============================================================
   LAYOUT 1: SIDEBAR LEFT & LAYOUT 2: SIDEBAR RIGHT
   ============================================================ */
.cv-layout-sidebar_left { flex-direction: row; }
.cv-layout-sidebar_right { flex-direction: row-reverse; }

.cv-layout-sidebar_left .cva-sidebar,
.cv-layout-sidebar_right .cva-sidebar {
  width: 34%;
  background: var(--cv-sidebar-bg, var(--cv-theme));
  color: #ffffff;
  padding: 30px 18px;
  display: flex;
  flex-direction: column;
}
.cv-layout-sidebar_left .cva-main,
.cv-layout-sidebar_right .cva-main {
  width: 66%;
  padding: 30px 26px;
  background: #ffffff;
  display: flex;
  flex-direction: column;
}
.cva-avatar-wrap { text-align: center; margin-bottom: 18px; }
.cva-avatar-wrap img {
  width: 108px;
  height: 108px;
  border-radius: 50%;
  object-fit: cover;
  border: 3.5px solid rgba(255, 255, 255, 0.92);
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
  background: #ffffff;
}
.cva-sb-title {
  font-size: 11.5px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 1.1px;
  color: #ffffff;
  border-bottom: 1.5px solid rgba(255, 255, 255, 0.26);
  padding-bottom: 4px;
  margin: 16px 0 9px;
}
.cva-sb-title:first-of-type { margin-top: 0; }
.cva-contact-item {
  display: flex;
  align-items: flex-start;
  gap: 8px;
  margin-bottom: 7px;
  font-size: 11.5px;
  line-height: 1.45;
  color: rgba(255, 255, 255, 0.93);
  word-break: break-word;
  overflow-wrap: anywhere;
}
.cva-contact-item i {
  color: var(--cv-accent, #86efac);
  width: 14px;
  text-align: center;
  font-size: 11.5px;
  margin-top: 2px;
  flex-shrink: 0;
}
.cva-contact-placeholder { opacity: 0.72; }
.cva-name {
  font-size: 23px;
  font-weight: 800;
  color: #0f172a;
  text-transform: uppercase;
  line-height: 1.2;
  margin-bottom: 4px;
  letter-spacing: 0.4px;
}
.cva-jobtitle {
  font-size: 12px;
  font-weight: 700;
  color: var(--cv-theme);
  text-transform: uppercase;
  letter-spacing: 1.4px;
  margin-bottom: 16px;
}
.cva-jobtitle.is-placeholder { color: #94a3b8; }

/* Template Variations for Sidebar Left / Right */
.cv-template-emerald_startup .cva-contact-item {
  background: rgba(255, 255, 255, 0.13);
  padding: 5px 9px;
  border-radius: 6px;
}
.cv-template-emerald_startup .cva-sec-title::before { border-radius: 50%; }
.cv-template-modern_navy .cva-avatar-wrap img { border-radius: 16px; }
.cv-template-ocean_banking .cva-main { border-top: 6px solid var(--cv-theme); }
.cv-template-ruby_sales .cva-name { color: var(--cv-theme); }

/* ============================================================
   LAYOUT 3: HEADER BANNER (Teal Mint, Royal Purple)
   ============================================================ */
.cv-layout-header_banner { flex-direction: column; }
.cva-banner-top {
  width: 100%;
  background: linear-gradient(135deg, var(--cv-theme) 0%, #0f172a 180%);
  color: #ffffff;
  padding: 26px 30px;
  display: flex;
  align-items: center;
  gap: 20px;
}
.cva-banner-avatar {
  width: 98px;
  height: 98px;
  border-radius: 50%;
  object-fit: cover;
  border: 3.5px solid #ffffff;
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.22);
  background: #ffffff;
  flex-shrink: 0;
}
.cva-banner-name {
  font-size: 24px;
  font-weight: 800;
  text-transform: uppercase;
  color: #ffffff;
  line-height: 1.2;
  margin-bottom: 3px;
}
.cva-banner-title {
  font-size: 12px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1.4px;
  color: rgba(255, 255, 255, 0.9);
  margin-bottom: 10px;
}
.cva-banner-contact {
  display: flex;
  flex-wrap: wrap;
  gap: 6px 10px;
}
.cva-banner-contact span {
  font-size: 11px;
  color: #ffffff;
  background: rgba(255, 255, 255, 0.16);
  border: 1px solid rgba(255, 255, 255, 0.25);
  padding: 3px 10px;
  border-radius: 999px;
  display: inline-flex;
  align-items: center;
  gap: 5px;
}
.cva-banner-body {
  width: 100%;
  padding: 24px 30px;
  display: grid;
  grid-template-columns: 35% 62%;
  justify-content: space-between;
  flex: 1;
}
.cv-template-royal_purple .cva-banner-top {
  flex-direction: column;
  text-align: center;
  padding: 24px 26px;
}
.cv-template-royal_purple .cva-banner-contact { justify-content: center; }
.cv-template-royal_purple .cva-banner-body { grid-template-columns: 44% 52%; }

/* ============================================================
   LAYOUT 4: HEADER SPLIT / EDITORIAL (Coral, Serif, Burgundy)
   ============================================================ */
.cv-layout-header_split { flex-direction: column; }
.cva-split-top {
  width: 100%;
  padding: 26px 30px 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
  border-bottom: 3px solid var(--cv-theme);
  background: #ffffff;
}
.cva-split-name {
  font-size: 25px;
  font-weight: 800;
  color: var(--cv-theme);
  text-transform: uppercase;
  line-height: 1.2;
  margin-bottom: 4px;
}
.cva-split-title {
  font-size: 12px;
  font-weight: 700;
  color: #64748b;
  text-transform: uppercase;
  letter-spacing: 1.5px;
  margin-bottom: 10px;
}
.cva-split-contact {
  display: flex;
  flex-wrap: wrap;
  gap: 6px 16px;
  font-size: 11.5px;
  color: #475569;
}
.cva-split-avatar {
  width: 94px;
  height: 94px;
  border-radius: 14px;
  object-fit: cover;
  border: 3px solid var(--cv-theme);
  background: #ffffff;
  flex-shrink: 0;
}
.cva-split-body {
  width: 100%;
  padding: 22px 30px;
  display: grid;
  grid-template-columns: 60% 36%;
  justify-content: space-between;
  flex: 1;
}
.cv-template-creative_coral .cva-split-side {
  background: #fff7ed;
  padding: 16px;
  border-radius: 12px;
  border: 1px solid #ffedd5;
  align-self: start;
}
.cv-template-classic_serif { font-family: 'Georgia', 'Times New Roman', serif !important; }
.cv-template-classic_serif .cva-split-avatar { border-radius: 50%; }
.cv-template-burgundy_luxury .cva-split-top {
  background: linear-gradient(120deg, var(--cv-theme), #3b0718);
  color: #ffffff;
  border-bottom: none;
}
.cv-template-burgundy_luxury .cva-split-name { color: #ffffff; }
.cv-template-burgundy_luxury .cva-split-title { color: #fda4af; }
.cv-template-burgundy_luxury .cva-split-contact { color: #ffe4e6; }
.cv-template-burgundy_luxury .cva-split-avatar { border-color: #fda4af; }

/* ============================================================
   LAYOUT 5: TIMELINE PRO (Executive Dark, Indigo Architect)
   ============================================================ */
.cv-layout-timeline_pro { flex-direction: column; background: #ffffff; }
.cva-tl-header {
  background: var(--cv-theme);
  color: #ffffff;
  padding: 26px 30px;
  display: flex;
  align-items: center;
  gap: 20px;
  border-bottom: 4px solid var(--cv-accent, #f59e0b);
}
.cva-tl-avatar {
  width: 92px;
  height: 92px;
  border-radius: 50%;
  object-fit: cover;
  border: 3px solid var(--cv-accent, #f59e0b);
  background: #ffffff;
  flex-shrink: 0;
}
.cva-tl-name {
  font-size: 24px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.6px;
  color: #ffffff;
  margin-bottom: 3px;
}
.cva-tl-role {
  font-size: 12px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1.6px;
  color: var(--cv-accent, #f59e0b);
  margin-bottom: 8px;
}
.cva-tl-contacts {
  display: flex;
  flex-wrap: wrap;
  gap: 5px 14px;
  font-size: 11.2px;
  color: #e2e8f0;
}
.cva-tl-contacts i { color: var(--cv-accent, #f59e0b); margin-right: 4px; }
.cva-tl-body {
  display: grid;
  grid-template-columns: 65% 35%;
  flex: 1;
}
.cva-tl-main { padding: 24px 26px; background: #ffffff; }
.cva-tl-side {
  padding: 24px 20px;
  background: #f8fafc;
  border-left: 1px solid #e2e8f0;
}
.cva-tl-track {
  border-left: 2px solid #cbd5e1;
  margin-left: 6px;
  padding-left: 16px;
}
.cva-tl-node {
  position: relative;
  margin-bottom: 13px;
  page-break-inside: avoid;
}
.cva-tl-node::before {
  content: '';
  position: absolute;
  left: -22px;
  top: 4px;
  width: 10px;
  height: 10px;
  border-radius: 50%;
  background: var(--cv-accent, #f59e0b);
  border: 2px solid var(--cv-theme);
}

/* ============================================================
   LAYOUT 6: TECH MODERN (Fullstack IT, AI/Data Cyber)
   ============================================================ */
.cv-layout-tech_modern { flex-direction: column; background: #ffffff; }
.cva-tech-header {
  background: var(--cv-theme);
  color: #ffffff;
  padding: 24px 30px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 18px;
}
.cva-tech-name {
  font-size: 24px;
  font-weight: 800;
  color: #ffffff;
  letter-spacing: 0.4px;
  margin-bottom: 3px;
}
.cva-tech-role {
  font-family: 'Courier New', Consolas, monospace;
  font-size: 12.5px;
  font-weight: 700;
  color: var(--cv-accent, #38bdf8);
  margin-bottom: 10px;
}
.cva-tech-contacts {
  display: flex;
  flex-wrap: wrap;
  gap: 6px 10px;
}
.cva-tech-contacts span {
  font-size: 11px;
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.18);
  color: #f1f5f9;
  padding: 3px 9px;
  border-radius: 5px;
  display: inline-flex;
  align-items: center;
  gap: 5px;
}
.cva-tech-avatar {
  width: 88px;
  height: 88px;
  border-radius: 14px;
  object-fit: cover;
  border: 2.5px solid var(--cv-accent, #38bdf8);
  background: #ffffff;
  flex-shrink: 0;
}
.cva-tech-body { padding: 22px 30px; display: flex; flex-direction: column; gap: 6px; flex: 1; }
.cva-tech-chips { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 6px; }
.cva-tech-chip {
  background: #f1f5f9;
  border: 1px solid #cbd5e1;
  border-left: 3px solid var(--cv-theme);
  color: #0f172a;
  font-size: 11.5px;
  font-weight: 600;
  padding: 4px 10px;
  border-radius: 5px;
}
.cva-tech-grid2 {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
}
.cva-tech-proj-card {
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  padding: 10px 12px;
  background: #f8fafc;
  page-break-inside: avoid;
}

/* ============================================================
   LAYOUT 7: PASTEL CARD (Fresh Graduate, Sakura Creative)
   ============================================================ */
.cv-layout-pastel_card {
  flex-direction: column;
  background: #f3faf7;
  padding: 20px 22px;
  gap: 14px;
}
.cv-template-sakura_creative.cv-layout-pastel_card { background: #fdf2f8; }
.cva-pcard {
  background: #ffffff;
  border-radius: 14px;
  padding: 16px 20px;
  border: 1px solid rgba(15, 23, 42, 0.07);
  box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
}
.cva-pcard-hero {
  display: flex;
  align-items: center;
  gap: 18px;
  border-top: 4px solid var(--cv-theme);
}
.cva-pcard-avatar {
  width: 88px;
  height: 88px;
  border-radius: 50%;
  object-fit: cover;
  border: 3px solid var(--cv-theme);
  padding: 2px;
  background: #ffffff;
  flex-shrink: 0;
}
.cva-pcard-grid {
  display: grid;
  grid-template-columns: 38% 60%;
  justify-content: space-between;
  gap: 14px;
  flex: 1;
}
.cva-pcard-col { display: flex; flex-direction: column; gap: 14px; }
.cva-pill-tag {
  display: inline-block;
  background: #f1f5f9;
  color: #1e293b;
  border-radius: 999px;
  padding: 3px 10px;
  font-size: 11px;
  font-weight: 600;
  margin: 0 5px 5px 0;
  border: 1px solid #e2e8f0;
}

/* ============================================================
   LAYOUT 8: SINGLE COLUMN / ATS HARVARD
   ============================================================ */
.cv-layout-single_column { flex-direction: column; background: #ffffff; }
.cva-single-top {
  width: 100%;
  padding: 28px 36px 16px;
  border-bottom: 2px solid var(--cv-theme);
}
.cva-single-name {
  font-size: 25px;
  font-weight: 800;
  color: #0f172a;
  text-transform: uppercase;
  letter-spacing: 0.8px;
  margin-bottom: 3px;
}
.cva-single-title {
  font-size: 12px;
  font-weight: 700;
  color: var(--cv-theme);
  text-transform: uppercase;
  letter-spacing: 1.5px;
  margin-bottom: 8px;
}
.cva-single-contact {
  display: flex;
  flex-wrap: wrap;
  gap: 5px 12px;
  font-size: 11.5px;
  color: #334155;
}
.cva-single-body {
  width: 100%;
  padding: 18px 36px 34px;
  display: flex;
  flex-direction: column;
  flex: 1;
}
.cva-single-sec-title {
  font-size: 12px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: var(--cv-theme);
  border-bottom: 1.5px solid var(--cv-theme);
  padding-bottom: 3px;
  margin: 12px 0 8px;
}
.cva-single-sec-title:first-child { margin-top: 0; }
</style>
