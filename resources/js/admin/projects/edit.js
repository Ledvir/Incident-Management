$(function () {
    $('[data-category]').on('click', editCategoryModal);
    $('[data-level]').on('click', editLevelModal);
});

function editCategoryModal() {
    // id
    let category_id = $(this).data('category');
    $('#category_id').val(category_id);

    // name
    let category_name = $(this).parent().prev().text();
    $('#category_name').val(category_name);
}

function editLevelModal() {
    // id
    let level_id = $(this).data('level');
    $('#level_id').val(level_id);

    // name
    let level_name = $(this).parent().prev().text();
    $('#level_name').val(level_name);
}