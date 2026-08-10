let dataPresensi = [];

function setStatus(idSiswa,status,button = null)
{
    const index =
    dataPresensi.findIndex(
        item => item.id_siswa == idSiswa
    );

    if(index !== -1){

        dataPresensi[index].status =
        status;

    }else{

        dataPresensi.push({
            id_siswa:idSiswa,
            status:status
        });

    }

    document
    .querySelectorAll(
        `[data-siswa="${idSiswa}"] button`
    )
    .forEach(btn =>
        btn.classList.remove('aktif')
    );

    if(button){
        button.classList.add('aktif');
    }

    console.log(dataPresensi);
}

window.setStatus = setStatus;

async function simpanPresensi()
{

    if(dataPresensi.length === 0){

        alert(
            'Belum ada presensi dipilih'
        );

        return;
    }

    let response =
    await fetch(
        '/guru/presensi/simpan',
        {
            method:'POST',

            headers:{
                'Content-Type':
                'application/json',

                'X-CSRF-TOKEN':
                document
                .querySelector(
                    'meta[name="csrf-token"]'
                )
                .content
            },

            body:JSON.stringify({
                presensi:dataPresensi
            })
        }
    );

    let result =
    await response.json();

    if(result.success){

        alert('Presensi berhasil disimpan');

        location.reload();
    }
}

window.simpanPresensi = simpanPresensi;