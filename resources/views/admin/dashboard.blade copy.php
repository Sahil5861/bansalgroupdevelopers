@extends('admin.app')
@section('section_name', 'Admin Dashboard')
@section('content')
<div class="page-head">
  <div><h2>Good to see you, <em class="js-user-first">there</em></h2><p>Here is how your listings and inquiries are doing.</p></div>
  <div class="d-flex gap-2 flex-wrap">
    <div class="seg" id="period" role="group" aria-label="Period"><button data-p="7">7 days</button><button class="active" data-p="30">30 days</button><button data-p="90">90 days</button></div>
    <button class="btnx" id="quickAdd"><i class="bi bi-plus-lg"></i> Add task</button>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-sm-6 col-xl-3"><div class="cardx stat-card"><span class="stat-ico navy"><i class="bi bi-house-door"></i></span><div><div class="stat-val" id="stList">0</div><div class="stat-lbl">Active listings</div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="cardx stat-card"><span class="stat-ico "><i class="bi bi-chat-dots"></i></span><div><div class="stat-val" id="stInq">0</div><div class="stat-lbl">Inquiries<span class="delta up"><i class="bi bi-arrow-up-short"></i><span id="stInqD">8%</span></span></div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="cardx stat-card"><span class="stat-ico sky"><i class="bi bi-calendar-check"></i></span><div><div class="stat-val" id="stView">0</div><div class="stat-lbl">Viewings booked<span class="delta up"><i class="bi bi-arrow-up-short"></i><span id="stViewD">4%</span></span></div></div></div></div>
  <div class="col-sm-6 col-xl-3"><div class="cardx stat-card"><span class="stat-ico sand"><i class="bi bi-check2-square"></i></span><div><div class="stat-val" id="stTasks">0</div><div class="stat-lbl">Open tasks<span class="delta up" id="taskPct">0% done</span></div></div></div></div>
</div>

<div class="row g-3 mb-3">
  <div class="col-xl-8"><div class="cardx">
    <div class="cardx-head"><h3>Inquiries and viewings</h3> 
      <div class="legend m-0"><span><i class="dot" style="background:#233b55"></i>Inquiries</span><span><i class="dot" style="background:#5f8f96"></i>Viewings booked</span></div></div>
    <div class="chart-box"><canvas id="lineChart" aria-label="Line chart of inquiries and viewings" role="img"></canvas></div>
  </div></div>
  <div class="col-xl-4"><div class="cardx">
    <div class="cardx-head"><h3>Listings by status</h3></div>
    <div class="chart-box sm"><canvas id="donut" aria-label="Doughnut chart of listings by status" role="img"></canvas></div>
    <div class="legend" id="donutLegend"></div>
  </div></div>
</div>

<div class="row g-3 mb-3">
  <div class="col-lg-6"><div class="cardx">
    <div class="cardx-head"><h3>Listings by town</h3></div>
    <div class="chart-box sm"><canvas id="barChart" aria-label="Bar chart of listings by town" role="img"></canvas></div>
  </div></div>
  <div class="col-lg-6"><div class="cardx">
    <div class="cardx-head"><h3>Inquiry pipeline</h3><span class="small-x muted">Share of all inquiries</span></div>
    <div id="statusBars" class="pt-2"></div>
  </div></div>
</div>

<div class="row g-3">
  <div class="col-xl-7"><div class="cardx">
    <div class="cardx-head"><h3>Recent inquiries</h3><a href="tasks.html" class="small-x fw-600">Manage follow-ups <i class="bi bi-arrow-right"></i></a></div>
    <div class="tbl-wrap"><table class="tbl"><thead><tr><th>Visitor</th><th>Property</th><th>Status</th></tr></thead><tbody id="inqBody"></tbody></table></div>
  </div></div>
  <div class="col-xl-5"><div class="cardx">
    <div class="cardx-head"><h3>Upcoming tasks</h3><a href="tasks.html" class="small-x fw-600">View all <i class="bi bi-arrow-right"></i></a></div>
    <div id="miniTasks"></div>
  </div></div>
</div>
@endsection