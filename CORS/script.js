const articles = document.querySelector('.articles');

const url = "http://iv1-21-mvc-rest:8080/api/articles";
const loginUrl = "http://iv1-21-mvc-rest:8080/api/users/login";
const userUrl = "http://iv1-21-mvc-rest:8080/api/users";

let responseStatus = 0;

const submitPost = document.querySelector('#submit-post');
const submitLogin = document.querySelector('#submit-login');
let authData = btoa('q:qqqqqqq');
let token = '';
// authData ='Basic '+ authData;
authData ='Bearer ';

let loginForm = document.querySelector('form-login');

let user = null;
let helloString =  document.querySelector('.hello-string');
let userName = document.querySelector('.user-hello');
let formLogin = document.querySelector('.form-login');

//Проверка сессии

// fetch(userUrl, {
//     method: 'GET',
//     headers: {
//         'Content-Type': 'application/json',
//       //   'Content-Type': 'application/json;charset=utf-8',
//         'Authorization': authData,
//       }
//     }).then(data => data.json()).then(
//     data => {
//         // data.articles.map(createArticle);
//         console.log(data);
//         if(data.user == 'No authenticated'){
//             helloString.innerHTML = '<a id="login-ref" href="#">Войдите на сайт</a>';
//             let loginRef = document.querySelector('#login-ref');
//             loginRef.addEventListener('click', function(){
//                 formLogin.classList.remove('hidden');
//             })
//         }else{
//             user = data.user;
//             helloString.innerHTML = 'Привет, <span class="user-hello">' + data.user + '</span>';
//         }
//     }
// );

//Проверка сессии в синхронном стиле

async function getUser() {
    const response = await fetch(userUrl, {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
        //   'Content-Type': 'application/json;charset=utf-8',
            'Authorization': authData,
        }
    }); // завершается с заголовками ответа

    let data = await response.json(); // читать тело ответа в формате JSON
    console.log(data);
    if(data.user == 'No authenticated'){
        helloString.innerHTML = '<a id="login-ref" href="#">Войдите на сайт</a>';
        let loginRef = document.querySelector('#login-ref');
        loginRef.addEventListener('click', function(){
        formLogin.classList.remove('hidden');
    })}else{
            user = data.user;
            helloString.innerHTML = 'Привет, <span class="user-hello">' + data.user + '</span>';
    }
}

getUser();


//Получение статей

fetch(url).then(data => data.json()).then(
    data => {
        data.articles.map(createArticle);
        console.log(data);
    }
);

//Аутентификация

formLogin.addEventListener('submit', function(e){
    e.preventDefault();
    fetch(loginUrl, {
        method: 'POST',
        body: new FormData(formLogin)
      }).then(data => data.json()).then(
            data => {
            console.log(data);
            if(data.user){
                helloString.innerHTML = 'Привет, <span class="user-hello">' + data.user + '</span>';
                token = data.token;
                formLogin.classList.add('hidden');
            }else{
                helloString.innerHTML = 'Данные неверны, попробуйте еще раз';
            }

        }
    );

})

//Пост статьи

submitPost.addEventListener('click',function(e){
    e.preventDefault();
    let name = document.querySelector('#name-content');
    let text = document.querySelector('#text-content');
    let article = {
        'articles': [
            {
                name: name.value,
                text: text.value,
            }
        ]
    }
    let jsonArticle = JSON.stringify(article);

    fetch(url, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        //   'Content-Type': 'application/json;charset=utf-8',
          'Authorization': authData + token,
        },
        body: jsonArticle
        }).then(data => {
            responseStatus = data.status;
            return data.json();
        }).then(data => {
            if(responseStatus == 200){
                data.articles.map(createArticle);
                console.log(data);
            }
        });
});

function createArticle(item) {
    const listElement = document.createElement('li');
    const title = document.createElement('h2');
    title.textContent = item.name;
    const text  = document.createElement('p');
    const buttonDelete  = document.createElement('button');
    text.textContent = item.text;
    const author  = document.createElement('p');
    author.textContent = `Автор: ${item.nickname}`;
    buttonDelete.textContent = 'Удалить статью';
    listElement.appendChild(title);
    listElement.appendChild(text);
    listElement.appendChild(author);
    if(user == item.nickname){
        listElement.appendChild(buttonDelete);
    }
    buttonDelete.addEventListener('click', () => deleteArticle(item.id, listElement))
    articles.appendChild(listElement);
}

function deleteArticle(id, listElement){
    let urlId=url+'/'+id;
    fetch(urlId, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
          //   'Content-Type': 'application/json;charset=utf-8',
            'Authorization': authData  + token,
          },

      }).then(data => data.json()).then(
        data => {
            console.log(data);
            listElement.remove();
        });
}