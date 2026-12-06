@extends('layouts.admin')
@section('content')
@php
$s = $stats; $todo = $s['pending'] + $s['doctors_pending'] + $s['open_orders']; $h = now()->hour;
$rv = (float) $s['revenue'];
$rvTxt = $rv >= 10000000 ? 'Rs '.rtrim(rtrim(number_format($rv / 10000000, 2), '0'), '.').' Cr' : ($rv >= 100000 ? 'Rs '.rtrim(rtrim(number_format($rv / 100000, 1), '0'), '.').' Lakh' : 'Rs '.number_format($rv));
$k = fn ($i, $n, $t, $url, $c = '', $pre = '', $sp = '', $txt = '') => "<div class='col-6 col-md-4 col-xl-3 col-xxl-2'><a class='kpi $c' href='$url' ".($sp ? "data-spark='$sp'" : '')."><div class='ki'>$i</div><div>".($txt !== '' ? "<b title='Rs ".number_format((float) $n)."'>$txt</b>" : "<b data-count='$n' data-pre='$pre'>$pre".number_format((float) $n).'</b>')."<span>$t</span></div></a></div>";
@endphp
<div class="stagger">
<div class="hello p-3 p-md-4 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-3" style="--i:0">
  <div style="position:relative;z-index:1"><h2 class="h4 mb-1">{{ $h < 12 ? 'Good morning' : ($h < 18 ? 'Good afternoon' : 'Good evening') }}, {{ auth()->user()->name }} <span class="wave">👋</span></h2>
    <div class="opacity-75">{{ $todo ? "You have $todo item".($todo > 1 ? 's' : '').' waiting for your action.' : 'Everything is up to date. Nice work!' }}</div></div>
  <div class="d-flex gap-2" style="position:relative;z-index:1"><a class="btn btn-warning fw-bold" href="/admin/tab/ads">Review ads @if($s['pending'])<span class="badge text-bg-dark ms-1">{{ $s['pending'] }}</span>@endif</a><a class="btn btn-warning fw-bold" href="/admin/tab/orders">Open orders @if($s['open_orders'])<span class="badge text-bg-dark ms-1">{{ $s['open_orders'] }}</span>@endif</a></div>
</div>
<div class="row g-2 mb-3" id="kpis">
{!! $k('👥', $s['users'], 'Members', '/admin/tab/users') !!}{!! $k('🛒', $s['buyers'], 'Buyers', '/admin/tab/users') !!}{!! $k('🐄', $s['sellers'], 'Sellers', '/admin/tab/users') !!}{!! $k('🩺', $s['doctors'], 'Doctors', '/admin/tab/doctors') !!}
{!! $k('⏳', $s['pending'], 'Ads waiting approval', '/admin/tab/ads', $s['pending'] ? 'warn' : '', '', 'ads') !!}{!! $k('📢', $s['active'], 'Live on homepage', '/admin/tab/ads') !!}
{!! $k('🧾', $s['open_orders'], 'Open purchase requests', '/admin/tab/orders', $s['open_orders'] ? 'warn' : '', '', 'orders') !!}{!! $k('✅', $s['sold'], 'Animals sold (bought)', '/admin/tab/sold') !!}{!! $k('💰', $s['revenue'], 'Sales value', '/admin/tab/sold', '', 'Rs ', '', $rvTxt) !!}
{!! $k('🔑', $s['logins_today'], 'Logins / signups today', '/admin/tab/logins', '', '', 'logins') !!}{!! $k('⚠', $s['failed_today'], 'Failed logins today', '/admin/tab/logins', $s['failed_today'] ? 'bad' : '') !!}{!! $k('💵', $s['cod'], 'Cash-on-delivery orders', '/admin/tab/payments') !!}
</div>
<div class="row g-3 mb-3" style="--i:2">
  <div class="col-lg-6"><div class="card h-100"><div class="card-header fw-semibold">Activity — last 7 days</div><div class="card-body"><div class="chartbox loading"><canvas id="cAct" height="130"></canvas><div class="nodata">Charts need an internet connection</div></div></div></div></div>
  <div class="col-md-6 col-lg-3"><div class="card h-100"><div class="card-header fw-semibold">Ads by status</div><div class="card-body"><div class="chartbox loading"><canvas id="cStatus" height="170"></canvas><div class="nodata">Charts need an internet connection</div></div></div></div></div>
  <div class="col-md-6 col-lg-3"><div class="card h-100"><div class="card-header fw-semibold">By category</div><div class="card-body"><div class="chartbox loading"><canvas id="cCat" height="170"></canvas><div class="nodata">Charts need an internet connection</div></div></div></div></div>
