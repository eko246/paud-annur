<?php
/**
 * Helper functions for PAUD AN-NUR system
 */

function getNamaBulan($bulan) {
    $bulanArray = [
        '01' => 'Januari',
        '02' => 'Februari',
        '03' => 'Maret',
        '04' => 'April',
        '05' => 'Mei',
        '06' => 'Juni',
        '07' => 'Juli',
        '08' => 'Agustus',
        '09' => 'September',
        '10' => 'Oktober',
        '11' => 'November',
        '12' => 'Desember'
    ];
    return $bulanArray[$bulan] ?? '';
}

function formatTanggal($tanggal) {
    if (empty($tanggal) || $tanggal == '0000-00-00') return '';
    $bulan = getNamaBulan(date('m', strtotime($tanggal)));
    return date('d', strtotime($tanggal)) . ' ' . $bulan . ' ' . date('Y', strtotime($tanggal));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function setFlashMessage($message, $type = 'success') {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
}

function showFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'] ?? 'success';
        echo "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>
                {$message}
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
    }
}

function getDevelopmentData($usia) {
    $data = [
        '2-3' => [
            'I' => [
                'title' => 'PERKEMBANGAN NILAI AGAMA DAN MORAL',
                'data' => [
                    1 => 'Mulai meniru gerakan doa sesuai dengan agamanya',
                    2 => 'Mulai memahami kapan mengucapkan salam, terima kasih, maaf, dsb'
                ]
            ],
            'II' => [
                'title' => 'PERKEMBANGAN FISIK MOTORIK',
                'sub' => [
                    'II.A' => [
                        'title' => 'MOTORIK KASAR',
                        'data' => [
                            1 => 'Berjalan sambil berjinjit',
                            2 => 'Melompat ke depan dan ke belakang dengan dua kaki',
                            3 => 'Melempar dan menangkap bola',
                            4 => 'Menari mengikuti irama',
                            5 => 'Naik-turun tangga atau tempat yang lebih tinggi/rendah dengan berpegangan'
                        ]
                    ],
                    'II.B' => [
                        'title' => 'MOTORIK HALUS',
                        'data' => [
                            1 => 'Meremas kertas atau kain dengan menggerakkan lima jari',
                            2 => 'Melipat kain/kertas meskipun belum rapi/lurus',
                            3 => 'Menggunting kertas tanpa pola',
                            4 => 'Koordinasi jari tangan cukup baik untuk memegang benda pipih seperti sikat gigi, sendok'
                        ]
                    ],
                    'II.C' => [
                        'title' => 'KESEHATAN DAN PERILAKU KESELAMATAN',
                        'data' => [
                            1 => 'Berat badan sesuai Tingkat usia',
                            2 => 'Tinggi badan sesuai Tingkat usia',
                            3 => 'Berat badan sesuai dengan standar tinggi badan',
                            4 => 'Lingkar kepala sesuai tingkat usia',
                            5 => 'Mencuci, membilas, dan mengelap ketika cuci tangan tanpa bantuan',
                            6 => 'Memberitahu orang dewasa bila sakit',
                            7 => 'Mencuci atau mengganti alat makan bila jatuh'
                        ]
                    ]
                ]
            ],
            'III' => [
                'title' => 'PERKEMBANGAN KOGNITIF',
                'sub' => [
                    'III.A' => [
                        'title' => 'BELAJAR DAN PEMECAHAN MASALAH',
                        'data' => [
                            1 => 'Melihat dan menyentuh benda yang ditunjukkan oleh orang',
                            2 => 'Meniru cara pemecahan orang dewasa atau teman',
                            3 => 'Konsentrasi dalam mengerjakan sesuatu tanpa bantuan orangtua',
                            4 => 'Mengeksplorasi sebab dan akibat',
                            5 => 'Mengikuti kebiasaan sehari-hari (mandi, makan, pergi ke sekolah)'
                        ]
                    ],
                    'III.B' => [
                        'title' => 'BERFIKIR LOGIS',
                        'data' => [
                            1 => 'Menyebut bagian-bagian suatu gambar seperti gambar wajah orang, mobil, binatang, dsb',
                            2 => 'Mengenal bagian-bagian tubuh (lima bagian)',
                            3 => 'Memahami konsep ukuran (besar-kecil, panjang-pendek)',
                            4 => 'Mengenal tiga macam bentuk (Δ, o, □)',
                            5 => 'Mulai mengenal pola',
                            6 => 'Memahami simbol angka dan maknanya'
                        ]
                    ],
                    'III.C' => [
                        'title' => 'BERFIKIR SIMBOLIS',
                        'data' => [
                            1 => 'Meniru perilaku orang lain dalam menggunakan barang',
                            2 => 'Memberikan nama atas karya yang dibuat',
                            3 => 'Melakukan aktivitas seperti kondisi nyata (misal: memegang gagang telepon)'
                        ]
                    ]
                ]
            ],
            'IV' => [
                'title' => 'PERKEMBANGAN BAHASA',
                'sub' => [
                    'IV.A' => [
                        'title' => 'MEMAHAMI BAHASA',
                        'data' => [
                            1 => 'Memainkan kata/suara yang didengar dan diucapkan berulang-ulang',
                            2 => 'Hafal beberapa lagu anak sederhana',
                            3 => 'Memahami cerita/dongeng sederhana',
                            4 => 'Memahami perintah sederhana seperti letakkan mainan di atas meja, ambil mainan dari dalam kotak'
                        ]
                    ],
                    'IV.B' => [
                        'title' => 'MENGUNGKAPKAN BAHASA',
                        'data' => [
                            1 => 'Menggunakan kata tanya dengan tepat (apa, siapa, bagaimana, mengapa, dimana)',
                            2 => 'Menggunakan 3 atau 4 kata untuk memenuhi kebutuhannya (misal, mau minum air putih)'
                        ]
                    ]
                ]
            ],
            'V' => [
                'title' => 'PERKEMBANGAN SOSIAL EMOSIONAL',
                'sub' => [
                    'V.A' => [
                        'title' => 'KESADARAN DIRI',
                        'data' => [
                            1 => 'Memberi salam setiap mau pergi',
                            2 => 'Memberi reaksi percaya pada orang dewasa',
                            3 => 'Menyatakan perasaan terhadap anak lain',
                            4 => 'Berbagi peran dalam suatu permainan (misal: menjadi dokter, perawat, pasien)'
                        ]
                    ],
                    'V.B' => [
                        'title' => 'TANGGUNG JAWAB DIRI DAN ORANG LAIN',
                        'data' => [
                            1 => 'Mulai bisa mengungkapkan ketika ingin buang air kecil dan buang air besar',
                            2 => 'Mulai memahami hak orang lain (harus antri, menunggu giliran)',
                            3 => 'Mulai menunjukkan sikap berbagi, membantu, bekerja bersama'
                        ]
                    ],
                    'V.C' => [
                        'title' => 'PERILAKU PROSOSIAL',
                        'data' => [
                            1 => 'Bermain secara kooperatif dalam kelompok',
                            2 => 'Peduli dengan orang lain (tersenyum, menanggapi bicara)',
                            3 => 'Membagi pengalaman yang benar dan salah pada orang lain',
                            4 => 'Bermain bersama berdasarkan aturan tertentu'
                        ]
                    ]
                ]
            ],
            'VI' => [
                'title' => 'PERKEMBANGAN SENI',
                'sub' => [
                    'VI.A' => [
                        'title' => 'ANAK MAMPU MEMBEDAKAN ANTARA BUNYI DAN SUARA',
                        'data' => [
                            1 => 'Memperhatikan dan mengenali suara yang bernyanyi atau berbicara'
                        ]
                    ],
                    'VI.B' => [
                        'title' => 'TERTARIK DENGAN KEGIATAN MUSIK, GERAKAN ORANG, HEWAN MAUPUN TUMBUHAN',
                        'data' => [
                            1 => 'Menyanyi sampai tuntas dengan irama yang benar (nyanyian pendek atau 4 bait)',
                            2 => 'Menyanyikan lebih dari 3 lagu dengan irama yang benar sampai tuntas (nyanyian pendek atau 4 bait)',
                            3 => 'Bersama teman-teman menyanyikan lagu',
                            4 => 'Bernyanyi mengikuti irama dengan bertepuk tangan atau menghentakkan kaki',
                            5 => 'Meniru gerakan berbagai binatang',
                            6 => 'Paham bila orang terdekatnya (ibu) menegur',
                            7 => 'Mencontoh gerakan orang lain',
                            8 => 'Bertepuk tangan sesuai irama'
                        ]
                    ],
                    'VI.C' => [
                        'title' => 'TERTARIK DENGAN KEGIATAN ATAU KARYA SENI',
                        'data' => [
                            1 => 'Menggambar benda-benda lebih spesifik',
                            2 => 'Mengamati dan membedakan benda di sekitarnya yang di dalam rumah'
                        ]
                    ]
                ]
            ]
        ],
        '3-4' => [
            'I' => [
                'title' => 'PERKEMBANGAN NILAI AGAMA DAN MORAL',
                'data' => [
                    1 => 'Mengetahui perilaku yang bertentangan meskipun belum selalu dilakukan seperti pemahaman perilaku baik-buruk, benar-salah, sopan-tidak sopan',
                    2 => 'Mengetahui arti kasih dan sayang kepada ciptaan Tuhan',
                    3 => 'Mulai meniru doa pendek sesuai dengan agamanya'
                ]
            ],
            'II' => [
                'title' => 'PERKEMBANGAN FISIK MOTORIK',
                'sub' => [
                    'II.A' => [
                        'title' => 'MOTORIK KASAR',
                        'data' => [
                            1 => 'Berlari sambil membawa sesuatu yang ringan (bola)',
                            2 => 'Naik-turun tangga atau tempat yang lebih tinggi dengan kaki bergantian',
                            3 => 'Meniti di atas papan yang cukup lebar',
                            4 => 'Melompat turun dari ketinggian kurang lebih 20 cm (di bawah tinggi lutut anak)',
                            5 => 'Meniru gerakan senam sederhana seperti menirukan gerakan pohon, kelinci melompat',
                            6 => 'Berdiri dengan satu kaki'
                        ]
                    ],
                    'II.B' => [
                        'title' => 'MOTORIK HALUS',
                        'data' => [
                            1 => 'Menuang air, pasir, atau biji-bijian ke dalam tempat penampung (mangkuk, ember)',
                            2 => 'Memasukkan benda kecil ke dalam botol (potongan lidi, kerikil, biji-bijian)',
                            3 => 'Meronce benda yang cukup besar',
                            4 => 'Menggunting kertas mengikuti pola garis lurus'
                        ]
                    ],
                    'II.C' => [
                        'title' => 'KESEHATAN DAN PERILAKU KESELAMATAN',
                        'data' => [
                            1 => 'Berat badan sesuai Tingkat usia',
                            2 => 'Tinggi badan sesuai Tingkat usia',
                            3 => 'Berat badan sesuai dengan standar tinggi badan',
                            4 => 'Lingkar kepala sesuai Tingkat usia',
                            5 => 'Membersihkan kotoran (ingus)',
                            6 => 'Menggosok gigi',
                            7 => 'Memahami arti warna lampu lalu lintas',
                            8 => 'Mengelap tangan dan muka sendiri',
                            9 => 'Memahami kalau berjalan di sebelah kiri'
                        ]
                    ]
                ]
            ],
            'III' => [
                'title' => 'PERKEMBANGAN KOGNITIF',
                'sub' => [
                    'III.A' => [
                        'title' => 'BELAJAR DAN PEMECAHAN MASALAH',
                        'data' => [
                            1 => 'Paham bila ada bagian yang hilang dari suatu pola gambar seperti pada gambar wajah orang matanya tidak ada, mobil ban copot, dsb',
                            2 => 'Menyebutkan berbagai nama makanan dan rasanya (garam, gula atau cabai)',
                            3 => 'Menyebutkan berbagai macam kegunaan dari benda',
                            4 => 'Memahami persamaan antara dua benda',
                            5 => 'Memahami perbedaan antara dua hal dari jenis yang sama seperti membedakan antara buah rambutan dan pisang; perbedaan antara ayam dan kucing',
                            6 => 'Bereksperimen dengan bahan menggunakan cara baru',
                            7 => 'Mengerjakan tugas sampai selesai',
                            8 => 'Menjawab apa yang akan terjadi selanjutnya dari berbagai kemungkinan',
                            9 => 'Menyebutkan bilangan angka 1-10'
                        ]
                    ],
                    'III.B' => [
                        'title' => 'BERPIKIR LOGIS',
                        'data' => [
                            1 => 'Menempatkan benda dalam urutan ukuran (paling kecil sampai paling besar)',
                            2 => 'Mulai mengikuti pola tepuk tangan',
                            3 => 'Mengenal konsep banyak dan sedikit',
                            4 => 'Mengenali alasan mengapa ada sesuatu yang tidak masuk dalam kelompok tertentu',
                            5 => 'Menjelaskan model/karya yang dibuatnya'
                        ]
                    ],
                    'III.C' => [
                        'title' => 'BERPIKIR SIMBOLIK',
                        'data' => [
                            1 => 'Menyebutkan peran dan tugasnya (misal, koki tugasnya memasak)',
                            2 => 'Menggambar atau membentuk sesuatu konstruksi yang mendeskripsikan sesuatu yang spesifik',
                            3 => 'Melakukan aktivitas bersama teman dengan terencana (bermain berkelompok dengan memainkan peran tertentu seperti yang telah direncanakan)'
                        ]
                    ]
                ]
            ],
            'IV' => [
                'title' => 'PERKEMBANGAN BAHASA',
                'sub' => [
                    'IV.A' => [
                        'title' => 'MEMAHAMI BAHASA',
                        'data' => [
                            1 => 'Pura-pura membaca cerita bergambar dalam buku dengan',
                            2 => 'Mulai memahami dua perintah yang diberikan bersamaan contoh ambil mainan di atas meja lalu berikan kepada ibu pengasuh atau pendidik'
                        ]
                    ],
                    'IV.B' => [
                        'title' => 'MENGUNGKAPKAN BAHASA',
                        'data' => [
                            1 => 'Mulai menyatakan keinginan dengan mengucapkan kalimat sederhana (6 kata)',
                            2 => 'Mulai menceritakan pengalaman yang dialami dengan cerita sederhana'
                        ]
                    ],
                ]
            ],
            'V' => [
                'title' => 'PERKEMBANGAN SOSIAL EMOSIONAL',
                'sub' => [
                    'V.A' => [
                        'title' => 'KESADARAN DIRI',
                        'data' => [
                            1 => 'Mengikuti aktivitas dalam suatu kegiatan besar (misal: piknik)',
                            2 => 'Meniru apa yang dilakukan orang dewasa',
                            3 => 'Bereaksi terhadap hal-hal yang tidak benar (marah bila diganggu)',                            
                            4 => 'Mengatakan perasaan secara verbal'
                        ]
                    ],
                    'V.B' => [
                        'title' => 'TANGGUNG JAWAB DIRI DAN ORANG LAIN',
                        'data' => [
                            1 => 'Mulai bisa melakukan buang air kecil tanpa bantuan',
                            2 => 'Bersabar menunggu giliran',
                            3 => 'Mulai menunjukkan sikap toleran sehingga dapat bekerja dalam kelompok',
                            4 => 'Mulai menghargai orang lain',
                            5 => 'Mulai menunjukkan ekspresi menyesal ketika melakukan kesalahan'
                        ]
                    ],
                    'V.C' => [
                        'title' => 'PERILAKU PROSOSIAL',
                        'data' => [
                            1 => 'Membangun kerjasama',
                            2 => 'Memahami adanya perbedaan perasaan (teman takut, saya tidak)',
                            3 => 'Meminjam dan meminjamkan mainan'
                        ]
                    ],
                ]
            ],  
            'VI' => [
                'title' => 'PERKEMBANGAN SENI',
                'sub' => [
                    'VI.A' => [
                        'title' => 'ANAK MAMPU MEMBEDAKAN ANTARA BUNYI DAN SUARA',
                        'data' => [
                            1 => 'Mengenali berbagai macam suara dari kendaraan',
                            2 => 'Meminta untuk diperdengarkan lagu favorit secara berulang'
                        ]
                    ],
                    'VI.B' => [
                        'title' => 'TERTARIK DENGAN KEGIATAN MUSIK, GERAKAN ORANG, HEWAN MAUPUN TUMBUHAN',
                        'data' => [
                            1 => 'Mendengarkan atau menyanyikan lagu',
                            2 => 'Menggerakkan tubuh sesuai irama',
                            3 => 'Meniru aktivitas orang baik secara langsung maupun melalui media (misal, cara minum/cara bicara/perilaku seperti ibu)',
                            4 => 'Bertepuk tangan dengan pola yang berirama (misalnya bertepuk tangan sambil mengikuti irama nyanyian)'
                        ]
                    ],
                    'VI.C' => [
                        'title' => 'TERTARIK DENGAN KEGIATAN ATAU KARYA SENI',
                        'data' => [
                            1 => 'Menggambar dengan menggunakan beragam media (cat air, spidol, alat menggambar) dan cara (seperti finger painting, cat air, dll)',
                            2 => 'Membentuk sesuatu dengan plastisin',
                            3 => 'Mengamati dan membedakan benda di sekitarnya yang di luar rumah'
                        ]
                    ],
                ]
            ],
        ],
        // --- DATA TAMBAHAN UNTUK 4-5 TAHUN ---
        '4-5' => [
            'I' => [
                'title' => 'PERKEMBANGAN NILAI AGAMA DAN MORAL',
                'data' => [
                    1 => 'Mengetahui sifat Tuhan sebagai pencipta, mengenal ciptaan-Nya',
                    2 => 'Menghargai diri sendiri, orang lain, dan lingkungan sebagai rasa syukur kepada Tuhan',
                    3 => 'Mengenal kegiatan beribadah sehari-hari',
                    4 => 'Melakukan kegiatan beribadah sehari-hari dengan tuntunan orang dewasa',
                    5 => 'Mengenal perilaku baik sebagai cerminan akhlak mulia',
                    6 => 'Menunjukkan perilaku santun sebagai cerminan akhlak mulia'
                ]
            ],
            'II' => [
                'title' => 'PERKEMBANGAN FISIK MOTORIK',
                'sub' => [
                    'II.A' => [
                        'title' => 'MOTORIK KASAR',
                        'data' => [
                            1 => 'Menirukan gerakan binatang, pohon tertiup angin, pesawat terbang, dsb',
                            2 => 'Melakukan gerakan menggantung (bergelayut)',
                            3 => 'Melakukan gerakan melompat, meloncat, dan berlari secara terkoordinasi',
                            4 => 'Melempar sesuatu secara terarah',
                            5 => 'Menangkap sesuatu secara tepat',
                            6 => 'Melakukan gerakan antisipasi',
                            7 => 'Menendang sesuatu secara terarah',
                            8 => 'Memanfaatkan alat permainan di luar kelas'
                        ]
                    ],
                    'II.B' => [
                        'title' => 'MOTORIK HALUS',
                        'data' => [
                            1 => 'Membuat garis vertikal, horizontal, lengkung kiri/kanan, miring kiri/kanan, dan lingkaran',
                            2 => 'Menjiplak bentuk',
                            3 => 'Mengkoordinaskan mata dan tangan untuk melakukan gerakan yang rumit',
                            4 => 'Melakukan gerakan manipulatif untuk menghasilkan suatu bentuk dengan menggunakan berbagai media',
                            5 => 'Mengekspresikan diri dengan berkarya seni menggunakan berbagai media',
                            6 => 'Mengontrol gerakan tangan yang menggunakan otot halus/menjumput, mengelus, mencolek, mengepal'
                        ]
                    ],
                    'II.C' => [
                        'title' => 'KESEHATAN DAN PERILAKU KESELAMATAN',
                        'data' => [
                            1 => 'Berat badan sesuai tingkat usia',
                            2 => 'Tinggi badan sesuai tingkat usia',
                            3 => 'Berat badan sesuai dengan standar tinggi badan',
                            4 => 'Lingkar kepala sesuai tingkat usia',
                            5 => 'Menggunakan toilet (penggunaan air, membersihkan diri) dengan bantuan minimal',
                            6 => 'Memahami berbagai alarm bahaya (kebakaran, banjir, gempa)',
                            7 => 'Mengenal rambu lalu lintas yang ada di jalan'
                        ]
                    ]
                ]
            ],
            'III' => [
                'title' => 'PERKEMBANGAN KOGNITIF',
                'sub' => [
                    'III.A' => [
                        'title' => 'BELAJAR DAN PEMECAHAN MASALAH',
                        'data' => [
                            1 => 'Mengenal benda berdasarkan fungsi (pisau untuk memotong, pensil untuk menulis)',
                            2 => 'Menggunakan benda-benda sebagai permainan simbolik (kursi sebagai mobil)',
                            3 => 'Mengenal konsep sederhana dalam kehidupan sehari-hari (gerimis, hujan, gelap, terang, temaram, dsb)',
                            4 => 'Mengetahui konsep banyak dan sedikit',
                            5 => 'Mengkreasikan sesuatu sesuai dengan idenya sendiri yang terkait dengan berbagai pemecahan masalah',
                            6 => 'Mengamati benda dan gejala dengan rasa ingin tahu',
                            7 => 'Mengenal pola kegiatan dan menyadari pentingnya waktu',
                            8 => 'Memahami posisi/kedudukan dalam keluarga, ruang, lingkungan sosial (misal: sebagai peserta didik/anak/teman)'
                        ]
                    ],
                    'III.B' => [
                        'title' => 'BERPIKIR LOGIS',
                        'data' => [
                            1 => 'Mengklasifikasikan benda berdasarkan fungsi, bentuk atau warna atau ukuran',
                            2 => 'Mengenal gejala sebab-akibat yang terkait dengan dirinya',
                            3 => 'Mengklasifikasikan benda ke dalam kelompok yang sama atau kelompok yang sejenis atau kelompok yang berpasangan dengan 2 variasi',
                            4 => 'Mengenal pola (misal, AB-AB dan ABC-ABC) dan mengulanginya',
                            5 => 'Mengurutkan benda berdasarkan 5 seriasi ukuran atau warna'
                        ]
                    ],
                    'III.C' => [
                        'title' => 'BERPIKIR SIMBOLIK',
                        'data' => [
                            1 => 'Membilang banyak benda satu sampai sepuluh',
                            2 => 'Mengenal konsep bilangan',
                            3 => 'Mengenal lambang bilangan',
                            4 => 'Mengenal lambang huruf'
                        ]
                    ]
                ]
            ],
            'IV' => [
                'title' => 'PERKEMBANGAN BAHASA',
                'sub' => [
                    'IV.A' => [
                        'title' => 'MEMAHAMI BAHASA',
                        'data' => [
                            1 => 'Menyimak perkataan orang lain (bahasa ibu atau bahasa lainnya)',
                            2 => 'Mengerti dua perintah yang diberikan bersamaan',
                            3 => 'Memahami cerita yang dibacakan',
                            4 => 'Mengenal perbendaharaan kata mengenai kata sifat (nakal, pelit, baik hati, berani, baik, jelek, dsb)',
                            5 => 'Mendengar dan membedakan bunyi-bunyian dalam Bahasa Indonesia (contoh, bunyi dan ucapan harus sama)'
                        ]
                    ],
                    'IV.B' => [
                        'title' => 'MENGUNGKAPKAN BAHASA',
                        'data' => [
                            1 => 'Mengulang kalimat sederhana',
                            2 => 'Bertanya dengan kalimat yang benar',
                            3 => 'Menjawab pertanyaan sesuai pertanyaan',
                            4 => 'Mengungkapkan perasaan dengan kata sifat (baik, senang, nakal, pelit, baik hati, berani, baik, jelek, dsb)',
                            5 => 'Menyebutkan kata-kata yang dikenal',
                            6 => 'Mengutarakan pendapat kepada orang lain',
                            7 => 'Menyatakan alasan terhadap sesuatu yang diinginkan atau ketidaksetujuan',
                            8 => 'Menceritakan kembali cerita/dongeng yang pernah didengar',
                            9 => 'Memperkaya perbendaharaan kata',
                            10 => 'Berpartisipasi dalam percakapan'
                        ]
                    ],
                    'IV.C' => [
                        'title' => 'KEAKSARAAN',
                        'data' => [
                            1 => 'Mengenal simbol-simbol',
                            2 => 'Mengenal suara-suara hewan/benda yang ada di sekitarnya',
                            3 => 'Membuat coretan yang bermakna',
                            4 => 'Meniru (menuliskan dan mengucapkan) huruf A-Z'
                        ]
                    ]
                ]
            ],
            'V' => [
                'title' => 'PERKEMBANGAN SOSIAL EMOSIONAL',
                'sub' => [
                    'V.A' => [
                        'title' => 'KESADARAN DIRI',
                        'data' => [
                            1 => 'Menunjukkan sikap mandiri dalam memilih kegiatan',
                            2 => 'Mengendalikan perasaan',
                            3 => 'Menunjukkan rasa percaya diri',
                            4 => 'Memahami peraturan dan disiplin',
                            5 => 'Memiliki sikap gigih (tidak mudah menyerah)',
                            6 => 'Bangga terhadap hasil karya sendiri'
                        ]
                    ],
                    'V.B' => [
                        'title' => 'RASA TANGGUNG JAWAB DIRI SENDIRI DAN ORANG LAIN',
                        'data' => [
                            1 => 'Menjaga diri sendiri dari lingkungannya',
                            2 => 'Menghargai keunggulan orang lain',
                            3 => 'Mau berbagi, menolong, dan membantu teman'
                        ]
                    ],
                    'V.C' => [
                        'title' => 'PERILAKU PROSOSIAL',
                        'data' => [
                            1 => 'Menunjukkan antusiasme dalam melakukan permainan kompetitif secara positif',
                            2 => 'Menaati aturan yang berlaku dalam suatu permainan',
                            3 => 'Menghargai orang lain',
                            4 => 'Menunjukkan rasa empati'
                        ]
                    ]
                ]
            ],
            'VI' => [
                'title' => 'PERKEMBANGAN SENI',
                'sub' => [
                    'VI.A' => [
                        'title' => 'ANAK MAMPU MENIKMATI BERBAGAI ALUNAN LAGU ATAU SUARA',
                        'data' => [
                            1 => 'Senang mendengarkan berbagai macam musik atau lagu kesukaannya',
                            2 => 'Memainkan alat musik/instrument/benda yang dapat membentuk irama yang teratur'
                        ]
                    ],
                    'VI.B' => [
                        'title' => 'TERTARIK DENGAN KEGIATAN SENI',
                        'data' => [
                            1 => 'Memilih jenis lagu yang disukai',
                            2 => 'Menyanyi sendiri',
                            3 => 'Menggunakan imajinasi untuk mencerminkan perasaan dalam sebuah peran',
                            4 => 'Membedakan peran fantasi dan kenyataan',
                            5 => 'Menggunakan dialog, perilaku, dan berbagai materi dalam menceritakan suatu cerita',
                            6 => 'Mengekspresikan gerakan dengan irama yang bervariasi',
                            7 => 'Menggambar objek di sekitarnya',
                            8 => 'Membentuk berdasarkan objek yang dilihatnya (mis. Dengan plastisin, tanah liat)',
                            9 => 'Mendeskripsikan sesuatu (seperti binatang) dengan ekspresif yang berirama (contoh, anak menceritakan gajah dengan gerak dan mimik tertentu)',
                            10 => 'Mengkombinasikan berbagai warna ketika menggambar atau mewarnai'
                        ]
                    ]
                ]
            ]
        ],
        // --- DATA TAMBAHAN UNTUK 5-6 TAHUN ---
        '5-6' => [
            'I' => [
                'title' => 'PERKEMBANGAN NILAI AGAMA DAN MORAL',
                'data' => [
                    1 => 'Mengenal agama yang dianut, penolong, sopan, hormat, sportif, dsb',
                    2 => 'Mengerjakan ibadah',
                    3 => 'Berprilaku jujur',
                    4 => 'Menjaga kebersihan diri dan lingkungan',
                    5 => 'Mengetahui hari besar agama',
                    6 => 'Menghormati (toleransi) agama orang lain'
                ]
            ],
            'II' => [
                'title' => 'PERKEMBANGAN FISIK MOTORIK',
                'sub' => [
                    'II.A' => [
                        'title' => 'MOTORIK KASAR',
                        'data' => [
                            1 => 'Melakukan gerakan tubuh secara terkoordinasi untuk melatih kelenturan, keseimbangan, dan kelincahan',
                            2 => 'Melakukan koordinasi gerakan mata-kaki-tangan-kepala dalam menirukan tarian atau senam',
                            3 => 'Melakukan permainan fisik dengan aturan',
                            4 => 'Terampil menggunakan tangan kanan dan kiri',
                            5 => 'Melakukan kegiatan kebersihan diri'
                        ]
                    ],
                    'II.B' => [
                        'title' => 'MOTORIK HALUS',
                        'data' => [
                            1 => 'Menggambar sesuai gagasannya berbagai media dan kegiatan',
                            2 => 'Meniru bentuk',
                            3 => 'Melakukan eksplorasi dengan',
                            4 => 'Menggunakan alat tulis dan alat makan dengan benar',
                            5 => 'Menggunting sesuai dengan pola',
                            6 => 'Menempel gambar dengan tepat',
                            7 => 'Mengekspresikan diri melalui gerakan menggambar secara rinci'
                        ]
                    ],
                    'II.C' => [
                        'title' => 'KESEHATAN DAN PERILAKU KESELAMATAN',
                        'data' => [
                            1 => 'Berat badan sesuai tingkat usia',
                            2 => 'Tinggi badan sesuai tingkat usia',
                            3 => 'Berat badan sesuai dengan standar tinggi badan',
                            4 => 'Lingkar kepala sesuai tingkat usia',
                            5 => 'Menutup hidung dan mulut (misal, ketika batuk dan bersin)',
                            6 => 'Membersihkan, dan membereskan tempat bermain',
                            7 => 'Mengetahui situasi yang membahayakan diri',
                            8 => 'Memahami tata cara menyebrang',
                            9 => 'Mengenal kebiasaan buruk bagi kesehatan (rokok, minuman keras)'
                        ]
                    ]
                ]
            ],
            'III' => [
                'title' => 'PERKEMBANGAN KOGNITIF',
                'sub' => [
                    'III.A' => [
                        'title' => 'BELAJAR DAN PEMECAHAN MASALAH',
                        'data' => [
                            1 => 'Menunjukkan aktivitas yang bersifat eksploratif dan menyelidik (seperti: apa yang terjadi ketika air ditumpahkan)',
                            2 => 'Memecahkan masalah sederhana dalam kehidupan sehari-hari dengan cara yang fleksibel dan diterima sosial',
                            3 => 'Menerapkan pengetahuan atau pengalaman dalam konteks yang baru',
                            4 => 'Menunjukkan sikap kreatif dalam menyelesaikan masalah (ide, gagasan di luar kebiasaan)'
                        ]
                    ],
                    'III.B' => [
                        'title' => 'BERFIKIR LOGIS',
                        'data' => [
                            1 => 'Mengenal perbedaan berdasarkan ukuran: “lebih dari”; “kurang dari”; dan “paling/ter”',
                            2 => 'Menunjukkan inisiatif dalam memilih tema permainan (seperti: “ayo kita bermain pura-pura seperti burung”)',
                            3 => 'Menyusun perencanaan kegiatan yang akan dilakukan',
                            4 => 'Mengenal sebab-akibat tentang lingkungannya (angin bertiup menyebabkan daun bergerak, air dapat menyebabkan sesuatu menjadi basah)',
                            5 => 'Mengklasifikasikan benda berdasarkan warna, bentuk, dan ukuran (3 variasi)',
                            6 => 'Mengklasifikasikan benda yang lebih banyak ke dalam kelompok yang sama atau kelompok yang sejenis, atau kelompok berpasangan yang lebih dari 2 variasi',
                            7 => 'Mengenal pola ABCD-ABCD',
                            8 => 'Mengurutkan benda berdasarkan ukuran dari paling kecil ke paling besar atau sebaliknya'
                        ]
                    ],
                    'III.C' => [
                        'title' => 'BERFIKIR SIMBOLIK',
                        'data' => [
                            1 => 'Menyebutkan lambang bilangan 1-10',
                            2 => 'Menggunakan lambang bilangan untuk menghitung',
                            3 => 'Mencocokkan bilangan dengan lambang bilangan',
                            4 => 'Mengenal berbagai macam lambang huruf vokal dan konsonan',
                            5 => 'Merepresentasikan berbagai macam benda dalam bentuk gambar atau tulisan (ada benda pensil yang diikuti tulisan dan gambar pensil)'
                        ]
                    ]
                ]
            ],
            'IV' => [
                'title' => 'PERKEMBANGAN BAHASA',
                'sub' => [
                    'IV.A' => [
                        'title' => 'MEMAHAMI BAHASA',
                        'data' => [
                            1 => 'Mengerti beberapa perintah secara bersamaan',
                            2 => 'Mengulang kalimat yang lebih kompleks',
                            3 => 'Memahami aturan dalam suatu permainan',
                            4 => 'Senang dan menghargai bacaan'
                        ]
                    ],
                    'IV.B' => [
                        'title' => 'MENGUNGKAPKAN BAHASA',
                        'data' => [
                            1 => 'Menjawab pertanyaan yang lebih kompleks',
                            2 => 'Menyebutkan kelompok gambar yang memiliki bunyi yang sama',
                            3 => 'Berkomunikasi secara lisan, memiliki perbendaharaan kata, serta mengenal simbol-simbol untuk persiapan membaca, menulis dan berhitung',
                            4 => 'Menyusun kalimat sederhana dalam struktur lengkap (pokok kalimat-predikat-keterangan)',
                            5 => 'Memiliki lebih banyak kata-kata untuk mengekspresikan ide pada orang lain',
                            6 => 'Melanjutkan sebagian cerita/dongeng yang telah diperdengarkan',
                            7 => 'Menunjukkan pemahaman konsep-konsep dalam buku cerita'
                        ]
                    ],
                    'IV.C' => [
                        'title' => 'KEAKSARAAN',
                        'data' => [
                            1 => 'Menyebutkan simbol-simbol huruf yang dikenal',
                            2 => 'Mengenal suara huruf awal dari nama benda-benda yang ada di sekitarnya',
                            3 => 'Menyebutkan kelompok gambar yang memiliki bunyi/huruf awal yang sama',
                            4 => 'Memahami hubungan antara bunyi dan bentuk huruf',
                            5 => 'Membaca nama sendiri',
                            6 => 'Menuliskan nama sendiri',
                            7 => 'Memahami arti kata dalam cerita'
                        ]
                    ]
                ]
            ],
            'V' => [
                'title' => 'PERKEMBANGAN SOSIAL EMOSIONAL',
                'sub' => [
                    'V.A' => [
                        'title' => 'KESADARAN DIRI',
                        'data' => [
                            1 => 'Memperlihatkan kemampuan diri untuk menyesuaikan dengan situasi',
                            2 => 'Memperlihatkan kehati-hatian kepada orang yang belum dikenal (menumbuhkan kepercayaan pada orang dewasa yang tepat)',
                            3 => 'Mengenal perasaan sendiri dan mengelolanya secara wajar (mengendalikan diri secara wajar)'
                        ]
                    ],
                    'V.B' => [
                        'title' => 'RASA TANGGUNG JAWAB UNTUK DIRI SENDIRI DAN ORANG LAIN',
                        'data' => [
                            1 => 'Tahu akan haknya',
                            2 => 'Mentaati aturan kelas (kegiatan, aturan)',
                            3 => 'Mengatur diri sendiri',
                            4 => 'Bertanggung jawab atas perilakunya untuk kebaikan diri sendiri'
                        ]
                    ],
                    'V.C' => [
                        'title' => 'PERILAKU PROSOSIAL',
                        'data' => [
                            1 => 'Bermain dengan teman sebaya',
                            2 => 'Mengetahui perasaan temannya dan merespon secara wajar',
                            3 => 'Berbagi dengan orang lain',
                            4 => 'Menghargai hak/pendapat/karya orang lain',
                            5 => 'Menggunakan cara yang diterima secara sosial dalam menyelesaikan masalah (menggunakan pikiran untuk menyelesaikan masalah)',
                            6 => 'Bersikap kooperatif dengan teman',
                            7 => 'Menunjukkan sikap toleran',
                            8 => 'Mengekspresikan emosi yang sesuai dengan kondisi yang ada (senang-sedih-antusias dsb)',
                            9 => 'Mengenal tata krama dan sopan santun sesuai dengan nilai sosial budaya setempat'
                        ]
                    ]
                ]
            ],
            'VI' => [
                'title' => 'PERKEMBANGAN SENI',
                'sub' => [
                    'VI.A' => [
                        'title' => 'ANAK MAMPU MENIKMATI BERBAGAI ALUNAN LAGU ATAU SUARA',
                        'data' => [
                            1 => 'Anak bersenandung atau bernyanyi sambil mengerjakan sesuatu',
                            2 => 'Memainkan alat musik/instrumen/benda bersama teman'
                        ]
                    ],
                    'VI.B' => [
                        'title' => 'TERTARIK DENGAN KEGIATAN SENI',
                        'data' => [
                            1 => 'Menyanyikan lagu dengan sikap yang benar',
                            2 => 'Menggunakan berbagai macam alat musik tradisional maupun alat musik lain untuk menirukan suatu irama atau lagu tertentu',
                            3 => 'Bermain drama sederhana',
                            4 => 'Menggambar berbagai macam bentuk yang beragam',
                            5 => 'Melukis dengan berbagai cara dan objek',
                            6 => 'Membuat karya seperti bentuk sesungguhnya dengan berbagai bahan (kertas, plastisin, balok, dll)'
                        ]
                    ]
                ]
            ]
        ]
    ];

    return $data[$usia] ?? [];
}

