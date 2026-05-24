$(document).ready(function () {
    // Bắt sự kiện khi gõ phím vào ô input có id="keywords"
    $("#keywords").keyup(function () {
        var query = $(this).val();
        var url_search = $(this).data("url");

        if (query.length > 0) {
            $.ajax({
                url: url_search,
                method: "GET",
                data: { query: query },
                success: function (data) {
                    $("#search-ajax-result").fadeIn();

                    $("#search-ajax-result").html(data);
                },
            });
        } else {
            $("#search-ajax-result").fadeOut();
        }
    });
    $(document).on("click", function (e) {
        if (!$(e.target).closest(".header-search").length) {
            $("#search-ajax-result").fadeOut();
        }
    });
});
