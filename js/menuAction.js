var showed = false;
function openMeu(e){
   var menu = document.getElementById("mobile-menu");
   var close = document.getElementById("close-menu");
   menu.classList.remove("d-none");
   e.classList.add("d-none")
   close.classList.remove("d-none")
}

function closeMenu(e){
   var menu = document.getElementById("mobile-menu");
   var open = document.getElementById("open-menu");
   menu.classList.add("d-none");
   e.classList.add("d-none")
   open.classList.remove("d-none")
}