<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Mahalaxmi Fabrication</title>
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Teko:wght@400;500;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet"/>
<style>
:root{--bg:#0a0c0f;--surf:#111418;--card:#161b22;--bdr:#1e2530;--gold:#d4a017;--gold2:#f0c040;--wh:#f4f0e8;--mu:#7a8394;--red:#c0392b}
*{margin:0;padding:0;box-sizing:border-box}html{scroll-behavior:smooth}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--wh);overflow-x:hidden;cursor:none}
#cur{position:fixed;width:8px;height:8px;background:var(--gold);border-radius:50%;pointer-events:none;z-index:9999;transform:translate(-50%,-50%);transition:width .2s,height .2s;mix-blend-mode:difference}
#cur2{position:fixed;width:32px;height:32px;border:1px solid rgba(212,160,23,.35);border-radius:50%;pointer-events:none;z-index:9998;transform:translate(-50%,-50%);transition:left .12s,top .12s}

/* NAV */
nav{position:fixed;top:0;width:100%;z-index:500;transition:all .4s}
nav.sc{background:rgba(10,12,15,.96);backdrop-filter:blur(20px);border-bottom:1px solid rgba(212,160,23,.12)}
.ni{display:flex;align-items:center;justify-content:space-between;padding:0 5%;height:68px}
.logo{font-family:'Teko',sans-serif;font-size:1.85rem;font-weight:600;letter-spacing:3px;color:var(--wh);display:flex;align-items:center;gap:10px;cursor:pointer;text-decoration:none}
.lm{width:32px;height:32px;background:var(--gold);clip-path:polygon(50% 0%,100% 25%,100% 75%,50% 100%,0% 75%,0% 25%);display:flex;align-items:center;justify-content:center;font-size:.7rem;font-weight:700;color:#000;flex-shrink:0;animation:lmspin 14s linear infinite}
@keyframes lmspin{to{transform:rotate(360deg)}}
.logo span{color:var(--gold)}
.nl{display:flex}
.nl a{font-family:'Rajdhani',sans-serif;font-size:.88rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--mu);text-decoration:none;padding:0 18px;height:68px;display:flex;align-items:center;position:relative;transition:color .2s;cursor:pointer}
.nl a::after{content:'';position:absolute;bottom:0;left:18px;right:18px;height:2px;background:var(--gold);transform:scaleX(0);transition:transform .3s}
.nl a:hover{color:var(--wh)}.nl a:hover::after,.nl a.ac::after{transform:scaleX(1)}.nl a.ac{color:var(--wh)}

/* PAGES */
.page{display:none;min-height:100vh}.page.on{display:block}

