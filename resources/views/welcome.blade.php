<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5" />
<meta name="description" content="Layanan Konseling Mahasiswa UBBG - Aman, Rahasia, dan Profesional.">
<title>SIBILING UBBG | Layanan Konseling Mahasiswa</title>
{{-- === FAVICON === --}}
<link rel="icon" href="{{ asset('images/logo-ubbg.png') }}" type="image/png">
<link rel="shortcut icon" href="{{ asset('images/logo-ubbg.png') }}" type="image/png">
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|jetbrains-mono:400,500&display=swap" rel="stylesheet" />
<style>
:root {

--primary-green: #2E8B57;
--primary-green-dark: #23865F;
--primary-green-light: #66cdaa;
--primary-green-glow: rgba(46, 139, 87, 0.3);

--bg-base: #ffffff;
--text-dark: #1A1A1A;
--text-medium: #4A4A4A;
--text-light: #666666;
--card-bg: rgba(255, 255, 255, 0.85);
--radius-md: 1.5rem;
--transition-fast: 0.2s ease;
--transition-medium: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
--transition-slow: 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}
*, *::before, *::after { box-sizing: border-box; }
html { scroll-behavior: smooth; overflow-y: scroll; }
body {
font-family: 'Inter', sans-serif;
background: var(--bg-base);
color: var(--text-dark);
margin: 0;
padding: 0;
line-height: 1.6;
overflow-x: hidden;
scrollbar-width: none;
-ms-overflow-style: none;
position: relative;
}
body::-webkit-scrollbar { display: none; }


#bg-canvas {
position: fixed;
top: 0;
left: 0;
width: 100%;
height: 100%;
z-index: 0;
pointer-events: none;
}


section, .navbar, .floating-admin-btn, .mobile-nav-overlay {
position: relative;
z-index: 10;
}


section {
padding: 80px clamp(1rem, 4vw, 2rem);
max-width: 1300px;
margin: 0 auto;
opacity: 0;
transform: translateY(20px);
transition: opacity 0.8s ease, transform 0.8s ease;
}


.preloader {
position: fixed; top: 0; left: 0; width: 100%; height: 100%;
background: #ffffff; z-index: 99999; display: flex;
align-items: center; justify-content: center;
transition: opacity 0.5s ease-out, visibility 0.5s ease-out;
}
.preloader.hidden { opacity: 0; visibility: hidden; pointer-events: none; }
.preloader-logo {
width: 80px; height: 80px;
animation: pulseLogo 2s infinite, rotateGlow 6s linear infinite;
filter: drop-shadow(0 0 15px var(--primary-green-glow));
}
@keyframes pulseLogo {
0%, 100% { transform: scale(1); opacity: 1; }
50% { transform: scale(1.1); opacity: 0.8; }
}
@keyframes rotateGlow {
0% { filter: drop-shadow(0 0 10px var(--primary-green-glow)); }
50% { filter: drop-shadow(0 0 25px var(--primary-green-glow)); }
100% { filter: drop-shadow(0 0 10px var(--primary-green-glow)); }
}


.scroll-progress-container {
position: fixed; top: 0; left: 0; width: 100%; height: 4px;
background: transparent; z-index: 10000;
}
.scroll-progress-bar {
height: 100%;
background: linear-gradient(90deg, var(--primary-green), var(--primary-green-light));
width: 0%;
transition: width 0.1s ease-out;
will-change: width;
}


.navbar {
position: fixed; top: 0; left: 0; right: 0; height: 70px;
display: flex; align-items: center; justify-content: center;
padding: 0 clamp(1rem, 4vw, 3rem);
background: rgba(255, 255, 255, 0.85);
backdrop-filter: blur(15px);
-webkit-backdrop-filter: blur(15px);
z-index: 1000;
border-bottom: 1px solid rgba(255,255,255,0.3);
box-shadow: 0 2px 8px rgba(0,0,0,0.05);
transition: all var(--transition-medium);
}
.navbar.scrolled {
height: 60px;
box-shadow: 0 4px 20px rgba(0,0,0,0.08);
background: rgba(255, 255, 255, 0.95);
}
.nav-logo-container {
position: absolute; left: clamp(1rem, 4vw, 3rem);
display: flex; align-items: center; gap: 0.75rem;
text-decoration: none;
transition: transform 0.3s ease;
}
.nav-logo-container:hover { transform: translateY(-2px); }
.nav-logo-img {
height: 35px;
width: auto;
transition: transform 0.5s ease;
}
.nav-logo-container:hover .nav-logo-img {
transform: rotate(10deg) scale(1.1);
}
.nav-logo-text {
font-weight: 800;
font-size: 1.2rem;
color: var(--primary-green-dark);
background: linear-gradient(135deg, var(--primary-green-dark), var(--primary-green));
-webkit-background-clip: text;
-webkit-text-fill-color: transparent;
}

