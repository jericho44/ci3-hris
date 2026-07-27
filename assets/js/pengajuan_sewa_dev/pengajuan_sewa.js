const url = "http://192.168.100.40/program-tds/";

let ps = {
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

        // Nonaktifkan hanya select-item dan jamAwal
        $(tr_clone).find('.select-item, .jamAwal, .jamAkhir').prop('disabled', true);




        // $(tr_clone).find('button')
        //     .removeClass('btn-primary')
        //     .addClass('btn-danger')
        //     .attr('onclick', 'ps.removerow(this, event)')
        //     .html('<span class="fa fa-trash"></span>');

        const tdAksi = $(tr_clone).find('td:last-child');
        tdAksi.empty();

        // Buat tombol hapus
        const tombolHapus = $('<button class="btn btn-danger btn-sm mr-1" onclick="ps.removerow(this, event)"><span class="fa fa-trash"></span></button>');
        tdAksi.append(tombolHapus);

        // (Opsional) Tambahkan tombol tambah jika perlu
        const tombolTambah = $('<button class="btn btn-primary btn-sm" onclick="ps.addrow(this, event)"><span class="fa fa-plus"></span></button>');
        tdAksi.append(tombolTambah);
        // Tambahkan kedua tombol ke kolom aksi
        tdAksi.append(tombolHapus)

        // Pastikan id input yang duplikat dihapus
        $(tr_clone).find('[id]').removeAttr('id');

        // Hapus class penanda split jika bukan split
        $(tr_clone).removeClass('split-lembur');

        $(tr).after(tr_clone);

        ps.selectRefresh();
    },

    removerow: function (elm, e) {
        const jumlahBaris = $('#tb_detail tbody tr').length;

        if (jumlahBaris <= 2) {
            toastr.info('Minimal harus ada 1 baris.');
            return;
        }
        $(elm).closest('tr').remove();
        ps.hitungTotal();
    },

    selectRefresh: function () {
        $('.tb_detail .select-item').each(function () {
            if ($(this).data('select2')) {
                $(this).select2('destroy');
            }
        });

        $('.tb_detail .select-item').select2({
            placeholder: "Pilih Item",
        });

        $('.select-item').on('select2:open', function () {
            setTimeout(function () {
                document.querySelector('.select2-container--open .select2-search__field').focus();
            }, 10);
        });
    },


    // getDurasi: (elm, e) => {
    //     let awal = $(elm).closest("tr").find("td:eq(3)").find("input").val();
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
    //         $(elm).closest("tr").find("td:eq(5)").find("input").val(drs_waktu);

    //         ps.getTotal($(elm),drs_waktu);
    //         console.log(drs_waktu)
    //     }

    // },

    // getDurasi: (elm, e) => {
    //     let awal = $(elm).closest("tr").find("td:eq(3)").find("input").val();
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
    //         $(elm).closest("tr").find("td:eq(5)").find("input").val(drs_waktu);



    //         // ----------Config Durasi-------------

    //         let time = $(elm).closest('tr').find('td:eq(1)').find('select').find('option:selected').attr('durasi_sewa');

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

    getDurasi: (elm) => {
        const tr = $(elm).closest("tr");
        const awal = tr.find("td:eq(3)").find("input").val();
        const akhir = tr.find("td:eq(4)").find("input").val();
        const today = new Date().toISOString().split("T")[0];
        const batasLembur = new Date(`${today}T18:00`);

        // Validasi input jam
        if (!awal || !akhir || awal.length < 5 || akhir.length < 5) return;

        const awalDate = new Date(`${today}T${awal}`);
        const akhirDate = new Date(`${today}T${akhir}`);

        if (isNaN(awalDate) || isNaN(akhirDate) || awalDate >= akhirDate) {
            toastr.warning("Jam tidak valid.");

            return;
        }

        // Lewati jika ini baris split
        if (tr.hasClass("split-lembur")) return;

        // Hitung total durasi kerja (sebelum validasi jam 18.00)
        const totalMenit = (akhirDate - awalDate) / 60000;
        const jam = Math.floor(totalMenit / 60);
        const menit = totalMenit % 60;
        const durasiText = `${jam} Jam ${menit} Mnt`;

        // ---------- Validasi Minimal Durasi -------------
        const selectedOption = tr.find("td:eq(1)").find("select").find("option:selected");
        const durasiSewaPerUnit = parseInt(selectedOption.attr("durasi_sewa")) || 60;

        if (durasiSewaPerUnit === 120 && totalMenit < 120) {
            toastr.info("Minimal sewa harus 2 jam");
            $("#btn-config").attr("disabled", "disabled");
            return;
        } else if (durasiSewaPerUnit === 60 && totalMenit < 60) {
            toastr.info("Minimal sewa harus 1 jam");
            $("#btn-config").attr("disabled", "disabled");
            return;
        } else {
            $("#btn-config").removeAttr("disabled");
        }

        //CEK TANGGAL APAKAH MERAH
        let libur = 0;

        const tgl = tr.find("td:eq(0)").find("input").val();


        $.ajax({
            url: url + 'pengajuan_sewa/cek_libur',
            type: 'POST',
            data: { tanggal: tgl },
            dataType: 'json',
            success: function (res) {
                if (res.status == 'libur') {
                    // ----------------- Jika tidak lewat jam 18:00 -----------------
                    // Ambil select dan kode item dari kolom pertama
                    const selectItem = tr.find('td:eq(1) select');
                    const kodeItem = selectItem.val();

                    const lemburOption = selectItem.find(`option[value="${kodeItem}"]`);
                    const dataLibur = lemburOption.data('libur');

                    // Pastikan data-libur ada dan biaya valid
                    if (dataLibur !== undefined && dataLibur !== '') {
                        const biayaLemburNormal = parseInt(dataLibur.toString().replace(/[^0-9]/g, '')) || 0;

                        // Hitung durasi lembur dalam menit
                        const lemburDurasiMin = (akhirDate - awalDate) / 60000;
                        const lemburJam = Math.floor(lemburDurasiMin / 60);
                        const lemburMenit = lemburDurasiMin % 60;
                        const lemburDurasiText = `${lemburJam} Jam ${lemburMenit} Mnt`;

                        tr.find("td:eq(5)").find("input").val(lemburDurasiText);

                        let jam = 0, menit = 0;
                        let jamMatch = lemburDurasiText.match(/(\d+)\s*Jam/i);
                        let menitMatch = lemburDurasiText.match(/(\d+)\s*Mnt/i);
                        if (jamMatch) jam = parseInt(jamMatch[1]);
                        if (menitMatch) menit = parseInt(menitMatch[1]);

                        let total = 0;
                        // Baris lembur biasa
                        if (menit >= 15 && menit <= 30) {
                            jam += 0.5;
                        } else if (menit > 30) {
                            jam += 1;
                        }

                        total = Math.round(jam * biayaLemburNormal);


                        // Set biaya dan total lembur
                        tr.find("td:eq(6)").find("input").val(biayaLemburNormal);
                        tr.find("td:eq(7)").find("input").val(Math.round(total));

                    } else {
                        toastr.error("Tarif lembur tidak ditemukan atau tidak valid untuk item ini");
                    }


                    ps.hitungTotal();
                    ps.selectRefresh();
                }
                else {
                    // ----------------- Jika tidak lewat jam 18:00 -----------------
                    if (akhirDate <= batasLembur) {
                        tr.find("td:eq(5)").find("input").val(durasiText);
                        ps.getTotal($(elm), durasiText);
                        ps.hitungTotal();
                        return;
                    }
                    const kerjaEnd = "18:00";

                    // ----------------- Split waktu jika lewat jam 18:00 -----------------
                    const kerjaDurasiMin = (batasLembur - awalDate) / 60000;
                    const kerjaJam = Math.floor(kerjaDurasiMin / 60);
                    const kerjaMenit = kerjaDurasiMin % 60;
                    const kerjaDurasiText = `${kerjaJam} Jam ${kerjaMenit} Mnt`;

                    // (Lanjutkan split baris & hitung lembur kalau diperlukan...)
                    tr.find("td:eq(4)").find("input").val(kerjaEnd);
                    tr.find("td:eq(5)").find("input").val(kerjaDurasiText);
                    ps.getTotal(tr.find('td:eq(3)').find('input'), kerjaDurasiText);

                    // Clone baris dan tandai sebagai lembur
                    const newRow = tr.clone().removeClass("split-lembur").addClass("split-lembur");

                    // Hapus semua ID agar tidak bentrok
                    newRow.find('[id]').removeAttr('id');

                    // Reset dan bersihkan select2
                    newRow.find('.select-item')
                        .removeClass('select2-hidden-accessible')
                        .removeAttr('data-select2-id');
                    newRow.find('.select2-container').remove(); // Hapus container hasil select2

                    // Set jam awal dan akhir lembur
                    newRow.find("td:eq(3)").find("input").val(kerjaEnd);
                    newRow.find("td:eq(4)").find("input").val(akhir);

                    const lemburDurasiMin = (akhirDate - batasLembur) / 60000;
                    const lemburJam = Math.floor(lemburDurasiMin / 60);
                    const lemburMenit = lemburDurasiMin % 60;
                    const lemburDurasiText = `${lemburJam} Jam ${lemburMenit} Mnt`;
                    newRow.find("td:eq(5)").find("input").val(lemburDurasiText);
                    let biayaLembur = 0;
                    const biayaNormal = parseInt(tr.find("td:eq(6)").find("input").val()) || 0;
                    console.log(biayaNormal);
                    if (lemburDurasiMin >= 15 && lemburDurasiMin <= 30) {
                        biayaLembur = 0.5 * biayaNormal;
                    } else if (lemburDurasiMin > 30) {
                        biayaLembur = 1 * biayaNormal;
                    }
                    newRow.find("td:eq(6)").find("input").val(Math.round(biayaLembur));


                    // Set jam awal & akhir lembur
                    const kodeItem = tr.find('td:eq(1) select').val();
                    console.log("Kode item:", kodeItem);

                    // Clone baris, akses <select> pada baris baru
                    const selectSplit = newRow.find('td:eq(1) select');

                    // Pilih option lembur berdasarkan kodeItem dan jenis lembur
                    const lemburOption = selectSplit.find(`option[value="${kodeItem}"]`);
                    const dataLibur = lemburOption.data('libur');

                    // Pastikan data-libur ada dan biaya valid
                    if (dataLibur !== undefined && dataLibur !== '') {
                        selectSplit.val(lemburOption.val())
                        const biayaLemburNormal = parseInt(dataLibur.toString().replace(/[^0-9]/g, '')) || 0;

                        // Hitung biaya aktual berdasarkan durasi
                        let biayaLemburFinal = 0;
                        if (lemburDurasiMin >= 15 && lemburDurasiMin <= 30) {
                            biayaLemburFinal = 0.5 * biayaLemburNormal;
                        } else if (lemburDurasiMin > 30) {
                            biayaLemburFinal = 1 * biayaLemburNormal;
                        }

                        // Tampilkan biaya dasar di kolom biaya
                        newRow.find('td:eq(6)').find('input').val(biayaLemburNormal);

                        // Tampilkan total biaya lembur (sudah dibulatkan)
                        const totalLembur = Math.round(biayaLemburFinal);
                        console.log("Total biaya lembur:", totalLembur);
                        newRow.find('td:eq(7)').find('input').val(totalLembur);
                    } else {
                        toastr.error("Data tarif lembur tidak ditemukan untuk item ini");
                    }
                    tr.after(newRow);

                    // Jalankan ulang hitung total (opsional kalau sudah dilakukan di atas)
                    ps.getTotal(newRow.find("td:eq(3)").find("input"), lemburDurasiText);
                    ps.hitungTotal();
                    ps.selectRefresh();
                }
            }
        });
        // Hitung durasi lembur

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
        let isValid = true;
        $("#tb_detail").find("tbody .baris-item").each(function (index) {
            const rowNumber = index + 1;

            let tgl_detail = $(this).find("td:eq(0)").find("input").val();
            let item = $(this).find("td:eq(1)").find("select option:selected").val();
            let jumlah = $(this).find("td:eq(2)").find("input").val();
            let jam_awal = $(this).find("td:eq(3)").find("input").val();
            let jam_akhir = $(this).find("td:eq(4)").find("input").val();
            let durasi = $(this).find("td:eq(5)").find("input").val();
            let biaya = $(this).find("td:eq(6)").find("input").val();
            let total = $(this).find("td:eq(7)").find("input").val();
            let keterangan = $(this).find("td:eq(8)").find("input").val();

            // Validasi
            if (!tgl_detail) {
                toastr.warning(`Baris ${rowNumber}: Tanggal belum diisi!`);
                isValid = false;
                return false; // break loop
            }

            if (!item) {
                toastr.warning(`Baris ${rowNumber}: Item belum dipilih!`);
                isValid = false;
                return false;
            }

            if (!jumlah || isNaN(jumlah) || parseFloat(jumlah) <= 0) {
                toastr.warning(`Baris ${rowNumber}: Jumlah tidak valid!`);
                isValid = false;
                return false;
            }

            if (!jam_awal) {
                toastr.warning(`Baris ${rowNumber}: Jam awal belum diisi!`);
                isValid = false;
                return false;
            }

            if (!jam_akhir) {
                toastr.warning(`Baris ${rowNumber}: Jam akhir belum diisi!`);
                isValid = false;
                return false;
            }

            if (!durasi || parseInt(durasi) <= 0) {
                toastr.warning(`Baris ${rowNumber}: Durasi tidak valid!`);
                isValid = false;
                return false;
            }

            if (!biaya || isNaN(biaya)) {
                toastr.warning(`Baris ${rowNumber}: Biaya belum diisi atau tidak valid!`);
                isValid = false;
                return false;
            }

            if (!total || isNaN(total)) {
                toastr.warning(`Baris ${rowNumber}: Total belum diisi atau tidak valid!`);
                isValid = false;
                return false;
            }


            $('.baris-item').each(function (index) {
                const tr = $(this);
                const jamAwal = tr.find('.jamAwal').val(); // input jam awal
                const jamAkhir = tr.find('.jamAkhir').val(); // input jam akhir
                const kodeItem = tr.find('.select-item').val(); // kode item
                const tanggal = tr.find('.tgl_detail').val(); // tanggal pengajuan

                if (tr.hasClass("split-lembur")) return;
                $.ajax({
                    url: 'pengajuan_sewa/cekJamValid',
                    type: 'POST',
                    dataType: 'JSON',
                    async: false, // supaya blocking, validasi selesai sebelum lanjut
                    data: {
                        kode_item: kodeItem,
                        jam_awal: jamAwal,
                        jam_akhir: jamAkhir,
                        tanggal: tanggal
                    },
                    success: function (response) {

                        if (!response.is_valid) {
                            isValid = false;
                            toastr.warning(`Baris ${index + 1}: ${response.message}`);
                            // $("#btn-config").attr("disabled", "disabled");
                        }
                    }
                });
            });
            // Jika semua valid, push ke array
            detail.push({
                tgl_detail,
                item,
                jumlah,
                jam_awal,
                jam_akhir,
                durasi,
                biaya,
                total,
                keterangan
            });
        });

        // Stop proses jika tidak valid
        if (!isValid) {
            return;
        }
        // console.log(detail);
        // return false;

        params = {
            header: header,
            detail: detail,
        }
        // return false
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

        let jenis_transaksi =  $("#jenis_transaksi").val();

        let params = {
            tgl_pengajuan: $(elm).closest("tr").find("td:eq(0)").find("input").val(),
            item: $(elm).closest("tr").find("td:eq(1)").find("select").find("option:selected").val(),
            jam_akhir: $(elm).val(),
            jam_awal: $(elm).closest("tr").find("td:eq(3)").find("input").val(),
        };

        if (jenis_transaksi == 'SEWA RUANG' && $(elm).val() > "18.00") {
          console.log('here');
        }

        // console.log(params)
        // return false;
        $.ajax({
            url: 'pengajuan_sewa/getReadyItem',
            data: params,
            type: 'POST',
            dataType: 'json',
            beforeSend: function () {
                // message.loadingProses("Sedang proses load data, harap tunggu ......");
            },
            success: function (data) {
                // console.log(data)

                if (data.length > 0) {
                    // toastr.info("");
                    $(elm).closest("tr").find("td:eq(3)").find("input").val(null),
                        $(elm).closest("tr").find("td:eq(4)").find("input").val(null),
                        bootbox.alert('Item tersebut sudah dipakai pada tanggal dan jam yang sama. Silakan pilih item lain.');
                    $("#btn-config").attr("disabled", "disabled");
                }

                // message.closeLoading();
                // const dropdown = $(elm).closest("tr").find("td:eq(01)").find(".select-item");
                // dropdown.empty();

                // dropdown.append(`<option></option>`); // default kosong
                // if (data.items && data.items.length > 0) {
                //     data.items.forEach(item => {
                //         const option = `<option biaya="${item.BIAYA}" value="${item.KODEITEM}">${item.NAMAITEM}</option>`;
                //         dropdown.append(option);
                //     });
                // } else {
                //     dropdown.append('<option value="">Tidak ada data tersedia</option>');
                // }
            },

        });
    },


    getBiaya: (elm) => {
        let selected = $(elm).find('option:selected');

        let biaya = 0;
        // Ambil biaya dari atribut 'biaya'

        // Ambil nilai jam_awal dari kolom ke-3 (indeks 3)
        let jam_awal = $(elm).closest("tr").find("td:eq(3)").find("input").val();

        // Jika jam_awal dalam format jam (misal: '18:00' atau '18')
        let jam = parseInt(jam_awal.split(':')[0]); // Ambil angka jam saja

        // Jika jam lebih dari 18, ganti biaya dengan lembur
        if (jam >= 18) {
            biaya = selected.data('lembur') || '0';
            // console.log("oiiii" + biaya)
        } else {
            biaya = selected.data('kerja') || '0';
        }

        // Isi input pada kolom ke-5 (index 5) dengan biaya tanpa titik
        $(elm).closest("tr").find("td:eq(6)").find("input").val(biaya.toString().replace(/\./g, ''));

        // Hitung total
        ps.hitungTotal();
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
    // 	elm.closest("tr").find("td:eq(7)").find('input').val(total);

    //     // console.log("Total biaya: Rp " + total.toLocaleString());
    //     // return total;
    // },

    // getTotal: (elm, waktu) => {
    //     let biayaPerJam = parseInt(elm.closest("tr").find("td:eq(6)").find("input").val().replace(/[^0-9]/g, '')) || 0;

    //     let jam = 0, menit = 0;
    //     let jamMatch = waktu.match(/(\d+)\s*Jam/);
    //     let menitMatch = waktu.match(/(\d+)\s*Mnt/);

    //     if (jamMatch) jam = parseInt(jamMatch[1]);
    //     if (menitMatch) menit = parseInt(menitMatch[1]);

    //     let total = (jam * biayaPerJam) + ((menit / 60) * biayaPerJam);
    //     total = Math.round(total);

    //     elm.closest("tr").find("td:eq(7)").find('input').val(total);
    //     ps.hitungTotal()

    // },
    getTotal: (elm, waktu) => {
        let jenis = $('#jenis_transaksi').val();
        const tr = elm.closest("tr");
        const isSplitLembur = tr.hasClass("split-lembur");

        // Ambil biaya dari kolom input (sudah diset sebelumnya dari <option>)
        let biayaPerJam = parseInt(tr.find("td:eq(6)").find("input").val().replace(/[^0-9]/g, '')) || 0;

        let jam = 0, menit = 0;
        let jamMatch = waktu.match(/(\d+)\s*Jam/i);
        let menitMatch = waktu.match(/(\d+)\s*Mnt/i);
        if (jamMatch) jam = parseInt(jamMatch[1]);
        if (menitMatch) menit = parseInt(menitMatch[1]);

        let total = 0;
        if (jenis === 'LEMBUR') {

            // Baris lembur biasa
            if (menit >= 15 && menit <= 30) {
                jam += 0.5;
            } else if (menit > 30) {
                jam += 1;
            }

            total = Math.round(jam * biayaPerJam);
        } else {
            // Baris lembur biasa
            if (menit >= 15) {
                jam += 1;
            }
            // Untuk jenis sewa biasa
            total = (jam * biayaPerJam);
            total = Math.round(total);
        }



        // Set total biaya ke kolom input
        tr.find("td:eq(7)").find('input').val(total);

        // Hitung total keseluruhan
        ps.hitungTotal();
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


    $('#jenis_transaksi').on('change', function () {
        $('#tb_detail tbody tr.baris-item').each(function () {
            $(this).find('input, select').val('');
            $(this).find('.td-tarif').html(''); // kosongkan kolom tarif jika ada
        });

        let jenis = $('#jenis_transaksi').val();
        // console.log("jenisnya " + jenis)
        $.ajax({
            url: 'pengajuan_sewa/getItem',
            type: 'GET',
            data: { jenis_item: jenis }, // misal LEMBUR atau SEWA RUANG
            dataType: 'json',
            success: function (res) {
                $('#tb_detail tbody tr.baris-item').each(function () {
                    const selectItem = $(this).find('.select-item');
                    selectItem.empty().append('<option></option>');

                    // Kelompokkan data berdasarkan NAMAITEM
                    const grouped = {};
                    res.forEach(item => {
                        const nama = item.NAMAITEM;
                        if (!grouped[nama]) grouped[nama] = [];
                        grouped[nama].push(item);
                    });

                    // Buat option dari data yang telah dikelompokkan
                    $.each(grouped, function (nama, list) {
                        let kerja = 0, lembur = 0, libur = 0, kodeItem = '', durasi = 0;

                        list.forEach(v => {
                            kodeItem = v.KODEITEM;
                            durasi = v.durasi_sewa;

                            if (v.NAMATARIF === 'kerja' && v.FLAG_LEMBUR === null) {
                                kerja = v.BIAYA;
                            } else if (v.NAMATARIF === 'kerja' && v.FLAG_LEMBUR !== null) {
                                lembur = v.BIAYA;
                            } else if (v.NAMATARIF === 'libur' && v.FLAG_LEMBUR === null) {
                                libur = v.BIAYA;
                            }
                        });

                        selectItem.append(`
                        <option value="${kodeItem}"
                            durasi_sewa="${durasi}"
                            data-kerja="${kerja}"
                            data-lembur="${lembur}"
                            data-libur="${libur}">
                            ${nama}
                        </option>
                    `);
                    });

                    // Aktifkan select jika sebelumnya disabled
                    selectItem.prop('disabled', true);
                });
            },
            error: function () {
                alert('Gagal memuat data item');
            }
        });
    });


    $('#tb_detail').on('change', '.select-item', function () {
        const selected = $(this).find('option:selected');
        const jenisPengajuan = $('#jenis_transaksi').val();
        const row = $(this).closest("tr");

        const jamAwal = row.find("td:eq(3) input").val();
        const jamAkhir = row.find("td:eq(4) input").val();

        console.log("Jam Awal:", jamAwal);
        let biaya = 0;

        // Fungsi bantu untuk konversi jam ke format integer menit
        const convertToMinutes = (timeStr) => {
            const [h, m] = timeStr.split(':');
            return parseInt(h) * 60 + parseInt(m);
        };

         console.log("jenis nih bos" + jenisPengajuan);
        // Jika jam belum diisi
        if (!jamAwal && !jamAkhir) {
            if (jenisPengajuan === 'LEMBUR') {
                biaya = selected.data('kerja');
            } else if (jenisPengajuan === 'LIBUR') {
                biaya = selected.data('libur');
            } else {
                biaya = selected.data('kerja');
            }
            console.log(biaya);
            row.find("td:eq(6) input").val(biaya?.toString().replace(/\./g, '') ?? '');


        } else {

            if (jenisPengajuan === 'LEMBUR') {
                const jamAwalMenit = convertToMinutes(jamAwal);
                const batasMenit = convertToMinutes('18:00');

                if (jamAwalMenit < batasMenit) {
                    biaya = selected.data('kerja');
                } else {
                    biaya = selected.data('lembur');
                }

            } else if (jenisPengajuan === 'LIBUR') {
                biaya = selected.data('libur');
            } else {
                biaya = selected.data('kerja');
            }
            console.log(biaya);
            row.find("td:eq(6) input").val(biaya?.toString().replace(/\./g, '') ?? '');


            // Hitung total jika ada fungsi
            ps.getTotal(row.find("td:eq(3) input"), row.find("td:eq(5) input").val());
        }


        // Set nilai ke kolom biaya
    });

});



