const openPopup = () => {
  const popup = document.querySelector(".fondPopUp");
  popup.classList.add("active-popup");
};

const closePopup = () => {
  const popup = document.querySelector(".fondPopUp");
  popup.classList.remove("active-popup");
};

document.addEventListener("DOMContentLoaded", () => {
  // Boutons d'ouverture (classe .popcommande)
  const openButtons = document.querySelectorAll(".popcommande");
  openButtons.forEach((btn) => {
    btn.addEventListener("click", openPopup);
  });

  // Bouton de fermeture (id="fermeture")
  const closeButton = document.getElementById("fermeture");
  if (closeButton) {
    closeButton.addEventListener("click", closePopup);
  }
});
