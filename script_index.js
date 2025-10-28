// Tunggu sampai DOM siap
document.addEventListener("DOMContentLoaded", function () {
  // Inisialisasi semua fungsi
  initNavbar();
  initSlider();
  initMenuFilter();
  initScrollAnimations();
  initSmoothScroll();
  initLazyLoading();
});

// Fungsi untuk Navbar Responsif
function initNavbar() {
  const navbarToggle = document.querySelector(".navbar-toggle");
  const navbarMenu = document.querySelector(".navbar-menu");
  const navbar = document.querySelector(".navbar");

  // Toggle menu mobile
  if (navbarToggle && navbarMenu) {
    navbarToggle.addEventListener("click", function () {
      navbarToggle.classList.toggle("active");
      navbarMenu.classList.toggle("active");
    });

    // Tutup menu saat link diklik
    const navLinks = navbarMenu.querySelectorAll("a");
    navLinks.forEach((link) => {
      link.addEventListener("click", function () {
        navbarToggle.classList.remove("active");
        navbarMenu.classList.remove("active");
      });
    });
  }

  // Navbar scroll effect
  window.addEventListener("scroll", function () {
    if (window.scrollY > 100) {
      navbar.style.background = "rgba(139, 69, 19, 0.98)";
      navbar.style.boxShadow = "0 2px 20px rgba(0,0,0,0.1)";
    } else {
      navbar.style.background = "rgba(139, 69, 19, 0.95)";
      navbar.style.boxShadow = "none";
    }
  });
}

// Fungsi untuk Slider
function initSlider() {
  const slides = document.querySelectorAll(".slide");
  const prevBtn = document.querySelector(".prev-slide");
  const nextBtn = document.querySelector(".next-slide");
  const dots = document.querySelectorAll(".dot");

  if (slides.length <= 1) return; // Jika hanya ada 1 slide atau tidak ada

  let currentSlide = 0;
  let slideInterval;

  // Fungsi untuk menampilkan slide
  function showSlide(index) {
    // Sembunyikan semua slide
    slides.forEach((slide) => {
      slide.classList.remove("active");
    });

    // Hapus active dari semua dots
    dots.forEach((dot) => {
      dot.classList.remove("active");
    });

    // Tampilkan slide yang aktif
    if (slides[index]) {
      slides[index].classList.add("active");
    }

    // Aktifkan dot yang sesuai
    if (dots[index]) {
      dots[index].classList.add("active");
    }

    currentSlide = index;
  }

  // Fungsi untuk slide berikutnya
  function nextSlide() {
    const next = (currentSlide + 1) % slides.length;
    showSlide(next);
  }

  // Fungsi untuk slide sebelumnya
  function prevSlide() {
    const prev = (currentSlide - 1 + slides.length) % slides.length;
    showSlide(prev);
  }

  // Event listener untuk tombol next
  if (nextBtn) {
    nextBtn.addEventListener("click", function () {
      nextSlide();
      resetInterval();
    });
  }

  // Event listener untuk tombol prev
  if (prevBtn) {
    prevBtn.addEventListener("click", function () {
      prevSlide();
      resetInterval();
    });
  }

  // Event listener untuk dots
  dots.forEach((dot, index) => {
    dot.addEventListener("click", function () {
      showSlide(index);
      resetInterval();
    });
  });

  // Auto slide
  function startInterval() {
    slideInterval = setInterval(nextSlide, 5000); // 5 detik
  }

  function resetInterval() {
    clearInterval(slideInterval);
    startInterval();
  }

  // Mulai auto slide
  startInterval();

  // Pause auto slide saat hover
  const sliderContainer = document.querySelector(".slider-container");
  if (sliderContainer) {
    sliderContainer.addEventListener("mouseenter", function () {
      clearInterval(slideInterval);
    });

    sliderContainer.addEventListener("mouseleave", function () {
      startInterval();
    });
  }

  // Touch/swipe support untuk mobile
  let startX = 0;
  let endX = 0;

  if (sliderContainer) {
    sliderContainer.addEventListener("touchstart", function (e) {
      startX = e.touches[0].clientX;
    });

    sliderContainer.addEventListener("touchend", function (e) {
      endX = e.changedTouches[0].clientX;
      handleSwipe();
    });

    function handleSwipe() {
      const threshold = 50;
      const diff = startX - endX;

      if (Math.abs(diff) > threshold) {
        if (diff > 0) {
          nextSlide(); // Swipe left
        } else {
          prevSlide(); // Swipe right
        }
        resetInterval();
      }
    }
  }
}

