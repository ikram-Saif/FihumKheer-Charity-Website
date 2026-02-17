document.addEventListener("DOMContentLoaded", function () {
  // Get saved language or default to English
  const savedLang = localStorage.getItem("lang") || "en";

  // Initialize i18next
  i18next
    .use(i18nextHttpBackend) // load translation JSON
    .init({
      lng: savedLang,
      fallbackLng: "en",
      debug: false,
      backend: {
        loadPath: 'locales/{{lng}}/translation.json' // path to JSON files
      },
      interpolation: {
        escapeValue: false // ⚠ important: allow HTML like <br>
      },
    }, function (err, t) {
      if (err) console.error("i18next init error:", err);
      updateContent(); // translate content after init
      if (typeof loadProjects === "function") loadProjects();
      if (typeof loadProjectDetail === "function") loadProjectDetail();
      if (typeof loadDomainDetail === "function") loadDomainDetail();
      if (typeof loadRecentProjectTags === "function") loadRecentProjectTags();
    });

  // Update all elements with data-i18n
  function updateContent() {
    document.querySelectorAll("[data-i18n]").forEach(el => {
      const key = el.getAttribute("data-i18n");
      const value = i18next.t(key);

      if (el.tagName === "INPUT" || el.tagName === "TEXTAREA") {
        el.placeholder = value;
      } else {
        el.innerHTML = value;
      }
    });
    // Handle placeholders
    document.querySelectorAll("[data-i18n-placeholder]").forEach(el => {
      const key = el.getAttribute("data-i18n-placeholder");
      const value = i18next.t(key);
      el.placeholder = value;
    });

    // Switch RTL/LTR
    if (i18next.language === "ar") {
      rtlStyle();
    } else {
      ltrStyle();
    }

  }

  window.changeLanguage = function (lang) {
    i18next.changeLanguage(lang, () => {
      localStorage.setItem("lang", lang);

      updateContent();
      if (typeof initVideoPopup === "function") initVideoPopup();
      if (typeof loadProjects === "function") loadProjects();
      if (typeof loadProjectDetail === "function") loadProjectDetail();
      if (typeof loadDomainDetail === "function") loadDomainDetail();
      if (typeof loadRecentProjectTags === "function") loadRecentProjectTags();


      // Set direction & Bootstrap
      if (lang === "ar") {
        rtlStyle();
      } else {
        ltrStyle();
      }

    });

  };
})


function rtlStyle() {
  document.documentElement.dir = "rtl";
  document.documentElement.lang = "ar";
  document.getElementById("bootstrap-rtl")?.removeAttribute('disabled');;
  document.getElementById("bootstrap-ltr")?.setAttribute('disabled', 'true');
  document.getElementById("ar").style.display = "none";
  document.getElementById("en").style.display = "block";
  document.getElementById("mobile-ar").style.display = "none";
  document.getElementById("mobile-en").style.display = "block";
  document.body.classList.add("rtl");

}
function ltrStyle() {
  document.documentElement.dir = "ltr";
  document.documentElement.lang = "en";
  document.getElementById("bootstrap-rtl")?.setAttribute('disabled', 'true');;
  document.getElementById("bootstrap-ltr")?.removeAttribute('disabled');;
  document.getElementById("mobile-en").style.display = "none";
  document.getElementById("mobile-ar").style.display = "block";
  document.getElementById("en").style.display = "none";
  document.getElementById("ar").style.display = "block";
  document.body.classList.remove("rtl");
}



