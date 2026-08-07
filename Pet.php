<?php

class Pet
{
    public $name;
    public $hunger = 50;
    public $happiness = 50;
    public $energy = 50;
    public $isAlive = true;

    public function __construct($name)
    {
        $this->name = $name;
    }

    public function feed()
    {
        $this->hunger -= 10;

        if ($this->hunger < 0)
        {
            $this->hunger = 0;
        }

	$this->checkAlive();
    }

    public function play()
    {
        $this->happiness += 10;
        $this->energy -= 10;
        $this->hunger += 5;

        if ($this->happiness > 100)
            $this->happiness = 100;

        if ($this->energy < 0)
            $this->energy = 0;

        if ($this->hunger > 100)
            $this->hunger = 100;

	$this->checkAlive();
    }

    public function sleep()
    {
       $this->energy += 30;
       $this->hunger += 10;
       $this->happiness -= 5;

       if ($this->energy > 100) {
           $this->energy = 100;
       }

       if ($this->hunger > 100) {
           $this->hunger = 100;
       }

       if ($this->happiness < 0) {
           $this->happiness = 0;
       }

	   $this->checkAlive();
    }

    public function checkAlive()
    {
       if ($this->hunger >= 100 || $this->energy <= 0) {
           $this->isAlive = false;
       } 
       else 
       {
           $this->isAlive = true;
       }
    }
    
}
?>
