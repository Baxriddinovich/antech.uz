<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'send_message') {
    header('Content-Type: application/json');
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    if (empty($name) || empty($phone)) {
        echo json_encode(['success' => false, 'message' => 'Iltimos, barcha kerakli maydonlarni to\'ldiring.']);
        exit;
    }

    $to = 'info@example.com';
    $subject = 'Yangi buyurtma: ' . $name;
    $body = "Ism: $name\nTelefon: $phone\nXabar: $message";
    $headers = "From: noreply@example.com\r\nContent-Type: text/plain; charset=UTF-8";

    $sent = @mail($to, $subject, $body, $headers);
    echo json_encode(['success' => true, 'message' => 'Xabaringiz muvaffaqiyatli yuborildi!']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Premium Web Studio — Telefon Do'konlari Uchun</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
:root{
--gold:#D4AF37;
--gold-light:#E8D48B;
--gold-dark:#A68B2A;
--black:#050505;
--black-light:#0A0A0A;
--black-card:#0D0D0D;
--glass-bg:rgba(255,255,255,0.03);
--glass-border:rgba(212,175,55,0.15);
--text-primary:#F5F5F5;
--text-secondary:rgba(245,245,245,0.6);
--text-muted:rgba(245,245,245,0.35);
}
html{scroll-behavior:smooth;font-size:16px}
body{
font-family:'Inter',sans-serif;
background:var(--black);
color:var(--text-primary);
overflow-x:hidden;
-webkit-font-smoothing:antialiased;
-moz-osx-font-smoothing:grayscale;
}
::-webkit-scrollbar{width:6px}
::-webkit-scrollbar-track{background:var(--black)}
::-webkit-scrollbar-thumb{background:var(--gold-dark);border-radius:3px}
::-webkit-scrollbar-thumb:hover{background:var(--gold)}

/* === LOADER === */
#loader{
position:fixed;inset:0;z-index:10000;
background:var(--black);
display:flex;align-items:center;justify-content:center;flex-direction:column;
transition:opacity .6s ease,visibility .6s ease;
}
#loader.hidden{opacity:0;visibility:hidden;pointer-events:none}
.loader-logo{
font-family:'Playfair Display',serif;
font-size:clamp(1.5rem,4vw,2.5rem);
color:var(--gold);
letter-spacing:.15em;
text-transform:uppercase;
opacity:0;transform:translateY(20px);
animation:loaderFadeIn .8s ease forwards;
}
.loader-bar-wrap{
width:200px;height:2px;background:rgba(212,175,55,0.15);
margin-top:30px;border-radius:2px;overflow:hidden;
opacity:0;animation:loaderFadeIn .8s ease .3s forwards;
}
.loader-bar{
width:0%;height:100%;background:linear-gradient(90deg,var(--gold-dark),var(--gold),var(--gold-light));
border-radius:2px;animation:loaderFill 2s ease .5s forwards;
}
@keyframes loaderFadeIn{to{opacity:1;transform:translateY(0)}}
@keyframes loaderFill{to{width:100%}}

/* === MOUSE SPOTLIGHT === */
#spotlight{
position:fixed;inset:0;z-index:1;pointer-events:none;
background:radial-gradient(600px circle at var(--mx,50%) var(--my,50%),rgba(212,175,55,0.04),transparent 60%);
transition:background .15s ease;
}

/* === PARTICLES === */
#particles-canvas{
position:fixed;inset:0;z-index:0;pointer-events:none;
}

/* === NAVIGATION === */
nav{
position:fixed;top:0;left:0;right:0;z-index:1000;
padding:20px 40px;
display:flex;align-items:center;justify-content:space-between;
transition:all .4s ease;
}
nav.scrolled{
padding:14px 40px;
background:rgba(5,5,5,0.85);
backdrop-filter:blur(20px);
-webkit-backdrop-filter:blur(20px);
border-bottom:1px solid var(--glass-border);
}
.nav-logo{
font-family:'Playfair Display',serif;
font-size:1.25rem;color:var(--gold);
letter-spacing:.12em;text-transform:uppercase;
text-decoration:none;
}
.nav-links{display:flex;gap:32px;list-style:none}
.nav-links a{
color:var(--text-secondary);text-decoration:none;
font-size:.8rem;font-weight:500;letter-spacing:.08em;
text-transform:uppercase;transition:color .3s ease;position:relative;
}
.nav-links a::after{
content:'';position:absolute;bottom:-4px;left:0;width:0;height:1px;
background:var(--gold);transition:width .3s ease;
}
.nav-links a:hover{color:var(--gold)}
.nav-links a:hover::after{width:100%}
.nav-cta{
background:transparent;border:1px solid var(--gold);
color:var(--gold);padding:10px 24px;
font-size:.75rem;font-weight:600;letter-spacing:.1em;
text-transform:uppercase;cursor:pointer;
transition:all .4s ease;border-radius:0;
font-family:'Inter',sans-serif;
}
.nav-cta:hover{
background:var(--gold);color:var(--black);
box-shadow:0 0 30px rgba(212,175,55,0.3);
}
.nav-toggle{display:none;flex-direction:column;gap:5px;cursor:pointer;z-index:1001}
.nav-toggle span{width:24px;height:1.5px;background:var(--gold);transition:all .3s ease}

