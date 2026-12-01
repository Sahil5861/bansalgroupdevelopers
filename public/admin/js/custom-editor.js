/*!
 * CustomEditor v1.0
 * Reusable rich text editor for the Laravel admin panel (jQuery 3, Bootstrap 5, Bootstrap Icons).
 *
 * Usage:   <textarea name="description" class="custom-editor"
 *             data-upload-url="/admin/editor-image-upload"
 *             data-upload-directory="property"
 *             data-height="320"
 *             data-placeholder="Write something..."></textarea>
 *
 * Global defaults (optional, define BEFORE this script):
 *   window.CustomEditorConfig = { uploadUrl: '/admin/editor-image-upload', uploadDirectory: 'default', maxSizeMb: 5 };
 *
 * API:  $('#description').customEditor('getContent' | 'setContent', html | 'focus' | 'refresh' | 'destroy')
 *       CustomEditor.initAll(rootElement)   // for markup injected later (AJAX modals etc.)
 */
(function (window, document, $) {
  'use strict';

  /* =====================================================================
   * Configuration
   * ===================================================================== */
  var GLOBAL = window.CustomEditorConfig || {};
  var DEFAULTS = {
    height: 320,
    placeholder: 'Start writing\u2026',
    uploadDirectory: 'default',
    uploadField: 'image',
    responseKey: 'url',
    maxSizeMb: 5,
    maxHistory: 100
  };
  var IMAGE_EXT = /\.(jpe?g|png|webp|avif)$/i;
  var IMAGE_MIME = ['image/jpeg', 'image/png', 'image/webp', 'image/avif'];

  var FORMATS = [
    ['p', 'Paragraph'], ['h1', 'Heading 1'], ['h2', 'Heading 2'], ['h3', 'Heading 3'],
    ['h4', 'Heading 4'], ['h5', 'Heading 5'], ['h6', 'Heading 6'],
    ['blockquote', 'Blockquote'], ['pre', 'Preformatted']
  ];
  var FORMAT_LABEL = {};
  FORMATS.forEach(function (f) { FORMAT_LABEL[f[0]] = f[1]; });

  var TOOLBAR = [
    [{ cmd: 'undo', icon: 'arrow-counterclockwise', title: 'Undo (Ctrl+Z)' },
     { cmd: 'redo', icon: 'arrow-clockwise', title: 'Redo (Ctrl+Y)' }],
    [{ cmd: 'format' }],
    [{ cmd: 'bold', icon: 'type-bold', title: 'Bold (Ctrl+B)' },
     { cmd: 'italic', icon: 'type-italic', title: 'Italic (Ctrl+I)' },
     { cmd: 'underline', icon: 'type-underline', title: 'Underline (Ctrl+U)' },
     { cmd: 'strike', icon: 'type-strikethrough', title: 'Strikethrough' },
     { cmd: 'sup', icon: 'superscript', title: 'Superscript' },
     { cmd: 'sub', icon: 'subscript', title: 'Subscript' }],
    [{ cmd: 'alignLeft', icon: 'text-left', title: 'Align left' },
     { cmd: 'alignCenter', icon: 'text-center', title: 'Align center' },
     { cmd: 'alignRight', icon: 'text-right', title: 'Align right' },
     { cmd: 'alignJustify', icon: 'justify', title: 'Justify' }],
    [{ cmd: 'ol', icon: 'list-ol', title: 'Ordered list' },
     { cmd: 'ul', icon: 'list-ul', title: 'Unordered list' },
     { cmd: 'outdent', icon: 'text-indent-right', title: 'Outdent' },
     { cmd: 'indent', icon: 'text-indent-left', title: 'Indent' }],
    [{ cmd: 'link', icon: 'link-45deg', title: 'Insert / edit link (Ctrl+K)' },
     { cmd: 'unlink', icon: 'x-circle', title: 'Remove link' },
     { cmd: 'image', icon: 'image', title: 'Insert image' },
     { cmd: 'hr', icon: 'hr', title: 'Horizontal rule' }],
    [{ cmd: 'removeFormat', icon: 'eraser', title: 'Remove formatting' },
     { cmd: 'selectAll', icon: 'cursor-text', title: 'Select all' },
     { cmd: 'clear', icon: 'trash3', title: 'Clear content' }],
    [{ cmd: 'source', icon: 'code-slash', title: 'Source Code', label: 'Source Code', keep: true },
     { cmd: 'preview', icon: 'eye', title: 'Preview', label: 'Preview', keep: true }]
  ];

  /* =====================================================================
   * Helpers
   * ===================================================================== */
  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function toArray(list) { return Array.prototype.slice.call(list || []); }
  function csrfToken() {
    return $('meta[name="csrf-token"]').attr('content') || GLOBAL.csrfToken || '';
  }
  function getPath(obj, path) {
    return String(path).split('.').reduce(function (o, k) { return o != null ? o[k] : undefined; }, obj);
  }
  function rangeFromPoint(x, y) {
    if (document.caretRangeFromPoint) { return document.caretRangeFromPoint(x, y); }
    if (document.caretPositionFromPoint) {
      var p = document.caretPositionFromPoint(x, y);
      if (p) { var r = document.createRange(); r.setStart(p.offsetNode, p.offset); r.collapse(true); return r; }
    }
    return null;
  }

  /* =====================================================================
   * Client-side HTML sanitizer (defence in depth; the server is authoritative)
   * Whitelist based, parsed in an inert document (nothing executes / loads).
   * ===================================================================== */
  var BLOCK_TAGS = { p: 1, h1: 1, h2: 1, h3: 1, h4: 1, h5: 1, h6: 1, blockquote: 1, pre: 1, ul: 1, ol: 1, hr: 1 };
  var ALLOWED_ATTRS = {
    p: ['style'], h1: ['style'], h2: ['style'], h3: ['style'], h4: ['style'], h5: ['style'], h6: ['style'],
    blockquote: ['style'], pre: [], code: [], br: [], hr: [],
    strong: [], em: [], u: [], s: [], sup: [], sub: [],
    ul: [], ol: ['start'], li: ['style'],
    a: ['href', 'target', 'title'],
    img: ['src', 'alt', 'title', 'width', 'height', 'style']
  };
  var RENAME = { b: 'strong', i: 'em', strike: 's', del: 's', div: 'p' };
  var DROP_TAGS = {};
  ('script,style,iframe,object,embed,noscript,template,svg,math,form,input,textarea,select,button,' +
   'link,meta,title,head,base,applet,frame,frameset,audio,video,source,canvas,option,optgroup')
    .split(',').forEach(function (t) { DROP_TAGS[t] = 1; });
  var ALLOWED_CSS = ['text-align', 'float', 'display', 'width', 'height', 'max-width',
    'margin', 'margin-left', 'margin-right', 'margin-top', 'margin-bottom'];

  function isSafeUrl(url, imageOnly) {
    url = String(url == null ? '' : url).trim();
    if (!url) { return false; }
    // Browsers ignore whitespace/control characters inside the scheme (e.g. "java\nscript:")
    var probe = url.replace(/[\u0000-\u0020\u007f-\u009f]/g, '');
    var m = probe.match(/^([a-z][a-z0-9+.\-]*):/i);
    if (!m) { return true; } // relative URL
    var scheme = m[1].toLowerCase();
    if (imageOnly) { return scheme === 'http' || scheme === 'https'; }
    return ['http', 'https', 'mailto', 'tel'].indexOf(scheme) > -1;
  }

  function cleanStyle(style) {
    var out = [];
    String(style || '').split(';').forEach(function (decl) {
      var i = decl.indexOf(':');
      if (i < 1) { return; }
      var prop = decl.slice(0, i).trim().toLowerCase();
      var val = decl.slice(i + 1).trim();
      if (ALLOWED_CSS.indexOf(prop) < 0) { return; }
      if (!/^[a-z0-9\s.%\-]+$/i.test(val)) { return; } // no url(), quotes, parentheses, expressions
      out.push(prop + ': ' + val);
    });
    return out.join('; ');
  }

  function unwrap(el) {
    var parent = el.parentNode;
    if (!parent) { return; }
    while (el.firstChild) { parent.insertBefore(el.firstChild, el); }
    parent.removeChild(el);
  }

  /** Wrap loose text / inline nodes that sit directly in `root` into <p> elements. */
  function normalizeRoot(root) {
    var group = null;
    toArray(root.childNodes).forEach(function (n) {
      var isBlock = n.nodeType === 1 && BLOCK_TAGS[n.tagName.toLowerCase()];
      if (isBlock) { group = null; return; }
      if (n.nodeType !== 1 && n.nodeType !== 3) { root.removeChild(n); return; }
      if (n.nodeType === 3 && !n.nodeValue.trim() && !group) { root.removeChild(n); return; }
      if (!group) {
        group = root.ownerDocument.createElement('p');
        root.insertBefore(group, n);
      }
      group.appendChild(n);
    });
  }

  function sanitizeHtml(html) {
    var doc = new DOMParser().parseFromString('<!doctype html><body>' + (html || ''), 'text/html');
    var body = doc.body;

    toArray(body.querySelectorAll('*')).forEach(function (el) {
      if (!body.contains(el)) { return; }
      var tag = el.tagName.toLowerCase();
      if (DROP_TAGS[tag]) { el.parentNode.removeChild(el); return; }

      var target = RENAME[tag] || tag;
      var allowed = ALLOWED_ATTRS[target];
      if (!allowed) { unwrap(el); return; }

      toArray(el.attributes).forEach(function (attr) {
        var name = attr.name.toLowerCase();
        if (allowed.indexOf(name) < 0 || /^on/.test(name)) { el.removeAttribute(attr.name); return; }
        var val = attr.value;
        if (name === 'href' && !isSafeUrl(val, false)) { el.removeAttribute(attr.name); }
        else if (name === 'src' && !isSafeUrl(val, true)) { el.removeAttribute(attr.name); }
        else if (name === 'target' && val !== '_blank') { el.removeAttribute(attr.name); }
        else if ((name === 'width' || name === 'height' || name === 'start') && !/^\d+%?$/.test(val)) { el.removeAttribute(attr.name); }
        else if (name === 'style') {
          var cs = cleanStyle(val);
          if (cs) { el.setAttribute('style', cs); } else { el.removeAttribute('style'); }
        }
      });

      if (target === 'a' && !el.hasAttribute('href')) { unwrap(el); return; }
      if (target === 'img' && !el.hasAttribute('src')) { el.parentNode.removeChild(el); return; }
      if (target === 'a' && el.getAttribute('target') === '_blank') { el.setAttribute('rel', 'noopener noreferrer'); }

      if (target !== tag) {
        var repl = doc.createElement(target);
        toArray(el.attributes).forEach(function (a) { repl.setAttribute(a.name, a.value); });
        while (el.firstChild) { repl.appendChild(el.firstChild); }
        el.parentNode.replaceChild(repl, el);
      }
    });

    normalizeRoot(body);
    return body.innerHTML;
  }

  function isBlankHtml(html) {
    var doc = new DOMParser().parseFromString('<!doctype html><body>' + (html || ''), 'text/html');
    return !doc.body.textContent.trim() && !doc.body.querySelector('img,hr');
  }

  function htmlStats(html) {
    var doc = new DOMParser().parseFromString('<!doctype html><body>' + (html || ''), 'text/html');
    var els = toArray(doc.body.querySelectorAll('*')), attrs = 0;
    els.forEach(function (e) { attrs += e.attributes.length; });
    return { els: els.length, attrs: attrs };
  }

  function prettyHtml(html) {
    return String(html || '')
      .replace(/<(ul|ol)([^>]*)>/gi, '<$1$2>\n')
      .replace(/<\/(p|h[1-6]|ul|ol|li|blockquote|pre)>/gi, '</$1>\n')
      .replace(/<hr\s*\/?>/gi, '<hr>\n')
      .replace(/\n{2,}/g, '\n')
      .trim();
  }

  /* =====================================================================
   * Editor
   * ===================================================================== */
  var uid = 0;

  function Editor($ta) {
    this.id = ++uid;
    this.ns = '.ce' + this.id;
    this.$ta = $ta;
    this.opts = this.readOptions();
    this.mode = 'visual';
    this.history = [];
    this.hIndex = -1;
    this.range = null;
    this.linkRange = null;
    this.editingLink = null;
    this.activeImg = null;
    this.uploading = false;
    this.timer = null;
    this.statusTimer = null;
    this.lastValue = null;

    this.build();
    this.bind();
    this.setContent(this.$ta.val(), true);
    $ta.data('customEditor', this);
  }

  Editor.prototype.readOptions = function () {
    var d = this.$ta.data();
    return {
      height: parseInt(d.height, 10) || GLOBAL.height || DEFAULTS.height,
      placeholder: d.placeholder || this.$ta.attr('placeholder') || GLOBAL.placeholder || DEFAULTS.placeholder,
      uploadUrl: d.uploadUrl || GLOBAL.uploadUrl || '',
      uploadDirectory: d.uploadDirectory || GLOBAL.uploadDirectory || DEFAULTS.uploadDirectory,
      uploadField: d.uploadField || GLOBAL.uploadField || DEFAULTS.uploadField,
      responseKey: d.responseKey || GLOBAL.responseKey || DEFAULTS.responseKey,
      maxSizeMb: parseFloat(d.maxSize) || GLOBAL.maxSizeMb || DEFAULTS.maxSizeMb
    };
  };

  /* ---------- DOM construction ---------- */
  Editor.prototype.toolbarHtml = function () {
    var html = '';
    TOOLBAR.forEach(function (group) {
      html += '<div class="ce-group" role="group">';
      group.forEach(function (b) {
        if (b.cmd === 'format') {
          html += '<div class="ce-dropdown">' +
            '<button type="button" class="ce-btn ce-btn-select" data-cmd="format" title="Block format" aria-haspopup="true" aria-expanded="false">' +
            '<span class="ce-format-label">Paragraph</span><i class="bi bi-chevron-down" aria-hidden="true"></i></button>' +
            '<div class="ce-menu" role="menu" hidden>';
          FORMATS.forEach(function (f) {
            html += '<button type="button" role="menuitem" data-format="' + f[0] + '">' + f[1] + '</button>';
          });
          html += '</div></div>';
          return;
        }
        html += '<button type="button" class="ce-btn' + (b.label ? ' ce-btn-text' : '') + '" data-cmd="' + b.cmd + '"' +
          (b.keep ? ' data-keep="1"' : '') + ' title="' + esc(b.title) + '" aria-label="' + esc(b.title) + '">' +
          '<i class="bi bi-' + b.icon + '" aria-hidden="true"></i>' +
          (b.label ? '<span class="ce-btn-label">' + esc(b.label) + '</span>' : '') + '</button>';
      });
      html += '</div>';
    });
    return html;
  };

  Editor.prototype.build = function () {
    var id = this.id, o = this.opts;
    var imgbar =
      '<div class="ce-imgbar" hidden role="toolbar" aria-label="Image options">' +
        '<button type="button" class="ce-btn" data-img="left" title="Align image left"><i class="bi bi-text-left" aria-hidden="true"></i></button>' +
        '<button type="button" class="ce-btn" data-img="center" title="Align image center"><i class="bi bi-text-center" aria-hidden="true"></i></button>' +
        '<button type="button" class="ce-btn" data-img="right" title="Align image right"><i class="bi bi-text-right" aria-hidden="true"></i></button>' +
        '<input type="text" class="ce-alt" placeholder="Alt text" aria-label="Image alt text" maxlength="200" autocomplete="off">' +
        '<button type="button" class="ce-btn" data-img="remove" title="Remove image"><i class="bi bi-trash3" aria-hidden="true"></i></button>' +
      '</div>' +
      '<div class="ce-handle" hidden title="Drag to resize"></div>';

    var dialog =
      '<div class="ce-dialog" hidden role="dialog" aria-modal="true" aria-label="Link">' +
        '<div class="ce-dialog-panel">' +
          '<h6 class="ce-dialog-title">Insert link</h6>' +
          '<div class="ce-field"><label for="ce-url-' + id + '">URL</label>' +
            '<input type="text" id="ce-url-' + id + '" class="ce-url" placeholder="https://example.com" autocomplete="off"></div>' +
          '<div class="ce-field"><label for="ce-text-' + id + '">Text to display</label>' +
            '<input type="text" id="ce-text-' + id + '" class="ce-text" placeholder="Link text" autocomplete="off"></div>' +
          '<label class="ce-check"><input type="checkbox" class="ce-newtab"> Open link in a new tab</label>' +
          '<div class="ce-dialog-error" hidden></div>' +
          '<div class="ce-dialog-actions">' +
            '<button type="button" class="ce-action ce-action-danger ce-link-remove" hidden>Remove link</button>' +
            '<span class="ce-spacer"></span>' +
            '<button type="button" class="ce-action ce-action-ghost ce-link-cancel">Cancel</button>' +
            '<button type="button" class="ce-action ce-action-primary ce-link-save">Save</button>' +
          '</div>' +
        '</div>' +
      '</div>';

    var loading =
      '<div class="ce-loading" hidden aria-live="polite">' +
        '<div class="ce-spinner" aria-hidden="true"></div>' +
        '<div class="ce-loading-text">Uploading\u2026</div>' +
        '<div class="ce-progress"><span></span></div>' +
      '</div>';

    var html =
      '<div class="ce-editor" id="ce-' + id + '" data-mode="visual" style="--ce-height:' + o.height + 'px">' +
        '<div class="ce-toolbar" role="toolbar" aria-label="Text editor toolbar">' + this.toolbarHtml() + '</div>' +
        '<div class="ce-modebar" hidden><span class="ce-modelabel"></span>' +
          '<button type="button" class="ce-action ce-action-ghost ce-back"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back to editor</button></div>' +
        '<div class="ce-body">' +
          '<div class="ce-surface ce-content" contenteditable="true" role="textbox" aria-multiline="true" ' +
            'aria-label="Rich text editor" spellcheck="true" data-placeholder="' + esc(o.placeholder) + '"></div>' +
          '<textarea class="ce-source" spellcheck="false" autocomplete="off" aria-label="HTML source code" hidden></textarea>' +
          '<div class="ce-preview ce-content" hidden></div>' +
          imgbar + dialog + loading +
        '</div>' +
        '<div class="ce-status" role="status" aria-live="polite"></div>' +
        '<input type="file" class="ce-file" multiple hidden ' +
          'accept=".jpg,.jpeg,.png,.webp,.avif,image/jpeg,image/png,image/webp,image/avif">' +
      '</div>';

    this.required = this.$ta.prop('required');
    this.$ta.prop('required', false).attr({ hidden: 'hidden', tabindex: -1 });
    this.$wrap = $(html).insertAfter(this.$ta);

    var $w = this.$wrap;
    this.$toolbar = $w.find('.ce-toolbar');
    this.$modebar = $w.find('.ce-modebar');
    this.$body = $w.find('.ce-body');
    this.$surface = $w.find('.ce-surface');
    this.surface = this.$surface[0];
    this.$source = $w.find('.ce-source');
    this.$preview = $w.find('.ce-preview');
    this.$imgbar = $w.find('.ce-imgbar');
    this.$alt = $w.find('.ce-alt');
    this.$handle = $w.find('.ce-handle');
    this.$dialog = $w.find('.ce-dialog');
    this.$loading = $w.find('.ce-loading');
    this.$status = $w.find('.ce-status');
    this.$file = $w.find('.ce-file');
    this.$menu = $w.find('.ce-menu');
    this.$formatBtn = $w.find('.ce-btn-select');

    if (!o.uploadUrl) {
      this.$toolbar.find('[data-cmd="image"]').prop('disabled', true)
        .attr('title', 'Image upload is not configured (data-upload-url)');
    }

    if (window.bootstrap && window.bootstrap.Tooltip) {
      this.$wrap.find('.ce-toolbar [title], .ce-imgbar [title]').each(function () {
        new window.bootstrap.Tooltip(this, { container: $w[0], trigger: 'hover', placement: 'bottom', delay: { show: 450, hide: 0 } });
      });
    }

    try { document.execCommand('defaultParagraphSeparator', false, 'p'); } catch (e) { /* ignore */ }
  };

  /* ---------- Events ---------- */
  Editor.prototype.bind = function () {
    var self = this, ns = this.ns;

    // keep the text selection when clicking toolbar buttons
    this.$wrap.on('mousedown', '.ce-toolbar .ce-btn, .ce-menu button, .ce-imgbar .ce-btn, .ce-dialog .ce-action', function (e) {
      e.preventDefault();
    });

    this.$toolbar.on('click', '.ce-btn[data-cmd]', function () {
      var cmd = $(this).attr('data-cmd');
      if (cmd === 'format') { self.toggleMenu(); return; }
      self.closeMenu();
      self.run(cmd);
    });
    this.$menu.on('click', 'button[data-format]', function () {
      self.closeMenu();
      self.run('format', $(this).attr('data-format'));
    });
    this.$wrap.on('click', '.ce-back', function () { self.toggleMode(self.mode); });

    // surface
    this.$surface
      .on('input', function () { self.onInput(); })
      .on('keydown', function (e) { self.onKeydown(e); })
      .on('paste', function (e) { self.onPaste(e); })
      .on('dragover', function (e) {
        var dt = e.originalEvent.dataTransfer;
        if (dt && toArray(dt.types).indexOf('Files') > -1) { e.preventDefault(); }
      })
      .on('drop', function (e) { self.onDrop(e); })
      .on('mousedown', function (e) { if (e.target.tagName !== 'IMG') { self.deselectImage(); } })
      .on('click', 'img', function () { self.selectImage(this); })
      .on('focus', function () { self.refresh(); })
      .on('blur', function () { self.flush(); })
      .on('scroll', function () { self.positionImageUI(); });

    this.$source.on('blur', function () { self.$ta.val(sanitizeHtml(self.$source.val())); self.lastValue = self.$ta.val(); });

    $(document).on('selectionchange' + ns, function () {
      if (self.mode !== 'visual') { return; }
      var sel = window.getSelection();
      if (!sel.rangeCount) { return; }
      var r = sel.getRangeAt(0);
      if (self.surface.contains(r.commonAncestorContainer)) {
        self.range = r.cloneRange();
        self.updateState();
      }
    });
    $(document).on('mousedown' + ns, function (e) {
      if (!$(e.target).closest(self.$wrap.find('.ce-dropdown')).length) { self.closeMenu(); }
    });
    $(document).on('keydown' + ns, function (e) { if (e.key === 'Escape') { self.closeMenu(); } });
    $(window).on('resize' + ns, function () { self.positionImageUI(); });

    // image bar
    this.$imgbar.on('click', '[data-img]', function () {
      var act = $(this).attr('data-img');
      if (act === 'remove') { self.removeImage(); } else { self.alignImage(act); }
    });
    this.$alt.on('input', function () {
      if (self.activeImg) { self.activeImg.setAttribute('alt', $(this).val()); self.queueSync(); }
    }).on('change', function () { self.afterChange(); })
      .on('keydown', function (e) {
        if (e.key === 'Enter') { e.preventDefault(); self.afterChange(); self.focusSurface(); }
      });
    this.$handle.on('pointerdown', function (e) { self.startResize(e); });

    // link dialog
    this.$dialog
      .on('click', '.ce-link-save', function () { self.saveLink(); })
      .on('click', '.ce-link-cancel', function () { self.closeLinkDialog(); })
      .on('click', '.ce-link-remove', function () { self.closeLinkDialog(); self.unlink(); })
      .on('click', function (e) { if (e.target === this) { self.closeLinkDialog(); } })
      .on('keydown', function (e) {
        if (e.key === 'Escape') { e.preventDefault(); self.closeLinkDialog(); }
        else if (e.key === 'Enter' && e.target.tagName === 'INPUT' && e.target.type === 'text') { e.preventDefault(); self.saveLink(); }
      });

    // image upload
    this.$file.on('change', function () { var f = this.files; self.handleFiles(f); this.value = ''; });

    // form integration
    var $form = this.$ta.closest('form');
    $form.on('submit' + ns, function (e) {
      var html = self.getContent();
      self.$ta.val(html);
      self.lastValue = html;
      if (self.required && !html) {
        e.preventDefault();
        self.status('This field is required.', 'error');
        self.focus();
      }
    });
    $form.on('reset' + ns, function () {
      setTimeout(function () { self.setContent(self.$ta[0].defaultValue, true); }, 0);
    });
    var $modal = this.$ta.closest('.modal');
    if ($modal.length) {
      $modal.on('show.bs.modal' + ns + ' shown.bs.modal' + ns, function () { self.refresh(); });
    }
    this.$ta.on('ce:refresh' + ns, function () { self.refresh(); });

    // clicking <label for="..."> focuses the editor
    var taId = this.$ta.attr('id');
    if (taId) {
      $(document).on('click' + ns, 'label[for="' + taId + '"]', function (e) { e.preventDefault(); self.focus(); });
    }
  };

  /* ---------- Public API ---------- */
  Editor.prototype.getContent = function () {
    if (this.mode === 'source') { return sanitizeHtml(this.$source.val()); }
    return this.getVisualHtml();
  };

  Editor.prototype.setContent = function (html, resetHistory) {
    var clean = sanitizeHtml(html || '');
    this.deselectImage();
    this.surface.innerHTML = isBlankHtml(clean) ? '<p><br></p>' : clean;
    this.lastValue = isBlankHtml(clean) ? '' : clean;
    this.$ta.val(this.lastValue);
    if (resetHistory) { this.history = []; this.hIndex = -1; }
    this.commit();
    this.toggleEmpty();
    if (this.mode !== 'visual') { this.setMode('visual'); }
  };

  /** Re-read the original textarea (e.g. after code did $('#x').val(html)). */
  Editor.prototype.refresh = function () {
    if (this.mode === 'visual' && this.$ta.val() !== this.lastValue) { this.setContent(this.$ta.val(), true); }
  };

  Editor.prototype.focus = function () { this.setMode('visual'); this.focusSurface(); };

  Editor.prototype.destroy = function () {
    $(document).off(this.ns); $(window).off(this.ns);
    this.$ta.closest('form').off(this.ns);
    this.$ta.closest('.modal').off(this.ns);
    this.$ta.off(this.ns);
    this.$wrap.remove();
    this.$ta.prop('required', this.required).removeAttr('hidden tabindex').removeData('customEditor');
  };

  /* ---------- Commands ---------- */
  Editor.prototype.run = function (cmd, arg) {
    if (cmd === 'source') { return this.toggleMode('source'); }
    if (cmd === 'preview') { return this.toggleMode('preview'); }
    if (this.mode !== 'visual') { return; }
    switch (cmd) {
      case 'undo': return this.undo();
      case 'redo': return this.redo();
      case 'format': return this.applyFormat(arg);
      case 'alignLeft': return this.alignBlocks('left');
      case 'alignCenter': return this.alignBlocks('center');
      case 'alignRight': return this.alignBlocks('right');
      case 'alignJustify': return this.alignBlocks('justify');
      case 'indent': return this.indentBlocks(1);
      case 'outdent': return this.indentBlocks(-1);
      case 'hr': return this.insertHr();
      case 'link': return this.openLinkDialog();
      case 'unlink': return this.unlink();
      case 'image': return this.pickImage();
      case 'selectAll': return this.selectAll();
      case 'clear': return this.clearContent();
      case 'removeFormat': return this.removeFormatting();
      default: return this.execInline(cmd);
    }
  };

  /**
   * Thin adapter around document.execCommand for the few operations that have no
   * standard replacement (inline marks and lists). Everything else (blocks, alignment,
   * indent, hr, links, images, history) is implemented with the Range/DOM APIs, so this
   * is the single place to swap if execCommand is ever removed.
   */
  var INLINE_MAP = {
    bold: 'bold', italic: 'italic', underline: 'underline', strike: 'strikeThrough',
    sup: 'superscript', sub: 'subscript', ol: 'insertOrderedList', ul: 'insertUnorderedList'
  };
  Editor.prototype.execInline = function (name) {
    if (!INLINE_MAP[name]) { return; }
    this.focusSurface();
    this.commit();
    try {
      document.execCommand('styleWithCSS', false, false);
      document.execCommand(INLINE_MAP[name], false, null);
    } catch (e) { /* ignore */ }
    this.afterChange();
  };

  Editor.prototype.selectedBlocks = function () {
    var r = this.currentRange(), out = [];
    if (!r) { return out; }
    toArray(this.surface.children).forEach(function (b) {
      if (!r.intersectsNode(b)) { return; }
      if (out.length && !r.collapsed) {
        // selection ending at the very start of the next block should not include it
        var pr = document.createRange();
        pr.setStart(b, 0);
        pr.setEnd(r.endContainer, r.endOffset);
        if (b.contains(r.endContainer) && pr.toString() === '') { return; }
      }
      out.push(b);
    });
    if (!out.length && this.surface.lastElementChild) { out.push(this.surface.lastElementChild); }
    return out;
  };

  Editor.prototype.wrapLooseNodes = function () {
    var needs = toArray(this.surface.childNodes).some(function (n) {
      return !(n.nodeType === 1 && BLOCK_TAGS[n.tagName.toLowerCase()]) && !(n.nodeType === 3 && !n.nodeValue.trim());
    });
    if (!needs) { return; }
    var sel = this.getSelOffsets();
    normalizeRoot(this.surface);
    if (!this.surface.firstChild) { this.surface.innerHTML = '<p><br></p>'; }
    this.setSelOffsets(sel);
  };

  function renameBlock(el, tag) {
    var repl = document.createElement(tag);
    var style = el.getAttribute('style');
    if (style) { repl.setAttribute('style', style); }
    while (el.firstChild) { repl.appendChild(el.firstChild); }
    el.parentNode.replaceChild(repl, el);
    return repl;
  }

  Editor.prototype.applyFormat = function (tag) {
    this.focusSurface();
    this.commit();
    this.wrapLooseNodes();
    var sel = this.getSelOffsets();
    this.selectedBlocks().forEach(function (b) {
      var cur = b.tagName.toLowerCase();
      if (cur === 'ul' || cur === 'ol' || cur === 'hr') { return; }
      var next = tag;
      if ((tag === 'blockquote' || tag === 'pre') && cur === tag) { next = 'p'; } // toggle off
      if (cur === 'blockquote' && next !== 'blockquote') {
        var hasBlocks = toArray(b.children).some(function (c) { return BLOCK_TAGS[c.tagName.toLowerCase()]; });
        if (hasBlocks) {
          toArray(b.children).forEach(function (c) { if (BLOCK_TAGS[c.tagName.toLowerCase()]) { renameBlock(c, next); } });
          while (b.firstChild) { b.parentNode.insertBefore(b.firstChild, b); }
          b.parentNode.removeChild(b);
          return;
        }
      }
      if (cur !== next) { renameBlock(b, next); }
    });
    this.setSelOffsets(sel);
    this.afterChange();
  };

  Editor.prototype.alignBlocks = function (align) {
    this.focusSurface();
    this.commit();
    this.wrapLooseNodes();
    var r = this.currentRange();
    var apply = function (el) {
      if (align === 'left') { el.style.textAlign = ''; } else { el.style.textAlign = align; }
      if (!el.getAttribute('style')) { el.removeAttribute('style'); }
    };
    this.selectedBlocks().forEach(function (b) {
      var tag = b.tagName;
      if (tag === 'HR') { return; }
      if (tag === 'UL' || tag === 'OL') {
        toArray(b.querySelectorAll('li')).forEach(function (li) { if (r && r.intersectsNode(li)) { apply(li); } });
      } else { apply(b); }
    });
    this.afterChange();
  };

  Editor.prototype.indentBlocks = function (dir) {
    this.focusSurface();
    var r = this.currentRange();
    if (r && this.closestIn(r.startContainer, 'li')) {
      this.commit();
      try { document.execCommand(dir > 0 ? 'indent' : 'outdent', false, null); } catch (e) { /* ignore */ }
      this.afterChange();
      return;
    }
    this.commit();
    this.wrapLooseNodes();
    this.selectedBlocks().forEach(function (b) {
      if (/^(UL|OL|HR)$/.test(b.tagName)) { return; }
      var cur = parseInt(b.style.marginLeft, 10) || 0;
      var next = Math.max(0, cur + dir * 40);
      b.style.marginLeft = next ? next + 'px' : '';
      if (!b.getAttribute('style')) { b.removeAttribute('style'); }
    });
    this.afterChange();
  };

  Editor.prototype.insertHr = function () {
    this.focusSurface();
    this.commit();
    this.wrapLooseNodes();
    var blocks = this.selectedBlocks(), last = blocks[blocks.length - 1];
    var hr = document.createElement('hr');
    if (last && last.tagName === 'P' && !last.textContent.trim() && !last.querySelector('img')) {
      last.parentNode.replaceChild(hr, last);
    } else if (last) {
      last.parentNode.insertBefore(hr, last.nextSibling);
    } else {
      this.surface.appendChild(hr);
    }
    var next = hr.nextElementSibling;
    if (!next) { next = document.createElement('p'); next.innerHTML = '<br>'; hr.parentNode.appendChild(next); }
    var r = document.createRange();
    r.selectNodeContents(next); r.collapse(true);
    this.applyRange(r);
    this.afterChange();
  };

  Editor.prototype.removeFormatting = function () {
    this.focusSurface();
    this.commit();
    this.wrapLooseNodes();
    var sel = this.getSelOffsets();
    try { document.execCommand('removeFormat', false, null); document.execCommand('unlink', false, null); } catch (e) { /* ignore */ }
    this.selectedBlocks().forEach(function (b) {
      if (/^(UL|OL|HR)$/.test(b.tagName)) { return; }
      var el = b.tagName === 'P' ? b : renameBlock(b, 'p');
      el.removeAttribute('style');
    });
    this.setSelOffsets(sel);
    this.afterChange();
  };

  Editor.prototype.selectAll = function () {
    this.focusSurface();
    var r = document.createRange();
    r.selectNodeContents(this.surface);
    this.applyRange(r);
  };

  Editor.prototype.clearContent = function () {
    if (!window.confirm('Clear all content from the editor?')) { return; }
    this.commit();
    this.deselectImage();
    this.surface.innerHTML = '<p><br></p>';
    this.focusSurface(this.caretRangeAt(this.surface.firstChild));
    this.afterChange();
    this.status('Content cleared. You can undo this.', 'info');
  };

  Editor.prototype.caretRangeAt = function (node) {
    var r = document.createRange();
    r.selectNodeContents(node); r.collapse(true);
    return r;
  };

  /* ---------- Selection helpers ---------- */
  Editor.prototype.applyRange = function (r) {
    var sel = window.getSelection();
    sel.removeAllRanges();
    sel.addRange(r);
    this.range = r.cloneRange();
  };

  Editor.prototype.currentRange = function () {
    var sel = window.getSelection();
    if (sel.rangeCount) {
      var r = sel.getRangeAt(0);
      if (this.surface.contains(r.commonAncestorContainer)) { return r; }
    }
    return this.range && this.surface.contains(this.range.commonAncestorContainer) ? this.range : null;
  };

  /** Put focus + selection back in the surface (after toolbar / dialog interaction). */
  Editor.prototype.focusSurface = function (force) {
    var sel = window.getSelection();
    var inside = sel.rangeCount && this.surface.contains(sel.getRangeAt(0).commonAncestorContainer) &&
      document.activeElement === this.surface;
    if (inside && !force) { return; }
    this.surface.focus({ preventScroll: true });
    var r = force || this.range;
    if (!r || !this.surface.contains(r.commonAncestorContainer)) {
      r = document.createRange();
      r.selectNodeContents(this.surface);
      r.collapse(false);
    }
    sel.removeAllRanges();
    sel.addRange(r);
    this.range = r.cloneRange();
  };

  Editor.prototype.closestIn = function (node, selector) {
    if (node && node.nodeType === 3) { node = node.parentNode; }
    if (!node || !node.closest) { return null; }
    var el = node.closest(selector);
    return el && el !== this.surface && this.surface.contains(el) ? el : null;
  };

  Editor.prototype.offsetOf = function (node, off) {
    var pre = document.createRange();
    pre.selectNodeContents(this.surface);
    pre.setEnd(node, off);
    return pre.toString().length;
  };

  Editor.prototype.locate = function (n) {
    var walker = document.createTreeWalker(this.surface, NodeFilter.SHOW_TEXT), node, last = null;
    while ((node = walker.nextNode())) {
      last = node;
      if (n <= node.nodeValue.length) { return { node: node, off: n }; }
      n -= node.nodeValue.length;
    }
    return last ? { node: last, off: last.nodeValue.length } : { node: this.surface, off: 0 };
  };

  Editor.prototype.getSelOffsets = function () {
    var r = this.currentRange();
    if (!r) { return null; }
    return { s: this.offsetOf(r.startContainer, r.startOffset), e: this.offsetOf(r.endContainer, r.endOffset) };
  };

  Editor.prototype.setSelOffsets = function (o) {
    if (!o) { return; }
    var s = this.locate(o.s), e = this.locate(o.e), r = document.createRange();
    r.setStart(s.node, s.off);
    r.setEnd(e.node, e.off);
    this.applyRange(r);
  };

  /* ---------- History (undo / redo) ---------- */
  Editor.prototype.snapshot = function () {
    return {
      html: this.surface.innerHTML.replace(/ data-ce-selected="1"/g, ''),
      sel: this.getSelOffsets()
    };
  };

  Editor.prototype.commit = function () {
    clearTimeout(this.timer);
    var snap = this.snapshot(), head = this.history[this.hIndex];
    if (head && head.html === snap.html) { head.sel = snap.sel || head.sel; return; }
    this.history = this.history.slice(0, this.hIndex + 1);
    this.history.push(snap);
    if (this.history.length > DEFAULTS.maxHistory) { this.history.shift(); }
    this.hIndex = this.history.length - 1;
    this.updateButtons();
  };

  Editor.prototype.restore = function (snap) {
    this.deselectImage();
    this.surface.innerHTML = snap.html || '<p><br></p>';
    this.surface.focus({ preventScroll: true });
    this.setSelOffsets(snap.sel);
    this.toggleEmpty();
    this.sync();
    this.updateButtons();
    this.updateState();
  };

  Editor.prototype.undo = function () {
    this.commit();
    if (this.hIndex <= 0) { return; }
    this.hIndex--;
    this.restore(this.history[this.hIndex]);
  };

  Editor.prototype.redo = function () {
    this.commit();
    if (this.hIndex >= this.history.length - 1) { return; }
    this.hIndex++;
    this.restore(this.history[this.hIndex]);
  };

  Editor.prototype.updateButtons = function () {
    var visual = this.mode === 'visual';
    this.$toolbar.find('[data-cmd="undo"]').prop('disabled', !visual || this.hIndex <= 0);
    this.$toolbar.find('[data-cmd="redo"]').prop('disabled', !visual || this.hIndex >= this.history.length - 1);
  };

  /* ---------- Sync with the <textarea> ---------- */
  Editor.prototype.getVisualHtml = function () {
    var html = sanitizeHtml(this.surface.innerHTML);
    return isBlankHtml(html) ? '' : html;
  };

  Editor.prototype.sync = function () {
    var html = this.getVisualHtml();
    if (html !== this.lastValue) {
      this.lastValue = html;
      this.$ta.val(html).trigger('change');
    }
  };

  Editor.prototype.queueSync = function () {
    var self = this;
    clearTimeout(this.timer);
    this.timer = setTimeout(function () { self.commit(); self.sync(); self.updateButtons(); }, 300);
  };

  Editor.prototype.flush = function () {
    if (this.mode !== 'visual') { return; }
    clearTimeout(this.timer);
    this.commit();
    this.sync();
  };

  Editor.prototype.afterChange = function () {
    this.commit();
    this.sync();
    this.toggleEmpty();
    this.updateState();
    this.positionImageUI();
  };

  Editor.prototype.toggleEmpty = function () {
    var empty = !this.surface.textContent.trim() && !this.surface.querySelector('img,hr,li');
    this.$surface.toggleClass('ce-empty', empty);
  };

  Editor.prototype.onInput = function () {
    var s = this.surface;
    if (!s.firstChild || (s.childNodes.length === 1 && s.firstChild.nodeName === 'BR')) {
      s.innerHTML = '<p><br></p>';
      this.applyRange(this.caretRangeAt(s.firstChild));
    }
    this.toggleEmpty();
    this.queueSync();
  };

  /* ---------- Toolbar state ---------- */
  Editor.prototype.updateState = function () {
    if (this.mode !== 'visual') { return; }
    var r = this.currentRange(), self = this, node = r && r.startContainer;
    if (node && node.nodeType === 3) { node = node.parentNode; }
    function inside(sel) {
      if (!node || !node.closest) { return null; }
      var el = node.closest(sel);
      return el && el !== self.surface && self.surface.contains(el) ? el : null;
    }
    var block = inside('p,h1,h2,h3,h4,h5,h6,blockquote,pre,li');
    var ta = 'left';
    if (block) {
      ta = block.style.textAlign || window.getComputedStyle(block).textAlign || 'left';
      if (ta === 'start') { ta = 'left'; }
    }
    var states = {
      bold: inside('strong,b'), italic: inside('em,i'), underline: inside('u'),
      strike: inside('s,strike,del'), sup: inside('sup'), sub: inside('sub'),
      ol: inside('ol'), ul: inside('ul'), link: inside('a'),
      alignLeft: ta === 'left', alignCenter: ta === 'center', alignRight: ta === 'right', alignJustify: ta === 'justify'
    };
    this.$toolbar.find('[data-cmd]').each(function () {
      var c = $(this).attr('data-cmd');
      if (Object.prototype.hasOwnProperty.call(states, c)) {
        $(this).toggleClass('is-active', !!states[c]).attr('aria-pressed', !!states[c]);
      }
    });
    this.$toolbar.find('[data-cmd="unlink"]').prop('disabled', !states.link);

    var tag = 'p';
    if (inside('pre')) { tag = 'pre'; }
    else if (inside('blockquote')) { tag = 'blockquote'; }
    else if (block && /^h[1-6]$/i.test(block.tagName)) { tag = block.tagName.toLowerCase(); }
    this.$wrap.find('.ce-format-label').text(FORMAT_LABEL[tag]);
    this.$menu.find('button').each(function () { $(this).toggleClass('is-active', $(this).attr('data-format') === tag); });
  };

  Editor.prototype.toggleMenu = function () {
    var open = this.$menu.prop('hidden');
    this.$menu.prop('hidden', !open);
    this.$formatBtn.attr('aria-expanded', open);
  };
  Editor.prototype.closeMenu = function () {
    this.$menu.prop('hidden', true);
    this.$formatBtn.attr('aria-expanded', false);
  };

  /* ---------- Modes: visual / source / preview ---------- */
  Editor.prototype.toggleMode = function (mode) {
    this.setMode(this.mode === mode ? 'visual' : mode);
  };

  Editor.prototype.setMode = function (mode) {
    var prev = this.mode;
    if (prev === mode) { return; }
    this.closeMenu();
    this.closeLinkDialog(true);
    this.deselectImage();

    var html;
    if (prev === 'source') {
      var raw = this.$source.val(), before = htmlStats(raw);
      html = sanitizeHtml(raw);
      var after = htmlStats(html);
      if (before.els > after.els || before.attrs > after.attrs) {
        this.status('Unsupported tags or attributes were removed from the HTML.', 'info');
      }
    } else {
      this.flush();
      html = this.getVisualHtml();
    }

    var h = this.$surface.outerHeight();
    if (prev === 'source' && mode !== 'source') {
      this.commit();
      this.surface.innerHTML = html || '<p><br></p>';
      this.lastValue = html;
      this.$ta.val(html);
      this.toggleEmpty();
    }

    this.mode = mode;
    this.$wrap.attr('data-mode', mode);
    this.$surface.prop('hidden', mode !== 'visual');
    this.$source.prop('hidden', mode !== 'source');
    this.$preview.prop('hidden', mode !== 'preview');
    this.$modebar.prop('hidden', mode === 'visual');
    this.$toolbar.find('.ce-btn').not('[data-keep]').prop('disabled', mode !== 'visual');
    this.$toolbar.find('[data-cmd="source"]').toggleClass('is-active', mode === 'source');
    this.$toolbar.find('[data-cmd="preview"]').toggleClass('is-active', mode === 'preview');
    if (!this.opts.uploadUrl) { this.$toolbar.find('[data-cmd="image"]').prop('disabled', true); }

    if (mode === 'source') {
      this.$source.val(prettyHtml(html));
      if (h > 0) { this.$source.css('height', h); }
      this.$wrap.find('.ce-modelabel').text('Source code \u2014 edit the raw HTML, then go back to the editor.');
      this.$source.trigger('focus');
    } else if (mode === 'preview') {
      if (h > 0) { this.$preview.css('height', h); }
      this.$preview.html(html || '');
      this.$wrap.find('.ce-modelabel').text('Preview \u2014 sanitized output as it will be displayed.');
    } else {
      this.updateButtons();
      this.updateState();
      this.focusSurface();
    }
    this.$ta.val(this.getContent());
    this.lastValue = this.$ta.val();
  };

  Editor.prototype.status = function (msg, type, ms) {
    var self = this;
    clearTimeout(this.statusTimer);
    this.$status.removeClass('is-ok is-error is-info').addClass('is-' + (type || 'info')).text(msg);
    this.statusTimer = setTimeout(function () { self.$status.text('').removeClass('is-ok is-error is-info'); }, ms || (type === 'error' ? 8000 : 4000));
  };

  /* ---------- Keyboard / clipboard / drop ---------- */
  Editor.prototype.onKeydown = function (e) {
    var mod = e.ctrlKey || e.metaKey, k = (e.key || '').toLowerCase();
    if (mod && !e.altKey) {
      var map = { b: 'bold', i: 'italic', u: 'underline', k: 'link' };
      if (map[k]) { e.preventDefault(); this.run(map[k]); return; }
      if (k === 'z') { e.preventDefault(); if (e.shiftKey) { this.redo(); } else { this.undo(); } return; }
      if (k === 'y') { e.preventDefault(); this.redo(); return; }
      return;
    }
    if (this.activeImg) {
      if (e.key === 'Delete' || e.key === 'Backspace') { e.preventDefault(); this.removeImage(); return; }
      if (['Shift', 'Control', 'Meta', 'Alt'].indexOf(e.key) < 0) { this.deselectImage(); }
    }
    if (e.key === 'Tab') {
      var r = this.currentRange();
      if (r && this.closestIn(r.startContainer, 'li')) {
        e.preventDefault();
        this.run(e.shiftKey ? 'outdent' : 'indent');
      }
    }
  };

  Editor.prototype.onPaste = function (e) {
    var cd = (e.originalEvent || e).clipboardData;
    if (!cd) { return; }
    var files = toArray(cd.files).filter(function (f) { return /^image\//.test(f.type); });
    if (files.length) { e.preventDefault(); this.handleFiles(files); return; }
    var html = cd.getData('text/html'), text = cd.getData('text/plain');
    e.preventDefault();
    this.commit();
    try {
      if (html) {
        var clean = sanitizeHtml(html);
        // a single plain paragraph should paste inline instead of splitting the current block
        var m = clean.match(/^<p>([\s\S]*)<\/p>$/);
        if (m && m[1].indexOf('<p') < 0) { clean = m[1]; }
        document.execCommand('insertHTML', false, clean);
      } else {
        document.execCommand('insertText', false, text);
      }
    } catch (err) { /* ignore */ }
    this.afterChange();
  };

  Editor.prototype.onDrop = function (e) {
    var dt = e.originalEvent.dataTransfer;
    if (!dt || !dt.files || !dt.files.length) { return; }
    e.preventDefault();
    var rng = rangeFromPoint(e.originalEvent.clientX, e.originalEvent.clientY);
    if (rng && this.surface.contains(rng.commonAncestorContainer)) { this.applyRange(rng); }
    this.handleFiles(dt.files);
  };

  /* ---------- Links ---------- */
  Editor.prototype.openLinkDialog = function () {
    this.focusSurface();
    var r = this.currentRange();
    this.linkRange = r ? r.cloneRange() : null;
    var a = r ? this.closestIn(r.startContainer, 'a') : null;
    this.editingLink = a;

    var $d = this.$dialog;
    $d.find('.ce-dialog-error').prop('hidden', true).text('');
    $d.find('.ce-dialog-title').text(a ? 'Edit link' : 'Insert link');
    $d.find('.ce-link-remove').prop('hidden', !a);
    $d.find('.ce-url').val(a ? (a.getAttribute('href') || '') : '');
    $d.find('.ce-text').val(a ? a.textContent : (r ? r.toString() : ''));
    $d.find('.ce-newtab').prop('checked', a ? a.getAttribute('target') === '_blank' : false);
    $d.prop('hidden', false);
    $d.find('.ce-url').trigger('focus').trigger('select');
  };

  Editor.prototype.closeLinkDialog = function (silent) {
    if (this.$dialog.prop('hidden')) { return; }
    this.$dialog.prop('hidden', true);
    if (!silent && this.mode === 'visual') { this.focusSurface(this.linkRange); }
  };

  Editor.prototype.saveLink = function () {
    var $d = this.$dialog, self = this;
    var url = $.trim($d.find('.ce-url').val());
    var text = $.trim($d.find('.ce-text').val());
    var blank = $d.find('.ce-newtab').prop('checked');
    function fail(msg) { $d.find('.ce-dialog-error').text(msg).prop('hidden', false); }

    if (!url) { return fail('Please enter a URL.'); }
    if (/^www\./i.test(url)) { url = 'https://' + url; }
    if (!isSafeUrl(url, false)) { return fail('This URL is not allowed. Use http, https, mailto or tel links.'); }

    this.$dialog.prop('hidden', true);
    this.focusSurface(this.linkRange);
    this.commit();

    function decorate(a) {
      a.setAttribute('href', url);
      if (blank) { a.setAttribute('target', '_blank'); a.setAttribute('rel', 'noopener noreferrer'); }
      else { a.removeAttribute('target'); a.removeAttribute('rel'); }
    }

    var a = this.editingLink;
    if (a && this.surface.contains(a)) {
      decorate(a);
      if (text && text !== a.textContent) { a.textContent = text; }
    } else {
      var r = this.currentRange();
      if (!r) { return; }
      if (r.collapsed || (text && text !== r.toString())) {
        if (!r.collapsed) { r.deleteContents(); }
        var link = document.createElement('a');
        decorate(link);
        link.textContent = text || url;
        r.insertNode(link);
        var nr = document.createRange();
        nr.setStartAfter(link); nr.collapse(true);
        this.applyRange(nr);
      } else {
        var tmp = '#ce-link-' + this.id + '-' + Date.now();
        try { document.execCommand('createLink', false, tmp); } catch (e) { /* ignore */ }
        $(this.surface).find('a').each(function () { if (this.getAttribute('href') === tmp) { decorate(this); } });
      }
    }
    this.editingLink = null;
    this.afterChange();
    this.status('Link saved.', 'ok');
    void self;
  };

  Editor.prototype.unlink = function () {
    this.focusSurface();
    var r = this.currentRange();
    var a = r ? this.closestIn(r.startContainer, 'a') : null;
    if (!a && (!r || r.collapsed)) { return; }
    this.commit();
    if (a && r.collapsed) {
      var nr = document.createRange();
      nr.selectNodeContents(a);
      this.applyRange(nr);
    }
    try { document.execCommand('unlink', false, null); } catch (e) { /* ignore */ }
    this.afterChange();
  };

  /* ---------- Images: upload ---------- */
  Editor.prototype.pickImage = function () {
    if (!this.opts.uploadUrl) { this.status('Image upload is not configured for this editor.', 'error'); return; }
    if (this.uploading) { this.status('Please wait for the current upload to finish.', 'info'); return; }
    this.focusSurface();
    var r = this.currentRange();
    if (r) { this.range = r.cloneRange(); }
    this.$file.val('').trigger('click');
  };

  Editor.prototype.validateFile = function (file) {
    var max = this.opts.maxSizeMb;
    if (!IMAGE_EXT.test(file.name) || (file.type && IMAGE_MIME.indexOf(file.type) < 0)) {
      return '\u201c' + file.name + '\u201d is not supported. Use JPG, JPEG, PNG, WEBP or AVIF.';
    }
    if (file.size > max * 1024 * 1024) {
      return '\u201c' + file.name + '\u201d is too large. Maximum size is ' + max + ' MB.';
    }
    if (file.size === 0) { return '\u201c' + file.name + '\u201d is empty.'; }
    return null;
  };

  Editor.prototype.showLoading = function (on, text) {
    this.$loading.prop('hidden', !on);
    if (text) { this.$loading.find('.ce-loading-text').text(text); }
    this.setProgress(0);
  };
  Editor.prototype.setProgress = function (p) { this.$loading.find('.ce-progress span').css('width', p + '%'); };

  Editor.prototype.uploadErrorMessage = function (xhr) {
    var j = xhr.responseJSON;
    if (j && j.errors) {
      var first = Object.keys(j.errors)[0];
      if (first && j.errors[first][0]) { return j.errors[first][0]; }
    }
    if (j && j.message) { return j.message; }
    if (xhr.status === 419) { return 'Your session has expired. Please refresh the page and try again.'; }
    if (xhr.status === 401 || xhr.status === 403) { return 'You are not allowed to upload images.'; }
    if (xhr.status === 413) { return 'The image is too large for the server.'; }
    if (xhr.status === 0) { return 'Network error. Check your connection and try again.'; }
    return 'Upload failed (' + xhr.status + '). Please try again.';
  };

  Editor.prototype.uploadImage = function (file) {
    var self = this, o = this.opts, fd = new FormData();
    fd.append(o.uploadField, file);
    fd.append('directory', o.uploadDirectory);
    return $.ajax({
      url: o.uploadUrl, method: 'POST', data: fd, processData: false, contentType: false, dataType: 'json',
      headers: { 'X-CSRF-TOKEN': csrfToken(), 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
      xhr: function () {
        var x = $.ajaxSettings.xhr();
        if (x.upload) {
          x.upload.addEventListener('progress', function (ev) {
            if (ev.lengthComputable) { self.setProgress(Math.round(ev.loaded / ev.total * 100)); }
          });
        }
        return x;
      }
    });
  };

  Editor.prototype.extractUrl = function (resp) {
    var keys = [this.opts.responseKey, 'url', 'location', 'data.url'], i, v;
    for (i = 0; i < keys.length; i++) {
      v = getPath(resp, keys[i]);
      if (typeof v === 'string' && v) { return v; }
    }
    return null;
  };

  Editor.prototype.handleFiles = function (fileList) {
    var self = this, files = toArray(fileList);
    if (!files.length) { return; }
    if (this.mode !== 'visual') { return; }
    if (!this.opts.uploadUrl) { this.status('Image upload is not configured for this editor.', 'error'); return; }
    if (this.uploading) { this.status('Please wait for the current upload to finish.', 'info'); return; }

    var ok = 0, errors = [];
    this.uploading = true;

    (function next() {
      var file = files.shift();
      if (!file) {
        self.uploading = false;
        self.showLoading(false);
        if (errors.length) { self.status((ok ? ok + ' uploaded. ' : '') + errors.join(' '), 'error'); }
        else if (ok) { self.status(ok === 1 ? 'Image uploaded and inserted.' : ok + ' images uploaded and inserted.', 'ok'); }
        return;
      }
      var err = self.validateFile(file);
      if (err) { errors.push(err); return next(); }

      self.showLoading(true, 'Uploading ' + file.name + '\u2026');
      self.uploadImage(file).done(function (resp) {
        console.log('resp : ', resp);
        
        var url = self.extractUrl(resp);
        console.log('url : ', url);
        
        if (!url || !isSafeUrl(url, true)) { errors.push('The server did not return a valid image URL.'); }
        else { self.insertImage(url, ''); ok++; }
      }).fail(function (xhr) {
        errors.push(self.uploadErrorMessage(xhr));
      }).always(next);
    })();
  };

  Editor.prototype.insertImage = function (url, alt) {
    this.focusSurface();
    this.commit();
    var r = this.currentRange();
    if (!r) { return; }
    var img = document.createElement('img');
    img.setAttribute('src', url);
    img.setAttribute('alt', alt || '');
    img.style.maxWidth = '100%';
    img.style.height = 'auto';

    r.deleteContents();
    if (r.startContainer === this.surface) {
      var p = document.createElement('p');
      p.appendChild(img);
      this.surface.insertBefore(p, this.surface.childNodes[r.startOffset] || null);
    } else {
      r.insertNode(img);
    }
    var par = img.parentNode, br = img.nextSibling;
    if (par && par.nodeName === 'P' && br && br.nodeName === 'BR' && !br.nextSibling) { par.removeChild(br); }

    var nr = document.createRange();
    nr.setStartAfter(img); nr.collapse(true);
    this.applyRange(nr);
    this.afterChange();
    this.selectImage(img);
  };

  /* ---------- Images: selection, alignment, resize, removal ---------- */
  Editor.prototype.selectImage = function (img) {
    if (this.activeImg && this.activeImg !== img) { this.activeImg.removeAttribute('data-ce-selected'); }
    this.activeImg = img;
    img.setAttribute('data-ce-selected', '1');
    var r = document.createRange();
    r.selectNode(img);
    this.applyRange(r);
    this.$alt.val(img.getAttribute('alt') || '');
    this.$imgbar.prop('hidden', false);
    this.$handle.prop('hidden', false);
    this.updateImgAlignButtons();
    this.positionImageUI();
  };

  Editor.prototype.deselectImage = function () {
    if (this.activeImg) { this.activeImg.removeAttribute('data-ce-selected'); }
    this.activeImg = null;
    this.$imgbar.prop('hidden', true);
    this.$handle.prop('hidden', true);
  };

  Editor.prototype.getImgAlign = function (img) {
    if (img.style.float === 'left') { return 'left'; }
    if (img.style.float === 'right') { return 'right'; }
    if (img.style.display === 'block' && img.style.marginLeft === 'auto') { return 'center'; }
    return '';
  };

  Editor.prototype.updateImgAlignButtons = function () {
    var a = this.activeImg ? this.getImgAlign(this.activeImg) : '';
    this.$imgbar.find('[data-img]').each(function () {
      $(this).toggleClass('is-active', $(this).attr('data-img') === a);
    });
    this.$handle.attr('data-side', a === 'right' ? 'left' : 'right');
  };

  Editor.prototype.alignImage = function (align) {
    var img = this.activeImg;
    if (!img) { return; }
    this.commit();
    var current = this.getImgAlign(img);
    var w = img.style.width;
    img.style.cssText = '';
    img.style.maxWidth = '100%';
    img.style.height = 'auto';
    if (w) { img.style.width = w; }
    if (current !== align) { // clicking the active alignment again resets to inline
      if (align === 'left') { img.style.float = 'left'; img.style.margin = '0 16px 8px 0'; }
      else if (align === 'right') { img.style.float = 'right'; img.style.margin = '0 0 8px 16px'; }
      else if (align === 'center') { img.style.display = 'block'; img.style.margin = '0 auto 8px'; }
    }
    this.afterChange();
    this.updateImgAlignButtons();
    this.positionImageUI();
  };

  Editor.prototype.removeImage = function () {
    var img = this.activeImg;
    if (!img) { return; }
    this.commit();
    var par = img.parentNode;
    this.deselectImage();
    par.removeChild(img);
    if (par !== this.surface && !par.childNodes.length) { par.innerHTML = '<br>'; }
    if (par !== this.surface) { this.applyRange(this.caretRangeAt(par)); }
    this.afterChange();
    this.focusSurface();
  };

  Editor.prototype.positionImageUI = function () {
    var img = this.activeImg;
    if (!img) { return; }
    if (!document.body.contains(img) || this.mode !== 'visual') { this.deselectImage(); return; }
    var b = this.$body[0].getBoundingClientRect(), r = img.getBoundingClientRect(), s = this.surface.getBoundingClientRect();
    var hidden = r.bottom < s.top + 4 || r.top > s.bottom - 4;
    this.$imgbar.css('visibility', hidden ? 'hidden' : 'visible');
    this.$handle.css('visibility', hidden ? 'hidden' : 'visible');

    var bar = this.$imgbar[0], bw = bar.offsetWidth, bh = bar.offsetHeight;
    var top = r.top - b.top - bh - 8;
    if (top < 4) { top = r.bottom - b.top + 8; }
    var left = Math.max(4, Math.min(r.left - b.left, b.width - bw - 4));
    this.$imgbar.css({ top: top, left: left });

    var left2 = this.$handle.attr('data-side') === 'left' ? r.left - b.left - 4 : r.right - b.left - 10;
    this.$handle.css({ top: r.bottom - b.top - 10, left: left2 });
  };

  Editor.prototype.startResize = function (e) {
    var self = this, img = this.activeImg;
    if (!img) { return; }
    e.preventDefault();
    var oe = e.originalEvent || e;
    var startX = oe.clientX, startW = img.getBoundingClientRect().width;
    var dir = this.$handle.attr('data-side') === 'left' ? -1 : 1;
    var maxW = this.surface.clientWidth - 36;
    this.commit();
    function move(ev) {
      var w = Math.round(startW + dir * (ev.clientX - startX));
      w = Math.max(40, Math.min(maxW, w));
      img.style.width = w + 'px';
      img.style.height = 'auto';
      self.positionImageUI();
    }
    function up() {
      document.removeEventListener('pointermove', move);
      document.removeEventListener('pointerup', up);
      document.removeEventListener('pointercancel', up);
      self.afterChange();
    }
    document.addEventListener('pointermove', move);
    document.addEventListener('pointerup', up);
    document.addEventListener('pointercancel', up);
  };

  /* =====================================================================
   * Bootstrapping / public API
   * ===================================================================== */
  function init(el) {
    var $t = $(el);
    if (!$t.is('textarea') || $t.data('customEditor')) { return $t.data('customEditor') || null; }
    return new Editor($t);
  }
  function initAll(root) {
    $(root || document).find('textarea.custom-editor').each(function () { init(this); });
  }

  window.CustomEditor = {
    init: init,
    initAll: initAll,
    get: function (el) { return $(el).data('customEditor') || null; },
    sanitize: sanitizeHtml,
    isSafeUrl: isSafeUrl
  };

  var PUBLIC_METHODS = ['getContent', 'setContent', 'focus', 'refresh', 'destroy'];
  $.fn.customEditor = function (method) {
    var args = toArray(arguments).slice(1), ret;
    this.each(function () {
      var ed = init(this);
      if (!ed || typeof method !== 'string' || PUBLIC_METHODS.indexOf(method) < 0) { return; }
      var v = ed[method].apply(ed, args);
      if (ret === undefined) { ret = v; }
    });
    return ret === undefined ? this : ret;
  };

  $(function () { initAll(document); });

}(window, document, window.jQuery));
