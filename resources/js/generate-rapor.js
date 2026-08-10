const modalFoto =
document.getElementById(
    'modalFoto'
);

const tabGaleri =
document.getElementById(
    'tabGaleri'
);

const tabUpload =
document.getElementById(
    'tabUpload'
);

const panelGaleri =
document.getElementById(
    'panelGaleri'
);

const panelUpload =
document.getElementById(
    'panelUpload'
);

let elemenDipilih = null;

let fotoGaleriDipilih = null;
let fileUploadDipilih = null;

let modeFoto = 'galeri';

if(modalFoto){

    document
    .querySelectorAll(
        '.btn-pilih-foto'
    )
    .forEach(button=>{

        button.addEventListener(
            'click',
            function(){
                elemenDipilih = this.dataset.elemen;

                resetModalFoto();

                modeFoto = 'galeri';
                panelGaleri.style.display = 'block';
                panelUpload.style.display = 'none';

                tabGaleri.classList.add('active');
                tabUpload.classList.remove('active');

                modalFoto.style.display = 'flex';
                loadGaleri();

            }
        );

    });

    document
    .getElementById(
        'btnTutupModal'
    )
    .addEventListener(
        'click',
        function(){

            resetModalFoto();
            modalFoto.style.display = 'none';

        }
    );

    tabGaleri.addEventListener(
        'click',
        function(){

            modeFoto = 'galeri';

            panelGaleri.style.display='block';
            panelUpload.style.display='none';

            tabGaleri.classList.add('active');

            tabUpload.classList.remove('active');

        }
    );

    tabUpload.addEventListener(
        'click',
        function(){

            modeFoto = 'upload';

            panelGaleri.style.display='none';
            panelUpload.style.display='block';

            tabUpload.classList.add('active');

            tabGaleri.classList.remove('active');
        }
    );

    document
    .getElementById(
        'btnUploadBaru'
    )
    .addEventListener(
        'click',
        function(){

            document
            .getElementById(
                'uploadFile'
            )
            .click();

        }
    );

    document
    .getElementById(
        'uploadFile'
    )
    .addEventListener(
        'change',
        function(){

            if(!this.files.length){
                return;
            }
            fileUploadDipilih = this.files[0];
            fotoGaleriDipilih = null;

            let reader = new FileReader();

            reader.onload = e => {

                document
                .getElementById(
                    'previewUpload'
                )
                .innerHTML =
                `
                    <img
                        src="${e.target.result}"
                    >
                `;

            };

            reader.readAsDataURL(
                this.files[0]
            );

        }
    );
}


async function loadGaleri(){

    let response = await fetch('/guru/galeri');

    let data = await response.json();

    let container =
    document.getElementById(
        'galeriContainer'
    );

    container.innerHTML = '';

    data.forEach(foto=>{

        container.innerHTML += `
        <div class="gallery-item" data-id="${foto.id_galeri}" data-judul="${foto.judul_kegiatan.toLowerCase()}" data-rombel="${foto.rombel ? foto.rombel.nama_rombel.toLowerCase() : 'semua kelas'}" data-foto="${foto.foto}">

            <div class="gallery-image-modal">
                <img
                    src="/galeri/foto/${encodeURIComponent(foto.foto)}"
                >
            </div>

            <div class="gallery-content">

                <h4>
                    ${foto.judul_kegiatan}
                </h4>

                <span class="badge">
                    ${
                        foto.rombel
                        ? foto.rombel.nama_rombel
                        : 'Semua Kelas'
                    }
                </span>

            </div>

        </div>
        `;

    });

    document
    .querySelectorAll('.gallery-item')
    .forEach(item=>{

        item.addEventListener(
            'click',
            function(){

                document
                .querySelectorAll('.gallery-item')
                .forEach(card=>{
                    card.classList.remove('selected');
                });

                this.classList.add('selected');

                fotoGaleriDipilih = this.dataset.foto;
                fileUploadDipilih = null;

            }
        );

    });

}

