<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Components | Driftwood Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="root.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>

<body data-auth="required">
    <aside class="sidebar" id="sidebar" aria-label="Sidebar">
        <div class="sb-brand"><a href="dashboard.html" class="brandx" style="color:var(--c-cream)"><i
                    class="bi bi-water"></i><span><b>driftwood homes</b><small>Admin panel</small></span></a></div>
        <nav class="sb-nav">
            <div class="sb-label">Manage</div>
            <a class="sb-link" href="dashboard.html"><i class="bi bi-grid-1x2"></i>Dashboard</a>
            <a class="sb-link" href="tasks.html"><i class="bi bi-check2-square"></i>Tasks<span
                    class="count js-open-tasks">0</span></a>
            <a class="sb-link active" href="components.html"><i class="bi bi-puzzle"></i>Components</a>

            <div class="sb-label">Website</div>
            <a class="sb-link" href="../index.html" target="_blank" rel="noopener"><i
                    class="bi bi-box-arrow-up-right"></i>View website</a>
        </nav>
        <div class="sb-foot">
            <div class="sb-user"><span class="av av-lg c0 js-user-init">SK</span>
                <div><b class="js-user-name">Admin</b><small class="js-user-role">Administrator</small></div>
            </div>
            <button type="button" class="sb-link" data-logout><i class="bi bi-box-arrow-left"></i>Log out</button>
        </div>
    </aside>
    <div class="sb-overlay"></div>

    <div class="main">
        <header class="topbar">
            <div class="tb-left">
                <button class="menu-btn" type="button" aria-label="Open menu"><i class="bi bi-list"></i></button>
                <h1>Components</h1>
            </div>
            <div class="tb-right">
                <div class="dd bell">
                    <button class="btn-ico" data-dd aria-label="Notifications"><i class="bi bi-bell"></i><span
                            class="pip"></span></button>
                    <div class="dd-menu" style="min-width:300px">
                        <div class="dd-head"><b>Notifications</b><small>3 new</small></div>
                        <div class="notif"><i class="bi bi-chat-dots"></i>
                            <div>New inquiry from the Miller family<small>2 min ago</small></div>
                        </div>
                        <div class="notif"><i class="bi bi-calendar-check"></i>
                            <div>Viewing booked for Heron Point Villa<small>1 hour ago</small></div>
                        </div>
                        <div class="notif"><i class="bi bi-exclamation-circle"></i>
                            <div>Domain renewal is overdue<small>Yesterday</small></div>
                        </div>
                    </div>
                </div>
                <div class="dd">
                    <button class="profile-btn" data-dd aria-label="Account menu"><span
                            class="av c1 js-user-init">SK</span><span class="nm js-user-name">Admin</span><i
                            class="bi bi-chevron-down small-x muted"></i></button>
                    <div class="dd-menu">
                        <div class="dd-head"><b class="js-user-name">Admin</b><small class="js-user-email"></small>
                        </div>
                        <a class="dd-item" href="tasks.html"><i class="bi bi-check2-square"></i>My tasks</a>
                        <a class="dd-item" href="../index.html" target="_blank" rel="noopener"><i
                                class="bi bi-globe2"></i>View website</a>
                        <button class="dd-item danger" type="button" data-logout><i
                                class="bi bi-box-arrow-right"></i>Log out</button>
                    </div>
                </div>
            </div>
        </header>
        <main class="content">

            <div class="page-head">
                <div>
                    <h2>Custom <em>components</em></h2>
                    <p>Every control here is built from scratch with jQuery and CSS, and reused across the admin.</p>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-lg-6">
                    <div class="cardx">
                        <h3 class="sect-title">Checkbox and radio</h3>
                        <p class="muted small-x">Class <b>.cx</b>. Add <b>.radio</b> or <b>.round</b> for other shapes.
                        </p>
                        <div class="d-grid gap-3 mb-3">
                            <label class="cx"><input type="checkbox" checked><span class="cx-box"><i
                                        class="bi bi-check-lg"></i></span><span>Show on homepage</span></label>
                            <label class="cx"><input type="checkbox"><span class="cx-box"><i
                                        class="bi bi-check-lg"></i></span><span>Send me weekly summaries</span></label>
                            <label class="cx round"><input type="checkbox" checked><span class="cx-box"><i
                                        class="bi bi-check-lg"></i></span><span>Round checkbox</span></label>
                            <label class="cx"><input type="checkbox" disabled><span class="cx-box"><i
                                        class="bi bi-check-lg"></i></span><span>Disabled</span></label>
                        </div>
                        <div class="d-flex flex-wrap gap-4 mb-3">
                            <label class="cx radio"><input type="radio" name="r1" checked><span
                                    class="cx-box"><i></i></span><span>For sale</span></label>
                            <label class="cx radio"><input type="radio" name="r1"><span
                                    class="cx-box"><i></i></span><span>For rent</span></label>
                        </div>
                        <pre class="codebox">&lt;label class="cx"&gt;&lt;input type="checkbox"&gt;
  &lt;span class="cx-box"&gt;&lt;i class="bi bi-check-lg"&gt;&lt;/i&gt;&lt;/span&gt;
  &lt;span&gt;Label&lt;/span&gt;&lt;/label&gt;</pre>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="cardx">
                        <h3 class="sect-title">Toggle switch</h3>
                        <p class="muted small-x">Class <b>.tg</b>. Add <b>.tg-sm</b> for a smaller one.</p>
                        <div class="d-grid gap-3 mb-3">
                            <label class="tg"><input type="checkbox" checked><span
                                    class="tg-track"></span><span>Publish listing</span></label>
                            <label class="tg"><input type="checkbox"><span class="tg-track"></span><span>Email me
                                    new inquiries</span></label>
                            <label class="tg tg-sm"><input type="checkbox" checked><span
                                    class="tg-track"></span><span>Small toggle</span></label>
                            <label class="tg"><input type="checkbox" disabled><span
                                    class="tg-track"></span><span>Disabled</span></label>
                        </div>
                        <pre class="codebox">&lt;label class="tg"&gt;&lt;input type="checkbox"&gt;
  &lt;span class="tg-track"&gt;&lt;/span&gt;&lt;span&gt;Label&lt;/span&gt;&lt;/label&gt;</pre>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="cardx">
                        <h3 class="sect-title">Inputs and validation</h3>
                        <p class="muted small-x">Wrap in <b>.fld</b>, add <b>required</b>, call
                            <b>UI.validate($form)</b>.</p>
                        <form id="valForm" novalidate>
                            <div class="fld"><label for="vn">Full name <span class="req">*</span></label>
                                <div class="in-wrap"><i class="bi bi-person"></i><input class="in"
                                        id="vn" placeholder="Your name" required></div>
                            </div>
                            <div class="fld"><label for="ve">Email <span class="req">*</span></label>
                                <div class="in-wrap"><i class="bi bi-envelope"></i><input class="in"
                                        id="ve" type="email" placeholder="you@example.com" required></div>
                            </div>
                            <div class="fld"><label for="vp">Password <span class="req">*</span></label>
                                <div class="in-wrap"><i class="bi bi-lock"></i><input class="in" id="vp"
                                        type="password" minlength="6" placeholder="At least 6 characters"
                                        required><button type="button" class="btn-ico eye" data-toggle-pass
                                        aria-label="Show password"><i class="bi bi-eye"></i></button></div>
                            </div>
                            <div class="fld"><label for="vm">Notes</label>
                                <textarea class="in" id="vm" rows="2" placeholder="Anything else?"></textarea>
                            </div>
                            <button class="btnx" type="submit">Validate form</button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="cardx">
                        <h3 class="sect-title">Custom selects</h3>
                        <p class="muted small-x">Add <b>data-cselect</b> to any select. Add <b>multiple</b> for chips,
                            <b>data-search</b> for a search box.</p>
                        <div class="fld"><label for="s1">Single select</label>
                            <select id="s1" data-cselect>
                                <option value="sale" data-icon="bi-tag">For sale</option>
                                <option value="rent" data-icon="bi-key" selected>For rent</option>
                                <option value="vac" data-icon="bi-sun">Vacation rental</option>
                            </select>
                        </div>
                        <div class="fld"><label for="s2">With coloured dots</label>
                            <select id="s2" data-cselect>
                                <option value="h" data-dot="#c0463f">High priority</option>
                                <option value="m" data-dot="#d9902f" selected>Medium priority</option>
                                <option value="l" data-dot="#5f8f96">Low priority</option>
                            </select>
                        </div>
                        <div class="fld"><label for="s3">Searchable</label>
                            <select id="s3" data-cselect data-search data-placeholder="Pick a town">
                                <option value="">Pick a town</option>
                                <option>Duck</option>
                                <option>Corolla</option>
                                <option>Nags Head</option>
                                <option>Kitty Hawk</option>
                                <option>Southern Shores</option>
                                <option>Manteo</option>
                                <option>Rodanthe</option>
                            </select>
                        </div>
                        <div class="fld mb-2"><label for="msDemo">Multiple select</label>
                            <select id="msDemo" multiple data-cselect data-placeholder="Choose amenities">
                                <option value="pool" data-icon="bi-water">Private pool</option>
                                <option value="pet" data-icon="bi-emoji-smile">Pet friendly</option>
                                <option value="park" data-icon="bi-p-square">Parking</option>
                                <option value="wifi" data-icon="bi-wifi" selected>Wi-Fi</option>
                                <option value="ev" data-icon="bi-ev-station">EV charger</option>
                                <option value="deck" data-icon="bi-house">Ocean deck</option>
                            </select>
                        </div>
                        <div class="small-x muted">Selected: <b id="msOut" style="color:var(--c-navy)">wifi</b>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="cardx">
                        <h3 class="sect-title">Date picker</h3>
                        <p class="muted small-x">Add <b>data-dpick</b> to a text input. Optional
                            <b>data-min="today"</b>.</p>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="fld"><label for="dpDemo">Any date</label><input class="in"
                                        id="dpDemo" data-dpick placeholder="Pick a date"></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="fld"><label for="dpMin">From today only</label><input
                                        class="in" id="dpMin" data-dpick data-min="today"
                                        placeholder="Pick a date"></div>
                            </div>
                        </div>
                        <div class="small-x muted mb-2">Value: <b id="dpOut" style="color:var(--c-navy)">none</b>
                        </div>
                        <pre class="codebox">var iso = $('#dpDemo').data('value');      // '2026-11-30'
