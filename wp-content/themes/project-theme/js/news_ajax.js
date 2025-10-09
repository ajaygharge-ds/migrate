jQuery(function ($) {
  var paged = 2;
  const postsPerPage = 9;
  let loading = false;
  const highlighted = window.highlightedIds || [];

  $(".btn-wrap").on("click", ".view-more-news", function (e) {
    e.preventDefault();
    if (loading) return;
    loading = true;
    var $btn = $(this);
    const $loader = $btn.siblings(".loader");

    $btn.hide();
    $loader.show();

    $.post(newsAjax.ajaxurl, {
      action: "load_more_news",
      paged: paged,
      per_page: postsPerPage,
      highlighted: highlighted,
      _ajax_nonce: newsAjax.nonce,
    }).done(function (res) {
      if (res.success && res.data.html) {
        $(".swiper-wrapper1").append(res.data.html);
        paged++;
        if (paged > res.data.total_pages) {
          $btn.hide();
        } else {
          $btn.show();
        }
      } else {
        $btn.hide();
      }
      $loader.hide();
      loading = false;
    });
  });
});
