
$(document).ready(function () {

    // Update active sidebar link
    function updateActiveSidebarLink(url) {

        const currentPath = new URL(url, window.location.origin).pathname;

        $('.admin-sidebar .sidebar-link').removeClass('active');

        $('.admin-sidebar .sidebar-link').each(function () {

            const linkPath = new URL(this.href, window.location.origin).pathname;

            if (linkPath === currentPath) {
                $(this).addClass('active');
            }

        });
    }

    // Load page content without replacing the common layout
    function loadPage(url, updateHistory = true) {

        $.ajax({
            url: url,
            type: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },

            success: function (response) {

                // Parse the complete HTML response
                const parser = new DOMParser();
                const documentPage = parser.parseFromString(response, 'text/html');

                // Find main content
                const pageContent = documentPage.querySelector('#main-content');

                if (pageContent) {

                    // Replace only main content
                    $('#main-content').html(pageContent.innerHTML);

                    // Update browser tab title
                    document.title = documentPage.title;

                } else {

                    // Login/Register partial response
                    $('#main-content').html(response);

                }

                if (updateHistory) {
                    window.history.pushState({}, '', url);
                }

                // Update active sidebar link
                updateActiveSidebarLink(url);

                // Scroll to top
                window.scrollTo(0, 0);

                // Initialize Bootstrap toasts
                $('#main-content').find('.toast').each(function () {
                    bootstrap.Toast.getOrCreateInstance(this).show();
                });
            },

            error: function (xhr) {
                console.error('Page loading failed:', xhr.responseText);
            }
        });
    }

    // Global AJAX Navigation
    $(document).on('click', 'a[data-ajax="true"]', function (e) {

        const url = $(this).attr('href');

        if (!url || url === '#') return;

        const targetUrl = new URL(url, window.location.href);

        // Only handle same-origin links
        if (targetUrl.origin !== window.location.origin) return;

        e.preventDefault();

        if (targetUrl.href === window.location.href) return;

        loadPage(targetUrl.href);
    });

    // Browser Back / Forward
    window.addEventListener('popstate', function () {

        loadPage(window.location.href, false);

    });

});