.nav-links {
display: flex;
gap: clamp(1rem, 3vw, 2.5rem);
list-style: none;
padding: 0;
margin: 0;
}
.nav-item a {
text-decoration: none;
color: var(--text-medium);
font-weight: 600;
font-size: 0.95rem;
padding: 0.5rem 0;
position: relative;
transition: color var(--transition-fast);
}
.nav-item a::after {
content: '';
position: absolute;
bottom: -2px;
left: 0;
width: 0;
height: 2px;
background: var(--primary-green);
border-radius: 2px;
transition: width 0.3s ease;
}
.nav-item a:hover {
color: var(--primary-green);
}
.nav-item a:hover::after {
width: 100%;
}
.nav-item a.active {
color: var(--primary-green);
}


.mobile-menu-btn {
display: none;
background: none;
border: none;
cursor: pointer;
padding: 0.5rem;
z-index: 1002;
color: var(--text-dark);
}
.mobile-nav-overlay {
position: fixed;
top: 0;
left: 0;
width: 100%;
height: 100vh;
background: rgba(255, 255, 255, 0.98);
backdrop-filter: blur(20px);
display: flex;
flex-direction: column;
align-items: center;
justify-content: center;
opacity: 0;
visibility: hidden;
transform: translateY(-20px);
transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
z-index: 1001;
}
.mobile-nav-overlay.active {
opacity: 1;
visibility: visible;
transform: translateY(0);
}
.mobile-nav-list {
list-style: none;
padding: 0;
margin: 0;
text-align: center;
display: flex;
flex-direction: column;
gap: 2rem;
}
.mobile-nav-link {
font-size: 1.5rem;
font-weight: 700;
color: var(--text-dark);
text-decoration: none;
}
.mobile-nav-link:hover {
color: var(--primary-green);
}


#home {
min-height: 100vh;
display: flex;
flex-direction: column;
justify-content: center;
padding: 80px 1.5rem 60px;
position: relative;
}
.hero-wrapper {
display: grid;
grid-template-columns: 1fr;
gap: 4rem;
align-items: center;
max-width: 1400px;
margin: 0 auto;
width: 100%;
}
.hero-content {
text-align: center;
position: relative;
z-index: 2;
}
.hero-title {
font-size: clamp(2rem, 5vw, 3.5rem);
font-weight: 800;
line-height: 1.1;
margin: 0;
background: linear-gradient(135deg, var(--text-dark) 0%, var(--primary-green-dark) 50%, var(--primary-green) 100%);
-webkit-background-clip: text;
-webkit-text-fill-color: transparent;
position: relative;
z-index: 2;
animation: fadeInUp 0.8s ease-out, glowText 4s ease-in-out infinite alternate;
}
@keyframes glowText {
0% { text-shadow: 0 0 10px rgba(46, 139, 87, 0.2); }
100% { text-shadow: 0 0 25px rgba(46, 139, 87, 0.4); }
}
.hero-subtitle {
font-size: clamp(1rem, 2.5vw, 1.25rem);
font-weight: 600;
color: var(--primary-green);
margin-bottom: 1.5rem;
display: inline-block;
padding: 0.5rem 1.5rem;
background: rgba(255, 255, 255, 0.6);
backdrop-filter: blur(5px);
border-radius: 50px;
border: 1px solid rgba(255,255,255,0.8);
box-shadow: 0 4px 15px rgba(0,0,0,0.05);
animation: floatSubtitle 3s ease-in-out infinite;
}
@keyframes floatSubtitle {
0%, 100% { transform: translateY(0); }
50% { transform: translateY(-8px); }
}
.typing-text::after {
content: '|';
animation: blink 1s infinite;
margin-left: 2px;
}
@keyframes blink {
0%, 100% { opacity: 1; }
50% { opacity: 0; }
}
.hero-desc {
font-size: clamp(0.95rem, 1.5vw, 1.1rem);
color: var(--text-medium);
max-width: 600px;
margin: 0 auto 2.5rem;
line-height: 1.7;
}
.btn-hero {
display: inline-flex;
align-items: center;
justify-content: center;
gap: 0.75rem;
background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-green-dark) 100%);
color: white;
text-decoration: none;
font-weight: 600;
font-size: clamp(0.95rem, 1.5vw, 1.05rem);
padding: 1rem 2.5rem;
border-radius: 50px;
box-shadow: 0 8px 24px rgba(0,0,0,0.08);
transition: all var(--transition-medium);
position: relative;
overflow: hidden;
border: none;
cursor: pointer;
z-index: 10;
}
.btn-hero::before {
content: '';
position: absolute;
top: 0;
left: -100%;
width: 100%;
height: 100%;
background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
transition: left 0.7s ease;
}
.btn-hero:hover {
transform: translateY(-3px) scale(1.02);
box-shadow: 0 12px 30px rgba(46, 139, 87, 0.3);
}
.btn-hero:hover::before {
left: 100%;
}
.hero-image-wrapper {
position: relative;
z-index: 2;
will-change: transform;
}
.hero-img {
width: 100%;
max-width: 500px;
height: auto;
display: block;
margin: 0 auto;
filter: drop-shadow(0 20px 30px rgba(46,139,87,0.15));
transition: transform 0.3s ease, filter 0.3s ease;
}
.hero-img:hover {
transform: scale(1.03);
filter: drop-shadow(0 25px 40px rgba(46,139,87,0.25));
}

