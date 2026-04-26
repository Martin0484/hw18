// JavaScript Document
var addButton = document.getElementById('addToList'); //binds to button on the form
var shoppingList = document.getElementById('shoppingList');
var counter = document.getElementById('counter');
var count = 1;

function addItem() {
    var itemName = document.getElementById('itemName');
    var name = itemName.value;
    var newEl, newElText;
    if (name.length > 0) {
        newEl = document.createElement('div'); //Create the new element in the parent element
        newElText = document.createTextNode(itemName.value);
        newEl.appendChild(newElText); //add new text to new div
        newEl.classList.add('alert');
        newEl.classList.add('alert-info');
        shoppingList.appendChild(newEl); //add newly created list item to shopping list
        count = count + 1;
        counter.innerHTML = count;
    }
}

addButton.addEventListener('click', addItem, false); //event listener for click event