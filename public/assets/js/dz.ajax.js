
function setCookie(cname, cvalue, exhours) {
  const d = new Date();
  d.setTime(d.getTime() + (30 * 60 * 1000));
  const expires = "expires=" + d.toUTCString();
  document.cookie = `${cname}=${cvalue};${expires};path=/`;
}

function getCookie(cname) {
  const name = cname + "=";
  const decodedCookie = decodeURIComponent(document.cookie);
  const ca = decodedCookie.split(';');
  for (let c of ca) {
    c = c.trim();
    if (c.indexOf(name) === 0) {
      return c.substring(name.length);
    }
  }
  return "";
}

function deleteCookie(cname) {
  const d = new Date();
  d.setTime(d.getTime() - 1000);
  const expires = "expires=" + d.toUTCString();
  document.cookie = `${cname}=;${expires};path=/`;
}

/* ----------------------------
   Contact & Subscription Forms
----------------------------- */
function renderContactFormMessage(container, success, message) {
  if (!container) return;

  const alert = document.createElement('div');
  alert.className = success
    ? 'gen alert dz-alert alert-success'
    : 'err alert dz-alert alert-danger';
  alert.setAttribute('role', success ? 'status' : 'alert');
  alert.textContent = message;
  container.replaceChildren(alert);
}

function contactForm() {
  // Contact form handler
  document.querySelectorAll('.dzForm').forEach(form => {
    form.addEventListener('submit', function (e) {
      e.preventDefault();

      const msgContainer = form.querySelector('.dzFormMsg');
      const submitButton = form.querySelector('button[type="submit"]');
      renderContactFormMessage(msgContainer, true, 'Sending your message...');
      if (submitButton) submitButton.disabled = true;

      const formData = new FormData(form);
      const actionUrl = form.getAttribute('action');

      fetch(actionUrl, {
        method: 'POST',
        body: new URLSearchParams(formData),
        headers: { 'Accept': 'application/json' }
      })
        .then(async response => {
          const dzRes = await response.json();
          if (!dzRes || typeof dzRes.status !== 'number' || typeof dzRes.msg !== 'string') {
            throw new Error('Invalid contact form response');
          }
          return dzRes;
        })
        .then(dzRes => {
          const success = dzRes.status === 1;
          renderContactFormMessage(msgContainer, success, dzRes.msg);

          if (success) {
            form.reset();
            if (typeof grecaptcha !== 'undefined') grecaptcha.reset();
          }
        })
        .catch(() => {
          renderContactFormMessage(
            msgContainer,
            false,
            "We couldn't send your message. Email info@terebinth-safaris.com or call +254 791 152 713."
          );
        })
        .finally(() => {
          if (submitButton) submitButton.disabled = false;
        });
    });
  });

  // Subscription form handler
  document.addEventListener('submit', function (e) {
    const form = e.target;
    if (!form.classList.contains('dzSubscribe')) return;

    e.preventDefault();

    const msgContainer = document.querySelector('.dzSubscribeMsg');
    const formData = new FormData(form);
    const actionUrl = form.getAttribute('action');

    form.classList.add('dz-ajax-overlay');

    fetch(actionUrl, {
      method: 'POST',
      body: new URLSearchParams(formData),
      headers: { 'Accept': 'application/json' }
    })
      .then(response => response.json())
      .then(dzRes => {
        form.classList.remove('dz-ajax-overlay');

        let msgHtml = '';
        if (dzRes.status === 1) {
          msgHtml = `<div class="gen alert dz-alert alert-success">${dzRes.msg}</div>`;
          setCookie('prevent_subscription', 'true', 1);
        } else {
          msgHtml = `<div class="err alert dz-alert alert-danger">${dzRes.msg}</div>`;
        }

        if (msgContainer) {
          msgContainer.innerHTML = msgHtml;
          setTimeout(() => {
            const alert = msgContainer.querySelector('.alert');
            if (alert) alert.style.display = 'none';
          }, 5000);
        }

        form.reset();
      });
  });
}

document.addEventListener('DOMContentLoaded', function () {
  contactForm();
});
