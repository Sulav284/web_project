<?php
$conn = new mysqli("localhost", "root", "", "stock_db");

$result = $conn->query("SELECT * FROM portfolio");

$stocks = [];


$rows = array_map(function($line) {
    return str_getcsv($line, ","); 
}, file('excel.csv'));

$header = array_shift($rows);


$header = array_map('trim', $header);

$csvData = [];
foreach ($rows as $row) {
    if (count($row) == count($header)) {
        $csvData[] = array_combine($header, $row);
    }
}


while ($db = $result->fetch_assoc()) {

    foreach ($csvData as $c) {

        if (strtoupper($c['Symbol']) == strtoupper($db['symbol'])) {

            $price = $c['Close Price']; 

            $stocks[] = [
                "id" => $db['id'],
                "symbol" => $db['symbol'],
                "company" => $c['Security Name'],
                "quantity" => $db['quantity'],
                "price" => $price
            ];
        }
    }
}

echo json_encode($stocks);
?>