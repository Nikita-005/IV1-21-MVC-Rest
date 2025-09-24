<?php

namespace Src\Models\Articles;

use Src\Models\ActiveRecordEntity;
use Src\Models\Users\User;
use Src\Exceptions\InvalidArgumentException;
use Src\Services\Db;
class Article extends ActiveRecordEntity{
   
    protected $name;
    protected $text;
    protected $authorId;
    protected $createdAt;
    protected $nickname;

    public function getName(): string
    {
        return $this->name;
    }
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getText(): string
    {
        return $this->text;
    }
    public function setText(string $text): void
    {
        $this->text = $text;
    }
    public function getAuthorId(): int    {
        return (int) $this->authorId;
    }
    public function getAuthor(): User{
        return User::getById($this->authorId);
    }
    public function getAuthorName(): string{
        return $this->nickname;
    }
    public function setAuthor(User $author): void
    {
        $this->authorId = $author->getId();
    }
    public function setNickname(string $nickname): void
    {
        $this->nickname = $nickname;
    }
    protected static function getTableName(): string{
        return 'articles';
    }
    public static function getById(int $id): self{
        $article = parent::getById($id);
        $user = User::getById($article->getAuthorId());
        $article->setNickname($user->getNickname());
        return $article;

    }
    public static function createArticle(array $fields, User $author): Article{
        if (empty($fields['name'])) {
            throw new InvalidArgumentException('Не передано название статьи');
        }
        if (empty($fields['text'])) {
            throw new InvalidArgumentException('Не передан текст статьи');
        }
        $article = new Article();
        $article->setAuthor($author);
        $article->setName($fields['name']);
        $article->setText($fields['text']);
        $article->save();
        return $article;
    }
    public static function findAllWithAuthor():array{
        $db = Db::getInstance();
        // return $db->query('SELECT * FROM `' . static::getTableName() . '`;', [], static::class);

        $articles = $db->query('SELECT articles.*, users.nickname FROM `articles` LEFT JOIN `users` ON users.id=articles.author_id;', [], static::class);

        return $articles;
    }
    public function updateArticle(array $fields): Article{
        if (empty($fields['name'])) {
            throw new InvalidArgumentException('Не передано название статьи');
        }
        if (empty($fields['text'])) {
            throw new InvalidArgumentException('Не передан текст статьи');
        }
        $this->setName($fields['name']);
        $this->setText($fields['text']);
        $this->save();
        return $this;
    }

    public function getParsedText(): string
    {
        $parser = new \Parsedown();
        return $parser->text($this->getText());
    }
}