</div>
<div class="row g-3" style="--i:3">
  <div class="col-lg-4"><div class="card h-100"><div class="card-header d-flex justify-content-between"><span class="fw-semibold">⏳ Ads to review</span><a href="/admin/tab/ads">all ›</a></div><ul class="list-group list-group-flush">
    @forelse($pendingAds as $a)<li class="list-group-item d-flex justify-content-between align-items-center gap-2"><span>@if($a->cover())<img class="thumb me-2" style="width:40px;height:32px" src="{{ $a->cover() }}" alt="">@endif<b>{{ $a->displayTitle() }}</b><br><small class="text-secondary">{{ $a->ref }} · Rs {{ number_format($a->price) }}</small></span>
      <span class="d-flex gap-1"><form method="post" action="/admin/listings/{{ $a->id }}/approve">@csrf<button class="btn btn-sm btn-jm">Approve</button></form><form method="post" action="/admin/listings/{{ $a->id }}/reject">@csrf<button class="btn btn-sm btn-outline-danger">Reject</button></form></span></li>
    @empty<li class="list-group-item text-secondary">Nothing waiting 🎉</li>@endforelse</ul></div></div>
  <div class="col-lg-4"><div class="card h-100"><div class="card-header d-flex justify-content-between"><span class="fw-semibold">🧾 Open requests & 🩺 doctors</span><a href="/admin/tab/orders">all ›</a></div><ul class="list-group list-group-flush">
    @foreach($openOrders as $o)<li class="list-group-item d-flex justify-content-between"><span><b>{{ $o->ref }}</b> <small class="text-secondary">{{ $o->name }} · Rs {{ number_format($o->total) }}</small></span><span class="badge text-bg-{{ $o->pay_status === 'confirmed' ? 'success' : 'warning' }}">{{ $o->pay_status }}</span></li>@endforeach
    @foreach($pendingDocs as $d)<li class="list-group-item d-flex justify-content-between"><span>🩺 <b>{{ $d->name }}</b> <small class="text-secondary">{{ $d->clinic }}</small></span><a class="btn btn-sm btn-outline-secondary" href="/admin/tab/doctors">Verify</a></li>@endforeach
    @if(!$openOrders->count() && !$pendingDocs->count())<li class="list-group-item text-secondary">No open requests</li>@endif</ul></div></div>
  <div class="col-lg-4"><div class="card h-100"><div class="card-header d-flex justify-content-between"><span class="fw-semibold">🔔 Recent activity</span><a href="/admin/tab/notifications">all ›</a></div><ul class="list-group list-group-flush">
    @forelse($feed as $n)<li class="list-group-item">{{ $n->icon }} @unless($n->is_read)<b>• </b>@endunless{{ $n->text }}<br><small class="text-secondary">{{ $n->created_at?->diffForHumans() }}</small></li>@empty<li class="list-group-item text-secondary">No activity yet</li>@endforelse</ul></div></div>
