<?php


namespace App\Model;


class Project extends Model
{
    protected int $id;
    protected string $name;
    protected string $imagePath;
    protected string $projectLink;
    protected string $comment;


    protected function getFieldsList(): array
    {
        return [
            'name',
            'imagePath',
            'comment',
            'projectLink'
        ];
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getImagePath(): string
    {
        return $this->imagePath;
    }

    public function setImagePath(string $imagePath): void
    {
        $this->imagePath = $imagePath;
    }

    public function getComment(): string
    {
        return $this->comment;
    }

    public function setComment(string $comment): void
    {
        $this->comment = $comment;
    }

    public function getProjectLink(): string
    {
        return $this->projectLink;
    }

    public function setProjectLink(string $projectLink): void
    {
        $this->projectLink = $projectLink;
    }



}