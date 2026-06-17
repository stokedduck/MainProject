
    // jquery code
  $(document).ready(function() {
    $('.nav-link').click(function() {
      $(this).siblings('.submenu').toggle();
    });
  });