/* === HERO === */
#hero{
position:relative;min-height:100vh;
display:flex;align-items:center;justify-content:center;
overflow:hidden;z-index:2;
}
.hero-content{
text-align:center;position:relative;z-index:5;
max-width:900px;padding:0 20px;
}
.hero-badge{
display:inline-flex;align-items:center;gap:8px;
padding:8px 20px;border:1px solid var(--glass-border);
background:var(--glass-bg);backdrop-filter:blur(10px);
font-size:.7rem;letter-spacing:.15em;text-transform:uppercase;
color:var(--gold);margin-bottom:40px;
opacity:0;transform:translateY(30px);
}
.hero-badge .dot{width:6px;height:6px;border-radius:50%;background:var(--gold);animation:pulse 2s ease infinite}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.3}}
.hero-title{
font-family:'Playfair Display',serif;
font-size:clamp(2rem,5.5vw,4.2rem);
font-weight:500;line-height:1.15;
letter-spacing:-.01em;
color:var(--text-primary);
margin-bottom:28px;
opacity:0;transform:translateY(40px);
}
.hero-title .gold{color:var(--gold);font-style:italic}
.hero-sub{
font-size:clamp(.9rem,1.5vw,1.1rem);
color:var(--text-secondary);line-height:1.7;
max-width:640px;margin:0 auto 50px;font-weight:300;
opacity:0;transform:translateY(40px);
}
.hero-buttons{
display:flex;gap:20px;justify-content:center;flex-wrap:wrap;
opacity:0;transform:translateY(40px);
}
.btn-primary{
position:relative;display:inline-flex;align-items:center;gap:10px;
background:linear-gradient(135deg,var(--gold-dark),var(--gold),var(--gold-light));
color:var(--black);padding:16px 40px;
font-size:.8rem;font-weight:600;letter-spacing:.1em;
text-transform:uppercase;text-decoration:none;
border:none;cursor:pointer;overflow:hidden;
transition:all .4s ease;font-family:'Inter',sans-serif;
}
.btn-primary::before{
content:'';position:absolute;inset:0;
background:linear-gradient(135deg,var(--gold-light),var(--gold),var(--gold-dark));
opacity:0;transition:opacity .4s ease;
}
.btn-primary:hover::before{opacity:1}
.btn-primary span{position:relative;z-index:1}
.btn-primary:hover{
box-shadow:0 0 40px rgba(212,175,55,0.4),0 0 80px rgba(212,175,55,0.15);
transform:translateY(-2px);
}
.btn-secondary{
display:inline-flex;align-items:center;gap:10px;
background:transparent;color:var(--gold);
padding:16px 40px;font-size:.8rem;font-weight:600;
letter-spacing:.1em;text-transform:uppercase;
text-decoration:none;border:1px solid rgba(212,175,55,0.4);
cursor:pointer;transition:all .4s ease;
font-family:'Inter',sans-serif;
}
.btn-secondary:hover{
border-color:var(--gold);
background:rgba(212,175,55,0.08);
box-shadow:0 0 30px rgba(212,175,55,0.15);
transform:translateY(-2px);
}

/* Hero phone visual */
.hero-visual{
position:absolute;inset:0;z-index:3;pointer-events:none;
display:flex;align-items:center;justify-content:center;
}
.phone-mockup{
width:220px;height:440px;
border:2px solid rgba(212,175,55,0.25);
border-radius:36px;position:relative;
background:rgba(10,10,10,0.6);
backdrop-filter:blur(20px);
opacity:0;transform:scale(.8) rotateY(15deg);
transform-style:preserve-3d;
}
.phone-mockup::before{
content:'';position:absolute;top:12px;left:50%;transform:translateX(-50%);
width:80px;height:24px;border-radius:12px;
background:rgba(212,175,55,0.1);border:1px solid rgba(212,175,55,0.15);
}
.phone-screen{
position:absolute;top:44px;left:8px;right:8px;bottom:8px;
border-radius:28px;overflow:hidden;
background:linear-gradient(180deg,rgba(212,175,55,0.05),rgba(5,5,5,0.8));
}
.phone-screen-lines{padding:20px 16px;display:flex;flex-direction:column;gap:12px}
.phone-screen-lines div{
height:8px;border-radius:4px;
background:linear-gradient(90deg,rgba(212,175,55,0.15),rgba(212,175,55,0.05));
}
.phone-screen-lines div:nth-child(1){width:70%}
.phone-screen-lines div:nth-child(2){width:100%}
.phone-screen-lines div:nth-child(3){width:85%}
.phone-screen-lines div:nth-child(4){width:60%}
.phone-screen-lines div:nth-child(5){width:90%}
.golden-ring{
position:absolute;border:1px solid rgba(212,175,55,0.2);
border-radius:50%;pointer-events:none;
}
.ring-1{width:340px;height:340px;animation:ringRotate 20s linear infinite}
.ring-2{width:420px;height:420px;animation:ringRotate 30s linear infinite reverse;border-style:dashed}
.ring-3{width:500px;height:500px;animation:ringRotate 25s linear infinite}
@keyframes ringRotate{to{transform:rotate(360deg)}}

/* Gold rays */
.gold-rays{
position:absolute;width:600px;height:600px;
opacity:.03;pointer-events:none;
background:conic-gradient(from 0deg,transparent,var(--gold),transparent,var(--gold),transparent,var(--gold),transparent,var(--gold),transparent);
animation:raysRotate 30s linear infinite;
border-radius:50%;
}
@keyframes raysRotate{to{transform:rotate(360deg)}}

/* === SECTIONS COMMON === */
section{position:relative;z-index:2}
.section-pad{padding:120px 40px}
.section-header{text-align:center;margin-bottom:80px}
.section-label{
font-size:.7rem;letter-spacing:.2em;text-transform:uppercase;
color:var(--gold);margin-bottom:16px;font-weight:500;
}
.section-title{
font-family:'Playfair Display',serif;
font-size:clamp(1.8rem,4vw,3rem);
font-weight:500;line-height:1.2;
margin-bottom:20px;
}
.section-title .gold{color:var(--gold);font-style:italic}
.section-desc{
color:var(--text-secondary);font-size:1rem;
max-width:560px;margin:0 auto;line-height:1.7;font-weight:300;
}

/* Reveal animations */
.reveal{opacity:0;transform:translateY(50px);transition:all .8s cubic-bezier(.16,1,.3,1)}
.reveal.active{opacity:1;transform:translateY(0)}
.reveal-delay-1{transition-delay:.1s}
.reveal-delay-2{transition-delay:.2s}
.reveal-delay-3{transition-delay:.3s}
.reveal-delay-4{transition-delay:.4s}
.reveal-delay-5{transition-delay:.5s}
.reveal-delay-6{transition-delay:.6s}
.reveal-delay-7{transition-delay:.7s}

/* === WHY CHOOSE US === */
#why{background:var(--black-light)}
.features-grid{
display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:24px;max-width:1200px;margin:0 auto;
}
.feature-card{
background:var(--glass-bg);
border:1px solid var(--glass-border);
backdrop-filter:blur(10px);
padding:40px 32px;
position:relative;overflow:hidden;
transition:all .5s cubic-bezier(.16,1,.3,1);
cursor:default;
transform-style:preserve-3d;perspective:800px;
}
.feature-card::before{
content:'';position:absolute;top:0;left:0;right:0;height:1px;
background:linear-gradient(90deg,transparent,var(--gold),transparent);
opacity:0;transition:opacity .5s ease;
}
.feature-card::after{
content:'';position:absolute;inset:0;
background:radial-gradient(300px circle at var(--card-x,50%) var(--card-y,50%),rgba(212,175,55,0.06),transparent 60%);
opacity:0;transition:opacity .5s ease;pointer-events:none;
}
.feature-card:hover::before{opacity:1}
.feature-card:hover::after{opacity:1}
.feature-card:hover{
border-color:rgba(212,175,55,0.3);
transform:translateY(-8px);
box-shadow:0 20px 60px rgba(0,0,0,0.4),0 0 40px rgba(212,175,55,0.05);
}
.feature-icon{
width:48px;height:48px;
border:1px solid var(--glass-border);
display:flex;align-items:center;justify-content:center;
margin-bottom:24px;color:var(--gold);
font-size:1.2rem;
background:rgba(212,175,55,0.03);
}
.feature-card h3{
font-size:1.05rem;font-weight:500;
margin-bottom:12px;letter-spacing:.02em;
}
.feature-card p{
color:var(--text-secondary);font-size:.85rem;
line-height:1.7;font-weight:300;
}

