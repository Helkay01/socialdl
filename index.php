<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#101828">
<meta name="description" content="Discover useful digital resources, practical guides, tools and selected partner offers.">
<title>Discover More | Resources & Digital Picks</title>

<style>
:root {
  --bg: #f5f7fb;
  --surface: #ffffff;
  --text: #182230;
  --muted: #667085;
  --primary: #635bff;
  --primary-dark: #5047e5;
  --border: #e7eaf0;
  --green: #15966a;
  --shadow: 0 12px 40px rgba(16,24,40,.06);
  --radius: 20px;
}

* {
  box-sizing: border-box;
}

html {
  scroll-behavior: smooth;
}

body {
  margin: 0;
  background: var(--bg);
  color: var(--text);
  font-family: Inter, -apple-system, BlinkMacSystemFont,
    "Segoe UI", Roboto, Arial, sans-serif;
  line-height: 1.6;
}

a {
  color: inherit;
}

button, select {
  font: inherit;
}

.container {
  width: min(1120px, calc(100% - 36px));
  margin: auto;
}

/* Header */

.header {
  background: rgba(255,255,255,.92);
  border-bottom: 1px solid var(--border);
  position: sticky;
  top: 0;
  z-index: 20;
  backdrop-filter: blur(14px);
}

.nav {
  height: 72px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 15px;
}

.logo {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 19px;
  font-weight: 850;
  letter-spacing: -.7px;
}

.logo-icon {
  width: 36px;
  height: 36px;
  background: var(--primary);
  color: white;
  border-radius: 11px;
  display: grid;
  place-items: center;
  font-size: 19px;
}

.nav-right {
  display: flex;
  align-items: center;
  gap: 12px;
}

.region {
  display: flex;
  align-items: center;
  gap: 7px;
  padding: 8px 12px;
  background: #f6f7fb;
  border: 1px solid var(--border);
  border-radius: 30px;
  font-size: 12px;
  color: var(--muted);
}

.region select {
  max-width: 125px;
  background: transparent;
  border: 0;
  outline: none;
  color: var(--text);
  font-size: 12px;
}

/* Hero */

.hero {
  padding: 76px 0 58px;
  background:
    radial-gradient(circle at 85% 15%, rgba(99,91,255,.12), transparent 30%),
    radial-gradient(circle at 10% 90%, rgba(56,189,248,.09), transparent 30%),
    var(--bg);
}

.hero-content {
  max-width: 760px;
  margin: auto;
  text-align: center;
}

.eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: #eeedff;
  color: #5146d8;
  padding: 7px 13px;
  border-radius: 30px;
  font-size: 12px;
  font-weight: 750;
  letter-spacing: .5px;
  text-transform: uppercase;
}

.hero h1 {
  margin: 22px 0 17px;
  font-size: clamp(36px, 6vw, 64px);
  line-height: 1.08;
  letter-spacing: -2.7px;
  font-weight: 850;
}

.hero h1 span {
  color: var(--primary);
}

.hero-description {
  max-width: 600px;
  margin: auto;
  color: var(--muted);
  font-size: 17px;
}

.hero-actions {
  display: flex;
  justify-content: center;
  gap: 12px;
  flex-wrap: wrap;
  margin-top: 29px;
}

.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 9px;
  border: 0;
  text-decoration: none;
  cursor: pointer;
  border-radius: 12px;
  padding: 13px 21px;
  font-weight: 750;
  transition: .2s ease;
}

.btn:hover {
  transform: translateY(-2px);
}

.btn-primary {
  color: white;
  background: var(--primary);
  box-shadow: 0 8px 22px rgba(99,91,255,.22);
}

.btn-primary:hover {
  background: var(--primary-dark);
}

.btn-light {
  background: white;
  border: 1px solid var(--border);
  color: var(--text);
}

.hero-note {
  margin-top: 19px;
  color: var(--muted);
  font-size: 12px;
}

/* Trust strip */

.trust-strip {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 15px;
  padding: 22px;
  background: white;
  border: 1px solid var(--border);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  margin-top: -1px;
}

.trust-item {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 10px;
  font-size: 13px;
  font-weight: 650;
}

.trust-icon {
  width: 35px;
  height: 35px;
  border-radius: 11px;
  display: grid;
  place-items: center;
  background: #f0efff;
  color: var(--primary);
  font-size: 17px;
}

