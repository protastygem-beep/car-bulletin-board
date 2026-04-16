<?php

namespace app\domain\entities;

class Car
{
    public ?int $id = null;
    public string $title;
    public string $description;
    public float $price;
    public ?string $photoUrl;
    public string $contacts;
    public ?string $createdAt = null;
    public ?CarOption $options = null;

    public function __construct(string $title, string $description, float $price, string $contacts, ?string $photoUrl = null)
    {
        $this->title = $title;
        $this->description = $description;
        $this->price = $price;
        $this->contacts = $contacts;
        $this->photoUrl = $photoUrl;
    }
}
