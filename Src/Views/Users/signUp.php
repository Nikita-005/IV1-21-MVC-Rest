
<h1>Регистрация</h1>
<?php if(!empty($error)): ?>
    <div style="background-color: red"><?= $error?></div>
    <?php endif; ?>
<form action="/users/register" method="POST">
    <label>Nickname <input type="text" name="nickname" value="<?= $_POST['nickname'] ?? ''?>"></label>
    <br><br>
    <label>Email <input type="text" name="email" value="<?= $_POST['email'] ?? ''?>"></label>
    <br><br>         
    <label>Пароль <input type="password" name="password" value="<?= $_POST['password']?? '' ?>"></label>
    <br><br>
    <input type="submit" value="Зарегистрироваться">
</form>
<script>
const url = "http://IV1-21:8080/api/users/login/free&login="+'dfd';
fetch(url, {
    method: 'GET',
    headers: {
        'Content-Type': 'application/json',
      //   'Content-Type': 'application/json;charset=utf-8',
       // 'Authorization': authData,
      }
    }).then(data => data.json()).then(
    data => {
        // data.articles.map(createArticle);
        console.log(data);

    }
);
</script>