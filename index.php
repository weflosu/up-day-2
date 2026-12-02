<?php
class Book {
    public $title;
    public $author;
    public $year;
    public $pages;

    public function __construct($title,$author,$year,$pages)
    {
        $this->title = $title;
        $this->author = $author;
        $this->pages = $pages;

        $this->setYear($year);
    }

    private function validateYear($y) {
        $currentYear = (int)date("Y");
        return ($y >= 1450 && $y <= $currentYear);
    }

    public function isThick()
    {
        return $this->pages > 500;
    }

    public function setYear($y)
    {
        if ($this->validateYear($y)) {
            $this->year = $y;
        } else {
            $this->year = 0;
        }
    }

    public function getYear()
    {
        return $this->year;
    }

    public function getInfo()
    {
        $yearStr = ($this->year === 0) ? "Год неизвестен" : $this->year . " г.";
        return "\"{$this->title}\", {$this->author}, {$yearStr}, {$this->pages} стр.";
    }
}


$book1 = new Book("Война и мир", "Л. Н. Толстой", 1869, 1225);
$book2 = new Book("Мастер и Маргарита", "М. А. Булгаков", 1967, 480);
$book3 = new Book("Неизвестная книга", "Автор X", 1200, 300);

$books = [$book1, $book2, $book3];

foreach ($books as $book) {
    echo $book->getInfo();
    if ($book->isThick()) {
        echo " — объёмное издание";
    }
    echo "<br>";
}