$(document).ready(function () {
    $('table tr td').on('click', '.btn-edit', function () {
        editTableRow(this);
        $(this).removeClass('btn-edit').addClass('btn-save');
    });

    $('table tr td').on('click', '.btn-save', function () {
        updateLocation(this);
    });

    $('table tr td').on('click', '.btn-delete', function () {
        if ($(this).closest('tr').hasClass('editing')) {
            cancelEdit(this);
        } else {
            deleteLocation(this);
        }
    });
    $('.timer').inputmask("[-]99:99:99");
});

function editTableRow(elm) {
    $(elm).find('.fa').removeClass('fa-pencil').addClass('fa-save');
    let tr = $(elm).closest('tr');
    tr.find('.btn-delete').attr('title', 'Cancel').attr('data-original-title', 'Cancel');
    tr.addClass('editing');
    tr.find('.editable').each(function () {
        switch ($(this).data('name')) {
            case 'main':
                $(this).html('<select class="form-control" name="main">\n' +
                    '<option value="1">Main</option>\n' +
                    '<option value="0">Sub</option>\n' +
                    '</select>');
                break;
            case 'timer':
                $(this).html('<input type="text" name="' + $(this).data('name') + '" value="' + $(this).attr('data-value') + '" class="form-control timer"/>');
                break;
            default:
                $(this).html('<input name="' + $(this).data('name') + '" value="' + $(this).attr('data-value') + '" class="form-control"/>');
                break;
        }
    });
    $('.timer').inputmask("[-]99:99:99");
}

function cancelEdit(elm) {
    let tr = $(elm).closest('tr');
    tr.find('.btn-delete').attr('title', 'Delete').attr('data-original-title', 'Delete');
    tr.find('.btn-save .fa').removeClass('fa-save').addClass('fa-pencil');
    tr.find('.btn-save').addClass('btn-edit').removeClass('btn-save');
    tr.removeClass('editing');
    tr.find('.editable').each(function () {
        if ($(this).data('name') == 'main') {
            $(this).html($(this).attr('data-value') == 1 ? 'Main' : 'Sub');
        } else {
            $(this).html($(this).attr('data-value'));
        }
    });
}

function updateLocation(elm) {
    let tr = $(elm).closest('tr');

    if (validateItemInputs(tr)) {
        let data = {
            id: tr.data('id')
        };
        tr.find('input, select').each(function () {
            data[$(this).attr('name')] = $(this).val();
        });

        $.ajax({
            url: $(elm).data('url'),
            type: 'PUT',
            dataType: 'json',
            data: data,
            success: function (res) {
                if (res.success) {
                    tr.find('input, select').each(function () {
                        $(this).closest('td').attr('data-value', $(this).val());
                    });
                    cancelEdit(elm);
                    window.location.reload();
                }
            }, error: function () {

            }
        });
    }
}

function createLocation() {
    if (validateItemInputs($('tr.create-item'))) {
        let data = {};
        $('tr.create-item').find('input, select').each(function () {
            data[$(this).attr('name')] = $(this).val();
        });
        $.ajax({
            url: $('tr.create-item').data('url'),
            type: 'POST',
            dataType: 'json',
            data: data,
            success: function (res) {
                if (res.success) {
                    window.location.reload();
                }
            }, error: function () {

            }
        });
    }
}

function deleteLocation(elm) {
    if (confirm('Xác nhận xóa?')) {
        $.ajax({
            url: $(elm).data('url'),
            type: 'DELETE',
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    window.location.reload();
                }
            }, error: function () {

            }
        });
    }
}

function validateItemInputs(wrapperElm) {
    let inputs = wrapperElm.find('input, select');
    let valid = true;
    inputs.each(function (index, item) {
        if (item.hasAttribute('required')) {
            if (!$(item).val()) {
                $(item).focus();
                valid = false;
                return false;
            }
        }
    });
    return valid;
}
