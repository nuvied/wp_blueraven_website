/* ==========================================================================
   THE BLUE RAVENS — Interactive Website Scripts
   ========================================================================== */

(function () {
  "use strict";

  const themeData = window.blueravenData || {};
  const assetsUrl = themeData.assetsUrl || "assets/images/";
  const termsUrl = themeData.termsUrl || "/terms/";
  const privacyUrl = themeData.privacyUrl || "/privacy-policy/";

  // 1. Dynamic footer year
  const yearEl = document.getElementById("currentYear");
  if (yearEl) {
    yearEl.textContent = new Date().getFullYear();
  }

  // 2. Sticky header scroll state & active section highlighting
  const header = document.querySelector(".site-header");
  const navLinks = document.querySelectorAll(".nav-link");
  const sections = document.querySelectorAll("section[id]");

  function handleScroll() {
    if (header) {
      header.classList.toggle("scrolled", window.scrollY > 24);
    }

    if (sections.length === 0) {
      return;
    }

    const scrollPos = window.scrollY + 140;
    let currentId = "top";
    sections.forEach((sec) => {
      if (scrollPos >= sec.offsetTop) {
        currentId = sec.getAttribute("id");
      }
    });

    navLinks.forEach((link) => {
      const href = link.getAttribute("href");
      link.classList.toggle("active", href === "#" + currentId);
    });
  }

  window.addEventListener("scroll", handleScroll, { passive: true });
  handleScroll();

  // 3. Mobile navigation drawer
  const navToggle = document.getElementById("navToggle");
  const navMenu = document.getElementById("navMenu");

  if (navToggle && navMenu) {
    navToggle.addEventListener("click", () => {
      const isOpen = navMenu.classList.toggle("open");
      navToggle.setAttribute("aria-expanded", String(isOpen));
    });

    navMenu.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", () => {
        navMenu.classList.remove("open");
        navToggle.setAttribute("aria-expanded", "false");
      });
    });
  }

  // 4. Game category filter
  const filterBtns = document.querySelectorAll(".filter-btn");
  const gameItems = document.querySelectorAll(".game-item");

  filterBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      const filter = btn.dataset.filter;

      filterBtns.forEach((b) => {
        const active = b === btn;
        b.classList.toggle("active", active);
        b.setAttribute("aria-selected", String(active));
      });

      gameItems.forEach((item) => {
        const categories = (item.dataset.category || "").split(" ");
        const match = filter === "all" || categories.includes(filter);
        item.classList.toggle("is-hidden", !match);
      });
    });
  });

  // 5. Game Details Modal
  const GAME_DATA = {
    "black-commando": {
      title: "Black Commando",
      tags: ["Tactical FPS", "Offline Missions", "3D Action"],
      banner: assetsUrl + "game-commando-banner.jpg",
      icon: assetsUrl + "CommandoIcon.png",
      desc:
        "Black Commando puts you in the boots of an elite special-ops operative deployed into hostile urban strongholds. Built for responsive touch gunplay and smooth frame rates, every mission rewards tactical positioning, precision aim, and smart loadout upgrades.",
      meta: [
        { label: "Platform", value: "Android (Google Play)" },
        { label: "Genre", value: "Tactical FPS" },
        { label: "Status", value: "Live Release" }
      ],
      features: [
        "Action-packed covert strike campaign with escalating combat zones",
        "Upgradeable arsenal of modern assault rifles, optics, and tactical gear",
        "Offline-capable single-player missions optimized for mobile devices",
        "Optional rewarded bonuses and in-app upgrades via Google Play Billing"
      ],
      links: [
        { label: "Terms of Service", href: termsUrl, style: "btn-outline" },
        { label: "Privacy Policy", href: privacyUrl, style: "btn-ghost" },
        { label: "Support Inquiry", href: "#contact", style: "btn-primary", closeOnClick: true }
      ]
    },
    "raven-sniper": {
      title: "Raven Sniper Ops",
      tags: ["Sniper", "Stealth", "Precision"],
      banner: assetsUrl + "game-sniper-banner.jpg",
      icon: assetsUrl + "sniper_icon.png",
      desc:
        "Take up overwatch above fortified military compounds and neutralize high-priority targets from long range. Raven Sniper Ops combines crisp scope mechanics, calm tactical pacing, and atmospheric mission environments.",
      meta: [
        { label: "Platform", value: "Android" },
        { label: "Genre", value: "Tactical Sniper" },
        { label: "Mode", value: "Single Player" }
      ],
      features: [
        "Precision variable-zoom optics and breath-stabilized aiming",
        "Elevated vantage points with patrol timing and stealth takedowns",
        "Rifle upgrades for stability, muzzle velocity, and armor penetration",
        "Lightweight download size with fast mission restarts"
      ],
      links: [
        { label: "Privacy Policy", href: privacyUrl, style: "btn-ghost" },
        { label: "Contact Studio", href: "#contact", style: "btn-primary", closeOnClick: true }
      ]
    },
    "project-alpha": {
      title: "Project: Alpha",
      tags: ["Upcoming", "Co-op Action", "3D Shooter"],
      banner: null,
      icon: null,
      desc:
        "Currently in active development at The Blue Ravens. Project: Alpha expands our tactical shooter pipeline with dynamic night-operations lighting, stealth infiltration routes, and modular weapon attachments.",
      meta: [
        { label: "Target Platforms", value: "Android & iOS" },
        { label: "Genre", value: "Stealth / Extraction FPS" },
        { label: "Stage", value: "In Development" }
      ],
      features: [
        "Night-vision and thermal tactical combat encounters",
        "Modular weapon customization workbench",
        "High-replayability extraction objectives with dynamic enemy patrols",
        "Built on our next-generation 60 FPS mobile Unity pipeline"
      ],
      links: [
        { label: "Get Updates / Partner", href: "#contact", style: "btn-primary", closeOnClick: true }
      ]
    },
    "devilwood": {
      title: "Devilwood",
      tags: ["Upcoming", "Arena Combat", "Tactical"],
      banner: null,
      icon: null,
      desc:
        "An early-concept mobile tactical action title from The Blue Ravens. Focused on tense atmospheric encounters, clean map sightlines, tight gunplay, and responsive mobile controls.",
      meta: [
        { label: "Target Platforms", value: "Mobile" },
        { label: "Genre", value: "Tactical Action" },
        { label: "Stage", value: "Prototype" }
      ],
      features: [
        "Compact, atmospheric maps designed for intense mobile sessions",
        "Distinct operator loadouts and utility gadgets",
        "Low-latency input and customizable HUD controls"
      ],
      links: [
        { label: "Share Feedback", href: "#contact", style: "btn-primary", closeOnClick: true }
      ]
    }
  };

  const modal = document.getElementById("gameModal");
  const modalClose = document.getElementById("modalClose");
  const modalMedia = document.getElementById("modalMedia");
  const modalTags = document.getElementById("modalTags");
  const modalTitle = document.getElementById("modalTitle");
  const modalDesc = document.getElementById("modalDesc");
  const modalMeta = document.getElementById("modalMeta");
  const modalFeatures = document.getElementById("modalFeatures");
  const modalActions = document.getElementById("modalActions");

  function openGameModal(gameId) {
    const data = GAME_DATA[gameId];
    if (!data || !modal) return;

    if (data.banner) {
      modalMedia.innerHTML =
        '<img src="' +
        data.banner +
        '" alt="' +
        data.title +
        ' artwork" class="modal-banner" />' +
        '<div class="media-gradient"></div>' +
        (data.icon
          ? '<img src="' +
            data.icon +
            '" alt="' +
            data.title +
            ' icon" class="floating-app-icon" width="64" height="64" />'
          : "");
    } else {
      modalMedia.innerHTML =
        '<div class="upcoming-art" style="width:100%;height:100%;">' +
        '<div class="blueprint-grid"></div>' +
        '<div class="upcoming-emblem"><span>IN DEVELOPMENT // THE BLUE RAVENS</span></div>' +
        "</div>";
    }

    modalTags.innerHTML = data.tags
      .map((t) => '<span class="tag">' + t + "</span>")
      .join("");
    modalTitle.textContent = data.title;
    modalDesc.textContent = data.desc;

    modalMeta.innerHTML = data.meta
      .map(
        (m) =>
          '<div class="modal-meta-item"><span>' +
          m.label +
          "</span><strong>" +
          m.value +
          "</strong></div>"
      )
      .join("");

    modalFeatures.innerHTML = data.features
      .map((f) => "<li>" + f + "</li>")
      .join("");

    modalActions.innerHTML = data.links
      .map(
        (l) =>
          '<a href="' +
          l.href +
          '" class="btn ' +
          l.style +
          '"' +
          (l.closeOnClick ? ' data-close-modal="true"' : "") +
          ">" +
          l.label +
          "</a>"
      )
      .join("");

    modalActions.querySelectorAll('[data-close-modal="true"]').forEach((el) => {
      el.addEventListener("click", closeGameModal);
    });

    modal.classList.add("open");
    modal.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";
  }

  function closeGameModal() {
    if (!modal) return;
    modal.classList.remove("open");
    modal.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";
  }

  document.querySelectorAll("[data-game-modal]").forEach((trigger) => {
    trigger.addEventListener("click", (e) => {
      e.preventDefault();
      openGameModal(trigger.dataset.gameModal);
    });
  });

  if (modalClose) {
    modalClose.addEventListener("click", closeGameModal);
  }

  if (modal) {
    modal.addEventListener("click", (e) => {
      if (e.target === modal) closeGameModal();
    });
  }

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && modal && modal.classList.contains("open")) {
      closeGameModal();
    }
  });

  // 6. Scroll reveal animation
  const revealEls = document.querySelectorAll(".reveal");
  if ("IntersectionObserver" in window) {
    const observer = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("visible");
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: "0px 0px -30px 0px" }
    );
    revealEls.forEach((el) => observer.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add("visible"));
  }

  // 7. Static-host friendly contact form (opens pre-filled email + confirmation)
  const contactForm = document.getElementById("contactForm");
  const formStatus = document.getElementById("formStatus");

  if (contactForm && formStatus) {
    contactForm.addEventListener("submit", (e) => {
      e.preventDefault();

      const name = document.getElementById("contactName").value.trim();
      const email = document.getElementById("contactEmail").value.trim();
      const topic = document.getElementById("contactTopic").value;
      const message = document.getElementById("contactMessage").value.trim();

      if (!name || !email || !message) {
        formStatus.textContent = "Please fill in your name, email, and message.";
        formStatus.className = "form-status error";
        return;
      }

      const subject = encodeURIComponent("[The Blue Ravens] " + topic + " — " + name);
      const body = encodeURIComponent(
        "Name: " + name + "\nEmail: " + email + "\nTopic: " + topic + "\n\n" + message
      );

      formStatus.textContent =
        "Opening your email client to send your message to naveed.blueraven@gmail.com...";
      formStatus.className = "form-status success";

      window.location.href = "mailto:naveed.blueraven@gmail.com?subject=" + subject + "&body=" + body;
      contactForm.reset();
    });
  }
})();
