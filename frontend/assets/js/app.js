(function () {
  window.DrawSpace = {
    toast(message, type = 'success') {
      let el = document.querySelector('.toast');
      if (!el) {
        el = document.createElement('div');
        el.className = 'toast';
        document.body.append(el);
      }
      el.textContent = message;
      el.className = 'toast ' + type + ' show';
      clearTimeout(el._timer);
      el._timer = setTimeout(() => el.classList.remove('show'), 3200);
    },
    setBusy(button, busy, label) {
      if (!button) return;
      if (busy) {
        button.dataset.label = button.textContent;
        button.textContent = label || 'Please wait...';
        button.disabled = true;
      } else {
        button.textContent = button.dataset.label || button.textContent;
        button.disabled = false;
      }
    },
  };

  document.querySelectorAll('[data-logout]').forEach(button => {
    button.addEventListener('click', async () => {
      try { await api.request('/api/auth/logout', { method: 'POST' }); } catch (_) {}
      localStorage.removeItem('drawSpaceToken');
      location.href = 'index.html';
    });
  });
})();
