const modalLaporan = document.getElementById('modalEditLaporan');

if (!modalLaporan) {
    console.log('Bukan halaman riwayat laporan');
} else {
    let editId = null;

    function editLaporan(id){
        fetch(`/guru/laporan/${id}`)
            .then(response => response.json())
            .then(async data => {
                document.getElementById('editTanggal').value = data.tanggal;
                document.getElementById('editElemen').value = data.id_elemen;

                let response = await fetch(`/guru/sub-elemen/${data.id_elemen}`);
                let subElemenData = await response.json();
                let subElemenSelect = document.getElementById('editSubElemen');

                subElemenSelect.innerHTML = '<option value="">Pilih Sub Elemen</option>';
                subElemenData.forEach(item => {
                    subElemenSelect.innerHTML += `
                        <option value="${item.id_sub_elemen}">
                            ${item.nama_sub_elemen}
                        </option>
                    `;
                });
                subElemenSelect.value = data.id_sub_elemen;

                document.getElementById('editMood').value = data.mood;
                document.getElementById('editAktivitas').value = data.aktivitas;
                document.getElementById('editCatatan').value = data.catatan;

                editId = data.id_perkembangan_siswa;
                document.getElementById('modalEditLaporan').style.display = 'flex';
            });
    }

    async function updateLaporan() {
        try{
            let response = await fetch(`/guru/laporan/${editId}`, {method: 'PUT', headers:{'Content-Type': 'application/json', 'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
            body: JSON.stringify({
                tanggal:document.getElementById('editTanggal').value,
                id_elemen:document.getElementById('editElemen').value,
                id_sub_elemen:document.getElementById('editSubElemen').value,
                mood:document.getElementById('editMood').value,
                aktivitas:document.getElementById('editAktivitas').value,
                catatan:document.getElementById('editCatatan').value
            })
            });

            let result = await response.json();
            if(result.success){
                alert('Laporan berhasil diupdate');
                location.reload();
            }
        }catch(error){
            console.log(error);
        }
    }

    const btnSimpanModal =
    document.getElementById(
        'btnSimpanModal'
    );

    if(btnSimpanModal){

        btnSimpanModal.addEventListener(
            'click',
            updateLaporan
        );

    }

    // const modal = document.getElementById('modalEdit');

    document
    .getElementById('btnBatalModal')
    .addEventListener(
        'click',
        function(){

            modalLaporan.style.display =
            'none';

        }
    );

    async function hapusLaporan(id) {
        const konfirmasi = confirm('Yakin ingin menghapus laporan ini?');
            
        if(!konfirmasi){
            return;
        }

        try{
            let response = await fetch(`/guru/laporan/${id}`, {method:'DELETE', headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]') .content}});

            let result = await response.json();

            if(result.success){
                alert('Laporan berhasil dihapus');
                location.reload();
            }
        }catch(error){
            console.log(error);
        }
    }

    document.getElementById('editElemen')
    .addEventListener('change', async function(){

        let response = await fetch(
            `/guru/sub-elemen/${this.value}`
        );

        let data = await response.json();

        let select =
        document.getElementById('editSubElemen');

        select.innerHTML =
        '<option value="">Pilih Sub Elemen</option>';

        data.forEach(item => {

            select.innerHTML += `
                <option value="${item.id_sub_elemen}">
                    ${item.nama_sub_elemen}
                </option>
            `;

        });

    });

    window.editLaporan = editLaporan;
    window.hapusLaporan = hapusLaporan;
}