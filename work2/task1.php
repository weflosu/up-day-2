<?php
class Fraction {
    private $numerator;
    private $denominator;

    const DEFAULT_DENOMINATOR = 1;

    public function __construct($numerator, $denominator) {
        $this->numerator = $numerator;
        if ($denominator == 0) {
            echo "Предупреждение: знаменатель не может быть 0. Установлено значение по умолчанию (" . self::DEFAULT_DENOMINATOR . ")." . "<br>";
            $this->denominator = self::DEFAULT_DENOMINATOR;
        } else {
            $this->denominator = $denominator;
        }
    }

    public function __toString() {
        return "{$this->numerator}/{$this->denominator}";
    }

    public function toDecimal() {
        return round($this->numerator / $this->denominator, 2);
    }

    public function __get($name) {
        switch ($name) {
            case 'decimal':
                return $this->toDecimal();
            case 'numerator':
                return $this->numerator;
            case 'denominator':
                return $this->denominator;
            default:
                return "нет такого свойства";
        }
    }
}

echo "Дробь 1 (3/4)" . "<br>";
$f1 = new Fraction(3,4);
echo "В виде строки (echo): " . $f1 . "<br>";
echo "Через магический геттер (decimal): " . $f1->decimal . "<br>";

echo "<br>" . "Дробь 2 (10/0)" . "<br>";
$f2 = new Fraction(10, 0);
echo "В виде строки (echo): " . $f2 . "<br>";
echo "Через магический геттер (decimal): " . $f2->decimal . "<br>";

echo "<br>" . "Проверка несуществующего свойства" . "<br>";
echo $f1->color . "<br>";