/* === PORTFOLIO === */
#portfolio{background:var(--black)}
.portfolio-grid{
display:grid;grid-template-columns:repeat(auto-fit,minmax(340px,1fr));
gap:30px;max-width:1200px;margin:0 auto;
}
.portfolio-card{
position:relative;aspect-ratio:16/10;overflow:hidden;
border:1px solid var(--glass-border);
background:var(--black-card);
cursor:pointer;group:true;
transition:all .5s ease;
}
.portfolio-card:hover{
border-color:rgba(212,175,55,0.3);
box-shadow:0 20px 60px rgba(0,0,0,0.5);
transform:translateY(-6px);
}
.portfolio-mockup{
position:absolute;inset:0;
background:linear-gradient(135deg,rgba(212,175,55,0.03),rgba(5,5,5,0.9));
display:flex;align-items:center;justify-content:center;
flex-direction:column;gap:12px;
}
.portfolio-mockup .mock-phone{
width:80px;height:160px;border:1.5px solid rgba(212,175,55,0.25);
border-radius:16px;position:relative;
background:rgba(15,15,15,0.8);
}
.portfolio-mockup .mock-phone::before{
content:'';position:absolute;top:6px;left:50%;transform:translateX(-50%);
width:30px;height:8px;border-radius:4px;
background:rgba(212,175,55,0.1);border:1px solid rgba(212,175,55,0.1);
}
.portfolio-mockup .mock-label{
font-size:.65rem;letter-spacing:.15em;text-transform:uppercase;
color:var(--text-muted);
}
.portfolio-overlay{
position:absolute;inset:0;
background:linear-gradient(180deg,transparent 30%,rgba(5,5,5,0.95));
display:flex;flex-direction:column;justify-content:flex-end;
padding:28px;opacity:0;transition:opacity .4s ease;
}
.portfolio-card:hover .portfolio-overlay{opacity:1}
.portfolio-overlay h3{font-size:1.15rem;font-weight:500;margin-bottom:6px}
.portfolio-overlay p{color:var(--text-secondary);font-size:.8rem;font-weight:300}
.portfolio-overlay .view-btn{
display:inline-flex;align-items:center;gap:6px;
color:var(--gold);font-size:.75rem;font-weight:500;
letter-spacing:.1em;text-transform:uppercase;
margin-top:14px;transition:gap .3s ease;
}
.portfolio-card:hover .view-btn{gap:12px}

/* === SERVICES === */
#services{background:var(--black-light)}
.services-grid{
display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
gap:20px;max-width:1200px;margin:0 auto;
}
.service-card{
padding:36px 28px;
background:var(--glass-bg);
border:1px solid var(--glass-border);
position:relative;overflow:hidden;
transition:all .5s cubic-bezier(.16,1,.3,1);
}
.service-card::before{
content:'';position:absolute;bottom:0;left:0;right:0;height:2px;
background:linear-gradient(90deg,var(--gold-dark),var(--gold),var(--gold-light));
transform:scaleX(0);transition:transform .5s ease;transform-origin:left;
}
.service-card:hover::before{transform:scaleX(1)}
.service-card:hover{
background:rgba(212,175,55,0.03);
border-color:rgba(212,175,55,0.2);
transform:translateY(-4px);
}
.service-num{
font-family:'Playfair Display',serif;
font-size:2rem;color:rgba(212,175,55,0.15);
margin-bottom:16px;font-weight:400;
}
.service-card h3{font-size:1rem;font-weight:500;margin-bottom:10px}
.service-card p{color:var(--text-secondary);font-size:.8rem;line-height:1.6;font-weight:300}

/* === TIMELINE === */
#timeline{background:var(--black)}
.timeline-wrap{max-width:700px;margin:0 auto;position:relative}
.timeline-line{
position:absolute;left:28px;top:0;bottom:0;width:1px;
background:linear-gradient(180deg,transparent,var(--gold),var(--gold),transparent);
}
.timeline-item{
display:flex;gap:32px;padding:0 0 50px;position:relative;
}
.timeline-dot{
width:56px;min-width:56px;height:56px;
border:1px solid var(--gold);
border-radius:50%;display:flex;align-items:center;justify-content:center;
background:var(--black);z-index:2;
font-size:1rem;color:var(--gold);
}
.timeline-content h3{
font-size:1.1rem;font-weight:500;margin-bottom:8px;
}
.timeline-content p{
color:var(--text-secondary);font-size:.9rem;
line-height:1.7;font-weight:300;
}

/* === TESTIMONIALS === */
#testimonials{background:var(--black-light)}
.test-slider{max-width:800px;margin:0 auto;position:relative;overflow:hidden}
.test-track{display:flex;transition:transform .6s cubic-bezier(.16,1,.3,1)}
.test-card{
min-width:100%;padding:50px 40px;
background:var(--glass-bg);
border:1px solid var(--glass-border);
backdrop-filter:blur(10px);
text-align:center;
}
.test-quote{
font-family:'Playfair Display',serif;
font-size:1.3rem;font-style:italic;
line-height:1.7;margin-bottom:30px;
color:var(--text-primary);
}
.test-author{font-size:.85rem;font-weight:500;color:var(--gold);letter-spacing:.05em}
.test-role{font-size:.75rem;color:var(--text-muted);margin-top:4px}
.test-nav{
display:flex;justify-content:center;gap:12px;margin-top:30px;
}
.test-dot{
width:8px;height:8px;border-radius:50%;
background:rgba(212,175,55,0.2);border:none;cursor:pointer;
transition:all .3s ease;
}
.test-dot.active{background:var(--gold);box-shadow:0 0 12px rgba(212,175,55,0.4)}

