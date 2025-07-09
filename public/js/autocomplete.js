const input = document.getElementById();
const dropdown = document.getElementById();
const selected = document.getElementById();

let options = ['Categoria 1', 'Categoria 2', 'Categoria 3', 'Categoria 4'];
let selectedOptions = [];

function debouce (fn, delay){
    let timeout;
    return function(...args){
        clearTimeout(timeout);
        timeout = setTimeout(() =>{
            fn.apply(this, args);
        }, delay);
    };
}

function filterOptions(query){
   return options.filter(o => o.toLowerCase().includes(query.toLowerCase()) && !selectedItems.includes(o));
}

function renderDropown(list){
    if(list.length === 0){
        dropdown.innerHtml = "<li> Vish pain não deu nada não </li>";
    } else{
        
    }

}