$('#dpDemo').trigger('dp:set', ['2026-12-01']);
$('#dpDemo').on('dp:change', function (e, iso) {});</pre>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="cardx">
                        <h3 class="sect-title">Buttons, badges, avatars</h3>
                        <p class="muted small-x">Class names: <b>.btnx</b>, <b>.bdg</b>, <b>.av</b>.</p>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <button class="btnx">Primary</button><button class="btnx btnx-mint">Mint</button><button
                                class="btnx btnx-ghost">Ghost</button><button
                                class="btnx btnx-danger">Danger</button><button class="btnx"
                                disabled>Disabled</button><button class="btnx btnx-sm"><i class="bi bi-plus-lg"></i>
                                Small</button>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mb-3"><span class="bdg">Neutral</span><span
                                class="bdg ok">Published</span><span class="bdg warn">In review</span><span
                                class="bdg danger">Overdue</span><span class="bdg info">In progress</span><span
                                class="bdg navy">Featured</span></div>
                        <div class="av-stack"><span class="av c0">MB</span><span class="av c1">SK</span><span
                                class="av c2">RP</span><span class="av c3">EC</span><span class="av c4">+2</span>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="cardx">
                        <h3 class="sect-title">Reusable popup and toasts</h3>
                        <p class="muted small-x">One component, many uses: <b>UI.Popup.open()</b>,
                            <b>UI.Popup.confirm()</b> and <b>UI.toast()</b>. The "Add task" popup on the Tasks page is
                            built with the same function.</p>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <button class="btnx" id="demoPopup"><i class="bi bi-window"></i> Basic popup</button>
                            <button class="btnx btnx-ghost" id="demoForm"><i class="bi bi-ui-checks"></i> Form
                                popup</button>
                            <button class="btnx btnx-ghost" id="demoConfirm"><i class="bi bi-trash3"></i> Confirm
                                (danger)</button>
                            <button class="btnx btnx-ghost" id="demoSuccess"><i class="bi bi-check-circle"></i>
                                Success</button>
                            <button class="btnx btnx-ghost" id="demoStack"><i class="bi bi-layers"></i>
                                Stacked</button>
                            <button class="btnx btnx-mint" id="demoToastOk"><i class="bi bi-bell"></i> Toast</button>
                            <button class="btnx btnx-mint" id="demoToastErr"><i class="bi bi-bell"></i> Error
                                toast</button>
                        </div>
                        <pre class="codebox">UI.Popup.open({
  title: 'Add task', subtitle: 'Fill in the details', icon: 'bi-plus-lg',
  size: 'md',                  // 'sm' | 'md' | 'lg'
  form: true,                  // wraps content in a validated &lt;form&gt;
  content: '&lt;div class="fld"&gt;...&lt;/div&gt;',   // html, jQuery element or function(api)
  buttons: [
    { text: 'Cancel', variant: 'ghost' },
    { text: 'Save', variant: 'primary', submit: true }
  ],
  onSubmit: function ($form, api) { /* save, return false to keep open */ }
});

UI.Popup.confirm({ title: 'Delete?', message: '...', tone: 'danger', onConfirm: fn });</pre>
                    </div>
                </div>
            </div>

        </main>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="js/ui.js"></script>
    <script src="js/store.js"></script>
    <script src="js/app.js"></script>
    <script src="js/components.js"></script>
</body>

</html>