// Fungsi untuk Filter Menu
function initMenuFilter() {
  const filterButtons = document.querySelectorAll(".filter-btn");
  const menuCards = document.querySelectorAll(".menu-card");

  filterButtons.forEach((button) => {
    button.addEventListener("click", function () {
      const filter = this.getAttribute("data-filter");

      // Update active button
      filterButtons.forEach((btn) => btn.classList.remove("active"));
      this.classList.add("active");

      // Filter menu cards
      menuCards.forEach((card) => {
        const category = card.getAttribute("data-category");

        if (filter === "all" || category === filter) {
          card.style.display = "block";
          card.style.animation = "fadeInUp 0.5s ease";
        } else {
          card.style.display = "none";
        }
      });
    });
  });
}

// Fungsi untuk Animasi Scroll
function initScrollAnimations() {
  const observerOptions = {
    threshold: 0.1,
    rootMargin: "0px 0px -50px 0px",
  };

  const observer = new IntersectionObserver(function (entries) {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = "1";
        entry.target.style.transform = "translateY(0)";
      }
    });
  }, observerOptions);

  // Observe elements yang ingin dianimasi
  const animatedElements = document.querySelectorAll(
    ".menu-card, .promo-card, .feature, .contact-item"
  );

  animatedElements.forEach((el) => {
    el.style.opacity = "0";
    el.style.transform = "translateY(30px)";
    el.style.transition = "all 0.6s ease";
    observer.observe(el);
  });
}

// Fungsi untuk Smooth Scroll
function initSmoothScroll() {
  const navLinks = document.querySelectorAll('a[href^="#"]');

  navLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      const href = this.getAttribute("href");

      if (href === "#") return;

      e.preventDefault();

      const target = document.querySelector(href);
      if (target) {
        const offsetTop = target.offsetTop - 80; // 80px untuk navbar

        window.scrollTo({
          top: offsetTop,
          behavior: "smooth",
        });
      }
    });
  });
}

// Fungsi untuk Lazy Loading Gambar
function initLazyLoading() {
  const images = document.querySelectorAll('img[src*="/coffe_shopp/uploads/"]');

  const imageObserver = new IntersectionObserver(function (entries) {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const img = entry.target;

        // Tambahkan loading placeholder
        img.style.filter = "blur(5px)";
        img.style.transition = "filter 0.3s ease";

        // Ketika gambar selesai load
        img.addEventListener("load", function () {
          img.style.filter = "none";
        });

        // Jika gambar gagal load, gunakan placeholder
        img.addEventListener("error", function () {
          img.src =
            "data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkdhbWJhciBUaWRhayBEaXRlbXVrYW48L3RleHQ+PC9zdmc+";
          img.style.filter = "none";
        });

        imageObserver.unobserve(img);
      }
    });
  });

  images.forEach((img) => {
    imageObserver.observe(img);
  });
}

// Fungsi utilitas untuk format mata uang
function formatRupiah(amount) {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
  }).format(amount);
}

