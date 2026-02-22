drop database if exists accred;
create database accred;
use accred;


create or replace table organisation(
    id serial primary key,
    nom varchar(100),
    type_acteur varchar(100),
    siege text
);
create or replace table zone_sante(
    id serial primary key,
    province varchar(100),
    zone varchar(100)
);
create or replace table user(
    id serial primary key,
    titre varchar(100),
    nom varchar(100),
    prenom varchar(100),
    email varchar(100),
    telephone varchar(100),
    pwd varchar(100),
    profile varchar(100),
    role varchar(100),
    statut enum('Actif','Inactif') default 'Actif',
    create_at datetime default current_timestamp,
    update_at datetime default current_timestamp on update current_timestamp,
    organisation_id int references organisation(id),
    reset_token text,
    reset_expire text
);

create or replace view v_user as 
select u.*,o.nom org_nom,o.type_acteur org_type,o.siege org_siege 
from user u join organisation o on o.id=u.organisation_id;

create or replace table epidemie(
    id serial primary key,
    lib varchar(100)
);
create or replace table instance(
    id serial primary key,
    lib varchar(100),
    create_at datetime default current_timestamp,
    update_at datetime default current_timestamp on update current_timestamp,
    obs text,
    param json default '{}',
    epidemie_id int references epidemie(id),
    etat enum('En cours','Terminé') default 'En cours' -- Terminé
);
create or replace view v_instance as 
select i.*,e.lib epidemie_lib from instance i join epidemie e on e.id=i.epidemie_id;

create or replace table signataire_accredit(
    id serial primary key,
    nom varchar(100),
    titre varchar(100)
);
create or replace table demande(
    id serial primary key,
    instance_id int references instance(id),
    user_id int references user(id),
    extension json default '{}',
    domaine_intervention json default '[]',
    zone_couverture json default '["KINSHASA","BULAPE","KANANGA"]',
    site_intervention json default '[]',
    modalite json,
    rh json default '[]',
    rm json default '[]',
    budget int,
    date_debut_est date,
    date_debut date,
    date_fin_est date,
    date_fin date,
    engagement  json default '[]',
    pf_national varchar(100) default '',
    pf_provincial varchar(100) default '',
    pf_local varchar(100) default '',
    signataire_id int references signataire_accredit(id),
    raison_refus text,
    obs text,
    etat enum('En cours','Accepté','Refusé') default 'En cours',
    create_at datetime default current_timestamp,
    update_at datetime default current_timestamp on update current_timestamp
);
CREATE or replace VIEW v_demande AS 
SELECT 
d.*,
CONCAT(u.titre,' ',u.nom,' ',prenom) user_nom,telephone,email,
e.lib epidemie_lib,i.lib instance_lib,
o.nom org_nom,o.type_acteur org_type,o.siege org_siege,
s.nom sign_nom, s.titre sign_titre
 FROM demande d
JOIN user u ON u.id=d.user_id
 JOIN instance i ON i.id=d.instance_id
 join epidemie e on e.id=i.epidemie_id
 join organisation o on o.id=u.organisation_id
 left join signataire_accredit s on d.signataire_id=s.id
;

