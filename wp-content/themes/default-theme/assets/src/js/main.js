//
// Load styles
//

import '../sass/style.scss';

//
// Load jQuery plugins
//

import '@popperjs/core';
import 'bootstrap';
// import 'arrive';

//
//  Load custom js: ogni file in lib/ viene importato automaticamente e si
//  auto-inizializza (vedi lib/smooth-scroll.js). Per un modulo con setup
//  manuale, mettilo fuori da lib/ e importalo qui.
//

import.meta.glob('./lib/*.js', { eager: true });

// import theme from './_theme';
