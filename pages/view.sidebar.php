<div class="col" data-aos="fade-up" data-aos-delay="100">
    <div class="card card-info card-outline">
        <div class="card-header"><h5 class="card-title">EPIDEMIE</h5></div>
        <div class="card-body">
            <dl>
                <dt>Etat</dt><dd class="badge badge-info"><?= $demande->etat ?></dd>
            </dl>
            <?php 
            if($demande->etat=='Refusé'):?>
            <dl>
                <dt>Raison</dt><dd><?= $demande->raison_refus ?></dd>
            </dl>
            <?php endif ?>
            <?php if($demande->etat=='Accepté'):
                ?>
                <a target="_blank" href="parts/note.php?id=<?= $demande->id ?>" class="btn btn-info btn-block">Note d'accreditation</a>
                <?php
            endif?>
            
        </div>
    </div>
    <div class="card card-warning card-outline">
        <div class="card-header"><h5 class="card-title">EPIDEMIE</h5></div>
        <div class="card-body">
            <dl>
                <dt>Nom</dt><dd><?= $demande->epidemie_lib ?></dd>
            </dl>
            <dl>
                <dt>Resurgence</dt><dd><?= $demande->instance_lib ?></dd>
            </dl>
        </div>
    </div>
    <div class="card card-warning card-outline">
        <div class="card-header"><h5 class="card-title">PARTENAIRE</h5></div>
        <div class="card-body">
            <dl>
                <dt>Dénomination</dt>
                <dd><?= $demande->org_nom ?></dd>
            </dl>
            <dl>
                <dt>Type d'acteur</dt>
                <dd><?= $demande->org_type ?></dd>
            </dl>  
        </div>
    </div>
    <div class="card card-warning card-outline">
        <div class="card-header"><h5 class="card-title">REPRESENTANT</h5></div>
        <div class="card-body">   
            <dl>
                <dt>Nom</dt>
                <dd><?= $demande->user_nom ?></dd>
            </dl>
            <dl>
                <dt>Email</dt>
                <dd><?= $demande->email ?></dd>
            </dl>
            <dl>
                <dt>Contact</dt>
                <dd><?= $demande->telephone ?></dd>
            </dl>
        </div>
    </div>
</div>