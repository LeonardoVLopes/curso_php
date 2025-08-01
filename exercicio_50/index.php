<?php

    $pessoa = [
        'matheus' => 18,
        'pedro' => 17,
        'leo' => 24,
        'gui' => 25
    ];

?>

<table border="1">
    <tr>
        <th>Nome</th>
        <th>idade</th>
    </tr>
    <?php foreach($pessoa as $nome => $idade): ?>
        <tr>
            <td><?= $nome; ?></td>
            <td><?= $idade; ?></td>
        </tr>
    <?php endforeach; ?>
</table>