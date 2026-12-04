/**
 * Дополняет уже существующую отправку форм на /send данными для amoCRM.
 * Скрипт не отменяет submit и не отправляет второй запрос.
 */
const AmoCrmIntegration = (function () {
  "use strict";

  const CONFIG = {
    cookieMaxAge: 31536000,
    utmParams: [
      "utm_source",
      "utm_medium",
      "utm_campaign",
      "utm_term",
      "utm_content",
    ],
  };

  function saveUtmCookies() {
    const urlParams = new URLSearchParams(window.location.search);

    CONFIG.utmParams.forEach((param) => {
      if (!urlParams.has(param)) {
        return;
      }

      const value = urlParams.get(param);
      if (!value) {
        return;
      }

      document.cookie =
        param +
        "=" +
        encodeURIComponent(value) +
        ";path=/;max-age=" +
        CONFIG.cookieMaxAge +
        ";SameSite=Lax";
    });
  }

  function readCookie(name) {
    const prefix = name + "=";
    const parts = document.cookie ? document.cookie.split("; ") : [];

    for (const part of parts) {
      if (part.indexOf(prefix) === 0) {
        try {
          return decodeURIComponent(part.substring(prefix.length));
        } catch (error) {
          return "";
        }
      }
    }

    return "";
  }

  function upsertHidden(form, name, value) {
    if (!value) {
      return;
    }

    let input = form.querySelector('input[type="hidden"][name="' + name + '"]');
    if (!input) {
      input = document.createElement("input");
      input.type = "hidden";
      input.name = name;
      form.appendChild(input);
    }

    if (!String(input.value || "").trim()) {
      input.value = value;
    }
  }

  function formTitle(form) {
    const named = form.querySelector('input[name="forma_name"]');
    if (named && named.value.trim()) {
      return named.value.trim();
    }

    const button = form.querySelector('button[type="submit"]');
    const dataName = button ? button.getAttribute("data-name") : "";
    if (dataName && dataName.trim()) {
      return dataName.trim();
    }

    const scope = form.closest(".hero__form, .request__inner, .modal__inner") || form.parentElement;
    const heading = scope ? scope.querySelector("h3, h4, .modal__text, h2") : null;
    if (heading && heading.textContent.trim()) {
      return heading.textContent.trim().replace(/\s+/g, " ");
    }

    if (button && button.textContent.trim()) {
      return button.textContent.trim().replace(/\s+/g, " ");
    }

    return "Заказ консультации";
  }

  function isLeadForm(form) {
    if (!(form instanceof HTMLFormElement)) {
      return false;
    }
    if (!form.querySelector('input[name="phone"]')) {
      return false;
    }

    const action = form.getAttribute("action") || "";
    return form.classList.contains("form") || /\/send\/?$/.test(action);
  }

  function enrich(form) {
    const title = formTitle(form);
    const formaName = form.querySelector('input[name="forma_name"]');

    if (formaName) {
      if (!formaName.value.trim()) {
        formaName.value = title;
      }
    } else {
      upsertHidden(form, "forma_name", title);
    }

    upsertHidden(form, "page_url", window.location.pathname + window.location.search);

    CONFIG.utmParams.forEach((param) => {
      const fromUrl = new URLSearchParams(window.location.search).get(param) || "";
      upsertHidden(form, param, fromUrl || readCookie(param));
    });
  }

  function init() {
    saveUtmCookies();

    document.addEventListener(
      "submit",
      function (event) {
        if (isLeadForm(event.target)) {
          enrich(event.target);
        }
      },
      true,
    );
  }

  return { init: init };
})();

document.addEventListener("DOMContentLoaded", function () {
  AmoCrmIntegration.init();
});
