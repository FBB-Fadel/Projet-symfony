// Stimulus : petit framework JS de Symfony (rien à voir avec Bootstrap malgré le nom du fichier)
import './stimulus_bootstrap.js';

// Le CSS de Bootstrap (mise en forme : boutons, grille, navbar...)
import 'bootstrap/dist/css/bootstrap.min.css';

// Le JS de Bootstrap (fait marcher le menu "hamburger" sur téléphone, les fenêtres pop-up...)
import 'bootstrap';

// Notre propre CSS, chargé APRÈS Bootstrap → nos règles peuvent écraser les siennes
import './styles/app.css';