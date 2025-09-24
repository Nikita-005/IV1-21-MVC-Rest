<?php

namespace Src\Controllers\Api;
use Src\Controllers\Api\ApiController;
use Src\Models\Articles\Article;
use Src\Exceptions\NotFoundException;
use Src\Exceptions\UnauthorizedException;
use Src\Models\Users\User;
class ArticlesApiController extends ApiController
{
     public function view(int $articleId)
     {
        header('Access-Control-Allow-Origin: *');
        $article = Article::getById($articleId);
        // $user = User::getById($article->getAuthorId());
        // $nickname = $user->getNickname();
        // $article->setNickname($nickname);
        if($article === null){
            throw new NotFoundException();
        }
        $this->view->displayJson(['articles' => [$article]]);
     }
     public function add(){
        if ($this->user === null) {
            throw new UnauthorizedException();
        }

        header('Access-Control-Allow-Origin: *');

        $input = $this->getInputData();
        $articleFromRequest = $input['articles'][0];

        $article = Article::createArticle($articleFromRequest, $this->user);
        // echo $input;
        header('Location: /api/articles/' . $article->getId(), true, 302);
     }
     public function delete(int $articleId)
     {
        if ($this->user === null) {
            throw new UnauthorizedException();
        }
        header('Access-Control-Allow-Origin: *');
        $article = Article::getById($articleId);
        if ($article === null) {
            throw new NotFoundException();
        }
        $article->delete();
        $this->view->displayJson([
            'method' => 'DELETE',
            'article_id' => $articleId
        ]);
     }
     public function all()
     {
        //  $articles = Article::findAll();
         $articles = Article::findAllWithAuthor();
         header('Access-Control-Allow-Origin: *');
         $this->view->displayJson(['articles' => $articles]);
     }
     public function options()
     {
         header('Access-Control-Allow-Methods: DELETE');
         header('Access-Control-Request-Headers: Content-Type');
     }

}