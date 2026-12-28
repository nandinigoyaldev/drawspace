(function () {
  const base = (window.DRAW_SPACE_API || '').replace(/\/+$/, '');
  window.api = {
    token() { return localStorage.getItem('drawSpaceToken'); },
    async request(path, options = {}) {
      const headers = { 'Content-Type': 'application/json', ...(options.headers || {}) };
      const token = this.token();
      if (token) headers.Authorization = 'Bearer ' + token;
      let response;
      try {
        response = await fetch(base + path, { ...options, headers });
      } catch (_) {
        throw new Error('Cannot reach the server. Check your connection.');
      }
      let payload = {};
      try { payload = await response.json(); } catch (_) {}
      if (!response.ok) {
        if (response.status === 401) {
          localStorage.removeItem('drawSpaceToken');
          const privateRequest = path.startsWith('/api/drawings') ||
            ['/api/auth/me', '/api/auth/profile', '/api/auth/password', '/api/auth/logout'].includes(path);
          if (privateRequest && !location.pathname.endsWith('login.html')) {
            location.href = 'login.html';
          }
        }
        throw new Error(payload.error || 'Request failed');
      }
      return payload;
    },
    async me() { return this.request('/api/auth/me'); },
  };
})();
