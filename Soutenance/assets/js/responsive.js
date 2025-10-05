
/* ----------------- toggle menu ------------------ */

let menuToggle = document.querySelector('.menu-toggle');
let navigation = document.querySelector('.nav-links');

menuToggle.onclick = function() {
  navigation.classList.toggle('show-menu');
  sidebar.classList.remove('show-side');
};

/* ----------------- toggle sidebar ------------------ */
let sideToggle = document.querySelector('.side-toggle');
let sidebar = document.querySelector('.sidebar');

sideToggle.onclick = function() {
  sidebar.classList.toggle('show-side');
  navigation.classList.remove('show-menu');
};