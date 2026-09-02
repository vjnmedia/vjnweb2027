/**
 * Vision Jeunesse Nouvelle — Publications Repository
 *
 * Grid/list view toggle. Purely a per-browser display preference — it does
 * not change what is fetched or filtered, so it is safe to store in
 * localStorage and safe to no-op if storage is unavailable.
 */
(function () {
    'use strict';

    var STORAGE_KEY = 'vjn_publications_view';

    function readStoredView() {
        try {
            var v = window.localStorage.getItem(STORAGE_KEY);
            return (v === 'grid' || v === 'list') ? v : null;
        } catch (e) {
            return null;
        }
    }

    function writeStoredView(v) {
        try {
            window.localStorage.setItem(STORAGE_KEY, v);
        } catch (e) {
            // Private browsing / storage disabled — the toggle still works
            // for the current page view, it just won't be remembered.
        }
    }

    function init() {
        var repo = document.querySelector('[data-pub-repo]');
        if (!repo) {
            return;
        }

        var buttons = repo.querySelectorAll('[data-pub-view]');
        var stored = readStoredView();
        if (stored) {
            setView(repo, buttons, stored);
        }

        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var view = btn.getAttribute('data-pub-view');
                setView(repo, buttons, view);
                writeStoredView(view);
            });
        });

        // If the active filter tab is scrolled out of view (many tabs on a
        // narrow screen), bring it into frame without moving the whole page.
        var activeTab = repo.querySelector('.pub-tab.is-active');
        var rail = repo.querySelector('[data-pub-tabs-rail]');
        if (activeTab && rail) {
            var railRect = rail.getBoundingClientRect();
            var tabRect = activeTab.getBoundingClientRect();
            if (tabRect.left < railRect.left || tabRect.right > railRect.right) {
                activeTab.scrollIntoView({ inline: 'center', block: 'nearest' });
            }
        }
    }

    function setView(repo, buttons, view) {
        repo.setAttribute('data-view', view);
        buttons.forEach(function (btn) {
            var isActive = btn.getAttribute('data-pub-view') === view;
            btn.classList.toggle('is-active', isActive);
            btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
