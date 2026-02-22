<?php 
if($_a=='new'){
    unset($_SESSION['form']);
    $_SESSION['form']['instance_id']=$id;
    $_SESSION['form']['user_id']=$_SESSION['user-id'];
    $l='form';
    
}
if($_a=='next'){
    switch($step):
        case 1:
            $_SESSION['form']['domaine_intervention']=$domaine_intervention;
            $_SESSION['form']['site_intervention']=$site_intervention;
            $_SESSION['form']['zone_couverture']??=[];
            break;
        case 2:
            $_SESSION['form']['rh']??=[];
            $_SESSION['form']['rm']??=[];
        case 3: 
            $_SESSION['form']['modalite']=$modalite;
            $_SESSION['form']['budget']=$budget;
            $_SESSION['form']['date_debut_est']=$date_debut_est;
            $_SESSION['form']['date_fin_est']=$date_fin_est;
            break;
        case 4:
            $_SESSION['form']['engagement']=$engagement;
            $_SESSION['form']['pf_national']=$pf_national;
            $_SESSION['form']['pf_provincial']=$pf_provincial;
            $_SESSION['form']['pf_local']=$pf_local;
            $_SESSION['form']['obs']=$obs;

            extract($_SESSION['form']);

            $sql="insert into demande(
                user_id,
                instance_id,
                domaine_intervention,
                site_intervention,
                zone_couverture,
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
            ) values($user_id,$instance_id,";
            $sql.="'".json_encode($domaine_intervention)."',";
            $sql.="'".json_encode($site_intervention)."',";
            $sql.="'".json_encode($zone_couverture)."',";
            $sql.="'".json_encode($modalite)."',";
            $sql.="'".$budget."',";
            $sql.="'".$date_debut_est."',";
            $sql.="'".$date_fin_est."',";
            $sql.="'".$date_debut_est."',";
            $sql.="'".$date_fin_est."',";
            $sql.="'".json_encode($engagement)."',";
            $sql.="'".$pf_national."',";
            $sql.="'".$pf_provincial."',";
            $sql.="'".$pf_local."',";
            $sql.="'".json_encode($rh)."',";
            $sql.="'".json_encode($rm)."',";
            $sql.="'".$obs."')";
            
            echo $sql;
            $cn->exec($sql); 
    endswitch;
    $step++;
    $l=($step<=4)?"form?step=$step":"form-success";
}
if($_a=='add-zone'){
    // Ajax

}
if($_a=='zone-sante'){
    // ajax
    $r=$cn->query("select * from zone_sante where province='$province'")->fetchAll();
    echo json_encode($r);
}
if($_a=='add-rh'){
    // ajax
    $_SESSION['form']['rh'][]=[
        'nom'=>$nom,
        'profil'=>$profil,
        'pays'=>$pays,
    ];
}
if($_a=='rm-rh'){
    // ajax
    array_splice($_SESSION['form']['rh'],$index,1);
}
if($_a=='load-rh'){
    $r='';
    if(count($_SESSION['form']['rh']??[])):
        $i=0;
        foreach($_SESSION['form']['rh'] as $item){
            $r.='<tr>';
            $r.="<td>{$item['nom']}</td>";
            $r.="<td>{$item['profil']}</td>";
            $r.="<td>{$item['pays']}</td>";
            $r.='<td><button onclick="rh_rm('.$i.')" class="btn btn-sm btn-outline-danger"><span class="fa fa-trash"></span></button></td>';
            $r.='</tr>';
            $i++;
        }
    else:
        $r.= '<tr><td colspan="4" style="text-align:center">Pas de données</td></tr>';
    endif;
    ob_start(); ?>
    <tr>
        <td><input id="rh_nom" type="text" class="form-control form-control-sm"></td>
        <td><input id="rh_profil" type="text" class="form-control form-control-sm"></td>
        <td><select name="" id="rh_pays" class="form-control form-control-sm">
            <?php foreach($_pays as $k=>$v): ?>
            <option value="<?= $v ?>"><?= $v ?></option>
            <?php endforeach ?>
        </select></td>
        <td><button type="button" onclick="add_rh()" class="btn btn-sm btn-outline-success"><span class="fa fa-plus"></span></button></td>
    </tr>
    <?php $r.=ob_get_clean();
    echo $r;
}
if($_a=='add-rm'){
    // ajax
    $_SESSION['form']['rm'][]=[
        'nature'=>$nature,
        'type'=>$type,
        'nombre'=>$nombre,
        'valeur'=>$valeur,
    ];
}
if($_a=='rm-rm'){
    // ajax
    array_splice($_SESSION['form']['rm'],$index,1);
}
if($_a=='load-rm'){
    $r='';
    if(count($_SESSION['form']['rm']??[])):
        $i=0;
        foreach($_SESSION['form']['rm'] as $item){
            $r.='<tr>';
            $r.="<td>{$item['nature']}</td>";
            $r.="<td>{$item['type']}</td>";
            $r.="<td>{$item['nombre']}</td>";
            $r.="<td>{$item['valeur']}</td>";
            $r.='<td><button onclick="rm_rm('.$i.')" class="btn btn-sm btn-outline-danger"><span class="fa fa-trash"></span></button></td>';
            $r.='</tr>';
            $i++;
        }
    else:
        $r.= '<tr><td colspan="5" style="text-align:center">Pas de données</td></tr>';
    endif;
    ob_start(); ?>
    <tr>
        <td><select name="" id="rm_nature" class="form-control form-control-sm">
            <option>Vehicule</option>
            <option>Moto</option>
            <option>EPI</option>
            <option>Intant médicament</option>
            <option>Intant vaccin</option>
        </select></td>
        <td><input id="rm_type" type="text" class="form-control form-control-sm"></td>
        <td><input id="rm_nombre" type="text" class="form-control form-control-sm"></td>
        <td><input id="rm_valeur" type="text" class="form-control form-control-sm"></td>
        <td><button type="button" onclick="add_rm()" class="btn btn-sm btn-outline-success"><span class="fa fa-plus"></span></button></td>
    </tr>
    <?php $r.=ob_get_clean();
    echo $r;
}