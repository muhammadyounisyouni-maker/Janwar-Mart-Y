
<!DOCTYPE html>
<html lang="en" dir="ltr" data-bs-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="robots" content="noindex">
<title>Admin — Janwar Mart</title>
<link rel="icon" href="/icons/favicon-48.png" sizes="48x48">
<link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script>
try {
    var t = localStorage.getItem('adm_theme');
    if(t) document.documentElement.setAttribute('data-bs-theme',t);
    if(localStorage.getItem('adm_sb')==='1')
        document.documentElement.classList.add('sb-collapsed');
} catch(e){}
</script>

<style>
:root {
    --g:#216B45;
    --gd:#164B33;
    --gold:#F2B705;
    --side:#0b3d1c;
    --ease:cubic-bezier(.2,.8,.2,1);
    --sbw:260px;
    --sh:0 1px 2px rgba(16,24,20,.06),0 6px 18px rgba(16,24,20,.06);
}

[data-bs-theme=dark] {
    --side:#0a120e;
    --sh:0 1px 2px rgba(0,0,0,.4),0 8px 22px rgba(0,0,0,.3);
}

html {
    scroll-behavior:smooth;
}

html.sb-collapsed {
    --sbw:76px;
}

body {
    background:var(--bs-tertiary-bg);
    -webkit-font-smoothing:antialiased;
    text-rendering:optimizeLegibility;
}

/* Smooth theme switch */
html.theming *,
html.theming *::before,
html.theming *::after {
    transition:background-color .35s var(--ease),
    color .35s var(--ease),
    border-color .35s var(--ease),
    box-shadow .35s var(--ease)!important;
}

/* Top progress bar */
#nprog {
    position:fixed;
    top:0;
    left:0;
    height:3px;
    width:0;
    background:linear-gradient(90deg,var(--gold),#ffd95a);
    z-index:2000;
    box-shadow:0 0 10px var(--gold);
    opacity:0;
    transition:width .4s var(--ease),opacity .3s;
}

#nprog.on {
    opacity:1;
}

