<?php
require_once __DIR__ . "/db.php";
class Portfolio {
    private $conn;
    public function __construct($conn) {
        $this->conn = $conn;
    }
    public function getHoldings($userId) {
        $userId=(int)$userId;
        $result=mysqli_query($this->conn,"SELECT p.*,s.name,s.price FROM portfolio p JOIN stocks s ON p.symbol=s.symbol WHERE p.user_id=$userId ORDER BY s.name");
        $rows=[];
        while($row=mysqli_fetch_assoc($result)) {
            $rows[]=$row;
        }
        return $rows;
    }
    public function getTransactions($userId) {
        $userId=(int)$userId;
        $result=mysqli_query($this->conn,"SELECT t.*,s.name FROM transactions t JOIN stocks s ON t.symbol=s.symbol WHERE t.user_id=$userId ORDER BY t.created_at DESC");
        $rows=[];
        while($row=mysqli_fetch_assoc($result)) {
            $rows[]=$row;
        }
        return $rows;
    }
    public function trade($userId,$symbol,$type,$quantity) {
        $userId=(int)$userId;
        $quantity=(int)$quantity;
        $symbol=mysqli_real_escape_string($this->conn,strtoupper($symbol));
        if ($quantity<1 || !in_array($type,['BUY','SELL'])) return 'Invalid trade details.';
        mysqli_begin_transaction($this->conn);
        $stockResult=mysqli_query($this->conn,"SELECT price FROM stocks WHERE symbol='$symbol' FOR UPDATE");
        $stock=mysqli_fetch_assoc($stockResult);
        $userResult=mysqli_query($this->conn,"SELECT cash FROM users WHERE id=$userId FOR UPDATE");
        $user=mysqli_fetch_assoc($userResult);
        if (!$stock || !$user) {
            mysqli_rollback($this->conn);
            return 'Stock or user was not found.';
        }
        $price=(float)$stock['price'];
        $total=$price*$quantity;
        $holdingResult=mysqli_query($this->conn,"SELECT * FROM portfolio WHERE user_id=$userId AND symbol='$symbol' FOR UPDATE");
        $holding=mysqli_fetch_assoc($holdingResult);
        if ($type==='BUY') {
            if ((float)$user['cash'] < $total) {
                mysqli_rollback($this->conn);
                return 'Not enough virtual cash.';
            }
            $newCash=(float)$user['cash']-$total;
            mysqli_query($this->conn,"UPDATE users SET cash=$newCash WHERE id=$userId");
            if ($holding) {
                $newQty=(int)$holding['quantity']+$quantity;
                $newAvg=(((int)$holding['quantity']*(float)$holding['avg_price'])+$total)/$newQty;
                mysqli_query($this->conn,"UPDATE portfolio SET quantity=$newQty,avg_price=$newAvg WHERE id=".(int)$holding['id']);
            }
            else mysqli_query($this->conn,"INSERT INTO portfolio(user_id,symbol,quantity,avg_price) VALUES($userId,'$symbol',$quantity,$price)");
        }
        else {
            if (!$holding || (int)$holding['quantity']<$quantity) {
                mysqli_rollback($this->conn);
                return 'You do not have enough shares to sell.';
            }
            $newCash=(float)$user['cash']+$total;
            mysqli_query($this->conn,"UPDATE users SET cash=$newCash WHERE id=$userId");
            $remaining=(int)$holding['quantity']-$quantity;
            if ($remaining===0) mysqli_query($this->conn,"DELETE FROM portfolio WHERE id=".(int)$holding['id']);
            else mysqli_query($this->conn,"UPDATE portfolio SET quantity=$remaining WHERE id=".(int)$holding['id']);
        }
        mysqli_query($this->conn,"INSERT INTO transactions(user_id,symbol,type,quantity,price,total) VALUES($userId,'$symbol','$type',$quantity,$price,$total)");
        mysqli_commit($this->conn);
        return '';
    }
}
?>
