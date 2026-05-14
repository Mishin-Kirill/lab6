"use strict";
/**
 * Регистрация пользователя
 * @returns {void}
 */
function registerUser()
{
clearErrors();

let data = {
name: document.getElementById("name").value,
email: document.getElementById("email").value,
login: document.getElementById("loginReg").value,
password: document.getElementById("passwordReg").value,
country: document.getElementById("country").value
};

fetch("save_user.php", {
method: "POST",
headers: {
"Content-Type": "application/json"
},
body: JSON.stringify(data)
})
.then(response => response.json())
.then(result => {

if(result.success)
{
window.location.href = "index.php";
}
else
{
showErrors(result.errors);
}

});
}
/**
 * Авторизация
 * @returns {void}
 */
function loginUser()
{
clearErrors();

let data = {
login: document.getElementById("login").value,
password: document.getElementById("password").value
};

fetch("login.php", {
method: "POST",
headers: {
"Content-Type": "application/json"
},
body: JSON.stringify(data)
})
.then(response => response.json())
.then(result => {

if(result.success)
{
window.location.href = "dashboard.php";
}
else
{
showErrors(result);
}

});
}

/**
 * Сохранение монеты
 * @returns {void}
 */
function saveCoin()
{
clearErrors();

let data = {
coinName: document.getElementById("coinName").value,
coinYear: document.getElementById("coinYear").value,
coinCountry: document.getElementById("coinCountry").value,
coinMaterial: document.getElementById("coinMaterial").value,
coinPrice: document.getElementById("coinPrice").value
};

fetch("save_coin.php", {
method: "POST",
headers: {
"Content-Type": "application/json"
},
body: JSON.stringify(data)
})
.then(response => response.json())
.then(result => {

if(result.success)
{
loadCoins();
}
else
{
showErrors(result.errors);
}

});
}

/**
 * Вывод ошибок
 * @param {Object} errors ошибки
 * @returns {void}
 */
function showErrors(errors)
{
for(let key in errors)
{
let element = document.getElementById(key);

if(element)
{
element.innerText = errors[key];
}
}
}

/**
 * Очистка ошибок
 * @returns {void}
 */
function clearErrors()
{
let errors = document.querySelectorAll(".error");

errors.forEach(error => {
error.innerText = "";
});
}

/**
 * Загрузка монет
 * @returns {void}
 */
function loadCoins()
{
fetch("get_coins.php")
.then(response => response.json())
.then(data => {

let table = document.getElementById("coinsTable");

table.innerHTML = `
<tr>
<th>Название</th>
<th>Год</th>
<th>Страна</th>
<th>Материал</th>
<th>Стоимость</th>
</tr>
`;

for(let coin of data)
{
let row = table.insertRow();

row.insertCell(0).innerText = coin.coinName;
row.insertCell(1).innerText = coin.coinYear;
row.insertCell(2).innerText = coin.coinCountry;
row.insertCell(3).innerText = coin.coinMaterial;
row.insertCell(4).innerText = coin.coinPrice;
}

});
}

if(window.location.pathname.includes("dashboard.php"))
{
window.onload = loadCoins;
}