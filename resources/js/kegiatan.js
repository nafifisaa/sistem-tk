const elemen =
document.getElementById('id_elemen');

if(!elemen){
    console.log('Bukan halaman kegiatan');
}else{

    const subElemen = document.getElementById('id_sub_elemen');

    const draftContainer = document.getElementById('draftContainer');

    const emptyState = document.getElementById('emptyState');

    const jumlahDraft = document.getElementById('jumlahDraft');

    const simpanSemua = document.getElementById('simpanSemua');

    const btnTambah = document.getElementById('tambahDraft');

    const btnBatal = document.getElementById('batalEdit');

    let draftKegiatan = [];

    let editId = null;
    let editIndex = null;

    document.getElementById('tambahDraft').innerText = 'Tambahkan ke Daftar';

    if(elemen){

        elemen.addEventListener(
            'change',
            async function(){

                subElemen.innerHTML =
                '<option value="">Pilih Sub Elemen</option>';

                if(!this.value){
                    return;
                }

                let response =
                await fetch(
                    `/guru/sub-elemen/${this.value}`
                );

                let data =
                await response.json();

                data.forEach(item => {

                    subElemen.innerHTML += `
                        <option value="${item.id_sub_elemen}">
                            ${item.nama_sub_elemen}
                        </option>
                    `;

                }); 

            }
        );

    }

    if(btnTambah){

        btnTambah.addEventListener(
            'click',
            tambahDraft
        );

    }

    function tambahDraft()
    {
        let tanggal =
        document.getElementById(
            'tanggal'
        ).value;

        let elemen =
        document.getElementById(
            'id_elemen'
        );

        let subElemen =
        document.getElementById(
            'id_sub_elemen'
        );

        let kegiatan =
        document.getElementById(
            'kegiatan'
        ).value;

        let catatan =
        document.getElementById(
            'catatan'
        ).value;

        if(editId){
            updateKegiatan();
            return;
        }

        if(
            !elemen.value ||
            !subElemen.value ||
            !kegiatan
        ){
            alert(
                'Lengkapi data terlebih dahulu'
            );

            return;
        }

        if(editIndex !== null){

            draftKegiatan[editIndex] = {

                tanggal: tanggal,

                id_elemen: elemen.value,

                nama_elemen:
                elemen.options[
                    elemen.selectedIndex
                ].text,

                id_sub_elemen:
                subElemen.value,

                nama_sub_elemen:
                subElemen.options[
                    subElemen.selectedIndex
                ].text,

                kegiatan: kegiatan,

                catatan: catatan

            };

            editIndex = null;

        }else{

            draftKegiatan.push({

                tanggal: tanggal,

                id_elemen: elemen.value,

                nama_elemen:
                elemen.options[
                    elemen.selectedIndex
                ].text,

                id_sub_elemen:
                subElemen.value,

                nama_sub_elemen:
                subElemen.options[
                    subElemen.selectedIndex
                ].text,

                kegiatan: kegiatan,

                catatan: catatan

            });

        }

        //ini buat biar sisa tulisan di form kosong lagi
        document.getElementById('id_elemen').value = '';

        document.getElementById('id_sub_elemen').innerHTML =
        '<option value="">Pilih Sub Elemen</option>';

        document.getElementById('kegiatan').value = '';

        document.getElementById('catatan').value = '';

        //biar drafnya ga hilang pas di refresh
        localStorage.setItem(
            'draftKegiatan',
            JSON.stringify(draftKegiatan)
        );

        resetForm();
        renderDraft();
    }

    function renderDraft()
    {
        if(
            draftKegiatan.length === 0
        ){

            emptyState.style.display =
            'flex';

            draftContainer.innerHTML =
            '';

            jumlahDraft.innerHTML =
            '0 kegiatan';

            simpanSemua.style.display =
            'none';

            return;
        }

        emptyState.style.display =
        'none';

        jumlahDraft.innerHTML =
        draftKegiatan.length +
        ' kegiatan';

        draftContainer.innerHTML =
        '';

        draftKegiatan.forEach(
            (item,index) =>
        {

            draftContainer.innerHTML += `

                <div class="draft-card">
                    <div class="header">

                            <div>
                                <h4>${item.nama_sub_elemen}</h4>
                                <p>${item.nama_elemen}</p>
                                <p>${item.kegiatan}</p>
                            </div>

                            <div class="draft-actions">

                                <button
                                    class="btn-edit"
                                    onclick="editDraft(${index})"
                                >
                                    ✏️
                                </button>

                                <button
                                    class="btn-hapus" onclick="hapusDraft(${index})"
                                >
                                    🗑️
                                </button>

                            </div>

                    </div>

                </div>

            `;

        });

        simpanSemua.style.display = 'block';
    }

    async function editDraft(index)
    {
        let item = draftKegiatan[index];

        document.getElementById('tanggal').value =
        item.tanggal;

        document.getElementById('id_elemen').value =
        item.id_elemen;

        let response =
        await fetch(
            `/guru/sub-elemen/${item.id_elemen}`
        );

        let data =
        await response.json();

        subElemen.innerHTML =
        '<option value="">Pilih Sub Elemen</option>';

        data.forEach(sub => {

            subElemen.innerHTML += `
                <option value="${sub.id_sub_elemen}">
                    ${sub.nama_sub_elemen}
                </option>
            `;

        });

        subElemen.value =
        item.id_sub_elemen;

        document.getElementById('kegiatan').value =
        item.kegiatan;

        document.getElementById('catatan').value =
        item.catatan;

        editIndex = index;

        btnTambah.innerText = 'Update Draft';

        btnBatal.style.display = 'block';
    }
    window.editDraft = editDraft;

    // async function updateKegiatan()
    // {
    //     try{

    //         let response =
    //         await fetch(
    //             `/guru/kegiatan/${editId}`,
    //             {
    //                 method:'PUT',

    //                 headers:{
    //                     'Content-Type':'application/json',

    //                     'X-CSRF-TOKEN':
    //                     document.querySelector(
    //                         'meta[name="csrf-token"]'
    //                     ).content
    //                 },

    //                 body: JSON.stringify({

    //                     tanggal:
    //                     document.getElementById('tanggal').value,

    //                     id_elemen:
    //                     document.getElementById('id_elemen').value,

    //                     id_sub_elemen:
    //                     document.getElementById('id_sub_elemen').value,

    //                     kegiatan:
    //                     document.getElementById('kegiatan').value,

    //                     catatan:
    //                     document.getElementById('catatan').value

    //                 })
    //             }
    //         );

    //         let result =
    //         await response.json();

    //         if(result.success){

    //             alert('Kegiatan berhasil diupdate');
    //             resetForm();
    //             location.reload();

    //         }

    //     }catch(error){

    //         console.log(error);

    //     }
    // }

    function hapusDraft(index)
    {
        draftKegiatan.splice(index,1);

        localStorage.setItem(
            'draftKegiatan',
            JSON.stringify(draftKegiatan)
        );

        renderDraft();
    }

    window.hapusDraft = hapusDraft;
    
    const draftTersimpan = localStorage.getItem('draftKegiatan');

    if(draftTersimpan){

        draftKegiatan =
        JSON.parse(
            draftTersimpan
        );

        renderDraft();
    }

    if(simpanSemua){

            simpanSemua.addEventListener(
                'click',
                simpanSemuaLaporan
            );

    }

    async function simpanSemuaLaporan()
    {
        if(draftKegiatan.length === 0){

            alert('Belum ada kegiatan');

            return;
        }

        try{

            let response =
            await fetch(
                '/guru/kegiatan/simpan',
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
                        .getAttribute('content')
                    },

                    body: JSON.stringify({
                        kegiatan:
                        draftKegiatan
                    })
                }
            );

            let result =
            await response.json();

            if(result.success){

                alert(
                    'Kegiatan berhasil disimpan'
                );

                draftKegiatan = [];

                localStorage.removeItem(
                    'draftKegiatan'
                );

                renderDraft();

                location.reload();

            }

        }catch(error){

            console.log(error);

            alert(error);

        }
    }

    // function editKegiatan(id)
    // {
    //     fetch(`/guru/kegiatan/${id}`)
    //         .then(response => response.json())
    //         .then(async data => {

    //             document.getElementById('tanggal').value =
    //             data.tanggal;

    //             document.getElementById('id_elemen').value =
    //             data.id_elemen;

    //             let response = await fetch(`/guru/sub-elemen/${data.id_elemen}`);

    //             let subElemenData = await response.json();

    //             let subElemenSelect = document.getElementById('id_sub_elemen');

    //             subElemenSelect.innerHTML = '<option value="">Pilih Sub Elemen</option>';

    //             subElemenData.forEach(item => {
    //                 subElemenSelect.innerHTML += `
    //                     <option value="${item.id_sub_elemen}">
    //                         ${item.nama_sub_elemen}
    //                     </option>
    //                 `;
    //             });

    //             subElemenSelect.value = data.id_sub_elemen;

    //             document.getElementById('kegiatan').value =
    //             data.kegiatan;

    //             document.getElementById('catatan').value =
    //             data.catatan;

    //             document.getElementById('tambahDraft').innerText =
    //             'Update Kegiatan';
    //             btnBatal.style.display = 'block';

    //             editId = data.id_kegiatan;

    //             window.scrollTo({
    //                 top:0,
    //                 behavior:'smooth'
    //             });

    //         });
    // }
    // window.editKegiatan = editKegiatan;
    

    function resetForm()
    {
        document.getElementById('tanggal').value =
        new Date().toISOString().split('T')[0];

        document.getElementById('id_elemen').value =
        '';

        document.getElementById('id_sub_elemen').innerHTML =
        '<option value="">Pilih Sub Elemen</option>';

        document.getElementById('kegiatan').value =
        '';

        document.getElementById('catatan').value =
        '';

        editId = null;
        editIndex = null;

        btnTambah.innerText = 'Tambahkan ke Daftar';

        btnBatal.style.display =
        'none';
    }

    if(btnBatal){

        btnBatal.addEventListener(
            'click',
            resetForm
        );

    }

    // async function hapusKegiatan(id)
    // {
    //     const konfirmasi =
    //     confirm(
    //         'Yakin ingin menghapus kegiatan ini?'
    //     );

    //     if(!konfirmasi){
    //         return;
    //     }

    //     try{

    //         let response =
    //         await fetch(
    //             `/guru/kegiatan/${id}`,
    //             {
    //                 method:'DELETE',

    //                 headers:{
    //                     'X-CSRF-TOKEN':
    //                     document.querySelector(
    //                         'meta[name="csrf-token"]'
    //                     ).content
    //                 }
    //             }
    //         );

    //         let result =
    //         await response.json();

    //         if(result.success){

    //             alert(
    //                 'Kegiatan berhasil dihapus'
    //             );

    //             location.reload();

    //         }

    //     }catch(error){

    //         console.log(error);

    //     }
    // }
    // window.hapusKegiatan = hapusKegiatan;
}

