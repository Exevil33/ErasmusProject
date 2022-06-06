let list = document.getElementById("list");
let normal = document.getElementById("normal")
let table = document.getElementById("table")


let tableView = document.getElementById("tableView");
tableView.style.display="none";
const L = 36;
window.onload = ()=>{

    for(let i = 1; i<=L; i++){
        document.getElementById("cont"+i).style.display="none";
    }
    
    for(let i = 1 ; i<=L; i++){
    
        let staship = document.getElementById("a"+i);

        staship.addEventListener('click',()=>{
            list.style.display = "none";
            for (let k = 1; k<=L; k++){
                document.getElementById("div"+k).style.display="none";
            }
            document.getElementById("cont"+i).style.display = "block";
            table.style.display="none";
            normal.style.display="none";
        
        })
    }

    for(let i = 1 ; i<=L; i++){
        document.getElementById('back'+i).addEventListener('click', ()=>{
            location.reload(); 
        })
    }

    table.addEventListener('click', ()=>{
        list.style.display="none";
        for(let i = 1; i<=L;i++){
            document.getElementById('div'+i).style.display="none";
        }
        tableView.style.display="block";
    })

    normal.addEventListener('click', ()=>{
        location.reload(); 
    })

}



// OTHER VIEW



$(document).ready(function () {
    $('#example').DataTable();
});

$('#accordion').on('show.bs.collapse', function () {
    $('#accordion .in').collapse('hide');
 });
 $(".collapse.in").removeClass('collapse in');





