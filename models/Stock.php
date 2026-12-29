<?php
require_once __DIR__ . "/db.php";
class Stock {
    private $conn;
    public function __construct($conn) {
        $this->conn = $conn;
    }
    public function getAll() {
        $result = mysqli_query($this->conn, "SELECT * FROM stocks ORDER BY symbol");
        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }
    public function findBySymbol($symbol) {
        $symbol = mysqli_real_escape_string($this->conn, strtoupper(trim($symbol)));
        $result = mysqli_query($this->conn, "SELECT * FROM stocks WHERE symbol='$symbol'");
        return mysqli_fetch_assoc($result);
    }
    public function search($search, $sector, $maxPe, $minEps, $minHealth, $risk, $sort) {
        $search = mysqli_real_escape_string($this->conn, trim($search));
        $sector = mysqli_real_escape_string($this->conn, trim($sector));
        $where = " WHERE (name LIKE '%$search%' OR symbol LIKE '%$search%')";
        if ($sector !== '') $where .= " AND sector='$sector'";
        if ($maxPe !== '') $where .= " AND pe <= " . (float)$maxPe;
        if ($minEps !== '') $where .= " AND eps >= " . (float)$minEps;
        if ($minHealth !== '') $where .= " AND health >= " . (int)$minHealth;
        if ($risk === 'high') $where .= " AND (health < 45 OR pe > 40)";
        if ($risk === 'mod') $where .= " AND health >= 45 AND health < 70 AND pe <= 40";
        if ($risk === 'safe') $where .= " AND health >= 70 AND pe <= 40";
        $allowed = ['symbol'=>'symbol ASC','health'=>'health DESC','pe'=>'pe ASC','eps'=>'eps DESC','price'=>'price DESC'];
        $order = $allowed[$sort] ?? 'symbol ASC';
        $result = mysqli_query($this->conn, "SELECT * FROM stocks $where ORDER BY $order");
        $rows=[];
        while($row=mysqli_fetch_assoc($result)) {
            $rows[]=$row;
        }
        return $rows;
    }
    public function getHistory($symbol) {
        $symbol = mysqli_real_escape_string($this->conn, strtoupper(trim($symbol)));
        $result = mysqli_query($this->conn, "SELECT * FROM price_history WHERE symbol='$symbol' ORDER BY trade_date DESC");
        $rows=[];
        while($row=mysqli_fetch_assoc($result)) {
            $rows[]=$row;
        }
        return $rows;
    }
    public function getChartData($symbol, $days) {
        $symbol = mysqli_real_escape_string($this->conn, strtoupper(trim($symbol)));
        $days = (int)$days;
        $result = mysqli_query($this->conn, "SELECT trade_date, close_price, volume FROM price_history WHERE symbol='$symbol' ORDER BY trade_date DESC LIMIT $days");
        $labels=[];
        $prices=[];
        $volumes=[];
        while($row=mysqli_fetch_assoc($result)) {
            $labels[]=$row['trade_date'];
            $prices[]=(float)$row['close_price'];
            $volumes[]=(int)$row['volume'];
        }
        return ['labels'=>array_reverse($labels),'prices'=>array_reverse($prices),'volumes'=>array_reverse($volumes)];
    }
    public function getRiskReason($stock) {
        $reasons=[];
        if ((float)$stock['pe'] > 40) $reasons[]='P/E ratio is above 40';
        if ((int)$stock['health'] < 45) $reasons[]='Health score is below 45';
        if ((float)$stock['eps'] < 1) $reasons[]='EPS is very low relative to price';
        $change = (float)$stock['prev_close'] > 0 ? (((float)$stock['price']-(float)$stock['prev_close'])/(float)$stock['prev_close'])*100 : 0;
        if ($change >= 5 && (int)$stock['health'] < 70) $reasons[]='Price increased sharply without strong health score';
        return $reasons;
    }
}
?>
