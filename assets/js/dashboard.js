function redireccionar(url) {
  window.location.href = url;
}

// Obtén el contenedor de mesas por su ID
const mesasContainer = document.getElementById('mesas-container');

// Agrega un event listener al contenedor de mesas
mesasContainer.addEventListener('click', function(event) {
  // Verifica si el elemento clicado es una mesa (puedes utilizar una clase CSS para identificar las mesas)
  if (event.target.classList.contains('mesa')) {
    // Obtén el ID de la mesa
    const idMesa = event.target.dataset.idmesa;
    // Obtén el ID del tpv/carnet
    const idTpvcarnet = event.target.dataset.idtpvcarnet;

    // Obtén el alias del usuario del atributo data en el elemento con clase "user-alias"
    const userAlias = document.querySelector('.user-alias').innerText;

    // Realiza la redirección a vender.php
    window.location.href = 'vender.php';

    // Realiza una petición AJAX para enviar los valores a insertar.php en segundo plano
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'insertar.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
      if (xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
        // La petición AJAX se ha completado correctamente
        console.log('Valores enviados correctamente a insertar.php');
      }
    };
    xhr.send('idmesa=' + encodeURIComponent(idMesa) + '&idtpvcarnet=' + encodeURIComponent(idTpvcarnet) + '&alias=' + encodeURIComponent(userAlias));
  }
});
