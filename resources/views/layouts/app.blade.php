<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('titulo') | Reparación de una Computadora</title>
<style>
:root{--navy:#102a43;--blue:#176b9b;--cyan:#28b6c7;--gold:#f5b544;--ink:#243447;--muted:#66788a;--paper:#fff;--line:#e0e8ef;--bg:#f3f7fb;--green:#198754;--red:#d9485f;--shadow:0 12px 30px rgba(16,42,67,.08)}
*{box-sizing:border-box}
html{scroll-behavior:smooth}
body{margin:0;font:15px/1.7 'Segoe UI',Arial,sans-serif;background:var(--bg);color:var(--ink)}
img{max-width:100%;height:auto}
a{color:var(--blue);text-decoration:none;transition:.2s}
a:hover{color:#0b496d}
header{background:linear-gradient(120deg,#102a43,#176b9b);color:#fff;padding:27px max(5%,calc((100% - 1400px)/2));position:relative;overflow:hidden}
header:after{content:"";position:absolute;width:240px;height:240px;border:35px solid rgba(255,255,255,.06);border-radius:50%;right:5%;top:-100px}
header h1{margin:0;font-size:clamp(22px,3vw,32px);font-weight:800;letter-spacing:.2px;color:#fff}
header small{display:block;color:#c8e9f6;font-size:14px;margin-top:4px}
nav{background:#0b2035;display:flex;flex-wrap:wrap;justify-content:center;padding:0 max(3%,calc((100% - 1400px)/2));position:sticky;top:0;z-index:20;box-shadow:0 5px 18px #102a4320}
nav a{color:#e9f5fc;padding:13px 17px;font-weight:700;font-size:13px;border-bottom:3px solid transparent}
nav a:hover,nav a:focus{background:#173b5b;color:#fff;border-bottom-color:var(--gold)}
.layout{width:min(1400px,94%);margin:28px auto 42px;display:grid;grid-template-columns:230px minmax(0,1fr) 220px;gap:22px;align-items:start}
.sidebar{background:var(--paper);border:1px solid var(--line);border-radius:16px;padding:18px;box-shadow:var(--shadow);min-width:0}
.side-title{font-size:13px;text-transform:uppercase;letter-spacing:1px;font-weight:800;color:#7890a4;margin:0 0 12px}
.site-links{list-style:none;margin:0;padding:0}
.site-links li{margin:0}
.site-links a{display:block;padding:7px 9px;border-radius:8px;font-size:13px;font-weight:600;color:#40566b}
.site-links a:hover{background:#eaf6fb;color:var(--blue)}
.site-links .group{margin-top:12px;padding:7px 9px 4px;font-size:11px;text-transform:uppercase;letter-spacing:.8px;color:#1595a8;font-weight:800}
.side-card{background:linear-gradient(145deg,#eaf7fb,#f6fbfd);border:1px solid #d7edf4;border-radius:12px;padding:14px;margin-top:16px}
.side-card strong{display:block;color:var(--navy);font-size:14px;margin-bottom:5px}
.side-card p{margin:0;color:#5d7182;font-size:13px}
.side-card .side-cta{display:inline-block;margin-top:10px;font-size:12px;font-weight:800}
main{min-width:0;background:var(--paper);padding:clamp(20px,3vw,36px);border:1px solid var(--line);border-radius:16px;box-shadow:var(--shadow);overflow-wrap:anywhere}
main h1{font-size:clamp(25px,3vw,34px);line-height:1.25;color:var(--navy);margin:0 0 15px;font-weight:800}
h2{font-size:21px;color:var(--navy);margin:28px 0 13px;padding:10px 14px;background:#edf6fb;border-left:4px solid var(--cyan);border-radius:0 9px 9px 0}
h3{font-size:18px;color:var(--blue);margin:0 0 8px}
p{margin:0 0 15px}
li{margin-bottom:7px}
.hero{background:linear-gradient(120deg,#102a43,#176b9b);color:#fff;padding:clamp(22px,4vw,40px);margin:0 0 25px;border-radius:14px;overflow:hidden}
.hero img{float:right;width:34%;margin:0 0 12px 24px}
.hero h1{color:#fff;font-size:clamp(27px,3.4vw,40px)}
.hero p{color:#d5edf7;font-size:17px}
.hero a{color:#102a43}
.boton,button,.btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;background:var(--blue);color:#fff;padding:11px 18px;font-weight:800;font-size:14px;border:0;border-radius:9px;cursor:pointer;transition:transform .18s,box-shadow .18s,background .18s;text-decoration:none}
.boton:hover,button:hover,.btn:hover{background:#0d527c;color:#fff;transform:translateY(-1px);box-shadow:0 6px 14px #176b9b25}
.boton{background:var(--gold);color:#263849}
.boton:hover{background:#e9a52d;color:#263849}
.dato{float:left;width:27%;margin:1.5%;background:#133b5b;color:#fff;padding:16px 20px;border-radius:12px}
.dato strong{font-size:32px;color:var(--gold)}
.tarjeta{float:left;width:29%;margin:1.5%;background:#fff;border:1px solid var(--line);padding:0 0 16px;border-radius:12px;overflow:hidden;box-shadow:0 5px 18px #102a4310}
.tarjeta:hover{border-color:#8ed9e4;transform:translateY(-3px)}
.tarjeta img{width:100%}
.texto{padding:0 16px}
.imagen{width:100%;border:1px solid var(--line);margin:10px 0;border-radius:10px}
.lado{float:right;width:42%;margin:0 0 15px 25px}
.ficha{background:#f0f7fb;border:1px solid #d9eaf3;padding:16px 18px;margin:15px 0;border-radius:12px;overflow:hidden}
.ficha div{float:left;width:25%;font-size:14px}
.consejo{background:#eaf8ef;border:1px solid #c7e9d2;padding:13px 17px;margin:15px 0;border-radius:10px}
.alerta{background:#fff7e3;border:1px solid #f3d38a;padding:13px 17px;margin:15px 0;border-radius:10px}
.peligro{background:#fff0f1;border:1px solid #f1c1c7;padding:13px 17px;margin:15px 0;border-radius:10px}
.aviso{background:#eaf8ef;padding:12px 17px;border:1px solid #c7e9d2;border-radius:10px;color:#17643b}
.error{background:#fff0f1;padding:12px 17px;border:1px solid #f1c1c7;border-radius:10px;color:#9e293a}
table{width:100%;border-collapse:separate;border-spacing:0;border:1px solid var(--line);border-radius:12px;overflow:hidden;margin:14px 0;background:#fff}
th{background:#102a43;color:#fff;padding:13px 12px;text-align:left;font-size:13px;white-space:nowrap}
td{border-bottom:1px solid var(--line);padding:12px;font-size:14px;vertical-align:middle}
tr:last-child td{border-bottom:0}
tbody tr:hover{background:#f5fbfd}
details{background:#f5f8fb;border:1px solid var(--line);padding:12px 16px;margin:8px 0;border-radius:9px}
summary{cursor:pointer;font-weight:700}
blockquote{margin:15px 0;padding:12px 18px;background:#eef5f9;border-left:4px solid var(--cyan);border-radius:0 9px 9px 0}
pre{background:#102a43;color:#fff;padding:14px;overflow:auto;border-radius:10px}
input,select,textarea{display:block;width:100%;max-width:100%;padding:12px 13px;margin:5px 0 16px;border:1px solid #cbd8e3;border-radius:9px;background:#fff;color:var(--ink);font:15px 'Segoe UI',Arial,sans-serif}
input:focus,select:focus,textarea:focus{outline:3px solid #28b6c733;border-color:var(--cyan)}
label{font-weight:700;color:#344d62}
footer{background:#0b2035;color:#c0d3e2;padding:34px max(5%,calc((100% - 1400px)/2));display:flex;flex-wrap:wrap;gap:28px}
footer div{flex:1 1 220px;font-size:14px}
footer h4{color:#fff;font-size:16px;margin:0 0 9px}
footer a{color:#cce7f4}
footer a:hover{color:var(--gold)}
footer p{margin:0}
.paso{border:1px solid var(--line);background:#fbfdff;padding:20px;margin:20px 0;border-radius:12px;overflow:hidden}
.paso h3{font-size:19px;color:var(--navy);margin:0 0 10px}
.num{display:inline-flex;align-items:center;justify-content:center;background:var(--gold);color:#102a43;width:36px;height:36px;font-weight:900;border-radius:10px;margin:0 10px 0 0}
.pasoimg{float:right;width:38%;margin:0 0 12px 22px;border:1px solid var(--line);background:#fff;border-radius:10px}
.paso p{margin:0 0 10px}
.paso .consejo{margin:12px 0 0}
.limpiar{clear:both}
.consulta-acciones{display:flex;flex-wrap:wrap;gap:7px;align-items:center;min-width:185px}
.consulta-acciones .accion{display:inline-flex;align-items:center;justify-content:center;padding:8px 12px;border-radius:8px;font-size:12px;font-weight:800;line-height:1.2;border:1px solid transparent;text-decoration:none;white-space:nowrap}
.accion-ver{background:#e8f5ff;color:#176b9b;border-color:#c7e5f8!important}
.accion-editar{background:#fff4dc;color:#8a5a00;border-color:#f5dfad!important}
.accion-eliminar{background:#fff0f1;color:#c3344a;border-color:#f2c8ce!important}
.accion:hover{filter:brightness(.96);transform:translateY(-1px)}
.form-eliminar{display:inline;margin:0}
.accion-eliminar{cursor:pointer}
@media(max-width:1150px){.layout{grid-template-columns:205px minmax(0,1fr);gap:18px}.sidebar-derecha{grid-column:2;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.sidebar-derecha .side-title{grid-column:1/-1}.sidebar-derecha .side-card{margin:0}}
@media(max-width:760px){header{padding:20px 5%}nav{position:relative;padding:0 2%;justify-content:flex-start}nav a{padding:11px 12px;font-size:12px}.layout{width:94%;margin:18px auto 28px;display:flex;flex-direction:column;gap:14px}.sidebar,main{width:100%;border-radius:12px}.sidebar-izquierda{order:2}.content-panel{order:1}.sidebar-derecha{order:3;display:block}.sidebar-derecha .side-card{margin-top:12px}main{padding:22px 18px}.pasoimg{float:none;width:100%;margin:0 0 12px}.lado{width:100%;float:none;margin:12px 0}.hero img{float:none;width:100%;margin:0 0 15px}.tarjeta{width:46%}.dato{width:29%;padding:12px}.ficha div{width:50%;padding:0 0 10px}table{display:block;overflow-x:auto;white-space:normal}table th,table td{min-width:105px}.consulta-acciones{min-width:0}.consulta-acciones .accion{padding:8px 10px}}
@media(max-width:520px){header h1{font-size:22px}header small{font-size:12px}nav a{width:50%;text-align:center;padding:10px 5px;border-bottom:1px solid #173b5b}main h1{font-size:25px}h2{font-size:18px}.hero{padding:20px}.hero h1{font-size:26px}.hero p{font-size:15px}.tarjeta,.dato{float:none;width:auto;margin:0 0 14px}.ficha div{width:100%}.boton,button,.btn{width:100%;text-align:center}.consulta-acciones{flex-direction:column;align-items:stretch}.consulta-acciones .accion{width:100%}.form-eliminar{display:block;width:100%}footer{padding:28px 5%}}
</style>
</head>
<body>
@include('include.header')
@include('include.navbar')
@include('include.content')
@include('include.footer')
</body>
</html>
