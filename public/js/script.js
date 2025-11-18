$(function() {

    $('.updateData').on('click', function() {
        $('#titleModal').html('Update Data Books');
        $('.modal-footer .btn-dark').removeClass('btn-dark').addClass('btn-success');
        $('.modal-body form').attr('action', 'http://localhost/php/mvc/project/public/books/update');

        const id = $(this).data('id');

        $.ajax({
            url: 'http://localhost/php/mvc/project/public/books/jsonUpdate',
            data: {id: id},
            method: 'post',
            dataType: 'json',
            success: function(data) {
                $('#title').val(data.title_book);      // data.(nama field database) bukan nama dari tag html
                $('#author').val(data.author_name);
                $('#category').val(data.category_book);
                $('#year').val(data.year);
                $('#description').val(data.description);
                $('#id').val(data.id);
            }
        });

    });

    $('.addData').on('click', function() {
        $('#titleModal').html('Add Data Books');
        $('.modal-footer .btn-dark').removeClass('btn-success').addClass('btn-dark');

        $('#title').val('');
        $('#author').val('');
        $('#category').val('');
        $('#year').val('');
        $('#description').val('');
    });

});

const deleteButtons = document.querySelectorAll('.btn-delete');

deleteButtons.forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();

        const url = this.dataset.url;

        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "rgba(212, 27, 27, 1)",
            cancelButtonColor: "#13c325ff",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });

    });
});;
