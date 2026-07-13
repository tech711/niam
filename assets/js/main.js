/* NIAM — shared scripts */
(function () {
  // Sticky nav
  const nav = document.querySelector('nav.site-nav');
  if (nav) {
    addEventListener('scroll', () => nav.classList.toggle('scrolled', scrollY > 40), { passive: true });
  }

  // Mobile menu
  const burger = document.getElementById('burger');
  const links = document.getElementById('navLinks');
  if (burger && links) {
    burger.addEventListener('click', () => {
      const open = links.classList.toggle('open');
      burger.classList.toggle('open', open);
      burger.setAttribute('aria-expanded', open);
    });
    links.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
      links.classList.remove('open');
      burger.classList.remove('open');
      burger.setAttribute('aria-expanded', 'false');
    }));
  }

  // Scroll reveal
  const io = new IntersectionObserver(es => es.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
  }), { threshold: .12 });
  document.querySelectorAll('.reveal').forEach(el => io.observe(el));

  // FAQ — close others
  document.querySelectorAll('.faq details').forEach(d => d.addEventListener('toggle', () => {
    if (d.open) document.querySelectorAll('.faq details').forEach(o => { if (o !== d) o.open = false; });
  }));

  // Contact form (front-end demo — wire to backend / WhatsApp API)
  const submit = document.getElementById('formSubmit');
  if (submit) {
    submit.addEventListener('click', () => {
      const req = ['fname', 'fphone', 'femail'];
      let ok = true;
      req.forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        const valid = el.value.trim() !== '' && (id !== 'femail' || /^\S+@\S+\.\S+$/.test(el.value));
        el.style.borderColor = valid ? '' : '#C0392B';
        if (!valid) ok = false;
      });
      if (!ok) return;
      document.getElementById('formBody').style.display = 'none';
      document.getElementById('formSuccess').style.display = 'block';
    });
  }

  // Preset interest via ?interest= query param (used by CTAs on other pages)
  const params = new URLSearchParams(location.search);
  const interest = params.get('interest');
  const sel = document.getElementById('finterest');
  if (interest && sel) {
    [...sel.options].forEach(o => { if (o.text === interest) sel.value = o.text; });
  }
})();
