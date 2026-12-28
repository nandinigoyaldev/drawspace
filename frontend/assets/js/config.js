(function () {
  const meta = document.querySelector('meta[name="draw-space-api"]');
  const configured = meta?.content?.trim();
  const localApi = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1'
    ? 'http://localhost:8080'
    : '';
  window.DRAW_SPACE_API = configured || window.DRAW_SPACE_API_URL || localApi;
})();
