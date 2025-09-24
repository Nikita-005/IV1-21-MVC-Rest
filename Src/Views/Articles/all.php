<?php
foreach($articles as $article) : ?>
  <h2><a href="/articles/<?= $article->getId() ?>"><?= $article->getName()?></a></h2>
  <p><?= $article->getParsedText()?></p>
  <br>
  <p><?= "Автор: " . $article->getAuthorName()?></p>
  <hr>
<?php endforeach;?>