.section-header {
text-align: center;
margin-bottom: 4rem;
}
.section-title {
font-size: clamp(1.8rem, 4vw, 2.5rem);
font-weight: 800;
margin-bottom: 1rem;
color: var(--text-dark);
}
.section-desc {
color: var(--text-medium);
font-size: clamp(1rem, 1.5vw, 1.1rem);
max-width: 700px;
margin: 0 auto;
}


.docs-grid {
display: grid;
grid-template-columns: repeat(auto-fill, minmax(min(100%, 350px), 1fr));
gap: 2rem;
position: relative;
z-index: 2;
}
.doc-card {
background: rgba(255, 255, 255, 0.8);
backdrop-filter: blur(12px);
border-radius: var(--radius-md);
padding: 2rem;
box-shadow: 0 6px 20px rgba(0,0,0,0.06);
border: 1px solid rgba(255, 255, 255, 0.7);
display: flex;
flex-direction: column;
position: relative;
overflow: hidden;
height: 100%;
transition: all var(--transition-medium);
transform-style: preserve-3d;
}
.doc-card:hover {
transform: translateY(-8px) scale(1.02);
box-shadow: 0 15px 35px rgba(46,139,87,0.15);
background: rgba(255, 255, 255, 0.95);
border-color: rgba(46,139,87,0.3);
}
.doc-category {
position: absolute;
top: 1.5rem;
right: 1.5rem;
font-size: 0.75rem;
font-weight: 700;
text-transform: uppercase;
padding: 0.25rem 0.75rem;
border-radius: 20px;
background: rgba(46, 139, 87, 0.15);
color: var(--primary-green);
}
.doc-icon {
width: 3.5rem;
height: 3.5rem;
background: rgba(46, 139, 87, 0.1);
border-radius: 1rem;
display: flex;
align-items: center;
justify-content: center;
margin-bottom: 1.5rem;
color: var(--primary-green);
transition: all var(--transition-medium);
}
.doc-card:hover .doc-icon {
transform: scale(1.2) rotate(8deg);
background: rgba(46, 139, 87, 0.25);
}
.doc-title {
font-size: 1.25rem;
font-weight: 700;
margin-bottom: 0.5rem;
color: var(--text-dark);
}
.doc-meta {
font-size: 0.85rem;
color: var(--primary-green);
font-family: 'JetBrains Mono', monospace;
margin-bottom: 1rem;
display: block;
}
.doc-desc {
color: var(--text-medium);
font-size: 0.95rem;
margin-bottom: 2rem;
flex-grow: 1;
line-height: 1.6;
}
.btn-download {
display: inline-flex;
align-items: center;
justify-content: center;
gap: 0.5rem;
width: 100%;
padding: 0.875rem;
border-radius: 12px;
background: white;
border: 2px solid var(--primary-green);
color: var(--primary-green);
font-weight: 600;
text-decoration: none;
transition: all var(--transition-medium);
margin-top: auto;
}
.btn-download:hover {
background: var(--primary-green);
color: white;
transform: translateY(-2px);
box-shadow: 0 6px 15px var(--primary-green-glow);
}


