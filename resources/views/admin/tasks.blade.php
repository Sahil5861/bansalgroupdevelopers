<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Tasks | Driftwood Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="root.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
</head>
<body data-auth="required">
<aside class="sidebar" id="sidebar" aria-label="Sidebar">
  <div class="sb-brand"><a href="dashboard.html" class="brandx" style="color:var(--c-cream)"><i class="bi bi-water"></i><span><b>driftwood homes</b><small>Admin panel</small></span></a></div>
  <nav class="sb-nav">
    <div class="sb-label">Manage</div>
    <a class="sb-link" href="dashboard.html"><i class="bi bi-grid-1x2"></i>Dashboard</a>
<a class="sb-link active" href="tasks.html"><i class="bi bi-check2-square"></i>Tasks<span class="count js-open-tasks">0</span></a>
<a class="sb-link" href="components.html"><i class="bi bi-puzzle"></i>Components</a>

    <div class="sb-label">Website</div>
    <a class="sb-link" href="../index.html" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i>View website</a>
  </nav>
  <div class="sb-foot">
    <div class="sb-user"><span class="av av-lg c0 js-user-init">SK</span><div><b class="js-user-name">Admin</b><small class="js-user-role">Administrator</small></div></div>
    <button type="button" class="sb-link" data-logout><i class="bi bi-box-arrow-left"></i>Log out</button>
  </div>
</aside>
<div class="sb-overlay"></div>

<div class="main">
  <header class="topbar">
    <div class="tb-left">
      <button class="menu-btn" type="button" aria-label="Open menu"><i class="bi bi-list"></i></button>
      <h1>Tasks</h1>
    </div>
    <div class="tb-right">
      <div class="dd bell">
        <button class="btn-ico" data-dd aria-label="Notifications"><i class="bi bi-bell"></i><span class="pip"></span></button>
        <div class="dd-menu" style="min-width:300px">
          <div class="dd-head"><b>Notifications</b><small>3 new</small></div>
          <div class="notif"><i class="bi bi-chat-dots"></i><div>New inquiry from the Miller family<small>2 min ago</small></div></div>
          <div class="notif"><i class="bi bi-calendar-check"></i><div>Viewing booked for Heron Point Villa<small>1 hour ago</small></div></div>
          <div class="notif"><i class="bi bi-exclamation-circle"></i><div>Domain renewal is overdue<small>Yesterday</small></div></div>
        </div>
      </div>
      <div class="dd">
        <button class="profile-btn" data-dd aria-label="Account menu"><span class="av c1 js-user-init">SK</span><span class="nm js-user-name">Admin</span><i class="bi bi-chevron-down small-x muted"></i></button>
        <div class="dd-menu">
          <div class="dd-head"><b class="js-user-name">Admin</b><small class="js-user-email"></small></div>
          <a class="dd-item" href="tasks.html"><i class="bi bi-check2-square"></i>My tasks</a>
          <a class="dd-item" href="../index.html" target="_blank" rel="noopener"><i class="bi bi-globe2"></i>View website</a>
          <button class="dd-item danger" type="button" data-logout><i class="bi bi-box-arrow-right"></i>Log out</button>
        </div>
      </div>
    </div>
  </header>
  <main class="content">

    <div class="page-head">
      <div><h2>Task <em>board</em></h2><p>Plan the work behind your listings, inquiries and website.</p></div>
      <div class="d-flex gap-2 flex-wrap">
        <button class="btnx btnx-ghost" id="resetDemo"><i class="bi bi-arrow-repeat"></i> Reset demo</button>
        <button class="btnx js-add"><i class="bi bi-plus-lg"></i> Add task</button>
      </div>
    </div>

    <div class="tabs-x mb-3" id="tabs" role="tablist">
      <button class="tab-x active" data-tab="all">All <b>0</b></button>
      <button class="tab-x" data-tab="todo">To do <b>0</b></button>
      <button class="tab-x" data-tab="progress">In progress <b>0</b></button>
      <button class="tab-x" data-tab="review">In review <b>0</b></button>
      <button class="tab-x" data-tab="done">Done <b>0</b></button>
    </div>

    <div class="cardx mb-3" style="padding:18px">
      <div class="filters">
        <div class="fld f-search"><label class="lbl" for="q">Search</label><div class="in-wrap"><i class="bi bi-search"></i><input class="in" id="q" type="search" placeholder="Search tasks..." autocomplete="off"></div></div>
        <div class="fld "><label class="lbl" for="fPriority">Priority</label><select id="fPriority" data-cselect ><option value="">All priorities</option><option value="high" data-dot="#c0463f">High</option><option value="medium" data-dot="#d9902f">Medium</option><option value="low" data-dot="#5f8f96">Low</option></select></div>
        <div class="fld "><label class="lbl" for="fProject">Project</label><select id="fProject" data-cselect ><option value="">All projects</option><option value="Listings" data-icon="bi-house-door">Listings</option><option value="Inquiries" data-icon="bi-chat-dots">Inquiries</option><option value="Website" data-icon="bi-globe2">Website</option><option value="Marketing" data-icon="bi-megaphone">Marketing</option></select></div>
        <div class="fld "><label class="lbl" for="fAssignee">Assignee</label><select id="fAssignee" data-cselect multiple data-placeholder="Anyone"><option value="sk" data-av="SK" data-avc="1">Sahil Khan</option><option value="mb" data-av="MB" data-avc="0">Maya Brooks</option><option value="rp" data-av="RP" data-avc="2">Ravi Patel</option><option value="ec" data-av="EC" data-avc="3">Emma Cole</option></select></div>
        <div class="fld "><label class="lbl" for="fDue">Due</label><select id="fDue" data-cselect ><option value="">Any date</option><option value="overdue" data-icon="bi-exclamation-circle">Overdue</option><option value="today" data-icon="bi-calendar-event">Due today</option><option value="week" data-icon="bi-calendar-week">Next 7 days</option><option value="none" data-icon="bi-dash-circle">No due date</option></select></div>
        <div class="fld "><label class="lbl" for="fSort">Sort by</label><select id="fSort" data-cselect ><option value="due">Due date</option><option value="priority">Priority</option><option value="newest">Newest first</option></select></div>
      </div>
      <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
        <span class="small-x muted"><b id="resultCount" style="color:var(--c-navy)">0 tasks</b> <button type="button" class="btnx btnx-ghost btnx-sm ms-2" id="clearFilters" style="display:none"><i class="bi bi-x-lg"></i> Clear filters</button></span>
        <div class="view-toggle" id="viewToggle" role="group" aria-label="View"><button class="active" data-view="list" aria-label="List view"><i class="bi bi-list-ul"></i></button><button data-view="board" aria-label="Board view"><i class="bi bi-kanban"></i></button></div>
      </div>
    </div>

    <div id="taskArea">
      <div id="viewList" class="cardx list-card">
        <div class="t-head" id="listHead"><span></span><span>Task</span><span>Assignees</span><span>Priority</span><span>Status</span><span>Due</span><span></span></div>
        <div id="rows"></div>
      </div>
      <div id="viewBoard" class="board" style="display:none"></div>
    </div>

  </main>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="js/ui.js"></script>
<script src="js/store.js"></script>
<script src="js/app.js"></script>
<script src="js/taskform.js"></script>
<script src="js/tasks.js"></script>
</body>
</html>
