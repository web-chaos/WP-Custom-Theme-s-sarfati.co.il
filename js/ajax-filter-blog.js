jQuery(document).ready(function($) {
    let data_tag_ids = [];
    let this_category_id = $('#filter_blog').data('category-id');

    $('#filter_blog .tag-item:not(.link-item)').on('click keydown', function(e) {
        if (e.type === 'click' || (e.type === 'keydown' && e.key === 'Enter')) {
            e.preventDefault();
            let data_tag_id = $(this).data('tag-id');

            if (data_tag_ids.includes(data_tag_id)) {
                data_tag_ids = data_tag_ids.filter(item => item !== data_tag_id);
                $(this).removeClass('active').attr({'aria-selected': 'false', 'tabindex': '-1'});
            } else {
                data_tag_ids.push(data_tag_id);
                $(this).addClass('active').attr({'aria-selected': 'true', 'tabindex': '0'});
            }

            loadFilteredPosts(1, true);
        }
    });

    $(document).on('click', '.pagination-posts.ajax-btns a', function(e) {
        e.preventDefault();
        let url = new URL($(this).attr('href'), window.location.origin);
        let paged = url.searchParams.get("paged") || 1;
        loadFilteredPosts(paged, true);
    });

    function loadFilteredPosts(paged, updateURL) {
        $.ajax({
            url: ajax_filter_params.ajax_url,
            type: 'POST',
            data: {
                action: 'filter_posts',
                filter_data: data_tag_ids,
                category_id: this_category_id,
                page: paged
            },
            beforeSend: function() {
                $('#posts-container').addClass('loading');
            },
            success: function(response) {
                $('#posts-container').html(response);
                if (updateURL) {
                    let newUrl = window.location.pathname + '?paged=' + paged;
                    if (data_tag_ids.length) {
                        newUrl += '&tags=' + data_tag_ids.join(',');
                    }
                    history.pushState(null, '', newUrl);
                }
            },
            complete: function() {
                $('#posts-container').removeClass('loading');
            },
            error: function(error) {
                console.log(error);
            }
        });
    }

    // Обработка навигации назад/вперед в браузере
    window.addEventListener('popstate', function() {
        let params = new URLSearchParams(window.location.search);
        let paged = params.get('paged') || 1;
        let tags = params.get('tags') ? params.get('tags').split(',').map(Number) : [];
        data_tag_ids = tags;
        loadFilteredPosts(paged, false);
    });
});
