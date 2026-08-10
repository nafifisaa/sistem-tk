const ctx =
document.getElementById(
    'chartKehadiran'
);

if(ctx){

    new Chart(ctx,{

        type:'bar',

        data:{

            labels:
            kehadiran.map(
                item => item.hari
            ),

            datasets:[{

                label:'Jumlah Hadir',

                data:
                kehadiran.map(
                    item => item.jumlah
                ),

                borderWidth:1

            }]

        },

        options:{

            responsive:true,

            plugins:{
                legend:{
                    display:false
                }
            },

            scales:{
                y:{
                    beginAtZero:true
                }
            }

        }

    });

}

const pie =
document.getElementById(
    'chartDistribusi'
);

if(pie){

    new Chart(pie,{

        type:'pie',

        data:{

            labels:
                distribusi.map(
                    item => item.nama_rombel
                ),

            datasets:[{

                data:
                    distribusi.map(
                        item => item.siswa_count
                    )

            }]

        },

        options:{

            responsive:true,

            plugins:{

                legend:{
                    position:'bottom'
                }

            }

        }

    });

}

const laporan =
document.getElementById(
    'chartLaporan'
);

if(laporan){

    new Chart(laporan,{

        type:'line',

        data:{

            labels:
                laporanBulanan.map(
                    item => item.tanggal
                ),

            datasets:[{

                label:'Jumlah Laporan',

                data:
                    laporanBulanan.map(
                        item => item.jumlah
                    ),

                fill:false,

                tension:0.3

            }]

        },

        options:{

            responsive:true,

            plugins:{
                legend:{
                    display:false
                }
            },

            scales:{
                y:{
                    beginAtZero:true
                }
            }

        }

    });

}

const guru =
document.getElementById(
    'chartGuru'
);

if(guru){

    new Chart(guru,{

        type:'bar',

        data:{

            labels:
                kinerjaGuru.map(
                    item => item.nama_lengkap
                ),

            datasets:[{

                label:'Jumlah Laporan',

                data:
                    kinerjaGuru.map(
                        item => item.perkembangan_count
                    )

            }]

        },

        options:{

            indexAxis:'y',

            responsive:true,

            plugins:{
                legend:{
                    display:false
                }
            },

            scales:{
                x:{
                    beginAtZero:true
                }
            }

        }

    });

}