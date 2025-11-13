'use strict'; 
document.addEventListener('DOMContentLoaded', () => {
  const btn   = document.getElementById('menuToggle');
  const nav   = document.getElementById('siteNav');
  const scrim = document.getElementById('scrim');

  function setOpen(open){
    btn.setAttribute('aria-expanded', String(open));
    nav.classList.toggle('open', open);
    scrim.classList.toggle('show', open);
    document.body.classList.toggle('menu-open', open);
    btn.setAttribute('aria-label', open ? 'メニューを閉じる' : 'メニューを開く');
  }

  btn.addEventListener('click', () => {
    const open = btn.getAttribute('aria-expanded') === 'true';
    setOpen(!open);
  });
  scrim.addEventListener('click', () => setOpen(false));
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });
});




