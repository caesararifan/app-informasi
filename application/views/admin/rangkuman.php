<button class="btn btn-success" id="button">Cetak PDF</button>

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    
                                       
                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
                        
                    </div>

                    <div class="row">
                        <div class="col">
                             <h2>Stok nusaQu Indonesia</h2>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                             <h5>Sapi Jenis</h5>
                        </div>
                    </div>

                     <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Stok </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlstok ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Jumlah Sold</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlsold ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Total Stok
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $ttlstok ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Requests Card Example -->
                        
                    </div>
                    
                    <div class="row">
                        <div class="col">
                             <h5>Sapi Bali</h5>
                             </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Stok </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlstokbali; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Jumlah Sold</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlsoldbali ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Stok
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $ttlstokbali ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        

                        <!-- Pending Requests Card Example -->
                       
                    </div>

                    <div class="row">
                        <div class="col">
                             <h5>Jumlah</h5>
                             </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card bg-success text-light shadow">
                                <div class="card-body">
                                <?php $stoksemua = $jmlstok + $jmlstokbali;
                                    
                                    echo $stoksemua;

                                    ?>
                
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card bg-success text-light shadow">
                                <div class="card-body">

                                <?php $stoksemua2 = $jmlsold + $jmlsoldbali;
                                    
                                    echo $stoksemua2;

                                    ?>
                                    
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card bg-success text-light shadow">
                                <div class="card-body">
                                <?php $stoksemua3 = $ttlstok + $ttlstokbali;
                                    
                                    echo $stoksemua3;

                                    ?>
                                    
                
                                </div>
                            </div>
                        </div>

                        

                        <!-- Pending Requests Card Example -->
                       
                    </div>


                    <div class="row">
                        <div class="col">
                             <h2>Stok nusaQu Bogor</h2>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                             <h5>Sapi Jenis</h5>
                        </div>
                    </div>

                     <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Stok </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlstokbogor ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Jumlah Sold</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlsoldbogor ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Total Stok
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $ttlstokbogor ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Requests Card Example -->
                        
                    </div>
                    
                    <div class="row">
                        <div class="col">
                             <h5>Sapi Bali</h5>
                             </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Stok </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlstokbalibogor; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Jumlah Sold</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlsoldbalibogor ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Stok
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $ttlstokbalibogor ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Requests Card Example -->
                       
                    </div>

                    <div class="row">
                        <div class="col">
                             <h5>Jumlah</h5>
                             </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card bg-success text-light shadow">
                                <div class="card-body">
                                <?php $stoksemuabogor = $jmlstokbogor + $jmlstokbalibogor;
                                    
                                    echo $stoksemuabogor;

                                    ?>
                
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card bg-success text-light shadow">
                                <div class="card-body">

                                <?php $stoksemuabogor2 = $jmlsoldbogor + $jmlsoldbalibogor;
                                    
                                    echo $stoksemuabogor2;

                                    ?>
                                    
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card bg-success text-light shadow">
                                <div class="card-body">
                                <?php $stoksemuabogor3 = $ttlstokbogor + $ttlstokbalibogor;
                                    
                                    echo $stoksemuabogor3;

                                    ?>
                                    
                
                                </div>
                            </div>
                        </div>

                        

                        <!-- Pending Requests Card Example -->
                       
                    </div>


                    <div class="row">
                        <div class="col">
                             <h2>Stok nusaQu Depok</h2>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                             <h5>Sapi Jenis</h5>
                        </div>
                    </div>

                     <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Stok </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlstokdepok ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Jumlah Sold</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlsolddepok ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Total Stok
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $ttlstokdepok ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Requests Card Example -->
                        
                    </div>
                    
                    <div class="row">
                        <div class="col">
                             <h5>Sapi Bali</h5>
                             </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Stok </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlstokbalidepok; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Jumlah Sold</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlsoldbalidepok ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Stok
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $ttlstokbalidepok ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        

                        <!-- Pending Requests Card Example -->
                       
                    </div>

                    <div class="row">
                        <div class="col">
                             <h5>Jumlah</h5>
                             </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card bg-success text-light shadow">
                                <div class="card-body">
                                <?php $stoksemuadepok = $jmlstokdepok + $jmlstokbalidepok;
                                    
                                    echo $stoksemuadepok;

                                    ?>
                
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card bg-success text-light shadow">
                                <div class="card-body">

                                <?php $stoksemuadepok2 = $jmlsolddepok + $jmlsoldbalidepok;
                                    
                                    echo $stoksemuadepok2;

                                    ?>
                                    
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card bg-success text-light shadow">
                                <div class="card-body">
                                <?php $stoksemuadepok3 = $ttlstokdepok + $ttlstokbalidepok;
                                    
                                    echo $stoksemuadepok3;

                                    ?>
                                    
                
                                </div>
                            </div>
                        </div>

                        

                        <!-- Pending Requests Card Example -->
                       
                    </div>


                    <div class="row">
                        <div class="col">
                             <h2>Stok kambing/Domba</h2>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                             <h5>Kambing</h5>
                        </div>
                    </div>

                     <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Stok </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlstokk ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Jumlah Sold</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlsoldk ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Total Stok
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $ttlstokk ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Requests Card Example -->
                        
                    </div>
                    
                    <div class="row">
                        <div class="col">
                             <h5>Domba</h5>
                             </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Stok </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlstokd; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Jumlah Sold</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlsoldd ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Stok
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $ttlstokd ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        

                        <!-- Pending Requests Card Example -->
                       
                    </div>

                    <div class="row">
                        <div class="col">
                             <h5>Jumlah</h5>
                             </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card bg-success text-light shadow">
                                <div class="card-body">
                                <?php $stoksemuakd = $jmlstokk + $jmlstokd;
                                    
                                    echo $stoksemuakd;

                                    ?>
                
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card bg-success text-light shadow">
                                <div class="card-body">

                                <?php $stoksemuakd2 = $jmlsoldk + $jmlsoldd;
                                    
                                    echo $stoksemuakd2;

                                    ?>
                                    
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card bg-success text-light shadow">
                                <div class="card-body">
                                <?php $stoksemuakd3 = $ttlstokk + $ttlstokd;
                                    
                                    echo $stoksemuakd3;

                                    ?>
                                    
                
                                </div>
                            </div>
                        </div>

                        

                        <!-- Pending Requests Card Example -->
                       
                    </div>




            <!-- ______________________________________________________________________________ -->

                    <!-- Content Row -->

                    <div class="row">

                        <!-- Area Chart -->
                        <div class="col-xl-6 col-lg-7">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Margin</h6>
                                    
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col">
                                            Total Harga Beli :
                                        </div>
                                        <div class="col">
                                            <?php  echo "Rp " . number_format($ttlseluruhhargabeli, 0, ",", ".");   ?>
                                        </div>
                                    </div>

                                    <div class="row">

                                        <div class="col">
                                            Total Harga jual :
                                        </div>
                                        <div class="col">
                                            <?php  echo "Rp " . number_format($ttlseluruhhargajual, 0, ",", ".");   ?>
                                        </div>
                                        
                                    </div>

                                    <div class="row">

                                        <div class="col">
                                            Margin
                                        </div>

                                        <div class="col">

                                            <?php 
                                            
                                            $margin = $ttlseluruhhargajual - $ttlseluruhhargabeli;
                                            
                                            echo "Rp " . number_format($margin, 0, ",", ".");   
                                            
                                            ?>

                                        </div>
                                    </div>

                                    
                                </div>
                            </div>
                        </div>
                        

                        <!-- Pie Chart -->
                        <div class="col-xl-6 col-lg-5">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Fee Reseller Yang Sudah Di Bayar</h6>
                                    
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                   <?php 

                                 $sum=0;

                                  foreach($jmlkomisi as $rowss){

                                if ($rowss->kategori== 1) {

                                    $feemarketing = 1500000;
                                    
     
                                 } elseif ($rowss->kategori== 2) {

                                    $feemarketing = 750000;
                                    
                                 } elseif ($rowss->kategori== 3) {

                                    $feemarketing = 500000;
                                    
                                 } elseif ($rowss->kategori== 4) {

                                    $feemarketing = 150000;
                                    
                                 } else {

                                    $feemarketing = 0;
                                    
                                 }

                                $sum+= $feemarketing;
                                
                            } 
                            
                        echo "Rp " . number_format($sum, 0, ",", ".");
                        ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">

                        <!-- Area Chart -->
                        <div class="col-xl-6 col-lg-7">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Piutang</h6>
                                    
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col">
                                            Total Seluruh Uang :
                                        </div>
                                        <div class="col">
                                            <?php  echo "Rp " . number_format($ttlseluruhuangmasuk, 0, ",", ".");   ?>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col">
                                            Total Sudah Di Bayar :
                                        </div>
                                        <div class="col">
                                            <?php  echo "Rp " . number_format($ttlsudahdibayar, 0, ",", ".");   ?>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col">
                                            Piutang :
                                        </div>
                                        <div class="col">
                                            <?php 
                                            
                                            $piutang = $ttlseluruhuangmasuk - $ttlsudahdibayar;
                                            
                                            echo "Rp " . number_format($piutang, 0, ",", ".");   ?>
                                        </div>
                                    </div>

                                    
                                </div>
                            </div>
                        </div>
                        

                        <!-- Pie Chart -->
                        <div class="col-xl-6 col-lg-5">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Fee Reseller Yang Sudah Di Bayar</h6>
                                    
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                   <?php 

                                 $sum=0;

                                  foreach($jmlkomisi as $rowss){

                                if ($rowss->kategori== 1) {

                                    $feemarketing = 1500000;
                                    
     
                                 } elseif ($rowss->kategori== 2) {

                                    $feemarketing = 750000;
                                    
                                 } elseif ($rowss->kategori== 3) {

                                    $feemarketing = 500000;
                                    
                                 } elseif ($rowss->kategori== 4) {

                                    $feemarketing = 150000;
                                    
                                 } else {

                                    $feemarketing = 0;
                                    
                                 }

                                $sum+= $feemarketing;
                                
                            } 
                            
                        echo "Rp " . number_format($sum, 0, ",", ".");
                        ?>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="row">

                        <!-- Area Chart -->
                        <div class="col-xl-6 col-lg-7">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Potensi Sapi Belum Sold</h6>
                                    
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col">
                                            Estimasi Sapi Belum Sold :
                                        </div>
                                        <div class="col">
                                            <?php  echo "Rp " . number_format($ttlseluruhuangmasukblmsold, 0, ",", ".");   ?>
                                        </div>
                                    </div>

                                    
                                    
                                </div>
                            </div>
                        </div>

                        <!-- Pie Chart -->
                        <div class="col-xl-6 col-lg-5">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Uang Mitra Yang Harus Di Bayar</h6>
                                    
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">

                                <div class="row">
                                        <div class="col">
                                            Total Investasi :
                                        </div>
                                        <div class="col">
                                            <?php  echo "Rp " . number_format($ttlinvestasi, 0, ",", ".");   ?>
                                        </div>
                                    </div>


                                    <div class="row">
                                        <div class="col">
                                            Margin 30% :
                                        </div>
                                        <div class="col">
                                            <?php 

                                 $sum=0;

                                  foreach($proyeksi2 as $rowss){


                                        if ($rowss->kategori == 1) {
    
                                            $feemarketing = 1500000;
            
                                        } elseif ($rowss->kategori== 2) {
    
                                            $feemarketing = 750000;
                                            
                                        } elseif ($rowss->kategori== 3) {
    
                                            $feemarketing = 500000;
                                            
                                        } elseif ($rowss->kategori== 4) {
    
                                            $feemarketing = 150000;
                                            
                                        } else {
    
                                            $feemarketing = 0;
                                            
                                        }
    
                                        $sum+= $feemarketing;
    
                                    }
                            

                           
                        $harga_beli = $ttlinvsbeli;
                        $harga_jual = $ttlinvsjual;
                        $margin = $harga_jual-$harga_beli-$sum;
                        $untung = $margin * 30 / 100;
                            
                        echo "Rp " . number_format($untung, 0, ",", ".");
                        
                        ?>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col">
                                            Yang Harus Di Kembalikan :
                                        </div>
                                        <div class="col">
                                            <?php

                                              $sum=0;

                                  foreach($proyeksi2 as $rowss){


                                        if ($rowss->kategori == 1) {
    
                                            $feemarketing = 1500000;
            
                                        } elseif ($rowss->kategori== 2) {
    
                                            $feemarketing = 750000;
                                            
                                        } elseif ($rowss->kategori== 3) {
    
                                            $feemarketing = 500000;
                                            
                                        } elseif ($rowss->kategori== 4) {
    
                                            $feemarketing = 150000;
                                            
                                        } else {
    
                                            $feemarketing = 0;
                                            
                                        }
    
                                        $sum+= $feemarketing;
    
                                    }
                            

                           
                        $harga_beli = $ttlinvsbeli;
                        $harga_jual = $ttlinvsjual;
                        $margin = $harga_jual-$harga_beli-$sum;
                        $untung = $margin * 30 / 100;

                        $haruskembali = $untung + $ttlinvestasi;
                                            
                                            echo "Rp " . number_format($haruskembali, 0, ",", ".");   ?>
                                        </div>
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                    </div>

                    
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->



            <div class="row d-none">

         <div class="col-12 col-lg mb-3">
             <div style="background:white;border-radius:15px;" class="card shadow">
                <div id="makepdf" class="card-body">
                    <!-- <div style="background:orange;height:40px;" class="row">

                    </div> -->
                    <div class="row text-center mt-3">
                        <div class="col-3 d-flex align-items-center justify-content-end">
                            <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
                        </div>
                        <div class="col-6">
                            <h2 style="color:orange;">nusaQu Indonesia</h2>
                            <span class="text-xs">Office : Palmas Cluster No.198, Pd. Cabe Ilir, Pamulang, Tangerang Selatan, Banten 1541, Tanggerang Selatan,  Banten 15418</span><br>
                            <span class="text-xs">Farm : Jalan Kandang Sapi, RT.02/RW.08, Sasak Panjang, Kec. Tajur Halang, Kabupaten Bogor, Jawa Barat 16320</span>
                        </div>
                        <div class="col-3 d-flex align-items-center justify-content-">
                            <img style="width:60%;" class="img-fluid" src="<?= base_url('assets/img/nusafarm.png'); ?>">
                        </div>
                    </div>

                    <div class="row mt-3 mx-4">
                        <div class="col">
                            <hr style="border:2px solid orange;">
                        </div>
                    </div>

                    <div class="row mt-3 mx-4">

                    
                        <div class="col">
                             <h2>Stok nusaQu Indonesia</h2>
                        </div>
                    </div>

                    <div class="row mt-3 mx-4">
                        <div class="col">
                             <h5>Sapi Jenis</h5>
                        </div>
                    </div>

                     <!-- Content Row -->
                    <div class="row mt-3 mx-4">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Stok </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlstok ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Jumlah Sold</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlsold ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Total Stok
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $ttlstok ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Requests Card Example -->
                        
                    </div>
                    
                    <div class="row mt-3 mx-4">
                        <div class="col">
                             <h5>Sapi Bali</h5>
                             </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row mt-3 mx-4">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Stok </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlstokbali; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Jumlah Sold</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlsoldbali ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Stok
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $ttlstokbali ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        

                        <!-- Pending Requests Card Example -->
                       
                    </div>

                    <div class="row mt-3 mx-4">
                        <div class="col">
                             <h5>Jumlah</h5>
                             </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row mt-3 mx-4">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card bg-success text-light shadow">
                                <div class="card-body">
                                <?php $stoksemua = $jmlstok + $jmlstokbali;
                                    
                                    echo $stoksemua;

                                    ?>
                
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card bg-success text-light shadow">
                                <div class="card-body">

                                <?php $stoksemua2 = $jmlsold + $jmlsoldbali;
                                    
                                    echo $stoksemua2;

                                    ?>
                                    
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card bg-success text-light shadow">
                                <div class="card-body">
                                <?php $stoksemua3 = $ttlstok + $ttlstokbali;
                                    
                                    echo $stoksemua3;

                                    ?>
                                    
                
                                </div>
                            </div>
                        </div>

                        

                        <!-- Pending Requests Card Example -->
                       
                    </div>


                    <div class="row mt-3 mx-4">
                        <div class="col">
                             <h2>Stok nusaQu Bogor</h2>
                        </div>
                    </div>

                    <div class="row mt-3 mx-4">
                        <div class="col">
                             <h5>Sapi Jenis</h5>
                        </div>
                    </div>

                     <!-- Content Row -->
                    <div class="row mt-3 mx-4">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Stok </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlstokbogor ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Jumlah Sold</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlsoldbogor ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Total Stok
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $ttlstokbogor ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Requests Card Example -->
                        
                    </div>
                    
                    <div class="row mt-3 mx-4">
                        <div class="col">
                             <h5>Sapi Bali</h5>
                             </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row mt-3 mx-4">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Stok </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlstokbalibogor; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Jumlah Sold</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlsoldbalibogor ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Stok
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $ttlstokbalibogor ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Requests Card Example -->
                       
                    </div>

                    <div class="row mt-3 mx-4">
                        <div class="col">
                             <h5>Jumlah</h5>
                             </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row mt-3 mx-4">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card bg-success text-light shadow">
                                <div class="card-body">
                                <?php $stoksemuabogor = $jmlstokbogor + $jmlstokbalibogor;
                                    
                                    echo $stoksemuabogor;

                                    ?>
                
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card bg-success text-light shadow">
                                <div class="card-body">

                                <?php $stoksemuabogor2 = $jmlsoldbogor + $jmlsoldbalibogor;
                                    
                                    echo $stoksemuabogor2;

                                    ?>
                                    
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card bg-success text-light shadow">
                                <div class="card-body">
                                <?php $stoksemuabogor3 = $ttlstokbogor + $ttlstokbalibogor;
                                    
                                    echo $stoksemuabogor3;

                                    ?>
                                    
                
                                </div>
                            </div>
                        </div>

                        

                        <!-- Pending Requests Card Example -->
                       
                    </div>


                    <div class="row mt-3 mx-4">
                        <div class="col">
                             <h2>Stok nusaQu Depok</h2>
                        </div>
                    </div>

                    <div class="row mt-3 mx-4">
                        <div class="col">
                             <h5>Sapi Jenis</h5>
                        </div>
                    </div>

                     <!-- Content Row -->
                    <div class="row mt-3 mx-4">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Stok </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlstokdepok ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Jumlah Sold</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlsolddepok ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Total Stok
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $ttlstokdepok ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Requests Card Example -->
                        
                    </div>
                    
                    <div class="row mt-3 mx-4">
                        <div class="col">
                             <h5>Sapi Bali</h5>
                             </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row mt-3 mx-4">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Stok </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlstokbalidepok; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Jumlah Sold</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlsoldbalidepok ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Stok
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $ttlstokbalidepok ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        

                        <!-- Pending Requests Card Example -->
                       
                    </div>

                    <div class="row mt-3 mx-4">
                        <div class="col">
                             <h5>Jumlah</h5>
                             </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row mt-3 mx-4">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card bg-success text-light shadow">
                                <div class="card-body">
                                <?php $stoksemuadepok = $jmlstokdepok + $jmlstokbalidepok;
                                    
                                    echo $stoksemuadepok;

                                    ?>
                
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card bg-success text-light shadow">
                                <div class="card-body">

                                <?php $stoksemuadepok2 = $jmlsolddepok + $jmlsoldbalidepok;
                                    
                                    echo $stoksemuadepok2;

                                    ?>
                                    
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card bg-success text-light shadow">
                                <div class="card-body">
                                <?php $stoksemuadepok3 = $ttlstokdepok + $ttlstokbalidepok;
                                    
                                    echo $stoksemuadepok3;

                                    ?>
                                    
                
                                </div>
                            </div>
                        </div>

                        

                        <!-- Pending Requests Card Example -->
                       
                    </div>


                    <div class="row mt-3 mx-4">
                        <div class="col">
                             <h2>Stok kambing/Domba</h2>
                        </div>
                    </div>

                    <div class="row mt-3 mx-4">
                        <div class="col">
                             <h5>Kambing</h5>
                        </div>
                    </div>

                     <!-- Content Row -->
                    <div class="row mt-3 mx-4">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Stok </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlstokk ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Jumlah Sold</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlsoldk ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Total Stok
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $ttlstokk ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Requests Card Example -->
                        
                    </div>
                    
                    <div class="row mt-3 mx-4">
                        <div class="col">
                             <h5>Domba</h5>
                             </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row mt-3 mx-4">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Jumlah Stok </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlstokd; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Jumlah Sold</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jmlsoldd ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Stok
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $ttlstokd ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        

                        <!-- Pending Requests Card Example -->
                       
                    </div>

                    <div class="row mt-3 mx-4">
                        <div class="col">
                             <h5>Jumlah</h5>
                             </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row mt-3 mx-4">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card bg-success text-light shadow">
                                <div class="card-body">
                                <?php $stoksemuakd = $jmlstokk + $jmlstokd;
                                    
                                    echo $stoksemuakd;

                                    ?>
                
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card bg-success text-light shadow">
                                <div class="card-body">

                                <?php $stoksemuakd2 = $jmlsoldk + $jmlsoldd;
                                    
                                    echo $stoksemuakd2;

                                    ?>
                                    
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card bg-success text-light shadow">
                                <div class="card-body">
                                <?php $stoksemuakd3 = $ttlstokk + $ttlstokd;
                                    
                                    echo $stoksemuakd3;

                                    ?>
                                    
                
                                </div>
                            </div>
                        </div>

                        

                        <!-- Pending Requests Card Example -->
                       
                    </div>




            <!-- ______________________________________________________________________________ -->

                    <!-- Content Row -->

                    <div class="row mt-3 mx-4">

                        <!-- Area Chart -->
                        <div class="col-xl-6 col-lg-7">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Piutang</h6>
                                    
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col">
                                            Total Seluruh Uang :
                                        </div>
                                        <div class="col">
                                            <?php  echo "Rp " . number_format($ttlseluruhuangmasuk, 0, ",", ".");   ?>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col">
                                            Total Sudah Di Bayar :
                                        </div>
                                        <div class="col">
                                            <?php  echo "Rp " . number_format($ttlsudahdibayar, 0, ",", ".");   ?>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col">
                                            Piutang :
                                        </div>
                                        <div class="col">
                                            <?php 
                                            
                                            $piutang = $ttlseluruhuangmasuk - $ttlsudahdibayar;
                                            
                                            echo "Rp " . number_format($piutang, 0, ",", ".");   ?>
                                        </div>
                                    </div>

                                    
                                </div>
                            </div>
                        </div>

                        <!-- Pie Chart -->
                        <div class="col-xl-6 col-lg-5">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Fee Reseller Yang Sudah Di Bayar</h6>
                                    
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                   <?php 

                                 $sum=0;

                                  foreach($jmlkomisi as $rowss){

                                if ($rowss->kategori== 1) {

                                    $feemarketing = 1500000;
                                    
     
                                 } elseif ($rowss->kategori== 2) {

                                    $feemarketing = 750000;
                                    
                                 } elseif ($rowss->kategori== 3) {

                                    $feemarketing = 500000;
                                    
                                 } elseif ($rowss->kategori== 4) {

                                    $feemarketing = 150000;
                                    
                                 } else {

                                    $feemarketing = 0;
                                    
                                 }

                                $sum+= $feemarketing;
                                
                            } 
                            
                        echo "Rp " . number_format($sum, 0, ",", ".");
                        ?>
                                </div>
                            </div>
                        </div>
                    </div>

                        

                    </div>


                </div>
             </div>
         </div>
         
    </div>





            <div>
                

            </div>