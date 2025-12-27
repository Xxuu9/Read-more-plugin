jQuery(document).ready(function ($) {
  $(".clickit-readmore-toggle").on("click", function () {
    var target = $(this).data("target");
    var hiddenText = $("#" + target);
    console.log(target);

    if (hiddenText.is(":visible")) {
      hiddenText.slideUp();
      $(this).text("Read More");
    } else {
      hiddenText.slideDown();
      $(this).text("Read Less");
    }
  });
});
