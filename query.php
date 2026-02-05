<?php
$conn = mysqli_connect("localhost", "root", "", "gamezone");
$nom = $_POST['equip'];

$res_id = mysqli_query($conn, "SELECT id FROM equips WHERE nom = '$nom'");
$equip_data = mysqli_fetch_assoc($res_id);

if ($equip_data) {
    $id_buscat = $equip_data['id'];
    $sql = "SELECT p.*, el.nom AS nom_local, ev.nom AS nom_visitant 
            FROM partides p
            JOIN equips el ON p.id_equip_local = el.id
            JOIN equips ev ON p.id_equip_visitant = ev.id
            WHERE p.id_equip_local = $id_buscat OR p.id_equip_visitant = $id_buscat";
    
    $partides = mysqli_query($conn, $sql);

    if (mysqli_num_rows($partides) > 0) {
        echo "<table border='1'><tr><th>Data</th><th>Joc</th><th>Equipo rival</th><th>Puntos propios</th><th>Puntos rival</th><th>Resultado</th></tr>";
        $total = $v = $d = $e = 0;

        while ($p = mysqli_fetch_assoc($partides)) {
            $total++;
            $soc_local = ($p['id_equip_local'] == $id_buscat);
            $rival = $soc_local ? $p['nom_visitant'] : $p['nom_local'];
            $p_propis = $soc_local ? $p['punts_local'] : $p['punts_visitant'];
            $p_rival = $soc_local ? $p['punts_visitant'] : $p['punts_local'];

            if ($p_propis > $p_rival) { $res = "Victòria"; $v++; }
            elseif ($p_propis < $p_rival) { $res = "Derrota"; $d++; }
            else { $res = "Empat"; $e++; }

            echo "<tr><td>{$p['data']}</td><td>{$p['joc']}</td><td>$rival</td><td>$p_propis</td><td>$p_rival</td><td>$res</td></tr>";
        }
        echo "</table>";
        echo "Partides: $total | Victòries: $v | Derrotes: $d | Empats: $e";
    } else {
        echo "No s'han trobat partides per a l'equip indicat.";
    }
} else {
    echo "L'equip no existeix.";
}
?> 
