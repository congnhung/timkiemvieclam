{{-- ===================================================
  TOPWORK — Unified Design System CSS + Modern Animations
  Inspired by: GitHub Primer, Atlassian Design System, IBM Carbon
  Principles: 4px grid spacing, clear type scale, neutral palette + green accent
  Enhanced: Smooth animations, hover effects, modern gradients
  Applied globally to all front-end layouts
  ================================================= --}}
<style>
/* ===================================================
   DESIGN TOKENS + ANIMATION TOKENS
   =================================================
   Spacing: 4px base grid (4, 8, 12, 16, 24, 32, 48, 64)
   Type:    14px body, 12px small, 16px lead, scale up to 36px headings
   Color:   Neutral grays + TopWork green #00b14f
   Animations: Smooth transitions, fade-in effects
*/

:root {
  /* Colors — Neutral */
  --c-white:   #ffffff;
  --c-gray-50: #f9fafb;
  --c-gray-100:#f3f4f6;
  --c-gray-200:#e5e7eb;
  --c-gray-300:#d1d5db;
  --c-gray-400:#9ca3af;
  --c-gray-500:#6b7280;
  --c-gray-600:#4b5563;
  --c-gray-700:#374151;
  --c-gray-800:#1f2937;
  --c-gray-900:#111827;

  /* Colors — Brand (Enhanced gradient) */
  --c-brand:       #00b14f;
  --c-brand-dark:  #009140;
  --c-brand-light: #ecfdf5;
  --c-brand-muted: rgba(0,177,79,0.12);
  --c-brand-gradient: linear-gradient(135deg, #00b14f 0%, #00d66a 100%);
  --c-accent-blue: #0066ff;
  --c-accent-purple: #9333ea;

  /* Colors — Semantic (High-contrast projector-friendly) */
  --c-text:        var(--c-gray-900);
  --c-text-sub:    #475569;
  --c-text-inv:    var(--c-white);
  --c-border:      #cbd5e1;
  --c-bg:          #f1f5f9;
  --c-bg-white:    var(--c-white);

  /* Typography — Lexend */
  --font:                'Lexend', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  --bs-body-font-family: 'Lexend', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
  --bs-font-sans-serif:  'Lexend', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
  --text-xs:   11px;
  --text-sm:   12px;
  --text-base: 14px;
  --text-md:   15px;
  --text-lg:   16px;
  --text-xl:   20px;
  --text-2xl:  24px;
  --text-3xl:  30px;
  --text-4xl:  38px;
  --lh-tight:  1.25;
  --lh-base:   1.5;
  --lh-loose:  1.7;

  /* Spacing (4px grid) */
  --sp-1:  4px;
  --sp-2:  8px;
  --sp-3:  12px;
  --sp-4:  16px;
  --sp-5:  20px;
  --sp-6:  24px;
  --sp-8:  32px;
  --sp-10: 40px;
  --sp-12: 48px;
  --sp-16: 64px;

  /* Radius */
  --r-sm:  4px;
  --r-md:  6px;
  --r-lg:  8px;
  --r-xl:  12px;

  /* Shadow — Enhanced */
  --shadow-sm: 0 1px 3px rgba(0,0,0,0.08), 0 1px 2px rgba(0,0,0,0.04);
  --shadow-md: 0 4px 12px rgba(0,0,0,0.10);
  --shadow-lg: 0 8px 28px rgba(0,0,0,0.12);
  --shadow-hero: 0 16px 48px rgba(0,0,0,0.22);
  --shadow-xl: 0 20px 60px rgba(0,0,0,0.15);

  /* Transitions */
  --transition-fast: 0.15s ease-in-out;
  --transition-base: 0.25s ease-in-out;
  --transition-smooth: 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
}

/* ===================================================
   ANIMATIONS (Keyframes)
   ================================================= */
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes slideInLeft {
  from {
    opacity: 0;
    transform: translateX(-30px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes slideInRight {
  from {
    opacity: 0;
    transform: translateX(30px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes scaleIn {
  from {
    opacity: 0;
    transform: scale(0.95);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.5; }
}

@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
}

@keyframes glow {
  0%, 100% { box-shadow: 0 0 10px rgba(0, 177, 79, 0.3); }
  50% { box-shadow: 0 0 20px rgba(0, 177, 79, 0.5); }
}

/* ===================================================
   BASE RESET & TYPOGRAPHY (Global font: Lexend, Lexend-Bold)
   ================================================= */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

html, body,
button, input, select, textarea, optgroup,
h1, h2, h3, h4, h5, h6,
p, span, a, label, li, td, th,
.btn, .form-control, .form-select, .nav-link,
.dropdown-menu, .dropdown-item, .card, .badge {
  font-family: 'Lexend', var(--font) !important;
}

body {
  font-family: 'Lexend', var(--font) !important;
  font-size: var(--text-base);
  line-height: var(--lh-base);
  color: var(--c-text);
  background: var(--c-white);
  -webkit-font-smoothing: antialiased;
  scroll-behavior: smooth;
}

h1, h2, h3, h4, h5, h6, b, strong, th, .fw-bold, .font-weight-bold {
  font-family: 'Lexend', var(--font) !important;
  font-weight: 700;
}

/* Chặn lỗi style.css cũ đặt span { font-size: 1.25em } làm phình to chữ lồng trong span/button */
span span, button span, .tw-btn span {
  font-size: inherit;
}

html { scroll-behavior: smooth; }

/* ===================================================
   HEADER — TopWork Green Theme (#00b14f)
   ================================================= */
.tw-header {
  position: sticky; top: 0; z-index: 2000 !important;
  background: linear-gradient(135deg, #007a37 0%, #009140 40%, #00b14f 100%);
  border-bottom: 1px solid rgba(255, 255, 255, 0.12);
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.12);
}
.tw-navbar { width: 100%; position: relative; }
.tw-nav-inner {
  display: flex; align-items: center; justify-content: space-between;
  height: 60px; gap: 12px;
  max-width: 1360px; margin: 0 auto; padding: 0 16px;
  position: relative;
}
.tw-logo {
  display: flex; align-items: center; gap: 8px; text-decoration: none; flex-shrink: 0;
}
.tw-logo-img {
  height: 36px; width: 36px; object-fit: cover; border-radius: 8px;
  border: 1.5px solid rgba(255, 255, 255, 0.3);
}
.tw-logo-text {
  color: #fff; font-weight: 800; font-size: 19px; display: flex; flex-direction: column;
  line-height: 1; letter-spacing: -0.5px;
}
.tw-logo-text small {
  font-size: 8px; font-weight: 700; color: #fde047; letter-spacing: 0.8px; margin-top: 2px;
}

.tw-hamburger {
  display: none; flex-direction: column; justify-content: center; gap: 5px;
  background: none; border: none; cursor: pointer; padding: var(--sp-2); margin-left: auto;
}
.tw-hamburger span { display: block; width: 20px; height: 2px; background: #fff; border-radius: 2px; }

.tw-nav-collapse { display: flex !important; align-items: center; flex: 1; min-width: 0; }
.tw-header span {
  font-size: inherit;
}
.tw-nav-links {
  display: flex; align-items: center; gap: 2px;
  list-style: none; margin: 0 0 0 12px; padding: 0; flex: 1; min-width: 0;
}
.tw-nav-link {
  display: inline-flex;
  align-items: center;
  padding: 6px 10px;
  border-radius: 20px;
  font-family: var(--font) !important;
  font-size: 13px !important;
  font-weight: 500 !important;
  line-height: 1.4 !important;
  color: rgba(255, 255, 255, 0.92) !important;
  text-decoration: none;
  letter-spacing: -0.1px;
  transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
  white-space: nowrap;
  position: relative;
}
.tw-nav-link span {
  display: inline-flex;
  align-items: center;
  background: transparent !important;
  color: inherit !important;
  font-size: inherit !important;
  font-weight: inherit !important;
}
.tw-nav-link:hover,
.tw-nav-dropdown:hover > .tw-nav-link,
.tw-nav-dropdown .dropdown-toggle.show {
  background: rgba(255, 255, 255, 0.15) !important;
  color: #ffffff !important;
}
.tw-nav-link.active,
.tw-nav-dropdown.active > .tw-nav-link {
  background: rgba(0, 0, 0, 0.18) !important;
  color: #ffffff !important;
  font-weight: 700 !important;
  box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.12);
}
.tw-nav-link.active span {
  background: transparent !important;
  color: #ffffff !important;
  font-weight: 700 !important;
}
.tw-nav-link i.fa-caret-down {
  font-size: 10.5px;
  opacity: 0.85;
  margin-left: 4px;
  transition: transform 0.2s ease;
}
.tw-nav-dropdown:hover > .tw-nav-link i.fa-caret-down,
.tw-nav-dropdown .dropdown-toggle.show i.fa-caret-down {
  transform: rotate(180deg);
  opacity: 1;
}
.tw-nav-dropdown .dropdown-toggle::after,
.tw-user-pill.dropdown-toggle::after,
.tw-user-dropdown .dropdown-toggle::after,
.tw-lang-pill::after,
.tw-lang-pill.dropdown-toggle::after {
  display: none !important;
}
.tw-nav-dropdown { position: relative; }

/* Desktop hover opening for nav dropdowns */
@media (min-width: 992px) {
  .tw-nav-dropdown:hover > .dropdown-menu,
  .tw-user-dropdown:hover > .dropdown-menu {
    display: block;
    animation: twDropdownFade 0.15s ease;
  }
}
@keyframes twDropdownFade {
  from { opacity: 0; transform: translateY(4px); }
  to { opacity: 1; transform: translateY(0); }
}

.tw-nav-dropdown .dropdown-menu,
.tw-user-dropdown .dropdown-menu,
.tw-dropdown-vieclam,
.tw-dropdown-congcu,
.tw-dropdown-user-card {
  z-index: 2100 !important;
  position: absolute !important;
  font-size: 12.5px;
}
.tw-nav-dropdown .dropdown-menu .dropdown-item,
.tw-user-dropdown .dropdown-menu .dropdown-item {
  font-size: 12.5px !important;
}

/* Invisible bridge so mouse hover doesn't break between button and menu */
.tw-nav-dropdown .dropdown-menu::before,
.tw-user-dropdown .dropdown-menu::before {
  content: '';
  position: absolute;
  top: -12px;
  left: 0;
  right: 0;
  height: 12px;
  background: transparent;
}

/* Dropdown Việc làm (Matching Image 2) */
.tw-dropdown-vieclam {
  min-width: 250px;
  border-radius: 12px;
  border: 1px solid #e2e8f0;
  box-shadow: 0 14px 35px rgba(0, 0, 0, 0.14);
  padding: 6px 4px;
  margin-top: 6px !important;
  background: #ffffff;
}
.tw-dropdown-vieclam .dropdown-divider {
  margin: 4px 0 !important;
}
.tw-dd-main-link {
  font-size: 12px !important; font-weight: 500 !important; color: #334155 !important;
  padding: 6px 10px !important; border-radius: 6px; display: flex; align-items: center; gap: 8px;
  transition: all 0.15s ease;
}
.tw-dd-main-link i {
  font-size: 12px !important; width: 14px; text-align: center;
}
.tw-dd-main-link:hover {
  background: #ecfdf5 !important;
  color: #00b14f !important;
}
.tw-dd-main-link:hover i,
.tw-dd-main-link:hover span {
  color: #00b14f !important;
}

.tw-dd-group-header {
  font-size: 12px !important; font-weight: 500 !important; color: #334155 !important;
  padding: 5px 10px !important; display: flex; align-items: center; justify-content: space-between;
}
.tw-dd-group-header i {
  font-size: 12px !important;
}
.tw-dd-sublist { padding-left: 0; }
.tw-dd-subitem {
  font-size: 12px !important; font-weight: 500 !important; color: #334155 !important; padding: 6px 10px !important; border-radius: 6px;
  transition: all 0.15s ease;
}
.tw-dd-subitem:hover {
  background: #ecfdf5 !important;
  color: #00b14f !important;
  font-weight: 500 !important;
}
.tw-dd-subitem:hover span:not(.badge) {
  color: #00b14f !important;
}

/* Dropdown Công cụ */
.tw-dropdown-congcu {
  min-width: 210px;
  border-radius: 12px;
  border: 1px solid #e2e8f0;
  box-shadow: 0 14px 35px rgba(0, 0, 0, 0.14);
  padding: 6px 4px;
  margin-top: 6px !important;
  background: #ffffff;
}
.tw-dropdown-congcu .dropdown-item {
  font-size: 12px !important; font-weight: 500 !important; color: #334155;
  padding: 6px 10px !important; border-radius: 6px;
  transition: all 0.15s ease;
}
.tw-dropdown-congcu .dropdown-item:hover {
  background: #ecfdf5 !important;
  color: #00b14f !important;
}
.tw-dropdown-congcu .dropdown-item:hover i {
  color: #00b14f !important;
}

/* Nav Actions on the right */
.tw-nav-actions { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }

/* Bell icon (Thông báo) */
.tw-nav-bell {
  width: 34px; height: 34px; border-radius: 50%;
  display: inline-flex; align-items: center; justify-content: center;
  color: #ffffff; background: rgba(255, 255, 255, 0.12);
  text-decoration: none; font-size: 15px; transition: all 0.15s; position: relative; flex-shrink: 0;
}
.tw-nav-bell:hover { background: rgba(255, 255, 255, 0.22); color: #fff; }

/* User Profile Pill & Dropdown (Matching Image 3) */
.tw-user-pill {
  display: inline-flex; align-items: center; gap: 6px;
  padding: 3px 10px 3px 4px; background: #ffffff;
  color: #1e293b !important; border-radius: 999px;
  text-decoration: none; font-weight: 600; font-size: 13px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12); transition: all 0.15s;
  white-space: nowrap;
}
.tw-user-pill:hover { background: #f8fafc; transform: translateY(-1px); }
.tw-user-pill-avatar {
  width: 30px; height: 30px; border-radius: 50%; object-fit: cover;
  border: 1.5px solid #e2e8f0; flex-shrink: 0;
}
.tw-user-pill-name {
  max-width: 105px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
}
@media (max-width: 1280px) and (min-width: 992px) {
  .tw-nav-link { padding: 6px 8px; font-size: 12.5px !important; }
  .tw-user-pill-name { max-width: 84px; }
  .tw-nav-actions { gap: 6px; }
}
.tw-user-pill-caret {
  font-size: 10px; color: #00b14f; margin-left: 2px;
}
.tw-dropdown-user-card {
  min-width: 220px;
  box-shadow: 0 14px 35px rgba(0, 0, 0, 0.14);
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 4px 0;
  margin-top: 6px !important;
}
.tw-dropdown-user-card .dropdown-item {
  font-size: 12px !important; font-weight: 500 !important; color: #334155; padding: 6px 14px !important;
  transition: all 0.15s ease;
}
.tw-dropdown-user-card .dropdown-item:hover {
  background: #ecfdf5 !important;
  color: #00b14f !important;
}
.tw-dropdown-user-card .dropdown-item:hover i,
.tw-dropdown-user-card .dropdown-item:hover span:not(.badge) {
  color: #00b14f !important;
}
.tw-dropdown-user-card .dropdown-item.text-danger:hover {
  background: #fee2e2 !important;
  color: #dc2626 !important;
}
.tw-dropdown-user-card .dropdown-item.text-danger:hover i {
  color: #dc2626 !important;
}

/* Nav dropdown general hover */
.tw-nav-dropdown .dropdown-menu .dropdown-item:hover {
  background: #ecfdf5 !important;
  color: #00b14f !important;
}
.tw-nav-dropdown .dropdown-menu .dropdown-item:hover i,
.tw-nav-dropdown .dropdown-menu .dropdown-item:hover span:not(.badge) {
  color: #00b14f !important;
}

/* Button DÀNH CHO Nhà Tuyển Dụng */
.tw-btn-ntd {
  display: inline-flex; align-items: center; gap: 8px;
  color: #ffffff; text-decoration: none; padding: 4px 10px;
  border-radius: 8px; transition: all 0.15s; font-size: 13px;
  background: rgba(255, 255, 255, 0.12);
  border: 1px solid rgba(255, 255, 255, 0.22);
}
.tw-btn-ntd:hover { background: rgba(255, 255, 255, 0.22); color: #fff; border-color: rgba(255, 255, 255, 0.35); }
.tw-btn-ntd:hover i { color: #fde047; }
.tw-btn-ntd i { font-size: 18px; color: #ffffff; transition: color 0.15s; }
.tw-ntd-text { display: flex; flex-direction: column; line-height: 1.15; }
.tw-ntd-text small { font-size: 9px; opacity: 0.85; text-transform: uppercase; font-weight: 600; }
.tw-ntd-text span { font-size: 12px; font-weight: 700; white-space: nowrap; }

/* Guest buttons */
.tw-btn-guest-login {
  color: #fff; text-decoration: none; font-size: 13.5px; font-weight: 600;
  padding: 6px 14px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.4);
  transition: all 0.15s;
}
.tw-btn-guest-login:hover { background: rgba(255,255,255,0.15); color: #fff; }
.tw-btn-guest-reg {
  background: #fff; color: #00b14f !important; text-decoration: none;
  font-size: 13.5px; font-weight: 700; padding: 6px 14px; border-radius: 8px;
  transition: all 0.15s;
}
.tw-btn-guest-reg:hover { background: #f0fdf4; color: #009140 !important; }

/* ===================================================
   THEME TOGGLE + LANGUAGE SYSTEM + DARK MODE
   ================================================= */
.tw-theme-toggle {
  background: rgba(255, 255, 255, 0.16);
  border: 1px solid rgba(255, 255, 255, 0.25);
  width: 32px;
  height: 32px;
  border-radius: 50%;
  color: #ffffff;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.2s ease;
  font-size: 13px;
  padding: 0;
  outline: none;
  flex-shrink: 0;
}
.tw-theme-toggle:hover {
  background: rgba(255, 255, 255, 0.28);
  transform: rotate(15deg) scale(1.05);
  color: #fde047;
}

/* Language Dropdown */
.tw-lang-dropdown {
  position: relative;
  display: inline-flex;
}
.tw-lang-pill {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 4px 9px;
  background: rgba(255, 255, 255, 0.16);
  border: 1px solid rgba(255, 255, 255, 0.25);
  border-radius: 999px;
  cursor: pointer;
  color: #ffffff;
  font-size: 11.5px;
  font-weight: 700;
  transition: all 0.2s ease;
  outline: none;
}
.tw-lang-pill:hover,
.tw-lang-pill[aria-expanded="true"] {
  background: rgba(255, 255, 255, 0.28);
  border-color: rgba(255, 255, 255, 0.4);
}
.tw-flag-img {
  width: 18px;
  height: 12px;
  border-radius: 2px;
  object-fit: cover;
  box-shadow: 0 1px 2px rgba(0,0,0,0.25);
}
.tw-flag-img-sm {
  width: 20px;
  height: 14px;
  border-radius: 2px;
  object-fit: cover;
  box-shadow: 0 1px 2px rgba(0,0,0,0.15);
}
.tw-lang-menu {
  min-width: 175px;
  padding: 6px;
  border-radius: 12px;
  background: #ffffff;
  border: 1px solid #e2e8f0;
  box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
  margin-top: 6px;
}
.tw-lang-item {
  border-radius: 7px;
  font-size: 12.5px;
  font-weight: 500;
  color: #334155;
  padding: 6px 10px;
  transition: all 0.15s ease;
  text-decoration: none;
}
.tw-lang-item:hover {
  background: #f0fdf4;
  color: #00b14f;
}

/* Typography Font Families per language */
html[lang="vi"], body.lang-vi {
  --font: 'Lexend', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
  font-family: 'Lexend', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
}
html[lang="en"], body.lang-en {
  --font: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
}
html[lang="zh"], body.lang-zh {
  --font: 'Noto Sans SC', 'PingFang SC', 'Microsoft YaHei', 'SimSun', sans-serif !important;
  font-family: 'Noto Sans SC', 'PingFang SC', 'Microsoft YaHei', 'SimSun', sans-serif !important;
}

/* ===================================================
   DARK THEME SYSTEM (Chế độ Sáng / Tối)
   ================================================= */
html.dark {
  color-scheme: dark;
}
html.dark,
html.dark body {
  background-color: #0b0f19 !important;
  color: #e2e8f0 !important;
}
html.dark .tw-header {
  background: linear-gradient(135deg, #052612 0%, #08381c 50%, #052713 100%) !important;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
}
html.dark .tw-nav-bell {
  background: rgba(255, 255, 255, 0.12) !important;
  color: #ffffff !important;
}
html.dark .tw-user-pill {
  background: rgba(255, 255, 255, 0.12) !important;
  border-color: rgba(255, 255, 255, 0.18) !important;
  color: #ffffff !important;
}
html.dark .tw-dropdown-user-card,
html.dark .tw-dropdown-vieclam,
html.dark .tw-dropdown-congcu,
html.dark .tw-lang-menu,
html.dark .dropdown-menu {
  background: #131d2e !important;
  border: 1px solid #223048 !important;
  box-shadow: 0 12px 36px rgba(0, 0, 0, 0.5) !important;
  color: #f1f5f9 !important;
}
html.dark .dropdown-item {
  color: #cbd5e1 !important;
}
html.dark .dropdown-item:hover,
html.dark .dropdown-item:focus {
  background: #1c2a42 !important;
  color: #34d399 !important;
}
html.dark .dropdown-divider {
  border-top-color: #223048 !important;
}
html.dark .tw-dropdown-user-card .text-dark,
html.dark .tw-dd-group-header {
  color: #f1f5f9 !important;
}

/* Dark mode - Hero section */
html.dark .tw-vl24-hero {
  background: linear-gradient(180deg, #0d1524 0%, #0b0f19 100%) !important;
  border-bottom-color: #1e293b !important;
}
html.dark .tw-vl24-search-bar {
  background: #131d2e !important;
  border-color: #223048 !important;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4) !important;
}
html.dark .tw-vl24-search-bar:focus-within {
  border-color: #00b14f !important;
  box-shadow: 0 4px 24px rgba(0, 177, 79, 0.25) !important;
}
html.dark .tw-vl24-search-bar input {
  color: #f8fafc !important;
}
html.dark .tw-vl24-search-bar input::placeholder {
  color: #64748b !important;
}
html.dark .tw-vl24-select-wrap select {
  color: #f8fafc !important;
  background-color: #131d2e !important;
}
html.dark .tw-vl24-select-wrap select option {
  background-color: #131d2e !important;
  color: #f8fafc !important;
}
html.dark .tw-vl24-divider {
  background: #223048 !important;
}
html.dark .tw-vl24-side-pill {
  background: #131d2e !important;
  border-color: #223048 !important;
  color: #e2e8f0 !important;
  box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25) !important;
}
html.dark .tw-vl24-side-pill:hover {
  border-color: #00b14f !important;
  color: #00b14f !important;
  background: #19263c !important;
}
html.dark .tw-vl24-cat-box {
  background: #131d2e !important;
  border-color: #223048 !important;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3) !important;
}
html.dark .tw-vl24-cat-item {
  color: #cbd5e1 !important;
}
html.dark .tw-vl24-cat-item:hover {
  background: #1c2a42 !important;
  color: #34d399 !important;
}
html.dark .tw-vl24-cat-footer {
  border-top-color: #223048 !important;
}
html.dark .tw-vl24-cat-all-link {
  color: #34d399 !important;
}
html.dark .tw-vl24-carousel {
  background: #131d2e !important;
  box-shadow: 0 4px 18px rgba(0, 0, 0, 0.4) !important;
}
html.dark .tw-vl24-stats-bar {
  background: #131d2e !important;
  border-color: #223048 !important;
}
html.dark .tw-vl24-stat-text {
  color: #94a3b8 !important;
}
html.dark .tw-vl24-stat-divider {
  background: #223048 !important;
}
html.dark .tw-vl24-default-banner {
  background: linear-gradient(135deg, #0e243d 0%, #064028 60%, #152238 100%) !important;
}
html.dark .tw-vl24-title {
  color: #f8fafc !important;
}
html.dark .tw-vl24-subtitle {
  color: #cbd5e1 !important;
}

/* Dark mode - Cards & Job Cards */
html.dark .card,
html.dark .tw-job-card-h,
html.dark .tw-job-card,
html.dark .tw-cat-card,
html.dark .tw-company-card,
html.dark .tw-content-card,
html.dark .tw-detail-card,
html.dark .tw-detail-header,
html.dark .tw-metric-card,
html.dark .tw-filter-box,
html.dark .tw-filter-card,
html.dark .tw-search-card,
html.dark .bg-white {
  background: #131d2e !important;
  border-color: #223048 !important;
  color: #f1f5f9 !important;
}
html.dark .tw-job-card-h:hover,
html.dark .tw-job-card:hover {
  border-color: #00b14f !important;
  box-shadow: 0 10px 28px -6px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(0, 177, 79, 0.35) !important;
  background: #16243a !important;
}

/* Sửa triệt để lỗi màu chữ Tiêu đề việc làm và Tên công ty khi bật Dark Mode */
html.dark .tw-job-title,
html.dark .tw-job-title-h,
html.dark .tw-detail-title,
html.dark .tw-ai-job-title,
html.dark a.tw-job-title,
html.dark a.tw-job-title-h,
html.dark a.tw-ai-job-title {
  color: #f8fafc !important;
  font-weight: 700 !important;
}
html.dark .tw-job-card:hover .tw-job-title,
html.dark .tw-job-card-h:hover .tw-job-title-h,
html.dark a.tw-job-title:hover,
html.dark a.tw-job-title-h:hover,
html.dark a.tw-ai-job-title:hover {
  color: #34d399 !important;
}
html.dark .tw-job-company,
html.dark a.tw-job-company,
html.dark .tw-company-name {
  color: #94a3b8 !important;
}
html.dark a.tw-job-company:hover {
  color: #38bdf8 !important;
}

/* Logo công ty: giữ nền trắng sạch để các logo chữ đen/trong suốt không bị chìm mất */
html.dark .tw-job-logo,
html.dark .tw-job-logo-h,
html.dark .tw-detail-logo {
  background: #ffffff !important;
  border: 1px solid #334155 !important;
}

/* Huy hiệu (Badges) trong thẻ việc làm ở Dark Mode */
html.dark .tw-job-badge {
  border-radius: 6px;
}
html.dark .tw-badge-loc {
  background: #1e293b !important;
  color: #cbd5e1 !important;
  border: 1px solid #334155 !important;
}
html.dark .tw-badge-type {
  background: rgba(16, 185, 129, 0.15) !important;
  color: #34d399 !important;
  border: 1px solid rgba(52, 211, 153, 0.3) !important;
}
html.dark .tw-badge-salary {
  background: rgba(245, 158, 11, 0.15) !important;
  color: #fbbf24 !important;
  border: 1px solid rgba(251, 191, 36, 0.3) !important;
}

/* Thẻ tags & thời gian đăng */
html.dark .tw-job-tags .tw-job-tag,
html.dark .tw-job-tag {
  background: #1e293b !important;
  border: 1px solid #334155 !important;
  color: #94a3b8 !important;
}
html.dark .tw-job-tags .tw-job-tag:hover,
html.dark .tw-job-tag:hover {
  background: rgba(0, 177, 79, 0.2) !important;
  border-color: #00b14f !important;
  color: #34d399 !important;
}
html.dark .tw-job-time {
  color: #94a3b8 !important;
}

/* Nút Ứng tuyển & Lưu tin trong Dark Mode */
html.dark .tw-btn-detail {
  background: rgba(16, 185, 129, 0.16) !important;
  color: #34d399 !important;
  border: 1px solid rgba(52, 211, 153, 0.35) !important;
}
html.dark .tw-btn-detail:hover {
  background: #00b14f !important;
  color: #ffffff !important;
  border-color: #009140 !important;
  box-shadow: 0 4px 14px rgba(0, 177, 79, 0.35) !important;
}
html.dark .tw-job-heart {
  background: #1e293b !important;
  border: 1px solid #334155 !important;
  color: #94a3b8 !important;
}
html.dark .tw-job-heart:hover {
  background: rgba(244, 63, 94, 0.18) !important;
  border-color: rgba(244, 63, 94, 0.45) !important;
  color: #fb7185 !important;
}
html.dark .tw-job-footer,
html.dark .tw-job-card-h-action {
  border-top-color: #223048 !important;
}

/* Nút Xem tất cả việc làm */
html.dark .tw-view-all {
  background: #131d2e !important;
  color: #34d399 !important;
  border: 1px solid #00b14f !important;
}
html.dark .tw-view-all:hover {
  background: #00b14f !important;
  color: #ffffff !important;
}
html.dark .tw-view-more-link {
  color: #34d399 !important;
}

/* Sidebar & Tabs tài khoản */
html.dark .tw-sidebar-card {
  background: #131d2e !important;
  border-color: #223048 !important;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3) !important;
}
html.dark .tw-sidebar-nav li a {
  color: #cbd5e1 !important;
  border-bottom-color: #1e293b !important;
}
html.dark .tw-sidebar-nav li a:hover {
  background: #1c2a42 !important;
  color: #34d399 !important;
}
html.dark .tw-sidebar-nav li a.active {
  background: #162c3d !important;
  color: #34d399 !important;
  border-left-color: #34d399 !important;
}

/* Tiêu đề & Văn bản */
html.dark h1, html.dark h2, html.dark h3, html.dark h4, html.dark h5, html.dark h6,
html.dark .text-dark,
html.dark .tw-section-head h2,
html.dark .tw-section-head h3 {
  color: #f8fafc !important;
}
html.dark .text-muted,
html.dark .text-secondary,
html.dark .tw-section-head p {
  color: #94a3b8 !important;
}

/* Section Backgrounds */
html.dark .tw-section,
html.dark .tw-urgent-section {
  background: #0b0f19 !important;
}
html.dark .tw-section-alt {
  background: #0d1424 !important;
}
html.dark .tw-footer {
  background: #070a12 !important;
  border-top-color: #1e293b !important;
}

/* Modals & Support Widget */
html.dark .modal-content {
  background: #131d2e !important;
  border-color: #223048 !important;
  color: #f1f5f9 !important;
  box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6) !important;
}
html.dark .modal-header,
html.dark .modal-footer {
  border-color: #223048 !important;
}
html.dark .btn-close {
  filter: invert(1) grayscale(100%) brightness(200%);
}

/* Form Controls */
html.dark .form-control,
html.dark .form-select {
  background-color: #0b0f19 !important;
  border-color: #223048 !important;
  color: #f8fafc !important;
}
html.dark .form-control:focus,
html.dark .form-select:focus {
  border-color: #00b14f !important;
  color: #f8fafc !important;
  background-color: #0b0f19 !important;
  box-shadow: 0 0 0 3px rgba(0, 177, 79, 0.25) !important;
}
html.dark .form-control::placeholder {
  color: #64748b !important;
}

/* Bảng & Phân trang trong Dark Mode */
html.dark .table {
  color: #e2e8f0 !important;
  border-color: #1e293b !important;
}
html.dark .table th,
html.dark .table-light,
html.dark .table-light th {
  background-color: #162238 !important;
  color: #cbd5e1 !important;
  border-color: #223048 !important;
}
html.dark .table-striped > tbody > tr:nth-of-type(odd) > * {
  background-color: rgba(255, 255, 255, 0.02) !important;
  color: #e2e8f0 !important;
}
html.dark .table-hover > tbody > tr:hover > * {
  background-color: #1a263c !important;
  color: #f8fafc !important;
}
html.dark .pagination .page-link {
  background-color: #131d2e !important;
  border-color: #223048 !important;
  color: #cbd5e1 !important;
}
html.dark .pagination .page-item.active .page-link {
  background-color: #00b14f !important;
  border-color: #009140 !important;
  color: #ffffff !important;
}

/* MBTI Quiz in Dark Mode */
html.dark .mbti-card {
  background: #131d2e !important;
  border-color: #223048 !important;
  color: #f1f5f9 !important;
}
html.dark .mbti-opt {
  background: #0f172a !important;
  border-color: #223048 !important;
  color: #e2e8f0 !important;
}
html.dark .mbti-opt:hover {
  background: #18283f !important;
  border-color: #00b14f !important;
  color: #34d399 !important;
}
html.dark .mbti-opt.selected {
  background: rgba(0, 177, 79, 0.15) !important;
  border-color: #00b14f !important;
  color: #34d399 !important;
}
html.dark .mbti-opt-letter {
  background: #1e293b !important;
  color: #cbd5e1 !important;
}
html.dark .mbti-opt.selected .mbti-opt-letter {
  background: #00b14f !important;
  color: #ffffff !important;
}

/* Job Detail specific elements */
html.dark .tw-metric-card {
  background: #0f172a !important;
  border: 1px solid #1e293b !important;
}
html.dark .tw-metric-label {
  color: #94a3b8 !important;
}
html.dark .tw-metric-value {
  color: #f1f5f9 !important;
}
html.dark .tw-btn-save-job {
  background: #1e293b !important;
  border-color: #334155 !important;
  color: #cbd5e1 !important;
}
html.dark .tw-btn-save-job:hover {
  background: #283548 !important;
  color: #ffffff !important;
}
html.dark .tw-btn-chat-ntd {
  background: rgba(2, 132, 199, 0.15) !important;
  border-color: rgba(56, 189, 248, 0.35) !important;
  color: #38bdf8 !important;
}
html.dark .tw-btn-chat-ntd:hover {
  background: #0284c7 !important;
  color: #ffffff !important;
}

/* Mobile navigation collapse */
@media (max-width: 991px) {
  .tw-hamburger { display: flex; }
  .tw-nav-collapse {
    display: none !important;
    position: absolute; top: 60px; left: 0; right: 0;
    background: #007a37; padding: 16px 20px;
    flex-direction: column; align-items: flex-start;
    box-shadow: 0 10px 20px rgba(0,0,0,0.25);
  }
  .tw-nav-collapse.open { display: flex !important; }
  .tw-nav-links { flex-direction: column; margin: 0; width: 100%; gap: 6px; }
  .tw-nav-link { width: 100%; }
  .tw-nav-actions { margin-top: 14px; width: 100%; flex-wrap: wrap; }
}

/* Hero Carousel Banners */
.tw-hero-carousel {
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
  background: #000;
}
.tw-hero-carousel .carousel-indicators [data-bs-target] {
  width: 10px;
  height: 10px;
  border-radius: 50%;
  margin: 0 4px;
  background-color: rgba(255, 255, 255, 0.6);
  border: none;
  transition: all 0.25s ease;
}
.tw-hero-carousel .carousel-indicators .active {
  width: 24px;
  border-radius: 5px;
  background-color: var(--c-brand);
}
.tw-hero-carousel .carousel-caption {
  left: 0;
  right: 0;
  bottom: 0;
  padding: 16px 20px;
  background: linear-gradient(180deg, transparent 0%, rgba(10, 20, 15, 0.75) 40%, rgba(6, 15, 10, 0.95) 100%);
  text-align: left;
}
.tw-hero-banner-img {
  width: 100%;
  height: 330px;
  object-fit: cover;
  transition: transform 0.4s ease;
}
.tw-hero-carousel:hover .tw-hero-banner-img {
  transform: scale(1.02);
}

/* Scroll progress */
.tw-progress-bar-wrap { height: 2px; background: transparent; }
.tw-progress-bar { height: 2px; background: var(--c-brand); width: 0%; transition: width 0.2s; }

@media (max-width: 991px) {
  .tw-hamburger { display: flex; }
  .tw-nav-collapse {
    display: none !important;
    flex-direction: column; align-items: flex-start;
    position: absolute; top: 57px; left: 0; right: 0;
    background: var(--c-white); border-top: 1px solid var(--c-border);
    padding: var(--sp-3) var(--sp-4) var(--sp-4); box-shadow: var(--shadow-md);
    z-index: 999;
  }
  .tw-nav-collapse.open { display: flex !important; }
  .tw-nav-links { flex-direction: column; margin: 0; width: 100%; }
  .tw-nav-link { width: 100%; padding: var(--sp-2) var(--sp-3); }
  .tw-nav-actions { margin-top: var(--sp-3); width: 100%; }
}

/* ===================================================
   HOME — HERO  (dark green gradient + floating blobs)
   ================================================= */
.tw-hero {
  background: linear-gradient(135deg, #06281a 0%, #0a3d24 45%, #0f172a 100%);
  padding: var(--sp-16) 0;
  position: relative; overflow: hidden;
}
/* Animated brand glow */
.tw-hero::before {
  content: '';
  position: absolute; inset: 0; pointer-events: none;
  background: radial-gradient(ellipse at 70% 30%, rgba(0,177,79,0.28) 0%, transparent 55%);
  animation: heroGlow 6s ease-in-out infinite;
}
@keyframes heroGlow {
  0%, 100% { opacity: 0.6; transform: scale(1); }
  50% { opacity: 1; transform: scale(1.15); }
}
/* Floating decoration circles */
.tw-hero::after {
  content: '';
  position: absolute; bottom: -100px; right: -100px;
  width: 300px; height: 300px; border-radius: 50%;
  background: radial-gradient(circle, rgba(0,177,79,0.18) 0%, transparent 70%);
  animation: float 6s ease-in-out infinite;
}
.tw-hero-inner {
  position: relative; z-index: 1;
  animation: slideInLeft 0.8s ease-out;
}
/* Decorative floating blobs (markup: .tw-hero-blob) */
.tw-hero-blob {
  position: absolute; border-radius: 50%; pointer-events: none; z-index: 0;
  background: radial-gradient(circle at 30% 30%, rgba(0,214,106,0.35), rgba(0,177,79,0.05) 70%);
  filter: blur(2px);
}
.tw-hero-blob-1 { width: 90px; height: 90px; top: 12%; left: 46%; animation: float 5s ease-in-out infinite; }
.tw-hero-blob-2 { width: 46px; height: 46px; top: 68%; left: 40%; animation: float 7s ease-in-out 1s infinite; }
.tw-hero-blob-3 { width: 26px; height: 26px; top: 24%; left: 88%; animation: float 6s ease-in-out 2s infinite; }

.tw-hero-eyebrow {
  display: inline-block; margin-bottom: var(--sp-4);
  font-size: var(--text-sm); font-weight: 600; letter-spacing: 0.08em;
  color: #4ade80; text-transform: uppercase;
  padding: 6px 14px; border: 1px solid rgba(74,222,128,0.35); border-radius: 999px;
  background: rgba(0,177,79,0.12);
  animation: fadeIn 0.6s ease-out;
}
.tw-hero h1 {
  font-size: clamp(30px, 4.6vw, 46px);
  font-weight: 800; line-height: var(--lh-tight);
  color: var(--c-white); margin-bottom: var(--sp-4);
  letter-spacing: -0.02em;
  animation: slideUp 0.8s ease-out 0.2s both;
}
.tw-hero h1 em {
  font-style: normal;
  background: linear-gradient(90deg, #4ade80 0%, #00d66a 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}
.tw-hero-sub {
  font-size: var(--text-md); color: #9fb3a8;
  line-height: var(--lh-loose); margin-bottom: var(--sp-10);
  max-width: 480px;
  animation: slideUp 0.8s ease-out 0.4s both;
}
.tw-hero-stats {
  display: flex; gap: var(--sp-3); flex-wrap: wrap;
  animation: slideUp 0.8s ease-out 0.6s both;
}
.tw-stat-card {
  flex: 1;
  min-width: 130px;
  background: rgba(255, 255, 255, 0.08);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border: 1px solid rgba(255, 255, 255, 0.14);
  border-radius: 12px;
  padding: 10px 14px;
  transition: transform 0.2s, background 0.2s, border-color 0.2s;
}
.tw-stat-card:hover {
  transform: translateY(-2px);
  background: rgba(255, 255, 255, 0.14);
  border-color: rgba(74, 222, 128, 0.4);
}
.tw-stat-num { font-size: 20px; font-weight: 800; color: var(--c-white); line-height: 1.2; }
.tw-stat-label { font-size: 13px; color: #a7f3d0; margin-top: 3px; display: flex; align-items: center; gap: 5px; }

/* Search box — card style + entrance animation */
.tw-search-box {
  background: var(--c-white);
  border-radius: 20px;
  padding: 24px;
  box-shadow: 0 20px 45px -10px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(255, 255, 255, 0.2);
  position: relative; z-index: 10;
  animation: slideUp 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.3s both;
}
.tw-search-box:hover {
  box-shadow: 0 24px 50px -10px rgba(0, 0, 0, 0.35);
}
.tw-search-box-title {
  font-size: var(--text-base); font-weight: 600; color: var(--c-text);
  margin-bottom: var(--sp-4); padding-bottom: var(--sp-3);
  border-bottom: 1px solid var(--c-border);
}
.tw-search-field { margin-bottom: 12px; }
.tw-search-field label {
  display: block; font-size: 13px; font-weight: 600;
  color: var(--c-gray-700); margin-bottom: 5px;
}
.tw-search-input-wrap {
  position: relative;
  display: flex;
  align-items: center;
}
.tw-search-input-wrap .tw-input-icon {
  position: absolute;
  left: 14px;
  color: #94a3b8;
  pointer-events: none;
  font-size: 14px;
  z-index: 2;
}
.tw-search-input-wrap input,
.tw-search-input-wrap select {
  width: 100%; border: 1px solid #e2e8f0; border-radius: 10px;
  padding: 10px 14px 10px 38px; font-size: 14px; color: var(--c-text);
  font-family: var(--font); background: #f8fafc; outline: none;
  transition: border-color 0.15s, box-shadow 0.15s, background 0.15s; appearance: auto;
}
.tw-search-input-wrap input:focus,
.tw-search-input-wrap select:focus {
  border-color: var(--c-brand);
  background: #ffffff;
  box-shadow: 0 0 0 3px rgba(0, 177, 79, 0.16);
}
.tw-search-btn-primary {
  width: 100%; margin-top: 10px;
  background: linear-gradient(135deg, #00b14f 0%, #009944 100%);
  color: #ffffff; border: none;
  padding: 12px 20px; border-radius: 10px; font-size: 15px;
  font-weight: 700; cursor: pointer; font-family: var(--font);
  box-shadow: 0 4px 14px rgba(0, 177, 79, 0.35);
  transition: all 0.2s ease;
  display: flex; align-items: center; justify-content: center; gap: 8px;
  text-decoration: none;
}
.tw-search-btn-primary:hover {
  background: linear-gradient(135deg, #009944 0%, #007a36 100%);
  box-shadow: 0 6px 20px rgba(0, 177, 79, 0.45);
  transform: translateY(-2px);
  color: #ffffff;
}
.tw-quick-tags {
  display: flex; flex-wrap: wrap; gap: 6px; align-items: center;
  margin-top: 14px; font-size: 12px; color: #64748b;
}
.tw-quick-tag {
  background: #f1f5f9; color: #475569; padding: 2px 9px;
  border-radius: 999px; text-decoration: none; font-size: 11px;
  font-weight: 500; transition: all 0.15s ease; border: 1px solid #e2e8f0;
  cursor: pointer;
}
.tw-quick-tag:hover {
  background: var(--c-brand-light); color: var(--c-brand-dark);
  border-color: var(--c-brand);
}

.tw-search-btn {
  width: 100%; margin-top: var(--sp-2);
  background: var(--c-brand); color: var(--c-white); border: none;
  padding: 10px; border-radius: var(--r-md); font-size: var(--text-base);
  font-weight: 600; cursor: pointer; font-family: var(--font);
  transition: background 0.15s;
}
.tw-search-btn:hover { background: var(--c-brand-dark); }

/* ===================================================
   SECTION WRAPPER
   ================================================= */
.tw-section { padding: var(--sp-16) 0; }
.tw-section-alt { background: var(--c-gray-50); }

.tw-section-head { margin-bottom: var(--sp-8); }
.tw-section-head h2 {
  font-size: var(--text-2xl); font-weight: 700;
  color: var(--c-text); margin-bottom: var(--sp-2);
  position: relative; display: inline-block;
}
/* Accent underline */
.tw-section-head h2::after {
  content: ''; display: block;
  width: 44px; height: 3px; border-radius: 3px;
  background: linear-gradient(90deg, var(--c-brand), #4ade80);
  margin-top: 8px;
}
.tw-section-head p { font-size: var(--text-md); color: var(--c-text-sub); }

/* ===================================================
   SCROLL REVEAL — elements fade/slide in on scroll
   ================================================= */
.tw-reveal-init { opacity: 0; transform: translateY(24px); }
.tw-reveal-in {
  opacity: 1; transform: translateY(0);
  transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1),
              transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
}
@media (prefers-reduced-motion: reduce) {
  .tw-reveal-init { opacity: 1; transform: none; }
  .tw-hero-blob, .tw-hero::before, .tw-hero::after, .tw-cta::before, .tw-cta::after {
    animation: none !important;
  }
}

/* ===================================================
   CAREER CHIPS / CARDS — Modern Bento-style category cards
   ================================================= */
.tw-career-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
  gap: 16px;
}
.tw-career-chip {
  display: flex; align-items: center; gap: 14px;
  background: var(--c-white); border: 1px solid #e2e8f0;
  border-radius: 14px; padding: 14px 16px;
  text-decoration: none; color: var(--c-text);
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
  transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
}
.tw-career-chip:hover {
  border-color: var(--c-brand); background: #ffffff;
  color: var(--c-brand); box-shadow: 0 10px 25px -5px rgba(0, 177, 79, 0.12), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
  transform: translateY(-3px);
}
.tw-career-chip:active { transform: translateY(-1px); }
.tw-career-chip-icon {
  width: 44px; height: 44px; border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  font-size: 18px; background: var(--c-brand-light); color: var(--c-brand);
  flex-shrink: 0; transition: transform 0.2s ease, background 0.2s ease, color 0.2s ease;
}
.tw-career-chip:hover .tw-career-chip-icon {
  transform: scale(1.08); background: var(--c-brand); color: #ffffff;
}
.tw-career-chip-info { flex: 1; min-width: 0; }
.tw-career-chip-name {
  font-size: 14px; font-weight: 600; color: #1e293b;
  margin-bottom: 2px; white-space: nowrap; overflow: hidden;
  text-overflow: ellipsis; display: block; transition: color 0.15s;
}
.tw-career-chip:hover .tw-career-chip-name { color: var(--c-brand); }
.tw-career-chip-count { font-size: 12px; color: #64748b; font-weight: 500; display: block; }

/* ===================================================
   JOB CARD — Modern Polish & Clean Elevation
   ================================================= */
.tw-job-card {
  background: var(--c-white);
  border: 1px solid #e2e8f0;
  border-radius: 16px;
  padding: 18px;
  transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
  display: flex; flex-direction: column; height: 100%;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
}
.tw-job-card:hover {
  border-color: var(--c-brand);
  box-shadow: 0 14px 28px -6px rgba(0, 177, 79, 0.14), 0 8px 10px -6px rgba(0, 0, 0, 0.04);
  transform: translateY(-4px);
}
/* Card entrance animation (staggered via JS adding .tw-reveal) */
.tw-job-card.tw-reveal {
  animation: slideUp 0.6s cubic-bezier(0.22, 1, 0.36, 1) both;
}
.tw-job-card-top { display: flex; align-items: flex-start; gap: 14px; margin-bottom: 12px; }
.tw-job-logo {
  width: 50px; height: 50px; border-radius: 12px;
  object-fit: cover; border: 1px solid #e2e8f0; background: #f8fafc;
  flex-shrink: 0; padding: 2px; transition: transform 0.2s;
}
.tw-job-card:hover .tw-job-logo { transform: scale(1.05); }
.tw-job-title {
  font-size: 15px; font-weight: 700; color: #1e293b;
  line-height: 1.4; margin-bottom: 4px;
  display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
  overflow: hidden; text-decoration: none; transition: color 0.15s;
}
.tw-job-card:hover .tw-job-title { color: var(--c-brand); }
.tw-job-company {
  font-size: 13px; color: #64748b; font-weight: 500;
  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.tw-job-heart {
  width: 32px; height: 32px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  margin-left: auto; flex-shrink: 0;
  background: #f8fafc; border: 1px solid #e2e8f0; cursor: pointer;
  font-size: 14px; color: #94a3b8; transition: all 0.2s ease;
  text-decoration: none; padding: 0;
}
.tw-job-heart:hover {
  background: #ffe4e6; border-color: #fecdd3; color: #f43f5e;
  transform: scale(1.1);
}
.tw-job-heart .fa-heart { color: #f43f5e; }

.tw-job-meta { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 12px; }
.tw-job-badge {
  display: inline-flex; align-items: center; gap: 4px; font-size: 12px;
  padding: 3px 9px; border-radius: 6px; font-weight: 500;
  border: 1px solid transparent;
}
.tw-badge-loc { background: #f1f5f9; color: #475569; border-color: #e2e8f0; }
.tw-badge-type { background: #ecfdf5; color: #047857; border-color: #a7f3d0; }
.tw-badge-salary { background: #fef3c7; color: #92400e; border-color: #fde68a; font-weight: 600; }

.tw-job-tags {
  display: flex; flex-wrap: wrap; align-items: flex-start; align-content: flex-start;
  gap: 6px; margin-bottom: 12px;
}
.tw-job-tag {
  display: inline-flex; align-items: center; line-height: 1.35; height: fit-content; white-space: nowrap;
  font-size: 11.5px; padding: 3px 10px; border-radius: 999px;
  background: #f8fafc; border: 1px solid #e2e8f0; color: #64748b;
  text-decoration: none; transition: all 0.15s;
}
.tw-job-tag:hover { color: var(--c-brand); border-color: var(--c-brand); background: var(--c-brand-light); }

.tw-job-footer {
  display: flex; align-items: center; justify-content: space-between;
  margin-top: auto; padding-top: 12px; border-top: 1px dashed #e2e8f0;
}
.tw-job-time { font-size: 12px; color: #94a3b8; display: flex; align-items: center; gap: 4px; }
.tw-btn-detail {
  display: inline-flex; align-items: center; gap: 5px; text-align: center;
  padding: 6px 14px; background: #ecfdf5; color: #047857; border-radius: 8px;
  font-size: 13px; font-weight: 600; text-decoration: none;
  transition: all 0.2s ease; border: 1px solid #a7f3d0;
}
.tw-btn-detail:hover {
  background: #00b14f !important; color: var(--c-white) !important; border-color: #009140 !important;
  box-shadow: 0 4px 12px rgba(0, 177, 79, 0.3) !important;
  transform: translateY(-1px);
}
.tw-btn-detail:hover * { color: #ffffff !important; }
.tw-btn-detail:active { transform: translateY(0); }

/* ===================================================
   VIEW ALL BUTTON
   ================================================= */
.tw-view-all {
  display: inline-flex; align-items: center; gap: 6px;
  border: 1px solid #00b14f; color: #00b14f;
  padding: 10px 24px; border-radius: 10px;
  font-size: 14px; font-weight: 600; text-decoration: none;
  transition: all 0.2s ease; background: var(--c-white);
  box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}
.tw-view-all:hover {
  background: #00b14f !important; color: var(--c-white) !important; border-color: #009140 !important;
  box-shadow: 0 4px 14px rgba(0, 177, 79, 0.3) !important;
  transform: translateY(-1px);
}
.tw-view-more-link {
  color: #00b14f; font-size: 14px; font-weight: 600;
  transition: color 0.15s, transform 0.15s;
}
.tw-view-more-link:hover {
  color: #009140; transform: translateX(3px);
}

/* ===================================================
   CTA BANNER — IBM Carbon-style: full-color block, no rounded mess
   ================================================= */
.tw-cta {
  background: linear-gradient(135deg, #111827 0%, #1f2937 100%);
  border-radius: var(--r-xl); padding: var(--sp-12) var(--sp-10);
  color: var(--c-white); text-align: center;
  position: relative; overflow: hidden;
  animation: slideUp 0.7s ease both;
}
.tw-cta::before {
  content: '';
  position: absolute; top: -80px; right: -80px;
  width: 320px; height: 320px; border-radius: 50%;
  background: radial-gradient(circle, rgba(0,177,79,0.18) 0%, transparent 70%);
  pointer-events: none;
  animation: float 7s ease-in-out infinite;
}
.tw-cta::after {
  content: '';
  position: absolute; bottom: -120px; left: -80px;
  width: 280px; height: 280px; border-radius: 50%;
  background: radial-gradient(circle, rgba(0,214,106,0.10) 0%, transparent 70%);
  pointer-events: none;
  animation: float 9s ease-in-out infinite reverse;
}
.tw-cta h3, .tw-cta p, .tw-cta-btns { position: relative; z-index: 1; }
.tw-cta h3 { font-size: var(--text-2xl); font-weight: 700; margin-bottom: var(--sp-2); }
.tw-cta p { font-size: var(--text-md); color: var(--c-gray-400); margin-bottom: var(--sp-6); }
.tw-cta-btns { display: flex; gap: var(--sp-3); justify-content: center; flex-wrap: wrap; }
.tw-cta-btn-green {
  background: var(--c-brand); color: var(--c-white);
  font-weight: 600; font-size: var(--text-base);
  padding: 10px var(--sp-6); border-radius: var(--r-md);
  text-decoration: none; transition: background 0.15s; border: 1px solid var(--c-brand-dark);
  font-family: var(--font);
}
.tw-cta-btn-green:hover { background: var(--c-brand-dark); color: var(--c-white); }
.tw-cta-btn-outline {
  border: 1px solid var(--c-gray-600); color: var(--c-gray-300);
  font-weight: 600; font-size: var(--text-base); padding: 10px var(--sp-6);
  border-radius: var(--r-md); text-decoration: none; transition: all 0.15s;
  font-family: var(--font); background: transparent;
}
.tw-cta-btn-outline:hover { background: var(--c-gray-800); border-color: var(--c-gray-400); color: var(--c-white); }

/* ===================================================
   FOOTER — Dark, minimal, no icon clutter
   ================================================= */
.tw-footer {
  background: #0f172a;
  color: #94a3b8;
  margin-top: 40px;
  font-family: var(--font);
  font-size: 13.5px;
  border-top: 1px solid #1e293b;
}
.tw-footer-top {
  display: grid;
  grid-template-columns: 1.5fr 1fr 1fr 1fr;
  gap: 32px;
  padding: 36px 0 24px;
}
.tw-footer-brand-title {
  font-size: 20px;
  font-weight: 800;
  color: #ffffff;
  letter-spacing: -0.5px;
}
.tw-footer-logo {
  height: 38px !important;
  width: 38px !important;
  max-height: 38px !important;
  max-width: 38px !important;
  object-fit: contain !important;
  border-radius: 8px;
  display: inline-block;
  vertical-align: middle;
}
.tw-footer-brand img:not(.tw-footer-logo) {
  max-height: 38px !important;
  width: auto !important;
  object-fit: contain !important;
  margin-bottom: 8px;
  display: inline-block;
}
.tw-footer-tagline {
  font-size: 12.5px;
  line-height: 1.55;
  color: #94a3b8;
  margin-bottom: 12px;
  max-width: 270px;
}
.tw-footer-socials {
  display: flex;
  gap: 8px;
  align-items: center;
}
.tw-footer-socials a {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 30px;
  height: 30px;
  border-radius: 50%;
  border: 1px solid rgba(255, 255, 255, 0.12);
  background: rgba(255, 255, 255, 0.05);
  color: #cbd5e1;
  text-decoration: none;
  font-size: 13px;
  transition: all 0.2s ease;
}
.tw-footer-socials a:hover {
  border-color: #00b14f;
  background: #00b14f;
  color: #ffffff;
  transform: translateY(-2px);
}

.tw-footer-col-title {
  font-size: 12px;
  font-weight: 700;
  color: #f1f5f9;
  text-transform: uppercase;
  letter-spacing: 0.06em;
  margin-bottom: 12px;
}
.tw-footer-col ul {
  list-style: none;
  padding: 0;
  margin: 0;
}
.tw-footer-col ul li {
  margin-bottom: 6px;
  font-size: 13px;
  color: #94a3b8;
  line-height: 1.45;
}
.tw-footer-col ul li a {
  color: #94a3b8;
  text-decoration: none;
  transition: all 0.15s ease;
}
.tw-footer-col ul li a:hover {
  color: #34d399;
  padding-left: 2px;
}

.tw-footer-contact-list li {
  display: flex;
  align-items: center;
  color: #cbd5e1 !important;
}

.tw-footer-bottom {
  border-top: 1px solid rgba(255, 255, 255, 0.06);
  padding: 12px 0;
}
.tw-footer-bottom-inner {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 12px;
  color: #64748b;
  flex-wrap: wrap;
  gap: 8px;
}
.tw-footer-credit {
  color: #00b14f;
  text-decoration: none;
  font-weight: 600;
}
.tw-footer-credit:hover {
  color: #34d399;
  text-decoration: underline;
}

@media (max-width: 991px) {
  .tw-footer-top {
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    padding: 28px 0 20px;
  }
}
@media (max-width: 576px) {
  .tw-footer-top {
    grid-template-columns: 1fr;
    gap: 20px;
    padding: 24px 0 16px;
  }
}

/* ===================================================
   AI CHAT WIDGET — Clean, non-AI-looking, like Intercom
   ================================================= */
#aiChatWrapper {
  position: fixed; bottom: var(--sp-6); right: var(--sp-6); z-index: 99999;
  font-family: var(--font);
}
.ai-launcher {
  background: var(--c-brand); color: var(--c-white);
  border: none; border-radius: var(--r-md);
  padding: 10px var(--sp-4); font-size: var(--text-base); font-weight: 600;
  cursor: pointer; box-shadow: var(--shadow-md);
  transition: background 0.15s;
}
.ai-launcher:hover { background: var(--c-brand-dark); }

.ai-window {
  width: 340px; max-width: calc(100vw - 28px);
  height: 440px; max-height: calc(100vh - 80px);
  background: var(--c-white); border-radius: var(--r-xl);
  border: 1px solid var(--c-border);
  box-shadow: var(--shadow-lg);
  display: flex; flex-direction: column; overflow: hidden;
  position: absolute; bottom: 0; right: 0;
  animation: ai-in 0.2s ease;
}
@keyframes ai-in {
  from { opacity: 0; transform: translateY(8px); }
  to   { opacity: 1; transform: translateY(0); }
}
.ai-header {
  background: var(--c-gray-900); padding: var(--sp-3) var(--sp-4);
  display: flex; justify-content: space-between; align-items: center;
}
.ai-header-title { font-size: var(--text-base); font-weight: 600; color: var(--c-white); }
.ai-header-sub { font-size: var(--text-xs); color: var(--c-gray-500); margin-top: 1px; }
.ai-header-actions { display: flex; gap: var(--sp-2); }
.ai-header-actions button {
  background: var(--c-gray-800); border: none; color: var(--c-gray-400);
  font-size: var(--text-xs); font-weight: 600; padding: 3px 8px;
  border-radius: var(--r-sm); cursor: pointer; font-family: var(--font);
  transition: background 0.15s, color 0.15s;
}
.ai-header-actions button:hover { background: var(--c-gray-700); color: var(--c-white); }

.ai-body {
  flex: 1; padding: var(--sp-4); overflow-y: auto;
  background: var(--c-gray-50); display: flex; flex-direction: column; gap: var(--sp-2);
}
.ai-body::-webkit-scrollbar { width: 4px; }
.ai-body::-webkit-scrollbar-thumb { background: var(--c-gray-200); border-radius: 4px; }

.ai-msg { display: flex; max-width: 88%; }
.ai-msg-bot { align-self: flex-start; }
.ai-msg-user { align-self: flex-end; flex-direction: row-reverse; }
.ai-bubble {
  padding: 8px var(--sp-3); border-radius: 10px;
  font-size: var(--text-base); line-height: var(--lh-base); word-break: break-word;
}
.ai-msg-bot .ai-bubble {
  background: var(--c-white); color: var(--c-text);
  border: 1px solid var(--c-border); border-top-left-radius: var(--r-sm);
}
.ai-msg-user .ai-bubble {
  background: var(--c-brand); color: var(--c-white);
  border-top-right-radius: var(--r-sm);
}
.ai-bubble a { color: #059669; font-weight: 600; }
.ai-msg-user .ai-bubble a { color: #d1fae5; }
.ai-bubble strong { font-weight: 700; }
.ai-bubble ul { margin: var(--sp-1) 0; padding-left: var(--sp-4); }
.ai-bubble li { margin-bottom: 3px; }

.ai-chips { display: flex; flex-direction: column; gap: var(--sp-2); margin: var(--sp-1) 0; }
.ai-chip {
  background: var(--c-white); border: 1px solid var(--c-border); color: var(--c-gray-700);
  font-size: var(--text-sm); padding: 6px var(--sp-3); border-radius: var(--r-md);
  text-align: left; cursor: pointer; font-family: var(--font);
  transition: border-color 0.15s, color 0.15s;
}
.ai-chip:hover { border-color: var(--c-brand); color: var(--c-brand); }

.ai-typing { display: flex; align-items: center; gap: 4px; }
.ai-typing span {
  width: 5px; height: 5px; background: var(--c-gray-400); border-radius: 50%;
  animation: ai-bounce 1.2s infinite ease-in-out;
}
.ai-typing span:nth-child(2) { animation-delay: 0.15s; }
.ai-typing span:nth-child(3) { animation-delay: 0.30s; }
@keyframes ai-bounce {
  0%,80%,100% { transform: scale(0.7); opacity: 0.5; }
  40% { transform: scale(1); opacity: 1; }
}

.ai-footer { padding: var(--sp-3) var(--sp-3); background: var(--c-white); border-top: 1px solid var(--c-border); }
.ai-form { display: flex; gap: var(--sp-2); }
.ai-input {
  flex: 1; border: 1px solid var(--c-border); border-radius: var(--r-md);
  padding: 7px var(--sp-3); font-size: var(--text-base); outline: none;
  font-family: var(--font); transition: border-color 0.15s;
  background: var(--c-white); color: var(--c-text);
}
.ai-input:focus { border-color: var(--c-brand); box-shadow: 0 0 0 3px var(--c-brand-muted); }
.ai-send {
  background: var(--c-brand); color: var(--c-white); border: none; border-radius: var(--r-md);
  padding: 7px var(--sp-4); font-size: var(--text-base); font-weight: 600; cursor: pointer;
  font-family: var(--font); transition: background 0.15s;
}
.ai-send:hover { background: var(--c-brand-dark); }

/* ===================================================
   JOBS LIST & FILTER SIDEBAR (Primer/Atlassian style)
   ================================================= */
.tw-filter-card {
  background: var(--c-white);
  border: 1px solid var(--c-border);
  border-radius: var(--r-lg);
  padding: var(--sp-4);
}
.tw-filter-title {
  font-size: var(--text-md); font-weight: 600; color: var(--c-text);
  margin-bottom: 0;
}
.tw-filter-group {
  margin-bottom: var(--sp-4);
  padding-bottom: var(--sp-3);
  border-bottom: 1px solid var(--c-gray-100);
}
.tw-filter-group:last-of-type {
  border-bottom: none; margin-bottom: var(--sp-3); padding-bottom: 0;
}
.tw-filter-label {
  display: block; font-size: var(--text-xs); font-weight: 600;
  text-transform: uppercase; letter-spacing: 0.05em;
  color: var(--c-gray-500); margin-bottom: var(--sp-2);
}
.tw-radio-chips {
  display: flex; flex-direction: column; gap: var(--sp-1);
}
.tw-radio-chip {
  position: relative;
}
.tw-radio-chip input[type="radio"] {
  position: absolute; opacity: 0; pointer-events: none;
}
.tw-radio-chip label {
  display: block; width: 100%;
  padding: 6px var(--sp-3);
  font-size: var(--text-sm); color: var(--c-gray-600);
  border-radius: var(--r-md); cursor: pointer;
  transition: all 0.15s; background: transparent;
}
.tw-radio-chip label:hover {
  background: var(--c-gray-100); color: var(--c-text);
}
.tw-radio-chip input[type="radio"]:checked + label {
  background: var(--c-brand-light); color: var(--c-brand);
  font-weight: 600;
}

/* ===================================================
   JOB DETAIL PAGE (Atlassian Clean Spec style)
   ================================================= */
.tw-detail-header-card {
  background: var(--c-white);
  border: 1px solid var(--c-border);
  border-radius: var(--r-lg);
  padding: var(--sp-6);
  margin-bottom: var(--sp-6);
}
.tw-detail-logo {
  width: 72px; height: 72px; border-radius: var(--r-md);
  object-fit: cover; border: 1px solid var(--c-border);
}
.tw-detail-title {
  font-size: var(--text-2xl); font-weight: 700; color: var(--c-text);
  line-height: var(--lh-tight); margin-bottom: var(--sp-2);
}
.tw-detail-company {
  font-size: var(--text-base); font-weight: 500; color: var(--c-gray-600);
  margin-bottom: var(--sp-3);
}

/* Job Detail Top Actions (.tw-job-actions-wrap) */
.tw-job-actions-wrap {
  width: 100%;
  max-width: 250px;
  flex-shrink: 0;
}
.tw-btn-apply {
  background: #00b14f !important;
  color: #ffffff !important;
  border: 1px solid #009140 !important;
  border-radius: 8px !important;
  padding: 9px 18px !important;
  font-size: 13.5px !important;
  font-weight: 700 !important;
  box-shadow: 0 2px 6px rgba(0, 177, 79, 0.25) !important;
  transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
  width: 100%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  text-decoration: none !important;
  white-space: nowrap;
}
.tw-btn-apply:hover {
  background: #009140 !important;
  border-color: #007a36 !important;
  box-shadow: 0 4px 12px rgba(0, 177, 79, 0.35) !important;
  transform: translateY(-1px);
  color: #ffffff !important;
}
.tw-btn-apply:active {
  transform: translateY(0);
}
.tw-btn-chat-ntd {
  background: #ecfdf5 !important;
  color: #00b14f !important;
  border: 1px solid #a7f3d0 !important;
  border-radius: 8px !important;
  padding: 7px 12px !important;
  font-size: 12.5px !important;
  font-weight: 600 !important;
  transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 5px;
  flex: 1;
  text-decoration: none !important;
  white-space: nowrap;
}
.tw-btn-chat-ntd:hover {
  background: #00b14f !important;
  color: #ffffff !important;
  border-color: #00b14f !important;
  box-shadow: 0 2px 8px rgba(0, 177, 79, 0.2) !important;
  transform: translateY(-1px);
}
.tw-btn-chat-ntd:hover i {
  color: #ffffff !important;
}
.tw-btn-save-job {
  background: #ffffff !important;
  color: #475569 !important;
  border: 1px solid #e2e8f0 !important;
  border-radius: 8px !important;
  padding: 7px 12px !important;
  font-size: 12.5px !important;
  font-weight: 500 !important;
  transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 5px;
  flex: 1;
  text-decoration: none !important;
  white-space: nowrap;
}
.tw-btn-save-job:hover {
  background: #fff1f2 !important;
  border-color: #fecdd3 !important;
  color: #e11d48 !important;
  box-shadow: 0 2px 6px rgba(225, 29, 72, 0.12) !important;
  transform: translateY(-1px);
}
.tw-btn-save-job:hover i {
  color: #e11d48 !important;
}
.tw-metrics-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: var(--sp-3);
  margin-bottom: var(--sp-6);
}
.tw-metric-card {
  background: var(--c-white);
  border: 1px solid var(--c-border);
  border-radius: var(--r-md);
  padding: var(--sp-3) var(--sp-4);
}
.tw-metric-label {
  font-size: var(--text-xs); color: var(--c-gray-400);
  text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600;
  margin-bottom: 2px;
}
.tw-metric-value {
  font-size: var(--text-md); font-weight: 600; color: var(--c-text);
}
.tw-content-card {
  background: var(--c-white);
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 24px;
  margin-bottom: 24px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
}
.tw-content-card h3 {
  font-size: 18px; font-weight: 700; color: #1e293b;
  margin-bottom: 4px; padding-bottom: 0;
  border-bottom: none;
}
.tw-content-card p, .tw-content-card li {
  color: var(--c-gray-700); font-size: 14px; line-height: 1.6;
}

/* ===================================================
   BUTTON SYSTEM (.tw-btn, .tw-btn-primary, .tw-btn-outline)
   ================================================= */
.tw-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  font-family: var(--font) !important;
  font-size: 14px !important;
  font-weight: 600 !important;
  line-height: 1.4;
  padding: 10px 22px;
  border-radius: 8px;
  border: 1.5px solid transparent;
  cursor: pointer;
  text-decoration: none !important;
  transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
  white-space: nowrap;
}
.tw-btn:hover {
  text-decoration: none !important;
  transform: translateY(-1px);
}
.tw-btn:active {
  transform: translateY(0);
}
.tw-btn-primary {
  background: #00b14f !important;
  color: #ffffff !important;
  border-color: #00b14f !important;
  box-shadow: 0 2px 6px rgba(0, 177, 79, 0.25);
}
.tw-btn-primary:hover {
  background: #009140 !important;
  border-color: #009140 !important;
  color: #ffffff !important;
  box-shadow: 0 4px 14px rgba(0, 177, 79, 0.35);
}
.tw-btn-primary:focus, .tw-btn-primary:active {
  background: #007a36 !important;
  border-color: #007a36 !important;
  color: #ffffff !important;
  box-shadow: 0 0 0 3px rgba(0, 177, 79, 0.25);
}
.tw-btn-outline {
  background: #ffffff !important;
  color: #00b14f !important;
  border-color: #00b14f !important;
  font-size: 13.5px !important;
  padding: 8px 16px !important;
}
.tw-btn-outline:hover {
  background: #ecfdf5 !important;
  color: #009140 !important;
  border-color: #009140 !important;
  box-shadow: 0 2px 8px rgba(0, 177, 79, 0.15);
}
.tw-btn-outline:focus, .tw-btn-outline:active {
  background: #d1fae5 !important;
  border-color: #007a36 !important;
  box-shadow: 0 0 0 3px rgba(0, 177, 79, 0.2);
}
.tw-btn-secondary {
  background: #f1f5f9 !important;
  color: #475569 !important;
  border-color: #e2e8f0 !important;
  font-size: 13.5px !important;
  padding: 8px 16px !important;
}
.tw-btn-secondary:hover {
  background: #e2e8f0 !important;
  color: #1e293b !important;
}

/* ===================================================
   AUTH / ACCOUNT CARDS (GitHub Primer style forms)
   ================================================= */
.tw-auth-wrap {
  min-height: calc(100vh - 200px);
  display: flex; align-items: center; justify-content: center;
  padding: var(--sp-10) var(--sp-4);
  background: var(--c-gray-50);
}
.tw-auth-card {
  background: var(--c-white);
  border: 1px solid var(--c-border);
  border-radius: var(--r-lg);
  padding: var(--sp-8);
  width: 100%; max-width: 440px;
  box-shadow: var(--shadow-sm);
}
.tw-auth-title {
  font-size: var(--text-2xl); font-weight: 700; color: var(--c-text);
  margin-bottom: var(--sp-2); text-align: center;
}
.tw-auth-sub {
  font-size: var(--text-sm); color: var(--c-gray-500);
  margin-bottom: var(--sp-6); text-align: center;
}
.tw-form-group {
  margin-bottom: 18px;
}
.tw-form-group label {
  display: block; font-size: 13.5px; font-weight: 600;
  color: #334155; margin-bottom: 6px;
}
.tw-input {
  width: 100%; border: 1px solid #cbd5e1; border-radius: 8px;
  padding: 10px 14px; font-size: 14px; color: #1e293b;
  background: var(--c-white); font-family: var(--font); outline: none;
  transition: border-color 0.15s, box-shadow 0.15s;
}
.tw-input:focus {
  border-color: #00b14f; box-shadow: 0 0 0 3px rgba(0, 177, 79, 0.16);
}
.tw-sidebar-card {
  background: var(--c-white);
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  overflow: hidden;
  margin-bottom: 16px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
}
.tw-sidebar-card span {
  font-size: inherit;
}
.tw-sidebar-nav {
  list-style: none; margin: 0; padding: 0;
}
.tw-sidebar-nav li a {
  display: flex; align-items: center; gap: 10px;
  padding: 11px 16px;
  color: #334155 !important;
  font-size: 13.5px !important;
  font-weight: 500 !important;
  font-family: var(--font) !important;
  text-decoration: none !important;
  border-bottom: 1px solid #f1f5f9;
  transition: all 0.15s ease;
  line-height: 1.4 !important;
  white-space: nowrap;
}
.tw-sidebar-nav li a span {
  font-size: 13.5px !important;
  font-weight: inherit !important;
  font-family: inherit !important;
  color: inherit !important;
  white-space: nowrap;
}
.tw-sidebar-nav li:last-child a { border-bottom: none; }
.tw-sidebar-nav li a:hover {
  background: #f0fdf4 !important;
  color: #00b14f !important;
}
.tw-sidebar-nav li a.active {
  background: #ecfdf5 !important;
  color: #00b14f !important;
  font-weight: 600 !important;
  border-left: 3px solid #00b14f;
}
.tw-sidebar-nav li a i {
  font-size: 15px !important;
  width: 18px;
  text-align: center;
  flex-shrink: 0;
}

/* ===================================================
   HORIZONTAL JOB CARD (.tw-job-card-h)
   ================================================= */
.tw-job-card-h {
  display: flex;
  align-items: flex-start;
  gap: 14px;
  padding: 16px;
  border-radius: 14px;
  border: 1px solid #e2e8f0;
  background: #fff;
  position: relative;
  transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
  height: 100%;
}
.tw-job-card-h:hover {
  border-color: var(--c-brand);
  box-shadow: 0 10px 24px -6px rgba(0, 177, 79, 0.14), 0 4px 6px -2px rgba(0,0,0,0.04);
  transform: translateY(-3px);
}
.tw-job-card-h-flat { height: auto; }
.tw-job-logo-h {
  width: 60px; height: 60px; border-radius: 12px;
  object-fit: cover; border: 1px solid #e2e8f0; background: #f8fafc;
  flex-shrink: 0; padding: 2px; transition: transform 0.2s;
}
.tw-job-card-h:hover .tw-job-logo-h { transform: scale(1.05); }
.tw-job-card-h-body { flex: 1; min-width: 0; }
.tw-job-title-h {
  font-size: 15px; font-weight: 700; color: #1e293b;
  line-height: 1.4; margin-bottom: 4px;
  display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
  overflow: hidden; text-decoration: none; transition: color 0.15s;
}
.tw-job-card-h:hover .tw-job-title-h { color: var(--c-brand); }
.tw-job-card-h-action {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  justify-content: space-between;
  flex-shrink: 0;
  min-width: 95px;
  align-self: stretch;
}
.tw-job-card-h-bottom {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 6px;
  margin-top: auto;
}

/* Urgent section styling */
.tw-urgent-section { background: #fff; }

/* Urgent horizontal scroll layout */
.tw-urgent-scroll-wrap { overflow: hidden; }
.tw-urgent-row {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 16px;
}
@media (max-width: 768px) {
  .tw-urgent-row {
    display: flex;
    overflow-x: auto;
    gap: 12px;
    padding-bottom: 8px;
    scroll-snap-type: x mandatory;
    -webkit-overflow-scrolling: touch;
  }
  .tw-urgent-card-wrap {
    min-width: 310px;
    scroll-snap-align: start;
    flex-shrink: 0;
  }
  .tw-urgent-row::-webkit-scrollbar { height: 4px; }
  .tw-urgent-row::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 4px; }
}

@media (max-width: 576px) {
  .tw-job-card-h {
    flex-wrap: wrap;
    gap: 12px;
    padding: 14px;
  }
  .tw-job-card-h-body {
    flex: 1 1 calc(100% - 74px);
  }
  .tw-job-card-h-action {
    flex-direction: row;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    margin-top: 6px;
    padding-top: 8px;
    border-top: 1px dashed #e2e8f0;
    min-width: 0;
  }
  .tw-job-card-h-bottom {
    flex-direction: row;
    align-items: center;
    gap: 10px;
    margin-top: 0;
  }
}

/* ===================================================
   COMPANY LOGOS GRID (.tw-company-grid)
   ================================================= */
.tw-company-grid {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  gap: 14px;
}
@media (max-width: 991px) {
  .tw-company-grid { grid-template-columns: repeat(4, 1fr); }
}
@media (max-width: 576px) {
  .tw-company-grid { grid-template-columns: repeat(3, 1fr); gap: 10px; }
}
.tw-company-logo-item {
  display: flex; align-items: center; justify-content: center;
  padding: 14px 10px;
  border: 1px solid #e2e8f0; border-radius: 14px; background: #fff;
  text-decoration: none; color: inherit;
  transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
  filter: grayscale(50%); opacity: 0.75;
}
.tw-company-logo-item:hover {
  filter: grayscale(0%); opacity: 1;
  border-color: var(--c-brand);
  transform: translateY(-3px);
  box-shadow: 0 8px 20px -4px rgba(0, 177, 79, 0.14);
}
.tw-company-logo-inner { text-align: center; }
.tw-company-logo-inner img {
  max-height: 42px; max-width: 100%; width: 42px; height: 42px;
  object-fit: cover; border-radius: 8px; margin-bottom: 6px;
  display: block; margin-left: auto; margin-right: auto;
}
.tw-company-logo-label {
  font-size: 11px; font-weight: 600; color: #374151;
  line-height: 1.3; margin-bottom: 2px;
  overflow: hidden; white-space: nowrap; text-overflow: ellipsis;
  max-width: 100px;
}
.tw-company-logo-count {
  font-size: 10px; color: #6b7280;
}

/* ===================================================
   VISUAL APPLICATION PIPELINE STEPPER (.tw-pipeline-stepper)
   ================================================= */
.tw-pipeline-stepper {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  position: relative;
  min-width: 300px;
  max-width: 440px;
  padding: 4px 0;
}
.tw-pipeline-stepper::before {
  content: '';
  position: absolute;
  top: 14px;
  left: 20px;
  right: 20px;
  height: 2px;
  background: #e2e8f0;
  z-index: 1;
}
.tw-pipeline-step {
  position: relative;
  z-index: 2;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  flex: 1;
}
.tw-pipeline-dot {
  width: 24px;
  height: 24px;
  border-radius: 50%;
  background: #fff;
  border: 2px solid #cbd5e1;
  color: #94a3b8;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 11px;
  font-weight: 700;
  transition: all 0.25s ease;
  box-shadow: 0 0 0 3px #fff;
}
.tw-pipeline-step.is-active .tw-pipeline-dot {
  border-color: #00b14f;
  background: #00b14f;
  color: #fff;
}
.tw-pipeline-step.is-interview .tw-pipeline-dot {
  border-color: #0284c7;
  background: #0284c7;
  color: #fff;
  animation: tw-pulse-sky 2s infinite;
}
.tw-pipeline-step.is-passed .tw-pipeline-dot {
  border-color: #16a34a;
  background: #16a34a;
  color: #fff;
}
.tw-pipeline-step.is-failed .tw-pipeline-dot {
  border-color: #ef4444;
  background: #ef4444;
  color: #fff;
}
.tw-pipeline-title {
  font-size: 11px;
  font-weight: 600;
  color: #64748b;
  margin-top: 6px;
  line-height: 1.2;
  white-space: nowrap;
}
.tw-pipeline-step.is-active .tw-pipeline-title {
  color: #0f172a;
}
.tw-pipeline-sub {
  font-size: 10px;
  color: #94a3b8;
  margin-top: 2px;
  white-space: nowrap;
}
@keyframes tw-pulse-sky {
  0% { box-shadow: 0 0 0 0 rgba(2, 132, 199, 0.5), 0 0 0 3px #fff; }
  70% { box-shadow: 0 0 0 8px rgba(2, 132, 199, 0), 0 0 0 3px #fff; }
  100% { box-shadow: 0 0 0 0 rgba(2, 132, 199, 0), 0 0 0 3px #fff; }
}

/* Company Cards & Helpers */
.hover-card {
  transition: transform 0.22s ease, box-shadow 0.22s ease;
}
.hover-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 25px -4px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.04) !important;
}
.hover-bg:hover {
  background-color: #f8fafc !important;
}
.hover-brand:hover {
  color: #00b14f !important;
}

/* Projector-Ready High Contrast (Light Mode only) */
html:not([data-theme="dark"]) .text-muted {
  color: #334155 !important;
}
html:not([data-theme="dark"]) .text-secondary {
  color: #1e293b !important;
}
html:not([data-theme="dark"]) .card,
html:not([data-theme="dark"]) .tw-card,
html:not([data-theme="dark"]) .tw-job-card,
html:not([data-theme="dark"]) .tw-company-card {
  border-color: #cbd5e1 !important;
  box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
}
html:not([data-theme="dark"]) .border,
html:not([data-theme="dark"]) .border-top,
html:not([data-theme="dark"]) .border-bottom {
  border-color: #cbd5e1 !important;
}
html:not([data-theme="dark"]) .form-control,
html:not([data-theme="dark"]) .form-select,
html:not([data-theme="dark"]) .tw-input {
  border-color: #94a3b8 !important;
  color: #0f172a !important;
}
html:not([data-theme="dark"]) .badge {
  font-weight: 600;
}
html:not([data-theme="dark"]) .table th {
  color: #0f172a !important;
  font-weight: 700;
  border-color: #cbd5e1 !important;
}
html:not([data-theme="dark"]) .table td {
  color: #0f172a;
  border-color: #cbd5e1 !important;
}
</style>
