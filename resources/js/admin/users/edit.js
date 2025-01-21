$(function () {
    $('#select-project').on('change', onSelectProjectChange);
});

function onSelectProjectChange() {
    let project_id = $(this).val();

    // if (! project_id) {
    //     $('#select-evel').html('<option value="">Select Level</option>');
    // return;
    // }

    // AJAX
    $.get('/api/project/' + project_id + '/levels', function (data) {
        let html_select = '<option value="">Select Level</option>';
        for (let i = 0; i < data.length; i++) {
            html_select += '<option value="' + data[i].id + '">' + data[i].name + '</option>';
        };
        $('#select-level').html(html_select);
    });
}