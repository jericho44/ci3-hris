const SITE_URL = '/program-tds/'
let rps = {
    buatRealisasi: () => {

        let header = {
            kode_pengajuan: $("#kode_pengajuan").val(),
            nama_pengajuan: $("#nama_pemohon").val(),
            perusahaan: $("#perusahaan").val(),
            departemen: $("#departemen").val(),
            nama_jabatan: $("#nama_jabatan").val(),
            nik: $("#nik").val(),
            cost_center: $("#cost_center").val(),
            jenis_transaksi: $("#jenis_transaksi").val(),
            tgl_pengajuan: $("#tgl_pengajuan").val(),
            unit: $("#unit").val(),
        }

        let detail = [];
        $("#tb_detail").find("tbody .baris-item").each(function () {
            let tampung = {
                tgl_detail: $(this).find("td:eq(0)").find("input").val(),
                item: $(this).find("td:eq(1)").find("select").find("option:selected").val(),
                jumlah: $(this).find("td:eq(2)").find("input").val(),
                jam_awal: $(this).find("td:eq(3)").find("input").val(),
                jam_akhir: $(this).find("td:eq(4)").find("input").val(),
                durasi: $(this).find("td:eq(5)").find("input").val(),
                biaya: $(this).find("td:eq(6)").find("input").val(),
                total: $(this).find("td:eq(7)").find("input").val(),
                keterangan: $(this).find("td:eq(8)").find("input").val(),
            }

            detail.push(tampung)
        })

        let params = {
            header: header,
            detail: detail
        }

        // console.log(params);
        // return false;

        $.ajax({
            url: 'realisasi_pengajuan_sewa/buatRealisasi',
            data: params,
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function () {
                message.loadingProses("Proses menyimpan data");
            },
            success: function (data) {
                message.closeLoading();
                if (data.is_valid == true) {
                    toastr.success("Berhasil menyimpan data");
                    setTimeout(function () {
                        window.location.href = "list_pengajuan_sewa";
                    }, 3000);
                } else {
                    bootbox.alert('<b>ERROR : </b>' + data.error_message);
                }
            },
        });
    },
    updateRealisasi: () => {

        let header = {
            kode_pengajuan: $("#kode_realisasi").val(),
            nama_pengajuan: $("#nama_pemohon").val(),
            perusahaan: $("#perusahaan").val(),
            departemen: $("#departemen").val(),
            nama_jabatan: $("#nama_jabatan").val(),
            nik: $("#nik").val(),
            cost_center: $("#cost_center").val(),
            jenis_transaksi: $("#jenis_transaksi").val(),
            tgl_pengajuan: $("#tgl_pengajuan").val(),
            unit: $("#unit").val(),
        }

        let detail = [];
        $("#tb_detail").find("tbody .baris-item").each(function () {
            let tampung = {
                tgl_detail: $(this).find("td:eq(0)").find("input").val(),
                item: $(this).find("td:eq(1)").find("select").find("option:selected").val(),
                jumlah: $(this).find("td:eq(2)").find("input").val(),
                jam_awal: $(this).find("td:eq(3)").find("input").val(),
                jam_akhir: $(this).find("td:eq(4)").find("input").val(),
                durasi: $(this).find("td:eq(5)").find("input").val(),
                biaya: $(this).find("td:eq(6)").find("input").val(),
                total: $(this).find("td:eq(7)").find("input").val(),
                keterangan: $(this).find("td:eq(8)").find("input").val(),
            }

            detail.push(tampung)
        })

        let params = {
            header: header,
            detail: detail
        }

        // console.log(params);
        // return false;

        $.ajax({
            url: 'updateRealisasi',
            data: params,
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function () {
                message.loadingProses("Proses menyimpan data");
            },
            success: function (data) {
                message.closeLoading();
                if (data.is_valid == true) {
                    toastr.success("Berhasil menyimpan data");
                    setTimeout(function () {
                        window.location.href = "../list_pengajuan_sewa";
                    }, 3000);
                } else {
                    bootbox.alert('<b>ERROR : </b>' + data.error_message);
                }
            },
        });
    },


    showDetailRealisasi: (elm) => {

        let params = {
            kode: $(elm).val(),
        }

        $.ajax({
            url: 'realisasi_pengajuan/showDetailRealisasi',
            data: params,
            type: 'POST',
            dataType: 'html',
            beforeSend: function () {
                message.loadingProses("Proses load data");
            },
            success: function (data) {
                message.closeLoading();

                $(".realisasi-content").html(data)
            },

        });
    },
    Detail: (elm) => {
        let kode = $(elm).data('kode');
        console.log(kode);
        window.location.href = 'realisasi_pengajuan/detail/' + kode;
    },
    filterData: () => {

        let params = {
            startdate: $("#startdate").val(),
            enddate: $("#enddate").val(),
            jenis: $("#jenis").val(),
        }

        $.ajax({
            url: 'realisasi_pengajuan/filterData',
            data: params,
            type: 'POST',
            dataType: 'html',
            beforeSend: function () {
                message.loadingProses("Proses menyimpan data");
            },
            success: function (data) {
                message.closeLoading();
                $(".filterTable").html(data)
            },

        });
    },
    export_to_pdf: function (elm) {
        let startDateObj = $("#startdate").val();
        let endDateObj = $("#enddate").val();
        let jenis = $("#jenis").val();

        // console.log(startDateObj, )

        if (!(startDateObj) || !(endDateObj)) {
            alert('Silakan pilih tanggal awal dan akhir terlebih dahulu.');
            return;
        }
        let tanggal_awal = startDateObj;
        let tanggal_akhir = endDateObj;

        // console.log(`tanggal awal nih buos ${tanggal_awal}`);


        var url = 'realisasi_pengajuan/export_pdf?tanggal_awal=' + tanggal_awal + '&tanggal_akhir=' + tanggal_akhir + '&jenis=' + jenis;

        window.open(url, '_blank');
    },
    export_to_single_pdf: function (elm) {
        let kode = $("#kode_realisasi").val();
        let $elm = $(elm);
        let baseurl = $elm.data('baseurl');
        var url = baseurl + 'realisasi_pengajuan/export_pdf?kode=' + kode;

        window.open(url, '_blank');
    },
    approve: function (btn, event) {

        const kode = $('#kode_realisasi').val();

        bootbox.confirm("Yakin ingin meng-approve data ini ?", function (result) {
            if (result) {
                $.ajax({
                    url: SITE_URL + 'realisasi_pengajuan/approve', // Ganti sesuai URL controller kamu
                    type: 'POST',
                    data: { kode: kode },
                    dataType: 'json',
                    beforeSend: function () {
                        message.loadingProses("Memproses approval...");
                    },
                    success: function (response) {
                        message.closeLoading();

                        if (response.is_valid) {
                            toastr.success("Data berhasil di-approve!");
                            setTimeout(function () {
                                window.location.href = "../realisasi_pengajuan";
                            }, 3000);
                        } else {
                            bootbox.alert("Gagal approve: " + response.error_message);
                        }
                    },
                    error: function () {
                        message.closeLoading();
                        bootbox.alert("Terjadi kesalahan saat memproses data.");
                    }
                });
            }
        });
    },
    DeleteReject: function (btn) {
        const id = $('#kode_realisasi').val();

        if (!id) {
            alert('ID tidak ditemukan!');
            return;
        }

        if (confirm("Yakin ingin melepas approval?")) {
            $.ajax({
                url: SITE_URL + 'realisasi_pengajuan/lepas_approve', // Ganti dengan URL sesuai routes kamu
                method: 'POST',
                data: { id: id },
                dataType: 'json',
                success: function (response) {
                    if (response.status === true) {
                        toastr.success('Approval berhasil dilepas!');
                        setTimeout(function () {
                            window.location.href = SITE_URL + "list_pengajuan_sewa";
                        }, 3000);
                    } else {
                        toastr.warning('Gagal melepas approval: ' + response.message);
                    }
                },
                error: function (xhr, status, error) {
                    toastr.warning('Terjadi kesalahan: ' + error);
                }
            });
        }
    }


}

$(document).ready(function () {
    //  $('#tb_detail').on('change', '.select-item', function () {
    //     const selected = $(this).find('option:selected');
    //     const jenisPengajuan = $('#jenis_transaksi').val();
    //     const row = $(this).closest("tr");
    //     console.log(selected);

    //     let biaya = 0;

    //     console.log(selected.data);
    //     if (jenisPengajuan === 'LEMBUR') {
    //         biaya = selected.data('kerja');
    //     } else if (jenisPengajuan === 'LIBUR') {
    //         biaya = selected.data('libur');
    //     } else {
    //         biaya = selected.data('kerja');
    //     }

    //     row.find("td:eq(6)").find("input").val(biaya.toString().replace(/\./g, ''));
    // });
});

