<?php

class Employe
{
    public string $id;
    public string $name;
    public int $value;
    private string $sample;

    public function setSample(string $sample): void
    {
        $this->sample = $sample;
    }

    // function __clone

    public function __clone()
    {
        unset($this->sample);
    }

    // magic function toString
    // akan dipanggil saat object istance dijadikan string
    public function __toString(): string
    {
        return "Employe id: $this->id, name: $this->name, value: $this->value" . PHP_EOL;
    }

    // akan dipanggil saat object istance dijadikan fuction
    public function __invoke(...$arguments): void
    {
        $join = join(",", $arguments);
        echo "Invoke Function with $join";
    }

    // function debuginfo
    public function __debugInfo(): array
    {
        return [
            "id" => $this->id,
            'name' => $this->name,
            'value' => $this->value,
            'sample' => $this->sample,
            'author' => "Dony Yuli Handoko",
            'version' => '1.0.0'
        ];
    }
}
