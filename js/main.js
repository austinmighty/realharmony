// Background Slide Show
const slides = document.querySelectorAll('.slide');
let current = 0;
setInterval(() => {
  slides[current].classList.remove('active');
  current = (current + 1) % slides.length;
  slides[current].classList.add('active');
}, 6000);

// Spotlight Slideshow (on homepage)
let gIndex = 0;
const containers = document.querySelectorAll('.group-container');
const total = containers.length;
const nextBtn = document.getElementById('groupNext');
if (nextBtn) {
  nextBtn.addEventListener('click', () => {
    containers[gIndex].classList.add('hidden');
    gIndex = (gIndex + 1) % total;
    containers[gIndex].classList.remove('hidden');
  });
  setInterval(() => nextBtn.click(), 8000);
}

// Modal Functions
const modal = document.getElementById('spotlightModal');
window.openModal = (img, name, desc) => {
  document.getElementById('modalImg').src = img;
  document.getElementById('modalName').innerText = name;
  document.getElementById('modalDesc').innerText = desc;
  modal.classList.remove('hidden');
  modal.classList.add('flex');
};
window.closeModal = () => {
  modal.classList.add('hidden');
  modal.classList.remove('flex');
};

// Gallery Tab Switcher
function switchGalleryTab(id) {
  const tabs = document.querySelectorAll(".gallery-tab");
  const buttons = document.querySelectorAll("[id^='btnTab']");
  tabs.forEach(t => t.classList.add("hidden"));
  buttons.forEach(b => b.classList.remove("bg-blue-200", "font-bold"));
  document.getElementById(id).classList.remove("hidden");
  document.getElementById("btn" + id).classList.add("bg-blue-200", "font-bold");
}

// Auth Page Password Toggle
document.querySelectorAll('.toggle-password').forEach(btn => {
  btn.addEventListener('click', () => {
    const input = document.querySelector(btn.dataset.toggle);
    if (input) {
      input.type = input.type === 'password' ? 'text' : 'password';
    }
  });
});

// Teacher/Student Registration Preview Image
document.querySelectorAll('input[type="file"]').forEach(input => {
  input.addEventListener('change', (e) => {
    const preview = document.querySelector(`[data-preview="${input.name}"]`);
    if (preview && input.files[0]) {
      preview.src = URL.createObjectURL(input.files[0]);
    }
  });
});

// Dashboard sidebar toggle (if used)
const toggleSidebar = document.getElementById("toggleSidebar");
if (toggleSidebar) {
  toggleSidebar.addEventListener("click", () => {
    document.getElementById("sidebar").classList.toggle("hidden");
  });
}
