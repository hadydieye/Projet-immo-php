document.addEventListener("DOMContentLoaded", () => {
    Highcharts.chart('graph-transactions', {
        chart: { type: 'column' },
        title: { text: 'Transactions mensuelles' },
        xAxis: {
            categories: dataTransactions.map(item => item.mois),
            crosshair: true
        },
        yAxis: {
            min: 0,
            title: { text: 'Nombre de transactions' }
        },
        series: [{
            name: 'Transactions',
            data: dataTransactions.map(item => parseInt(item.total))
        }]
    });

    Highcharts.chart('graph-villes', {
        chart: { type: 'bar' },
        title: { text: 'Propriétés par Ville' },
        xAxis: {
            categories: dataVilles.map(a => a.ville),
            title: { text: 'Ville' }
        },
        yAxis: {
            min: 0,
            title: { text: 'Nombre de propriétés' }
        },
        series: [{
            name: 'Propriétés',
            data: dataVilles.map(a => parseInt(a.total))
        }]
    });
});
