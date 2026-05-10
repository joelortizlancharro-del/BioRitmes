<?php
class Biorritme {

    private $nom;
    private $naixement;

    public function __construct($naixement, $nom) {
        $this->naixement = $naixement;
        $this->nom = $nom;
    }

public function calculBiorritme() {

    if (!$this->naixement || !$this->nom) {
        return [
            "nom" => $this->nom ?? "desconegut",
            "Fisic" => 0,
            "Emotiu" => 0,
            "Intelectual" => 0
        ];
    }

    $dataActual = new DateTime();
    $dataNascut = new DateTime($this->naixement);

    $diesTotals = $dataNascut->diff($dataActual)->days;
$valorFisic = floor(sin(($diesTotals / 23) * 2 * pi()) * 100) / 100;
$valorEmotiu = floor(sin(($diesTotals / 28) * 2 * pi()) * 100) / 100;
$valorIntelectual = floor(sin(($diesTotals / 33) * 2 * pi()) * 100) / 100;

    return [
        "nom" => $this->nom,
        "Fisic" => $valorFisic,
        "Emotiu" => $valorEmotiu,
        "Intelectual" => $valorIntelectual
    ];
}

public function saveCalculBiorritmeToJson($values) {

    if (!$values) return;

    $file_name = "nomdelfitxer.json";

    if (file_exists($file_name)) {
        $data = json_decode(file_get_contents($file_name), true);
        if (!is_array($data)) $data = [];
    } else {
        $data = [];
    }

    $data[] = $values;

    file_put_contents($file_name, json_encode($data, JSON_PRETTY_PRINT));
}

    public function tableCalculBiorritmeJsonFile() {

        $file_name = "nomdelfitxer.json";
        $html_table = "";

        if (!file_exists($file_name)) {
            return "<p>No hi ha dades</p>";
        }

        $json_data = file_get_contents($file_name);
        $data = json_decode($json_data, true);

        if (!$data) {
            return "<p>No hi ha dades</p>";
        }

        $html_table .= "<table border='1'>";
        $html_table .= "<tr>
                            <th>Nom</th>
                            <th>Físic</th>
                            <th>Emotiu</th>
                            <th>Intel·lectual</th>
                        </tr>";

        foreach ($data as $row) {
            $html_table .= "<tr>
                                <td>{$row['nom']}</td>
                                <td>{$row['Fisic']}</td>
                                <td>{$row['Emotiu']}</td>
                                <td>{$row['Intelectual']}</td>
                            </tr>";
        }

        $html_table .= "</table>";

        return $html_table;
    }
}
?>