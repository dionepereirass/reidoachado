

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();
import 'bootstrap';
document.getElementById("sidebarToggle").addEventListener("click", function() { document.getElementById("wrapper").classList.toggle("toggled"); });
