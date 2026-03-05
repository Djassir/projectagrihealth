let qty=document.getElementById("qty");
let price=document.getElementById("price");
let total=document.getElementById("total");

function calc(){

let q=qty.value || 0;
let p=price.value || 0;

total.innerHTML=q*p;

}

qty.addEventListener("input",calc);
price.addEventListener("input",calc);