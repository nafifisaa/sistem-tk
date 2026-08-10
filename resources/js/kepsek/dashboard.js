import Chart from 'chart.js/auto';

const chartKehadiran = document.getElementById(
    'chartKehadiran'
);

const chartPerforma = document.getElementById('chartPerforma');

const data = window.dashboardData;

new Chart(chartKehadiran,{type:'bar',data:{labels: data.hari, datasets:[{
    label: 'Hadir',
    data: data.hadir,
    backgroundColor:'#22c55e',
    borderRadius:6},
    {
    label:'Izin',
    data: data.izin,
    backgroundColor:'#f59e0b',
    borderRadius:6},
    {
    label:'Sakit',
    data: data.sakit,
    backgroundColor:'#ef4444',
    borderRadius:6}]},

    options:{
        responsive:true,
        maintainAspectRatio:false,
        plugins:{legend:{position:'top'}},
        scales:{
            x:{
                stacked:true,
                grid:{display:false}},
            y:{
                stacked:true,
                beginAtZero:true,
                ticks:{stepSize:5}}
        }
    }
});

if (chartPerforma) {

    new Chart(chartPerforma, {
        type: 'bar',  data: {labels: data.performa.map(item => item.kelas), datasets: [
            {
                label: 'Laporan',
                data: data.performa.map(item => item.laporan),
                backgroundColor: '#4f46e5',
                borderRadius: 6
            },
            {
                label: 'Kegiatan',
                data: data.performa.map(item => item.kegiatan),
                backgroundColor: '#10b981',
                borderRadius: 6
            }
        ]},

        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {legend: {display: false}},
            scales: {y: {beginAtZero: true}}
        }
    });
}