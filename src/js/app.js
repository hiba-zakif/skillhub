


const nav_dashboard = document.getElementsByClassName("dashboard")[0];
const nav_formations = document.getElementsByClassName("formations")[0];
const nav_formateurs = document.getElementsByClassName("formateurs")[0];
const nav_categories = document.getElementsByClassName("categories")[0];
const nav_links = document.getElementsByClassName('nav-link');


const sections = document.getElementsByTagName("section");
const formModal = document.getElementById("formModal");
const formation_title = document.getElementById("title");
const formation_description = document.getElementById("description");
const formation_category = document.getElementById("category");
const formation_trainer = document.getElementById("trainer");
const formation_level = document.getElementById("level");
const formation_duration = document.getElementById("duration");
const formation_price = document.getElementById("price");
const formation_places = document.getElementById("places");
const formation_startDate = document.getElementById("startDate");
const formation_status = document.getElementById("status");
const formation_image = document.getElementById("image");
const formation_editId = document.getElementById("formation_editId");


function validateForm(){
    console.log(formation_category.value);
    
    if(formation_title.value.trim() == ""){
        return false;
    }

    if(formation_description.value.trim() == ""){
        return false;
    }

    if(formation_trainer.value.trim() == ""){
        return false;
    }

    if(formation_category.value.trim() == ""){
        return false;
    }

    if(formation_level.value.trim() == ""){
        return false;
    }

    if(formation_duration.value.trim() == ""){
        return false;
    }

    if(formation_price.value.trim() == ""){
        return false;
    }

    if(formation_places.value.trim() == ""){
        return false;
    }

    if(formation_startDate.value.trim() == ""){
        return false;
    }
    
    if(formation_status.value.trim() == ""){
        return false;
    }

    return true;
}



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

    localStorage.setItem("page","dashboard");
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

    localStorage.setItem("page","formations");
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
    localStorage.setItem("page","formateurs");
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
    localStorage.setItem("page","categories");
})



let el_storage;
if(localStorage.getItem("page")){
    for (const section of sections) {
        if(section.id == localStorage.getItem("page")){
            el_storage = section;
            section.classList.remove("hidden");
        }else{
            section.classList.add("hidden");
        }
    } 

    if(nav_links){
        Array.from(nav_links).forEach(e => {
            if(!e.classList.contains(el_storage.id) ){
                el_storage.classList.add("active");
            }else{
                e.classList.remove("active");
            }
        });
    }

    // const nav_links = document.getElementsByClassName('nav-link');

    
    
  

}

function closeForm(){
    formModal.classList.add("hidden");
}

function openForm(id) {
    formModal.classList.remove("hidden");
   if (id !== undefined) {
    formation_editId.setAttribute("value" , id)
    alert(formation_editId.value);
    
  } else {
    alert("Aucun paramètre passé");
  }

}