#tentang { padding-top: 100px; }
.about-label {
display: inline-block;
background-color: rgba(46, 139, 87, 0.15);
color: var(--primary-green);
padding: 0.5rem 1.5rem;
border-radius: 50px;
font-weight: 700;
font-size: 0.85rem;
text-transform: uppercase;
letter-spacing: 1px;
margin-bottom: 1.5rem;
}
.about-header {
text-align: center;
max-width: 800px;
margin: 0 auto 5rem;
}
.visi-quote {
padding: 2.5rem;
margin-top: 2rem;
text-align: center;
position: relative;
overflow: hidden;
background: rgba(255, 255, 255, 0.8);
backdrop-filter: blur(15px);
border-radius: var(--radius-md);
border: 1px solid rgba(255, 255, 255, 0.6);
box-shadow: 0 10px 30px rgba(0,0,0,0.05);
margin-bottom: 3rem;
}
.visi-quote::before {
content: '"';
position: absolute;
top: 0;
left: 20px;
font-size: 6rem;
color: rgba(46, 139, 87, 0.1);
font-family: serif;
line-height: 1;
z-index: 0;
}
.visi-quote p {
font-size: clamp(1.1rem, 1.8vw, 1.3rem);
font-weight: 600;
font-style: italic;
color: var(--primary-green-dark);
position: relative;
z-index: 1;
line-height: 1.6;
}
.features-grid {
display: grid;
grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
gap: 2rem;
margin-top: 3rem;
width: 100%;
}
.feature-card {
background: rgba(255, 255, 255, 0.7);
backdrop-filter: blur(10px);
border: 1px solid rgba(255, 255, 255, 0.5);
border-radius: 20px;
padding: 1.5rem;
text-align: center;
transition: all var(--transition-medium);
display: flex;
flex-direction: column;
align-items: center;
gap: 1rem;
}
.feature-card:hover {
background: rgba(255, 255, 255, 0.95);
transform: translateY(-6px) scale(1.03);
box-shadow: 0 12px 25px rgba(46, 139, 87, 0.2);
border-color: var(--primary-green-light);
}
.feature-icon {
width: 50px;
height: 50px;
background: rgba(46, 139, 87, 0.1);
border-radius: 12px;
display: flex;
align-items: center;
justify-content: center;
color: var(--primary-green);
font-size: 1.5rem;
transition: all var(--transition-medium);
}
.feature-card:hover .feature-icon {
background: var(--primary-green);
color: white;
transform: rotate(12deg) scale(1.2);
}
.feature-title {
font-weight: 700;
color: var(--text-dark);
font-size: 1rem;
margin: 0;
}
.feature-desc {
font-size: 0.85rem;
color: var(--text-medium);
margin: 0;
line-height: 1.4;
}
.team-header {
text-align: center;
margin-bottom: 4rem;
margin-top: 6rem;
}
.team-grid {
display: grid;
grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
gap: 2rem;
margin-top: 3rem;
}
.team-card {
background: rgba(255, 255, 255, 0.85);
backdrop-filter: blur(12px);
border-radius: 24px;
overflow: hidden;
position: relative;
border: 1px solid rgba(255, 255, 255, 0.6);
box-shadow: 0 4px 15px rgba(0,0,0,0.04);
transition: all var(--transition-medium);
display: flex;
flex-direction: column;
align-items: center;
padding: 2rem 1.5rem;
text-align: center;
height: 100%;
}
.team-card:hover {
box-shadow: 0 20px 40px rgba(46, 139, 87, 0.2);
border-color: rgba(46, 139, 87, 0.5);
background: rgba(255, 255, 255, 0.98);
transform: translateY(-6px) scale(1.02);
}
.photo-wrapper {
width: 100px;
height: 100px;
margin-bottom: 1.25rem;
position: relative;
border-radius: 50%;
padding: 4px;
z-index: 10;
background: linear-gradient(135deg, rgba(46, 139, 87, 0.3), rgba(255,255,255,0.9));
}
.photo-ring {
position: absolute;
inset: -6px;
border-radius: 50%;
border: 2px solid var(--primary-green);
opacity: 0.4;
transition: all 0.5s ease;
animation: rotateRing 15s linear infinite;
}
.team-card:hover .photo-ring {
opacity: 1;
inset: -8px;
border-color: var(--primary-green-dark);
box-shadow: 0 0 20px var(--primary-green-glow);
}
@keyframes rotateRing {
from { transform: rotate(0deg); }
to { transform: rotate(360deg); }
}
.team-photo {
width: 100%;
height: 100%;
object-fit: cover;
border-radius: 50%;
border: 3px solid white;
box-shadow: 0 4px 15px rgba(0,0,0,0.15);
background-color: #eee;
transition: transform 0.5s ease;
}
.team-card:hover .team-photo {
transform: scale(1.1) rotate(3deg);
}
.card-body {
padding: 0;
width: 100%;
flex-grow: 1;
display: flex;
flex-direction: column;
align-items: center;
}
.team-name {
font-size: 1.1rem;
font-weight: 800;
color: var(--text-dark);
margin-bottom: 0.25rem;
}
.team-role {
font-family: 'JetBrains Mono', monospace;
font-size: 0.7rem;
font-weight: 600;
color: var(--primary-green);
text-transform: uppercase;
letter-spacing: 1px;
margin-bottom: 1rem;
padding: 0.25rem 0.75rem;
background: rgba(46, 139, 87, 0.1);
border-radius: 8px;
display: inline-block;
}
.team-bio {
font-size: 0.85rem;
color: var(--text-medium);
line-height: 1.5;
margin-bottom: 1.25rem;
flex-grow: 1;
}
.github-btn {
display: inline-flex;
align-items: center;
justify-content: center;
gap: 6px;
background-color: var(--text-dark);
color: #ffffff;
padding: 0.5rem 1.2rem;
border-radius: 50px;
font-weight: 600;
font-size: 0.8rem;
text-decoration: none;
transition: all var(--transition-medium);
margin-top: auto;
border: 1px solid transparent;
}
.github-btn:hover {
background-color: transparent;
color: var(--primary-green);
border-color: var(--primary-green);
box-shadow: 0 6px 15px var(--primary-green-glow);
transform: translateY(-2px);
}
.github-btn svg {
fill: currentColor;
width: 16px;
height: 16px;
}


