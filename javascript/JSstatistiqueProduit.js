const reponse = await fetch("Api/APIstatistiqueProduit.php");
const produit = await reponse.json();
console.log(produit);
console.log(produit[0]);
console.log(produit[0].produit);

const nomProduit = produit.map((nom) => nom.produit);
const quantiteProduit = produit.map((quantite) => quantite.total);
const colorProduit = produit.map((quantite) => quantite.color);

const ctx = document.getElementById("pieCanvas").getContext("2d");

const myPieChart = new Chart(ctx, {
  type: "pie",
  data: {
    labels: nomProduit, // Les catégories
    datasets: [
      {
        data: quantiteProduit, // Les valeurs
        backgroundColor: colorProduit, // Couleurs des segments
        borderColor: "#fff", // Bordure entre segments
        borderWidth: 2,
        hoverOffset: 50,
      },
    ],
  },
  options: {
    responsive: true,
    plugins: {
      legend: {
        position: "right", // Position de la légende
        labels: {
          font: {
            size: 16,
            
          },
          color: "black",
        },
      },
      tooltip: {
        enabled: true, // info-bulle au survol
      },
    },
  },
});
