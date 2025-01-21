import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();



$(function () {
    $('#list-of-projects').on('change', onNewProjectSelected);
});

function onNewProjectSelected() {
    let project_id = $(this).val();
    location.href = '/select/project/' + project_id;
}