/* Main sections */

.section {
  padding: 66px 0;
}

.section-heading {
  display: flex;
  align-items: end;
  justify-content: space-between;
  gap: 20px;
  margin-bottom: 26px;
}

.section-heading h2 {
  font-size: clamp(25px, 4vw, 34px);
  margin: 0;
  letter-spacing: -1px;
}

.section-heading p {
  margin: 5px 0 0;
  color: var(--muted);
  font-size: 14px;
}

.resource-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 19px;
}

.resource-card {
  background: var(--surface);
  border: 1px solid var(--border);
  padding: 25px;
  border-radius: var(--radius);
  transition: .2s ease;
  box-shadow: 0 5px 20px rgba(16,24,40,.025);
}

.resource-card:hover {
  transform: translateY(-4px);
  box-shadow: var(--shadow);
}

.card-icon {
  width: 48px;
  height: 48px;
  display: grid;
  place-items: center;
  background: #efeeff;
  border-radius: 14px;
  font-size: 23px;
}

.resource-card h3 {
  margin: 19px 0 8px;
  font-size: 18px;
}

.resource-card p {
  color: var(--muted);
  font-size: 13px;
  margin: 0 0 17px;
}

.text-link {
  display: inline-flex;
  gap: 6px;
  align-items: center;
  color: var(--primary);
  font-size: 13px;
  font-weight: 750;
  text-decoration: none;
  cursor: pointer;
}

/* Interactive discovery */

.discovery {
  background: #101828;
  color: white;
  padding: 48px;
  border-radius: 25px;
  position: relative;
  overflow: hidden;
}

.discovery::after {
  content: "";
  position: absolute;
  width: 270px;
  height: 270px;
  right: -90px;
  top: -130px;
  background: rgba(99,91,255,.25);
  border-radius: 50%;
  filter: blur(20px);
  pointer-events: none;
}

.discovery h2 {
  font-size: clamp(25px, 4vw, 34px);
  margin: 0 0 10px;
  letter-spacing: -1px;
  position: relative;
}

.discovery > p {
  color: #b5bfd0;
  font-size: 14px;
  max-width: 600px;
}

.question {
  margin-top: 28px;
  font-weight: 750;
  font-size: 15px;
}

.choices {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-top: 13px;
}

.choice {
  background: rgba(255,255,255,.07);
  color: white;
  border: 1px solid rgba(255,255,255,.18);
  border-radius: 30px;
  padding: 10px 16px;
  cursor: pointer;
  font-size: 13px;
  transition: .2s;
}

.choice:hover,
.choice.active {
  background: var(--primary);
  border-color: var(--primary);
}

.discovery-result {
  margin-top: 22px;
  padding: 16px;
  border-radius: 13px;
  background: rgba(255,255,255,.08);
  border: 1px solid rgba(255,255,255,.13);
  display: none;
  font-size: 13px;
  color: #e1e7f0;
}

.discovery-result.visible {
  display: block;
}

/* Sponsored offers */

.offer-section {
  padding: 65px 0;
}

.offer-card {
  background: white;
  border: 1px solid var(--border);
  border-radius: 24px;
  padding: 35px;
  display: grid;
  grid-template-columns: 1fr auto;
  align-items: center;
  gap: 30px;
  box-shadow: var(--shadow);
}

.offer-label {
  display: inline-block;
  color: #147d58;
  background: #e9f8f1;
  padding: 6px 10px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: .5px;
}

.offer-card h2 {
  font-size: clamp(23px, 4vw, 31px);
  letter-spacing: -1px;
  margin: 13px 0 8px;
}

.offer-card p {
  max-width: 620px;
  color: var(--muted);
  font-size: 14px;
  margin: 0;
}

.offer-action {
  text-align: center;
  min-width: 210px;
}

.offer-action .btn {
  width: 100%;
}

.offer-action small {
  display: block;
  margin-top: 10px;
  font-size: 11px;
  color: var(--muted);
}

/* Country information */

.location-card {
  margin-top: 25px;
  padding: 18px 20px;
  background: white;
  border: 1px solid var(--border);
  border-radius: 15px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 15px;
}

.location-info {
  font-size: 13px;
}

