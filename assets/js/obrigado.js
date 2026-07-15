/**
 * Página obrigado — redireciona ao WhatsApp após envio do formulário
 * (ativado em config.php → OBRIGADO_AUTO_REDIRECT_WHATSAPP)
 */
(function () {
  'use strict';

  const cfg = window.__IMUV_OBRIGADO__;
  if (!cfg || !cfg.waUrl || cfg.autoRedirect === false) return;

  const delayMs = Number(cfg.redirectDelayMs) > 0 ? Number(cfg.redirectDelayMs) : 5000;

  window.setTimeout(function () {
    window.location.href = cfg.waUrl;
  }, delayMs);
})();
