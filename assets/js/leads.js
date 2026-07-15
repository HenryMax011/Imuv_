/**
 * Envio de leads para a API PHP (POST /api/leads)
 */
(function () {
  'use strict';

  function getLeadsApiUrl() {
    if (typeof window.__IMUV_LEADS_API_URL__ === 'string' && window.__IMUV_LEADS_API_URL__.trim()) {
      return window.__IMUV_LEADS_API_URL__.trim();
    }
    const meta = document.querySelector('meta[name="imuv-leads-api"]');
    if (meta && meta.content.trim()) {
      return meta.content.trim();
    }
    return '/api/leads';
  }

  function getThankyouUrl() {
    if (typeof window.__IMUV_SITE__ === 'object' && window.__IMUV_SITE__.thankyouUrl) {
      return window.__IMUV_SITE__.thankyouUrl;
    }
    return '/pagina-de-obrigado/?enviado=1';
  }

  function getWhatsappUrl() {
    if (typeof window.__IMUV_SITE__ === 'object' && window.__IMUV_SITE__.whatsappUrl) {
      return window.__IMUV_SITE__.whatsappUrl;
    }
    return '';
  }

  /** Destino após envio: thankyou (obrigado) ou whatsapp */
  function getSuccessRedirectUrl(form) {
    const mode = (form.getAttribute('data-lead-redirect') || '').trim().toLowerCase();
    if (mode === 'thankyou') {
      return getThankyouUrl();
    }
    if (mode === 'whatsapp') {
      return getWhatsappUrl() || getThankyouUrl();
    }
    return getThankyouUrl();
  }

  function setSubmitLoading(form, loading) {
    const submitBtn = form.querySelector('.btn-submit');
    if (!submitBtn) return;
    if (loading) {
      if (!submitBtn.dataset.defaultLabel) {
        submitBtn.dataset.defaultLabel = submitBtn.textContent.trim();
      }
      submitBtn.disabled = true;
      submitBtn.textContent = 'ENVIANDO…';
      return;
    }
    submitBtn.disabled = false;
    submitBtn.textContent = submitBtn.dataset.defaultLabel || 'ENVIAR';
  }

  function getLpSource() {
    if (typeof window.__IMUV_SITE__ === 'object' && window.__IMUV_SITE__.lpSource) {
      return window.__IMUV_SITE__.lpSource;
    }
    const main = document.getElementById('main-content');
    if (main && main.dataset.landing) {
      return 'LP-PHP-' + main.dataset.landing;
    }
    return 'LP-PHP';
  }

  function getLandingSlug() {
    const main = document.getElementById('main-content');
    if (main && main.dataset.landing) {
      return main.dataset.landing;
    }
    return 'default';
  }

  function resolveServices() {
    if (typeof window.__IMUV_SITE__ === 'object' && window.__IMUV_SITE__.leadServiceLabel) {
      return [window.__IMUV_SITE__.leadServiceLabel];
    }
    return ['Consulta geral'];
  }

  const PHONE_PREFIX = '+55 ';
  const PHONE_LOCAL_LENGTH = 11;

  function phoneLocalDigits(value) {
    let digits = String(value || '').replace(/\D/g, '');
    if (digits.startsWith('55')) {
      digits = digits.slice(2);
    }
    return digits.slice(0, PHONE_LOCAL_LENGTH);
  }

  function normalizePhone(value) {
    const local = phoneLocalDigits(value);
    return local ? '55' + local : '';
  }

  function formatPhone(value) {
    const local = phoneLocalDigits(value);
    const ddd = local.slice(0, 2);
    const first = local.slice(2, 7);
    const second = local.slice(7, 11);

    if (!ddd) return PHONE_PREFIX;
    if (!first) return PHONE_PREFIX + '(' + ddd;
    if (!second) return PHONE_PREFIX + '(' + ddd + ') ' + first;
    return PHONE_PREFIX + '(' + ddd + ') ' + first + '-' + second;
  }

  function bindPhoneInput(form) {
    const phoneInput = form.querySelector('[name="phone"]');
    if (!phoneInput) return;

    const applyMask = () => {
      phoneInput.value = formatPhone(phoneInput.value);
    };

    phoneInput.addEventListener('focus', () => {
      if (!phoneInput.value.trim() || phoneInput.value.trim() === '+55') {
        phoneInput.value = PHONE_PREFIX;
      }
    });

    phoneInput.addEventListener('keydown', (event) => {
      const cursor = phoneInput.selectionStart ?? 0;
      const selectionEnd = phoneInput.selectionEnd ?? 0;
      if (selectionEnd <= PHONE_PREFIX.length && (event.key === 'Backspace' || event.key === 'Delete')) {
        event.preventDefault();
      }
      if (event.key === 'Backspace' && cursor <= PHONE_PREFIX.length) {
        event.preventDefault();
      }
    });

    phoneInput.addEventListener('input', applyMask);
    phoneInput.addEventListener('paste', () => {
      window.setTimeout(applyMask, 0);
    });
    phoneInput.addEventListener('blur', applyMask);
  }

  /** E-mail técnico para CRM/SMTP — formulário não pede e-mail ao visitante. */
  function leadEmailFromPhone(phoneDigits) {
    if (phoneDigits && phoneDigits.length >= 10) {
      return 'lead.' + phoneDigits + '@imuvengenharia.com.br';
    }
    return 'lead@imuvengenharia.com.br';
  }

  function readUtms() {
    const params = new URLSearchParams(window.location.search);
    return {
      utm_source: params.get('utm_source') || '',
      utm_medium: params.get('utm_medium') || '',
      utm_campaign: params.get('utm_campaign') || '',
    };
  }

  function setMessage(form, text, type) {
    const el = form.querySelector('[data-form-message]');
    if (!el) return;
    el.textContent = text || '';
    el.classList.remove('is-error', 'is-success');
    if (type) el.classList.add(type === 'error' ? 'is-error' : 'is-success');
  }

  async function submitForm(form) {
    const name = (form.querySelector('[name="name"]')?.value || '').trim();
    const phone = normalizePhone(form.querySelector('[name="phone"]')?.value || '');

    if (name.length < 3) {
      setMessage(form, 'Informe seu nome completo (mínimo 3 caracteres).', 'error');
      form.querySelector('[name="name"]')?.focus();
      return;
    }
    const localPhone = phone.startsWith('55') ? phone.slice(2) : phone;
    if (localPhone.length !== PHONE_LOCAL_LENGTH) {
      setMessage(form, 'Informe o WhatsApp com DDD: +55 (11) 99999-9999.', 'error');
      form.querySelector('[name="phone"]')?.focus();
      return;
    }

    const payload = {
      name,
      phone,
      email: leadEmailFromPhone(phone),
      services: resolveServices(),
      lpSource: getLpSource(),
      pageUrl: window.location.href,
      ...readUtms(),
    };

    setSubmitLoading(form, true);
    setMessage(form, '', '');

    let navigating = false;

    try {
      const response = await fetch(getLeadsApiUrl(), {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(payload),
        keepalive: true,
      });

      let data = {};
      try {
        data = await response.json();
      } catch {
        data = {};
      }

      if (!response.ok || !data.success) {
        const msg =
          data.message ||
          (response.status === 503
            ? 'Serviço temporariamente indisponível. Tente novamente em instantes.'
            : 'Não foi possível enviar. Tente novamente.');
        setMessage(form, msg, 'error');
        return;
      }

      navigating = true;
      window.location.replace(getSuccessRedirectUrl(form));
    } catch {
      setMessage(
        form,
        'Não foi possível conectar à API de leads. Verifique api/.env (webhook Pluga) e o arquivo api/leads.php no servidor.',
        'error'
      );
    } finally {
      if (!navigating) setSubmitLoading(form, false);
    }
  }

  function bindForm(form) {
    bindPhoneInput(form);
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      submitForm(form);
    });
  }

  document.querySelectorAll('[data-lead-form]').forEach(bindForm);
})();
