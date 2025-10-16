// Registro del Service Worker
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
      navigator.serviceWorker.register('./sw.js')
        .then(registration => {
          console.log('Service Worker registrado con éxito:', registration.scope);
        })
        .catch(error => {
          console.log('Error al registrar el Service Worker:', error);
        });
    });
  }
  
  // Manejo del prompt de instalación
  let deferredPrompt;
  const installButton = document.getElementById('installButton');
  
  window.addEventListener('beforeinstallprompt', (e) => {
    // Prevenir que Chrome muestre automáticamente el prompt
    e.preventDefault();
    // Guardar el evento para usarlo más tarde
    deferredPrompt = e;
    // Hacer visible el botón de instalación
    installButton.style.display = 'block';
    
    console.log('Evento beforeinstallprompt activado');
  });
  
  installButton.addEventListener('click', () => {
    if (deferredPrompt) {
      // Mostrar el prompt
      deferredPrompt.prompt();
      
      // Esperar por la elección del usuario
      deferredPrompt.userChoice.then((choiceResult) => {
        if (choiceResult.outcome === 'accepted') {
          console.log('Usuario aceptó instalar la app');
        } else {
          console.log('Usuario rechazó instalar la app');
        }
        deferredPrompt = null;
        // Ocultar el botón después de que el usuario tome una decisión
        installButton.style.display = 'none';
      });
    } else {
      console.log('No se puede instalar: deferredPrompt no disponible');
      // Verificamos si está en iOS
      const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
      if (isIOS) {
        alert("Para instalar esta app en iOS: toca el icono 'Compartir' y luego 'Añadir a la pantalla de inicio'");
      }
    }
  });
  
  // Detectar si la app ya está instalada
  window.addEventListener('appinstalled', (evt) => {
    console.log('App instalada');
    // Ocultar el botón de instalación
    installButton.style.display = 'none';
  });
  
  // Verifica si ya está instalada verificando el modo de visualización
  if (window.matchMedia('(display-mode: standalone)').matches) {
    console.log('La aplicación ya está instalada');
    installButton.style.display = 'none';
  }