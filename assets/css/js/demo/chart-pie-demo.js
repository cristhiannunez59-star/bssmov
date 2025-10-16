// Set new default font family and font color to mimic Bootstrap's default styling


CargarDatosGraficoBar();




function CargarDatosGraficoBar() {
  $.ajax({
      url: 'grafico.php',
      type: 'POST'
  }).done(function(resp){
      var titulo = [];
      var cantidad = [];
      var colores = [];
    var data = JSON.parse(resp);
    for(var i =0; i< data.length; i++){
          titulo.push(data[i][1]);
          cantidad.push(data[i][2]);
         
    }
 

Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
Chart.defaults.global.defaultFontColor = '#858796';

function number_format(number, decimals, dec_point, thousands_sep) {
  // *     example: number_format(1234.56, 2, ',', ' ');
  // *     return: '1 234,56'
  number = (number + '').replace(',', '').replace(' ', '');
  var n = !isFinite(+number) ? 0 : +number,
    prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
    sep = (typeof thousands_sep === 'undefined') ? '.' : thousands_sep,
    dec = (typeof dec_point === 'undefined') ? ',' : dec_point,
    s = '',
    toFixedFix = function(n, prec) {
      var k = Math.pow(10, prec);
      return '' + Math.round(n * k) / k;
    };
  // Fix for IE parseFloat(0.55).toFixed(0) = 0;
  s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
  if (s[0].length > 3) {
    s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
  }
  if ((s[1] || '').length < prec) {
    s[1] = s[1] || '';
    s[1] += new Array(prec - s[1].length + 1).join('0');
  }
  return s.join(dec);
}

// Bar Chart Example

var ctx = document.getElementById("myPieChart");
var myPieChart = new Chart(ctx, {
  type: 'doughnut',
  data: {
    labels: titulo,
    datasets: [{
     
      backgroundColor: ['#4e73df', '#1cc88a', '#6AF034', '#FA0707', '#36b9cc','#E8FA07'],
     
      data: cantidad,
      hoverOffset: 50
    }],
    
  },
  options: {
    maintainAspectRatio: false,
    layout: {
      padding: {
        left: 10,
        right: 25,
        top: 25,
        bottom: 0
      }
    },
    

    legend: {
      display: false,
      position: 'right',
        
      
    },

  }
});
})
}

