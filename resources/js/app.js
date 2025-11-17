import './bootstrap';

import Alpine from 'alpinejs';

import categorySelection from './components/categorySelection';

import userForm from './components/userForm';

import userSelection from './components/userSelection';

window.Alpine = Alpine;
window.userForm = userForm;
window.userSelection = userSelection;

Alpine.data('categorySelection', categorySelection);

Alpine.data('userSelection', userSelection);

Alpine.start();
