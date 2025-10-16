$(document).ready(function() {
      var refreshId =  setInterval( function(){
    $('#feedback-bg-info').load('index.php');//actualizas el div
   }, 600000 );
});
