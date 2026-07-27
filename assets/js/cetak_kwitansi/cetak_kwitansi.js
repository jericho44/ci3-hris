let ck = {


    getNamaBulan:(bulan) => {
        const namaBulan = {
        '01': 'Januari',
        '02': 'Februari',
        '03': 'Maret',
        '04': 'April',
        '05': 'Mei',
        '06': 'Juni',
        '07': 'Juli',
        '08': 'Agustus',
        '09': 'September',
        '10': 'Oktober',
        '11': 'November',
        '12': 'Desember'
        };

        return namaBulan[bulan] || 'Bulan tidak valid';
    },

    generateKwitansi: () => {


        let start = $("#startdate").val(); 
        let end = $("#enddate").val();     

        let periode = (start === end) ? ck.getNamaBulan(start) : ck.getNamaBulan(start) + ' - ' + ck.getNamaBulan(end);
        

        let params = {
            periode_awal : $("#startdate").val(),
            periode_akhir : $("#enddate").val(),
            kwitansi : $("#kwitansi").val(),
            unit : $("#unit").val(),
            unit_val : $("#unit").find("option:selected").attr("unit"),
            jenis : $("#jenis").val(),
            perusahaan : $("#perusahaan").val(),
            jenis : $("#jenis").val(),
            npwp : $("#npwp").val(),
            alamat : $("#alamat").val(),
            rekening : $("#rekening").val(),
            kode_faktur : $("#kode_faktur").val(),
            nomor_seri : $("#nomor_seri_pajak").val(),
            tgl_kwitansi : $("#tgl_kwitansi").val(),
            periode : periode,
        }

        let labelMap = {
            periode_awal: "Periode Awal",
            periode_akhir: "Periode Akhir",
            kwitansi: "Kwitansi",
            unit: "Unit",
            unit_val: "Unit (Val)",
            jenis: "Tipe Laporan",
            perusahaan: "Perusahaan",
            npwp: "NPWP",
            alamat: "Alamat",
            rekening: "Rekening",
            kode_faktur: "Kode Faktur",
            nomor_seri: "Nomor Seri Pajak",
            tgl_kwitansi: "Tanggal Kwitansi",
            periode: "Periode",
        };

        // Cek apakah ada nilai yang kosong
        for (const key in params) {
            if (!params[key]) {
                let label = labelMap[key] || key;
                toastr.info(`Kolom "${label}" tidak boleh kosong.`);
                return false;
            }
        }
        
        $.ajax({
            url: 'cetak_kwitansi/generateKwitansi',
            data: params,
            type: 'POST',
            dataType: 'html',
            beforeSend: function() {
                message.loadingProses("Proses Load Kwintansi");
            },
            success: function(html) {
                
                // const tempDiv = document.createElement("div");
                // tempDiv.innerHTML = html;
                // document.body.appendChild(tempDiv);
                // let meta                = tempDiv.querySelector('#kwitansi-meta');
                // let validasi_ada        = meta?.dataset.validasi === 'true';
                // let list_data_kosong    = meta?.dataset.kosong === 'true';

                // let isDisabled = validasi_ada || list_data_kosong;

                // console.log("Validasi:", validasi_ada);
                // console.log("Kosong:", list_data_kosong);
                // console.log("Disabled?", isDisabled);
                // document.body.removeChild(tempDiv);



                message.closeLoading();
                
                bootbox.dialog({
                    title: 'Generate kwitansi Bulan ' + periode,
                    message: html,
                    size: 'extra-large',
                    buttons: {
                        cancel: {
                            label: "Batal",
                            className: 'btn-danger',
                            callback: function(){
                                console.log('Custom cancel clicked');
                            }
                        },
                        ok: {
                            label: "Generate",
                            className: $('#valid').length ? 'btn-info disabled' : 'btn-info',
                            // className: 'btn-info',

                            callback: function(){
                                // if (isDisabled) return false; 

                                // let header ={
                                //     kwitansi : $("#kwitansi").html(),
                                //     perusahaan : $("#perusahaan").val(),
                                //     alamat : $("#alamat").val(),
                                //     rekening : $("#rekening").val(),
                                //     periode : periode,
                                // }

                               let detail = [];

                                $("#dtl_kwitansi").find("tbody tr").each(function() {
                                    let temp = {
                                        item : $(this).find("td:eq(0)").html(),       
                                        jumlah : $(this).find("td:eq(1)").html(),       
                                        jam_awal : $(this).find("td:eq(2)").html(), 
                                        jam_akhir : $(this).find("td:eq(3)").html(), 
                                        durasi : $(this).find("td:eq(4)").html(),       
                                        biaya : $(this).find("td:eq(5)").html(),       
                                        total_biaya : $(this).find("td:eq(6)").html(),  
                                        nik_pemohon : $(this).find("td:eq(7)").html(),       
                                        cost_center : $(this).find("td:eq(8)").html(),  
                                        tgl_pengajuan : $(this).find("td:eq(9)").html(),       
                                    }
                                    
                                    detail.push(temp);
                                });

                                let tampung = {
                                    header : params,
                                    detail :detail
                                } 

                                // console.log(tampung)
                                // return false;
                               ck.savekwitansi(tampung)
                            }
                        }
                    }
                });

                setTimeout(function () {
                //     $('.select2').select2({
                //         dropdownParent: $('.bootbox'),
                //         placeholder: "Pilih Data",
                //         allowClear: true
                //     });

                    $("#preview_kwitansi").html(params.kwitansi);
                    $("#preview_unit").html(params.unit_val);
                    $("#preview_perusahaan").html(params.perusahaan);
                    $("#preview_jenis").html(params.jenis);
                    $("#preview_npwp").html(params.npwp);
                    $("#preview_alamat").html(params.alamat);
                    $("#preview_rekening").html(params.rekening);
                    $("#preview_kode_faktur").html(params.kode_faktur);
                    $("#preview_nomor_seri_pajak").html(params.nomor_seri);
                }, 100);
            },
            
        });

    },


    savekwitansi: (params) =>{
        $.ajax({
            url: 'cetak_kwitansi/savekwitansi',
            data: params,
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function() {
                message.loadingProses("Proses menyimpan kwitansi");
            },
            success: function(data) {
                message.closeLoading(); 
                if (data.is_valid == true) {
                    toastr.success("Berhasil menyimpan kwitansi");
                    setTimeout(function(){
                        window.location.reload(true);
                    }, 3000);
                } else {
                    bootbox.alert('<b>ERROR : </b>' + data.error_message);
                }
            },
        });
    },

    getNoSeriAkhiran:(elm) => {
        let params = {
            kode_awal : $(elm).find("option:selected").attr("kode_awal"),
            kode_seri : $(elm).find("option:selected").val(),
        }

        $.ajax({
            url: 'cetak_kwitansi/getNoSeriAkhiran',
            data: params,
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function() {
                // message.loadingProses("Load Nomor Seri Pajak");
            },
            success: function(data) {
                // message.closeLoading(); 
         
                $('#seri_pajak_akhiran').empty().append('<option></option>');

                data.akhiran.forEach(function(item) {
                    let value = item.URUTSERI;
                    let text = item.URUTSERI;
                    $('#seri_pajak_akhiran').append(`<option value="${value}">${text}</option>`);
                });

                $('#seri_pajak_akhiran').select2({
                    placeholder: 'Pilih Nomor Seri',
                    allowClear: true
                });

                $("#nomor_seri_pajak").val(null);
               
            },
        });
    },

    getNomorSeriPajak: () => {
        let nomor = $("#seri_pajak_awalan").find("option:selected").attr("kode_awal").trim() + $("#format").html().trim() + $("#seri_pajak_akhiran").val().trim();
        $("#nomor_seri_pajak").val(nomor);
    },

    hapusData: (elm) => {

        bootbox.confirm({
            title: "Konfirmasi Hapus",
            message: "Yakin ingin menghapus data ini?",
            buttons: {
                cancel: {
                    label: '<i class="fa fa-times"></i> Batal',
                    className: 'btn-secondary'
                },
                confirm: {
                    label: '<i class="fa fa-check"></i> Ya, Hapus',
                    className: 'btn-danger'
                }
            },
            callback: function(result) {
                if (result) {
                    $.ajax({
                        url: 'cetak_kwitansi/hapusData',
                        data: {
                            kode_id : $(elm).attr("kode_id"),
                        },
                        type: 'POST',
                        dataType: 'JSON',
                        beforeSend: function() {
                            message.loadingProses("Proses menghapus data");
                        },
                        success: function(data) {
                            message.closeLoading(); 
                            if (data.success === 'success') {
                                toastr.info(data.message);
                                // bisa reload tabel atau halaman
                                setTimeout(() => {
                                    location.reload();
                                }, 1000);
                            } else {
                                toastr.error(data.message);
                            }
                        },
                        error: function() {
                            message.closeLoading();
                            toastr.error("Terjadi kesalahan saat menghapus data.");
                        }
                    });
                }
            }
        });
    },

    filterData: (elm, e) => {

        let params = {
            startdate : $("#startdate_filter").val(),
            enddate : $("#enddate_filter").val(),
        }

         $.ajax({
            url: 'cetak_kwitansi/filterData',
            data: params,
            type: 'POST',
            dataType: 'html',
            beforeSend: function() {
                message.loadingProses("Proses menghapus data");
            },
            success: function(data) {
                message.closeLoading(); 
                $(".generate-area").html(data)
            },
            
        });

    },
}