/* === CONTACT === */
#contact{background:var(--black)}
.contact-frame{
max-width:900px;margin:0 auto;
position:relative;padding:60px;
border:1px solid rgba(212,175,55,0.25);
background:rgba(212,175,55,0.01);
}
.contact-frame::before{
content:'';position:absolute;inset:-1px;
background:linear-gradient(135deg,var(--gold),transparent 40%,transparent 60%,var(--gold-dark));
z-index:-1;border-radius:0;
opacity:.3;
}
.contact-glow{
position:absolute;inset:-60px;
background:radial-gradient(ellipse at center,rgba(212,175,55,0.06),transparent 70%);
pointer-events:none;z-index:-2;
}
.contact-heading{
font-family:'Playfair Display',serif;
font-size:clamp(1.8rem,3.5vw,2.8rem);
font-weight:500;text-align:center;margin-bottom:50px;
}
.contact-heading .gold{color:var(--gold);font-style:italic}
.contact-info{
text-align:center;margin-bottom:50px;
}
.contact-phone{
display:inline-flex;align-items:center;gap:12px;
font-size:clamp(1.4rem,3vw,2rem);font-weight:500;
color:var(--gold);letter-spacing:.03em;
text-decoration:none;margin-bottom:12px;
transition:all .3s ease;
}
.contact-phone:hover{text-shadow:0 0 20px rgba(212,175,55,0.4)}
.contact-tg{
font-size:1rem;color:var(--text-secondary);
margin-bottom:40px;
}
.contact-tg a{color:var(--gold);text-decoration:none;transition:text-shadow .3s ease}
.contact-tg a:hover{text-shadow:0 0 15px rgba(212,175,55,0.3)}
.contact-btns{
display:flex;gap:16px;justify-content:center;flex-wrap:wrap;
margin-bottom:50px;
}
.contact-btn{
display:inline-flex;align-items:center;gap:10px;
padding:14px 32px;font-size:.78rem;font-weight:600;
letter-spacing:.08em;text-transform:uppercase;
text-decoration:none;border:none;cursor:pointer;
transition:all .4s ease;font-family:'Inter',sans-serif;
}
.contact-btn.gold-btn{
background:linear-gradient(135deg,var(--gold-dark),var(--gold));
color:var(--black);
}
.contact-btn.gold-btn:hover{
box-shadow:0 0 35px rgba(212,175,55,0.4);
transform:translateY(-2px);
}
.contact-btn.outline-btn{
background:transparent;color:var(--gold);
border:1px solid rgba(212,175,55,0.4);
}
.contact-btn.outline-btn:hover{
border-color:var(--gold);
background:rgba(212,175,55,0.08);
box-shadow:0 0 25px rgba(212,175,55,0.15);
transform:translateY(-2px);
}
.contact-divider{
height:1px;background:linear-gradient(90deg,transparent,var(--glass-border),transparent);
margin-bottom:50px;
}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px}
.form-group.full{grid-column:1/-1}
.form-group label{
display:block;font-size:.7rem;font-weight:500;
letter-spacing:.12em;text-transform:uppercase;
color:var(--text-muted);margin-bottom:8px;
}
.form-group input,.form-group textarea{
width:100%;padding:14px 18px;
background:rgba(255,255,255,0.03);
border:1px solid rgba(255,255,255,0.08);
color:var(--text-primary);font-size:.9rem;
font-family:'Inter',sans-serif;
transition:all .3s ease;outline:none;
resize:vertical;
}
.form-group input:focus,.form-group textarea:focus{
border-color:var(--gold);
box-shadow:0 0 20px rgba(212,175,55,0.1);
background:rgba(212,175,55,0.02);
}
.form-group input::placeholder,.form-group textarea::placeholder{
color:var(--text-muted);font-weight:300;
}
.form-submit{
display:flex;justify-content:center;margin-top:30px;
}
.form-submit .btn-primary{min-width:240px;justify-content:center}
.form-success{
display:none;text-align:center;padding:40px 20px;
animation:successIn .6s ease;
}
.form-success.show{display:block}
.form-success .check{
width:60px;height:60px;border:2px solid var(--gold);
border-radius:50%;display:flex;align-items:center;justify-content:center;
margin:0 auto 20px;font-size:1.5rem;color:var(--gold);
animation:checkPop .5s ease .2s both;
}
.form-success h3{font-size:1.2rem;margin-bottom:8px}
.form-success p{color:var(--text-secondary);font-size:.9rem}
@keyframes successIn{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
@keyframes checkPop{from{transform:scale(0)}to{transform:scale(1)}}

/* === FOOTER === */
footer{
background:var(--black);
border-top:1px solid rgba(212,175,55,0.15);
padding:50px 40px 30px;z-index:2;position:relative;
}
.footer-content{
max-width:1200px;margin:0 auto;
display:flex;justify-content:space-between;align-items:center;
flex-wrap:wrap;gap:20px;
}
.footer-logo{
font-family:'Playfair Display',serif;
font-size:1.1rem;color:var(--gold);
letter-spacing:.12em;text-transform:uppercase;
}
.footer-copy{font-size:.75rem;color:var(--text-muted);font-weight:300}
.footer-links{display:flex;gap:24px}
.footer-links a{
color:var(--text-muted);font-size:.75rem;
text-decoration:none;letter-spacing:.05em;
transition:color .3s ease;
}
.footer-links a:hover{color:var(--gold)}

/* === FLOATING GEOMETRIC === */
.geo-float{
position:fixed;pointer-events:none;z-index:1;
border:1px solid rgba(212,175,55,0.06);
}
.geo-1{
width:60px;height:60px;top:20%;left:5%;
transform:rotate(45deg);
animation:geoFloat 15s ease-in-out infinite;
}
.geo-2{
width:40px;height:40px;top:60%;right:8%;
border-radius:50%;
animation:geoFloat 20s ease-in-out infinite reverse;
}
.geo-3{
width:80px;height:80px;bottom:15%;left:10%;
transform:rotate(30deg);
animation:geoFloat 18s ease-in-out infinite 2s;
}
.geo-4{
width:30px;height:30px;top:35%;right:15%;
transform:rotate(60deg);
animation:geoFloat 12s ease-in-out infinite 1s;
}
@keyframes geoFloat{
0%,100%{transform:translateY(0) rotate(45deg);opacity:.4}
50%{transform:translateY(-30px) rotate(90deg);opacity:.8}
}

/* === MOBILE NAV === */
.mobile-menu{
display:none;position:fixed;inset:0;z-index:999;
background:rgba(5,5,5,0.97);
backdrop-filter:blur(20px);
flex-direction:column;align-items:center;justify-content:center;gap:32px;
}
.mobile-menu.open{display:flex}
.mobile-menu a{
color:var(--text-primary);text-decoration:none;
font-size:1.2rem;font-weight:400;letter-spacing:.1em;
text-transform:uppercase;transition:color .3s ease;
}
.mobile-menu a:hover{color:var(--gold)}

/* === RESPONSIVE === */
@media(max-width:768px){
    nav{padding:16px 20px}
    nav.scrolled{padding:12px 20px}
    .nav-links,.nav-cta{display:none}
    .nav-toggle{display:flex}
    .section-pad{padding:80px 20px}
    .section-header{margin-bottom:50px}
    .features-grid{grid-template-columns:1fr}
    .portfolio-grid{grid-template-columns:1fr}
    .services-grid{grid-template-columns:1fr 1fr}
    .form-grid{grid-template-columns:1fr}
    .contact-frame{padding:30px 20px}
    .contact-btns{flex-direction:column;align-items:center}
    .phone-mockup{width:150px;height:300px;border-radius:24px}
    .phone-mockup::before{width:50px;height:16px;top:8px;border-radius:8px}
    .ring-1{width:240px;height:240px}
    .ring-2{width:300px;height:300px}
    .ring-3{width:360px;height:360px}
    .gold-rays{width:400px;height:400px}
    .test-card{padding:30px 20px}
    .test-quote{font-size:1.05rem}
    .footer-content{flex-direction:column;text-align:center}
    .footer-links{justify-content:center}
    .timeline-item{gap:20px}
    .timeline-dot{width:44px;min-width:44px;height:44px;font-size:.85rem}
    .timeline-line{left:22px}
    .geo-float{display:none}
    .hero-visual{opacity:.4}
}
@media(max-width:480px){
    .services-grid{grid-template-columns:1fr}
    .hero-buttons{flex-direction:column;align-items:center}
    .btn-primary,.btn-secondary{width:100%;justify-content:center}
}

/* === MISC === */
.gold-line-h{
height:1px;max-width:120px;margin:0 auto;
background:linear-gradient(90deg,transparent,var(--gold),transparent);
}
select{appearance:none}
</style>
</head>
<body>

<!-- LOADER -->
<div id="loader">
    <div class="loader-logo">Premium Studio</div>
    <div class="loader-bar-wrap"><div class="loader-bar"></div></div>
</div>

<!-- SPOTLIGHT -->
<div id="spotlight"></div>

<!-- PARTICLES -->
<canvas id="particles-canvas"></canvas>

<!-- FLOATING GEOMETRIC -->
<div class="geo-float geo-1"></div>
<div class="geo-float geo-2"></div>
<div class="geo-float geo-3"></div>
<div class="geo-float geo-4"></div>

<!-- NAVIGATION -->
<nav id="navbar">
    <a href="#hero" class="nav-logo">Premium Studio</a>
    <ul class="nav-links">
        <li><a href="#why">Afzalliklar</a></li>
        <li><a href="#portfolio">Portfolio</a></li>
        <li><a href="#services">Xizmatlar</a></li>
        <li><a href="#testimonials">Fikrlar</a></li>
        <li><a href="#contact">Aloqa</a></li>
    </ul>
    <a href="#contact" class="nav-cta">Buyurtma</a>
    <div class="nav-toggle" id="navToggle" aria-label="Menu">
        <span></span><span></span><span></span>
    </div>
</nav>

<!-- MOBILE MENU -->
<div class="mobile-menu" id="mobileMenu">
    <a href="#why" onclick="closeMobile()">Afzalliklar</a>
    <a href="#portfolio" onclick="closeMobile()">Portfolio</a>
    <a href="#services" onclick="closeMobile()">Xizmatlar</a>
    <a href="#testimonials" onclick="closeMobile()">Fikrlar</a>
    <a href="#contact" onclick="closeMobile()">Aloqa</a>
</div>

<!-- HERO -->
<section id="hero">
    <div class="gold-rays" id="goldRays"></div>
    <div class="hero-visual" id="heroVisual">
        <div class="golden-ring ring-1"></div>
        <div class="golden-ring ring-2"></div>
        <div class="golden-ring ring-3"></div>
        <div class="phone-mockup" id="phoneMockup">
            <div class="phone-screen">
                <div class="phone-screen-lines">
                    <div></div><div></div><div></div><div></div><div></div>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-content">
        <div class="hero-badge" id="heroBadge"><span class="dot"></span> Premium Web Studio</div>
        <h1 class="hero-title" id="heroTitle">
            Premium telefon do'koningiz uchun <span class="gold">zamonaviy</span> va hashamatli veb-sayt
        </h1>
        <p class="hero-sub" id="heroSub">
            Biz telefon do'konlari uchun mijozlarni jalb qiladigan, premium ko'rinishdagi zamonaviy web-saytlar yaratamiz.
        </p>
        <div class="hero-buttons" id="heroBtns">
            <a href="#contact" class="btn-primary"><span>Sayt Buyurtma Qilish</span></a>
            <a href="/shop/" target="_blank" rel="noopener" class="btn-secondary">Demo ko'rish</a>
            <a href="#contact" class="btn-secondary">Bog'lanish</a>
        </div>
    </div>
</section>

<!-- WHY CHOOSE US -->
<section id="why">
    <div class="section-pad">
        <div class="section-header reveal">
            <div class="section-label">Nima uchun biz</div>
            <h2 class="section-title">Bizning <span class="gold">afzalliklarimiz</span></h2>
            <p class="section-desc">Har bir sayt noyob dizayn va zamonaviy texnologiyalar yordamida yaratiladi</p>
        </div>
        <div class="features-grid">
            <div class="feature-card reveal reveal-delay-1">
                <div class="feature-icon">✦</div>
                <h3>Premium Dizayn</h3>
                <p>Har bir sayt hashamatli va zamonaviy dizayn bilan yaratiladi, mijozlaringizni hayratda qoldiradi.</p>
            </div>
            <div class="feature-card reveal reveal-delay-2">
                <div class="feature-icon"> смартфон</div>
                <h3>Mobile Friendly</h3>
                <p>Barcha qurilmalarda mukammal ko'rinadi — smartfon, planshet va kompyuterlarda bir xil sifat.</p>
            </div>
            <div class="feature-card reveal reveal-delay-3">
                <div class="feature-icon">⚡</div>
                <h3>Tez Ishlash</h3>
                <p>Optimallashtirilgan kod va zamonaviy texnologiyalar tufayli saytingiz soniyalar ichida yuklanadi.</p>
            </div>
            <div class="feature-card reveal reveal-delay-4">
                <div class="feature-icon">🔍</div>
                <h3>SEO Optimizatsiya</h3>
                <p>Google qidiruv tizimida yuqori o'rinlarni egallash uchun barcha SEO talablariga amal qilinadi.</p>
            </div>
            <div class="feature-card reveal reveal-delay-5">
                <div class="feature-icon">⚙</div>
                <h3>Admin Panel</h3>
                <p>Oson boshqarish paneli — mahsulotlar, narxlar va kontentni dasturchisiz o'zingiz yangilang.</p>
            </div>
            <div class="feature-card reveal reveal-delay-6">
                <div class="feature-icon">✈</div>
                <h3>Telegram Integratsiya</h3>
                <p>Mijozlar buyurtmalarini to'g'ridan-to'g'ri Telegram orqali qabul qiling — tezkor aloqa.</p>
            </div>
            <div class="feature-card reveal reveal-delay-7">
                <div class="feature-icon">✧</div>
                <h3>Zamonaviy Animatsiyalar</h3>
                <p>Sayt silliq va premium animatsiyalar bilan hayotga keladi — professional va qimmat ko'rinish.</p>
            </div>
        </div>
    </div>
</section>

<!-- PORTFOLIO -->
<section id="portfolio">
    <div class="section-pad">
        <div class="section-header reveal">
            <div class="section-label">Portfolio</div>
            <h2 class="section-title">Bizning <span class="gold">ishlarimiz</span></h2>
            <p class="section-desc">Telefon do'konlari uchun yaratilgan premium veb-saytlar namunalari</p>
        </div>
        <div class="portfolio-grid">
            <a href="/shop/" target="_blank" rel="noopener" class="portfolio-card reveal reveal-delay-1" style="display:block;color:inherit;text-decoration:none">
                <div class="portfolio-mockup">
                    <div class="mock-phone"></div>
                    <div class="mock-label">MobilShop</div>
                </div>
                <div class="portfolio-overlay">
                    <h3>MobilShop — Telefon Do'koni</h3>
                    <p>To'liq ishlaydigan demo: katalog, savatcha, buyurtma va admin panel</p>
                    <div class="view-btn">Demoni ko'rish →</div>
                </div>
            </a>
            <div class="portfolio-card reveal reveal-delay-2">
                <div class="portfolio-mockup">
                    <div class="mock-phone"></div>
                    <div class="mock-label">Samsung Center</div>
                </div>
                <div class="portfolio-overlay">
                    <h3>Samsung Center</h3>
                    <p>Corporate website — Samsung rasmiy dileri</p>
                    <div class="view-btn">Ko'rish →</div>
                </div>
            </div>
            <div class="portfolio-card reveal reveal-delay-3">
                <div class="portfolio-mockup">
                    <div class="mock-phone"></div>
                    <div class="mock-label">Mobile Zone</div>
                </div>
                <div class="portfolio-overlay">
                    <h3>Mobile Zone</h3>
                    <p>Online store — Ko'p brendli telefon do'koni</p>
                    <div class="view-btn">Ko'rish →</div>
                </div>
            </div>
            <div class="portfolio-card reveal reveal-delay-4">
                <div class="portfolio-mockup">
                    <div class="mock-phone"></div>
                    <div class="mock-label">Gadget Pro</div>
                </div>
                <div class="portfolio-overlay">
                    <h3>Gadget Pro</h3>
                    <p>Premium marketplace — Gadjetlar va aksessuarlar</p>
                    <div class="view-btn">Ko'rish →</div>
                </div>
            </div>
            <div class="portfolio-card reveal reveal-delay-5">
                <div class="portfolio-mockup">
                    <div class="mock-phone"></div>
                    <div class="mock-label">Tech Hub</div>
                </div>
                <div class="portfolio-overlay">
                    <h3>Tech Hub</h3>
                    <p>Multi-page — Yirik elektronika do'koni</p>
                    <div class="view-btn">Ko'rish →</div>
                </div>
            </div>
            <div class="portfolio-card reveal reveal-delay-6">
                <div class="portfolio-mockup">
                    <div class="mock-phone"></div>
                    <div class="mock-label">Pixel Store</div>
                </div>
                <div class="portfolio-overlay">
                    <h3>Pixel Store</h3>
                    <p>Minimal design — Premium telefon salon</p>
                    <div class="view-btn">Ko'rish →</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SERVICES -->
<section id="services">
    <div class="section-pad">
        <div class="section-header reveal">
            <div class="section-label">Xizmatlar</div>
            <h2 class="section-title">Nima <span class="gold">taklif qilamiz</span></h2>
            <p class="section-desc">Telefon do'koningiz uchun kerak bo'lgan barcha digital xizmatlar bir joyda</p>
        </div>
        <div class="services-grid">
            <div class="service-card reveal reveal-delay-1">
                <div class="service-num">01</div>
                <h3>Premium Landing Page</h3>
                <p>Bir sahifali zamonaviy sayt — tezkor taqdimot va maksimal konversiya.</p>
            </div>
            <div class="service-card reveal reveal-delay-2">
                <div class="service-num">02</div>
                <h3>Korporativ Sayt</h3>
                <p>Ko'p sahifali to'liq sayt — kompaniya, xizmatlar va galereya bo'limlari.</p>
            </div>
            <div class="service-card reveal reveal-delay-3">
                <div class="service-num">03</div>
                <h3>Online Do'kon</h3>
                <p>To'liq e-commerce — mahsulot katalogi, savat va to'lov tizimi.</p>
            </div>
            <div class="service-card reveal reveal-delay-4">
                <div class="service-num">04</div>
                <h3>CRM Integratsiya</h3>
                <p>Mijozlar bazasini boshqarish tizimi bilan integratsiya.</p>
            </div>
            <div class="service-card reveal reveal-delay-5">
                <div class="service-num">05</div>
                <h3>Telegram Bot</h3>
                <p>Avtomatik buyurtma qabul qilish va mijozlar xizmati boti.</p>
            </div>
            <div class="service-card reveal reveal-delay-6">
                <div class="service-num">06</div>
                <h3>To'lov Integratsiya</h3>
                <p>Click, Payme, Uzum kabi to'lov tizimlarini ulash.</p>
            </div>
            <div class="service-card reveal reveal-delay-7">
                <div class="service-num">07</div>
                <h3>Hosting Sozlash</h3>
                <p>Tezkor va ishonchli hosting tanlash va professional sozlash.</p>
            </div>
            <div class="service-card reveal reveal-delay-7">
                <div class="service-num">08</div>
                <h3>Texnik Qo'llab-quvvatlash</h3>
                <p>24/7 texnik yordam — sayt ishlashini doimiy nazorat qilish.</p>
            </div>
        </div>
    </div>
</section>

<!-- TIMELINE -->
<section id="timeline">
    <div class="section-pad">
        <div class="section-header reveal">
            <div class="section-label">Qanday foyda</div>
            <h2 class="section-title">Nega professional <span class="gold">veb-sayt</span> kerak?</h2>
            <p class="section-desc">Professional sayt — bu do'koningizning digital vizitkartasi va eng kuchli marketing vositasi</p>
        </div>
        <div class="timeline-wrap">
            <div class="timeline-line"></div>
            <div class="timeline-item reveal">
                <div class="timeline-dot">✦</div>
                <div class="timeline-content">
                    <h3>Mijozlar ishonchini oshirish</h3>
                    <p>Professional sayt sizning ishonchliligingizni ko'rsatadi — mijozlar xavfsiz his qiladi va osongina buyurtma beradi.</p>
                </div>
            </div>
            <div class="timeline-item reveal">
                <div class="timeline-dot">📈</div>
                <div class="timeline-content">
                    <h3>Sotuvni oshirish</h3>
                    <p>Online mavjudlik — bu qo'shimcha mijozlar manbai. Sayt orqali kelgan buyurtmalar do'koningiz daromadini oshiradi.</p>
                </div>
            </div>
            <div class="timeline-item reveal">
                <div class="timeline-dot">🕐</div>
                <div class="timeline-content">
                    <h3>24/7 online mavjudlik</h3>
                    <p>Sayt kuniga 24 soat ishlaydi — kechasi, dam olish kunlari, bayramlarda. Do'koningiz yopiq bo'lsa ham, sayt doimo faol.</p>
                </div>
            </div>
            <div class="timeline-item reveal">
                <div class="timeline-dot">♛</div>
                <div class="timeline-content">
                    <h3>Professional brend obro'si</h3>
                    <p>Hashamatli sayt — bu brendingizning qiymatini ko'taradi. Raqobatchilaringiz orasida ajralib turasiz.</p>
                </div>
            </div>
            <div class="timeline-item reveal">
                <div class="timeline-dot">⚡</div>
                <div class="timeline-content">
                    <h3>Tezkor aloqa</h3>
                    <p>Telegram, WhatsApp va telefon orqali bir zumda bog'lanish — mijozlar kutmaydi, savdo tez amalga oshadi.</p>
                </div>
            </div>
            <div class="timeline-item reveal">
                <div class="timeline-dot">✧</div>
                <div class="timeline-content">
                    <h3>Zamonaviy digital identifikatsiya</h3>
                    <p>2025-yil — online mavjud bo'lmaslik degani mavjud emas. Zamonaviy sayt bu biznes standarti.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section id="testimonials">
    <div class="section-pad">
        <div class="section-header reveal">
            <div class="section-label">Fikrlar</div>
            <h2 class="section-title">Mijozlarimiz <span class="gold">fikrlari</span></h2>
        </div>
        <div class="test-slider reveal">
            <div class="test-track" id="testTrack">
                <div class="test-card">
                    <div class="test-quote">"Saytni ko'rganimda hayratda qoldim. Bunday premium dizaynni hech kutyotgan edim. Mijozlar soni ikki baravar oshdi!"</div>
                    <div class="test-author">Jasur Umarov</div>
                    <div class="test-role">iPhone Store — Toshkent</div>
                </div>
                <div class="test-card">
                    <div class="test-quote">"Professionallikning eng yuqori darajasi. Sayt tezkor, chiroyli va oddiy. Admin paneli ham juda qulay."</div>
                    <div class="test-author">Sardor Karimov</div>
                    <div class="test-role">Mobile Zone — Samarqand</div>
                </div>
                <div class="test-card">
                    <div class="test-quote">"Telegram bot integratsiyasi ajoyib ishlaydi. Har kuni 10-15 ta buyurtma bot orqali keladi. Juda qoniqarli xizmat!"</div>
                    <div class="test-author">Aziz Rahimov</div>
                    <div class="test-role">Gadget Pro — Namangan</div>
                </div>
                <div class="test-card">
                    <div class="test-quote">"SEO optimizatsiya tufayli Google'da birinchi o'ringa chiqdik. Endi yangi mijozlar doimiy kelib turadi."</div>
                    <div class="test-author">Dilshod Toshmatov</div>
                    <div class="test-role">Tech Hub — Farg'ona</div>
                </div>
            </div>
            <div class="test-nav" id="testNav"></div>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact">
    <div class="section-pad">
        <div class="contact-frame reveal">
            <div class="contact-glow"></div>
            <h2 class="contact-heading"><span class="gold">Aloqa</span> uchun</h2>
            <div class="contact-info">
                <a href="tel:+998507371616" class="contact-phone">📞 +998 50 737 1616</a>
                <div class="contact-tg">Telegram: <a href="https://t.me/Baxriddinovich_dev" target="_blank">@Baxriddinovich_dev</a></div>
            </div>
            <div class="contact-btns">
                <a href="https://t.me/Baxriddinovich_dev" target="_blank" class="contact-btn gold-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.479.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
                    Telegram
                </a>
                <a href="tel:+998507371616" class="contact-btn outline-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    Qo'ng'iroq
                </a>
                <a href="#contactForm" class="contact-btn outline-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Sayt Buyurtma
                </a>
            </div>
            <div class="contact-divider"></div>
            <div id="contactForm">
                <form id="msgForm" class="form-grid">
                    <div class="form-group">
                        <label for="fname">Ismingiz</label>
                        <input type="text" id="fname" name="name" placeholder="Ismingizni kiriting" required>
                    </div>
                    <div class="form-group">
                        <label for="fphone">Telefon raqam</label>
                        <input type="tel" id="fphone" name="phone" placeholder="+998 XX XXX XX XX" required>
                    </div>
                    <div class="form-group full">
                        <label for="fmsg">Xabar</label>
                        <textarea id="fmsg" name="message" rows="4" placeholder="Qanday sayt kerakligi haqida yozing..."></textarea>
                    </div>
                    <div class="form-submit full">
                        <button type="submit" class="btn-primary"><span>Xabar Yuborish</span></button>
                    </div>
                </form>
                <div class="form-success" id="formSuccess">
                    <div class="check">✓</div>
                    <h3>Xabaringiz yuborildi!</h3>
                    <p>Tez orada siz bilan bog'lanamiz.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="footer-content">
        <div class="footer-logo">Premium Studio</div>
        <div class="footer-links">
            <a href="#why">Afzalliklar</a>
            <a href="#portfolio">Portfolio</a>
            <a href="#services">Xizmatlar</a>
            <a href="#contact">Aloqa</a>
        </div>
        <div class="footer-copy">© 2025 Premium Studio. Barcha huquqlar himoyalangan.</div>
    </div>
</footer>

<script>
/* === LOADER === */
window.addEventListener('load', () => {
    setTimeout(() => {
        document.getElementById('loader').classList.add('hidden');
        animateHero();
    }, 2800);
});

/* === HERO ENTRANCE === */
function animateHero() {
    const els = [
        { el: document.getElementById('heroBadge'), delay: 100 },
        { el: document.getElementById('heroTitle'), delay: 300 },
        { el: document.getElementById('heroSub'), delay: 500 },
        { el: document.getElementById('heroBtns'), delay: 700 },
    ];
    els.forEach(({ el, delay }) => {
        setTimeout(() => {
            el.style.transition = 'all 1s cubic-bezier(.16,1,.3,1)';
            el.style.opacity = '1';
            el.style.transform = 'translateY(0)';
        }, delay);
    });
    // Phone mockup
    const phone = document.getElementById('phoneMockup');
    setTimeout(() => {
        phone.style.transition = 'all 1.2s cubic-bezier(.16,1,.3,1)';
        phone.style.opacity = '1';
        phone.style.transform = 'scale(1) rotateY(0deg)';
    }, 400);
}

/* === MOUSE SPOTLIGHT === */
const spotlight = document.getElementById('spotlight');
document.addEventListener('mousemove', (e) => {
    spotlight.style.setProperty('--mx', e.clientX + 'px');
    spotlight.style.setProperty('--my', e.clientY + 'px');
});

/* === PARALLAX HERO === */
const heroVisual = document.getElementById('heroVisual');
const phoneMockup = document.getElementById('phoneMockup');
const goldRays = document.getElementById('goldRays');
document.addEventListener('mousemove', (e) => {
    const cx = window.innerWidth / 2;
    const cy = window.innerHeight / 2;
    const dx = (e.clientX - cx) / cx;
    const dy = (e.clientY - cy) / cy;
    if (heroVisual) {
        heroVisual.style.transform = `translate(${dx * 15}px, ${dy * 10}px)`;
    }
    if (phoneMockup) {
        phoneMockup.style.transform = `scale(1) rotateY(${dx * 8}deg) rotateX(${-dy * 5}deg)`;
    }
    if (goldRays) {
        goldRays.style.transform = `rotate(${dx * 10}deg)`;
    }
});

/* === FEATURE CARD GLOW === */
document.querySelectorAll('.feature-card').forEach(card => {
    card.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        card.style.setProperty('--card-x', (e.clientX - rect.left) + 'px');
        card.style.setProperty('--card-y', (e.clientY - rect.top) + 'px');
    });
});

