<?php 
$id=$_SESSION['form']['instance_id'];
$user_id=$_SESSION['form']['user_id'];


$instance=$cn->query("select * from v_instance where id=$id")->fetch();
$user=$cn->query("select * from v_user where id=$user_id")->fetch();
$step ??=1;

?>
<style>
    .card-header .card-title{text-transform: uppercase;}
</style>
<div class="row">
    <div class="col-md-8" data-aos="fade-up" data-aos-delay="200">
        <form action="engine/form/next" method="post">
            <input type="hidden" name="step" value="<?= $step ?>">
            <?php 
            require_once "form.step-$step.php";
            ?>
            <div class="row my-4">
                <div class="col-4"><a href="?step=<?= $step-1 ?>" id="prev" class="btn btn-link btn-lg text-warning <?= $step==1?'d-none':'' ?>"><span class="fa fa-angle-left"></span> Précédent</a></div>
                <div class="col-4 text-center">
                    <button type="submit" id="submit" class="btn btn-lg btn-success <?= $step==4?'d-none':'' ?>">Suivant</button>
                    <button type="submit" id="submit" class="btn btn-lg btn-success <?= $step!=4?'d-none':'' ?>">Envoyer</button>
                </div>
            </div>
        </form>
    </div>
    <?php require 'form.sidebar.php'?>
</div>
<script>
    document.querySelectorAll('.autre').forEach(e=>{
        e.addEventListener('click',()=>{
            const target=e.dataset.target
            document.getElementById(target).classList.toggle('d-none')
        })
    })
</script>