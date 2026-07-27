let ps = {

    // addrow: (button, event) => {

    //     event.preventDefault();

    //     let tableBody = button.closest('table').querySelector('tbody');
    //     let optionsHTML = button.closest('table').querySelector('select').innerHTML;
    //     let newRow = document.createElement('tr');

    //     newRow.innerHTML = `
    //         <td>
    //             <select class="select-item" style="width: 100%;">
    //                 <option disabled selected> Pilih Item </option>
    //                 ${optionsHTML}
    //             </select>
    //         </td>
    //         <td><input type="number" class="form-control form-control-sm"></td>
    //         <td><input type="time" class="form-control form-control-sm"></td>
    //         <td><input type="time" class="form-control form-control-sm" onchange="ps.getDurasi(this, event)"></td>
    //         <td><input type="text" class="form-control form-control-sm" style="width:120px"></td>
    //         <td><input type="number" class="form-control form-control-sm"></td>
    //         <td><input type="text" class="form-control form-control-sm"></td>
    //         <td style="text-align:center;">
    //             <button class="btn btn-danger btn-sm" onclick="ps.removerow(this, event)">
    //                 <span class="fa fa-trash"></span>
    //             </button>
    //         </td>
    //     `;

    //     tableBody.appendChild(newRow);

    //     ps.selectRefresh();
    // },

    // addrow: function (elm) {
    // 	var tr = $(elm).closest('tr');
    // 	var tr_clone = $(tr).clone();

    // 	$(tr_clone).find('input, select').val('');
    // 	$(tr_clone).find('input.tgl_kirim')
    // 	.attr('id', '')
    // 	.removeClass('hasDatepicker')
    // 	.removeData('datepicker')
    // 	.unbind();
    // 	$(tr_clone).find('.tb_detail .select-item').removeClass('select2-hidden-accessible');
    // 	$(tr_clone).find('.tb_detail .select-item').removeAttr('data-select2-id');
    // 	$(tr_clone).find('.select2').last().remove();
    // 	$(tr).after(tr_clone);
    // 	ps.selectRefresh();
    // },

    addrow: function (elm) {
        var tr = $(elm).closest('tr');
        var tr_clone = $(tr).clone();

        $(tr_clone).find('input, select').val('');
        $(tr_clone).find('input.tgl_kirim')
            .attr('id', '')
            .removeClass('hasDatepicker')
            .removeData('datepicker')
            .unbind();

        $(tr_clone).find('.tb_detail .select-item')

            .removeClass('select2-hidden-accessible')
            .removeAttr('data-select2-id');

        $(tr_clone).find('.select2').last().remove();

        $(tr_clone).find('button')
            .removeClass('btn-primary')
            .addClass('btn-danger')
            .attr('onclick', 'ps.removerow(this, event)')
            .html('<span class="fa fa-trash"></span>');
        $(tr).after(tr_clone);

        ps.selectRefresh();
    },




    selectRefresh: function () {
        $('.tb_detail .select-item').each(function () {
            if ($(this).data('select2')) {
                $(this).select2('destroy');
            }
        });

        $('.tb_detail .select-item').select2({
            // tags: true,
            placeholder: "Pilih Item",
            // allowClear: true,
            // width: '100%'

        });
        $('.select-item').on('select2:open', function () {
            setTimeout(function () {
                document.querySelector('.select2-container--open .select2-search__field').focus();
            }, 10);
        });
    },


    removerow: (button, event) => {
        event.preventDefault();
        $(button).closest('tr').remove();
    },

    // getDurasi: (elm, e) => {
    //     let awal = $(elm).closest("tr").find("td:eq(2)").find("input").val();
    //     let akhir = $(elm).val();
    //     let today = new Date().toISOString().split("T")[0];
    //     let awalDate = new Date(`${today}T${awal}:00`); 
    //     let akhirDate = new Date(`${today}T${akhir}:00`);

    //     if (isNaN(awalDate) || isNaN(akhirDate)) {
    //         console.error("Format waktu tidak valid.");
    //     } else {
    //         let durasi = akhirDate - awalDate;

    //         let durasiMenit = Math.floor(durasi / (1000 * 60));
    //         let durasiJam = Math.floor(durasiMenit / 60); // Menghitung jam
    //         let durasiMenitSisa = durasiMenit % 60; // Menghitung sisa menit

    //         // console.log({ awal, akhir });
    //         // console.log(`Durasi dalam menit: ${durasiMenit}`);
    //         let drs_waktu = durasiJam  + ' Jam ' +durasiMenitSisa + ' Mnt';
    //         $(elm).closest("tr").find("td:eq(4)").find("input").val(drs_waktu);

    //         ps.getTotal($(elm),drs_waktu);
    //         console.log(drs_waktu)
    //     }

    // },

    // getDurasi: (elm, e) => {
    //     let awal = $(elm).closest("tr").find("td:eq(2)").find("input").val();
    //     let akhir = $(elm).val();
    //     let today = new Date().toISOString().split("T")[0];

    //     function convertTo24Hour(time) {
    //         const [jamMenit, ampm] = time.split(" ");
    //         let [jam, menit] = jamMenit.split(":").map(Number);
    //         if (ampm === "PM" && jam < 12) jam += 12;
    //         if (ampm === "AM" && jam === 12) jam = 0;
    //         return `${jam.toString().padStart(2, '0')}:${menit.toString().padStart(2, '0')}`;
    //     }

    //     let awal24 = convertTo24Hour(awal);
    //     let akhir24 = convertTo24Hour(akhir);
    //     let awalDate = new Date(`${today}T${awal24}:00`);
    //     let akhirDate = new Date(`${today}T${akhir24}:00`);

    //     if (isNaN(awalDate) || isNaN(akhirDate)) {
    //         console.error("Format waktu tidak valid.");
    //     } else {
    //         let durasi = akhirDate - awalDate;
    //         let durasiMenit = Math.floor(durasi / (1000 * 60));
    //         let durasiJam = Math.floor(durasiMenit / 60);
    //         let durasiMenitSisa = durasiMenit % 60;

    //         let drs_waktu = durasiJam + ' Jam ' + durasiMenitSisa + ' Mnt';
    //         $(elm).closest("tr").find("td:eq(4)").find("input").val(drs_waktu);



    //         // ----------Config Durasi-------------

    //         let time = $(elm).closest('tr').find('td:eq(0)').find('select').find('option:selected').attr('durasi_sewa');

    //         console.log(time)

    //         let totalMenit = durasiJam * time + durasiMenitSisa;
    //         if (time == 120 && totalMenit < time) {
    //             toastr.info("Minimal sewa harus 2 jam");
    //             $("#btn-config").attr("disabled", "disabled");
    //         } else if (time == 60 && totalMenit < time) {
    //             toastr.info("Minimal sewa harus 1 jam");
    //             $("#btn-config").attr("disabled", "disabled");
    //         } else {
    //             $("#btn-config").removeAttr("disabled");
    //         }

    //         // ----------Config Durasi-------------

    //         ps.getTotal($(elm), drs_waktu);

    //     }
    //     ps.hitungTotal()
    // },

    getDurasi: (elm, e) => {
        const tr = $(elm).closest("tr");
        let awal = tr.find("td:eq(2)").find("input").val();
        let akhir = tr.find("td:eq(3)").find("input").val();

        let today = new Date().toISOString().split("T")[0];

        // Cek jika input kosong
        if (!awal || !akhir) {
            console.warn("Jam awal atau akhir kosong");
            return;
        }

        // Jika pakai <input type="time"> → 24 jam, jadi tidak perlu convert
        let awal24 = awal;
        let akhir24 = akhir;

        // Convert ke Date
        let awalDate = new Date(`${today}T${awal24}`);
        let akhirDate = new Date(`${today}T${akhir24}`);

        if (isNaN(awalDate) || isNaN(akhirDate)) {
            console.error("Format waktu tidak valid.");
            return;
        }

        if (awalDate >= akhirDate) {
            toastr.warning("Jam akhir harus lebih besar dari jam awal");
            return;
        }

        // Hitung durasi dalam menit
        let durasi = akhirDate - awalDate;
        let durasiMenit = Math.floor(durasi / (1000 * 60));
        let durasiJam = Math.floor(durasiMenit / 60);
        let durasiMenitSisa = durasiMenit % 60;

        // Tampilkan durasi ke input durasi
        let drs_waktu = durasiJam + ' Jam ' + durasiMenitSisa + ' Mnt';
        tr.find("td:eq(4)").find("input").val(drs_waktu);

        // ----------Config Minimal Durasi-------------
        let durasiSewaPerUnit = parseInt(
            tr.find('td:eq(0)').find('select').find('option:selected').attr('durasi_sewa')
        ) || 60; // default 60 menit

        let totalMenit = durasiJam * 60 + durasiMenitSisa;

        if (durasiSewaPerUnit === 120 && totalMenit < 120) {
            toastr.info("Minimal sewa harus 2 jam");
            $("#btn-config").attr("disabled", "disabled");
        } else if (durasiSewaPerUnit === 60 && totalMenit < 60) {
            toastr.info("Minimal sewa harus 1 jam");
            $("#btn-config").attr("disabled", "disabled");
        } else {
            $("#btn-config").removeAttr("disabled");
        }

        // Hitung total biaya
        ps.getTotal($(elm), drs_waktu);
        ps.hitungTotal();
    },

    simpanData: (elm, e) => {

        let header = {
            kode_pengajuan: $("#kode_pengajuan").val(),
            jenis_transaksi: $("#jenis_transaksi").val(),
            nama_pemohon: $("#nama_pemohon").val(),
            nik: $("#nik").val(),
            perusahaan: $("#perusahaan").val(),
            unit: $("#unit").val(),
            departemen: $("#departemen").val(),
            nama_jabatan: $("#nama_jabatan").val(),
            tgl_pengajuan: $("#tgl_pengajuan").val(),
            cost_center: $("#cost_center").val(),
        }

        let detail = [];

        $("#tb_detail").find("tbody .baris-item").each(function () {
            let tampung = {
                item: $(this).find("td:eq(0)").find("select option:selected").val(),
                jumlah: $(this).find("td:eq(1)").find("input").val(),
                jam_awal: $(this).find("td:eq(2)").find("input").val(),
                jam_akhir: $(this).find("td:eq(3)").find("input").val(),
                durasi: $(this).find("td:eq(4)").find("input").val(),
                biaya: $(this).find("td:eq(5)").find("input").val(),
                total: $(this).find("td:eq(6)").find("input").val(),
                keterangan: $(this).find("td:eq(7)").find("input").val(),
            }

            detail.push(tampung)
        })

        // console.log(detail);
        // return false;

        params = {
            header: header,
            detail: detail,
        }

        $.ajax({
            url: 'pengajuan_sewa/simpanData',
            data: params,
            type: 'POST',
            dataType: 'JSON',
            beforeSend: function () {
                message.loadingProses("Sedang proses simpan, harap tunggu ......");
            },
            success: function (data) {
                message.closeLoading();
                if (data.is_valid == true) {
                    toastr.success("Berhasil simpan data");
                    setTimeout(function () {
                        window.location.assign("pengajuan_sewa");
                    }, 3000);
                }
            },
        });



    },

    getReadyItem: (elm, e) => {
        let params = {
            tgl_pengajuan: $(elm).val(),
        };
        $.ajax({
            url: 'pengajuan_sewa/getReadyItem',
            data: params,
            type: 'POST',
            dataType: 'json',
            beforeSend: function () {
                message.loadingProses("Sedang proses load data, harap tunggu ......");
            },
            success: function (html) {

                message.closeLoading();
                const dropdown = $(".select-item");
                dropdown.empty();

                console.log(html)

                if (html.items && html.items.length > 0) {
                    html.items.forEach(item => {
                        const option = `<option biaya="${item.BIAYA}" value="${item.KODEITEM}">${item.NAMAITEM}</option>`;
                        dropdown.append(option);
                    });
                } else {
                    dropdown.append('<option value="">Tidak ada data tersedia</option>');
                }
            },
            error: function () {
                message.error("Terjadi kesalahan saat memuat data.");
            },
        });
    },


    getBiaya: (elm) => {

        let biaya = $(elm).find('option:selected').attr('biaya');

        $(elm).closest("tr").find("td:eq(05)").find("input").val(biaya.replace(/\./g, ''));
        // console.log(biaya.replace(/\./g, ''))
        ps.hitungTotal()
    },

    // getTotal: (elm, waktu) => {
    //     // console.log(waktu);
    //     let biayaPerJam = parseInt($("#biaya").val().replace(/[^0-9]/g, '')) || 0;

    //     let jam = 0, menit = 0;
    //     let jamMatch = waktu.match(/(\d+)\s*Jam/);
    //     let menitMatch = waktu.match(/(\d+)\s*Mnt/);

    //     if (jamMatch) {
    //         jam = parseInt(jamMatch[1]);
    //     }
    //     if (menitMatch) {
    //         menit = parseInt(menitMatch[1]);
    //     }

    //     let total = (jam * biayaPerJam) + ((menit / 60) * biayaPerJam);
    //     total = Math.round(total);

    //     //$("#total_biaya").val(total);
    // 	elm.closest("tr").find("td:eq(6)").find('input').val(total);

    //     // console.log("Total biaya: Rp " + total.toLocaleString());
    //     // return total;
    // },

    // getTotal: (elm, waktu) => {
    //     let biayaPerJam = parseInt(elm.closest("tr").find("td:eq(5)").find("input").val().replace(/[^0-9]/g, '')) || 0;

    //     let jam = 0, menit = 0;
    //     let jamMatch = waktu.match(/(\d+)\s*Jam/);
    //     let menitMatch = waktu.match(/(\d+)\s*Mnt/);

    //     if (jamMatch) jam = parseInt(jamMatch[1]);
    //     if (menitMatch) menit = parseInt(menitMatch[1]);

    //     let total = (jam * biayaPerJam) + ((menit / 60) * biayaPerJam);
    //     total = Math.round(total);

    //     elm.closest("tr").find("td:eq(6)").find('input').val(total);
    //     ps.hitungTotal()

    // },
    getTotal: (elm, waktu) => {
        let jenis = $('#jenis_transaksi').val(); // Ambil jenis transaksi
        let biayaPerJam = parseInt(
            elm.closest("tr").find("td:eq(5)").find("input").val().replace(/[^0-9]/g, '')
        ) || 0;

        let jam = 0, menit = 0;

        // Ambil jam & menit dari teks seperti: "2 Jam 20 Mnt"
        let jamMatch = waktu.match(/(\d+)\s*Jam/i);
        let menitMatch = waktu.match(/(\d+)\s*Mnt/i);

        if (jamMatch) jam = parseInt(jamMatch[1]);
        if (menitMatch) menit = parseInt(menitMatch[1]);

        // Pembulatan menit ke jam


        let total = 0;

        if (jenis == 'LEMBUR') {
            if (menit > 0 && menit <= 30) {
                jam += 0.5;
            } else if (menit > 30) {
                jam += 1;
            }
            // Jika jenis lembur, semua dihitung sebagai lembur
            total = Math.round(jam * biayaPerJam);
        } else {
            total = (jam * biayaPerJam) + ((menit / 60) * biayaPerJam);
            total = Math.round(total);
            console.log("hasil " + total)
        }

        // Set nilai ke input di kolom total
        elm.closest("tr").find("td:eq(6)").find('input').val(total);

        ps.hitungTotal(); // Update total keseluruhan
    },
    hitungTotal: () => {
        let totalSemua = 0;

        $('.baris-item').each(function () {
            let total = parseFloat($(this).find('.total_biaya').val()) || 0;

            // Akumulasi total dari setiap baris
            totalSemua += total;
        });

        // Update ke kolom total keseluruhan
        $('#total_keseluruhan').val(totalSemua.toLocaleString('id-ID'));
    },
    reload: () => {
        console.log("jenis transaksi");
        ps.getDurasi($('table tbody tr'));
    }

}

$(document).ready(function () {
    ps.selectRefresh();

    $('#tb_riwayat').DataTable({
        lengthChange: false,
        pageLength: 10,
        info: false,
        language: {
            emptyTable: "Tidak ada data"
        },
        oLanguage: {
            sSearch: "Cari Data",
        }
    });

    $('#jenis_transaksi').on('change', function () {
        console.log("Jenis transaksi berubah");

        // Ulangi proses getDurasi pada setiap baris jika jam_awal dan jam_akhir terisi
        $('#tb_detail tbody tr.baris-item').each(function () {

            const row = $(this);

            const jamAwal = row.find('td:eq(2)').find('input').val();
            const jamAkhir = row.find('td:eq(3)').find('input').val();

            console.log("jamAwalnya " + jamAwal + "Jam Akkhir " + jamAkhir);
            return false;
            if (!jamAwal || !jamAkhir) return;

            // Panggil ulang getDurasi untuk hitung ulang biaya, durasi, dll
            ps.getDurasi(row.find('td:eq(2)').find('input'), null);
        });
    });


});



