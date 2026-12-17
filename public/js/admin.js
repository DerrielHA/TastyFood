/* ==========================================================================
    admin.js
   ========================================================================== */

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.form-group').forEach(function (group, index) {
    var label = group.querySelector('label:not(.upload-box)');
    var control = group.querySelector('input:not([type="hidden"]), textarea, select');
    if (label && control && !label.htmlFor) {
      if (!control.id) control.id = 'admin-field-' + index;
      label.htmlFor = control.id;
    }
  });
  initSidebar();
  initProfileDropdown();
  initDataTables();
  initImagePreview();
  initLightbox();
  initDeleteModal();
  document.querySelectorAll('form:not(#deleteForm)').forEach(function (form) {
    form.addEventListener('submit', function () {
      if (!form.checkValidity()) return;
      var button = form.querySelector('button[type="submit"]');
      if (button) { button.disabled = true; button.dataset.originalText = button.textContent; button.textContent = 'Memproses…'; }
    });
  });
});

/* --------------------------------------------------------------------------
   SIDEBAR: collapse (desktop) + hamburger (mobile) 
   -------------------------------------------------------------------------- */
function initSidebar() {
  var wrapper = document.querySelector('.admin-wrapper');
  var toggleBtn = document.getElementById('sidebarToggle');
  var backdrop = document.getElementById('sidebarBackdrop');
  var closeBtn = document.getElementById('sidebarClose');
  var sidebar = document.getElementById('adminSidebar');
  if (!wrapper || !toggleBtn) return;

  function isMobile() {
    return window.innerWidth <= 1024;
  }

  function setMobileOpen(open, restoreFocus) {
    wrapper.classList.toggle('sidebar-mobile-open', open);
    document.body.classList.toggle('sidebar-open', open);
    if (backdrop) backdrop.classList.toggle('show', open);
    toggleBtn.setAttribute('aria-expanded', String(open));
    if (sidebar) sidebar.setAttribute('aria-hidden', String(!open));
    if (open && closeBtn) closeBtn.focus();
    if (!open && restoreFocus) toggleBtn.focus();
  }

  toggleBtn.addEventListener('click', function () {
    if (isMobile()) {
      setMobileOpen(!wrapper.classList.contains('sidebar-mobile-open'), true);
    } else {
      wrapper.classList.toggle('sidebar-collapsed');
      toggleBtn.setAttribute('aria-expanded', String(!wrapper.classList.contains('sidebar-collapsed')));
      localStorage.setItem('tf_sidebar_collapsed', wrapper.classList.contains('sidebar-collapsed') ? '1' : '0');
    }
  });

  if (backdrop) backdrop.addEventListener('click', function () { setMobileOpen(false, true); });
  if (closeBtn) closeBtn.addEventListener('click', function () { setMobileOpen(false, true); });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && wrapper.classList.contains('sidebar-mobile-open')) setMobileOpen(false, true);
  });

  // restore collapsed state on desktop
  if (!isMobile() && localStorage.getItem('tf_sidebar_collapsed') === '1') {
    wrapper.classList.add('sidebar-collapsed');
  }
  toggleBtn.setAttribute('aria-expanded', String(!wrapper.classList.contains('sidebar-collapsed')));
  if (isMobile() && sidebar) sidebar.setAttribute('aria-hidden', 'true');

  window.addEventListener('resize', function () {
    if (!isMobile()) {
      setMobileOpen(false, false);
      if (sidebar) sidebar.removeAttribute('aria-hidden');
      toggleBtn.setAttribute('aria-expanded', String(!wrapper.classList.contains('sidebar-collapsed')));
    } else if (sidebar && !wrapper.classList.contains('sidebar-mobile-open')) sidebar.setAttribute('aria-hidden', 'true');
  });
}

/* --------------------------------------------------------------------------
   PROFILE DROPDOWN
   -------------------------------------------------------------------------- */
function initProfileDropdown() {
  var trigger = document.getElementById('profileTrigger');
  var dropdown = document.getElementById('profileDropdown');
  if (!trigger || !dropdown) return;

  trigger.addEventListener('click', function (e) {
    e.stopPropagation();
    dropdown.classList.toggle('open');
    trigger.setAttribute('aria-expanded', String(dropdown.classList.contains('open')));
  });

  document.addEventListener('click', function (e) {
    if (!dropdown.contains(e.target) && !trigger.contains(e.target)) {
      dropdown.classList.remove('open');
      trigger.setAttribute('aria-expanded', 'false');
    }
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && dropdown.classList.contains('open')) {
      dropdown.classList.remove('open');
      trigger.setAttribute('aria-expanded', 'false');
      trigger.focus();
    }
  });
}

