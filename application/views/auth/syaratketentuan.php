<div style="max-width:600px;" class="container mb-5">

    <div class="row mt-4">
        <div class="col">

            <div class="px-3  pb-2 pt-3 ">

                <div class="row">
                    <div class="col text-center">
                        <img style="width:55%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
                    </div>
                    
                </div>

                
            </div>
        </div>
        
    </div>

    <!-- Outer Row -->
    <div class="row justify-content-center">

        <div class="col">

            <div style="background:white;border-radius:10px;" class="card o-hidden border-0  shadow mt-4">
                <div class="card-body p-0">
                    <!-- Nested Row within Card Body -->
                    <div class="row">
                        <div class="col-lg">
                            <div class="px-4 pt-4 pb-4 text-dark">

                               <h3>Syarat Dan Ketentuan</h3>
                               <h5>Ketentuan Umum</h5>

                               <ul>
                                <li>
                                    nusaQu adalah perusahaan yang menyediakan hewan qurban;
                                </li>
                                <li>
                                    Reseller adalah orang atau perusahaan yang menjual produk hewan qurban dari nusaQu kepada orang, DKM, Lembaga, Yayasan, Instansi atau Lembaga lain;
                                </li>
                                <li>
                                    app.nusaqu.id adalah situs yang berisi informasi mengenai hewan qurban, sistem dan mekanisme dalam penjualan hewan qurban;
                                </li>
                                <li>
                                        Kerjasama nusaQu dengan reseller diselenggarakan atas dasar kebutuhan dan manfaat dari kedua belah pihak secara timbal balik atas dasar sama derajat dan saling menghormati sesuai dalam batas kedudukan dan kewenangan masing- masing.
                                </li>
                               </ul>
                                

                               <h5>Kewajiban Reseller</h5>

                               <ul>
                                <li>
                                    Reseller wajib menguasai pengetahuan tentang hewan qurban yang dipasarkan dan memberikan informasi yang benar sesuai dengan ketentuan nusaQu;
                                </li>
                                <li>
                                    Reseller wajib menjaga etika dalam menjualkan hewan qurban;
                                </li>
                                <li>
                                    Reseller wajib aktif memasarkan dan berusaha mendatangkan calon konsumen ke kendang nusaQu;
                                </li>
                                <li>
                                    Reseller wajib memantu dalam memberikan reminder atau pengingat untuk membayar tabungan qurban atau kekurangan pembayaran konsumen;
                                </li>
                                <li>
                                    Reseller wajib turut bertanggungjawab sampai ke pengiriman hewan qurban;
                                </li>
                                <li>
                                    Reseller wajib mematuhi hukum yang berlaku serta dapat mempertanggungjawabkan segala tindakan baik berupa kelalaian maupun pelanggaran atas syarat dan ketentuan;
                                </li>
                                <li>
                                    Reseller wajib menciptakan suasana postif dan membangun dengan sesama Reseller nusaQu.
                                </li>
                               </ul>

                               <h5>Larangan Reseller</h5>

                               <ul>
                                <li>
                                    Reseller dilarang menjual hewan qurban diluar harga yang sudah ditentukan nusaQu;
                                </li>
                                <li>
                                    Reseller dilarang memberikan informasi yang tidak benar, menyesatkan dan/atau memalsukan informasi kepada konsumen;
                                </li>
                                <li>
                                    Reseller dilarang memberikan komentar yang bersifat SARA, provokasi atau berpotensi menimbulkan kerusuhan.
                                </li>
                               </ul>

                                <h5>Etika Promosi Reseller</h5>

                               <ul>
                                <li>
                                    Reseller dibebaskan untuk mempromosikan produknya melalui media apapun, baik online maupun offline;
                                </li>
                                <li>
                                    Reseller boleh mendownload konten promosi yang dibutuhkan seperti foto, copywriting, atau meng-copy / capture review yang ada di web, member area dan sosial media nusaQu untuk digunakan sebagai media promosi jualannya;
                                </li>
                                <li>
                                    nusaQu menyediakan Marketing Kit yang dapat digunakan untuk promosi;
                                </li>
                                <li>
                                    Reseller boleh membuat materi promosi sendiri seperti iklan, promo, ataupun diskon, selama tidak melanggar  harga yang sudah ditetapkan oleh nusaQu;
                                </li>
                                <li>
                                    Reseller boleh menetapkan sendiri target, strategi jualan, teknik promosi, selama tidak melanggar ketentuan yang ditetapkan nusaQu;
                                </li>
                                <li>
                                    Dilarang mengambil media promosi seperti foto, copywriting atau testimonial milik reseller lain tanpa sepengetahuan atau seijin reseller yang bersangkutan.
                                </li>
                               </ul>

                               <h5>Komisi</h5>
                               <p>Setiap Reseller yang berhasil menjual hewan qurban baik melalui skema tabungan qurban maupun jualan saat menjelang Idul Adha akan mendapat komisi sebagai berikut :</p>
                                <?php if ($id_reseller == '1377') : ?>
                                <h1>Kustomisasi Komisi</h1>
                                <ul>
                                <li>
                                    Sapi bobot kurang dari 500 Kg sebesar Rp. 500.000/ekor
                                </li>
                                <li>
                                    Sapi bobot 501 Kg – 750 Kg sebesar Rp. 750.000/ekor
                                </li>
                                <li>
                                    Sapi bobot 751 Kg UP sebesar Rp. 1.500.000/ekor
                                </li>
                                <li>
                                    Kambing dan Domba sebesar Rp. 150.000/ekor
                                </li>
                               </ul>
                               
                                <p>Fee Qurban Praktis</p>
                                
                                 <ul>
                                <li>
                                    Sapi 1 ekor Ekonomis : 500.000
                                </li>
                                <li>
                                    Sapi 1/7 Ekonomis : 100.000
                                </li>
                                <li>
                                    Domba : 150.000
                                </li>
                               
                               </ul>
                                
                                <?php else :?>
                                <ul>
                                <li>
                                    Sapi bobot kurang dari 500 Kg sebesar Rp. 500.000/ekor
                                </li>
                                <li>
                                    Sapi bobot 501 Kg – 750 Kg sebesar Rp. 750.000/ekor
                                </li>
                                <li>
                                    Sapi bobot 751 Kg UP sebesar Rp. 1.500.000/ekor
                                </li>
                                <li>
                                    Kambing dan Domba sebesar Rp. 150.000/ekor
                                </li>
                               </ul>
                               
                                <p>Fee Qurban Praktis</p>
                                
                                 <ul>
                                <li>
                                    Sapi 1 ekor Ekonomis : 500.000
                                </li>
                                <li>
                                    Sapi 1/7 Ekonomis : 100.000
                                </li>
                                <li>
                                    Domba : 150.000
                                </li>
                               
                               </ul>
                                
                                <?php endif; ?>
                               

                               <h5>Pelanggaran</h5>
                              
                               <ul>
                                <li>
                                    Apabila Reseller melanggar ketentuan diatas maka nusaQu akan memberikan peringatan dan mencabut status Reseller;
                                </li>
                                <li>
                                    Bagi Reseller yang sudah dicabut statusnya, maka tidak bisa lagi login ke member area nusaQu.
                                </li>
                               </ul>
                            </div>
                        </div>
                    </div>

                    
                </div>
            </div>
        </div>
    </div>

    


</div>