.location-info strong {
  display: block;
}

.location-info span {
  color: var(--muted);
  font-size: 12px;
}

.status {
  color: var(--green);
  font-size: 11px;
  font-weight: 750;
}

/* FAQ */

.faq-list {
  display: grid;
  gap: 10px;
}

.faq-item {
  background: white;
  border: 1px solid var(--border);
  border-radius: 14px;
  overflow: hidden;
}

.faq-question {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 15px;
  padding: 17px 20px;
  font-weight: 700;
  font-size: 14px;
  cursor: pointer;
}

.faq-answer {
  padding: 0 20px 18px;
  color: var(--muted);
  font-size: 13px;
  display: none;
}

.faq-item.open .faq-answer {
  display: block;
}

.faq-item.open .faq-toggle {
  transform: rotate(45deg);
}

.faq-toggle {
  transition: .2s;
  font-size: 20px;
}

/* Footer */

.footer {
  margin-top: 35px;
  background: #101828;
  color: white;
  padding: 40px 0;
}

.footer-content {
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 20px;
}

.footer p {
  max-width: 500px;
  color: #aab4c4;
  font-size: 12px;
}

.footer-links {
  display: flex;
  flex-wrap: wrap;
  gap: 17px;
  align-items: center;
}

.footer-links a {
  font-size: 12px;
  color: #d4d9e2;
  text-decoration: none;
}

.copyright {
  margin-top: 25px;
  padding-top: 20px;
  border-top: 1px solid rgba(255,255,255,.12);
  color: #8994a6;
  font-size: 11px;
}

/* Responsive */

@media(max-width: 760px) {
  .hero {
    padding: 60px 0 45px;
  }

  .resource-grid {
    grid-template-columns: repeat(2, 1fr);
  }

  .offer-card {
    grid-template-columns: 1fr;
    padding: 26px;
  }

  .offer-action {
    text-align: left;
    width: 100%;
  }

  .offer-action .btn {
    width: auto;
  }

  .discovery {
    padding: 30px 23px;
  }
}

@media(max-width: 500px) {
  .container {
    width: calc(100% - 26px);
  }

  .nav {
    height: 64px;
  }

  .logo {
    font-size: 16px;
  }

  .logo-icon {
    width: 32px;
    height: 32px;
  }

  .region {
    padding: 7px 9px;
  }

  .region select {
    max-width: 88px;
  }

  .hero h1 {
    letter-spacing: -1.8px;
  }

  .hero-description {
    font-size: 15px;
  }

  .trust-strip {
    grid-template-columns: 1fr;
    padding: 17px;
  }

  .trust-item {
    justify-content: flex-start;
  }

  .section {
    padding: 48px 0;
  }

  .resource-grid {
    grid-template-columns: 1fr;
  }

  .resource-card {
    padding: 21px;
  }

  .section-heading {
    display: block;
  }

  .location-card {
    align-items: flex-start;
    flex-direction: column;
  }

  .offer-card {
    padding: 22px;
  }

  .footer-content {
    display: block;
  }

  .footer-links {
    margin-top: 20px;
  }
}
</style>
</head>

<body>

<header class="header">
  <div class="container nav">
    <div class="logo">
      <div class="logo-icon">D</div>
      Discoverly
    </div>

    <div class="nav-right">
      <div class="region">
        <span id="countryFlag">🌍</span>
        <select id="countrySelect" aria-label="Select country">
          <option value="">Detecting...</option>
        </select>
      </div>
    </div>
  </div>
</header>

<main>

<section class="hero">
  <div class="container hero-content">
    <div class="eyebrow">
      <span>✦</span>
      YOUR DIGITAL DISCOVERY SPACE
    </div>

    <h1>
      Discover something<br>
      <span>worth your time.</span>
    </h1>

    <p class="hero-description" id="heroDescription">
      Explore practical resources, useful digital tools,
      interesting guides and selected opportunities
      in one convenient place.
    </p>

    <div class="hero-actions">
      <a href="#resources" class="btn btn-primary">
        Explore resources →
      </a>

      <a href="#discovery" class="btn btn-light">
        Find your interests
      </a>
    </div>

    <div class="hero-note">
      Useful information. Independent discovery. Your choice.
    </div>
  </div>
</section>

