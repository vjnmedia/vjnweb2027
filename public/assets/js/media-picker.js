/**
 * VJN CMS — Reusable Media Picker Component
 *
 * Allows any CMS module editor (News, Programs, Publications, Staff, Hero Slider)
 * to open the media library in a modal, search/filter/upload, and bind selected media.
 */

window.MediaPicker = (function () {
    let modalInstance = null;
    let currentOptions = {};
    let selectedItems = [];
    let currentPage = 1;
    let totalPages = 1;

    // Create Modal DOM dynamically if not present
    function createModalDOM() {
        if (document.getElementById('vjnMediaPickerModal')) return;

        const modalHtml = `
            <div class="modal fade" id="vjnMediaPickerModal" tabindex="-1" aria-hidden="true" style="z-index: 1080;">
                <div class="modal-dialog modal-dialog-scrollable modal-xl modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg rounded-3">
                        <div class="modal-header bg-light border-bottom py-3 px-4">
                            <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2" id="vjnMediaPickerTitle">
                                <i class="bi bi-images text-primary"></i> Select Media
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        
                        <!-- Tabs: Browse Library vs Upload New -->
                        <div class="px-4 pt-3 border-bottom bg-light d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <ul class="nav nav-pills nav-fill gap-2" id="pickerNavTabs">
                                <li class="nav-item">
                                    <button class="nav-link active btn-sm rounded-pill px-4 fw-semibold" id="pickerTabBrowse" onclick="MediaPicker.switchTab('browse')">
                                        <i class="bi bi-grid-3x3-gap-fill me-1"></i> Media Library
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link btn-sm rounded-pill px-4 fw-semibold" id="pickerTabUpload" onclick="MediaPicker.switchTab('upload')">
                                        <i class="bi bi-cloud-arrow-up-fill me-1"></i> Upload New Asset
                                    </button>
                                </li>
                            </ul>
                            
                            <!-- Search & Folder Filters -->
                            <div class="d-flex align-items-center gap-2" id="pickerFilterControls">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                                    <input type="text" id="pickerSearchInput" class="form-control form-control-sm border-start-0" placeholder="Search media...">
                                </div>
                                <select id="pickerFolderSelect" class="form-select form-select-sm" style="max-width: 180px;">
                                    <option value="">All Folders</option>
                                </select>
                            </div>
                        </div>

                        <div class="modal-body p-4" style="min-height: 420px;">
                            <!-- Browse Panel -->
                            <div id="pickerBrowsePanel">
                                <div id="pickerItemsGrid" class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 g-3">
                                    <!-- Dynamic Items -->
                                </div>
                                
                                <div id="pickerLoading" class="text-center py-5 d-none">
                                    <div class="spinner-border text-primary" role="status"></div>
                                    <div class="small text-muted mt-2">Loading media assets...</div>
                                </div>

                                <div id="pickerEmptyState" class="text-center py-5 d-none">
                                    <div class="text-muted mb-2"><i class="bi bi-images fs-1 text-secondary"></i></div>
                                    <h6 class="fw-bold text-dark mb-1">No media assets found</h6>
                                    <p class="small text-muted mb-0">Try changing your search terms or upload a new file.</p>
                                </div>

                                <!-- Pagination Buttons -->
                                <div id="pickerPagination" class="d-flex justify-content-between align-items-center pt-3 border-top mt-3 d-none">
                                    <span class="small text-muted" id="pickerPageInfo">Page 1 of 1</span>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-secondary" id="pickerBtnPrev" onclick="MediaPicker.prevPage()">&laquo; Prev</button>
                                        <button type="button" class="btn btn-outline-secondary" id="pickerBtnNext" onclick="MediaPicker.nextPage()">Next &raquo;</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Upload Panel -->
                            <div id="pickerUploadPanel" class="d-none">
                                <div id="pickerDropzone" class="border border-2 border-dashed rounded-3 p-5 text-center bg-light cursor-pointer">
                                    <input type="file" id="pickerFileInput" multiple class="d-none">
                                    <div class="rounded-circle bg-white shadow-sm d-inline-flex p-3 mb-3 text-primary">
                                        <i class="bi bi-cloud-upload display-6"></i>
                                    </div>
                                    <h5 class="fw-bold text-dark mb-1">Drop files here to upload</h5>
                                    <p class="text-muted small mb-3">or browse from your computer</p>
                                    <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold" style="background: var(--accent); border-color: var(--accent);" onclick="document.getElementById('pickerFileInput').click()">
                                        <i class="bi bi-folder2-open me-1"></i> Browse Files
                                    </button>
                                </div>
                                <div id="pickerUploadQueue" class="mt-3 d-none d-flex flex-column gap-2"></div>
                            </div>
                        </div>

                        <div class="modal-footer bg-light border-top py-3 px-4 d-flex justify-content-between">
                            <div class="small text-muted">
                                <span id="pickerSelectedCount">0</span> selected
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold" id="pickerBtnConfirm" style="background: var(--accent); border-color: var(--accent);" onclick="MediaPicker.confirmSelection()">
                                    Select Asset
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', modalHtml);
        initPickerEvents();
    }

    function initPickerEvents() {
        const searchInput = document.getElementById('pickerSearchInput');
        const folderSelect = document.getElementById('pickerFolderSelect');
        const dropzone = document.getElementById('pickerDropzone');
        const fileInput = document.getElementById('pickerFileInput');

        let debounceTimer = null;
        searchInput.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                currentPage = 1;
                fetchItems();
            }, 300);
        });

        folderSelect.addEventListener('change', () => {
            currentPage = 1;
            fetchItems();
        });

        // Drag & Drop
        if (dropzone && fileInput) {
            ['dragenter', 'dragover'].forEach(name => {
                dropzone.addEventListener(name, (e) => {
                    e.preventDefault();
                    dropzone.classList.add('bg-white');
                });
            });
            ['dragleave', 'drop'].forEach(name => {
                dropzone.addEventListener(name, (e) => {
                    e.preventDefault();
                    dropzone.classList.remove('bg-white');
                });
            });
            dropzone.addEventListener('drop', (e) => {
                if (e.dataTransfer.files.length) uploadFiles(e.dataTransfer.files);
            });
            fileInput.addEventListener('change', (e) => {
                if (e.target.files.length) uploadFiles(e.target.files);
            });
        }
    }

    function fetchFolders() {
        const baseUrl = window.SITE_URL || '';
        fetch(`${baseUrl}/api/media/folders.php?action=list`)
            .then(r => r.json())
            .then(res => {
                if (res.success && res.folders) {
                    const sel = document.getElementById('pickerFolderSelect');
                    sel.innerHTML = '<option value="">All Folders</option>' + res.folders.map(f => `
                        <option value="${f.id}">📁 ${f.name} (${f.media_count})</option>
                    `).join('');
                }
            });
    }

    function fetchItems() {
        const grid = document.getElementById('pickerItemsGrid');
        const loading = document.getElementById('pickerLoading');
        const empty = document.getElementById('pickerEmptyState');
        const pagination = document.getElementById('pickerPagination');
        const search = document.getElementById('pickerSearchInput').value;
        const folderId = document.getElementById('pickerFolderSelect').value;

        grid.innerHTML = '';
        loading.classList.remove('d-none');
        empty.classList.add('d-none');
        pagination.classList.add('d-none');

        const baseUrl = window.SITE_URL || '';
        const params = new URLSearchParams({
            page: currentPage,
            per_page: 24,
            type: currentOptions.type || '',
            folder_id: folderId || '',
            search: search || '',
            sort: 'newest'
        });

        fetch(`${baseUrl}/api/media/list.php?${params.toString()}`)
            .then(r => r.json())
            .then(res => {
                loading.classList.add('d-none');
                if (!res.success || !res.items || res.items.length === 0) {
                    empty.classList.remove('d-none');
                    return;
                }

                totalPages = res.total_pages || 1;
                document.getElementById('pickerPageInfo').textContent = `Page ${res.page} of ${totalPages} (${res.total_items} total)`;
                document.getElementById('pickerBtnPrev').disabled = (currentPage <= 1);
                document.getElementById('pickerBtnNext').disabled = (currentPage >= totalPages);
                pagination.classList.remove('d-none');

                res.items.forEach(item => {
                    const isSelected = selectedItems.some(i => i.id === item.id);
                    const col = document.createElement('div');
                    col.className = 'col';
                    
                    const thumbUrl = item.thumbnail_url || item.file_url;
                    let inner = '';
                    if (item.file_type === 'image') {
                        inner = `<img src="${thumbUrl}" alt="${item.alt_text || item.title}" class="w-100 h-100 object-fit-cover">`;
                    } else if (item.extension === 'pdf') {
                        inner = `<div class="d-flex flex-column align-items-center justify-content-center h-100 p-2 text-center"><i class="bi bi-file-earmark-pdf-fill text-danger fs-1"></i><span class="badge bg-danger mt-1">PDF</span></div>`;
                    } else {
                        inner = `<div class="d-flex flex-column align-items-center justify-content-center h-100 p-2 text-center"><i class="bi bi-file-earmark text-secondary fs-1"></i><span class="badge bg-secondary mt-1">${item.extension.toUpperCase()}</span></div>`;
                    }

                    col.innerHTML = `
                        <div class="card h-100 border rounded-3 overflow-hidden position-relative cursor-pointer transition-all ${isSelected ? 'border-primary shadow' : 'border-light'}" style="${isSelected ? 'border-width: 2px !important;' : ''}" onclick="MediaPicker.toggleItem(${JSON.stringify(item).replace(/"/g, '&quot;')})">
                            <div class="ratio ratio-1x1 bg-light">
                                ${inner}
                            </div>
                            <div class="p-2 border-top bg-white">
                                <div class="small fw-semibold text-truncate text-dark" title="${item.title || item.original_name}">${item.title || item.original_name}</div>
                                <div class="d-flex justify-content-between text-muted" style="font-size: 0.7rem;">
                                    <span class="text-uppercase">${item.extension}</span>
                                    <span>${item.formatted_size}</span>
                                </div>
                            </div>
                            ${isSelected ? '<div class="position-absolute top-0 end-0 p-2"><span class="badge bg-primary rounded-circle"><i class="bi bi-check"></i></span></div>' : ''}
                        </div>
                    `;
                    grid.appendChild(col);
                });
            })
            .catch(err => {
                loading.classList.add('d-none');
                empty.classList.remove('d-none');
            });
    }

    function uploadFiles(files) {
        const queue = document.getElementById('pickerUploadQueue');
        queue.classList.remove('d-none');
        const folderId = document.getElementById('pickerFolderSelect').value;
        const baseUrl = window.SITE_URL || '';
        const token = window.CSRF_TOKEN || '';

        Array.from(files).forEach((file, index) => {
            const row = document.createElement('div');
            row.className = 'p-2 bg-white border rounded-2 d-flex align-items-center justify-content-between gap-2 small';
            row.innerHTML = `
                <div class="text-truncate fw-medium text-dark" style="max-width: 260px;">${file.name}</div>
                <div class="progress flex-grow-1" style="height: 6px;"><div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" id="ppk-${index}" style="width: 0%;"></div></div>
                <span id="stpk-${index}" class="text-muted" style="min-width: 40px; text-align: right;">0%</span>
            `;
            queue.appendChild(row);

            const formData = new FormData();
            formData.append('file', file);
            formData.append('csrf_token', token);
            if (folderId) formData.append('folder_id', folderId);

            const xhr = new XMLHttpRequest();
            xhr.open('POST', `${baseUrl}/api/media/upload.php`, true);
            xhr.upload.onprogress = (e) => {
                if (e.lengthComputable) {
                    const p = Math.round((e.loaded / e.total) * 100);
                    document.getElementById(`ppk-${index}`).style.width = p + '%';
                    document.getElementById(`stpk-${index}`).textContent = p + '%';
                }
            };
            xhr.onload = () => {
                try {
                    const res = JSON.parse(xhr.responseText);
                    if (xhr.status === 200 && res.success) {
                        document.getElementById(`ppk-${index}`).classList.remove('progress-bar-animated', 'bg-primary');
                        document.getElementById(`ppk-${index}`).classList.add('bg-success');
                        document.getElementById(`stpk-${index}`).innerHTML = '<span class="text-success fw-bold">✓</span>';
                        // Switch back to browse tab and refresh
                        setTimeout(() => {
                            MediaPicker.switchTab('browse');
                            currentPage = 1;
                            fetchItems();
                        }, 800);
                    } else {
                        document.getElementById(`ppk-${index}`).classList.add('bg-danger');
                        document.getElementById(`stpk-${index}`).innerHTML = '<span class="text-danger fw-bold">✗</span>';
                    }
                } catch (e) {
                    document.getElementById(`ppk-${index}`).classList.add('bg-danger');
                }
            };
            xhr.send(formData);
        });
    }

    return {
        open: function (options = {}) {
            createModalDOM();
            currentOptions = Object.assign({
                type: 'all', // 'image' | 'document' | 'video' | 'audio' | 'all'
                multiple: false,
                title: 'Select Media',
                onSelect: function () {}
            }, options);

            selectedItems = [];
            document.getElementById('vjnMediaPickerTitle').innerHTML = `<i class="bi bi-images text-primary"></i> ${currentOptions.title}`;
            document.getElementById('pickerBtnConfirm').textContent = currentOptions.multiple ? 'Select Assets' : 'Select Asset';
            document.getElementById('pickerSearchInput').value = '';
            document.getElementById('pickerSelectedCount').textContent = '0';

            fetchFolders();
            this.switchTab('browse');
            currentPage = 1;
            fetchItems();

            const modalEl = document.getElementById('vjnMediaPickerModal');
            modalInstance = new bootstrap.Modal(modalEl);
            modalInstance.show();
        },

        switchTab: function (tab) {
            const btnBrowse = document.getElementById('pickerTabBrowse');
            const btnUpload = document.getElementById('pickerTabUpload');
            const panelBrowse = document.getElementById('pickerBrowsePanel');
            const panelUpload = document.getElementById('pickerUploadPanel');
            const filterControls = document.getElementById('pickerFilterControls');

            if (tab === 'upload') {
                btnBrowse.classList.remove('active');
                btnUpload.classList.add('active');
                panelBrowse.classList.add('d-none');
                panelUpload.classList.remove('d-none');
                filterControls.classList.add('d-none');
            } else {
                btnUpload.classList.remove('active');
                btnBrowse.classList.add('active');
                panelUpload.classList.add('d-none');
                panelBrowse.classList.remove('d-none');
                filterControls.classList.remove('d-none');
            }
        },

        toggleItem: function (item) {
            if (currentOptions.multiple) {
                const idx = selectedItems.findIndex(i => i.id === item.id);
                if (idx > -1) {
                    selectedItems.splice(idx, 1);
                } else {
                    selectedItems.push(item);
                }
            } else {
                selectedItems = [item];
            }

            document.getElementById('pickerSelectedCount').textContent = selectedItems.length;
            fetchItems(); // refresh selection highlight
        },

        prevPage: function () {
            if (currentPage > 1) {
                currentPage--;
                fetchItems();
            }
        },

        nextPage: function () {
            if (currentPage < totalPages) {
                currentPage++;
                fetchItems();
            }
        },

        confirmSelection: function () {
            if (!selectedItems.length) {
                alert('Please select at least one media asset.');
                return;
            }

            if (typeof currentOptions.onSelect === 'function') {
                if (currentOptions.multiple) {
                    currentOptions.onSelect(selectedItems);
                } else {
                    currentOptions.onSelect(selectedItems[0]);
                }
            }

            if (modalInstance) {
                modalInstance.hide();
            }
        }
    };
})();
