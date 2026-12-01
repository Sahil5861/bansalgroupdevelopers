/* ==========================================================
   admin/js/store.js : demo data store (saved in localStorage)
   Replace these functions with real API calls later.
   ========================================================== */
(function (w) {
  'use strict';
  var KEY = 'dw_tasks_v1';
  var D = w.UI.date;

  var Store = w.Store = {
    people: [
      { id: 'sk', name: 'Sahil Khan', init: 'SK', c: 1 },
      { id: 'mb', name: 'Maya Brooks', init: 'MB', c: 0 },
      { id: 'rp', name: 'Ravi Patel', init: 'RP', c: 2 },
      { id: 'ec', name: 'Emma Cole', init: 'EC', c: 3 }
    ],
    projects: ['Listings', 'Inquiries', 'Website', 'Marketing'],
    priorities: { low: { label: 'Low', color: '#5f8f96', cls: 'info', w: 1 }, medium: { label: 'Medium', color: '#d9902f', cls: 'warn', w: 2 }, high: { label: 'High', color: '#c0463f', cls: 'danger', w: 3 } },
    statuses: { todo: { label: 'To do', cls: '', color: '#9aabb9' }, progress: { label: 'In progress', cls: 'info', color: '#3f7db0' }, review: { label: 'In review', cls: 'warn', color: '#d9902f' }, done: { label: 'Done', cls: 'ok', color: '#3f8f6b' } },

    person: function (id) { return Store.people.filter(function (p) { return p.id === id; })[0]; },

    seed: function () {
      var t = D.today(), a = function (n) { return D.addDays(t, n); };
      return [
        { id: 1, title: 'Upload photos for Sea Glass Cottage', desc: 'Add 12 gallery images and choose the featured one.', project: 'Listings', priority: 'high', status: 'progress', assignees: ['mb'], due: a(1), urgent: true },
        { id: 2, title: 'Reply to the Miller family inquiry', desc: 'They asked about pet rules and a viewing this weekend.', project: 'Inquiries', priority: 'high', status: 'todo', assignees: ['sk'], due: a(0), urgent: true },
        { id: 3, title: 'Check price on The Dune House', desc: 'Owner revised the price. Update the listing and the SEO title.', project: 'Listings', priority: 'medium', status: 'review', assignees: ['rp', 'mb'], due: a(3), urgent: false },
        { id: 4, title: 'Write the Duck weekend guide', desc: 'Short blog post for the local guide section.', project: 'Marketing', priority: 'low', status: 'todo', assignees: ['ec'], due: a(9), urgent: false },
        { id: 5, title: 'Update About page copy', desc: 'New team photo and the 12 years milestone.', project: 'Website', priority: 'low', status: 'done', assignees: ['ec'], due: a(-2), urgent: false },
        { id: 6, title: 'Schedule viewing for Heron Point Villa', desc: 'Two buyers want Saturday morning slots.', project: 'Inquiries', priority: 'medium', status: 'progress', assignees: ['sk', 'rp'], due: a(2), urgent: false },
        { id: 7, title: 'Renew domain and SSL', desc: 'Renewal reminder from the hosting provider.', project: 'Website', priority: 'high', status: 'todo', assignees: ['sk'], due: a(-1), urgent: true },
        { id: 8, title: 'Review amenities list', desc: 'Add outdoor shower and EV charger as new features.', project: 'Listings', priority: 'low', status: 'review', assignees: ['mb'], due: a(6), urgent: false },
        { id: 9, title: 'Send the weekly newsletter', desc: 'Three new listings and one rental offer.', project: 'Marketing', priority: 'medium', status: 'done', assignees: ['ec', 'sk'], due: a(-3), urgent: false },
        { id: 10, title: 'Fix the search filter on mobile', desc: 'Bedrooms select overflows on small phones.', project: 'Website', priority: 'medium', status: 'progress', assignees: ['rp'], due: a(5), urgent: false }
      ];
    },

    load: function () {
      try {
        var raw = localStorage.getItem(KEY);
        if (raw) { return JSON.parse(raw); }
      } catch (e) { /* ignore */ }
      var s = Store.seed(); Store.save(s); return s;
    },
    save: function (list) { try { localStorage.setItem(KEY, JSON.stringify(list)); } catch (e) { /* storage may be blocked */ } },
    all: function () { return Store.load(); },
    add: function (t) {
      var list = Store.load();
      t.id = list.reduce(function (m, x) { return Math.max(m, x.id); }, 0) + 1;
      list.unshift(t); Store.save(list); return t;
    },
    update: function (id, patch) {
      var list = Store.load();
      list.forEach(function (x) { if (x.id === id) { $.extend(x, patch); } });
      Store.save(list);
    },
    remove: function (id) { Store.save(Store.load().filter(function (x) { return x.id !== id; })); },
    reset: function () { Store.save(Store.seed()); },
    upcoming: function (n) {
      return Store.load().filter(function (t) { return t.status !== 'done'; })
        .sort(function (a, b) { return (a.due || '9999') < (b.due || '9999') ? -1 : 1; }).slice(0, n);
    },
    isLate: function (t) { return t.due && t.status !== 'done' && t.due < D.today(); }
  };
})(window);