// Fungsi untuk menampilkan notifikasi
function showNotification(message, type = "info") {
  // Hapus notifikasi yang ada
  const existingNotification = document.querySelector(".notification");
  if (existingNotification) {
    existingNotification.remove();
  }

  // Buat element notifikasi
  const notification = document.createElement("div");
  notification.className = `notification notification-${type}`;
  notification.innerHTML = `
        <div class="notification-content">
            <span class="notification-message">${message}</span>
            <button class="notification-close">&times;</button>
        </div>
    `;

  // Tambahkan style
  notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        background: ${
          type === "error"
            ? "#e74c3c"
            : type === "success"
            ? "#2ecc71"
            : "#3498db"
        };
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 9999;
        animation: slideInRight 0.3s ease;
        max-width: 300px;
    `;

  // Tambahkan ke body
  document.body.appendChild(notification);

  // Event listener untuk close button
  const closeBtn = notification.querySelector(".notification-close");
  closeBtn.addEventListener("click", function () {
    notification.style.animation = "slideOutRight 0.3s ease";
    setTimeout(() => notification.remove(), 300);
  });

  // Auto remove setelah 5 detik
  setTimeout(() => {
    if (notification.parentNode) {
      notification.style.animation = "slideOutRight 0.3s ease";
      setTimeout(() => notification.remove(), 300);
    }
  }, 5000);
}

// Tambahkan CSS untuk animasi notifikasi
const notificationStyles = document.createElement("style");
notificationStyles.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
    
    .notification-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
    }
    
    .notification-close {
        background: none;
        border: none;
        color: white;
        font-size: 1.2rem;
        cursor: pointer;
        padding: 0;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .notification-close:hover {
        opacity: 0.8;
    }
`;
document.head.appendChild(notificationStyles);

// Fungsi untuk back to top button
function initBackToTop() {
  // Buat button back to top
  const backToTopBtn = document.createElement("button");
  backToTopBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
  backToTopBtn.className = "back-to-top";
  backToTopBtn.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        background: #deb887;
        color: #8b4513;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        font-size: 1.2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 1000;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    `;

  document.body.appendChild(backToTopBtn);

  // Show/hide button berdasarkan scroll
  window.addEventListener("scroll", function () {
    if (window.scrollY > 300) {
      backToTopBtn.style.opacity = "1";
      backToTopBtn.style.visibility = "visible";
    } else {
      backToTopBtn.style.opacity = "0";
      backToTopBtn.style.visibility = "hidden";
    }
  });

  // Scroll to top saat diklik
  backToTopBtn.addEventListener("click", function () {
    window.scrollTo({
      top: 0,
      behavior: "smooth",
    });
  });

  // Hover effect
  backToTopBtn.addEventListener("mouseenter", function () {
    this.style.background = "#f4a460";
    this.style.transform = "translateY(-3px)";
  });

  backToTopBtn.addEventListener("mouseleave", function () {
    this.style.background = "#deb887";
    this.style.transform = "translateY(0)";
  });
}

// Panggil fungsi back to top
initBackToTop();

// Handle form submissions (jika ada)
document.addEventListener("submit", function (e) {
  const form = e.target;

  // Jika form memiliki class 'ajax-form', handle dengan AJAX
  if (form.classList.contains("ajax-form")) {
    e.preventDefault();

    const formData = new FormData(form);
    const submitBtn = form.querySelector('[type="submit"]');
    const originalText = submitBtn.textContent;

    // Disable button dan tampilkan loading
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="loading"></span> Mengirim...';

    // Simulasi AJAX request (ganti dengan request asli)
    setTimeout(() => {
      // Reset form
      form.reset();

      // Reset button
      submitBtn.disabled = false;
      submitBtn.textContent = originalText;

      // Tampilkan notifikasi sukses
      showNotification("Pesan berhasil dikirim!", "success");
    }, 2000);
  }
});

// Handle error images
document.addEventListener(
  "error",
  function (e) {
    if (e.target.tagName === "IMG") {
      e.target.style.display = "none";

      // Buat placeholder
      const placeholder = document.createElement("div");
      placeholder.style.cssText = `
            width: 100%;
            height: 200px;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 0.9rem;
            border-radius: 8px;
        `;
      placeholder.textContent = "Gambar tidak dapat dimuat";

      e.target.parentNode.insertBefore(placeholder, e.target);
    }
  },
  true
);

// Performance optimization: Debounce scroll events
function debounce(func, wait) {
  let timeout;
  return function executedFunction(...args) {
    const later = () => {
      clearTimeout(timeout);
      func(...args);
    };
    clearTimeout(timeout);
    timeout = setTimeout(later, wait);
  };
}

// Apply debounce to scroll events
const debouncedScrollHandler = debounce(function () {
  // Handle scroll events yang membutuhkan debounce
  console.log("Scroll event handled with debounce");
}, 10);

window.addEventListener("scroll", debouncedScrollHandler);

// Console log untuk debugging
console.log("Coffee Shop JavaScript loaded successfully!");
