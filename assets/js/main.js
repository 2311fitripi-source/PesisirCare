document.addEventListener('DOMContentLoaded', () => {
  const publicHeader = document.querySelector('.public-header');
  document.querySelectorAll('.public-header .nav-link').forEach(link => {
    link.addEventListener('click', event => {
      const target = document.querySelector(link.getAttribute('href'));
      if (!target) return;
      event.preventDefault();
      const headerHeight = publicHeader ? publicHeader.offsetHeight : 80;
      const top = target.id === 'beranda' ? 0 : target.getBoundingClientRect().top + window.scrollY - headerHeight;
      window.scrollTo({ top, behavior: 'smooth' });
      publicHeader?.classList.remove('nav-open');
      menuToggle?.setAttribute('aria-expanded', 'false');
    });
  });

  const trackedSections = ['beranda', 'tentang', 'alur', 'statistik']
    .map(id => document.getElementById(id))
    .filter(Boolean);
  const setActiveNav = () => {
    const marker = (publicHeader?.offsetHeight || 80) + 80;
    let active = trackedSections[0]?.id;
    trackedSections.forEach(section => {
      if (section.getBoundingClientRect().top <= marker) active = section.id;
    });
    document.querySelectorAll('.public-header .nav-link').forEach(link => {
      link.classList.toggle('active', link.dataset.section === active);
    });
  };
  window.addEventListener('scroll', setActiveNav, { passive: true });
  setActiveNav();

  const menuToggle = document.querySelector('.menu-toggle');
  if (publicHeader && menuToggle) {
    menuToggle.addEventListener('click', () => {
      const open = publicHeader.classList.toggle('nav-open');
      menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  const shell = document.querySelector('.dashboard-shell');
  if (shell) {
    const top = shell.querySelector('.dashboard-top') || shell.querySelector('.notification-heading');
    if (top && window.matchMedia('(max-width: 700px)').matches) {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'btn btn-outline mobile-menu-button';
      button.textContent = '☰ Menu';
      button.addEventListener('click', () => shell.classList.add('drawer-open'));
      top.prepend(button);
    }
    document.querySelectorAll('[data-close-drawer]').forEach(el => el.addEventListener('click', () => shell.classList.remove('drawer-open')));
  }

  document.querySelectorAll('.password-toggle').forEach(button => {
    if (!button.dataset.target) {
      const input = button.closest('.password-wrap')?.querySelector('input');
      if (input) button.dataset.target = input.id || '';
      if (input && !input.id) input.id = 'password-' + Math.random().toString(36).slice(2);
      if (input && !button.dataset.target) button.dataset.target = input.id;
    }
    button.addEventListener('click', () => {
      const input = document.getElementById(button.dataset.target);
      if (!input) return;
      input.type = input.type === 'password' ? 'text' : 'password';
      const visible = input.type === 'text';
      button.classList.toggle('is-visible', visible);
      button.setAttribute('aria-pressed', visible ? 'true' : 'false');
      const isConfirmation = button.dataset.target === 'register-confirmation';
      button.setAttribute('aria-label', visible
        ? 'Sembunyikan ' + (isConfirmation ? 'konfirmasi password' : 'password')
        : 'Tampilkan ' + (isConfirmation ? 'konfirmasi password' : 'password'));
    });
  });

  const registrationToast = document.getElementById('registration-success');
  if (registrationToast) {
    const closeToast = () => registrationToast.remove();
    registrationToast.querySelector('button')?.addEventListener('click', closeToast);
    window.setTimeout(closeToast, 5000);
  }

  document.querySelectorAll('input[type="file"][data-preview]').forEach(input => {
    input.addEventListener('change', () => {
      const preview = document.querySelector(input.dataset.preview);
      const file = input.files && input.files[0];
      if (!preview || !file) return;
      preview.src = URL.createObjectURL(file);
      preview.hidden = false;
    });
  });

  document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', event => {
      if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
  });

  document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', event => {
      const password = form.querySelector('input[name="password"]');
      const confirmation = form.querySelector('input[name="password_confirmation"]');
      if (password && confirmation && password.value !== confirmation.value) {
        event.preventDefault();
        let notice = form.querySelector('.client-validation');
        if (!notice) {
          notice = document.createElement('div');
          notice.className = 'alert alert-error client-validation';
          confirmation.closest('label').after(notice);
        }
        notice.textContent = 'Konfirmasi password tidak cocok.';
        confirmation.focus();
      }
    });
  });

  const profilePassword = document.querySelector('#profile-password');
  const profileConfirmation = document.querySelector('#profile-password-confirmation');
  const updateProfilePasswordNotice = () => {
    const notice = document.querySelector('.password-match-notice');
    if (!notice || (!profilePassword?.value && !profileConfirmation?.value)) {
      if (notice) notice.textContent = '';
      return;
    }
    notice.textContent = profilePassword.value === profileConfirmation.value ? 'Password baru cocok.' : 'Konfirmasi password belum cocok.';
  };
  profilePassword?.addEventListener('input', updateProfilePasswordNotice);
  profileConfirmation?.addEventListener('input', updateProfilePasswordNotice);
});
