import './bootstrap';
import Alpine from 'alpinejs';
import 'preline';
import articleSearch from './components/articleSearch';
import categoryManager from './components/categoryManager';

window.Alpine = Alpine;
Alpine.data('articleSearch', articleSearch);
Alpine.data('categoryManager', categoryManager);
Alpine.start();
