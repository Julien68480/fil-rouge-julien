const nomIdentifiant = "Juju68";

document.getElementById("connexion").addEventListener("submit", function(event) {
    event.preventDefault();
    let identifiant = document.getElementById("identifiant").value;
    if (identifiant === nomIdentifiant) {
        window.location.href = "Page1.php";
    } else {
        let erreurCo = document.createElement("p");
        erreurCo.setAttribute("class", "erreurCo");
        erreurCo.innerText = "Erreur Identifiant"
        let div = document.querySelector("div")
        div.appendChild(erreurCo)
        
        // let html =`
        //     <p class=erreurCo>Erreur Identifiant</p>
        // `
        // div.innerHTML = html
    }
});


for (let i = 0; i < commande.length; i++){
    document.createElement(Client[i])
if (Client1=== commande[i].client){

}
}