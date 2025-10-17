document.addEventListener('DOMContentLoaded', () => {
  // Sidebar hover glow
  document.querySelectorAll('.nav-item').forEach(el => {
    el.addEventListener('mouseenter', () => el.style.filter = 'drop-shadow(0 8px 16px rgba(99,102,241,0.25))');
    el.addEventListener('mouseleave', () => el.style.filter = 'none');
  });

  // Collapsible sidebar
  const toggle = document.getElementById('sidebarToggle');
  const app = document.querySelector('.app');
  if (toggle && app) {
    toggle.addEventListener('click', () => {
      app.classList.toggle('sidebar-collapsed');
    });
  }
});