/* Sidebar */
.sidebar {
    width:var(--sbw);
    background:linear-gradient(180deg,var(--side),color-mix(in srgb,var(--side) 82%,#000));
    color:#d7e6dc;
    position:fixed;
    inset:0 auto 0 0;
    display:flex;
    flex-direction:column;
    z-index:1040;
    overflow-y:auto;
    overflow-x:hidden;
    padding:14px 10px;
    transition:width .3s var(--ease),transform .3s var(--ease);
    scrollbar-width:thin;
    scrollbar-color:#ffffff30 transparent;
}

.sidebar::-webkit-scrollbar {
    width:6px;
}

.sidebar::-webkit-scrollbar-thumb {
    background:#ffffff30;
    border-radius:9px;
}

/* Brand */
.sidebar .brand {
    display:flex;
    gap:10px;
    align-items:center;
    color:var(--gold);
    font-weight:700;
    padding:8px 8px 14px;
    border-bottom:1px solid #ffffff1f;
    margin-bottom:6px;
    text-decoration:none;
    white-space:nowrap;
    min-height:62px;
    overflow:hidden;
}

/* Logo: same size as previous cow icon */
.sidebar .brand .blogo {
    display:block;
    width:36px !important;
    height:36px !important;
    min-width:36px !important;
    max-width:36px !important;
    min-height:36px !important;
    max-height:36px !important;
    flex:0 0 36px !important;
    object-fit:contain !important;
    border-radius:8px;
    background:#fff;
    padding:2px;
    transition:transform .3s var(--ease);
}

.sidebar .brand:hover .blogo {
    transform:rotate(-4deg) scale(1.04);
}

.sidebar .brand .brand-text {
    display:block;
    font-size:17px;
    line-height:1.2;
    white-space:nowrap;
    color:var(--gold);
}

.sidebar .brand .brand-text small {
    display:block;
    color:#a9c7b3;
    font-size:11px;
    font-weight:500;
    margin-top:3px;
}

/* Sidebar navigation */
.sidebar .grp {
    font-size:11px;
    letter-spacing:.08em;
    text-transform:uppercase;
    color:#8fb09b;
    margin:14px 10px 4px;
    white-space:nowrap;
    transition:opacity .2s;
}

.sidebar a.nv {
    position:relative;
    display:flex;
    align-items:center;
    gap:10px;
    color:#d7e6dc;
    text-decoration:none;
    padding:9px 10px;
    border-radius:10px;
    margin:1px 0;
    white-space:nowrap;
    transition:background-color .2s,transform .2s var(--ease),color .2s;
}

.sidebar a.nv:hover {
    background:#ffffff14;
    transform:translateX(3px);
}

.sidebar a.nv.on {
    background:var(--gold);
    color:var(--side);
    font-weight:700;
    box-shadow:0 6px 16px #f2b70540;
}

.sidebar a.nv:active {
    transform:scale(.98);
}

.sidebar a.nv .ic {
    width:22px;
    text-align:center;
    flex:none;
    transition:transform .25s var(--ease);
}

.sidebar a.nv:hover .ic {
    transform:scale(1.18);
}

.sidebar a.nv .bd {
    margin-left:auto;
    background:#d92d20;
    color:#fff;
    border-radius:99px;
    font-size:11px;
    min-width:20px;
    text-align:center;
    padding:0 6px;
    line-height:18px;
    animation:pop .4s var(--ease);
}

.sidebar .who {
    margin-top:auto;
    padding:12px 10px 4px;
    font-size:12px;
    color:#8fb09b;
    border-top:1px solid #ffffff1f;
    white-space:nowrap;
}

/* Collapsed sidebar */
.sb-collapsed .sidebar .tx,
.sb-collapsed .sidebar .grp,
.sb-collapsed .sidebar .who,
.sb-collapsed .sidebar .brand span,
.sb-collapsed .sidebar .bd {
    display:none;
}

.sb-collapsed .sidebar a.nv {
    justify-content:center;
    padding:10px 0;
}

.sb-collapsed .sidebar a.nv:hover {
    transform:none;
}

.sb-collapsed .sidebar .brand {
    justify-content:center;
    padding-inline:0;
}

/* Mobile overlay */
.scrim {
    position:fixed;
    inset:0;
    background:#0007;
    backdrop-filter:blur(2px);
    z-index:1035;
    opacity:0;
    pointer-events:none;
    transition:opacity .3s;
}

.scrim.on {
    opacity:1;
    pointer-events:auto;
}

.content {
    margin-left:var(--sbw);
    min-height:100vh;
    transition:margin-left .3s var(--ease);
}

/* Top bar */
.topbar {
    position:sticky;
    top:0;
    z-index:1030;
    background:color-mix(in srgb,var(--bs-body-bg) 80%,transparent);
    backdrop-filter:saturate(1.6) blur(12px);
    -webkit-backdrop-filter:saturate(1.6) blur(12px);
    border-bottom:1px solid var(--bs-border-color);
    padding:10px 16px;
    display:flex;
    gap:10px;
    align-items:center;
}

.topbar h1 {
    font-size:18px;
    margin:0;
    flex:1;
    font-weight:700;
}

.topbar .form-control {
    max-width:260px;
    border-radius:99px;
    transition:max-width .3s var(--ease),box-shadow .2s;
}

.topbar .form-control:focus {
    max-width:340px;
    box-shadow:0 0 0 .25rem rgba(33,107,69,.2);
    border-color:var(--g);
}

.topbar .btn {
    transition:transform .15s var(--ease),box-shadow .2s,background-color .2s;
}

.topbar .btn:hover {
    transform:translateY(-1px);
}

.topbar .btn:active {
    transform:scale(.96);
}

.datechip {
    font-size:12px;
    color:var(--bs-secondary-color);
    white-space:nowrap;
}

/* Page animations */
main {
    animation:rise .5s var(--ease) backwards;
}

.stagger>* {
    animation:rise .55s var(--ease) backwards;
    animation-delay:calc(var(--i,0)*45ms);
}

@keyframes rise {
    from {opacity:0;transform:translateY(14px)}
    to {opacity:1;transform:none}
}

@keyframes pop {
    0% {transform:scale(.4)}
    70% {transform:scale(1.2)}
    100% {transform:scale(1)}
}

@keyframes wave {
    0%,60%,100% {transform:rotate(0)}
    10%,30% {transform:rotate(16deg)}
    20%,40% {transform:rotate(-10deg)}
    50% {transform:rotate(8deg)}
}

.wave {
    display:inline-block;
    transform-origin:70% 70%;
    animation:wave 2.4s .6s 2;
}

@keyframes shimmer {
    to {background-position:-200% 0}
}

.hello {
    background:linear-gradient(135deg,#0b3d1c,#216B45 60%,#2c8a5a);
    color:#fff;
    border-radius:18px;
    border-bottom:3px solid var(--gold);
    box-shadow:var(--sh);
    position:relative;
    overflow:hidden;
}

.hello::after {
    content:"";
    position:absolute;
    inset:-40% -10% auto auto;
    width:260px;
    height:260px;
    border-radius:50%;
    background:radial-gradient(circle,#f2b70533,transparent 65%);
    pointer-events:none;
}

.card {
    border-radius:16px;
    border-color:var(--bs-border-color);
    box-shadow:var(--sh);
    transition:transform .3s var(--ease),box-shadow .3s var(--ease);
}

.card-header {
    background:transparent;
    border-bottom-color:var(--bs-border-color);
}

.list-group-item {
    background:transparent;
    transition:background-color .2s;
}

.list-group-item:hover {
    background:color-mix(in srgb,var(--g) 6%,transparent);
}

.kpi {
    container-type:inline-size;
    position:relative;
    overflow:hidden;
    border:1px solid var(--bs-border-color);
    border-radius:16px;
    background:var(--bs-body-bg);
    padding:14px;
    display:flex;
    gap:12px;
    align-items:center;
    text-decoration:none;
    color:inherit;
    box-shadow:var(--sh);
    transition:transform .3s var(--ease),box-shadow .3s var(--ease),border-color .2s;
}

.kpi:hover {
    transform:translateY(-4px);
    box-shadow:0 14px 28px rgba(16,24,20,.16);
    color:inherit;
    border-color:color-mix(in srgb,var(--g) 45%,var(--bs-border-color));
}

.kpi:active {
    transform:translateY(-1px) scale(.99);
}

.kpi .ki {
    width:44px;
    height:44px;
    border-radius:13px;
    display:grid;
    place-items:center;
    font-size:21px;
    background:rgba(33,107,69,.14);
    flex:none;
    transition:transform .3s var(--ease);
}

.kpi:hover .ki {
    transform:rotate(-6deg) scale(1.1);
}

.kpi b {
    display:block;
    font-size:24px;
    line-height:1.1;
    font-variant-numeric:tabular-nums;
}

.kpi span {
    font-size:12px;
    color:var(--bs-secondary-color);
}

.kpi.warn .ki {
    background:rgba(242,183,5,.2);
}

.kpi.bad .ki {
    background:rgba(217,45,32,.16);
}

.kpi b.sm {
    font-size:19px;
    padding-top:3px;
}

@container (max-width:200px) {
    .kpi svg.sp {display:none}
}

.kpi svg.sp {
    position:absolute;
    inset-inline-end:10px;
    top:10px;
    width:56px;
    height:20px;
    opacity:.6;
    pointer-events:none;
}

.thumb {
    width:48px;
    height:48px;
    object-fit:cover;
    border-radius:8px;
}

.table td,.table th {
    vertical-align:top;
}

.table>tbody>tr {
    transition:background-color .15s;
}

.table-hover>tbody>tr:hover>* {
    --bs-table-hover-bg:color-mix(in srgb,var(--g) 7%,transparent);
}

.btn {
    transition:transform .15s var(--ease),box-shadow .2s,background-color .2s,border-color .2s;
}

.btn:active {
    transform:scale(.96);
}

.btn-jm {
    background:var(--g);
    color:#fff;
}

.btn-jm:hover {
    background:var(--gd);
    color:#fff;
    box-shadow:0 6px 14px rgba(33,107,69,.35);
}

.stat {
    border:1px solid var(--bs-border-color);
    border-top:3px solid var(--gold);
    border-radius:14px;
    padding:14px;
    text-align:center;
    background:var(--bs-body-bg);
    box-shadow:var(--sh);
}

.stat b {
    display:block;
    font-size:26px;
    color:var(--g);
}

.chartbox {
    position:relative;
    min-height:170px;
}

.chartbox.loading::before {
    content:"";
    position:absolute;
    inset:0;
    border-radius:12px;
    background:linear-gradient(100deg,transparent 30%,color-mix(in srgb,var(--bs-secondary-color) 16%,transparent) 50%,transparent 70%) 0 0/200% 100%;
    animation:shimmer 1.3s linear infinite;
}

.chartbox .nodata {
    position:absolute;
    inset:0;
    display:none;
    place-items:center;
    text-align:center;
    color:var(--bs-secondary-color);
    font-size:13px;
    padding:10px;
}

.flash {
    position:fixed;
    top:68px;
    inset-inline-end:16px;
    z-index:1060;
    max-width:min(420px,calc(100vw - 32px));
    box-shadow:0 12px 30px #0003;
    animation:rise .4s var(--ease) backwards;
    transition:opacity .4s,transform .4s;
}

.flash.out {
    opacity:0;
    transform:translateY(-10px);
}

:focus-visible {
    outline:3px solid var(--gold);
    outline-offset:2px;
}

/* Responsive */
@media(max-width:991px) {
    .sidebar {
        transform:translateX(-102%);
        width:260px!important;
    }

    .sidebar.open {
        transform:none;
        box-shadow:0 0 40px #0008;
    }

    .content {
        margin-left:0!important;
    }

    .sb-collapsed .sidebar .tx,
    .sb-collapsed .sidebar .grp,
    .sb-collapsed .sidebar .who,
    .sb-collapsed .sidebar .brand span {
        display:revert;
    }

    .sb-collapsed .sidebar a.nv {
        justify-content:flex-start;
        padding:9px 10px;
    }
}

@media(prefers-reduced-motion:reduce) {
    *,*::before,*::after {
        animation-duration:.01ms!important;
        animation-delay:0ms!important;
        transition-duration:.01ms!important;
        scroll-behavior:auto!important;
    }
}
</style>
</head>

<body>
<div id="nprog"></div>

@php
$nav = [
 'Dashboard' => [['overview', '📊', 'Overview']],
 'Marketplace' => [['ads', '🐄', 'Ads'], ['orders', '🧾', 'Purchase requests'], ['sold', '✅', 'Sold / Bought report']],
 'People' => [['users', '👥', 'Users'], ['logins', '🔐', 'Login activity']],
 'Vets' => [['doctors', '🩺', 'Vet doctors'], ['consultations', '💬', 'Consultations']],
 'Money' => [['payments', '💳', 'Payments & COD']],
 'Support' => [['messages', '✉', 'Contact messages'], ['reports', '🚩', 'Ad reports'], ['disputes', '⚖', 'Disputes & meetings']],
 'System' => [['notifications', '🔔', 'Notifications'], ['audit', '📜', 'Admin log']],
];
@endphp

<div class="scrim" id="scrim"></div>

<aside class="sidebar" id="side" aria-label="Admin menu">

    <a class="brand" href="/admin">
        <img class="blogo" src="{{ asset('img/logo.png') }}" alt="Janwar Mart Logo">
        <span class="brand-text">
            Janwar Mart
            <small>Admin Console</small>
        </span>
    </a>

    @foreach($nav as $group => $items)
        <div class="grp">{{ $group }}</div>
        @foreach($items as [$k, $ic, $t])
            <a class="nv {{ $tab === $k ? 'on' : '' }}"
               title="{{ $t }}"
               href="{{ $k === 'overview' ? '/admin' : '/admin/tab/'.$k }}">
                <span class="ic">{{ $ic }}</span>
                <span class="tx">{{ $t }}</span>
                @if(!empty($badges[$k]))
                    <span class="bd">{{ $badges[$k] }}</span>
                @endif
            </a>
        @endforeach
    @endforeach

    <div class="who">
        Signed in as <b>{{ auth()->user()->name }}</b><br>
        <a href="/" target="_blank" style="color:var(--gold)">View website ↗</a>
    </div>
</aside>

<div class="content">
    <div class="topbar">
        <button class="btn btn-outline-secondary d-lg-none" id="menuBtn" aria-label="Menu">☰</button>
        <button class="btn btn-outline-secondary d-none d-lg-inline-block" id="collapseBtn" title="Collapse menu" aria-label="Collapse menu">☰</button>
        <h1>{{ $tabs[$tab] }}</h1>
        <span class="datechip d-none d-xl-block">{{ now()->format('D, d M Y') }}</span>
        <input id="qf" class="form-control form-control-sm" type="search" placeholder="Quick find in this page…  ( / )">
        <a class="btn btn-outline-secondary position-relative" href="/admin/tab/notifications" title="Notifications">
            🔔
            @if(!empty($badges['notifications']))
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $badges['notifications'] }}</span>
            @endif
        </a>
        <button class="btn btn-outline-secondary" id="themeBtn" title="Light / dark">🌓</button>
        <form method="post" action="/logout">
            @csrf
            <button class="btn btn-warning">Log out</button>
        </form>
    </div>

    @if(session('ok'))
        <div class="alert alert-success py-2 flash" role="status">✔ {{ session('ok') }}</div>
    @endif

    <main class="p-3">
        @if($errors->any())
            <div class="alert alert-danger py-2">
                @foreach($errors->all() as $e)
                    <div>⚠ {{ $e }}</div>
                @endforeach
            </div>
        @endif
        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
(function(){
    var $ = function(s,c){return(c||document).querySelector(s)},
        $$ = function(s,c){return Array.prototype.slice.call((c||document).querySelectorAll(s))};

    var root=document.documentElement,
        side=$('#side'),
        scrim=$('#scrim'),
        bar=$('#nprog');

    /* Light / dark theme */
    $('#themeBtn').onclick=function(){
        var n=root.getAttribute('data-bs-theme')==='dark'?'light':'dark';
        root.classList.add('theming');
        root.setAttribute('data-bs-theme',n);
        try{localStorage.setItem('adm_theme',n)}catch(e){}
        document.dispatchEvent(new CustomEvent('themechange'));
        setTimeout(function(){root.classList.remove('theming')},450);
    };

    /* Quick find */
    var qf=$('#qf');

    qf.oninput=function(){
        var v=this.value.toLowerCase();
        $$('main table tr').forEach(function(r){
            if(r.querySelector('th')) return;
            r.style.display=!v||r.textContent.toLowerCase().indexOf(v)>-1?'':'none';
        });
    };

    document.addEventListener('keydown',function(e){
        var t=(e.target.tagName||'').toLowerCase();
        if(e.key==='/'&&t!=='input'&&t!=='textarea'&&t!=='select'){
            e.preventDefault();
            qf.focus();
        }
        if(e.key==='Escape'){
            if(document.activeElement===qf){
                qf.value='';
                qf.oninput();
                qf.blur();
            }
            closeMenu();
        }
    });

    /* Mobile drawer and desktop collapse */
    function openMenu(){
        side.classList.add('open');
        scrim.classList.add('on');
    }

    function closeMenu(){
        side.classList.remove('open');
        scrim.classList.remove('on');
    }

    $('#menuBtn').onclick=function(){
        side.classList.contains('open')?closeMenu():openMenu();
    };

    scrim.onclick=closeMenu;

    $('#collapseBtn').onclick=function(){
        var c=root.classList.toggle('sb-collapsed');
        try{localStorage.setItem('adm_sb',c?'1':'0')}catch(e){}
    };

    /* Keep sidebar scroll position */
    try{
        var sp=sessionStorage.getItem('adm_sp');
        if(sp)side.scrollTop=+sp;
        window.addEventListener('pagehide',function(){
            sessionStorage.setItem('adm_sp',side.scrollTop);
        });
    }catch(e){}

    /* Navigation progress bar */
    var tm;

    function start(){
        bar.classList.add('on');
        bar.style.width='18%';
        clearTimeout(tm);
        var w=18;
        (function step(){
            w+=(90-w)*.12;
            bar.style.width=w+'%';
            tm=setTimeout(step,260);
        })();
    }

    function reset(){
        clearTimeout(tm);
        bar.style.width='100%';
        setTimeout(function(){
            bar.classList.remove('on');
            bar.style.width='0';
        },250);
    }

    document.addEventListener('click',function(e){
        var a=e.target.closest&&e.target.closest('a[href]');
        if(!a||e.defaultPrevented||e.metaKey||e.ctrlKey||e.shiftKey||a.target==='_blank'||a.hasAttribute('download'))return;
        var h=a.getAttribute('href');
        if(!h||h.charAt(0)==='#'||h.indexOf('javascript:')===0)return;
        start();
        closeMenu();
    });

    document.addEventListener('submit',function(e){
        if(!e.defaultPrevented)start();
    });

    window.addEventListener('pageshow',reset);

    /* Number count-up */
    var reduce=window.matchMedia&&matchMedia('(prefers-reduced-motion:reduce)').matches;

    $$('[data-count]').forEach(function(el){
        var to=+el.getAttribute('data-count')||0,
            pre=el.getAttribute('data-pre')||'';

        if((pre+to.toLocaleString('en-US')).length>8)el.classList.add('sm');
        if(reduce||!to)return;

        var t0=null,dur=900;
        el.textContent=pre+'0';

        (function f(ts){
            t0=t0||ts;
            var p=Math.min((ts-t0)/dur,1),
                v=Math.round(to*(1-Math.pow(1-p,4)));
            el.textContent=pre+v.toLocaleString('en-US');
            if(p<1)requestAnimationFrame(f);
        })(performance.now());
    });

    /* Success message fade */
    $$('.flash').forEach(function(f){
        setTimeout(function(){
            f.classList.add('out');
            setTimeout(function(){f.remove()},450);
        },4500);
        f.onclick=function(){f.remove()};
    });

})();
</script>

@stack('scripts')
</body>
</html>