<div class="container">
  <div class="trust-strip">
    <div class="trust-item">
      <div class="trust-icon">⌕</div>
      Curated discoveries
    </div>

    <div class="trust-item">
      <div class="trust-icon">◈</div>
      Practical resources
    </div>

    <div class="trust-item">
      <div class="trust-icon">↗</div>
      Optional opportunities
    </div>
  </div>
</div>

<section class="section" id="resources">
  <div class="container">

    <div class="section-heading">
      <div>
        <h2>Explore our resources</h2>
        <p>Discover useful information and ideas.</p>
      </div>
    </div>

    <div class="resource-grid">

      <article class="resource-card">
        <div class="card-icon">💡</div>
        <h3>Digital discoveries</h3>
        <p>
          Explore interesting digital services,
          useful websites and practical online tools.
        </p>
        <a href="#discovery" class="text-link">
          Explore more →
        </a>
      </article>

      <article class="resource-card">
        <div class="card-icon">📚</div>
        <h3>Learning resources</h3>
        <p>
          Find ideas, educational resources
          and information that can expand your knowledge.
        </p>
        <a href="#discovery" class="text-link">
          Discover resources →
        </a>
      </article>

      <article class="resource-card">
        <div class="card-icon">🛠️</div>
        <h3>Useful tools</h3>
        <p>
          Discover digital utilities and services
          that can make everyday tasks easier.
        </p>
        <a href="#discovery" class="text-link">
          Explore tools →
        </a>
      </article>

      <article class="resource-card">
        <div class="card-icon">🌐</div>
        <h3>Online opportunities</h3>
        <p>
          Explore selected online services
          and opportunities worth learning about.
        </p>
        <a href="#sponsored" class="text-link">
          View opportunities →
        </a>
      </article>

      <article class="resource-card">
        <div class="card-icon">📱</div>
        <h3>Mobile resources</h3>
        <p>
          Discover mobile-friendly resources,
          services and useful applications.
        </p>
        <a href="#discovery" class="text-link">
          Learn more →
        </a>
      </article>

      <article class="resource-card">
        <div class="card-icon">🔎</div>
        <h3>Something new</h3>
        <p>
          Browse interesting discoveries
          and explore services you may not know about.
        </p>
        <a href="#sponsored" class="text-link">
          Start discovering →
        </a>
      </article>

    </div>
  </div>
</section>

<section class="section" id="discovery">
  <div class="container">

    <div class="discovery">
      <h2>What are you interested in?</h2>

      <p>
        Choose a topic to explore. We'll show you
        a relevant suggestion from our discovery categories.
      </p>

      <div class="question">
        Select your interest:
      </div>

      <div class="choices">
        <button class="choice" data-interest="technology">
          Technology
        </button>

        <button class="choice" data-interest="learning">
          Learning
        </button>

        <button class="choice" data-interest="tools">
          Online tools
        </button>

        <button class="choice" data-interest="services">
          Digital services
        </button>
      </div>

      <div class="discovery-result" id="discoveryResult"
           aria-live="polite">
      </div>
    </div>

  </div>
</section>

