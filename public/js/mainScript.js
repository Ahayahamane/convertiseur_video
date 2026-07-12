console.log("script cargé");
document.addEventListener('DOMContentLoaded', () => {

    // Menu burger
    const toggleBtn = document.getElementById('burger');
    const menu = document.getElementById('menuPrincipal');

    if (toggleBtn && menu) {
        toggleBtn.addEventListener('click', () => {
            menu.classList.toggle('display');
        });
    }


    // Messages interactifs
    const popup = document.getElementById('notification-popup');

    if (popup) {
        popup.classList.add('show');

        setTimeout(() => {
            popup.remove();
        }, 10000);
    }

});