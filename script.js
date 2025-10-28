// Slider
let currentSlide = 0;
const slides = document.querySelectorAll(".slide");
const dots = document.querySelectorAll(".dot");

function showSlide(index) {
  slides.forEach((slide, i) => {
    slide.classList.toggle("active", i === index);
    if (dots[i]) dots[i].classList.toggle("active", i === index);
  });
  currentSlide = index;
}

document.querySelector(".next-slide")?.addEventListener("click", () => {
  let nextIndex = (currentSlide + 1) % slides.length;
  showSlide(nextIndex);
});

document.querySelector(".prev-slide")?.addEventListener("click", () => {
  let prevIndex = (currentSlide - 1 + slides.length) % slides.length;
  showSlide(prevIndex);
});

dots.forEach((dot) => {
  dot.addEventListener("click", () => {
    let slideIndex = parseInt(dot.getAttribute("data-slide"));
    showSlide(slideIndex);
  });
});

// Filter Menu
const filterButtons = document.querySelectorAll(".filter-btn");
const menuItems = document.querySelectorAll(".menu-card");

filterButtons.forEach((btn) => {
  btn.addEventListener("click", () => {
    filterButtons.forEach((b) => b.classList.remove("active"));
    btn.classList.add("active");

    const filter = btn.getAttribute("data-filter");
    menuItems.forEach((card) => {
      const category = card.getAttribute("data-category");
      card.style.display =
        filter === "all" || category === filter ? "block" : "none";
    });
  });
});

// Responsive navbar toggle
document.querySelector(".navbar-toggle")?.addEventListener("click", () => {
  document.querySelector(".navbar-menu")?.classList.toggle("active");
});