document
.getElementById('btnPilihFoto')
.addEventListener(
    'click',
    async function(){

        if(modeFoto === 'galeri'){
            
            if(!fotoGaleriDipilih){
                alert('Pilih foto terlebih dahulu');
                return;
            }

            document.getElementById(
                'preview-' + elemenDipilih
            ).innerHTML =
            `
                <img src="/galeri/foto/${encodeURIComponent(fotoGaleriDipilih)}">
            `;

            document.getElementById(
                'foto-' + elemenDipilih
            ).value = fotoGaleriDipilih;

            resetModalFoto();
            modalFoto.style.display = 'none';

        }
        else{

            if(!fileUploadDipilih){
                alert('Pilih foto terlebih dahulu');
                return;
            }

            let formData = new FormData();

            formData.append(
                'foto',
                fileUploadDipilih
            );

            let response = await fetch(
                '/guru/upload-foto',
                {
                    method:'POST',

                    headers:{
                        'X-CSRF-TOKEN':
                            document
                            .querySelector(
                                'meta[name="csrf-token"]'
                            ).content
                    },

                    body:formData
                }
            );

            let result = await response.json();

            if(!result.success){
                alert('Upload gagal');
                return;
            }

            document.getElementById(
                'preview-' + elemenDipilih
            ).innerHTML =
            `
                <img src="/galeri/foto/${encodeURIComponent(result.foto)}">
            `;

            document.getElementById(
                'foto-' + elemenDipilih
            ).value = result.foto;

            resetModalFoto();
            modalFoto.style.display = 'none';
        }

    }
);

document
.getElementById('btnBatalFoto')
.addEventListener(
    'click',
    function(){

        resetModalFoto();
        modalFoto.style.display = 'none';

    }
);

function filterGaleri(){

    let keyword =
        document
        .getElementById('searchFoto')
        .value
        .toLowerCase();

    let kelas =
        document
        .getElementById('filterKelas')
        .value;

    document
    .querySelectorAll('.gallery-item')
    .forEach(item=>{

        let judul =
            item.dataset.judul;

        let kelasItem =
            item.dataset.rombel;

        let cocokJudul =
            judul.includes(keyword) ||
            kelasItem.includes(keyword);

        let cocokKelas =
            kelas === '' ||
            kelasItem === kelas;

        item.style.display =
            cocokJudul && cocokKelas
            ? 'block'
            : 'none';

    });

}

document
.getElementById('searchFoto')
.addEventListener(
    'input',
    filterGaleri
);

document
.getElementById('filterKelas')
.addEventListener(
    'change',
    filterGaleri
);

function resetModalFoto(){

    modeFoto = 'galeri';

    fotoGaleriDipilih = null;
    fileUploadDipilih = null;

    document.getElementById('uploadFile').value = '';

    document.getElementById('previewUpload').innerHTML =
        'Belum ada foto dipilih';

    panelGaleri.style.display = 'block';
    panelUpload.style.display = 'none';

    tabGaleri.classList.add('active');
    tabUpload.classList.remove('active');

    document.querySelectorAll('.gallery-item')
        .forEach(card => card.classList.remove('selected'));
}


document.querySelectorAll(
    '.btn-generate-ai'
).forEach(button => {

    button.addEventListener(
        'click',
        async function(){

            let elemenId =
                this.dataset.elemen;

            let response =
                await fetch(
                    '/guru/generate-ai',
                    {
                        method : 'POST',

                        headers : {
                            'Content-Type':
                                'application/json',

                            'X-CSRF-TOKEN':
                                document
                                .querySelector(
                                    'meta[name="csrf-token"]'
                                )
                                .content
                        },

                        body : JSON.stringify({

                            id_siswa:
                                document
                                .getElementById(
                                    'id_siswa_generate'
                                )
                                .value,

                            id_elemen:
                                elemenId,

                            id_tahun_ajaran:
                                document
                                .getElementById(
                                    'id_tahun_ajaran_generate'
                                )
                                .value
                        })
                    }
                );

            let data = await response.json();

                console.log(data);

                if(data.error){
                    alert(data.error);
                    return;
                }

                document.getElementById(
                    'narasi-' + elemenId
                ).value = data.narasi;
                this.innerHTML = `
                    <i class="fa-solid fa-rotate-right"></i>
                    Regenerate
                `;
        }
    );

});