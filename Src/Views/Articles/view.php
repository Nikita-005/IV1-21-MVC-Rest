
<h1><?= $article->getName() ?></h1>
<!-- <p><?= $article->getText() ?></p> -->
<p><?= $article->getParsedText() ?></p>
<p>Автор: <?= $article->getAuthor()->getNickname() ?></p>