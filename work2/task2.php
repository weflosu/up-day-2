<?php

class GameCharacter {
    const MAX_HP = 100;
    const MIN_DAMAGE = 5;
    const MAX_DAMAGE = 25;

    private $name;
    private $hp;
    private $level;
    private $log = [];

    public function __construct($name) {
        $this->name = $name;
        $this->hp = self::MAX_HP;
        $this->level = 1;
        $this->log[] = "Персонаж '{$this->name}' создан. HP: {$this->hp}, Уровень: {$this->level}";
    }

    public function takeDamage($dmg) {
        $this->hp = max(0, $this->hp - $dmg);
        $this->log[] = "Получен урон: {$dmg}. Текущее HP: {$this->hp}";
    }

    public function heal($amount) {
        $this->hp = min(self::MAX_HP, $this->hp + $amount);
        $this->log[] = "Восстановлено {$amount} HP. Текущее HP: {$this->hp}";
    }

    public function levelUp() {
        $this->level++;
        $this->log[] = "Уровень повышен до {$this->level}!";
    }

    public function __toString() {
        return "Герой {$this->name}: HP {$this->hp}/" . self::MAX_HP . ", уровень {$this->level}";
    }

    public function __call($name, $args) {
        // Проверка приставки
        if (str_starts_with($name, "attackWith")) {
            // Извлекаем название оружия (длина "attackWith" = 10 символов)
            $weapon = substr($name, 10);
            // Случайный противник
            $target = $args[0] ?? "неизвестный враг";
            // Случайный урон между мин и макс уроном
            $damage = rand(self::MIN_DAMAGE, self::MAX_DAMAGE);

            $this->log[] = "Атака оружием {$weapon}: урон {$damage} по цели '{$target}'";
            return "Атака оружием '{$weapon}' нанесла {$damage} урона цели '{$target}'.";
        }

        return "Такой способности нет.";
    }

    public function printLog() {
        echo "<br>" . "Журнал событий" . "<br>";
        foreach ($this->log as $index => $entry) {
            echo ($index + 1) . ". " . $entry . "<br>";
        }
        echo "<br>";
    }
}


$hero = new GameCharacter("Стив");

echo $hero->attackWithSword("Гоблин") . "<br>";
echo $hero->attackWithAxe("Поборник") . "<br>";
echo $hero->attackWithBow("Скелет") . "<br>";

// без префикса attackWith
echo $hero->castFireball("Дракон") . "<br>";

$hero->takeDamage(30);
$hero->heal(15);
$hero->levelUp();

echo "<br>" . $hero . "<br>";

$hero->printLog();
?>