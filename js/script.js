document.addEventListener("DOMContentLoaded", function () {
  var myButton = document.getElementById("saifulBackToTop");

  if (myButton) {
    // Show button when user scrolls down 300px from the top.
    window.addEventListener("scroll", function () {
      if (
        document.body.scrollTop > 300 ||
        document.documentElement.scrollTop > 300
      ) {
        myButton.style.display = "block";
      } else {
        myButton.style.display = "none";
      }
    });

    // Scroll to top smoothly when clicked.
    myButton.addEventListener("click", function () {
      window.scrollTo({
        top: 0,
        behavior: "smooth",
      });
    });
  }
});
