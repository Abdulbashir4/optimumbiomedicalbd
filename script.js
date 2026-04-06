// categori section taggole function start here 

document.addEventListener('DOMContentLoaded', () => {

  const sidebar  = document.getElementById('mySection');
  const toggleBtn = document.getElementById('toggleBtn');
  const closeBtn  = document.getElementById('closeSidebar');

  /* Open / Close sidebar */
  toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('-translate-x-full');
  });

  closeBtn.addEventListener('click', () => {
    sidebar.classList.add('-translate-x-full');
  });

  /* Category toggle */
  document.querySelectorAll('.category-toggle').forEach(btn => {
    btn.addEventListener('click', e => {
      e.stopPropagation();

      const sub = btn.closest('li').querySelector('.subcategory-list');
      if (!sub) return;

      sub.classList.toggle('hidden');
      btn.classList.toggle('rotate-90');
    });
  });

  /* Subcategory toggle */
  document.querySelectorAll('.subcategory-toggle').forEach(btn => {
    btn.addEventListener('click', e => {
      e.stopPropagation();

      const brand = btn.closest('li').querySelector('.brand-list');
      if (!brand) return;

      brand.classList.toggle('hidden');
      btn.classList.toggle('rotate-90');
    });
  });

  /* Outside click close */
  document.addEventListener('click', e => {
    if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
      sidebar.classList.add('-translate-x-full');
    }
  });

});
