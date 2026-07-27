let mh = {

    addHarga: (elm, e) => {

        $.ajax({
            url: 'master_harga/addHarga',
            // data: params,
            dataType: 'html',
            beforeSend: function () {

            },
            success: function (html) {
                bootbox.dialog({
                    title: 'Tambah Data',
                    message: html,
                    size: 'large',
                    onEscape: true,
                    backdrop: true,
                    buttons: {
                        simpan: {

                            label: 'Simpan',
                            className: 'btn-success',
                            callback: function () {

                                let jamAwal = parseInt($("#durasi-awal").val());
                                let jamAkhir = parseInt($("#durasi-akhir").val());
                                let durasi = (jamAkhir - jamAwal) * 60;
                                if (durasi < 0) {
                                    alert("Jam akhir harus lebih besar dari jam awal!");
                                    return false;
                                }

                                let params = {
                                    kodejenis: $("#kodejenis").val(),
                                    tarif: $("#tarif").val(),
                                    biaya: $("#biaya").val(),
                                    jenis_realisasi: $('#jenis_realisasi').val(),
                                }

                                mh.exec_addHarga(params)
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
    editData: (elm, e) => {
        let params = {
            kode_item: $(elm).attr('kode_item'),
            nama_tarif: $(elm).attr('nama_tarif'),
            biaya: $(elm).attr('biaya')
        }
        $.ajax({
            url: 'master_harga/edit',
            method: 'POST',
            data: params,
            dataType: 'html',
            success: function (html) {
                bootbox.dialog({
                    title: 'Edit Data',
                    message: html,
                    size: 'large',
                    buttons: {
                        cancel: {
                            label: "Batal",
                            className: 'btn-danger',
                            callback: function () {
                                console.log('Custom cancel clicked');
                            }
                        },

                        ok: {
                            label: "Simpan",
                            className: 'btn-success',
                            callback: function () {
                                let params = {
                                    // aktif: $('#aktif').is(':checked') ? 1 : 0,
                                    kode_item: $("#kode_item").val(),
                                    nama_tarif: $("#tarif").val(),
                                    biaya: $("#biaya").val(),
                                    biayalama: $("#biaya-lama").val(),
                                    jenis: $("#jenis_realisasi").val(),
                                }

                                mh.exec_editData(params)
                            }
                        }
                    }
                });
            },
            error: function (xhr) {
                console.error('Error:', xhr.responseText);
            }
        })


    },

    exec_addHarga: (data) => {
        // console.log(data);
        $.ajax({
            url: 'master_harga/store',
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
    exec_editData: (params) => {

        bootbox.confirm({
            title: "Konfirmasi",
            message: "Apakah Anda yakin?",
            buttons: {
                confirm: {
                    label: 'Ya',
                    className: 'btn-primary'
                },
                cancel: {
                    label: 'Batal',
                    className: 'btn-secondary'
                }
            },
            callback: function (result) {
                if (result) {
                    $.ajax({
                        url: 'master_harga/update',
                        data: params,
                        type: 'POST',
                        dataType: 'JSON',
                        beforeSend: function () {
                            message.loadingProses("Proses menyimpan data");
                        },
                        success: function (data) {
                            message.closeLoading();
                            if (data.is_valid == true) {
                                toastr.success("Berhasil edit data");
                                setTimeout(function () {
                                    window.location.reload(true);
                                }, 1000);
                            }
                        },

                    });
                } else {
                    // console.log("User batal.");
                }
            }
        });

    },

    destroy: (elm, e) => {
        let params = {
            kode_item: $(elm).attr('kode_item'),
            nama_tarif: $(elm).attr('nama_tarif'),
            biaya: $(elm).attr('biaya')
        }
        bootbox.dialog({
            title: 'Hapus Data',
            message: 'Dengan Kode: <b>' + params.kode_item + '</b> ?',
            size: 'small',
            onEscape: true,
            backdrop: true,
            buttons: {
                simpan: {
                    label: 'Hapus',
                    className: 'btn-success',
                    callback: function () {
                        $.ajax({
                            url: 'master_harga/destroy',
                            method: 'POST',
                            data: params,
                            dataType: 'json',
                            success: function (res) {
                                if (res.is_valid) {
                                    toastr.success(res.message);
                                    $(elm).closest('tr').remove(); // hapus baris dari tabel
                                } else {
                                    toastr.error(res.error_message || "Gagal menghapus data.");
                                }
                            },
                            error: function (xhr) {
                                toastr.error("Terjadi kesalahan saat menghapus.");
                                console.error(xhr.responseText);
                            }
                        })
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

}
$(window).on('load', function () {
    setTimeout(function () {
        if ($.fn.DataTable.isDataTable('#tableData')) {
            $('#tableData').DataTable().destroy();
        }

        $('#tableData').DataTable({
            paging: true,
            searching: true,
            ordering: true
        });
    }, 1000); // delay memberi waktu layout stabil
});