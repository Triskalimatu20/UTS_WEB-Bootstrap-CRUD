window.addEventListener("scroll", () => {
  const navbar = document.querySelector(".navbar");
  if (window.scrollY > 50) {
    navbar.style.backgroundColor = "rgba(71, 102, 71, 0.95)";
  } else {
    navbar.style.backgroundColor = "rgba(54, 68, 57, 0.8)";
  }
});
