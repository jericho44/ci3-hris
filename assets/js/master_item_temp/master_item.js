let item = {
    addrow: function (elm) {
        var tr = $(elm).closest('tr');
        var tr_clone = $(tr).clone();

        $(tr_clone).find('input, select').val();

        const tdAksi = $(tr_clone).find('td:last-child');
        tdAksi.empty();

        // Buat tombol hapus
        const tombolHapus = $('<button class="btn btn-danger btn-sm mr-1" onclick="item.removerow(this, event)"><span class="fa fa-trash"></span></button>');
        tdAksi.append(tombolHapus);

        // (Opsional) Tambahkan tombol tambah jika perlu
        const tombolTambah = $('<button class="btn btn-primary btn-sm" onclick="item.addrow(this, event)"><span class="fa fa-plus"></span></button>');
        tdAksi.append(tombolTambah);
        // Tambahkan kedua tombol ke kolom aksi
        tdAksi.append(tombolHapus)

        // Pastikan id input yang duplikat dihapus
        $(tr_clone).find('[id]').removeAttr('id');

        $(tr).after(tr_clone);
    },
    removerow: function (elm, e) {
        const jumlahBaris = $('.tb-tarif tbody tr').length;

        if (jumlahBaris <= 1) {
            toastr.info('Minimal harus ada 1 baris.');
            return;
        }
        $(elm).closest('tr').remove();
    },

    addItem: (elm, e) => {

        $.ajax({
            url: 'master_item/addItem',
            // data: params,
            dataType: 'html',
            beforeSend: function () {

            },
            success: function (html) {
                bootbox.dialog({
                    title: 'Tambah Item',
                    message: html,
                    size: 'extra-large',
                    onEscape: true,
                    backdrop: true,
                    buttons: {
                        simpan: {

                            label: 'Simpan',
                            className: 'btn-success',
                            callback: function () {
                                const waktu = document.getElementById('durasi').value;

                                if (waktu) {
                                    //dipakai jika menggunakan input type time

                                    // const [jam, menit] = waktu.split(':').map(Number);
                                    // const totalMenit = jam * 60 + menit;


                                    let header = {
                                        kodeitem: $("#kodeitem").val(),
                                        kodejenis: $("#kodejenis").val(),
                                        namaitem: $("#namaitem").val(),
                                        kapasitas: $('#kapasitas').val(),
                                        keterangan: $('#keterangan').val(),
                                        durasi: $('#durasi').val(),
                                        statusavailable: 1,
                                        aktif: 1,
                                    }
                                    let detail = [];
                                    let isValid = true;
                                    $(".tb-tarif").find("tbody .baris-item").each(function (index) {
                                        const rowNumber = index + 1;

                                        let namatarif = $(this).find("td:eq(0)").find("select option:selected").val();
                                        let jam_awal = $(this).find("td:eq(1)").find("input").val();
                                        let jam_akhir = $(this).find("td:eq(2)").find("input").val();
                                        let biaya = $(this).find("td:eq(3)").find("input").val();
                                        let jenis_realisasi = $(this).find("td:eq(4)").find("select option:selected").val();
                                        let lembur = $(this).find("td:eq(5)").find("select option:selected").val();

                                        detail.push({
                                            namatarif,
                                            jam_awal,
                                            jam_akhir,
                                            biaya,
                                            jenis_realisasi,
                                            lembur,
                                        });
                                    });

                                    params = {
                                        header: header,
                                        detail: detail,
                                    }
                                    // console.log(params);
                                    // return false

                                    item.exec_addItem(params)
                                }
                            },
                            batal: {
                                label: 'Batal',
                                className: 'btn-danger',
                                callback: function () {

                                }
                            }
                        }
                    }
                });
            },

        });


    },

    exec_addItem: (data) => {
        // console.log(data);
        $.ajax({
            url: 'master_item/store',
            data: data,
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function () {
                message.loadingProses("Proses menyimpan data");
            },
            success: function (data) {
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

    editData: (elm, e) => {
        // let html = `
        //     <div style="display:flex; flex-direction:column; gap:10px">
        //         <div style="display:flex; gap:10px;">
        //             <label style="font-size: 14px; font-weight: 600;">Aktif</label>
        //             <input type="checkbox" id="aktif" class="form-check-input" ` + ($(elm).attr('aktif') == '1' ? 'checked' : '') + ` />
        //         </div>
        //         <label>Kode Item :</label>
        //         <input class="form form-control" id="kode_item" value="`+ $(elm).attr('kode_item') + `" disabled/>

        //         <label>Nama Item :</label>
        //         <input class="form form-control" id="nama_item" value="`+ $(elm).attr('nama_item') + `"/>

        //         <div style="display:flex; flex-direction:row; gap:20px">
        //             <div style="display:flex; flex-direction:column; gap:10px; width:100%">
        //                 <label>Durasi Sewa :</label>
        //                 <input style="width:100%" id="durasi_sewa" class="form form-control" value="`+ $(elm).attr('durasi_sewa') + `"/>
        //             </div>

        //             <div style="display:flex; flex-direction:column; gap:10px; width:100%">
        //                 <label>Kapasitas :</label>
        //                 <input style="width:100%" id="kapasitas" class="form form-control" value="`+ $(elm).attr('kapasitas') + `"/>
        //             </div>
        //         </div>

        //         <label>Keterangan :</label>
        //         <textarea class="form form-control" id="keterangan">`+ $(elm).attr('keterangan') + `</textarea>
        //     </div>
        // `;

        $.get('master_item/edit', { id: $(elm).attr('kode_item') }, function (html) {
            bootbox.dialog({
                title: 'Edit Data',
                message: html,
                size: 'xl',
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
                            let header = {
                                kode_item: $("#kodeitem").val(),
                                kode_jenis: $("#kodejenis").val(),
                                nama_item: $("#namaitem").val(),
                                kapasitas: $('#kapasitas').val(),
                                keterangan: $('#keterangan').val(),
                                durasi_sewa: $('#durasi').val(),
                                aktif: $('#aktif').is(':checked') ? 1 : 0,
                                
                            }
                            let detail = [];
                            let isValid = true;
                            $(".tb-tarif").find("tbody .baris-item").each(function (index) {
                                const rowNumber = index + 1;

                                let namatarif = $(this).find("td:eq(0)").find("select option:selected").val();
                                let jam_awal = $(this).find("td:eq(1)").find("input").val();
                                let jam_akhir = $(this).find("td:eq(2)").find("input").val();
                                let biaya = $(this).find("td:eq(3)").find("input").val();
                                let jenis_realisasi = $(this).find("td:eq(4)").find("select option:selected").val();
                                let lembur = $(this).find("td:eq(5)").find("select option:selected").val();

                                detail.push({
                                    namatarif,
                                    jam_awal,
                                    jam_akhir,
                                    biaya,
                                    jenis_realisasi,
                                    lembur,
                                });
                            });
                            params = {
                                header: header,
                                detail: detail,
                            }

                            item.exec_editData(params)
                        }
                    }
                }
            });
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
                    console.log("User yakin.");
                    // console.log(params);

                    $.ajax({
                        url: 'master_item/exec_editData',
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