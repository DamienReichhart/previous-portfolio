<?php


namespace App\Model;

use DateTimeImmutable;
class Post extends Model
{

    protected int $id;
    protected string $title;
    protected string $content;
    protected string $summary;
    protected DateTimeImmutable $createAt;
    protected int $authorId;
    protected int $nbComments = 0;

    protected string $tag = "";
    protected int $viewCount = 0;

    protected function getFieldsList(): array
    {
        return [
            //ignore id
            'title',
            'content',
            'summary',
            'createAt',
            'tag',
            'authorId',
            'viewCount',
        ];
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): Post
    {
        $this->id = $id;
        return $this;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): Post
    {
        $this->title = $title;
        return $this;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $content): Post
    {
        $this->content = $content;
        return $this;
    }

    public function getSummary(): string
    {
        return $this->summary;
    }

    public function setSummary(string $summary): Post
    {
        $this->summary = $summary;
        return $this;
    }

    public function getCreateAt(): DateTimeImmutable
    {
        return $this->createAt;
    }

    public function setCreateAt(DateTimeImmutable $createAt): Post
    {
        $this->createAt = $createAt;
        return $this;
    }

    public function getNbComments(): int
    {
        return $this->nbComments;
    }

    public function setNbComments(int $nbComments): Post
    {
        $this->nbComments = $nbComments;
        return $this;
    }


    public function getTag(): string
    {
        return $this->tag;
    }

    public function setTag(string $tag): void
    {
        $this->tag = $tag;
    }

    public function getAuthorId(): int
    {
        return $this->authorId;
    }

    public function setAuthorId(int $authorId): void
    {
        $this->authorId = $authorId;
    }

    public function getViewCount(): int
    {
        return $this->viewCount;
    }

    public function setViewCount(int $viewCount): void
    {
        $this->viewCount = $viewCount;
    }



    public function getAuthorName(): string
    {
        $author = User::getList('pseudo','DESC',0,5, [
            'id' => $this->getAuthorId(),
        ])[0];
        return $author->getPseudo();
    }

    public static function getPostedBy(int $authorId) : array
    {
        return static::getList('createAt','DESC',0,5, [
            'id' => $authorId,
        ]);
    }




}