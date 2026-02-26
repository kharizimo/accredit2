<?php
$title="Epidemies";
$rows=$cn->query("select * from v_epidemie")->fetchAll();
?>
<div class="row"><div class="col"><div class="card card-warning card-outline card-body p-0"><table class="table table-striped">
    <thead><tr>
        <thead>Nom</th>
        <th>Nombre instances</th>
        <th>Nombre demandes</th>
        <th>Apports matériels</th>
        <th>Apports financiers</th>
        <th width="1%"></th>
    </tr></thead>
    <tbody><?php foreach($rows as $r): ?>
        <tr>
            <td>//Nom</td>
            <td>//Instances </td>
            <td>//Demandes</td>
            <td>//matériels</td>
            <td>//finances</td>
        </tr>
    <?php endforeach?></tbody>
</table></div></div></div>