<section class="offer-section" id="sponsored">
  <div class="container">

    <div class="offer-card">
      <div>
        <span class="offer-label">Sponsored opportunities</span>

        <h2 id="offerTitle">
          Explore selected online offers
        </h2>

        <p id="offerDescription">
          Browse services and offers from our advertising
          partners. Available offers may vary depending
          on your country, device and eligibility.
        </p>
      </div>

      <div class="offer-action">
        <a
          id="smartlinkButton"
          href="YOUR_DEFAULT_MONETAG_SMARTLINK"
          class="btn btn-primary"
          target="_blank"
          rel="nofollow sponsored noopener"
        >
          Explore offers →
        </a>

        <small>External advertising partner</small>
      </div>
    </div>

    <div class="location-card">
      <div class="location-info">
        <strong id="locationName">Detecting your region...</strong>
        <span id="locationDetails">
          Checking regional availability.
        </span>
      </div>

      <div class="status" id="locationStatus">
        DETECTING
      </div>
    </div>

  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-heading">
      <div>
        <h2>Frequently asked questions</h2>
        <p>Some useful information before you continue.</p>
      </div>
    </div>

    <div class="faq-list">

      <div class="faq-item">
        <div class="faq-question" tabindex="0" role="button"
             aria-expanded="false">
          What can I find on this page?
          <span class="faq-toggle">+</span>
        </div>
        <div class="faq-answer">
          This page introduces digital resources,
          useful tools, learning topics and selected
          sponsored opportunities.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question" tabindex="0" role="button"
             aria-expanded="false">
          Why do offers vary by country?
          <span class="faq-toggle">+</span>
        </div>
        <div class="faq-answer">
          Advertising partners may make different offers
          available depending on geographical location,
          device and campaign eligibility.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question" tabindex="0" role="button"
             aria-expanded="false">
          Do I have to open sponsored offers?
          <span class="faq-toggle">+</span>
        </div>
        <div class="faq-answer">
          No. Sponsored offers are optional.
          You can continue browsing this page without
          opening any advertising links.
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question" tabindex="0" role="button"
             aria-expanded="false">
          How is my country detected?
          <span class="faq-toggle">+</span>
        </div>
        <div class="faq-answer">
          We use an IP geolocation service to estimate
          your country. This may not always be accurate.
          You can manually change the displayed country.
        </div>
      </div>

    </div>
  </div>
</section>

</main>

<footer class="footer">
  <div class="container">

    <div class="footer-content">
      <div>
        <div class="logo">
          <div class="logo-icon">D</div>
          Discoverly
        </div>

        <p>
          A digital discovery space for practical
          resources, information and selected
          third-party opportunities.
        </p>
      </div>

      <div class="footer-links">
        <a href="/p/about-us.html">About</a>
        <a href="/p/privacy-policy.html">Privacy</a>
        <a href="/p/contact-us.html">Contact</a>
      </div>
    </div>

    <div class="copyright">
      © <span id="year"></span> Discoverly.
      All rights reserved. Sponsored links may generate
      advertising revenue.
    </div>

  </div>
</footer>

<script>
"use strict";

/* ==========================================
   1. SMARTLINK CONFIGURATION
========================================== */

/*
  Replace these example placeholders with your
  actual Monetag SmartLink URLs.

  Use the default URL for all countries initially.

  Country-specific URLs are optional. If a country
  has no individual URL, the default URL is used.

  Only assign links that Monetag has authorized
  for your account and campaign.
*/

const SMARTLINK_CONFIG = {

  default: "YOUR_DEFAULT_MONETAG_SMARTLINK",

  countries: {

    "US": "",
    "GB": "",
    "CA": "",
    "AU": "",

    "DE": "",
    "FR": "",
    "NL": "",
    "IT": "",
    "ES": "",
    "SE": "",
    "NO": "",
    "IE": "",

    "NZ": "",
    "ZA": "",
    "NG": "",
    "GH": "",
    "KE": ""

  }

};


/* ==========================================
   2. COUNTRY INFORMATION
========================================== */

