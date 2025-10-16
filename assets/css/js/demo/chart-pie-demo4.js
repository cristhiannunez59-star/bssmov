


CargarDatosGraficoBar();

CargarDatosGraficoPie();

 function CargarDatosGraficoBar() {
      $.ajax({
        url: 'modelo_grafico.php',
        type: 'POST'
    }).done(function(resp){
        var titulo = [];
        var cantidad = [];
        var colores = [];
      var data = JSON.parse(resp);
      for(var i =0; i< data.length; i++){
            titulo.push(data[i][1]);
            cantidad.push(data[i][2]);
            colores.push(colorRGB());
      }
    // Set new default font family and font color to mimic Bootstrap's default styling
// Set new default font family and font color to mimic Bootstrap's default styling
    Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
    Chart.defaults.global.defaultFontColor = '#858796';

    // Pie Chart Example
    var ctx = document.getElementById("myChartbar");
    var myChartpie = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: titulo,
        datasets: [{
          data: cantidad,
          backgroundColor: colores,
          hoverBackgroundColor: colores,
       
        }],
      },
      options: {
        scales: {
          y: {
              beginAtZero: true
            }
        }
      }  
    });
 })
}




 function CargarDatosGraficoPie() {
      $.ajax({
        url: 'modelo_grafico.php',
        type: 'POST'
    }).done(function(resp){
        var titulo = [];
        var cantidad = [];
        var colores = [];
      var data = JSON.parse(resp);
      for(var i =0; i< data.length; i++){
            titulo.push(data[i][1]);
            cantidad.push(data[i][2]);
            colores.push(colorRGB());
      }
    // Set new default font family and font color to mimic Bootstrap's default styling


    // Pie Chart Example
    var ctx = document.getElementById("myChartpie");
    var myChartpie = new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: titulo,
        datasets: [{
          data: cantidad,
          backgroundColor: colores,
          hoverBackgroundColor: colores,
       
        }],
      },
      options: {
        scales: {
          y: {
              beginAtZero: true
            }
        }
      }  
    });
 })
}
function generarNumero(numero){
	return (Math.random()*numero).toFixed(0);
    }

    function colorRGB(){
        var coolor = "("+generarNumero(255)+"," + generarNumero(255) + "," + generarNumero(255) +")";
        return "rgb" + coolor;
    }