/* --------------------------------------------------------------------------
   DATA TABLE: search filter + custom client-side pagination
   Usage: wrap a <table class="data-table"> inside
   <div class="js-datatable" data-page-size="10">
       <input class="js-table-search" />
       <select class="js-table-filter"></select>
       <table class="data-table">...</table>
       <div class="js-table-pagination"></div>
       <span class="js-table-count"></span>
   </div>
   -------------------------------------------------------------------------- */
function initDataTables() {
  var containers = document.querySelectorAll('.js-datatable');

  containers.forEach(function (container) {
    var table = container.querySelector('.data-table');
    if (!table) return;
    var tbody = table.querySelector('tbody');
    var allRows = Array.prototype.slice.call(tbody.querySelectorAll('tr[data-row]'));
    var searchInput = container.querySelector('.js-table-search');
    var filterSelect = container.querySelector('.js-table-filter');
    var pageSizeSelect = container.querySelector('.js-page-size');
    var paginationEl = container.querySelector('.js-table-pagination');
    var countEl = container.querySelector('.js-table-count');

    var state = {
      page: 1,
      pageSize: pageSizeSelect ? parseInt(pageSizeSelect.value, 10) : parseInt(container.dataset.pageSize || '10', 10),
      keyword: '',
      filter: filterSelect ? filterSelect.value : ''
    };

    function getFilteredRows() {
      var kw = state.keyword.toLowerCase();

      return allRows.filter(function (row) {
        var searchableCells = Array.prototype.slice.call(row.cells, 1, -1);
        var matchesKeyword = !kw || searchableCells.some(function (cell) { return cell.textContent.toLowerCase().indexOf(kw) !== -1; });
        var matchesFilter = !state.filter || row.dataset.filter === state.filter;

        return matchesKeyword && matchesFilter;
      });
    }

    function render() {
      var filtered = getFilteredRows();
      var totalPages = Math.max(1, Math.ceil(filtered.length / state.pageSize));
      if (state.page > totalPages) state.page = totalPages;

      // hide all rows first
      allRows.forEach(function (row) { row.style.display = 'none'; });

      var start = (state.page - 1) * state.pageSize;
      var pageRows = filtered.slice(start, start + state.pageSize);
      pageRows.forEach(function (row, index) {
        row.style.display = '';
        if (row.cells[0]) row.cells[0].textContent = String(start + index + 1);
      });

      // empty state toggle
      var emptyRow = container.querySelector('.js-empty-row');
      if (emptyRow) emptyRow.style.display = filtered.length === 0 && allRows.length > 0 ? '' : 'none';

      if (countEl) {
        var from = filtered.length === 0 ? 0 : start + 1;
        var to = Math.min(start + state.pageSize, filtered.length);
        countEl.textContent = 'Menampilkan ' + from + '-' + to + ' dari ' + filtered.length + ' data';
      }

      renderPagination(totalPages);
    }

    function renderPagination(totalPages) {
      if (!paginationEl) return;
      paginationEl.innerHTML = '';

      var prev = document.createElement('button');
      prev.innerHTML = '<i class="fa-solid fa-chevron-left"></i>';
      prev.type = 'button';
      prev.setAttribute('aria-label', 'Halaman sebelumnya');
      prev.disabled = state.page === 1;
      prev.addEventListener('click', function () { state.page--; render(); });
      paginationEl.appendChild(prev);

      for (var i = 1; i <= totalPages; i++) {
        (function (pageNum) {
          var btn = document.createElement('button');
          btn.textContent = pageNum;
          btn.type = 'button';
          btn.setAttribute('aria-label', 'Halaman ' + pageNum);
          if (pageNum === state.page) btn.setAttribute('aria-current', 'page');
          if (pageNum === state.page) btn.classList.add('active');
          btn.addEventListener('click', function () { state.page = pageNum; render(); });
          paginationEl.appendChild(btn);
        })(i);
      }

      var next = document.createElement('button');
      next.innerHTML = '<i class="fa-solid fa-chevron-right"></i>'; 
      next.type = 'button';
      next.setAttribute('aria-label', 'Halaman berikutnya');
      next.disabled = state.page === totalPages;
      next.addEventListener('click', function () { state.page++; render(); });
      paginationEl.appendChild(next);
    }

    if (searchInput) {
      searchInput.addEventListener('input', function () {
        state.keyword = searchInput.value.trim();
        state.page = 1;
        render();
      });
    }

    if (filterSelect) {
      filterSelect.addEventListener('change', function () {
        state.filter = filterSelect.value;
        state.page = 1;
        render();
      });
    }

    if (pageSizeSelect) {
      pageSizeSelect.addEventListener('change', function () {
        state.pageSize = parseInt(pageSizeSelect.value, 10);
        state.page = 1;
        render();
      });
    }

    render();
  });
}

