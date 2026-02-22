<?php
// Engine
if($_a=='action'){
    // Stocker les données dans la session
    $f=[
        
    ];
    $_SESSION['form']=array_merge($_SESSION['form'],$f);

    $_SESSION['form']['rh_']=json_encode($_SESSION['form']['rh']);
    $_SESSION['form']['rm_']=json_encode($_SESSION['form']['rm']);
    // $_SESSION['form']['zone_couverture_']=json_encode($_SESSION['form']['zone_sante']??[]);

    // step-1
    extract($_SESSION['form']);
    $sql="insert into demande(
        user_id,
        instance_id,
        domaine_intervention,
        site_intervention,
        modalite,
        budget,
        date_debut,
        date_fin,
        date_debut_est,
        date_fin_est,
        engagement,
        pf_national,
        pf_provincial,
        pf_local,
        rh,
        rm,
        obs
    ) values(
        '$user_id',
        '$instance_id',
        '$domaine_intervention',
        '$site_intervention',
        '$modalite',
        '$budget',
        '$date_debut_est',
        '$date_fin_est',
        '$date_debut_est',
        '$date_fin_est',
        '$engagement',
        '$pf_national',
        '$pf_provincial',
        '$pf_local',
        '$rh_',
        '$rm_',
        '$obs'
    )";
    $cn->exec($sql); 
    unset($_SESSION['form']);
    
    header("location:form-success");
}
$engagement=[
    "Réunions COUSP","Réunion de coordination provinciale","cluster santé"
];
?>
<section id="step-4" >
    <div class="card card-success card-outline">
        <div class="card-header"><div class="card-title">Engagement et coordination</div></div>
        <div class="card-body">
            <?= checks($engagement,'engagement') ?>
            <input type="checkbox" class="autre" data-target="box1"> &nbsp; Autre
            <div class="form-group d-none" id="box1">
                <label for="">Préciser</label>
                <input type="text" class="form-control">
            </div>
            <hr>
            <label for="">Personne désignée pour le suivi des activités</label><br>
            <input type="checkbox" class="autre" data-target="n"> &nbsp; National <br>
            <div class="form-group d-none" id="n">
                <label for="">Point focal pour le suivi des activités au niveau National</label>
                <input type="text" name="pf_national" class="form-control">
            </div>
            <input type="checkbox" class="autre" data-target="p"> &nbsp; Provincial <br>
            <div class="form-group d-none" id="p">
                <label for="">Point focal pour le suivi des activités au niveau Provincial</label>
                <input type="text" name="pf_provincial" class="form-control">
            </div>
            <input type="checkbox" class="autre" data-target="l"> &nbsp; Local <br>
            <div class="form-group d-none" id="l">
                <label for="">Point focal pour le suivi des activités au niveau Local</label>
                <input type="text" name="pf_local" class="form-control">
            </div> 
            <br>
            <div class="form-group">
                <label for="">Observations / remarques</label>
                <textarea rows="10" name="obs" class="form-control"></textarea>
            </div>
        </div>
    </div>
</section>