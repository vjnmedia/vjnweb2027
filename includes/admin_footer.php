<?php
/**
 * Unified Admin Footer Component
 * Closes layout and initializes client scripts, modals, tooltips
 */
if (!defined('APP_ROOT')) die('Configuration not loaded.');
?>
    </main><!-- End admin-content -->
</div><!-- End admin-main -->

<!-- Global Confirmation Modal -->
<div class="modal fade" id="adminConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body text-center p-4">
                <div class="mb-3 text-warning">
                    <i class="bi bi-exclamation-triangle-fill display-5"></i>
                </div>
                <h5 class="fw-bold mb-2" id="adminConfirmTitle">Are you sure?</h5>
                <p class="text-muted small mb-4" id="adminConfirmMessage">This action cannot be undone.</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <a href="#" id="adminConfirmBtn" class="btn btn-danger rounded-pill px-4">Confirm</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Sidebar Collapse Controller
    let isCollapsed = localStorage.getItem('vjn_sidebar_collapsed') === 'true';
    const sidebar = document.getElementById('adminSidebar');
    const main = document.getElementById('adminMain');
    const backdrop = document.getElementById('sidebarBackdrop');

    function applySidebarState() {
        if (window.innerWidth >= 992) {
            if (isCollapsed) {
                sidebar.classList.add('collapsed');
                main.classList.add('expanded');
            } else {
                sidebar.classList.remove('collapsed');
                main.classList.remove('expanded');
            }
        }
    }

    function toggleSidebar() {
        if (window.innerWidth < 992) {
            sidebar.classList.toggle('mobile-open');
            backdrop.classList.toggle('active');
        } else {
            isCollapsed = !isCollapsed;
            localStorage.setItem('vjn_sidebar_collapsed', isCollapsed);
            applySidebarState();
        }
    }

    function closeMobileSidebar() {
        sidebar.classList.remove('mobile-open');
        backdrop.classList.remove('active');
    }

    applySidebarState();

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 992) {
            closeMobileSidebar();
            applySidebarState();
        }
    });

    // Confirmation Modal Helper
    function confirmAction(url, message = 'Are you sure you want to perform this action?', title = 'Confirm Action', btnClass = 'btn-danger') {
        document.getElementById('adminConfirmTitle').innerText = title;
        document.getElementById('adminConfirmMessage').innerText = message;
        const btn = document.getElementById('adminConfirmBtn');
        btn.href = url;
        btn.className = 'btn rounded-pill px-4 ' + btnClass;
        const modal = new bootstrap.Modal(document.getElementById('adminConfirmModal'));
        modal.show();
        return false;
    }

    // Client-side Table Filter Helper
    function initTableFilter(inputId, tableId) {
        const input = document.getElementById(inputId);
        const table = document.getElementById(tableId);
        if (!input || !table) return;

        input.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            const rows = table.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });
    }
</script>
</body>
</html>
