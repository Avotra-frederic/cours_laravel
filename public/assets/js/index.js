let navbar = document.getElementById("navbar");
window.addEventListener("scroll",()=>{
    if(window.scrollY > 70){
        navbar.classList.add("bg-slate-400")
    }else{
        navbar.classList.remove("bg-slate-400")
    }
})