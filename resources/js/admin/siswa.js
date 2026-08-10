window.confirmDelete = function (id) {
    const deleteModal = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('deleteForm');

    deleteModal.style.display = 'flex';
    deleteForm.action = '/admin/siswa/' + id;
};

window.closeModal = function () {
    document.getElementById('deleteModal').style.display = 'none';
};

//js untuk checkbox
const checkAll = document.getElementById('checkAll');
const items = document.querySelectorAll('.checkItem');
const toolbar = document.getElementById('bulkToolbar');
const selected = document.getElementById('selectedCount');

function updateSelection(){

    const checked = document.querySelectorAll('.checkItem:checked');

    selected.innerHTML = `${checked.length} siswa dipilih`;

    if(checked.length > 0){
        toolbar.classList.add('show');
    }else{
        toolbar.classList.remove('show');
    }

}

checkAll.addEventListener('change',function(){
    items.forEach(item=>{
        item.checked=this.checked;
    });
    updateSelection();
});

items.forEach(item=>{
    item.addEventListener('change',updateSelection);
});


document.getElementById('btnDelete')
.addEventListener('click',function(){
    let ids=[];

    document.querySelectorAll('.checkItem:checked')
    .forEach(item=>{
        ids.push(item.value);
    });

    if(ids.length==0){
        alert('Pilih siswa dulu');
        return;
    }

    if(!confirm('Yakin ingin menghapus siswa?')){
        return;
    }

    fetch('/admin/siswa/bulk-delete',{
        method:'POST',
        headers:{
            'Content-Type':'application/json',
            'X-CSRF-TOKEN':document
                .querySelector('meta[name="csrf-token"]')
                .content
        },

        body:JSON.stringify({
            ids:ids
        })
    })
    .then(res => res.json())
    .then(res => {

        console.log(res);

        if(res.success){
            location.reload();
        }else{
            alert(res.message);
        }

    });
});


const btnMove = document.getElementById('btnMove');

btnMove.addEventListener('click', function(){

    const checked =
        document.querySelectorAll('.checkItem:checked');

    if(checked.length == 0){

        alert('Pilih siswa terlebih dahulu');

        return;

    }

    document.getElementById('moveModal').style.display='flex';

});

window.closeMoveModal=function(){

    document.getElementById('moveModal').style.display='none';

}

document.getElementById('moveForm')
.addEventListener('submit',function(e){

    e.preventDefault();

    let ids=[];
    document
        .querySelectorAll('.checkItem:checked')
        .forEach(item=>{

            ids.push(item.value);

        });

    fetch('/admin/siswa/bulk-move',{

        method:'POST',

        headers:{

            'Content-Type':'application/json',

            'X-CSRF-TOKEN':
            document
            .querySelector(
                'meta[name="csrf-token"]'
            ).content

        },

        body:JSON.stringify({

            ids:ids,

            id_rombel:
                document
                .getElementById('moveClass')
                .value

        })

    })

    .then(r=>r.json())

    .then(res=>{

        if(res.success){

            location.reload();

        }

    });

});