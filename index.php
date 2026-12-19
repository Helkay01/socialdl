<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#101827">

<title>Offers Available in Your Region</title>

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

button, select {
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

.country-control {
  margin-bottom: 20px;
}

.country-control label {
  display: block;
  font-size: 12px;
  color: var(--muted);
  margin-bottom: 7px;
}

select {
  width: 100%;
  padding: 13px 14px;
  color: var(--text);
  background: var(--panel2);
  border: 1px solid var(--border);
  border-radius: 10px;
  outline: none;
}

select:focus {
  border-color: var(--accent);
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
  transition: transform .2s, opacity .2s;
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
    <div class="brand">Offer<span>Access</span></div>

    <div class="status" id="locationStatus">
      Checking availability
    </div>
  </header>

  <section class="hero">

    <span class="eyebrow">Regional offer access</span>

    <h1>Find an offer available in your country.</h1>

    <p>
      Discover promotional opportunities available to visitors
      around the world. Select your region to access the relevant
      offer destination and review its participation requirements.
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
      We're identifying your region to show the appropriate
      offer destination.
    </p>

    <div class="country-control">

      <label for="countrySelect">
        Your country
      </label>

      <select id="countrySelect">

        <option value="">
          Select your country
        </option>

        <option value="US">United States</option>
        <option value="GB">United Kingdom</option>
        <option value="CA">Canada</option>
        <option value="AU">Australia</option>
        <option value="NG">Nigeria</option>
        <option value="NZ">New Zealand</option>
        <option value="ZA">South Africa</option>
        <option value="IE">Ireland</option>
        <option value="DE">Germany</option>
        <option value="FR">France</option>
        <option value="OTHER">Other country</option>

      </select>

    </div>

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
        and that availability and eligibility may vary by country.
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
  Add your actual Monetag SmartLink URLs below.

  DEFAULT_SMARTLINK:
  Used as the fallback destination for every country.

  COUNTRY_LINKS:
  If a country has its own SmartLink, that link takes priority.
  If it does not, DEFAULT_SMARTLINK is used automatically.

  You can use one SmartLink for all countries or configure
  different SmartLinks for individual countries.
*/

const DEFAULT_SMARTLINK =
  "PASTE_YOUR_DEFAULT_SMARTLINK_HERE";

const COUNTRY_LINKS = {

  US: "PASTE_US_SMARTLINK_HERE",

  GB: "PASTE_UK_SMARTLINK_HERE",

  CA: "PASTE_CANADA_SMARTLINK_HERE",

  AU: "PASTE_AUSTRALIA_SMARTLINK_HERE",

  NG: "PASTE_NIGERIA_SMARTLINK_HERE",

  NZ: "PASTE_NEW_ZEALAND_SMARTLINK_HERE",

  ZA: "PASTE_SOUTH_AFRICA_SMARTLINK_HERE",

  IE: "PASTE_IRELAND_SMARTLINK_HERE",

  DE: "PASTE_GERMANY_SMARTLINK_HERE",

  FR: "PASTE_FRANCE_SMARTLINK_HERE"

};


/* =========================================
   COUNTRY NAMES
========================================= */

const COUNTRY_NAMES = {

  US: "United States",

  GB: "United Kingdom",

  CA: "Canada",

  AU: "Australia",

  NG: "Nigeria",

  NZ: "New Zealand",

  ZA: "South Africa",

  IE: "Ireland",

  DE: "Germany",

  FR: "France",

  OTHER: "Other country"

};


/* =========================================
   ELEMENTS
========================================= */

const countrySelect =
  document.getElementById("countrySelect");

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
   STATE
========================================= */

let selectedCountry = "";


/* =========================================
   CHECK SMARTLINK CONFIGURATION
========================================= */

function isConfigured(url) {

  return (
    typeof url === "string" &&
    /^https:\/\/.+/i.test(url.trim()) &&
    !url.includes("PASTE_")
  );

}


/* =========================================
   GET SMARTLINK FOR COUNTRY
========================================= */

function getDestination(country) {

  const countryUrl = COUNTRY_LINKS[country];

  // Prefer the country-specific SmartLink.
  if (isConfigured(countryUrl)) {
    return countryUrl.trim();
  }

  // Use the default SmartLink for all other countries.
  if (isConfigured(DEFAULT_SMARTLINK)) {
    return DEFAULT_SMARTLINK.trim();
  }

  return "";

}


/* =========================================
   UPDATE BUTTON
========================================= */

function updateButton() {

  const destination = getDestination(selectedCountry);

  if (understand.checked && destination) {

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
   UPDATE COUNTRY INFORMATION
========================================= */

function updatePage(country, manuallySelected = false) {

  selectedCountry = country;

  const name =
    COUNTRY_NAMES[country] || "Other country";

  countryBadge.textContent = name;

  countryDescription.textContent =
    "We've selected the offer destination for your region. " +
    "Review the participation requirements before continuing.";

  updateButton();

  if (manuallySelected) {

    locationStatus.textContent =
      "Country selected manually";

  }

}


/* =========================================
   COUNTRY SELECTION
========================================= */

countrySelect.addEventListener("change", function () {

  if (!this.value) return;

  updatePage(this.value, true);

});


/* =========================================
   CHECKBOX INTERACTION
========================================= */

understand.addEventListener("change", function () {

  updateButton();

});


/* =========================================
   OPEN SMARTLINK IN NEW TAB
========================================= */

continueBtn.addEventListener("click", function () {

  const destination =
    getDestination(selectedCountry);

  if (!destination || !understand.checked) {
    return;
  }

  // Open the SmartLink in a separate browser tab.
  window.open(
    destination,
    "_blank",
    "noopener,noreferrer"
  );

});


/* =========================================
   AUTOMATIC COUNTRY DETECTION
========================================= */

async function detectCountry() {

  locationStatus.textContent =
    "Checking your region...";

  const controller = new AbortController();

  const timeout = setTimeout(function () {

    controller.abort();

  }, 5000);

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

      throw new Error("Country lookup failed");

    }

    const data = await response.json();

    const code = String(
      data.country_code || ""
    ).toUpperCase();

    if (!code || code.length !== 2) {

      throw new Error("Invalid country response");

    }

    const supported =
      Object.prototype.hasOwnProperty.call(
        COUNTRY_NAMES,
        code
      );

    const finalCountry =
      supported ? code : "OTHER";

    countrySelect.value = finalCountry;

    updatePage(finalCountry);

    locationStatus.textContent =
      "Region detected: " +
      (COUNTRY_NAMES[finalCountry] || "Other");

  } catch (error) {

    /*
      If automatic detection fails, visitors can still
      select their country manually.

      The default SmartLink is used as the fallback.
    */

    countrySelect.value = "OTHER";

    updatePage("OTHER");

    locationStatus.textContent =
      "Select your country or continue with default region";

  } finally {

    clearTimeout(timeout);

  }

}


/* =========================================
   INITIALIZE
========================================= */

detectCountry();

</script>

</body>
</html>
