<?php
if($_a=='submit'){
    $obs=str_replace("'","\'",$obs);
    $zones='[]';
    if($id){
        // update
        // $sql=""
    }
    else{
        // add
        $sql="insert into instance(epidemie_id,lib,obs,zones) values('$epidemie_id','$lib','$obs','$zones')";
    }
    $cn->exec($sql);
    $l='instance';
}
if($_a=="zone-sante"){
    // ajax
    $sql="select * from zone_sante where province='$province'";
    echo json_encode(array_map(function($item){
        return $item->zone;
    },$cn->query($sql)->fetchAll()));
}