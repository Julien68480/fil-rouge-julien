const reponse = await fetch("https://filrouge.uha4point0.fr/V2/shop/commandes");
const commande = await reponse.json();


for (let i = 0; i < commande.length; i++) {
const com = commande[i];
const client = document.createElement("p");
client.innerText = com.client;
const datecommande = document.createElement("p");
datecommande.innerText = com.date;
const dateDeLivraison = document.createElement("p");
dateDeLivraison.innerText = com.dateDeLivraison;
const payement = document.createElement("p");
payement.innerText = com.payement;
const enseigne = document.createElement("img");
enseigne.src = com.enseigne;

const main = document.querySelector("main");

main.appendChild(client);
main.appendChild(datecommande);
main.appendChild(dateDeLivraison);
main.appendChild(payement);
main.appendChild(enseigne);

}