/* --------------------------------------------------------------------------
   IMAGE PREVIEW ON UPLOAD
   Usage: <input type="file" class="js-image-input" data-preview="#previewBox" />
   <div id="previewBox" class="image-preview"><img></div>
   -------------------------------------------------------------------------- */
function initImagePreview() {
  var inputs = document.querySelectorAll('.js-image-input');
  inputs.forEach(function (input) {
    var previewSelector = input.dataset.preview;
    var previewBox = previewSelector ? document.querySelector(previewSelector) : null;
    var uploadBox = input.closest('.upload-box');
    if (uploadBox) {
      uploadBox.addEventListener('dragover', function (event) { event.preventDefault(); uploadBox.classList.add('dragover'); });
      uploadBox.addEventListener('dragleave', function () { uploadBox.classList.remove('dragover'); });
      uploadBox.addEventListener('drop', function (event) {
        event.preventDefault();
        uploadBox.classList.remove('dragover');
        if (event.dataTransfer && event.dataTransfer.files.length) {
          input.files = event.dataTransfer.files;
          input.dispatchEvent(new Event('change', { bubbles: true }));
        }
      });
    }

    input.addEventListener('change', function () {
      var file = input.files && input.files[0];
      if (!file || !previewBox) return;
      var img = previewBox.querySelector('img');
      var reader = new FileReader();
      reader.onload = function (e) {
        img.src = e.target.result;
        previewBox.classList.add('active');
      };
      reader.readAsDataURL(file);

      var label = uploadBox ? uploadBox.querySelector('.js-file-name') : null;
      if (label) label.textContent = file.name;
    });
  });
}

/* --------------------------------------------------------------------------
   DELETE CONFIRMATION MODAL
   Usage: <button class="btn-delete btn-icon js-delete-btn" data-action="{{ route(...) }}" data-name="Nama data">
   -------------------------------------------------------------------------- */
function initDeleteModal() {
  var modal = document.getElementById('deleteModal');
  if (!modal) return;

  var form = modal.querySelector('#deleteForm');
  var nameEl = modal.querySelector('.js-delete-name');
  var cancelBtn = modal.querySelector('.js-modal-cancel');
  var previousFocus = null;

  document.querySelectorAll('.js-delete-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      previousFocus = btn;
      var action = btn.dataset.action;
      var name = btn.dataset.name || 'data ini';
      if (form && action) form.setAttribute('action', action);
      if (nameEl) nameEl.textContent = name;
      modal.classList.add('open');
      modal.querySelector('.modal-box').focus();
    });
  });

  function closeModal() {
    modal.classList.remove('open');
    if (previousFocus) previousFocus.focus();
  }

  if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
  modal.addEventListener('click', function (e) {
    if (e.target === modal) closeModal();
  });
  document.addEventListener('keydown', function (e) {
    if (!modal.classList.contains('open')) return;
    if (e.key === 'Escape') closeModal();
    if (e.key === 'Tab') {
      var focusable = Array.prototype.slice.call(modal.querySelectorAll('button:not(:disabled)'));
      var first = focusable[0], last = focusable[focusable.length - 1];
      if (e.shiftKey && (document.activeElement === first || document.activeElement === modal.querySelector('.modal-box'))) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });
  form.addEventListener('submit', function () {
    var button = form.querySelector('[type="submit"]');
    button.disabled = true;
    button.textContent = 'Menghapus…';
  });
}

function initLightbox() {
  var lightbox = document.getElementById('galleryLightbox');
  if (!lightbox) return;
  var image = lightbox.querySelector('img');
  var close = lightbox.querySelector('.lightbox-close');
  var opener = null;
  function hide() {
    lightbox.hidden = true;
    image.removeAttribute('src');
    if (opener) opener.focus();
  }
  document.querySelectorAll('.js-lightbox').forEach(function (button) {
    button.addEventListener('click', function () {
      opener = button;
      image.src = button.dataset.src;
      image.alt = button.dataset.alt || 'Foto galeri';
      lightbox.hidden = false;
      close.focus();
    });
  });
  close.addEventListener('click', hide);
  lightbox.addEventListener('click', function (event) { if (event.target === lightbox) hide(); });
  document.addEventListener('keydown', function (event) {
    if (lightbox.hidden) return;
    if (event.key === 'Escape') hide();
    if (event.key === 'Tab') { event.preventDefault(); close.focus(); }
  });
}
