/**
 * VJN CMS — Internal Link Picker
 *
 * Lets an admin search Pages, Programs, News, Publications, Gallery albums
 * and Events instead of hand-typing a URL path (and risking a typo that
 * silently 404s). Mirrors media-picker.js's modal pattern.
 */

window.LinkPicker = (function () {
    let modalInstance = null;
    let currentOptions = {};
    let debounceTimer = null;

    function createModalDOM() {
        if (document.getElementById('vjnLinkPickerModal')) return;

        const modalHtml = `
            <div class="modal fade" id="vjnLinkPickerModal" tabindex="-1" aria-hidden="true" style="z-index: 1080;">
                <div class="modal-dialog modal-dialog-scrollable modal-lg modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg rounded-3">
                        <div class="modal-header bg-light border-bottom py-3 px-4">
                            <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                                <i class="bi bi-link-45deg text-primary"></i> Select a Link
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="px-4 pt-3 border-bottom bg-light d-flex align-items-center gap-2 flex-wrap">
                            <div class="input-group input-group-sm" style="max-width: 320px;">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                                <input type="text" id="linkPickerSearch" class="form-control border-start-0" placeholder="Search pages, programs, news…">
                            </div>
                            <select id="linkPickerType" class="form-select form-select-sm" style="max-width: 170px;">
                                <option value="">All content types</option>
                                <option value="pages">Pages</option>
                                <option value="programs">Programs</option>
                                <option value="news">News</option>
                                <option value="publications">Publications</option>
                                <option value="gallery">Gallery Albums</option>
                                <option value="events">Events</option>
                            </select>
                        </div>
                        <div class="modal-body p-0" style="min-height: 360px; max-height: 420px;">
                            <div id="linkPickerResults" class="list-group list-group-flush"></div>
                            <div id="linkPickerLoading" class="text-center py-5 d-none">
                                <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                                <div class="small text-muted mt-2">Searching…</div>
                            </div>
                            <div id="linkPickerEmpty" class="text-center py-5 d-none">
                                <i class="bi bi-search fs-1 text-secondary d-block mb-2"></i>
                                <div class="small text-muted">No matches. Try a different search term.</div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top py-3 px-4">
                            <div class="input-group input-group-sm me-auto" style="max-width: 320px;">
                                <span class="input-group-text bg-white">or type a URL</span>
                                <input type="text" id="linkPickerManualUrl" class="form-control" placeholder="https:// or a path">
                                <button type="button" class="btn btn-outline-secondary" id="linkPickerManualBtn">Use</button>
                            </div>
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', modalHtml);

        document.getElementById('linkPickerSearch').addEventListener('input', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(fetchResults, 300);
        });
        document.getElementById('linkPickerType').addEventListener('change', fetchResults);
        document.getElementById('linkPickerManualBtn').addEventListener('click', function () {
            const val = document.getElementById('linkPickerManualUrl').value.trim();
            if (!val) return;
            selectResult({ url: val, label: val });
        });
    }

    function fetchResults() {
        const results = document.getElementById('linkPickerResults');
        const loading = document.getElementById('linkPickerLoading');
        const empty = document.getElementById('linkPickerEmpty');
        const q = document.getElementById('linkPickerSearch').value;
        const type = document.getElementById('linkPickerType').value;

        results.innerHTML = '';
        empty.classList.add('d-none');
        loading.classList.remove('d-none');

        const baseUrl = window.SITE_URL || '';
        const params = new URLSearchParams({ q: q || '', type: type || '' });

        fetch(`${baseUrl}/api/links/search?${params.toString()}`)
            .then(r => r.json())
            .then(res => {
                loading.classList.add('d-none');
                if (!res.success || !res.results || res.results.length === 0) {
                    empty.classList.remove('d-none');
                    return;
                }
                res.results.forEach(item => {
                    const row = document.createElement('button');
                    row.type = 'button';
                    row.className = 'list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 px-4';
                    row.innerHTML = `
                        <div>
                            <span class="badge bg-light text-dark border me-2">${item.type}</span>
                            <span class="fw-semibold text-dark">${item.label}</span>
                            <div class="small text-muted">${item.sublabel || ''}</div>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    `;
                    row.addEventListener('click', () => selectResult(item));
                    results.appendChild(row);
                });
            })
            .catch(() => {
                loading.classList.add('d-none');
                empty.classList.remove('d-none');
            });
    }

    function selectResult(item) {
        if (typeof currentOptions.onSelect === 'function') {
            currentOptions.onSelect(item);
        }
        if (modalInstance) modalInstance.hide();
    }

    return {
        open: function (options = {}) {
            createModalDOM();
            currentOptions = Object.assign({ onSelect: function () {} }, options);
            document.getElementById('linkPickerSearch').value = '';
            document.getElementById('linkPickerType').value = '';
            document.getElementById('linkPickerManualUrl').value = '';
            fetchResults();

            const modalEl = document.getElementById('vjnLinkPickerModal');
            modalInstance = new bootstrap.Modal(modalEl);
            modalInstance.show();
        }
    };
})();