const COUNTRY_DATA = {

  US: {
    name: "United States",
    flag: "🇺🇸",
    currency: "USD",
    description:
      "Explore useful digital resources, practical tools and selected online opportunities available to visitors in the United States."
  },

  GB: {
    name: "United Kingdom",
    flag: "🇬🇧",
    currency: "GBP",
    description:
      "Discover useful digital resources, interesting services and selected opportunities for visitors in the United Kingdom."
  },

  CA: {
    name: "Canada",
    flag: "🇨🇦",
    currency: "CAD",
    description:
      "Explore practical online tools, digital resources and selected opportunities for visitors in Canada."
  },

  AU: {
    name: "Australia",
    flag: "🇦🇺",
    currency: "AUD",
    description:
      "Discover digital resources, useful services and selected opportunities for visitors in Australia."
  },

  DE: {
    name: "Germany",
    flag: "🇩🇪",
    currency: "EUR",
    description:
      "Explore useful digital resources, practical tools and selected opportunities."
  },

  FR: {
    name: "France",
    flag: "🇫🇷",
    currency: "EUR",
    description:
      "Discover useful digital resources and selected online services."
  },

  NL: {
    name: "Netherlands",
    flag: "🇳🇱",
    currency: "EUR",
    description:
      "Explore digital resources and useful online services."
  },

  IT: {
    name: "Italy",
    flag: "🇮🇹",
    currency: "EUR",
    description:
      "Discover useful digital resources and selected services."
  },

  ES: {
    name: "Spain",
    flag: "🇪🇸",
    currency: "EUR",
    description:
      "Explore online resources and practical digital tools."
  },

  IE: {
    name: "Ireland",
    flag: "🇮🇪",
    currency: "EUR",
    description:
      "Discover useful online resources and digital opportunities."
  },

  SE: {
    name: "Sweden",
    flag: "🇸🇪",
    currency: "SEK",
    description:
      "Explore useful online resources and selected digital services."
  },

  NO: {
    name: "Norway",
    flag: "🇳🇴",
    currency: "NOK",
    description:
      "Discover digital resources and useful online services."
  },

  NZ: {
    name: "New Zealand",
    flag: "🇳🇿",
    currency: "NZD",
    description:
      "Explore practical digital resources and online opportunities."
  },

  ZA: {
    name: "South Africa",
    flag: "🇿🇦",
    currency: "ZAR",
    description:
      "Discover useful resources, digital tools and online services."
  },

  NG: {
    name: "Nigeria",
    flag: "🇳🇬",
    currency: "NGN",
    description:
      "Explore useful digital resources, tools and selected online services."
  },

  GH: {
    name: "Ghana",
    flag: "🇬🇭",
    currency: "GHS",
    description:
      "Discover useful digital resources and selected online services."
  },

  KE: {
    name: "Kenya",
    flag: "🇰🇪",
    currency: "KES",
    description:
      "Explore digital resources, useful tools and selected opportunities."
  }

};


/* ==========================================
   3. COUNTRY DETECTION
========================================== */

const countrySelect =
  document.getElementById("countrySelect");

let currentCountry = "US";
let detectedCountry = null;

const fallbackCountry =
  new Intl.Locale(
    navigator.language || "en-US"
  ).region || "US";


/*
  Country detection is based on the visitor's
  public IP address.

  ipapi.co provides country, city, region and
  timezone information.

  A timeout prevents the page from waiting
  indefinitely for the external service.
*/

async function detectCountry() {

  setStatus("DETECTING");

  const controller = new AbortController();

  const timeout = setTimeout(
    () => controller.abort(),
    5000
  );

  try {

    const response = await fetch(
      "https://ipapi.co/json/",
      {
        method: "GET",
        signal: controller.signal,
        headers: {
          "Accept": "application/json"
        }
      }
    );

    if (!response.ok) {
      throw new Error("Country lookup failed");
    }

    const data = await response.json();

    if (
      !data ||
      !/^[A-Z]{2}$/.test(data.country_code || "")
    ) {
      throw new Error("Invalid country response");
    }

    detectedCountry = data.country_code;

    currentCountry = detectedCountry;

    updateCountryInterface(
      detectedCountry,
      data.city || "",
      data.region || "",
      "ip"
    );

  } catch (error) {

    console.warn(
      "IP country detection unavailable:",
      error
    );

    currentCountry =
      /^[A-Z]{2}$/.test(fallbackCountry)
        ? fallbackCountry
        : "US";

    updateCountryInterface(
      currentCountry,
      "",
      "",
      "fallback"
    );

  } finally {

    clearTimeout(timeout);

  }

}


/* ==========================================
   4. COUNTRY SELECTOR
========================================== */

function buildCountrySelector() {

  const countries = Object.keys(COUNTRY_DATA)
    .sort((a, b) =>
      COUNTRY_DATA[a].name.localeCompare(
        COUNTRY_DATA[b].name
      )
    );

  countrySelect.innerHTML = "";

  countries.forEach(code => {

    const country = COUNTRY_DATA[code];

    const option = document.createElement("option");

    option.value = code;

    option.textContent =
      country.flag + " " + country.name;

    countrySelect.appendChild(option);

  });

  countrySelect.addEventListener(
    "change",
    function() {

      currentCountry = this.value;

      updateCountryInterface(
        currentCountry,
        "",
        "",
        "manual"
      );

    }
  );

}


/* ==========================================
   5. SMARTLINK SELECTION
========================================== */

function getSmartLink(countryCode) {

  const countryLink =
    SMARTLINK_CONFIG.countries[countryCode];

  if (
    typeof countryLink === "string" &&
    countryLink.trim() !== ""
  ) {
    return countryLink.trim();
  }

  return SMARTLINK_CONFIG.default;

}


