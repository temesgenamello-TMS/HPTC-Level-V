// Shared interactions for all HPTC pages
document.querySelectorAll('[data-year]').forEach(el => el.textContent = new Date().getFullYear());

function bindDemoForm(form, statusId, successText) {
  if (!form) return;
  form.addEventListener('submit', event => {
    event.preventDefault();
    const status = document.getElementById(statusId);
    if (!form.checkValidity()) {
      event.stopPropagation();
      form.classList.add('was-validated');
      if (status) {
        status.textContent = 'Please review the highlighted fields and try again.';
        status.classList.add('error');
      }
      return;
    }
    form.classList.add('was-validated');
    if (status) {
      status.classList.remove('error');
      status.textContent = successText;
    }
    form.reset();
    form.classList.remove('was-validated');
  });
}

// Static demonstration forms. PHP forms post to the server and do not use these ids.
bindDemoForm(
  document.getElementById('contactForm'),
  'formStatus',
  'Thank you. This page checked your form. GitHub Pages does not store messages. On XAMPP, open contact.php to save the inquiry in MySQL.'
);
bindDemoForm(
  document.getElementById('registerForm'),
  'registerStatus',
  'Thank you. This page checked your registration. GitHub Pages does not store it. On XAMPP, open register.php to save it in MySQL.'
);
