<?php
$domaine_intervention=[
    'Coordination',
    "Gestion et analyse des données intégrées",
    "Surveillance épidémiologique",
    "Surveillance animale",
    "Surveillance environnementale",
    "Prise en charge médicale et psychosociale",
    "Laboratoire",
    "Prise en charge nutritionnelle et soutien alimentaire",
    "PCI/WASH",
    "EDS",
    "Communication des risques et engagement communautaire (CREC)",
    "Vaccination",
    "Logistique / Transport / Chaîne d'approvisionneme",
    "Sécurité et protection",
    "Appui financier / mobilisation des ressources",
    "Formation / renforcement des capacités"
];
$zone_couverture=[
    "BULAPE","MWEKA","MUSHENGE","KAKENGE",
];
$site_intervention=[
    'Centres de santé',
    'Hôpitaux',
    'Communautés',
    "Points d'entrée",
];

?>
<div class="card card-success card-outline">
    <div class="card-header"><h4 class="card-title">
        Domaine(s) d'intervention dans la riposte
    </h4></div>
    <div class="card-body">
        <?= checks($domaine_intervention,'domaine_intervention') ?>
        <input type="checkbox" class="autre" id="ch1" data-target="box1"> &nbsp; Autre
        <div id="box1" class="form-group d-none">
            <label for="">Préciser</label>
            <input type="" class="form-control">
        </div>
    </div>
</div>
<div class="card card-success card-outline">
    <div class="card-header"><div class="card-title">Zone de couverture</div></div>
    <div class="card-body p-0"><table class="table table-striped table-sm">
        <thead><tr>
            <th>Province</th>
            <th>Zone</th>
            <th width="1%"></th>
        </tr></thead>
        <tbody>
            <tr>
                <td><select onchange="load_zone()" name="province" id="province" class="form-control form-control-sm"><?= array_reduce($_province,function($carry,$item){$carry.="<option value='$item'>$item</option>";return $carry;}) ?></select></td>
                <td width="45%"><select name="zone" id="zone" class="form-control form-control-sm"></select></td>
                <td width="1%"><button type="button" onclick="add_zone()" class="btn btn-sm btn-outline-success"><span class="fa fa-plus"></span></button></td>
            </tr>
            <?php if(isset($_SESSION['form']['zone_sante'])): foreach($_SESSION['form']['zone_sante'] as $zone): ?>
                <tr>
                    <td><?= $zone['province'] ?></td>
                    <td><?= $zone['zone'] ?></td>
                    <td><button onclick="zone_rm(<?= 0 ?>)" class="btn btn-sm btn-outline-danger"><span class="fa fa-trash"></span></button></td>
                </tr>
            <?php endforeach; endif ?>
        </tbody>
    </table></div>
    <div class="card-footer"><input type="checkbox" name="" id=""> Autres</div>
</div>
<div class="card card-success card-outline" >
    <div class="card-header"><h4 class="card-title">
        Sites d'intervention prioritaires
    </h4></div>
    <div class="card-body">
        <?= checks($site_intervention,'site_intervention') ?>
        <input type="checkbox" class="autre" data-target="box2"> &nbsp; Autre
        <div class="form-group d-none" id="box2">
            <label for="">Préciser</label>
            <input type="text" class="form-control">
        </div>
    </div>
</div>