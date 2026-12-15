//
$(document).ready(function () {

    // Global AJAX Navigation
    $(document).on('click', 'a[data-ajax="true"]', function (e) {
        e.preventDefault();

        let url = $(this).attr('href');

        if (!url || url === '#') return;

        $.ajax({
            url: url,
            type: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },

            success: function (response) {
                $('#main-content').html(response);

                window.history.pushState({}, '', url);

                window.scrollTo(0, 0);
            },

            error: function (xhr) {
                console.error(xhr.responseText);
            }
        });
    });

    // Browser Back / Forward
    window.addEventListener('popstate', function () {
        $.ajax({
            url: window.location.href,
            type: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },

            success: function (response) {
                $('#main-content').html(response);
                window.scrollTo(0, 0);
            }
        });
    });

});