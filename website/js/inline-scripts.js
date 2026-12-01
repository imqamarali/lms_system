// Extracted inline scripts for better performance
function changeCurrency(currencyId) {
  const form = document.createElement("form");
  form.method = "post";
  form.style.display = "none";

  const currencyInput = document.createElement("input");
  currencyInput.type = "hidden";
  currencyInput.name = "currency";
  currencyInput.value = currencyId;

  form.appendChild(currencyInput);
  document.body.appendChild(form);
  form.submit();
}
