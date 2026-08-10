const reader = document.getElementById('reader');

if(!reader){
    console.log('Bukan halaman presensi');
}else{
    let lastScan = null;

    function onScanSuccess(decodedText){

        const idSiswa = parseInt(decodedText);

        if(lastScan === idSiswa){
            return;
        }

        lastScan = idSiswa;

        const tombolHadir = document.querySelector(
            `[data-siswa="${idSiswa}"] button:first-child`
        );

        if(!tombolHadir){
            return;
        }

        setStatus(
            idSiswa,
            'hadir',
            tombolHadir
        );

        const status = document.getElementById("scan-status");

        if(status){
            status.innerHTML = "✔ " + idSiswa + " berhasil discan";

            setTimeout(() => {
                status.innerHTML = "";
            },1000);
        }

        setTimeout(() => {
            lastScan = null;
        },1000);
    }

    // Cek jika elemen reader ada dan Html5Qrcode tersedia
    if(typeof Html5Qrcode !== 'undefined'){

        const html5QrCode = new Html5Qrcode("reader");

        Html5Qrcode
        .getCameras()
        .then(cameras => {

            console.log(cameras);

            if(cameras.length){

                html5QrCode.start(
                    cameras[0].id,
                    {
                        fps:10,
                        qrbox:{
                            width:200,
                            height:200
                        }
                    },
                    onScanSuccess
                )
                .then(() => {

                    console.log(
                        'Scanner berhasil dimulai'
                    );

                })
                .catch(error => {

                    console.error(
                        'START ERROR:',
                        error
                    );

                });

            }

        });

    }
    
}
