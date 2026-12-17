/* ==========================================================================
   TASTY FOOD — ADMIN PANEL SCRIPT
   Pure JavaScript — no dependencies
   ========================================================================== */

document.addEventListener('DOMContentLoaded', function () {
  initSidebar();
  initProfileDropdown();
  initDataTables();
  initImagePreview();
  initDeleteModal();
});

/* --------------------------------------------------------------------------
   SIDEBAR: collapse (desktop) + hamburger (mobile)
   -------------------------------------------------------------------------- */
function initSidebar() {
  var wrapper = document.querySelector('.admin-wrapper');
  var toggleBtn = document.getElementById('sidebarToggle');
  var backdrop = document.getElementById('sidebarBackdrop');
  if (!wrapper || !toggleBtn) return;

  function isMobile() {
    return window.innerWidth <= 1024;
  }

  toggleBtn.addEventListener('click', function () {
    if (isMobile()) {
      wrapper.classList.toggle('sidebar-mobile-open');
      if (backdrop) backdrop.classList.toggle('show', wrapper.classList.contains('sidebar-mobile-open'));
    } else {
      wrapper.classList.toggle('sidebar-collapsed');
      localStorage.setItem('tf_sidebar_collapsed', wrapper.classList.contains('sidebar-collapsed') ? '1' : '0');
    }
  });

  if (backdrop) {
    backdrop.addEventListener('click', function () {
      wrapper.classList.remove('sidebar-mobile-open');
      backdrop.classList.remove('show');
    });
  }

  // restore collapsed state on desktop
  if (!isMobile() && localStorage.getItem('tf_sidebar_collapsed') === '1') {
    wrapper.classList.add('sidebar-collapsed');
  }

  window.addEventListener('resize', function () {
    if (!isMobile()) {
      wrapper.classList.remove('sidebar-mobile-open');
      if (backdrop) backdrop.classList.remove('show');
    }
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
  });

  document.addEventListener('click', function (e) {
    if (!dropdown.contains(e.target) && !trigger.contains(e.target)) {
      dropdown.classList.remove('open');
    }
  });
}

/* --------------------------------------------------------------------------
   DATA TABLE: search filter + custom client-side pagination
   Usage: wrap a <table class="data-table"> inside
   <div class="js-datatable" data-page-size="10">
       <input class="js-table-search" />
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
    var pageSizeSelect = container.querySelector('.js-page-size');
    var paginationEl = container.querySelector('.js-table-pagination');
    var countEl = container.querySelector('.js-table-count');

    var state = {
      page: 1,
      pageSize: pageSizeSelect ? parseInt(pageSizeSelect.value, 10) : parseInt(container.dataset.pageSize || '10', 10),
      keyword: ''
    };

    function getFilteredRows() {
      if (!state.keyword) return allRows;
      var kw = state.keyword.toLowerCase();
      return allRows.filter(function (row) {
        return row.textContent.toLowerCase().indexOf(kw) !== -1;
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
      pageRows.forEach(function (row) { row.style.display = ''; });

      // empty state toggle
      var emptyRow = container.querySelector('.js-empty-row');
      if (emptyRow) emptyRow.style.display = filtered.length === 0 ? '' : 'none';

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
      prev.disabled = state.page === 1;
      prev.addEventListener('click', function () { state.page--; render(); });
      paginationEl.appendChild(prev);

      for (var i = 1; i <= totalPages; i++) {
        (function (pageNum) {
          var btn = document.createElement('button');
          btn.textContent = pageNum;
          if (pageNum === state.page) btn.classList.add('active');
          btn.addEventListener('click', function () { state.page = pageNum; render(); });
          paginationEl.appendChild(btn);
        })(i);
      }

      var next = document.createElement('button');
      next.innerHTML = '<i class="fa-solid fa-chevron-right"></i>';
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

  document.querySelectorAll('.js-delete-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var action = btn.dataset.action;
      var name = btn.dataset.name || 'data ini';
      if (form && action) form.setAttribute('action', action);
      if (nameEl) nameEl.textContent = name;
      modal.classList.add('open');
    });
  });

  function closeModal() { modal.classList.remove('open'); }

  if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
  modal.addEventListener('click', function (e) {
    if (e.target === modal) closeModal();
  });
}
