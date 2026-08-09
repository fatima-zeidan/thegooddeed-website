// Country dial-code data (ISO2, name, dial code)
const COUNTRY_DIAL_CODES = [
  ["LB","Lebanon","+961"],["SY","Syria","+963"],["JO","Jordan","+962"],["IQ","Iraq","+964"],
  ["EG","Egypt","+20"],["SA","Saudi Arabia","+966"],["AE","United Arab Emirates","+971"],
  ["QA","Qatar","+974"],["KW","Kuwait","+965"],["BH","Bahrain","+973"],["OM","Oman","+968"],
  ["YE","Yemen","+967"],["PS","Palestine","+970"],["TR","Turkey","+90"],["CY","Cyprus","+357"],
  ["GR","Greece","+30"],["IL","Israel","+972"],["IR","Iran","+98"],
  ["US","United States","+1"],["CA","Canada","+1"],["GB","United Kingdom","+44"],
  ["FR","France","+33"],["DE","Germany","+49"],["IT","Italy","+39"],["ES","Spain","+34"],
  ["PT","Portugal","+351"],["NL","Netherlands","+31"],["BE","Belgium","+32"],["CH","Switzerland","+41"],
  ["AT","Austria","+43"],["SE","Sweden","+46"],["NO","Norway","+47"],["DK","Denmark","+45"],
  ["FI","Finland","+358"],["IE","Ireland","+353"],["PL","Poland","+48"],["RU","Russia","+7"],
  ["UA","Ukraine","+380"],["RO","Romania","+40"],["AU","Australia","+61"],["NZ","New Zealand","+64"],
  ["IN","India","+91"],["PK","Pakistan","+92"],["BD","Bangladesh","+880"],["CN","China","+86"],
  ["JP","Japan","+81"],["KR","South Korea","+82"],["PH","Philippines","+63"],["ID","Indonesia","+62"],
  ["MY","Malaysia","+60"],["SG","Singapore","+65"],["TH","Thailand","+66"],["VN","Vietnam","+84"],
  ["ZA","South Africa","+27"],["NG","Nigeria","+234"],["KE","Kenya","+254"],["MA","Morocco","+212"],
  ["DZ","Algeria","+213"],["TN","Tunisia","+216"],["LY","Libya","+218"],["SD","Sudan","+249"],
  ["ET","Ethiopia","+251"],["GH","Ghana","+233"],["BR","Brazil","+55"],["MX","Mexico","+52"],
  ["AR","Argentina","+54"],["CL","Chile","+56"],["CO","Colombia","+57"],["PE","Peru","+51"]
];

function countryFlagEmoji(iso2) {
  return String.fromCodePoint(...[...iso2.toUpperCase()].map(c => 127397 + c.charCodeAt(0)));
}

function initPhoneWidgets() {
  document.querySelectorAll('.phone-widget').forEach(function (widget) {
    const select = widget.querySelector('.phone-country');
    if (!select || select.dataset.initialized) return;
    select.dataset.initialized = "1";

    COUNTRY_DIAL_CODES.forEach(function ([iso2, name, dial]) {
      const opt = document.createElement('option');
      opt.value = dial;
      opt.textContent = countryFlagEmoji(iso2) + " " + name + " (" + dial + ")";
      if (iso2 === "LB") opt.selected = true;
      select.appendChild(opt);
    });

    const form = widget.closest('form');
    if (!form) return;
    form.addEventListener('submit', function () {
      const hidden = form.querySelector('input[name="txtPhone"]');
      const numberInput = widget.querySelector('.phone-number');
      if (hidden && numberInput) {
        const digits = numberInput.value.replace(/\D/g, '');
        hidden.value = select.value + " " + digits;
      }
    });
  });
}

document.addEventListener('DOMContentLoaded', initPhoneWidgets);