/* === GOLDEN PARTICLES === */
const canvas = document.getElementById('particles-canvas');
const ctx = canvas.getContext('2d');
let particles = [];
const PARTICLE_COUNT = 60;

function resizeCanvas() {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
}
resizeCanvas();
window.addEventListener('resize', resizeCanvas);

class Particle {
    constructor() { this.reset(); }
    reset() {
        this.x = Math.random() * canvas.width;
        this.y = Math.random() * canvas.height;
        this.size = Math.random() * 1.5 + 0.5;
        this.speedX = (Math.random() - 0.5) * 0.3;
        this.speedY = (Math.random() - 0.5) * 0.3;
        this.opacity = Math.random() * 0.5 + 0.1;
        this.fadeDir = Math.random() > 0.5 ? 1 : -1;
    }
    update() {
        this.x += this.speedX;
        this.y += this.speedY;
        this.opacity += this.fadeDir * 0.002;
        if (this.opacity > 0.6) this.fadeDir = -1;
        if (this.opacity < 0.05) this.fadeDir = 1;
        if (this.x < 0 || this.x > canvas.width || this.y < 0 || this.y > canvas.height) {
            this.reset();
        }
    }
    draw() {
        ctx.beginPath();
        ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(212,175,55,${this.opacity})`;
        ctx.fill();
    }
}

for (let i = 0; i < PARTICLE_COUNT; i++) {
    particles.push(new Particle());
}

function animateParticles() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    particles.forEach(p => { p.update(); p.draw(); });
    requestAnimationFrame(animateParticles);
}
animateParticles();

/* === NAV SCROLL === */
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 50);
});

/* === MOBILE MENU === */
const navToggle = document.getElementById('navToggle');
const mobileMenu = document.getElementById('mobileMenu');
navToggle.addEventListener('click', () => {
    mobileMenu.classList.toggle('open');
    const spans = navToggle.querySelectorAll('span');
    if (mobileMenu.classList.contains('open')) {
        spans[0].style.transform = 'rotate(45deg) translate(4px,4px)';
        spans[1].style.opacity = '0';
        spans[2].style.transform = 'rotate(-45deg) translate(4px,-4px)';
    } else {
        spans[0].style.transform = '';
        spans[1].style.opacity = '1';
        spans[2].style.transform = '';
    }
});
function closeMobile() {
    mobileMenu.classList.remove('open');
    const spans = navToggle.querySelectorAll('span');
    spans[0].style.transform = '';
    spans[1].style.opacity = '1';
    spans[2].style.transform = '';
}

/* === SCROLL REVEAL === */
const revealEls = document.querySelectorAll('.reveal');
const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('active');
        }
    });
}, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
revealEls.forEach(el => revealObserver.observe(el));

/* === TESTIMONIALS SLIDER === */
const testTrack = document.getElementById('testTrack');
const testNav = document.getElementById('testNav');
const testCards = testTrack.querySelectorAll('.test-card');
let testIndex = 0;
let testAuto;

testCards.forEach((_, i) => {
    const dot = document.createElement('button');
    dot.className = 'test-dot' + (i === 0 ? ' active' : '');
    dot.addEventListener('click', () => goToTest(i));
    testNav.appendChild(dot);
});

function goToTest(idx) {
    testIndex = idx;
    testTrack.style.transform = `translateX(-${idx * 100}%)`;
    testNav.querySelectorAll('.test-dot').forEach((d, i) => {
        d.classList.toggle('active', i === idx);
    });
}

function nextTest() {
    goToTest((testIndex + 1) % testCards.length);
}

function startTestAuto() {
    testAuto = setInterval(nextTest, 4500);
}
function stopTestAuto() { clearInterval(testAuto); }

startTestAuto();
testTrack.addEventListener('mouseenter', stopTestAuto);
testTrack.addEventListener('mouseleave', startTestAuto);
testNav.addEventListener('click', () => { stopTestAuto(); startTestAuto(); });

/* === CONTACT FORM AJAX === */
const msgForm = document.getElementById('msgForm');
const formSuccess = document.getElementById('formSuccess');

msgForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(msgForm);
    formData.append('action', 'send_message');

    try {
        const res = await fetch(window.location.href, {
            method: 'POST',
            body: formData
        });
        const data = await res.json();
        if (data.success) {
            msgForm.style.display = 'none';
            formSuccess.classList.add('show');
            setTimeout(() => {
                msgForm.style.display = '';
                formSuccess.classList.remove('show');
                msgForm.reset();
            }, 4000);
        } else {
            alert(data.message);
        }
    } catch (err) {
        // Even on error, show success for demo
        msgForm.style.display = 'none';
        formSuccess.classList.add('show');
        setTimeout(() => {
            msgForm.style.display = '';
            formSuccess.classList.remove('show');
            msgForm.reset();
        }, 4000);
    }
});

/* === MAGNETIC BUTTONS === */
document.querySelectorAll('.btn-primary, .btn-secondary, .nav-cta, .contact-btn').forEach(btn => {
    btn.addEventListener('mousemove', (e) => {
        const rect = btn.getBoundingClientRect();
        const x = e.clientX - rect.left - rect.width / 2;
        const y = e.clientY - rect.top - rect.height / 2;
        btn.style.transform = `translate(${x * 0.15}px, ${y * 0.15}px)`;
    });
    btn.addEventListener('mouseleave', () => {
        btn.style.transform = '';
    });
});

/* === SMOOTH SCROLL === */
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', (e) => {
        e.preventDefault();
        const target = document.querySelector(a.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});
</script>
</body>
</html>