.jam-terbang-section {
margin-top: 5rem;
text-align: center;
position: relative;
z-index: 2;
}
.jam-terbang-logo {
max-width: 180px;
height: auto;
filter: drop-shadow(0 0 20px var(--primary-green-glow));
animation: glowBreathe 4s ease-in-out infinite;
transition: transform 0.3s ease;
}
.jam-terbang-logo:hover {
transform: scale(1.15);
filter: drop-shadow(0 0 35px rgba(46, 139, 87, 0.6));
}
.jam-title {
display: block;
font-family: 'JetBrains Mono', monospace;
font-size: 0.8rem;
color: var(--primary-green);
letter-spacing: 4px;
margin-top: 1rem;
opacity: 0.8;
}
@keyframes glowBreathe {
0%, 100% { transform: translateY(0); filter: drop-shadow(0 0 15px var(--primary-green-glow)); }
50% { transform: translateY(-10px); filter: drop-shadow(0 0 30px var(--primary-green-glow)); }
}


.floating-admin-btn {
position: fixed;
bottom: 25px;
right: 25px;
z-index: 9999;
background: linear-gradient(135deg, var(--primary-green), var(--primary-green-dark));
color: white;
padding: 12px 24px;
border-radius: 50px;
box-shadow: 0 8px 25px rgba(46, 139, 87, 0.4);
display: flex;
align-items: center;
gap: 12px;
text-decoration: none;
font-weight: 600;
font-size: 0.95rem;
transition: all var(--transition-slow);
backdrop-filter: blur(5px);
border: 1px solid rgba(255, 255, 255, 0.2);
overflow: hidden;
width: auto;
}
.floating-admin-btn span {
display: inline-block;
white-space: nowrap;
margin-left: 10px;
max-width: 200px;
opacity: 1;
transition: max-width 0.5s ease, opacity 0.3s ease, margin 0.3s ease;
}
.floating-admin-btn svg {
width: 24px;
height: 24px;
flex-shrink: 0;
}
.floating-admin-btn.closed {
padding: 12px;
width: 48px;
height: 48px;
border-radius: 50%;
justify-content: center;
gap: 0;
}
.floating-admin-btn.closed span {
max-width: 0;
opacity: 0;
margin-left: 0;
}
.floating-admin-btn:hover {
transform: translateY(-6px) scale(1.1);
box-shadow: 0 15px 40px rgba(46, 139, 87, 0.6);
background: linear-gradient(135deg, var(--primary-green-light), var(--primary-green));
}

@keyframes fadeInUp {
from {
opacity: 0;
transform: translateY(30px);
}
to {
opacity: 1;
transform: translateY(0);
}
}


@media (min-width: 1024px) {
.hero-wrapper { grid-template-columns: 1fr 1fr; text-align: left; gap: 5rem; }
.hero-content { text-align: left; }
.hero-desc { margin: 0 0 2.5rem 0; }
.hero-image-wrapper { order: 2; }
.hero-img { max-width: 650px; width: 110%; margin-left: -30px; }
}
@media (max-width: 768px) {
.navbar { height: 70px; padding: 0 1.5rem; justify-content: space-between; }
.nav-links { display: none; }
.mobile-menu-btn { display: block; }
.nav-logo-container { position: static; }
.nav-logo-text { display: none; }
#home { padding-top: 90px; min-height: auto; }
.hero-wrapper { grid-template-columns: 1fr; gap: 1.5rem; text-align: center; display: flex; flex-direction: column; }
.hero-content { text-align: center; }
.hero-title { font-size: 2.5rem; line-height: 1.2; }
.hero-desc { font-size: 1rem; max-width: 100%; padding: 0 10px; }
.hero-img { max-width: 100%; transform: scale(1.1); margin-top: 1rem; }
.docs-grid, .team-grid { grid-template-columns: 1fr !important; gap: 2rem !important; }
.btn-hero { width: 100%; max-width: 300px; }
.floating-admin-btn { bottom: 20px; right: 20px; }
.floating-admin-btn.closed { width: 42px; height: 42px; padding: 10px; }
.floating-admin-btn svg { width: 20px; height: 20px; }
}
</style>
</head>
<body>

