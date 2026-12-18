(function () {
  var btn = document.getElementById("cuentaBtn");
  var menu = document.getElementById("menu");
  if (!btn || !menu) return; // visitante: no hay menú

  btn.addEventListener("click", function (e) {
    e.stopPropagation();
    var abierto = menu.classList.toggle("abierto");
    btn.setAttribute("aria-expanded", abierto);
  });

  document.addEventListener("click", function () {
    menu.classList.remove("abierto");
    btn.setAttribute("aria-expanded", "false");
  });
})();