function validateSmartLink(url) {

  try {

    const parsed = new URL(url);

    return parsed.protocol === "https:";

  } catch {

    return false;

  }

}


/* ==========================================
   6. UPDATE PAGE BY COUNTRY
========================================== */

function updateCountryInterface(
  countryCode,
  city,
  region,
  detectionMethod
) {

  const country =
    COUNTRY_DATA[countryCode] || {
      name: countryCode,
      flag: "🌍",
      currency: "",
      description:
        "Explore useful digital resources and selected online services."
    };

  document.documentElement.lang = "en";

  document.getElementById(
    "countryFlag"
  ).textContent = country.flag;

  countrySelect.value =
    COUNTRY_DATA[countryCode]
      ? countryCode
      : "";

  document.getElementById(
    "heroDescription"
  ).textContent = country.description;

  document.getElementById(
    "locationName"
  ).textContent =
    "Your selected region: " + country.name;

  document.getElementById(
    "locationDetails"
  ).textContent =
    city
      ? city + (region ? ", " + region : "")
      : "Regional content selection: " + country.name;

  document.getElementById(
    "locationStatus"
  ).textContent =
    detectionMethod === "ip"
      ? "IP REGION DETECTED"
      : detectionMethod === "manual"
        ? "MANUALLY SELECTED"
        : "FALLBACK REGION";

  const smartLink = getSmartLink(countryCode);

  const button = document.getElementById(
    "smartlinkButton"
  );

  if (validateSmartLink(smartLink)) {

    button.href = smartLink;

    button.style.display = "inline-flex";

    button.setAttribute(
      "aria-disabled",
      "false"
    );

  } else {

    /*
      Prevent an accidental click before the
      owner configures a real SmartLink URL.
    */

    button.removeAttribute("href");

    button.style.display = "inline-flex";

    button.setAttribute(
      "aria-disabled",
      "true"
    );

  }

  button.onclick = function(event) {

    if (!validateSmartLink(getSmartLink(currentCountry))) {

      event.preventDefault();

      alert(
        "The sponsored offer link has not been configured yet."
      );

    }

  };

  document.getElementById(
    "offerDescription"
  ).textContent =
    "Browse services and offers from our advertising partners. " +
    "Availability may vary for " + country.name +
    " depending on advertiser eligibility and device.";

  if (detectionMethod === "ip") {
    setStatus("REGION READY");
  } else {
    setStatus("REGION SELECTED");
  }

}


function setStatus(text) {

  document.getElementById(
    "locationStatus"
  ).textContent = text;

}


/* ==========================================
   7. INTEREST SELECTOR
========================================== */

const interestContent = {

  technology:
    "Explore technology resources, digital innovations and useful online services.",

  learning:
    "Discover educational resources, practical guides and opportunities to learn.",

  tools:
    "Explore useful online tools, digital utilities and services.",

  services:
    "Discover selected digital services and online resources."
};


document.querySelectorAll(".choice").forEach(button => {

  button.addEventListener("click", function() {

    document.querySelectorAll(".choice").forEach(item => {
      item.classList.remove("active");
    });

    this.classList.add("active");

    const interest = this.dataset.interest;

    const result = document.getElementById(
      "discoveryResult"
    );

    result.textContent =
      interestContent[interest] ||
      "Explore more digital resources.";

    result.classList.add("visible");

  });

});


/* ==========================================
   8. FAQ INTERACTION
========================================== */

document.querySelectorAll(".faq-question").forEach(question => {

  function toggleFAQ() {

    const item = question.closest(".faq-item");

    const isOpen = item.classList.toggle("open");

    question.setAttribute(
      "aria-expanded",
      String(isOpen)
    );

  }

  question.addEventListener("click", toggleFAQ);

  question.addEventListener("keydown", event => {

    if (
      event.key === "Enter" ||
      event.key === " "
    ) {

      event.preventDefault();

      toggleFAQ();

    }

  });

});


/* ==========================================
   9. INITIALIZATION
========================================== */

document.getElementById("year").textContent =
  new Date().getFullYear();

buildCountrySelector();

detectCountry();

</script>

</body>
</html>
