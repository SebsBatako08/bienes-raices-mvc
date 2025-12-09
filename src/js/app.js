document.addEventListener("DOMContentLoaded", function () {
  eventListeners();
  darkMode();
});

function darkMode() {
  const preferDarkMode = window.matchMedia("(prefers-color-scheme: dark)");
/*   console.log(preferDarkMode.matches); */

  /* En esta linea la pagina se vuelve claro/oscuro depende de las preferencias del sistema */
  if (preferDarkMode.matches) {
    document.body.classList.add("dark-mode");
  } else {
    document.body.classList.remove("dark-mode");
  }

  /* En este addEventListener, el cambio es automatico sin tener que recargar la pagina */
  preferDarkMode.addEventListener("change", function() {
    if (preferDarkMode.matches) {
      document.body.classList.add("dark-mode");
    } else {
      document.body.classList.remove("dark-mode");
    }
  })

  const botonDarkMode = document.querySelector(".dark-mode-boton");

  botonDarkMode.addEventListener("click", function () {
    document.body.classList.toggle("dark-mode");
  });
}

function eventListeners() {

  const mobileMenu = document.querySelector(".mobile-menu");
  mobileMenu.addEventListener("click", navegacionResponsive);

  //Muestra campos condicionales
  const metodoContacto = document.querySelectorAll('input[name="contacto[contacto]"]');
  metodoContacto.forEach(input => input.addEventListener("click", mostrarMetodosContacto));
}

function navegacionResponsive() {
  const navegacion = document.querySelector(".navegacion");

  navegacion.classList.toggle(
    "mostrar"
  ); /* Equivalente a la sentencia if de abajo */
  /* if (navegacion.classList.contains("mostrar")) {
    navegacion.classList.remove("mostrar");
  } else {
    navegacion.classList.add("mostrar");
  } */
}

function mostrarMetodosContacto(e) {
  const contactoDiv = document.querySelector("#contacto");

  if (e.target.value === "telefono") {
    contactoDiv.innerHTML = `
      <label for="telefono">Número de Teléfono: </label>
      <input type="tel" placeholder="Tu Teléfono" id="telefono" name="contacto[telefono]" required>

      <p>Elija la fecha y hora para la llamada</p>

      <label for="fecha">Fecha</label>
      <input type="date" id="fecha" name="contacto[fecha]" required>
      
      <label for="fecha">Hora</label>
      <input type="time" id="hora" min="09:00" max="20:00" name="contacto[hora]" required>
    `;
  } else {
    contactoDiv.innerHTML = `
    <label for="email">E-mail: </label>
    <input type="email" placeholder="Tu Correo Electronico" id="email"  name="contacto[email]" required>
    `;

  }
}