<canvas id="bg-canvas"></canvas>

<div class="preloader">
<img src="{{ asset('images/logo-ubbg.png') }}" alt="Loading" class="preloader-logo">
</div>
<div class="scroll-progress-container">
<div class="scroll-progress-bar" id="progressBar"></div>
</div>
<nav class="navbar" id="navbar">
<a href="#home" class="nav-logo-container">
<img src="{{ asset('images/logo-ubbg.png') }}" alt="Logo UBBG" class="nav-logo-img">
<span class="nav-logo-text">SiBiling</span>
</a>
<ul class="nav-links">
<li class="nav-item"><a href="#home">Beranda</a></li>
<li class="nav-item"><a href="#landasan">Landasan Hukum</a></li>
<li class="nav-item"><a href="#tentang">Tentang Kami</a></li>
</ul>
<button class="mobile-menu-btn" onclick="toggleMenu()" aria-label="Menu">
<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
<circle cx="12" cy="12" r="1"></circle>
<circle cx="19" cy="12" r="1"></circle>
<circle cx="5" cy="12" r="1"></circle>
</svg>
</button>
</nav>
<div class="mobile-nav-overlay">
<button class="mobile-menu-btn" style="position: absolute; top: 1.5rem; right: 1.5rem;" onclick="toggleMenu()">
<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
<line x1="18" y1="6" x2="6" y2="18"></line>
<line x1="6" y1="6" x2="18" y2="18"></line>
</svg>
</button>
<ul class="mobile-nav-list">
<li><a href="#home" class="mobile-nav-link" onclick="toggleMenu()">Beranda</a></li>
<li><a href="#landasan" class="mobile-nav-link" onclick="toggleMenu()">Landasan Hukum</a></li>
<li><a href="#tentang" class="mobile-nav-link" onclick="toggleMenu()">Tentang Kami</a></li>
<li><a href="{{ route('login') }}" class="mobile-nav-link" style="color: var(--primary-green);" onclick="toggleMenu()">Masuk / Konseling</a></li>
</ul>
</div>
<section id="home">
<div class="hero-wrapper">
<div class="hero-content">
<div class="hero-title-wrapper">
<h1 class="hero-title">Selamat Datang di SIBILING UBBG</h1>
</div>
<p class="hero-subtitle">
Layanan <span class="typing-text" id="typingText"></span>
</p>
<p class="hero-desc">
Kami hadir untuk mendampingi mahasiswa menghadapi berbagai tantangan akademik, pribadi, dan karier.
Dapatkan ruang curhat yang aman, nyaman, dan penuh empati bersama konselor profesional kami.
</p>
<a href="{{ route('login') }}" class="btn-hero">
Mari Konseling
<svg style="width:1.2rem;height:1.2rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
</svg>
</a>
</div>
<div class="hero-image-wrapper" id="heroImage">
<img src="{{ asset('images/konseling.png') }}?v={{ time() }}" alt="Ilustrasi Konseling" class="hero-img" loading="lazy">
</div>
</div>
</section>
<section id="landasan">
<div class="section-header">
<h2 class="section-title">Landasan Hukum & SOP</h2>
<p class="section-desc">Transparansi dan standar operasional resmi Unit Layanan Bimbingan Konseling Universitas Bina Bangsa Getsempena.</p>
</div>
<div class="docs-grid">
@if(isset($dokumen) && count($dokumen) > 0)
@foreach($dokumen as $dok)
<div class="doc-card">
<span class="doc-category">{{ $dok['kategori'] }}</span>
<div class="doc-icon">
<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
<polyline points="14 2 14 8 20 8"></polyline>
<line x1="16" y1="13" x2="8" y2="13"></line>
<line x1="16" y1="17" x2="8" y2="17"></line>
<polyline points="10 9 9 9 8 9"></polyline>
</svg>
</div>
<h3 class="doc-title">{{ $dok['judul'] }}</h3>
<span class="doc-meta">{{ $dok['nomor'] }} • {{ $dok['tahun'] }}</span>
<p class="doc-desc">{{ $dok['deskripsi'] }}</p>
<a href="{{ asset('assets/docs/' . $dok['file']) }}" target="_blank" class="btn-download">
<span>Buka Dokumen</span>
<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
<polyline points="15 3 21 3 21 9"></polyline>
<line x1="10" y1="14" x2="21" y2="3"></line>
</svg>
</a>
</div>
@endforeach
@endif
</div>
</section>
<section id="tentang">
<div class="about-header">
<span class="about-label">Tentang Aplikasi</span>
<h2 class="section-title" style="margin-bottom: 1rem;">{{ $aboutWeb['judul'] ?? 'Tentang Kami' }}</h2>
<p class="section-desc">{{ $aboutWeb['deskripsi'] ?? '' }}</p>
<div class="visi-quote">
<p>"{{ $aboutWeb['visi'] ?? '' }}"</p>
</div>
<div class="features-grid">
<div class="feature-card">
<div class="feature-icon">
<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
</div>
<h3 class="feature-title">Privasi Terjamin</h3>
<p class="feature-desc">Cerita Anda aman bersama kami. Kerahasiaan data adalah prioritas utama UBBG.</p>
</div>
<div class="feature-card">
<div class="feature-icon">
<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
</div>
<h3 class="feature-title">Konselor Ahli</h3>
<p class="feature-desc">Didampingi oleh dosen dan konselor berpengalaman yang siap mendengarkan.</p>
</div>
<div class="feature-card">
<div class="feature-icon">
<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
</div>
<h3 class="feature-title">Respon Cepat</h3>
<p class="feature-desc">Sistem pengajuan yang terintegrasi memungkinkan penanganan yang lebih efisien.</p>
</div>
</div>
</div>
<div class="team-header">
<span class="about-label">Tim Kami</span>
<h2 class="section-title">Meet the Developers</h2>
</div>
<div class="team-grid">
@if(isset($tim) && count($tim) > 0)
@foreach($tim as $member)
<div class="team-card">
<div class="photo-wrapper">
<div class="photo-ring"></div>
<img src="{{ asset($member['foto']) }}?v={{ time() }}" alt="{{ $member['nama'] }}" class="team-photo" loading="lazy">
</div>
<div class="card-body">
<h3 class="team-name">{{ $member['nama'] }}</h3>
<span class="team-role">{{ $member['role'] }}</span>
<p class="team-bio">{{ $member['bio'] }}</p>
@if(!empty($member['github']))
<a href="{{ $member['github'] }}" target="_blank" class="github-btn">
<svg viewBox="0 0 24 24">
<path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
</svg>
GitHub
</a>
@endif
</div>
</div>
@endforeach
@endif
</div>
<div class="jam-terbang-section">
<img src="{{ asset('images/jamterbang.png') }}?v={{ time() }}" alt="Jam Terbang Team" class="jam-terbang-logo">
<span class="jam-title">JAM TERBANG TEAM</span>
</div>
</section>
<a href="https://lapor.bbg.ac.id" class="floating-admin-btn" target="_blank">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
</svg>
<span>Layanan Pengaduan</span>
</a>

