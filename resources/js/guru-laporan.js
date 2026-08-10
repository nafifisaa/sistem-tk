const selectSiswa = document.getElementById('id_siswa');

if(!selectSiswa){
    console.log('Bukan halaman laporan');
}else{

    const detailForm = document.getElementById('detail-form');
    const draftContainer = document.getElementById('draftContainer');
    const emptyState = document.getElementById('emptyState');

    const jumlahDraft = document.getElementById('jumlahDraft');

    const simpanSemua = document.getElementById('simpanSemua');

    const btnTambah = document.getElementById('tambahDraft');
    const btnBatal = document.getElementById('batalEdit');

    let draftLaporan = [];

    let editIndex = null;
    let editId = null;

    document.getElementById('tambahDraft').innerText = 'Tambahkan ke Daftar';

    if(selectSiswa && detailForm){

        selectSiswa.addEventListener('change', function(){

            detailForm.style.display =
                this.value
                ? 'block'
                : 'none';

        });
    }

    if(btnTambah){
        btnTambah.addEventListener(
            'click',
            tambahDraft
        );
    }

    function tambahDraft()
    {
        let siswaId = selectSiswa.value;

        let namaSiswa = selectSiswa.options[selectSiswa.selectedIndex].text;

        let elemen = document.getElementById('elemen').value;

        let namaElemen = document.getElementById('elemen').options[document.getElementById('elemen').selectedIndex].text;

        let sub_elemen = document.getElementById('subElemen').value;

        let mood = document.getElementById('mood').value;

        let aktivitas = document.getElementById('aktivitas').value;

        let catatan = document.getElementById('catatan').value;

        let tanggal = document.getElementById('tanggal').value;

        if(editId){
            updateLaporan();
            return;
        }

        if(!siswaId){
            alert('Pilih siswa terlebih dahulu');
            return;
        }

        if(editIndex !== null){

            draftLaporan[editIndex] = {
                id_siswa: siswaId,
                nama: namaSiswa,
                tanggal: tanggal,
                id_elemen: elemen,
                nama_elemen: namaElemen,
                id_sub_elemen: sub_elemen,
                mood: mood,
                aktivitas: aktivitas,
                catatan: catatan
            };

            editIndex = null;

        }else{

            draftLaporan.push({
                id_siswa: siswaId,
                nama: namaSiswa,
                tanggal: tanggal,
                id_elemen: elemen,
                nama_elemen: namaElemen,
                id_sub_elemen: sub_elemen,
                mood: mood,
                aktivitas: aktivitas,
                catatan: catatan
            });

        }

        //ini buat bersihin form
        selectSiswa.value = '';

        document.getElementById('elemen').value = '';

        document.getElementById('subElemen').value = '';

        document.getElementById('mood').value = 'Sangat Ceria';

        document.getElementById('aktivitas').value = '';

        document.getElementById('catatan').value = '';
        
        detailForm.style.display = 'none';

        localStorage.setItem(
            'draftLaporan',
            JSON.stringify(draftLaporan)
        );

        renderDraft();

    }


    function renderDraft()
    {
        // Return jika elemen tidak ada
        if(!emptyState || !draftContainer || !jumlahDraft || !simpanSemua) {
            return;
        }

        if(draftLaporan.length === 0){

            emptyState.style.display = 'flex';

            draftContainer.innerHTML = '';

            jumlahDraft.innerHTML = '0 siswa';

            simpanSemua.style.display = 'none';

            return;
        }

        if(draftLaporan.length > 0){

            emptyState.style.display = 'none';

        }

        jumlahDraft.innerHTML =
        draftLaporan.length + ' siswa';

        draftContainer.innerHTML = '';

        draftLaporan.forEach(
            (item,index)=>{

                draftContainer.innerHTML += `
                    <div class="draft-card">

                        <div class="header">

                            <div>
                                <h4>${item.nama}</h4>
                                <p>${item.mood}</p>
                                <p>${item.nama_elemen}</p>
                                <p>Aktivitas:${item.aktivitas}</p>
                            </div>

                            <div class="draft-actions">

                                <button
                                    class="btn-edit"
                                    onclick="editDraft(${index})"
                                >
                                    ✏️
                                </button>

                                <button
                                    class="btn-hapus"
                                    onclick="hapusDraft(${index})"
                                >
                                    🗑️
                                </button>

                            </div>

                        </div>

                    </div>
                `;

            }
        );

        simpanSemua.style.display = 'block';
    }

    async function editDraft(index)
    {
        let item = draftLaporan[index];

        selectSiswa.value = item.id_siswa;

        document.getElementById('elemen').value = item.id_elemen;

        let response = await fetch(
            `/guru/sub-elemen/${item.id_elemen}`
        );

        let data = await response.json();

        let subElemen =
        document.getElementById('subElemen');

        subElemen.innerHTML =
        '<option value="">Pilih Sub Elemen</option>';

        data.forEach(sub => {

            subElemen.innerHTML += `
                <option value="${sub.id_sub_elemen}">
                    ${sub.nama_sub_elemen}
                </option>
            `;

        });

        subElemen.value = item.id_sub_elemen;

        document.getElementById('mood').value =
        item.mood;

        document.getElementById('aktivitas').value =
        item.aktivitas;

        document.getElementById('catatan').value =
        item.catatan;

        detailForm.style.display = 'block';

        btnTambah.innerText = 'Update Draft';

        btnBatal.style.display = 'block';

        editIndex = index;
    }

    window.editDraft = editDraft;

    function hapusDraft(index)
    {
        draftLaporan.splice(index,1);

        localStorage.setItem(
            'draftLaporan',
            JSON.stringify(draftLaporan)
        );

        renderDraft();
    }

    window.hapusDraft = hapusDraft;

    // Load draft dari localStorage jika halaman laporan

    const draftTersimpan = localStorage.getItem('draftLaporan');

    if(draftTersimpan){

        draftLaporan = JSON.parse(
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
        console.log('sebelum fetch');
        if(draftLaporan.length === 0){

            alert('Belum ada laporan');

            return;
        }

        try{

            let response = await fetch(
                '/guru/laporan/store',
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
                        laporan:
                        draftLaporan
                    })
                }
            );

            console.log('sesudah fetch');
console.log(response);

            let result =
            await response.json();

            if(result.success){

                alert(
                    'Laporan berhasil disimpan'
                );

                draftLaporan = [];

                localStorage.removeItem(
                    'draftLaporan'
                );

                renderDraft();

            }

        }catch(error){

            console.log(error);

            console.error(error);

        }
    }

    

    document.getElementById('elemen')
    .addEventListener('change', async function() {

        let response = await fetch(
            `/guru/sub-elemen/${this.value}`
        );

        let data = await response.json();

        let select = document.getElementById('subElemen');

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
    
}