/* HERO */
.vhero{position:relative;height:100vh;overflow:hidden;display:flex;align-items:center}
.vbg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.3}
.vfallback{position:absolute;inset:0;background:radial-gradient(ellipse at 30% 50%,#1a2540 0%,#0a0c0f 70%)}
.vov{position:absolute;inset:0;background:linear-gradient(130deg,rgba(10,12,15,.93) 0%,rgba(10,12,15,.55) 55%,rgba(10,12,15,.25) 100%)}
.vgrain{position:absolute;inset:0;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.035'/%3E%3C/svg%3E");pointer-events:none}
.hc{position:relative;z-index:2;padding:0 5%;max-width:800px}
.hkick{display:inline-flex;align-items:center;gap:10px;margin-bottom:1.5rem;opacity:0;animation:fup .8s .2s ease forwards}
.hkick span{font-family:'Rajdhani',sans-serif;font-size:.72rem;font-weight:700;letter-spacing:4px;text-transform:uppercase;color:var(--gold)}
.kl{width:36px;height:1px;background:var(--gold)}
.hh1{font-family:'Teko',sans-serif;font-size:clamp(4.5rem,11vw,9rem);line-height:.88;letter-spacing:2px;font-weight:600;opacity:0;animation:fup .8s .35s ease forwards}
.hh1 .ol{-webkit-text-stroke:1.5px var(--gold);color:transparent}
.hsub{font-size:1.05rem;font-weight:300;color:rgba(244,240,232,.6);line-height:1.85;margin-top:1.5rem;max-width:500px;opacity:0;animation:fup .8s .5s ease forwards}
.hcta{display:flex;gap:1rem;margin-top:2.5rem;flex-wrap:wrap;opacity:0;animation:fup .8s .65s ease forwards}
.bg{background:var(--gold);color:#000;padding:14px 30px;font-family:'Rajdhani',sans-serif;font-size:.88rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;border:none;cursor:pointer;position:relative;overflow:hidden;transition:all .3s;clip-path:polygon(0 0,calc(100% - 10px) 0,100% 10px,100% 100%,10px 100%,0 calc(100% - 10px))}
.bg span{position:relative;z-index:1}
.bg::after{content:'';position:absolute;inset:0;background:rgba(255,255,255,.9);transform:translateX(-100%) skewX(-18deg);transition:transform .4s}
.bg:hover::after{transform:translateX(110%) skewX(-18deg)}.bg:hover{box-shadow:0 10px 28px rgba(212,160,23,.3);transform:translateY(-2px)}
.bb{background:transparent;color:var(--wh);padding:14px 30px;font-family:'Rajdhani',sans-serif;font-size:.88rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;border:1.5px solid rgba(244,240,232,.22);cursor:pointer;transition:all .3s;clip-path:polygon(0 0,calc(100% - 10px) 0,100% 10px,100% 100%,10px 100%,0 calc(100% - 10px))}
.bb:hover{border-color:var(--gold);color:var(--gold);transform:translateY(-2px)}
.sci{position:absolute;bottom:2.5rem;left:5%;display:flex;align-items:center;gap:12px;z-index:2;opacity:0;animation:fup .8s .9s ease forwards}
.sci span{font-family:'Rajdhani',sans-serif;font-size:.7rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:var(--mu)}
.sl{width:48px;height:1px;background:var(--mu);position:relative;overflow:hidden}
.sl::after{content:'';position:absolute;inset:0;background:var(--gold);animation:la 1.8s ease-in-out infinite}
@keyframes la{0%{transform:translateX(-100%)}100%{transform:translateX(100%)}}
.hst{position:absolute;bottom:0;right:0;display:flex;z-index:2;opacity:0;animation:fup .8s 1s ease forwards}
.hs{padding:1.7rem 2.2rem;border-top:1px solid var(--bdr);border-left:1px solid var(--bdr);text-align:center;background:rgba(10,12,15,.75);backdrop-filter:blur(10px)}
.hs .n{font-family:'Teko',sans-serif;font-size:2.6rem;color:var(--gold);line-height:1;font-weight:600}
.hs .l{font-family:'Rajdhani',sans-serif;font-size:.62rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--mu);margin-top:2px}
@keyframes fup{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:translateY(0)}}

/* SECTIONS */
.sec{padding:6rem 5%}.sec.alt{background:var(--surf)}
.stag{display:inline-flex;align-items:center;gap:8px;font-family:'Rajdhani',sans-serif;font-size:.7rem;font-weight:700;letter-spacing:4px;text-transform:uppercase;color:var(--gold);margin-bottom:.6rem}
.stag::before{content:'';width:18px;height:1px;background:var(--gold)}
.sh{font-family:'Teko',sans-serif;font-size:clamp(2.2rem,4.5vw,3.4rem);font-weight:600;letter-spacing:1px;line-height:1;color:var(--wh)}
.sh span{color:var(--gold)}

/* SERVICES GRID */
.sg{display:grid;grid-template-columns:repeat(3,1fr);gap:1px;margin-top:3rem;background:var(--bdr)}
.si{background:var(--surf);padding:2.5rem 2rem;position:relative;overflow:hidden;transition:background .3s}
.si::before{content:'';position:absolute;top:0;left:0;width:2px;height:0;background:var(--gold);transition:height .4s}
.si:hover{background:var(--card)}.si:hover::before{height:100%}
.snum{font-family:'Teko',sans-serif;font-size:3.8rem;font-weight:600;color:rgba(212,160,23,.1);line-height:1;margin-bottom:1rem;transition:color .3s}
.si:hover .snum{color:rgba(212,160,23,.22)}
.sib{width:50px;height:50px;border:1px solid var(--bdr);display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:1.2rem;transition:all .3s}
.si:hover .sib{border-color:var(--gold);background:rgba(212,160,23,.07)}
.si h3{font-family:'Rajdhani',sans-serif;font-size:1.1rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--wh);margin-bottom:.7rem}
.si p{font-size:.875rem;font-weight:300;color:var(--mu);line-height:1.8}
.sarr{position:absolute;bottom:1.5rem;right:1.5rem;width:30px;height:30px;border:1px solid var(--bdr);display:flex;align-items:center;justify-content:center;font-size:.8rem;color:var(--mu);transition:all .3s}
.si:hover .sarr{border-color:var(--gold);color:var(--gold);transform:rotate(-45deg)}

/* GALLERY GRID */
.gg{display:grid;grid-template-columns:repeat(3,1fr);gap:3px;margin-top:3rem}
.gi{position:relative;overflow:hidden;cursor:pointer;background:var(--card)}
.gi:nth-child(1){grid-column:span 2;grid-row:span 2}
.gi:nth-child(5){grid-column:span 2}
.gt{width:100%;min-height:220px;height:100%;display:flex;align-items:center;justify-content:center;font-size:3.5rem;transition:transform .6s ease;position:relative;overflow:hidden}
.gi:nth-child(1) .gt{min-height:440px}
.gt-img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .6s ease}
.gi:hover .gt-img,.gi:hover .gt{transform:scale(1.06)}
.gov{position:absolute;inset:0;background:linear-gradient(to top,rgba(10,12,15,.93) 0%,rgba(10,12,15,.35) 50%,transparent 100%);opacity:0;transition:opacity .35s;display:flex;flex-direction:column;justify-content:flex-end;padding:1.5rem}
.gi:hover .gov{opacity:1}
.gov h4{font-family:'Teko',sans-serif;font-size:1.35rem;font-weight:600;letter-spacing:1px;color:var(--wh);transform:translateY(10px);transition:transform .3s}
.gi:hover .gov h4{transform:translateY(0)}
.gov p{font-size:.78rem;color:var(--mu);margin-top:3px;transform:translateY(10px);transition:transform .3s .05s}
.gi:hover .gov p{transform:translateY(0)}
.gov .gloc{display:flex;align-items:center;gap:4px;font-family:'Rajdhani',sans-serif;font-size:.7rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--gold);margin-top:5px;transform:translateY(10px);transition:transform .3s .1s}
.gi:hover .gov .gloc{transform:translateY(0)}
.gov .gexp{position:absolute;top:1rem;right:1rem;width:34px;height:34px;border:1px solid rgba(244,240,232,.18);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.85rem;color:var(--wh);transition:all .3s;transform:scale(0)}
.gi:hover .gov .gexp{transform:scale(1)}
.gov .gexp:hover{background:var(--gold);border-color:var(--gold);color:#000}

/* LIGHTBOX */
.lb{position:fixed;inset:0;background:rgba(0,0,0,.93);z-index:800;display:none;align-items:center;justify-content:center;padding:2rem;backdrop-filter:blur(6px)}
.lb.on{display:flex}
.lbox{background:var(--card);border:1px solid var(--bdr);max-width:920px;width:100%;position:relative;animation:lbin .3s ease}
@keyframes lbin{from{opacity:0;transform:scale(.94)}to{opacity:1;transform:scale(1)}}
.limg{width:100%;aspect-ratio:16/9;background:var(--surf);display:flex;align-items:center;justify-content:center;font-size:8rem;overflow:hidden;position:relative}
.limg img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.lbody{padding:1.5rem 2rem}
.lcat{font-family:'Rajdhani',sans-serif;font-size:.7rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:var(--gold);margin-bottom:.4rem}
.lbody h3{font-family:'Teko',sans-serif;font-size:1.8rem;font-weight:600;letter-spacing:1px;color:var(--wh)}
.lbody p{font-size:.9rem;color:var(--mu);line-height:1.7;margin-top:.5rem}
.lloc{display:flex;align-items:center;gap:5px;font-family:'Rajdhani',sans-serif;font-size:.72rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--mu);margin-top:.6rem}
.lclose{position:absolute;top:.8rem;right:.8rem;width:38px;height:38px;background:var(--surf);border:1px solid var(--bdr);color:var(--mu);font-size:1rem;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .2s;z-index:2}
.lclose:hover{background:var(--red);border-color:var(--red);color:#fff}

/* CONTACT */
.cgrid{display:grid;grid-template-columns:1fr 1.4fr;gap:5rem;align-items:start;max-width:1100px;margin:0 auto}
.cir{display:flex;align-items:flex-start;gap:1.2rem;padding:1.4rem 0;border-bottom:1px solid var(--bdr)}
.cir:first-child{padding-top:0}
.cib{width:42px;height:42px;border:1px solid var(--bdr);display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0;transition:all .3s}
.cir:hover .cib{border-color:var(--gold);background:rgba(212,160,23,.07)}
.cir h5{font-family:'Rajdhani',sans-serif;font-size:.7rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:var(--gold);margin-bottom:.25rem}
.cir p,.cir a{font-size:.9rem;color:var(--mu);line-height:1.6;text-decoration:none;transition:color .2s}
.cir a:hover{color:var(--gold)}
.cf{background:var(--surf);border:1px solid var(--bdr);padding:2.5rem;position:relative}
.cf::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--gold),var(--gold2))}
.cf h3{font-family:'Teko',sans-serif;font-size:2rem;font-weight:600;letter-spacing:1px;color:var(--wh);margin-bottom:1.8rem}
.fg{margin-bottom:1.1rem}
.fg label{display:block;font-family:'Rajdhani',sans-serif;font-size:.7rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--mu);margin-bottom:5px}
.fg input,.fg textarea,.fg select{width:100%;background:var(--card);border:1px solid var(--bdr);color:var(--wh);padding:11px 13px;font-family:'Inter',sans-serif;font-size:.9rem;outline:none;transition:border-color .2s}
.fg input:focus,.fg textarea:focus,.fg select:focus{border-color:var(--gold)}
.fg textarea{min-height:105px;resize:vertical}
.fg select option{background:var(--card)}
.fg2{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
.sbtn{width:100%;background:var(--gold);color:#000;padding:14px;font-family:'Rajdhani',sans-serif;font-size:1rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;border:none;cursor:pointer;transition:all .3s;position:relative;overflow:hidden;margin-top:.25rem}
.sbtn span{position:relative;z-index:1}
.sbtn::after{content:'';position:absolute;inset:0;background:rgba(255,255,255,.85);transform:translateX(-100%) skewX(-18deg);transition:transform .4s}
.sbtn:hover::after{transform:translateX(110%) skewX(-18deg)}.sbtn:hover{box-shadow:0 8px 24px rgba(212,160,23,.25)}

/* CTA STRIP */
.ctas{background:var(--gold);padding:4rem 5%;display:flex;align-items:center;justify-content:space-between;gap:2rem;flex-wrap:wrap;position:relative;overflow:hidden}
.ctas::before{content:'MAHALAXMI';position:absolute;right:-1%;top:50%;transform:translateY(-50%);font-family:'Teko',sans-serif;font-size:7rem;font-weight:700;color:rgba(0,0,0,.07);letter-spacing:5px;pointer-events:none}
.ctas h2{font-family:'Teko',sans-serif;font-size:clamp(1.8rem,3vw,2.7rem);font-weight:600;letter-spacing:2px;color:#000;position:relative}
.ctas p{font-size:.93rem;color:rgba(0,0,0,.55);margin-top:.25rem}
.bdk{background:#000;color:var(--gold);padding:14px 28px;font-family:'Rajdhani',sans-serif;font-size:.88rem;font-weight:700;letter-spacing:3px;text-transform:uppercase;border:none;cursor:pointer;transition:all .3s;white-space:nowrap}
.bdk:hover{background:#111;transform:translateY(-2px)}

/* FOOTER */
footer{background:var(--surf);border-top:1px solid var(--bdr);padding:1.8rem 5%;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.8rem}
.ftl{font-family:'Teko',sans-serif;font-size:1.5rem;font-weight:600;letter-spacing:2px;color:var(--wh)}
.ftl span{color:var(--gold)}
footer p{font-size:.8rem;color:var(--mu)}

/* ADMIN LOGIN */
#aLogin{display:none;position:fixed;inset:0;background:var(--bg);z-index:900;align-items:center;justify-content:center}
#aLogin.on{display:flex}
.alc{background:var(--surf);border:1px solid var(--bdr);padding:3rem;width:100%;max-width:420px;position:relative}
.alc::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--gold),var(--gold2))}
.alc h2{font-family:'Teko',sans-serif;font-size:2.2rem;font-weight:600;letter-spacing:2px;color:var(--wh);margin-bottom:.2rem}
.alc .sub{color:var(--mu);font-size:.84rem;margin-bottom:2rem}
.aerr{background:rgba(192,57,43,.1);border:1px solid rgba(192,57,43,.3);color:#f87171;padding:9px 12px;font-size:.84rem;margin-bottom:1rem;display:none}
.bbk{width:100%;background:transparent;border:1px solid var(--bdr);color:var(--mu);padding:11px;margin-top:.7rem;cursor:pointer;font-family:'Rajdhani',sans-serif;font-size:.85rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;transition:border-color .2s}
.bbk:hover{border-color:var(--gold);color:var(--gold)}

/* ADMIN PANEL */
#aPanel{display:none}#aPanel.on{display:block}
.apt{background:var(--surf);border-bottom:1px solid var(--bdr);padding:0 4%;height:62px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100}
.apl{font-family:'Teko',sans-serif;font-size:1.45rem;font-weight:600;letter-spacing:2px;color:var(--wh)}
.apl span{color:var(--gold)}
.alo{background:rgba(192,57,43,.1);border:1px solid rgba(192,57,43,.3);color:#f87171;padding:7px 15px;font-family:'Rajdhani',sans-serif;font-size:.8rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;cursor:pointer;transition:all .2s}
.alo:hover{background:var(--red);border-color:var(--red);color:#fff}
.ab{display:flex;min-height:calc(100vh - 62px)}
.as{width:205px;background:var(--surf);border-right:1px solid var(--bdr);padding:1.5rem 0;flex-shrink:0}
.as a{display:flex;align-items:center;gap:9px;padding:11px 1.4rem;color:var(--mu);font-family:'Rajdhani',sans-serif;font-size:.88rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;text-decoration:none;transition:all .2s;border-left:2px solid transparent;cursor:pointer}
.as a:hover,.as a.ac{color:var(--wh);background:rgba(212,160,23,.05);border-left-color:var(--gold)}
.am{flex:1;padding:2.5rem 3%}
.ads{display:none}.ads.on{display:block}
.ath{font-family:'Teko',sans-serif;font-size:2rem;font-weight:600;letter-spacing:2px;color:var(--wh);margin-bottom:1.5rem}
.sg4{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:2rem}
.sc4{background:var(--surf);border:1px solid var(--bdr);padding:1.4rem;position:relative;overflow:hidden}
.sc4::after{content:'';position:absolute;bottom:0;left:0;width:0;height:2px;background:var(--gold);transition:width .4s}
.sc4:hover::after{width:100%}
.sc4 .sn{font-family:'Teko',sans-serif;font-size:2.8rem;font-weight:600;color:var(--gold);line-height:1}
.sc4 .sl2{font-family:'Rajdhani',sans-serif;font-size:.68rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--mu);margin-top:3px}
.acard{background:var(--surf);border:1px solid var(--bdr);padding:1.5rem;margin-bottom:1.5rem}
.ach{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.2rem}
.act2{font-family:'Rajdhani',sans-serif;font-size:.85rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--wh)}
.abtn{background:var(--gold);color:#000;padding:8px 16px;font-family:'Rajdhani',sans-serif;font-size:.78rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;border:none;cursor:pointer;transition:background .2s;display:inline-flex;align-items:center;gap:4px}
.abtn:hover{background:var(--gold2)}
.at{width:100%;border-collapse:collapse;font-size:.84rem}
.at th{font-family:'Rajdhani',sans-serif;font-size:.68rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--gold);padding:10px 12px;text-align:left;border-bottom:1px solid var(--bdr)}
.at td{padding:11px 12px;border-bottom:1px solid rgba(255,255,255,.025);color:var(--wh)}
.at tr:hover td{background:rgba(212,160,23,.025)}
.bn{background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.3);color:#4ade80;font-size:.62rem;padding:2px 7px;font-family:'Rajdhani',sans-serif;letter-spacing:1px;text-transform:uppercase;font-weight:700}
.br{background:rgba(122,131,148,.07);border:1px solid rgba(122,131,148,.2);color:var(--mu);font-size:.62rem;padding:2px 7px;font-family:'Rajdhani',sans-serif;letter-spacing:1px;text-transform:uppercase;font-weight:700}
.ta{display:inline-flex;padding:4px 9px;font-family:'Rajdhani',sans-serif;font-size:.68rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;cursor:pointer;border:1px solid;transition:all .2s;gap:3px;align-items:center;background:transparent}
.tav{color:var(--gold);border-color:rgba(212,160,23,.25)}.tav:hover{background:rgba(212,160,23,.08)}
.tad{color:#f87171;border-color:rgba(192,57,43,.25)}.tad:hover{background:rgba(192,57,43,.08)}
.gg2{display:grid;grid-template-columns:repeat(auto-fill,minmax(175px,1fr));gap:1rem}
.gac{background:var(--card);border:1px solid var(--bdr);position:relative;overflow:hidden;transition:border-color .2s}
.gac:hover{border-color:rgba(212,160,23,.25)}
.gai{width:100%;aspect-ratio:4/3;background:var(--surf);display:flex;align-items:center;justify-content:center;font-size:2rem}
.gab{padding:.7rem .8rem}
.gab h5{font-family:'Rajdhani',sans-serif;font-size:.82rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:var(--wh);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.gab p{font-size:.7rem;color:var(--mu);margin-top:2px}
.gaa{position:absolute;top:5px;right:5px;display:flex;gap:3px;opacity:0;transition:opacity .2s}
.gac:hover .gaa{opacity:1}
.gaat{width:24px;height:24px;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.8rem;transition:all .2s}
.gae{background:rgba(59,130,246,.15);color:#60a5fa}.gae:hover{background:#3b82f6;color:#fff}
.gad{background:rgba(192,57,43,.15);color:#f87171}.gad:hover{background:var(--red);color:#fff}
.uf{display:none;background:var(--card);border:1px solid var(--bdr);padding:1.5rem;margin-bottom:1.5rem;animation:fup .3s ease}
.uf.on{display:block}
.ufg{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
.dz{grid-column:1/-1;border:1.5px dashed rgba(212,160,23,.2);padding:2rem;text-align:center;cursor:pointer;transition:all .2s}
.dz:hover{border-color:var(--gold);background:rgba(212,160,23,.03)}
.dz p{color:var(--mu);font-size:.86rem}.dzi{font-size:1.8rem;color:var(--gold);margin-bottom:.4rem}

.rev{opacity:0;transform:translateY(28px);transition:opacity .65s ease,transform .65s ease}
.rev.vis{opacity:1;transform:translateY(0)}
.revl{opacity:0;transform:translateX(-28px);transition:opacity .65s ease,transform .65s ease}
.revl.vis{opacity:1;transform:translateX(0)}

@media(max-width:900px){
  .sg{grid-template-columns:1fr}.gg{grid-template-columns:1fr 1fr}
  .gi:nth-child(1){grid-column:span 2;grid-row:span 1}.gi:nth-child(5){grid-column:span 2}
  .cgrid{grid-template-columns:1fr}.hst{display:none}.sg4{grid-template-columns:1fr 1fr}
  .as{display:none}
}
@media(max-width:600px){
  .nl a{padding:0 9px;font-size:.78rem;letter-spacing:1px}
  .fg2{grid-template-columns:1fr}.gg{grid-template-columns:1fr}
  .gi:nth-child(1){grid-column:span 1}.gi:nth-child(5){grid-column:span 1}
}
</style>
</head>
<body>

<div id="cur"></div><div id="cur2"></div>

<!-- NAV -->
<nav id="nav">
  <div class="ni">
    <div class="logo" onclick="goPage('home')">
      <div class="lm">M</div>Mahalaxmi <span>FAB</span>
    </div>
    <div class="nl">
      <a onclick="goPage('home')" id="nl-home" class="ac">Home</a>
      <a onclick="goPage('about')" id="nl-about">About</a>
      <a onclick="goPage('gallery')" id="nl-gallery">Gallery</a>
      <a onclick="goPage('contact')" id="nl-contact">Contact</a>
    </div>
  </div>
</nav>

<!-- ══ HOME ══ -->
<div class="page on" id="pg-home">
  <div class="vhero">
    <video class="vbg" autoplay muted loop playsinline>
      <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4"/>
    </video>
    <div class="vfallback"></div>
    <div class="vov"></div><div class="vgrain"></div>
    <div class="hc">
      <div class="hkick"><div class="kl"></div><span>Welding & Structural Fabrication — Gujarat</span></div>
      <h1 class="hh1">BUILT IN<br><span class="ol">STEEL.</span></h1>
      <p class="hsub">Gujarat's trusted name in structural welding, steel fabrication, colour coating and custom metalwork — since 2009.</p>
      <div class="hcta">
        <button class="bg" onclick="goPage('contact')"><span>Get Free Quote</span></button>
        <button class="bb" onclick="goPage('gallery')">View Projects</button>
      </div>
    </div>
    <div class="sci"><span>Scroll</span><div class="sl"></div></div>
    <div class="hst">
      <div class="hs"><div class="n">15+</div><div class="l">Years</div></div>
      <div class="hs"><div class="n">500+</div><div class="l">Projects</div></div>
      <div class="hs"><div class="n">50+</div><div class="l">Workers</div></div>
    </div>
  </div>

  <!-- SERVICES -->
  <div class="sec alt">
    <div class="rev"><div class="stag">What We Do</div><div class="sh">Core <span>Services</span></div></div>
    <div class="sg">
      <div class="si rev">
        <div class="snum">01</div><div class="sib">⚙️</div>
        <h3>Structural Welding</h3>
        <p>Heavy-duty MIG, TIG and ARC welding for industrial buildings, steel frameworks, bridges and large structural assemblies. Certified welders on every project.</p>
        <div class="sarr">→</div>
      </div>
      <div class="si rev">
        <div class="snum">02</div><div class="sib">🎨</div>
        <h3>Colour Work</h3>
        <p>Professional powder coating, epoxy painting, anti-rust treatment and colour finishing for all metalwork. All RAL colours available. Durable, weather-proof finish.</p>
        <div class="sarr">→</div>
      </div>
      <div class="si rev">
        <div class="snum">03</div><div class="sib">🔧</div>
        <h3>Repair & Maintenance</h3>
        <p>Fast, reliable repair for damaged welding joints, structural components and metalwork. Emergency on-site service available across Ahmedabad and Gujarat.</p>
        <div class="sarr">→</div>
      </div>
    </div>
  </div>

  <!-- GALLERY PREVIEW -->
  <div class="sec">
    <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:1rem" class="rev">
      <div><div class="stag">Recent Work</div><div class="sh">Project <span>Gallery</span></div></div>
      <button class="bb" onclick="goPage('gallery')" style="margin-bottom:.2rem">View All →</button>
    </div>
    <div class="gg">
      <div class="gi rev" onclick="openLb('🏗️','Industrial Steel Frame','Structural Welding · 2024','Naroda, Ahmedabad','Heavy structural steel frame for a 6000 sq ft manufacturing warehouse — precision welded throughout.')">
        <div class="gt" style="background:linear-gradient(135deg,#1a2535,#0f1520)">🏗️</div>
        <div class="gov"><div class="gexp">⤢</div><h4>Industrial Frame</h4><p>Structural Welding</p><div class="gloc">📍 Naroda, Ahmedabad</div></div>
      </div>
      <div class="gi rev" onclick="openLb('🎨','Powder Coating Finish','Colour Work · 2024','Vatva, Ahmedabad','Complete powder coating for factory gates and fencing — 40+ pieces in custom RAL colours.')">
        <div class="gt" style="background:linear-gradient(135deg,#251520,#150a0a)">🎨</div>
        <div class="gov"><div class="gexp">⤢</div><h4>Powder Coating</h4><p>Colour Work</p><div class="gloc">📍 Vatva, Ahmedabad</div></div>
      </div>
      <div class="gi rev" onclick="openLb('🚪','Custom Security Gate','Gates & Grills · 2024','Satellite, Ahmedabad','Heavy-duty decorative security gate with laser cut patterns and black powder coat finish.')">
        <div class="gt" style="background:linear-gradient(135deg,#1a1020,#0a0a15)">🚪</div>
        <div class="gov"><div class="gexp">⤢</div><h4>Security Gate</h4><p>Custom Fabrication</p><div class="gloc">📍 Satellite, Ahmedabad</div></div>
      </div>
      <div class="gi rev" onclick="openLb('🏭','Factory Platform','Industrial · 2023','Changodar, Ahmedabad','Steel mezzanine floor with staircase for a pharmaceutical factory — 2500 sq ft platform.')">
        <div class="gt" style="background:linear-gradient(135deg,#1a2015,#0f150a)">🏭</div>
        <div class="gov"><div class="gexp">⤢</div><h4>Factory Platform</h4><p>Industrial</p><div class="gloc">📍 Changodar, Ahmedabad</div></div>
      </div>
      <div class="gi rev" onclick="openLb('🔩','Roof Truss System','Structural Welding · 2023','Vadodara GIDC','Complete roof truss fabrication for a 12,000 sq ft industrial shed in Vadodara.')">
        <div class="gt" style="background:linear-gradient(135deg,#20180f,#150f08)">🔩</div>
        <div class="gov"><div class="gexp">⤢</div><h4>Roof Truss</h4><p>Structural Welding</p><div class="gloc">📍 Vadodara GIDC</div></div>
      </div>
    </div>
  </div>

  <div class="ctas rev">
    <div><h2>Start Your Project Today</h2><p>Free site visit · Free quotation · 24-hour response</p></div>
    <button class="bdk" onclick="goPage('contact')">📞 Get Free Quote</button>
  </div>
  <footer><div class="ftl">Mahalaxmi <span>Fabrication</span></div><p>© 2025 Mahalaxmi Fabrication · Ahmedabad, Gujarat</p><p>+91 98765 43210</p></footer>
</div>

<!-- ══ ABOUT ══ -->
<div class="page" id="pg-about">
  <div style="height:68px"></div>
  <div class="sec alt" style="padding-top:4rem">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:5rem;max-width:1100px;margin:0 auto;align-items:center">
      <div class="revl">
        <div class="stag">Who We Are</div>
        <div class="sh">About <span>Mahalaxmi</span><br>Fabrication</div>
        <p style="color:var(--mu);font-size:1rem;line-height:1.85;margin-top:1.2rem">Founded in 2009, Mahalaxmi Fabrication has grown from a small workshop into one of Gujarat's most trusted welding and structural fabrication companies, serving clients from Ahmedabad to Surat and beyond.</p>
        <p style="color:var(--mu);font-size:1rem;line-height:1.85;margin-top:.8rem">Our team of 50+ certified professionals brings precision, commitment and craftsmanship to every project — from a single repair job to a complete industrial structure.</p>
        <div style="display:flex;gap:1rem;margin-top:2rem;flex-wrap:wrap">
          <button class="bg" onclick="goPage('contact')"><span>Get in Touch</span></button>
          <button class="bb" onclick="goPage('gallery')">Our Projects</button>
        </div>
      </div>
      <div class="rev" style="background:var(--card);border:1px solid var(--bdr);padding:2.5rem;position:relative">
        <div style="position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,var(--gold),var(--gold2))"></div>
        <div style="font-size:4.5rem;text-align:center;margin-bottom:1.5rem">🔩</div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;text-align:center">
          <div><div style="font-family:'Teko',sans-serif;font-size:2.8rem;color:var(--gold);font-weight:600;line-height:1">15+</div><div style="font-family:'Rajdhani',sans-serif;font-size:.68rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--mu);margin-top:3px">Years Active</div></div>
          <div><div style="font-family:'Teko',sans-serif;font-size:2.8rem;color:var(--gold);font-weight:600;line-height:1">500+</div><div style="font-family:'Rajdhani',sans-serif;font-size:.68rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--mu);margin-top:3px">Projects Done</div></div>
          <div><div style="font-family:'Teko',sans-serif;font-size:2.8rem;color:var(--gold);font-weight:600;line-height:1">50+</div><div style="font-family:'Rajdhani',sans-serif;font-size:.68rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--mu);margin-top:3px">Team Members</div></div>
          <div><div style="font-family:'Teko',sans-serif;font-size:2.8rem;color:var(--gold);font-weight:600;line-height:1">100%</div><div style="font-family:'Rajdhani',sans-serif;font-size:.68rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--mu);margin-top:3px">Quality</div></div>
        </div>
      </div>
    </div>
  </div>
  <div class="ctas rev"><div><h2>Have a Project in Mind?</h2><p>Our experts are ready to help you bring it to life.</p></div><button class="bdk" onclick="goPage('contact')">📞 Contact Us</button></div>
  <footer><div class="ftl">Mahalaxmi <span>Fabrication</span></div><p>© 2025 Mahalaxmi Fabrication · Ahmedabad, Gujarat</p></footer>
</div>

<!-- ══ GALLERY ══ -->
<div class="page" id="pg-gallery">
  <div style="height:68px"></div>
  <div class="sec">
    <div class="rev" style="margin-bottom:2.5rem">
      <div class="stag">Our Work</div>
      <div class="sh">Project <span>Gallery</span></div>
      <p style="color:var(--mu);font-size:.9rem;margin-top:.5rem">Click any photo to view full details & description</p>
    </div>
    <div class="gg" id="galFull">
      <div class="gi rev" onclick="openLb('🏗️','Industrial Steel Frame','Structural Welding · 2024','Naroda, Ahmedabad','Heavy structural steel frame for a 6000 sq ft manufacturing warehouse. All joints MIG welded, inspected and certified.')">
        <div class="gt" style="background:linear-gradient(135deg,#1a2535,#0f1520)">🏗️</div>
        <div class="gov"><div class="gexp">⤢</div><h4>Industrial Frame</h4><p>Structural Welding · 2024</p><div class="gloc">📍 Naroda, Ahmedabad</div></div>
      </div>
      <div class="gi rev" onclick="openLb('🎨','Powder Coating Finish','Colour Work · 2024','Vatva, Ahmedabad','Complete powder coating for factory gates and fencing — 40+ pieces in custom RAL colours. Rust-proof epoxy primer coat applied first.')">
        <div class="gt" style="background:linear-gradient(135deg,#251520,#150a0a)">🎨</div>
        <div class="gov"><div class="gexp">⤢</div><h4>Powder Coating</h4><p>Colour Work · 2024</p><div class="gloc">📍 Vatva, Ahmedabad</div></div>
      </div>
      <div class="gi rev" onclick="openLb('🚪','Custom Security Gate','Gates & Grills · 2024','Satellite, Ahmedabad','Heavy-duty decorative security gate with laser cut geometric patterns and premium black powder coat finish.')">
        <div class="gt" style="background:linear-gradient(135deg,#1a1020,#0a0a15)">🚪</div>
        <div class="gov"><div class="gexp">⤢</div><h4>Security Gate</h4><p>Gates & Grills · 2024</p><div class="gloc">📍 Satellite, Ahmedabad</div></div>
      </div>
      <div class="gi rev" onclick="openLb('🏭','Factory Mezzanine Platform','Industrial · 2023','Changodar, Ahmedabad','Steel mezzanine floor with integrated staircase for a pharmaceutical factory. 2500 sq ft load-rated platform.')">
        <div class="gt" style="background:linear-gradient(135deg,#1a2015,#0f150a)">🏭</div>
        <div class="gov"><div class="gexp">⤢</div><h4>Factory Platform</h4><p>Industrial · 2023</p><div class="gloc">📍 Changodar, Ahmedabad</div></div>
      </div>
      <div class="gi rev" onclick="openLb('🛗','Steel Staircase','Fabrication · 2023','Gandhinagar','Custom cantilevered steel staircase with powder-coated handrail for a 4-storey commercial building.')">
        <div class="gt" style="background:linear-gradient(135deg,#15201a,#0a150f)">🛗</div>
        <div class="gov"><div class="gexp">⤢</div><h4>Steel Staircase</h4><p>Fabrication · 2023</p><div class="gloc">📍 Gandhinagar</div></div>
      </div>
      <div class="gi rev" onclick="openLb('🔩','Roof Truss System','Structural Welding · 2023','Vadodara GIDC','Complete roof truss fabrication for a 12,000 sq ft industrial shed. Designed and fabricated in-house, installed on site.')">
        <div class="gt" style="background:linear-gradient(135deg,#20180f,#150f08)">🔩</div>
        <div class="gov"><div class="gexp">⤢</div><h4>Roof Truss System</h4><p>Structural Welding · 2023</p><div class="gloc">📍 Vadodara GIDC</div></div>
      </div>
      <div class="gi rev" onclick="openLb('🏠','Window Grills Set','Repair & Maintenance · 2022','Surat','Full set of security grills for a residential complex — rust treatment, repair and fresh colour coating on 60+ windows.')">
        <div class="gt" style="background:linear-gradient(135deg,#20151a,#150a0f)">🏠</div>
        <div class="gov"><div class="gexp">⤢</div><h4>Window Grills</h4><p>Repair & Maintenance · 2022</p><div class="gloc">📍 Surat</div></div>
      </div>
      <div class="gi rev" onclick="openLb('✨','Epoxy Floor Coating','Colour Work · 2022','Rajkot','Anti-slip industrial epoxy floor coating for a 3000 sq ft machine shop. 2-coat system with hardener topcoat.')">
        <div class="gt" style="background:linear-gradient(135deg,#15201a,#0f150a)">✨</div>
        <div class="gov"><div class="gexp">⤢</div><h4>Epoxy Coating</h4><p>Colour Work · 2022</p><div class="gloc">📍 Rajkot</div></div>
      </div>
    </div>
  </div>
  <div class="ctas rev"><div><h2>Like What You See?</h2><p>Get a free quote for your project.</p></div><button class="bdk" onclick="goPage('contact')">📞 Get Free Quote</button></div>
  <footer><div class="ftl">Mahalaxmi <span>Fabrication</span></div><p>© 2025 Mahalaxmi Fabrication · Ahmedabad, Gujarat</p></footer>
</div>

<!-- ══ CONTACT ══ -->
<div class="page" id="pg-contact">
  <div style="height:68px"></div>
  <div class="sec">
    <div class="rev" style="text-align:center;margin-bottom:3.5rem">
      <div class="stag" style="justify-content:center">Reach Us</div>
      <div class="sh">Get In <span>Touch</span></div>
    </div>
    <div class="cgrid">
      <div class="revl">
        <div class="cir"><div class="cib">📍</div><div><h5>Address</h5><p>Mahalaxmi Fabrication Works<br>Near GIDC, Naroda<br>Ahmedabad – 382330, Gujarat</p></div></div>
        <div class="cir"><div class="cib">📞</div><div><h5>Phone / WhatsApp</h5><a href="tel:+919876543210">+91 98765 43210</a><br><a href="tel:+919000012345">+91 90000 12345</a></div></div>
        <div class="cir"><div class="cib">📧</div><div><h5>Email</h5><a href="mailto:info@mahalaxmifab.com">info@mahalaxmifab.com</a></div></div>
        <div class="cir"><div class="cib">🕐</div><div><h5>Working Hours</h5><p>Mon–Sat: 8:00 AM – 7:00 PM<br>Sunday: 10:00 AM – 2:00 PM</p></div></div>
        <div class="cir" style="border-bottom:none"><div class="cib">🌍</div><div><h5>Service Areas</h5><p>Ahmedabad · Gandhinagar · Vadodara<br>Surat · Rajkot · Anand & Nearby</p></div></div>
      </div>
      <div class="rev">
        <div class="cf">
          <h3>Send Enquiry</h3>
          <div class="fg2">
            <div class="fg"><label>Full Name *</label><input type="text" placeholder="Your full name"/></div>
            <div class="fg"><label>Phone *</label><input type="tel" placeholder="+91 XXXXX XXXXX"/></div>
          </div>
          <div class="fg"><label>Email</label><input type="email" placeholder="your@email.com"/></div>
          <div class="fg2">
            <div class="fg"><label>Service Required</label>
              <select><option value="">Select...</option><option>Structural Welding</option><option>Colour Work</option><option>Repair & Maintenance</option><option>Steel Fabrication</option><option>Gates & Grills</option><option>Industrial Project</option></select>
            </div>
            <div class="fg"><label>Project Location</label><input type="text" placeholder="City / Area"/></div>
          </div>
          <div class="fg"><label>Budget Range</label>
            <select><option value="">Select...</option><option>Under ₹50,000</option><option>₹50,000 – ₹2 Lakh</option><option>₹2 Lakh – ₹10 Lakh</option><option>₹10 Lakh+</option></select>
          </div>
          <div class="fg"><label>Message / Project Details</label><textarea placeholder="Describe your project requirements..."></textarea></div>
          <button class="sbtn" onclick="this.innerHTML='<span>✅ Submitted! We will contact you within 24 hours.</span>'"><span>Submit Enquiry →</span></button>
        </div>
      </div>
    </div>
  </div>
  <footer><div class="ftl">Mahalaxmi <span>Fabrication</span></div><p>© 2025 Mahalaxmi Fabrication · Ahmedabad, Gujarat</p><p>+91 98765 43210</p></footer>
</div>

<!-- LIGHTBOX -->
<div class="lb" id="lb" onclick="if(event.target===this)closeLb()">
  <div class="lbox">
    <div class="limg" id="lbImg"></div>
    <div class="lbody">
      <div class="lcat" id="lbCat"></div>
      <h3 id="lbTitle"></h3>
      <p id="lbDesc"></p>
      <div class="lloc" id="lbLoc"></div>
    </div>
    <button class="lclose" onclick="closeLb()">✕</button>
  </div>
</div>

<!-- ADMIN LOGIN -->
<div id="aLogin">
  <div class="alc">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:1.5rem">
      <div class="lm" style="animation:none;width:30px;height:30px">M</div>
      <div><h2 style="margin-bottom:0;font-size:1.8rem">Admin Login</h2><p class="sub" style="margin-bottom:0">Mahalaxmi Fabrication Panel</p></div>
    </div>
    <div class="aerr" id="aerr">❌ Invalid username or password</div>
    <div class="fg"><label>Username</label><input type="text" id="lu" placeholder="admin"/></div>
    <div class="fg"><label>Password</label><input type="password" id="lp" placeholder="••••••••" onkeydown="if(event.key==='Enter')doLogin()"/></div>
    <button class="sbtn"><span onclick="doLogin()">Login to Dashboard →</span></button>
    <button class="bbk" onclick="hideLogin()">← Back to Site</button>
  </div>
</div>

<!-- ADMIN PANEL -->
<div id="aPanel">
  <div class="apt">
    <div class="apl">Mahalaxmi <span>Admin</span></div>
    <button class="alo" onclick="doLogout()">⏻ Logout</button>
  </div>
  <div class="ab">
    <div class="as">
      <a onclick="showAdm('dash')" class="ac" id="asd">📊 Dashboard</a>
      <a onclick="showAdm('inq')" id="asi">📥 Inquiries</a>
      <a onclick="showAdm('gal')" id="asg">🖼 Gallery</a>
    </div>
    <div class="am">

      <!-- DASHBOARD -->
      <div class="ads on" id="adm-dash">
        <div class="ath">Dashboard</div>
        <div class="sg4">
          <div class="sc4"><div class="sn">12</div><div class="sl2">Total Inquiries</div></div>
          <div class="sc4"><div class="sn" style="color:#4ade80">4</div><div class="sl2">New Inquiries</div></div>
          <div class="sc4"><div class="sn">8</div><div class="sl2">Gallery Photos</div></div>
          <div class="sc4"><div class="sn">5</div><div class="sl2">Locations</div></div>
        </div>
        <div class="acard">
          <div class="ach"><div class="act2">Recent Inquiries</div><button class="abtn" onclick="showAdm('inq')">View All →</button></div>
          <table class="at">
            <thead><tr><th>Name</th><th>Phone</th><th>Service</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
              <tr><td><strong>Ramesh Patel</strong></td><td>98765 43210</td><td>Structural Welding</td><td>25 Mar</td><td><span class="bn">New</span></td><td><button class="ta tav" onclick="showAdm('inq')">View</button></td></tr>
              <tr><td><strong>Sunil Joshi</strong></td><td>90000 11111</td><td>Colour Work</td><td>24 Mar</td><td><span class="bn">New</span></td><td><button class="ta tav" onclick="showAdm('inq')">View</button></td></tr>
              <tr><td><strong>Priya Shah</strong></td><td>91234 56789</td><td>Repair</td><td>22 Mar</td><td><span class="br">Read</span></td><td><button class="ta tav" onclick="showAdm('inq')">View</button></td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- INQUIRIES -->
      <div class="ads" id="adm-inq">
        <div class="ath">All Inquiries</div>
        <div class="acard" style="padding:0;overflow:hidden">
          <div style="overflow-x:auto">
          <table class="at">
            <thead><tr><th>#</th><th>Name</th><th>Phone</th><th>Service</th><th>Location</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
              <tr><td>1</td><td><strong>Ramesh Patel</strong></td><td>98765 43210</td><td>Structural Welding</td><td>Naroda</td><td>25 Mar</td><td><span class="bn">New</span></td><td><div style="display:flex;gap:4px"><button class="ta tav">View</button><button class="ta tad">Del</button></div></td></tr>
              <tr><td>2</td><td><strong>Sunil Joshi</strong></td><td>90000 11111</td><td>Colour Work</td><td>Vatva</td><td>24 Mar</td><td><span class="bn">New</span></td><td><div style="display:flex;gap:4px"><button class="ta tav">View</button><button class="ta tad">Del</button></div></td></tr>
              <tr><td>3</td><td><strong>Priya Shah</strong></td><td>91234 56789</td><td>Repair & Maintenance</td><td>Satellite</td><td>22 Mar</td><td><span class="br">Read</span></td><td><div style="display:flex;gap:4px"><button class="ta tav">View</button><button class="ta tad">Del</button></div></td></tr>
              <tr><td>4</td><td><strong>Dinesh Kumar</strong></td><td>87654 32100</td><td>Steel Fabrication</td><td>Gandhinagar</td><td>20 Mar</td><td><span class="br">Read</span></td><td><div style="display:flex;gap:4px"><button class="ta tav">View</button><button class="ta tad">Del</button></div></td></tr>
            </tbody>
          </table>
          </div>
        </div>
      </div>

      <!-- GALLERY -->
      <div class="ads" id="adm-gal">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.2rem">
          <div class="ath" style="margin-bottom:0">Gallery Manager</div>
          <button class="abtn" onclick="document.getElementById('uf').classList.toggle('on')">+ Add Photo</button>
        </div>
        <div class="uf" id="uf">
          <div style="font-family:'Rajdhani',sans-serif;font-size:.85rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--wh);margin-bottom:1.2rem">Upload New Photo</div>
          <div class="ufg">
            <div class="dz" onclick="document.getElementById('fup').click()">
              <div class="dzi" id="dzi">📤</div>
              <p id="dzp">Click to select image (JPG, PNG — max 5MB)</p>
              <input type="file" id="fup" accept="image/*" style="display:none" onchange="document.getElementById('dzi').textContent='✅';document.getElementById('dzp').textContent=this.files[0].name"/>
            </div>
            <div class="fg"><label>Project Title</label><input type="text" placeholder="e.g. Steel Frame — Naroda"/></div>
            <div class="fg"><label>Location</label><input type="text" placeholder="City / Area"/></div>
            <div class="fg"><label>Category</label>
              <select><option>Structural Welding</option><option>Colour Work</option><option>Repair & Maintenance</option><option>Fabrication</option><option>Gates & Grills</option><option>Industrial</option></select>
            </div>
            <div class="fg" style="grid-column:1/-1"><label>Description</label><textarea placeholder="Brief project description..." style="min-height:70px"></textarea></div>
          </div>
          <button class="abtn" onclick="alert('Photo saved! (Connect to Laravel backend to persist)')">💾 Save Photo</button>
        </div>
        <div class="gg2">
          <div class="gac"><div class="gai">🏗️</div><div class="gaa"><button class="gaat gae">✏</button><button class="gaat gad">✕</button></div><div class="gab"><h5>Industrial Frame</h5><p>📍 Naroda, Ahmedabad</p></div></div>
          <div class="gac"><div class="gai">🎨</div><div class="gaa"><button class="gaat gae">✏</button><button class="gaat gad">✕</button></div><div class="gab"><h5>Powder Coating</h5><p>📍 Vatva, Ahmedabad</p></div></div>
          <div class="gac"><div class="gai">🚪</div><div class="gaa"><button class="gaat gae">✏</button><button class="gaat gad">✕</button></div><div class="gab"><h5>Security Gate</h5><p>📍 Satellite, Ahmedabad</p></div></div>
          <div class="gac"><div class="gai">🏭</div><div class="gaa"><button class="gaat gae">✏</button><button class="gaat gad">✕</button></div><div class="gab"><h5>Factory Platform</h5><p>📍 Changodar, Ahmedabad</p></div></div>
          <div class="gac"><div class="gai">🛗</div><div class="gaa"><button class="gaat gae">✏</button><button class="gaat gad">✕</button></div><div class="gab"><h5>Steel Staircase</h5><p>📍 Gandhinagar</p></div></div>
          <div class="gac"><div class="gai">🔩</div><div class="gaa"><button class="gaat gae">✏</button><button class="gaat gad">✕</button></div><div class="gab"><h5>Roof Truss</h5><p>📍 Vadodara GIDC</p></div></div>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
// Cursor
const C=document.getElementById('cur'),C2=document.getElementById('cur2');
let mx=0,my=0,cx=0,cy=0;
document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY;C.style.left=mx+'px';C.style.top=my+'px'});
setInterval(()=>{cx+=(mx-cx)*.18;cy+=(my-cy)*.18;C2.style.left=cx+'px';C2.style.top=cy+'px'},16);

// Nav scroll
window.addEventListener('scroll',()=>document.getElementById('nav').classList.toggle('sc',scrollY>50));

// Pages
function goPage(p){
  document.querySelectorAll('.page').forEach(x=>x.classList.remove('on'));
  document.getElementById('pg-'+p).classList.add('on');
  document.querySelectorAll('.nl a').forEach(x=>x.classList.remove('ac'));
  const el=document.getElementById('nl-'+p);if(el)el.classList.add('ac');
  document.getElementById('nav').style.display='';
  document.getElementById('aPanel').classList.remove('on');
  window.scrollTo(0,0);setTimeout(chkRev,120);
}

// Scroll reveal
function chkRev(){
  document.querySelectorAll('.rev,.revl').forEach(el=>{
    if(el.getBoundingClientRect().top<window.innerHeight-60)el.classList.add('vis');
  });
}
window.addEventListener('scroll',chkRev);
document.addEventListener('DOMContentLoaded',()=>setTimeout(chkRev,100));

// Lightbox
function openLb(icon,title,cat,loc,desc){
  document.getElementById('lbImg').innerHTML=`<span style="font-size:8rem">${icon}</span>`;
  document.getElementById('lbTitle').textContent=title;
  document.getElementById('lbCat').textContent=cat;
  document.getElementById('lbDesc').textContent=desc;
  document.getElementById('lbLoc').innerHTML='📍 '+loc;
  document.getElementById('lb').classList.add('on');
  document.body.style.overflow='hidden';
}
function closeLb(){document.getElementById('lb').classList.remove('on');document.body.style.overflow='';}
document.addEventListener('keydown',e=>{if(e.key==='Escape'){closeLb();hideLogin();}});

// Admin
function showAdminLogin(){document.getElementById('aLogin').classList.add('on');}
function hideLogin(){document.getElementById('aLogin').classList.remove('on');document.getElementById('aerr').style.display='none';}
function doLogin(){
  const u=document.getElementById('lu').value,p=document.getElementById('lp').value;
  if(u==='admin'&&p==='admin123'){
    hideLogin();
    document.getElementById('nav').style.display='none';
    document.querySelectorAll('.page').forEach(x=>x.classList.remove('on'));
    document.getElementById('aPanel').classList.add('on');
    showAdm('dash');
  }else{document.getElementById('aerr').style.display='block';}
}
function doLogout(){
  document.getElementById('aPanel').classList.remove('on');
  document.getElementById('nav').style.display='';
  document.getElementById('lu').value='';document.getElementById('lp').value='';
  goPage('home');
}
function showAdm(s){
  document.querySelectorAll('.ads').forEach(x=>x.classList.remove('on'));
  document.querySelectorAll('.as a').forEach(x=>x.classList.remove('ac'));
  document.getElementById('adm-'+s).classList.add('on');
  document.getElementById('as'+s.charAt(0)).classList.add('ac');
}
</script>
</body>
</html>