<script>

document.addEventListener('DOMContentLoaded', function () {
const canvas = document.getElementById('bg-canvas');
const ctx = canvas.getContext('2d');

function resizeCanvas() {
canvas.width = window.innerWidth;
canvas.height = window.innerHeight;
}
window.addEventListener('resize', resizeCanvas);
resizeCanvas();


function drawGradientBackground() {
const gradient = ctx.createLinearGradient(0, 0, canvas.width, canvas.height);
gradient.addColorStop(0, 'rgba(240, 255, 250, 0.6)');
gradient.addColorStop(0.5, 'rgba(230, 250, 240, 0.4)');
gradient.addColorStop(1, 'rgba(220, 245, 235, 0.3)');
ctx.fillStyle = gradient;
ctx.fillRect(0, 0, canvas.width, canvas.height);
}


const particles = [];
const particleCount = window.innerWidth < 768 ? 25 : 50;
const mouse = { x: null, y: null, radius: 120 };

class Particle {
constructor() {
this.x = Math.random() * canvas.width;
this.y = Math.random() * canvas.height;
this.size = Math.random() * 2 + 1;
this.speedX = (Math.random() - 0.5) * 0.5;
this.speedY = (Math.random() - 0.5) * 0.5;
this.color = `rgba(46, 139, 87, ${Math.random() * 0.2 + 0.1})`;
this.originalX = this.x;
this.originalY = this.y;
this.oscillation = Math.random() * Math.PI * 2;
}

update() {

this.x += this.speedX;
this.y += this.speedY;
this.oscillation += 0.02;
this.x += Math.sin(this.oscillation) * 0.3;
this.y += Math.cos(this.oscillation * 0.7) * 0.3;


if (this.x > canvas.width || this.x < 0) this.speedX *= -1;
if (this.y > canvas.height || this.y < 0) this.speedY *= -1;


if (mouse.x !== null && mouse.y !== null) {
const dx = mouse.x - this.x;
const dy = mouse.y - this.y;
const distance = Math.sqrt(dx * dx + dy * dy);
if (distance < mouse.radius) {
const force = (mouse.radius - distance) / mouse.radius;
const angle = Math.atan2(dy, dx);
this.x -= Math.cos(angle) * force * 3;
this.y -= Math.sin(angle) * force * 3;
}
}
}

draw() {
ctx.fillStyle = this.color;
ctx.beginPath();
ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
ctx.fill();
}
}


for (let i = 0; i < particleCount; i++) {
particles.push(new Particle());
}


function animate() {
drawGradientBackground();


for (let i = 0; i < particles.length; i++) {
particles[i].update();
particles[i].draw();

for (let j = i; j < particles.length; j++) {
const dx = particles[i].x - particles[j].x;
const dy = particles[i].y - particles[j].y;
const distance = Math.sqrt(dx * dx + dy * dy);

if (distance < 100) {
ctx.strokeStyle = `rgba(46, 139, 87, ${0.15 - distance / 1000})`;
ctx.lineWidth = 0.8;
ctx.beginPath();
ctx.moveTo(particles[i].x, particles[i].y);
ctx.lineTo(particles[j].x, particles[j].y);
ctx.stroke();
}
}
}

requestAnimationFrame(animate);
}
animate();


canvas.addEventListener('mousemove', (e) => {
mouse.x = e.clientX;
mouse.y = e.clientY;
});
canvas.addEventListener('mouseleave', () => {
mouse.x = null;
mouse.y = null;
});


const preloader = document.querySelector('.preloader');
window.addEventListener('load', () => {
setTimeout(() => preloader.classList.add('hidden'), 500);
});


const floatBtn = document.querySelector('.floating-admin-btn');
if (floatBtn) {
setTimeout(() => floatBtn.classList.add('closed'), 3000);
floatBtn.addEventListener('mouseenter', () => floatBtn.classList.remove('closed'));
floatBtn.addEventListener('mouseleave', () => floatBtn.classList.add('closed'));
}


const typingText = document.getElementById('typingText');
if (typingText) {
const words = ["Konseling", "Aman", "Rahasia", "Nyaman", "Terpercaya"];
let wordIndex = 0, charIndex = 0, isDeleting = false;
function type() {
const currentWord = words[wordIndex];
if (isDeleting) {
typingText.textContent = currentWord.substring(0, charIndex - 1);
charIndex--;
} else {
typingText.textContent = currentWord.substring(0, charIndex + 1);
charIndex++;
}
if (!isDeleting && charIndex === currentWord.length) {
isDeleting = true;
setTimeout(type, 2000);
} else if (isDeleting && charIndex === 0) {
isDeleting = false;
wordIndex = (wordIndex + 1) % words.length;
setTimeout(type, 500);
} else {
setTimeout(type, isDeleting ? 100 : 200);
}
}
type();
}


const heroImage = document.getElementById('heroImage');
const heroSection = document.getElementById('home');
if (heroSection && heroImage) {
heroSection.addEventListener('mousemove', (e) => {
const x = (e.clientX - window.innerWidth / 2) / 25;
const y = (e.clientY - window.innerHeight / 2) / 25;
heroImage.style.transform = `translate(${x}px, ${y}px) scale(1.02)`;
});
heroSection.addEventListener('mouseleave', () => {
heroImage.style.transform = 'translate(0, 0) scale(1)';
});
}


const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
const scrolled = (window.scrollY / (document.body.scrollHeight - window.innerHeight)) * 100;
document.getElementById("progressBar").style.width = `${scrolled}%`;
navbar.classList.toggle('scrolled', window.scrollY > 50);
});


window.toggleMenu = function() {
const overlay = document.querySelector('.mobile-nav-overlay');
overlay.classList.toggle('active');
document.body.style.overflow = overlay.classList.contains('active') ? 'hidden' : '';
};


document.querySelectorAll('a[href^="#"]').forEach(anchor => {
anchor.addEventListener('click', function(e) {
const targetId = this.getAttribute('href');
if (targetId === '#') return;
const target = document.querySelector(targetId);
if (target) {
e.preventDefault();
const offset = navbar.offsetHeight;
const pos = target.offsetTop - offset;
window.scrollTo({ top: pos, behavior: 'smooth' });
}
});
});


const observer = new IntersectionObserver((entries) => {
entries.forEach(entry => {
if (entry.isIntersecting) {
entry.target.style.opacity = '1';
entry.target.style.transform = 'translateY(0)';
}
});
}, { threshold: 0.1 });
document.querySelectorAll('section').forEach(section => {
section.style.opacity = '0';
section.style.transform = 'translateY(20px)';
observer.observe(section);
});


document.querySelectorAll('img').forEach(img => img.loading = 'lazy');
});
</script>
</body>
</html>

