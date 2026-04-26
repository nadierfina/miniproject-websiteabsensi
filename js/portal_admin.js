const menuButtons = document.querySelectorAll(".menu-btn");

menuButtons.forEach((btn) => {
  btn.addEventListener("click", function () {
    document.querySelector(".menu-btn.active").classList.remove("active");
    this.classList.add("active");
  });
});
