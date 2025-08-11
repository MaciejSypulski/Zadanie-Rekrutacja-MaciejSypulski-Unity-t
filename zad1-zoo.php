<?php

// Zadanie 1.
// Zaprojektuj system klas wirtualnego ZOO, który spełnia następujące wymagania:
// • Każde zwierze w ZOO ma swoje imię. Kiedy użyjemy obiektu zwierzęcia jako ciąg znaków,
// powinien on zwrócić gatunek oraz jego imię, np:
// $dog = new Dog(/* ... */);
// //...
// echo $dog;
// Powinno przykładowo wypisać:
// Pies Duke
// • Zwierzęta powinny móc być umieszczone w ZOO (dla uproszczenia zakładamy, że
// zwierzęta nie zjedzą się nawzajem i nie muszą przebywać w różnych boksach).
// • Zwierzęta dzielą się na mięsożerne, roślinożerne, wszystkożerne. Dlatego powinny one
// przyjmować różne typy posiłków. Zwierzęta mięsożerne powinny przyjmować posiłki
// mięsne, zwierzęta roślinożerne posiłki roślinne, a zwierzęta wszystkożerne powinny
// przyjmować oba typy posiłków.
// • Niektóre zwierzęta posiadają futro, które należy czesać by dobrze się prezentowały. Klasy
// zwierząt posiadających futro powinny zawierać metodę pozwalającą na ich czesanie.
// • System klas powinien obejmować następujące gatunki: tygrys, słoń, nosorożec, lis, irbis
// śnieżny, królik.
// Ocenie podlega sposób podejścia do wykonania zadania, przejrzystość oraz czytelność kodu,
// możliwość ewentualnej rozbudowy.


/**
 * Inteface zwiazany z jedzeniem
 */
interface Edibility {
    public function eat(Food $food): bool;
}

/**
 * Interface dla mięsożerców
 */
interface Carnivory extends Edibility {}

/**
 * Interface dla roślinożerców
 */
interface Herbivory extends Edibility {}

/**
 * Interface dla zwierząt posiadających futro
 */
interface Furry {
    public function brushMe() : string;
}


abstract class Food {}
class Meat extends Food {}
class Plant extends Food {} 



//Klasa abstrakcyjna dla wszystkich zwierząt implemntujaca jednocześnie metode magiczną __ToString
abstract class Animal implements Edibility {

    use NameOfGenreInPolish;

    protected string $name;
    
    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function __toString(): string
    {
        return self::getGenreInPolish(strtolower(get_class($this))) . ' ' . $this->name;
    }
}
/**
 *  pomocniczy trait do wyświetlenia nazwy gatunku (oprtej o nazwe klasy)
 *  w języku polskim
 * */
trait NameOfGenreInPolish {

    const ENG_TO_POL_GENRE = [
        'tiger' => 'Tygrys',
        'elephant' => 'Słoń',
        'rhinoceros' => 'Nosorożec',
        'fox' => 'Lis',
        'snowleopard' => 'Ibris Śnieżny',
        'rabbit' => 'Królik'
    ];
    
    public static function getGenreInPolish(string $genre): ?string {
        $genre = strtolower($genre);
        return self::ENG_TO_POL_GENRE[$genre] ?? null;
    }

    
}


// Klasy zwierząt


/**
 * Klasa Tygrys
 */
final class Tiger extends Animal implements Carnivory, Furry {

    public function eat(Food $food): bool {
        return $food instanceof Meat;
    }

    public function brushMe(): string {
       
        return "Czesanie tygrysa {$this->name}";
    }

}


/**
 * Klasa Słoń
 */
final class  Elephant extends Animal implements Herbivory {

    public function eat(Food $food): bool {
        // Elephants eat plants, not meat
        return $food instanceof Plant;
    }
    
}

/**
 * Nosorożec
 */
final class Rhinoceros extends Animal implements Herbivory {

    public function eat(Food $food): bool {
        // Rhinoceros eats plants, not meat
        return $food instanceof Plant;
    }

}

final class Fox extends Animal implements Furry {

    public function eat(Food $food): bool {
        return $food instanceof Food;
    }

    public function brushMe(): string {
        return "Czesanie lisa {$this->name}";
    }
}

final class SnowLeopard extends Animal implements Carnivory, Furry {

    public function eat(Food $food): bool {
        // Snow leopards are carnivores, so they eat meat
        return $food instanceof Meat;
    }

    public function brushMe(): string {
        // Implementation for brushing Snow Leopard
        return "Czesanie Ibrisa {$this->name}.";
    }
}

final class Rabbit extends Animal implements Herbivory, Furry{

    public function eat(Food $food): bool {
        // Rabbits eat plants, not meat
        return $food instanceof Plant;
    }

    public function brushMe(): string {
        return "Czesanie królika {$this->name}";
    }

}



// Klasa Zoo
class Zoo {
    private array $animals = [];

    public function listAllAnimals(): void {
        echo "Lista zwierząt w ZOO:\n";
        foreach ($this->animals as $animal) {
            echo $animal . "\n";
        }
    }


    public function addAnimal(Animal $animal): void {
        $this->animals[] = $animal;
    }

    

    public function feedAllAnimals(Food $food): void {
        echo "\nKarmienie zwierząt posiłkiem typu " . get_class($food) . ":\n";
        foreach ($this->animals as $animal) {
            echo $animal . ': '  . ( $animal->eat($food) ? "OK" : "ERR" ). "\n";
        }
    }

    public function brushAllAnimals(): void {
        echo "\nCzesanie zwierząt z futrem:\n";
        foreach ($this->animals as $animal) {
            if ($animal instanceof Furry) {
                echo $animal->brushMe() . "\n";
            }
        }
    }
}

$zoo = new Zoo();

$zoo->addAnimal(new Tiger('Stefan'));
$zoo->addAnimal(new Elephant('Bimbo'));
$zoo->addAnimal(new Rhinoceros('Gienek'));
$zoo->addAnimal(new Fox('Chytrusek'));
$zoo->addAnimal(new Rhinoceros('Maciek'));
$zoo->addAnimal(new Rabbit('Bugs'));
$zoo->addAnimal(new Elephant('Trąbalski'));
$zoo->addAnimal(new SnowLeopard('Czesio'));


$zoo->listAllAnimals();

// Przykład karmienia
$meat = new Meat();
$plant = new Plant();

$zoo->feedAllAnimals($meat);
$zoo->feedAllAnimals($plant);

// Przykład czesania
$zoo->brushAllAnimals();

