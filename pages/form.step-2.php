<?php
// Engine

if($_a=='rh-add'){
    // $_SESSION['rh'][]=$_GET;
    $f=[
        'nom'=>$rh_nom,
        'profil'=>$rh_profil,
        'pays'=>$rh_pays,
    ];
    if(!isset($_SESSION['form']['rh'])){$_SESSION['form']['rh']=[];}
    $_SESSION['form']['rh'][]=$f;

    header("location:form?step=2");
}
if($_a=='rm-add'){
    // $_SESSION['rm'][]=$_GET;
    $f=[
        'nature'=>$rm_nature,
        'type'=>$rm_type,
        'nombre'=>$rm_nombre,
        'valeur'=>$rm_valeur,
    ];
    if(!isset($_SESSION['form']['rm'])){$_SESSION['form']['rm']=[];}
    $_SESSION['form']['rm'][]=$f;
    header("location:form?step=2");
}
?>
<div class="card card-success card-outline">
    <div class="card-header"><div class="card-title">Ressources Humaine</div></div>
    <div class="card-body p-0"><table id="table-rh" class="table table-sm table-striped">
        <thead><tr>
            <th>Nom</th>
            <th>Profil</th>
            <th>Pays</th>
            <th width="1%"></th>
        </tr></thead>
        <tbody></tbody>
    </table></div>
</div>
<div class="card card-success card-outline">
    <div class="card-header"><div class="card-title">Ressources matérielle</div></div>
    <div class="card-body p-0"><table id="table-rm" class="table table-sm table-striped">
        <thead><tr>
            <th>Nature</th>
            <th>Type</th>
            <th>Nombre</th>
            <th>valeur(USD)</th>
            <th width="1%"></th>
        </tr></thead>
        <tbody></tbody>
    </table></div>
</div>
<script>
    function load_rh(){
        const response=fetch('engine/form/load-rh').
        then(e=>e.text()).then(r=>{
            document.querySelector('#table-rh tbody').innerHTML=r
        })
    }
    function load_rm(){
        const response=fetch('engine/form/load-rm').
        then(e=>e.text()).then(r=>{
            document.querySelector('#table-rm tbody').innerHTML=r
        })
    }
    function add_rh(){
        const nom=document.getElementById('rh_nom').value
        const profil=document.getElementById('rh_profil').value
        const pays=document.getElementById('rh_pays').value
        fetch(`engine/form/add-rh?nom=${nom}&profil=${profil}&pays=${pays}`)
        .then(e=>e.text()).then(()=>{load_rh()})
    }
    function add_rm(){
        const type=document.getElementById('rm_type').value
        const nature=document.getElementById('rm_nature').value
        const nombre=document.getElementById('rm_nombre').value
        const valeur=document.getElementById('rm_valeur').value
        fetch(`engine/form/add-rh?type=${type}&nature=${nature}&nombre=${nombre}&valeur=${valeur}`)
        .then(e=>e.text()).then(()=>{load_rh()})
    }
    
    load_rh()
    load_rm()
</script>