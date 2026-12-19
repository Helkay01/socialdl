<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#101827">

<title>Offers Available Worldwide</title>

<style>
:root {
  --bg: #0b1220;
  --panel: #131e30;
  --panel2: #1a2940;
  --text: #f4f7fb;
  --muted: #a8b5c8;
  --accent: #65e0b4;
  --accent-dark: #102c29;
  --border: rgba(255,255,255,.09);
}

* {
  box-sizing: border-box;
}

body {
  margin: 0;
  min-height: 100vh;
  font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont,
               "Segoe UI", sans-serif;
  background:
    radial-gradient(circle at 80% 0%, rgba(42,111,133,.22), transparent 35%),
    radial-gradient(circle at 0% 50%, rgba(55,82,145,.16), transparent 35%),
    var(--bg);
  color: var(--text);
  line-height: 1.6;
}

button {
  font: inherit;
}

.page {
  width: min(100% - 32px, 760px);
  margin: 0 auto;
  padding: 32px 0 55px;
}

.header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 15px;
  margin-bottom: 55px;
}

.brand {
  font-size: 19px;
  font-weight: 800;
  letter-spacing: -.7px;
}

.brand span {
  color: var(--accent);
}

.status {
  color: var(--muted);
  font-size: 12px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.status::before {
  content: "";
  width: 8px;
  height: 8px;
  background: var(--accent);
  border-radius: 50%;
  flex-shrink: 0;
}

.hero {
  text-align: center;
}

.eyebrow {
  display: inline-block;
  padding: 7px 13px;
  border: 1px solid rgba(101,224,180,.25);
  background: rgba(101,224,180,.08);
  color: var(--accent);
  border-radius: 30px;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: .5px;
  text-transform: uppercase;
}

h1 {
  font-size: clamp(34px, 7vw, 54px);
  line-height: 1.08;
  letter-spacing: -2px;
  margin: 20px auto 15px;
  max-width: 650px;
}

.hero p {
  color: var(--muted);
  max-width: 560px;
  margin: 0 auto;
  font-size: 16px;
}

.offer-panel {
  margin: 35px auto 0;
  padding: 25px;
  border: 1px solid var(--border);
  border-radius: 20px;
  background: linear-gradient(145deg, var(--panel), #101a2a);
  box-shadow: 0 20px 60px rgba(0,0,0,.2);
  text-align: left;
}

.panel-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 15px;
  flex-wrap: wrap;
}

.panel-title {
  font-size: 18px;
  font-weight: 750;
}

.country-badge {
  color: var(--accent);
  background: rgba(101,224,180,.09);
  border: 1px solid rgba(101,224,180,.2);
  border-radius: 25px;
  padding: 6px 11px;
  font-size: 12px;
  font-weight: 700;
}

.description {
  color: var(--muted);
  font-size: 14px;
  margin: 12px 0 20px;
}

.steps {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 12px;
  margin: 25px 0;
}

.step {
  padding: 15px 12px;
  border-radius: 12px;
  background: rgba(255,255,255,.035);
  border: 1px solid var(--border);
}

.step-number {
  width: 27px;
  height: 27px;
  display: grid;
  place-items: center;
  border-radius: 50%;
  background: var(--accent-dark);
  color: var(--accent);
  font-weight: 800;
  font-size: 12px;
  margin-bottom: 10px;
}

.step strong {
  display: block;
  font-size: 13px;
  margin-bottom: 4px;
}

.step span {
  display: block;
  color: var(--muted);
  font-size: 11px;
  line-height: 1.5;
}

.notice {
  padding: 14px;
  border-radius: 10px;
  background: rgba(255,255,255,.035);
  color: var(--muted);
  font-size: 12px;
  border: 1px solid var(--border);
  margin: 18px 0;
}

.notice strong {
  color: var(--text);
}

.confirm {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  color: var(--muted);
  font-size: 12px;
  margin: 18px 0;
  cursor: pointer;
}

.confirm input {
  accent-color: var(--accent);
  margin-top: 4px;
  width: 16px;
  height: 16px;
  flex-shrink: 0;
  cursor: pointer;
}

.continue-btn {
  width: 100%;
  border: 0;
  border-radius: 11px;
  padding: 16px 20px;
  color: #092018;
  background: var(--accent);
  font-size: 15px;
  font-weight: 800;
  cursor: pointer;
  transition: transform .2s, opacity .2s, background .2s;
}

.continue-btn:hover:not(:disabled) {
  transform: translateY(-2px);
}

.continue-btn:disabled {
  opacity: .4;
  cursor: not-allowed;
}

.continue-btn.available {
  background: var(--accent);
  opacity: 1;
}

.fine-print {
  color: #8290a5;
  text-align: center;
  font-size: 11px;
  margin: 12px 0 0;
}

.info-section {
  margin-top: 35px;
}

.info-section h2 {
  font-size: 20px;
  letter-spacing: -.5px;
}

.info-section p {
  color: var(--muted);
  font-size: 14px;
}

.faq {
  border-top: 1px solid var(--border);
  padding: 16px 0;
}

.faq strong {
  font-size: 14px;
}

.faq p {
  margin: 6px 0 0;
  font-size: 13px;
}

footer {
  border-top: 1px solid var(--border);
  margin-top: 35px;
  padding-top: 20px;
  color: #8290a5;
  font-size: 11px;
  text-align: center;
}

@media (max-width: 540px) {
  .page {
    padding-top: 22px;
  }

  .header {
    margin-bottom: 40px;
  }

  .offer-panel {
    padding: 19px;
  }

  .steps {
    grid-template-columns: 1fr;
  }

  .step {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .step-number {
    margin: 0;
    flex-shrink: 0;
  }
}
</style>
</head>

<body>

<main class="page">

  <header class="header">

    <div class="brand">
      Offer<span>Access</span>
    </div>

    <div class="status" id="locationStatus">
      Checking your region
    </div>

  </header>

  <section class="hero">

    <span class="eyebrow">
      Worldwide offer access
    </span>

    <h1>
      Find an offer available in your country.
    </h1>

    <p>
      Explore promotional opportunities available to visitors
      around the world. Your region helps us direct you to
      the appropriate offer destination.
    </p>

  </section>

  <section class="offer-panel">

    <div class="panel-top">

      <div class="panel-title">
        Your regional offer access
      </div>

      <div class="country-badge" id="countryBadge">
        Detecting region...
      </div>

    </div>

    <p class="description" id="countryDescription">
      We're identifying your region to select the appropriate
      offer destination.
    </p>

    <div class="steps">

      <div class="step">

        <div class="step-number">1</div>

        <div>
          <strong>Explore the offer</strong>

          <span>
            View the available promotion and its requirements.
          </span>
        </div>

      </div>

      <div class="step">

        <div class="step-number">2</div>

        <div>
          <strong>Continue</strong>

          <span>
            Visit the offer provider's page.
          </span>
        </div>

      </div>

      <div class="step">

        <div class="step-number">3</div>

        <div>
          <strong>Complete the offer</strong>

          <span>
            Follow the provider's participation instructions.
          </span>
        </div>

      </div>

    </div>

    <div class="notice">

      <strong>Before continuing:</strong>

      Offers may involve registration, surveys, app installation,
      purchases, or another action. Requirements vary. Review the
      provider's terms, eligibility rules, and any costs before
      participating.

    </div>

    <label class="confirm">

      <input
        type="checkbox"
        id="understand"
      >

      <span>
        I understand that the offer provider sets the requirements
        and that eligibility and participation conditions may vary.
      </span>

    </label>

    <button
      class="continue-btn"
      id="continueBtn"
      type="button"
      disabled
    >
      Continue to available offer →
    </button>

    <p class="fine-print">
      You will leave this page and visit an external offer provider.
      OfferAccess does not control the provider's eligibility decisions.
    </p>

  </section>

  <section class="info-section">

    <h2>How offer completion works</h2>

    <p>
      Promotional campaigns can have different participation
      requirements depending on the advertiser and region.
      The offer provider explains the action required, eligibility
      conditions, and how completion is verified.
    </p>

    <p>
      For successful participation, use accurate information,
      meet the stated eligibility requirements, and complete the
      requested action as described by the provider.
    </p>

  </section>

  <section class="info-section">

    <h2>Common questions</h2>

    <div class="faq">

      <strong>Why does my country matter?</strong>

      <p>
        Advertisers may provide different campaigns and promotional
        opportunities depending on the visitor's region.
      </p>

    </div>

    <div class="faq">

      <strong>What do I need to do to complete an offer?</strong>

      <p>
        Each offer has its own instructions. Follow the requirements
        displayed by the advertiser or offer provider.
      </p>

    </div>

    <div class="faq">

      <strong>How do I know whether I completed an offer?</strong>

      <p>
        Follow the provider's confirmation process. Only the offer
        provider can verify whether its requirements were satisfied.
      </p>

    </div>

  </section>

  <footer>
    OfferAccess is an independent promotional access page.
    External offers are operated by third-party providers.
    Review their privacy policies and terms before participating.
  </footer>

</main>

<script>

/* =========================================
   SMARTLINK CONFIGURATION
========================================= */

/*
  REQUIRED:
  Paste your actual Monetag SmartLink into DEFAULT_SMARTLINK.

  This default link works for visitors from ALL countries.

  Optional:
  Add country-specific SmartLinks using their two-letter
  ISO country codes in COUNTRY_LINKS.

  Any country without a specific link automatically uses
  DEFAULT_SMARTLINK.
*/

const DEFAULT_SMARTLINK =
  "PASTE_YOUR_REAL_MONETAG_SMARTLINK_HERE";

const COUNTRY_LINKS = {

  // Examples:
  // US: "https://your-us-smartlink.com",
  // GB: "https://your-uk-smartlink.com",
  // NG: "https://your-ng-smartlink.com",
  // DE: "https://your-de-smartlink.com"

};


/* =========================================
   ELEMENTS
========================================= */

const countryBadge =
  document.getElementById("countryBadge");

const countryDescription =
  document.getElementById("countryDescription");

const locationStatus =
  document.getElementById("locationStatus");

const continueBtn =
  document.getElementById("continueBtn");

const understand =
  document.getElementById("understand");


/* =========================================
   COUNTRY STATE
========================================= */

// Default country is worldwide.
// Country detection can update this later.
let selectedCountry = "OTHER";


/* =========================================
   GET COUNTRY NAME
========================================= */

function getCountryName(countryCode) {

  if (!countryCode || countryCode === "OTHER") {
    return "Worldwide";
  }

  try {

    const displayNames = new Intl.DisplayNames(
      ["en"],
      { type: "region" }
    );

    return displayNames.of(countryCode) || countryCode;

  } catch (error) {

    return countryCode;

  }

}


/* =========================================
   GET SMARTLINK
========================================= */

function getDestination(countryCode) {

  // First check for a country-specific link.
  const countryLink = COUNTRY_LINKS[countryCode];

  if (
    typeof countryLink === "string" &&
    countryLink.trim() !== ""
  ) {

    return countryLink.trim();

  }

  // All other countries use the default SmartLink.
  return DEFAULT_SMARTLINK.trim();

}


/* =========================================
   UPDATE BUTTON
========================================= */

/*
  IMPORTANT:
  The button state depends ONLY on the checkbox.

  Country detection does not control whether the
  visitor can enable the button.
*/

function updateButton() {

  if (understand.checked) {

    continueBtn.textContent = "Offer available →";

    continueBtn.disabled = false;

    continueBtn.classList.add("available");

  } else {

    continueBtn.textContent =
      "Continue to available offer →";

    continueBtn.disabled = true;

    continueBtn.classList.remove("available");

  }

}


/* =========================================
   UPDATE COUNTRY DISPLAY
========================================= */

function updateCountry(countryCode) {

  selectedCountry = countryCode || "OTHER";

  const countryName = getCountryName(selectedCountry);

  countryBadge.textContent = countryName;

  countryDescription.textContent =
    "Your region has been identified. Continue to explore " +
    "the promotional offer available through our offer partner.";

}


/* =========================================
   CHECKBOX EVENT
========================================= */

understand.addEventListener("change", function () {

  updateButton();

});


/* =========================================
   OPEN SMARTLINK IN NEW TAB
========================================= */

continueBtn.addEventListener("click", function () {

  if (!understand.checked) {
    return;
  }

  const destination = getDestination(selectedCountry);

  let parsedURL;

  try {

    parsedURL = new URL(destination);

  } catch (error) {

    alert(
      "Please enter your actual Monetag SmartLink in the DEFAULT_SMARTLINK setting."
    );

    return;

  }

  if (
    parsedURL.protocol !== "https:" &&
    parsedURL.protocol !== "http:"
  ) {

    alert("Please enter a valid SmartLink URL.");

    return;

  }

  /*
    Open synchronously inside the click event.
    This helps avoid browser popup blocking.
  */

  const newTab = window.open(
    parsedURL.href,
    "_blank"
  );

  if (!newTab) {

    alert(
      "Your browser blocked the new tab. Please allow pop-ups for this website and try again."
    );

  }

});


/* =========================================
   DETECT VISITOR COUNTRY
========================================= */

async function detectCountry() {

  locationStatus.textContent =
    "Checking your region...";

  const controller = new AbortController();

  const timeout = setTimeout(function () {

    controller.abort();

  }, 6000);

  try {

    const response = await fetch(
      "https://ipapi.co/json/",
      {
        method: "GET",

        headers: {
          "Accept": "application/json"
        },

        signal: controller.signal
      }
    );

    if (!response.ok) {

      throw new Error("Country detection failed");

    }

    const data = await response.json();

    const countryCode = String(
      data.country_code || ""
    ).toUpperCase();

    /*
      Any valid two-letter country code is accepted.
      No fixed country whitelist is used.
    */

    if (!/^[A-Z]{2}$/.test(countryCode)) {

      throw new Error("Invalid country code");

    }

    updateCountry(countryCode);

    locationStatus.textContent =
      "Region detected: " + getCountryName(countryCode);

  } catch (error) {

    /*
      If country detection fails, the visitor still
      gets access through the default SmartLink.
    */

    selectedCountry = "OTHER";

    countryBadge.textContent = "Worldwide";

    countryDescription.textContent =
      "Continue to explore the available promotional offer.";

    locationStatus.textContent =
      "Worldwide offer access";

  } finally {

    clearTimeout(timeout);

  }

}


/* =========================================
   INITIALIZE
========================================= */

// Set the initial checkbox/button state immediately.
updateButton();

// Detect country in the background.
detectCountry();

</script>

</body>
</html>
