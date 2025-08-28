<?php
class BankAccount {
    private $balance;
    public function __construct($initialBalance = 0) {
        if ($initialBalance >= 0) {
            $this->balance = $initialBalance;
        } else {
            $this->balance = 0;
        }
    }
    public function deposit($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
            return true;
        }
        return false;
    }
    public function withdraw($amount) {
        if ($amount > 0 && $amount <= $this->balance) {
            $this->balance -= $amount;
            return true;
        }
        return false;
    }
    public function getBalance() {
        return $this->balance;
    }
}
$account = new BankAccount(100);
$account->deposit(50);
$account->withdraw(20);
echo "Current balance: " . $account->getBalance();
$account->withdraw(200);

echo "<br>Final balance: " . $account->getBalance();
?>
