const search =
document.getElementById(
    'searchSiswa'
);

if(search){

    search.addEventListener(
        'input',
        function(){

            let keyword =
                this.value.toLowerCase();

            document
            .querySelectorAll(
                '.row-siswa'
            )
            .forEach(row=>{

                let nama =
                    row.dataset.nama;

                row.style.display =
                    nama.includes(keyword)
                    ? ''
                    : 'none';

            });

        }
    );

}