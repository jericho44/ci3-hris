let jenis = {

    addJenis: (elm, e) => {

        $.ajax({
            url: 'master_jenis/addJenis',
            // data: params,
            dataType: 'html',
            beforeSend: function () {

            },
            success: function (html) {
                bootbox.dialog({
                    title: 'Tambah Jenis',
                    message: html,
                    size: 'large',
                    onEscape: true,
                    backdrop: true,
                    buttons: {
                        simpan: {

                            label: 'Simpan',
                            className: 'btn-success',
                            callback: function () {
                                let params = {
                                    kodejenis: $("#kodejenis").val(),
                                    namajenis: $("#namajenis").val(),
                                }
                                jenis.exec_addJenis(params)
                            }
                        },
                        batal: {
                            label: 'Batal',
                            className: 'btn-danger',
                            callback: function () {

                            }
                        }
                    }
                });
            },

        });


    },

    exec_addJenis: (data) => {
        // console.log(data);
        $.ajax({
            url: 'master_jenis/store',
            data: data,
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function () {
                message.loadingProses("Proses menyimpan data");
            },
            success: function (data) {
                console.log(data);
                message.closeLoading();
                if (data.is_valid == true) {
                    toastr.success("Berhasil simpan data");
                    setTimeout(function () {
                        window.location.reload(true);
                    }, 2000);
                } else {
                    bootbox.alert('<b>ERROR : </b>' + data.error_message);
                }
            },

        });
    },
}
$(window).on('load', function () {
    setTimeout(function () {
        if ($.fn.DataTable.isDataTable('#myTable')) {
            $('#myTable').DataTable().destroy();
        }

        $('#myTable').DataTable({
            paging: true,
            searching: true,
            ordering: true
        });
    }, 1000); // delay memberi waktu layout stabil
});