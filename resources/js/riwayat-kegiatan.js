const modalKegiatan = document.getElementById('modalEditKegiatan');

if (!modalKegiatan) {
    console.log('Bukan halaman riwayat kegiatan');
} else {
    let editId = null;

    function editKegiatan(id){
        fetch(`/guru/kegiatan/${id}`)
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

                    document.getElementById('editKegiatanInput').value = data.kegiatan;

                    document.getElementById('editCatatan').value = data.catatan;

                    editId = data.id_kegiatan;
                    document.getElementById('modalEditKegiatan').style.display = 'flex';

                });
    }

    async function updateKegiatan() {
        try{

            let response = await fetch(`/guru/kegiatan/${editId}`,{
                method:'PUT', headers:{
                    'Content-Type':'application/json', 'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content
                }, body: JSON.stringify({
                    tanggal:document.getElementById('editTanggal').value,
                    id_elemen:document.getElementById('editElemen').value,
                    id_sub_elemen:document.getElementById('editSubElemen').value,
                    kegiatan:document.getElementById('editKegiatanInput').value,
                    catatan:document.getElementById('editCatatan').value
                })
            });

            let result = await response.json();
            if(result.success){
                alert('Kegiatan berhasil diupdate');
                location.reload();
            }

        }catch(error){
        console.log(error);
        }
    }

    const btnSimpanModal = document.getElementById('btnSimpanModal');

    if(btnSimpanModal){
        btnSimpanModal.addEventListener('click', updateKegiatan);
    }

    // const modal = document.getElementById('modalEdit');

    document
    .getElementById('btnBatalModal')
    .addEventListener(
        'click',
        function(){

            modalKegiatan.style.display =
            'none';

        }
    );

    async function hapusKegiatan(id) {
        const konfirmasi = confirm('Yakin ingin menghapus kegiatan ini?');
            
        if(!konfirmasi){
            return;
        }

        try{
            let response = await fetch(`/guru/kegiatan/${id}`, {method:'DELETE', headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]') .content}});

            let result = await response.json();

            if(result.success){
                alert('Kegiatan berhasil dihapus');
                location.reload();
            }
        }catch(error){
            console.log(error);
        }
    }

    window.editKegiatan = editKegiatan;
    window.hapusKegiatan = hapusKegiatan;
}