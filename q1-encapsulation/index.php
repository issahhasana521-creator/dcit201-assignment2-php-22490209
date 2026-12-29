public function setName(string $name): void
{
    $name = trim($name);

    if ($name === '') {
        throw new InvalidArgumentException("Name cannot be empty.");
    }

    $this->name = $name;
}

public function getName(): string
{
    return $this->name;
}