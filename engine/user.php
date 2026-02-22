<?php
if($_a=='logout'){
    session_destroy();
    header('location:login');
}
if($_a=='login'){
    $sql="select * from user where email='$email' and pwd='$pwd'";
    $r=$cn->query($sql)->fetch();
    if($r){
        $_SESSION['user-id']=$r->id;
        $l='./';
    }else{$l='login?err=1';}
    
}
if($_a=='register'){
    if($pwd!=$confirm){$l='?err=1';}
    else{
        if($organisation_id==0){
            $sql="insert into organisation(nom,type_acteur,siege) values('$nom','$type_acteur','$siege')";
            $cn->exec($sql);
            $organisation_id=$cn->lastInsertId();
        }
        $sql="insert into user(titre,nom,prenom,email,pwd,telephone,organisation_id) values('$titre','$nom','$prenom','$email','$pwd','$telephone',$organisation_id)";
        $cn->exec($sql);
        $l='login';
    }
    header("location:$l");
}