</div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function(){
  var d=@json($chart),G='#216B45',Y='#F2B705',B='#4f8cff',charts=[];
  var css=function(v){return getComputedStyle(document.documentElement).getPropertyValue(v).trim()};
  /* tiny trend lines inside some cards */
  document.querySelectorAll('#kpis [data-spark]').forEach(function(el){var a=d[el.getAttribute('data-spark')];if(!a||!a.length)return;
    var m=Math.max.apply(null,a)||1,w=64,h=24,p=a.map(function(v,i){return(i/(a.length-1)*w).toFixed(1)+','+(h-2-(v/m)*(h-6)).toFixed(1)}).join(' ');
    el.insertAdjacentHTML('beforeend','<svg class="sp" viewBox="0 0 '+w+' '+h+'" aria-hidden="true"><polyline points="'+p+'" fill="none" stroke="'+G+'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>')});
  /* chart.js may be blocked (offline): show a note instead of an endless shimmer */
  function done(){document.querySelectorAll('.chartbox').forEach(function(b){b.classList.remove('loading')})}
  if(!window.Chart){setTimeout(function(){document.querySelectorAll('.chartbox').forEach(function(b){b.classList.remove('loading');var n=b.querySelector('.nodata');if(n)n.style.display='grid'})},1200);return}
  Chart.defaults.font.family='system-ui,-apple-system,"Segoe UI",Roboto,sans-serif';
  Chart.defaults.animation={duration:900,easing:'easeOutQuart'};
  Chart.defaults.plugins.legend.labels.usePointStyle=true;Chart.defaults.plugins.legend.labels.boxWidth=8;
  Chart.defaults.plugins.tooltip.cornerRadius=10;Chart.defaults.plugins.tooltip.padding=10;
  function theme(){Chart.defaults.color=css('--bs-secondary-color')||'#667166';Chart.defaults.borderColor=css('--bs-border-color')||'#dfe6dc'}
  theme();
  var sum=function(a){return a.reduce(function(x,y){return x+y},0)};
  var center={id:'center',afterDraw:function(c){if(c.config.type!=='doughnut'||!c.$total)return;var a=c.chartArea,x=(a.left+a.right)/2,y=(a.top+a.bottom)/2,t=c.ctx;t.save();t.textAlign='center';t.textBaseline='middle';
    t.fillStyle=css('--bs-body-color');t.font='700 24px system-ui,sans-serif';t.fillText(c.$total,x,y-6);t.fillStyle=css('--bs-secondary-color');t.font='12px system-ui,sans-serif';t.fillText('ads',x,y+16);t.restore()}};
  var bars={borderRadius:6,borderSkipped:false,maxBarThickness:26};
  var act=new Chart(document.getElementById('cAct'),{type:'bar',data:{labels:d.labels,datasets:[Object.assign({label:'Logins & signups',data:d.logins,backgroundColor:G},bars),Object.assign({label:'Purchase requests',data:d.orders,backgroundColor:Y},bars),Object.assign({label:'New ads',data:d.ads,backgroundColor:B},bars)]},options:{responsive:true,interaction:{mode:'index',intersect:false},plugins:{legend:{position:'bottom'}},scales:{x:{grid:{display:false}},y:{beginAtZero:true,ticks:{precision:0}}}}});
  var total=sum(d.status),st=new Chart(document.getElementById('cStatus'),{type:'doughnut',data:{labels:total?['Pending','Live','Reserved','Sold']:['No ads yet'],datasets:[{data:total?d.status:[1],backgroundColor:total?[Y,'#2fb585',B,'#8e5bd9']:[css('--bs-border-color')||'#dfe6dc'],borderWidth:0,hoverOffset:8}]},options:{responsive:true,cutout:'70%',plugins:{legend:{position:'bottom'},tooltip:{enabled:!!total}}},plugins:[center]});
  st.$total=total;
  var cat=new Chart(document.getElementById('cCat'),{type:'bar',data:{labels:d.cats.labels,datasets:[Object.assign({label:'Listed',data:d.cats.listed,backgroundColor:G},bars),Object.assign({label:'Sold',data:d.cats.sold,backgroundColor:Y},bars)]},options:{responsive:true,interaction:{mode:'index',intersect:false},plugins:{legend:{position:'bottom'}},scales:{x:{grid:{display:false}},y:{beginAtZero:true,ticks:{precision:0}}}}});
  charts=[act,st,cat];done();
  document.addEventListener('themechange',function(){theme();if(!total)st.data.datasets[0].backgroundColor=[css('--bs-border-color')];charts.forEach(function(c){c.update('none')})});
})();
</script>
@endpush