function getSiswaByKelompok($pdo, $kelompok_umur) {
    $stmt = $pdo->prepare("SELECT * FROM siswa WHERE kelompok_umur = ? ORDER BY nama");
    $stmt->execute([$kelompok_umur]);
    return $stmt->fetchAll();
}

function getRaportBySiswa($pdo, $siswa_id, $usia, $semester = null) {
    $table = 'raport_' . str_replace('-', '_', $usia);
    $sql = "SELECT * FROM $table WHERE siswa_id = ?";
    $params = [$siswa_id];
    
    if ($semester) {
        $sql .= " AND semester = ?";
        $params[] = $semester;
    }
    
    $sql .= " ORDER BY semester, tahun_ajaran";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
?>


<?php


// Fungsi untuk mengecek apakah checkbox harus dicentang saat Edit
function ceklis($data_array, $bagian, $sub_bagian, $nomor, $semester, $nilai) {
    // Jika data kosong (mode tambah baru), tidak usah ceklis
    if (empty($data_array)) return '';

    // 1. Cek Struktur Nested (Ada Sub Bagian, misal II.A)
    if ($sub_bagian) {
        // Cek pakai Titik (II.A)
        if (isset($data_array[$bagian][$sub_bagian][$nomor][$semester][$nilai])) return 'checked';
        
        // Cek pakai Underscore (II_A) - Karena PHP suka otomatis ubah titik jadi _
        $sub_usc = str_replace('.', '_', $sub_bagian);
        if (isset($data_array[$bagian][$sub_usc][$nomor][$semester][$nilai])) return 'checked';
    } 
    // 2. Cek Struktur Flat (Tanpa Sub Bagian, misal I)
    else {
        if (isset($data_array[$bagian][$nomor][$semester][$nilai])) return 'checked';
    }

    return '';
}

// FUNGSI KHUSUS UNTUK MENAMPILKAN CEKLIS SAAT EDIT
function ceklis_edit($database_data, $bidang, $sub_bidang, $nomor, $semester, $nilai) {
    // Jika data database kosong (artinya ini input baru), jangan ceklis apa-apa
    if (empty($database_data)) return '';

    // 1. Cek Jika ada Sub-Bidang (Contoh: II.A, III.B)
    if ($sub_bidang) {
        // Cek format Titik (II.A)
        if (isset($database_data[$bidang][$sub_bidang][$nomor][$semester][$nilai])) {
            return 'checked';
        }
        // Cek format Underscore (II_A) - Jaga-jaga jika PHP mengubahnya
        $sub_usc = str_replace('.', '_', $sub_bidang);
        if (isset($database_data[$bidang][$sub_usc][$nomor][$semester][$nilai])) {
            return 'checked';
        }
    } 
    // 2. Cek Jika TIDAK ada Sub-Bidang (Contoh: I. Nilai Agama)
    else {
        if (isset($database_data[$bidang][$nomor][$semester][$nilai])) {
            return 'checked';
        }
    }
    
    return '';
}

?>
