


const nav_dashboard = document.getElementsByClassName("dashboard")[0];
const nav_formations = document.getElementsByClassName("formations")[0];
const nav_formateurs = document.getElementsByClassName("formateurs")[0];
const nav_categories = document.getElementsByClassName("categories")[0];
const nav_links = document.getElementsByClassName('nav-link');
const sections = document.getElementsByTagName("section");

nav_dashboard.addEventListener("click",()=>{
    if(nav_links){
        Array.from(nav_links).forEach(e => {
            if(e.classList.contains("active")){
                e.classList.remove("active");
            }
        });
    }
    nav_dashboard.classList.add("active");

    Array.from(sections).forEach(e=>{
        if(!e.classList.contains("hidden")){
            e.classList.add("hidden");
        }
        
    })
    sections[0].classList.remove("hidden");
})

nav_formations.addEventListener("click",()=>{
    if(nav_links){
        Array.from(nav_links).forEach(e => {
            if(e.classList.contains("active")){
                e.classList.remove("active");
            }
        });
    }
    nav_formations.classList.add("active");

    Array.from(sections).forEach(e=>{
        if(!e.classList.contains("hidden")){
            e.classList.add("hidden");
        }
    })
    sections[1].classList.remove("hidden");
})

nav_formateurs.addEventListener("click",()=>{
    if(nav_links){
        Array.from(nav_links).forEach(e => {
            if(e.classList.contains("active")){
                e.classList.remove("active");
            }
        });
    }
    nav_formateurs.classList.add("active");
})

nav_categories.addEventListener("click",()=>{
    if(nav_links){
        Array.from(nav_links).forEach(e => {
            if(e.classList.contains("active")){
                e.classList.remove("active");
            }
        });
        console.log(nav_links);
        
    }
    nav_categories.classList.add("active");
})
