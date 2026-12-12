
<!DOCTYPE html>
<html lang="en">


<head>
		<meta name="viewport" content="width=device-width, initial-scale=1" /> 
	<meta http-equiv="content-type" content="text/html; charset=utf-8" /> 
	<meta name="author" content="PTSP BMKG KALBAR" /> 
	<meta name="description" content="PTSP BMKG Provinsi Kalimantan Barat"> 
	<meta name="keyword" content="pelayanan, terpadu, satu, pintu">
	<meta property="og:type" content="website">
	<meta property="og:title" content="PTSP BMKG | Provinsi Kalimantan Barat">
	<meta property="og:image" content="img/PTSP%20Logo.jpg">
	<meta property="og:description" content="Pelayanan Terpadu Satu Pintu BMKG Provinsi Kalimantan Barat dengan Cepat, Tepat, Akurat, Luas, dan Mudah Dipahami">
	<meta property="og:url" content="">

    <link rel="shortcut icon" href="https://kalbar.bmkg.go.id/images/favicon.ico">
	<title>PTSP BMKG KALBAR | Beranda</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">	
<!-- ---------tambahkan head disini------ -->
  <!--<link href="assets/vendor/animate.css/animate.min.css" rel="stylesheet">-->
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/vendor/nivo-slider/themes/default/default.css" type="text/css" media="screen" />
    <link rel="stylesheet" href="assets/vendor/nivo-slider/themes/light/light.css" type="text/css" media="screen" />
    <link rel="stylesheet" href="assets/vendor/nivo-slider/themes/dark/dark.css" type="text/css" media="screen" />
    <link rel="stylesheet" href="assets/vendor/nivo-slider/themes/bar/bar.css" type="text/css" media="screen" />
    <link rel="stylesheet" href="assets/vendor/nivo-slider/nivo-slider.css" type="text/css" media="screen" />
    <link rel="stylesheet" href="../../cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    
    <!--<link rel="stylesheet" href="css/docs.theme.min.css">-->
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    
    <link rel="stylesheet" href="css/topbar-waktu.css">
	
	<!-- grafik highcharts -->
<script src="../../code.highcharts.com/highcharts.html"></script>
  
  
<!-- -------end tambahkan head disini---- -->
</head>

<!--Start of Tanggal dan Waktu-->
            <!-- Fungsi Tanggal dan Waktu -->
  <script>
var offset = 0;
function calcOffset() {
    var xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
    xmlhttp.open("HEAD.html", "http://jam.bmkg.go.id/", false);
    xmlhttp.send();

    var dateStr = xmlhttp.getResponseHeader('Date');
    var serverTimeMillisGMT = Date.parse(new Date(Date.parse(dateStr)).toUTCString());
    var localMillisUTC = (new Date()).getTime();

    offset = serverTimeMillisGMT -  localMillisUTC;
}

function getServerTime() {
    var date = new Date();
    date.setTime(date.getTime() + offset);
    return date;
}

function showLocalTime(a, b, c, d) {
    if (document.getElementById && document.getElementById(a)) {
        this.container = document.getElementById(a), this.displayversion = d;
        this.localtime = this.serverdate = getServerTime(), this.localtime.setTime(this.serverdate.getTime() + 60 * c * 1e3), this.updateTime(), this.updateContainer()
    }
}

function formatField(a, b) {
    if ("undefined" != typeof b) {
        var c = a > 12 ? a - 12 : a;
        return 0 == c ? 12 : c
    }
    return a <= 9 ? "0" + a : a
}
var minggutxt = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"],
    weekdaystxt = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
    bulantxt = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"],
    monthstxt = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
showLocalTime.prototype.updateTime = function() {
    var a = this;
    this.localtime.setSeconds(this.localtime.getSeconds() + 1), setTimeout(function() {
        a.updateTime()
    }, 1e3)
}, showLocalTime.prototype.updateContainer = function() {
    var a = this;
    if ("long" == this.displayversion) this.container.innerHTML = this.localtime.toLocaleString();
    else {
        var b = this.localtime.getHours(),
            c = this.localtime.getMinutes(),
            d = this.localtime.getSeconds(),
            k = (this.localtime.getDate(), this.localtime.getUTCDate(), minggutxt[this.localtime.getDay()], bulantxt[this.localtime.getMonth()], weekdaystxt[this.localtime.getUTCDay()], monthstxt[this.localtime.getUTCMonth()], b + 1);
        k >= 24 && (k -= 24);
        var l = b + 2;
        l >= 24 && (l -= 24);
        var m = b - 7;
        m < 0 && (m += 24);
        this.container.innerHTML = "<span class='hari-digit d-none d-md-inline'><a href='http://jam.bmkg.go.id/' target='_blank'>Standar Waktu Indonesia</a> </span><span class='FontDigit'>" + formatField(b) + ":" + formatField(c) + ":" + formatField(d) + " WIB / </span><span class='FontDigit'>" + formatField(m) + ":" + formatField(c) + ":" + formatField(d) + " UTC</span>"
    }
    setTimeout(function() {
        a.updateContainer()
    }, 1e3)
};
	function show_hari() 
	{
	//membuat variabel bertipe array untuk nama hari
	var NamaHari = new Array("Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat",
	"Sabtu");
	//membuat variabel bertipe array untuk nama bulan
	var NamaBulan = new Array("Januari", "Februari", "Maret", "April", "Mei",
	"Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
	var sekarang = new Date();
	var HariIni = NamaHari[sekarang.getDay()];
	var BulanIni = NamaBulan[sekarang.getMonth()];
	var tglSekarang = sekarang.getDate();
	var TahunIni = sekarang.getFullYear();
	document.write(HariIni + ", " + tglSekarang + " " + BulanIni + " " + TahunIni);
	}
	</script><!--End of Tanggal dan Waktu-->

<!--Start of Tawk.to Script-->
            <!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/620f69151ffac05b1d7a83b0/1fs634vra';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script--><!--End of Tawk.to Script-->

<body id="page-top">
	
    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
                <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- ======= Top Bar Waktu ======= -->
                <!-- ======= Top Bar Waktu ======= -->
                  <div id="topbar-waktu" class="d-flex align-items-center">
                    <div class="container d-flex flex-wrap justify-content-between">
                      <div class="contact-info d-flex align-items-center">
                        <a><script>show_hari();</script></a>
                      </div>
                      
                	  <div class="pull-right topbar-time hidden-sm hidden-md hidden-lg">
                		<div id="timecontainer" class="topbar-time pull-right hidden-xs"></div>
                		<script type="text/javascript">new showLocalTime("timecontainer", "server-php", 0, "short")</script>
                	  </div>
                      
                    </div>
                  </div> 
                
                <!-- Topbar -->
                <!--<nav class="navbar navbar-expand navbar-light bg-white topbar mb-12 fixed-top shadow">-->
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-12 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) 
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>	
					PTSP BMKG KALBAR  -->
					<a class="navbar-brand pe-3 ps-4 ps-lg-2" href="https://kalbar.bmkg.go.id/ptsp/"><img src="img/PTSP-Logo.png" width="100%" alt="..." ></a>
					<!--<a class="navbar-brand pe-3 ps-4 ps-lg-2 d-none d-xl-block" href="beranda"><img src="img/PTSP-Logo.png" alt="..." ></a>-->
					<style type="text/css">
					    @media (min-width: 1400px) {
                        .navbar-brand img {
                        width:70% }
                        }
                        @media (max-width: 1399px) {
                        .navbar-brand img {
                        width:100% }
                        }
                       
					</style>

                                            
					<!--Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Profil -->
                        <li class="nav-item dropdown no-arrow mx-1 d-none d-sm-inline-block">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">PROFIL</span>
								
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="kontak.html">
                                    <i class="fas fa-phone fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Kontak Kami
                                </a>
                                <a class="dropdown-item" href="motto.html">
                                    <i class="fas fa-flag fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Motto
                                </a>
                                <a class="dropdown-item" href="visi-misi.html">
                                    <i class="fas fa-bookmark fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Visi dan Misi
                                </a>
								<a class="dropdown-item" href="tugas-pokok.html">
                                    <i class="fas fa-edit fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Tugas Pokok PTSP
                                </a>
                                <!--
                                <a class="dropdown-item" href="struktur">
                                    <i class="fas fa-sitemap fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Struktur Organisasi
                                </a> -->
                            </div>
                        </li>

                        <!-- Nav Item - Layanan -->
                        <li class="nav-item dropdown no-arrow mx-1 d-none d-sm-inline-block">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">LAYANAN</span>
								
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="alur.html">
                                    <i class="fas fa-sort fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Alur Pelayanan
                                </a>
                                <a class="dropdown-item" href="standar.html">
                                    <i class="fas fa-star fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Standar Layanan PTSP
                                </a>
                                <a class="dropdown-item" href="regulasi.html">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Regulasi PTSP
                                </a>
								<a class="dropdown-item" href="jenis-layanan.html">
                                    <i class="fas fa-trophy fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Jenis Layanan dan Tarif
                                </a>
                                <a class="dropdown-item" href="https://link.bmkg.go.id/ikmsupadio" target='_blank'>
                                    <i class="fas fa-thumbs-up fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Survey Kepuasan Masyarakat
                                </a>
                            </div>
                        </li>
                        <!-- Nav Item - Saran -->
                        <li class="nav-item dropdown no-arrow mx-1 d-none d-sm-inline-block">
                            <a class="nav-link dropdown-toggle" href="saran.html" id="userDropdown" role="button">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">SARAN</span>
							</a>
                        </li>
						 <!-- Nav Item - FAQ -->
                        <li class="nav-item dropdown no-arrow mx-1 d-none d-sm-inline-block">
                            <a class="nav-link dropdown-toggle" href="faq.html" id="userDropdown" role="button">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">FAQ</span>
							</a>
                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - Login -->
                        <!-- <li class="nav-item dropdown no-arrow mx-1 d-none d-sm-inline-block">
                            <a class="nav-link dropdown-toggle" href="login.html" id="userDropdown" role="button">
                                <button type="button" class="btn btn-info btn-icon-split">
									<span class="icon text-white-600"><i class="fas fa-unlock"></i></span>
                                    <span class="text" data-toggle="tooltip" data-placement="left" title="Login">Login</span>
								</button>
							</a>
							
                        </li> -->
						
						<!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <button  class="btn btn-link d-md-none rounded-circle mr-3">
									<i class="fa fa-bars"></i>
								</button>
                            </a>
							<div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                            
                                <div class="dropdown-header">
                                    <font size="3px">PROFIL</font>
                                </div>
									<a class="dropdown-item d-flex align-items-center" href="kontak.html">
										<div class="font-weight-bold">
											<div class="text-truncate"><i class="fas fa-phone fa-sm fa-fw mr-2 text-gray-400"></i>  Kontak Kami</div>
										</div>
									</a>
									<a class="dropdown-item d-flex align-items-center" href="motto.html">
										<div class="font-weight-bold">
											<div class="text-truncate"><i class="fas fa-flag fa-sm fa-fw mr-2 text-gray-400"></i>  Motto</div>
										</div>
									</a>
									<a class="dropdown-item d-flex align-items-center" href="visi-misi.html">
										<div class="font-weight-bold">
											<div class="text-truncate"><i class="fas fa-bookmark fa-sm fa-fw mr-2 text-gray-400"></i>  Visi dan Misi</div>
										</div>
									</a>
									<a class="dropdown-item d-flex align-items-center" href="tugas-pokok.html">
										<div class="font-weight-bold">
											<div class="text-truncate"><i class="fas fa-edit fa-sm fa-fw mr-2 text-gray-400"></i>  Tugas Pokok PTSP</div>
										</div>
									</a>
									<!--
									<a class="dropdown-item d-flex align-items-center" href="struktur">
										<div class="font-weight-bold">
											<div class="text-truncate"><i class="fas fa-sitemap fa-sm fa-fw mr-2 text-gray-400"></i>  Struktur Organisasi</div>
										</div>
									</a> -->
								<div class="dropdown-divider"></div>
                                <div class="dropdown-header">
                                    <font size="3px">LAYANAN</font>
                                </div>
									<a class="dropdown-item d-flex align-items-center" href="alur.html">
										<div class="font-weight-bold">
											<div class="text-truncate"><i class="fas fa-sort fa-sm fa-fw mr-2 text-gray-400"></i>  Alur Pelayanan</div>
										</div>
									</a>
									<a class="dropdown-item d-flex align-items-center" href="standar.html">
										<div class="font-weight-bold">
											<div class="text-truncate"><i class="fas fa-star fa-sm fa-fw mr-2 text-gray-400"></i>  Standar Pelayanan PTSP</div>
										</div>
									</a>
									<a class="dropdown-item d-flex align-items-center" href="regulasi.html">
										<div class="font-weight-bold">
											<div class="text-truncate"><i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>  Regulasi PTSP</div>
										</div>
									</a>
									<a class="dropdown-item d-flex align-items-center" href="jenis-layanan.html">
										<div class="font-weight-bold">
											<div class="text-truncate"><i class="fas fa-trophy fa-sm fa-fw mr-2 text-gray-400"></i>  Jenis Layanan dan Tarif</div>
										</div>
									</a>
									
								<div class="dropdown-divider"></div>
								<a class="dropdown-item d-flex align-items-center" href="saran.html">
                                    
                                    <div class="font-weight-bold">
                                        <div class="text-truncate">SARAN</div>
                                    </div>
                                </a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item d-flex align-items-center" href="faq.html">
                                    
                                    <div class="font-weight-bold">
                                        <div class="text-truncate">FAQ</div>
                                    </div>
                                </a>
                                <div class="dropdown-divider"></div>
								<a class="dropdown-item d-flex align-items-center" href="login.html">
                                    
                                    <div class="font-weight-bold">
                                        <button type="button" class="btn btn-info btn-icon-split">
									<span class="icon text-white-600"><i class="fas fa-unlock"></i></span>
                                    <span class="text" data-toggle="tooltip" data-placement="left" title="Login">Login</span>
								</button>
                                    </div>
                                </a>
							</div>
                        </li>
						<!-- end Nav Item - Search Dropdown (Visible Only XS) -->

                    </ul>

                </nav>				                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container">

                    <!-- Page Heading -->
                    <style>
                        @media (max-width:800px){.carousel-indicators{display:none!important}}
                    </style>
                    <div class="row">
						<div class="col-xl-12 col-lg-12">
							<!-- Approach -->
                            <div class="card shadow mb-4 mt-4">
                                
                                <div class="card-body p-0">
                                <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                                        <ol class="carousel-indicators">
                                            <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                                            <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                                            <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                                            <li data-target="#carouselExampleIndicators" data-slide-to="3"></li>
                                        </ol>
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                      <img class="d-block w-100" src="img/slider/Banner%20Selamat%20Datang.png" alt="First slide">
                                    </div>
                                    <div class="carousel-item">
                                      <img class="d-block w-100" src="img/slider/20220504203203.jpg" alt="Second slide">
                                    </div>
                                    <div class="carousel-item">
                                      <img class="d-block w-100" src="img/slider/Banner%20Pastikan%20Membayar.png" alt="Third slide">
                                    </div>
                                    <div class="carousel-item">
                                      <img class="d-block w-100" src="img/slider/20220508145128.jpeg" alt="Fourth slide">
                                    </div>
                                </div>
                                  <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Previous</span>
                                  </a>
                                  <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Next</span>
                                  </a>
                                </div>
                                </div>
                            </div>
                            
						</div>
                    </div>
                    <!-- Content Row -->
                    
                    </br>

                    <!-- Content Row -->
                    <div class="row">
                        
						<!-- Rp.0,- -->
                        <div class="col-xl-6">
                            <a href="https://docs.google.com/forms/d/e/1FAIpQLSc0qpcdzv00v2j7mWwLhVztHVthkaW08aSiDJoNn-Bo-n0MXA/viewform" target='_blank' style="text-decoration:none"><div class="card border-left-primary shadow h-100 py-2" style="background: linear-gradient(180deg, #4e73df 35%, #ffffff 45%);">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"  style="font-size: 20px;color: #ffffff!important;">Pengajuan Permohonan Data Rp.0,-</div>
                                        </div>
                                        <!-- <div class="col-auto">
                                            <img src="img/Simega%20Katalog%20Pelayanan.png" style="width: 4rem;" alt="">
                                        </div> -->
                                    </div>
                                    <div class="h5 mb-0 mt-4 font-weight-bold text-gray-800" style="font-size: 16px;"><br>Untuk kegiatan pendidikan dan penelitian nonkomersial, kegiatan pemerintah atau pemerintah daerah atas kerja sama dengan badan, kegiatan penanggulangan bencana, kegiatan pertahanan dan keamanan, kegiatan keagamaan, kegiatan sosial, dan kegiatan dalam rangka memenuhi kewajiban/komitmen internasional </div>
                                </div>
                            </div></a>
                        </div>

                        <!-- MONITORING STATUS -->
                        <div class="col-xl-6 ">
                            <a href="https://docs.google.com/forms/d/e/1FAIpQLSfyQ93iAlOs3RsqT85JiRCIJMRqOicWh1ByKhSPrWS8z4Vtgg/viewform" target='_blank' style="text-decoration:none"><div class="card border-left-success shadow h-100 py-2" style="background: linear-gradient(180deg, #1cc88a 35%, #ffffff 45%);">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1" style="font-size: 20px;color: #ffffff!important;">Pengajuan Permohonan Data Berbayar</div>
                                        </div>
                                       <!--  <div class="col-auto">
                                            <img src="img/Simega%20Monitoring%20Status.png" style="width: 4rem;" alt="">
                                        </div> -->
                                    </div>
                                    <div class="h5 mb-0 mt-4 font-weight-bold text-gray-800" style="font-size: 16px;"><br>Untuk klaim asuransi, kegiatan proyek, kegiatan penelitian komersial, dan kegiatan selain yang terdapat pada permohonan data dan informasi Rp.0,- </div>
                                </div>
                            </div></a>
                        </div>
                    </div>
                        <br>
						

                    
                    <!-- Slider Animasi -->
                    <div class="row">
						<div class="col-xl-12 col-lg-12">
							<!-- Approach -->
                            <div class="card shadow mb-4">
                                
                                <div class="card-body pb-0">
                                
                                <div id="wrapper">
                                <div class="slider-wrapper theme-default" style="width: 100%; margin: auto;">
                                <div id="slider" class="nivoSlider">
                                    <img src="img/animasi/animasi-slider-11.jpg" data-thumb="img/animasi/animasi-slider-11.jpg" alt="" title="#caption1" />
                                    <img src="img/animasi/animasi-slider-21.jpg" data-thumb="img/animasi/animasi-slider-21.jpg" alt="" title="#caption2" />
                                    <img src="img/animasi/animasi-slider-31.jpg" data-thumb="img/animasi/animasi-slider-31.jpg" alt="" title="#caption3" />
                                </div>
                                <div id="caption1" class="nivo-html-caption">
                                    <h5 class="animate__animated animate__bounceInDown animate__slow" >PTSP BMKG Kalimantan Barat</h5>
                                </div>
                                <div id="caption2" class="nivo-html-caption">
                                    <h2 class="animate__animated animate__backInDown animate__slow" >Pelayanan Informasi Meteorologi, Klimatologi, dan Geofisika</h2>
                                    <h3 class="animate__animated animate__lightSpeedInRight animate__delay-1s" >Luas</h3>
                                    <h6 class="animate__animated animate__lightSpeedInRight animate__delay-2s" >Cepat</h6>
                                    <h6 class="animate__animated animate__lightSpeedInRight animate__delay-3s" >Tepat</h6>
                                    <h6 class="animate__animated animate__lightSpeedInRight animate__delay-4s" >Akurat</h6>
                                    <h6 class="animate__animated animate__lightSpeedInRight animate__delay-5s" >Mudah Dipahami</h6>
                                </div>
                                <div id="caption3" class="nivo-html-caption">
                                    <h6 class="animate__animated animate__backInUp animate__slow" >Kami Melayani Informasi MKG Dengan Sepenuh Hati</h6>
                                    <!--<p class="animate__animated animate__heartBeat animate__infinite animate__delay-1s">Klik Disini</p>-->
                                </div>
                                <style type="text/css">
                                    @media (max-width: 900px) {
                                    .nivo-caption h5 {
                                    font-size: 16px;
                                    }
                                    .nivo-caption h6 {
                                    font-size: 14px;
                                    }
                                    .nivo-caption h2 {
                                    padding-top: 0px;
                                    font-size: 16px;
                                    }
                                    .nivo-caption h3 {
                                    padding-top: 25px;
                                    font-size: 14px;
                                    }
                                    }
                                    @media (min-width: 900px) {
                                    .nivo-caption h5 {
                                    font-size: 48px;
                                    }
                                    .nivo-caption h2 {
                                    padding-top: 75px;
                                    font-size: xx-large;
                                    }
                                    .nivo-caption h3 {
                                    padding-top: 80px;
                                    }
                                    .nivo-caption h4 {
                                    font-size: 48px;
                                    }
                                    }
					           </style>
                                </div>
                                </div>
                                </div>
                            </div>
                                
						</div>
                    </div>

                    <!-- LIST UPT -->
                    <div class="row">
						<div class="col-xl-12 col-lg-12">
						    <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">UPT BMKG KALBAR</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-xl-3 col-md-6">
                                        <div class="card mb-2 py-3 border-bottom-info">
                                            <div class="card-body text-center">
                                                <img src="img/upt/supadio.jpg" style="width: 100%;" alt="">
                                                <h6 class="mt-2 font-weight-bold text-gray-800">Stamet Supadio</h6>
                                                <p class="pb-2 text-gray-600 m-0">Kubu Raya</p>
                                                <a data-toggle="modal" data-target="#uptModal1" class="btn btn-info btn-block"><i
                                                class="fas fa-search"></i> Lihat Detail</a>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="col-xl-3 col-md-6">
                                        <div class="card mb-2 py-3 border-bottom-info">
                                            <div class="card-body text-center">
                                                <img src="img/upt/mempawah.jpg" style="width: 100%;" alt="">
                                                <h6 class="mt-2 font-weight-bold text-gray-800">Staklim Kalbar</h6>
                                                <p class="pb-2 text-gray-600 m-0">Mempawah</p>
                                                <a data-toggle="modal" data-target="#uptModal2" class="btn btn-info btn-block"><i
                                                class="fas fa-search"></i> Lihat Detail</a>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="col-xl-3 col-md-6">
                                        <div class="card mb-2 py-3 border-bottom-info">
                                            <div class="card-body text-center">
                                                <img src="img/upt/sintang-nu.jpg" style="width: 100%;" alt="">
                                                <h6 class="mt-2 font-weight-bold text-gray-800">Stamet Tebelian</h6>
                                                <p class="pb-2 text-gray-600 m-0">Sintang</p>
                                                <a data-toggle="modal" data-target="#uptModal3" class="btn btn-info btn-block"><i
                                                class="fas fa-search"></i> Lihat Detail</a>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="col-xl-3 col-md-6">
                                        <div class="card mb-2 py-3 border-bottom-info">
                                            <div class="card-body text-center">
                                                <img src="img/upt/ketapang.jpg" style="width: 100%;" alt="">
                                                <h6 class="mt-2 font-weight-bold text-gray-800">Stamet Rahadi Oesman</h6>
                                                <p class="pb-2 text-gray-600 m-0">Ketapang</p>
                                                <a data-toggle="modal" data-target="#uptModal4" class="btn btn-info btn-block"><i
                                                class="fas fa-search"></i> Lihat Detail</a>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="col-xl-3 col-md-6">
                                        <div class="card mb-2 py-3 border-bottom-info">
                                            <div class="card-body text-center">
                                                <img src="img/upt/putussibau.jpg" style="width: 100%;height: 235px;" alt="">
                                                <h6 class="mt-2 font-weight-bold text-gray-800">Stamet Pangsuma</h6>
                                                <p class="pb-2 text-gray-600 m-0">Putussibau</p>
                                                <a data-toggle="modal" data-target="#uptModal5" class="btn btn-info btn-block"><i
                                                class="fas fa-search"></i> Lihat Detail</a>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="col-xl-3 col-md-6">
                                        <div class="card mb-2 py-3 border-bottom-info">
                                            <div class="card-body text-center">
                                                <img src="img/upt/paloh.jpg" style="width: 100%;" alt="">
                                                <h6 class="mt-2 font-weight-bold text-gray-800">Stamet Paloh</h6>
                                                <p class="pb-2 text-gray-600 m-0">Sambas</p>
                                                <a data-toggle="modal" data-target="#uptModal6" class="btn btn-info btn-block"><i
                                                class="fas fa-search"></i> Lihat Detail</a>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="col-xl-3 col-md-6">
                                        <div class="card mb-2 py-3 border-bottom-info">
                                            <div class="card-body text-center">
                                                <img src="img/upt/pinoh.jpg" style="width: 100%;" alt="">
                                                <h6 class="mt-2 font-weight-bold text-gray-800">Stamet Nanga Pinoh</h6>
                                                <p class="pb-2 text-gray-600 m-0">Melawi</p>
                                                <a data-toggle="modal" data-target="#uptModal7" class="btn btn-info btn-block"><i
                                                class="fas fa-search"></i> Lihat Detail</a>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="col-xl-3 col-md-6">
                                        <div class="card mb-2 py-3 border-bottom-info">
                                            <div class="card-body text-center">
                                                <img src="img/upt/stamar.jpg" style="width: 100%;" alt="">
                                                <h6 class="mt-2 font-weight-bold text-gray-800">Stamar Pontianak</h6>
                                                <p class="pb-2 text-gray-600 m-0">Pontianak</p>
                                                <a data-toggle="modal" data-target="#uptModal8" class="btn btn-info btn-block"><i
                                                class="fas fa-search"></i> Lihat Detail</a>
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
						</div>
				    </div>
				    
				    
				    <!-- Grafik Jumlah Permohonan -->
					<!-- <div class="card shadow mb-4">
					    <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Jumlah Permohonan Layanan</h6>
                                </div>
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-center">								
								<form method="POST">
									<label>PILIH TAHUN</label>											
									<select name="tanggal">
									<option value="">- Pilih Tahun -</option>
									<option value='2021'>2021</option><option value='2022'>2022</option>									</select>
													
									<input class="btn btn-primary btn-fill" type="submit" value="FILTER">
								</form>
							</h6>
                        </div>
                        <div class="card-body"> 
                            <figure class="highcharts-figure">
								<div id="container"></div>
							</figure>
                        </div>
                    </div> -->

                    <!-- Content Row -->
                    <div class="row">
						
						<!-- Tab Kontak Kami -->						
						<div class="col-xl-12 col-lg-12">
						    <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Kontak Kami</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-xl-4 col-lg-5">
                                        <p>Pelayanan Terpadu Satu Pintu - Badan Meteorologi, Klimatologi, dan Geofisika Provinsi Kalimantan Barat</p>
                                        <p class="mb-0">Alamat :</p>
                                        <p class="mb-0">Jalan Adi Sucipto Km. 17, Komp. Bandara Supadio, Kec. Sungai Raya, Kab. Kubu Raya, 
                                        Kalimantan Barat</p>
                                        <p class="mb-0">Whatsapp. 0811-5711-567</p>
                                        <p class="mb-0">Email : stamet.supadio@bmkg.go.id</p>
                                    </br>

                            <a href="https://goo.gl/maps/9obMnTQkvaoDiuA9A" class="btn btn-primary rounded-pill"> Rute menuju gedung PTSP BMKG Kalbar</a>
                        
                                        </div>
                                        <div class="col-xl-8 col-lg-7">
                                        <iframe class="mb-4 mb-lg-0" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.813442347144!2d109.39093881475328!3d-0.08959459993462743!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e1d51a25e3678f9%3A0xb774b8eb1a6f5508!2sPTSP%20BMKG%20Provinsi%20Kalimantan%20Barat!5e0!3m2!1sen!2sid!4v1676437141365!5m2!1sen!2sid" frameborder="0" style="border:0; width: 100%; height: 384px;" allowfullscreen></iframe>
                                        </div>
                                    </div>
                                </div>
                            </div>
						</div>
						<!-- end tab -->
						
                    </div>
				    
                    <!-- Content Row -->
                    <div class="row">

                        <!-- Tab Statistik Pengunjung -->                       
                        <div class="col-xl-3 col-lg-4">
                            <div class="card shadow mb-4" style="height: 82%;">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Statistik Pengunjung</h6>
                                </div>
                                <div class="card-body">
                                    <!-- Histats.com  (div with counter) --><div id="histats_counter"></div>
                                    <!-- Histats.com  START  (aync)-->
                                    <script type="text/javascript">var _Hasync= _Hasync|| [];
                                    _Hasync.push(['Histats.start', '1,4733909,4,605,110,55,00010000']);
                                    _Hasync.push(['Histats.fasi', '1']);
                                    _Hasync.push(['Histats.track_hits', '']);
                                    (function() {
                                    var hs = document.createElement('script'); hs.type = 'text/javascript'; hs.async = true;
                                    hs.src = ('//s10.histats.com/js15_as.js');
                                    (document.getElementsByTagName('head')[0] || document.getElementsByTagName('body')[0]).appendChild(hs);
                                    })();</script>
                                    <noscript><a href="/" target="_blank"><img  src="//sstatic1.histats.com/0.gif?4733909&101" alt="" border="0"></a></noscript>
                                    <!-- Histats.com  END  -->
                                </div>
                            </div>
						</div>
						<!-- end tab -->
                        
                        <!-- Tab Tautan -->
                        <div class="col-xl-9 col-lg-8 mb-4">

                            <!-- Illustrations -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Tautan</h6>
                                </div>
                                <div class="card-body pb-0">
                                    <div class="owl-carousel owl-theme">
                                      <div class="item">
                                        <img src="img/banner/banner-bmkg.jpg" style="cursor: pointer;" onclick="window.open('https://www.bmkg.go.id/','_blank');" alt="">
                                      </div>
                                      <div class="item">
                                        <img src="img/banner/20211229120927.jpg" style="cursor: pointer;" onclick="window.open('https://ptsp.bmkg.go.id/','_blank');" alt="">
                                      </div>
                                      <div class="item">
                                        <img src="img/banner/Lapor-UKP4.jpg" style="cursor: pointer;" onclick="window.open('https://www.lapor.go.id/','_blank');" alt="">
                                      </div>
                                      <div class="item">
                                        <img src="img/banner/saber-pungli.jpg" style="cursor: pointer;" onclick="window.open('https://www.bmkg.go.id/profil/?p=stop-pungli-bmkg','_blank');" alt="">
                                      </div>
                                      <div class="item">
                                        <img src="img/banner/banner_data_online.jpg" style="cursor: pointer;" onclick="window.open('http://dataonline.bmkg.go.id/home','_blank');" alt="">
                                      </div>
                                      <div class="item">
                                        <img src="img/banner/mottobmkg.jpg" style="cursor: pointer;" alt="">
                                      </div>
                                    </div>
                                </div>
                                
                            </div>
                            

                        </div>
                        <!-- end tab -->
                        
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            			<footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; PTSP BMKG KALBAR 2025</span>
                    </div>
                </div>
            </footer>            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login-2.html">Logout</a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- UPT Modal-->
      <div class="modal fade" id="uptModal1">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Profil UPT BMKG Kalbar</h5>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
              <!-- Content Row -->
                    <div class="row">

                    <!-- Content Column -->
                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Stasiun Meteorologi Kelas I Supadio - Pontianak</div>
                            <img src="img/upt/supadio.jpg" style="width: 100%;" alt="">
                            <span class="text-xs">Stasiun Koordinator Provinsi Kalimantan Barat</span>
                        </div>
                    </div>
                    </div>
                    
                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Kontak Kami:</div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-building fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a>Jl. Adi Sucipto Km. 17 Bandara Supadio Pontianak, Kec. Sungai Raya, Kab. Kubu Raya, Kalimantan Barat</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-thumbtack fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a>0.0753° LS dan 109.1908° BT</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-water fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> 3 meter dpl</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-phone fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> (0561) 721-142</a>
                                </div>
                            </div>

                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fa fa-whatsapp fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="https://api.whatsapp.com/send?phone=628115711567"> 08115711567</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-envelope fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="mailto:stamet.supadio@bmkg.go.id"> stamet.supadio@bmkg.go.id</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-link fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="https://kalbar.bmkg.go.id/" target="blank">https://kalbar.bmkg.go.id</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-clock fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> 24 Jam</a>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    </div>
                    
                    

                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Cek Lokasi Kami:</div>
                            <iframe class="mb-4 mb-lg-0" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3989.8060917606285!2d109.4006686!3d-0.1418565!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e1d4f31448b2a65%3A0x29ca65c348480716!2sStasiun%20Meteorologi%20Kelas%20I%20Supadio!5e0!3m2!1sid!2sid!4v1652679809808!5m2!1sid!2sid" frameborder="0" style="border:0; width: 100%; height: 384px;" allowfullscreen></iframe>
                        </div>
                    </div>
                    </div>
                    </div> 
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>
      
      <div class="modal fade" id="uptModal2">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Profil UPT BMKG Kalbar</h5>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
              <!-- Content Row -->
                    <div class="row">

                    <!-- Content Column -->
                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Stasiun Klimatologi Kelas II Kalimantan Barat - Mempawah</div>
                            <img src="img/upt/mempawah.jpg" style="width: 100%;" alt="">
                            
                        </div>
                    </div>
                    </div>
                    
                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Kontak Kami:</div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-building fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a>Jl. Raya Pontianak - Mempawah km. 20,5 Sungai Nipah, Kec. Jongkat, Kab. Mempawah, Kalimantan Barat</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-thumbtack fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a>0.0753° LS dan 109.1908° BT</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-water fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> 2 meter dpl</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-phone fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> (0561) 747-141 / 747-845</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-envelope fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="mailto:staklim.mempawah@bmkg.go.id">staklim.mempawah@bmkg.go.id</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-whatsapp fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="https://api.whatsapp.com/send?phone=6282157882020"> 082157882020</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-link fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="https://staklim-kalbar.bmkg.go.id/" target="blank">https://staklim-kalbar.bmkg.go.id</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-clock fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> 12 Jam</a>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    </div>
                    
                    

                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Cek Lokasi Kami:</div>
                            <iframe class="mb-4 mb-lg-0" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.814886936065!2d109.1905052!3d0.0751664!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31e2a2072cc9d6f1%3A0xb532598958320fab!2sStasiun%20Klimatologi%20Kelas%20II%20Mempawah!5e0!3m2!1sid!2sid!4v1652681101472!5m2!1sid!2sid" frameborder="0" style="border:0; width: 100%; height: 384px;" allowfullscreen></iframe>
                        </div>
                    </div>
                    </div>
                    </div> 
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>
      
      <div class="modal fade" id="uptModal3">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Profil UPT BMKG Kalbar</h5>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
              <!-- Content Row -->
                    <div class="row">

                    <!-- Content Column -->
                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Stasiun Meteorologi Kelas III Tebelian - Sintang</div>
                            <img src="img/upt/sintang-nu.jpg" style="width: 100%;" alt="">
                        </div>
                    </div>
                    </div>
                    
                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Kontak Kami:</div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-building fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a>Manter, Kec. Sungai Tebelian, Kab. Sintang, Kalimantan Barat, 78661</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-thumbtack fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a>-0.042685° LS, 111.459653° BT</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-water fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> 28.96 meter dpl</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-phone fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> (0565) 202-3900</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-whatsapp fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="https://api.whatsapp.com/send?phone=6289654465868"> 089654465868</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-envelope fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="mailto:stamet.sintang@bmkg.go.id">stamet.sintang@bmkg.go.id</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-link fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="http://stamet.sintang.bmkg.go.id/" target="blank">https://stamet.sintang.bmkg.go.id</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-clock fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> 24 Jam</a>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    </div>
                    
                    

                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Cek Lokasi Kami:</div>
                            <iframe class="mb-4 mb-lg-0" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3989.817189789623!2d111.4580659!3d-0.0431327!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e01e148307ba801%3A0x6f9d9a0be7458fe2!2sBMKG%20Stasiun%20Meteorologi%20Sintang!5e0!3m2!1sid!2sid!4v1652681724332!5m2!1sid!2sid" frameborder="0" style="border:0; width: 100%; height: 384px;" allowfullscreen></iframe>
                        </div>
                    </div>
                    </div>
                    </div> 
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>
      
      <div class="modal fade" id="uptModal4">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Profil UPT BMKG Kalbar</h5>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
              <!-- Content Row -->
                    <div class="row">

                    <!-- Content Column -->
                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Stasiun Meteorologi Kelas III Rahadi Oesman - Ketapang</div>
                            <img src="img/upt/ketapang.jpg" style="width: 100%;" alt="">
                        </div>
                    </div>
                    </div>
                    
                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Kontak Kami:</div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-building fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a>Jl. Pattimura No. 11, Desa Kalinilam, Kec. Delta Pawan, Kab. Ketapang, Kalimantan Barat</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-thumbtack fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a>01°49’ LS dan 109°57’ BT</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-water fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> 9 meter dpl</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-phone fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> (0534) 32706</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-whatsapp fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="https://api.whatsapp.com/send?phone=628115787121"> 08115787121</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-envelope fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="mailto:stamet.ketapang@bmkg.go.id">stamet.ketapang@bmkg.go.id / stametketapang@gmail.com</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-link fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="#" target="blank">-</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-clock fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> 24 Jam</a>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    </div>
                    
                    

                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Cek Lokasi Kami:</div>
                            <iframe class="mb-4 mb-lg-0" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d498.47640099396415!2d109.9617839!3d-1.8174611!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e051918108e0f85%3A0x6eaeea18dd7c08b8!2sStasiun%20Meteorologi%20Ketapang!5e0!3m2!1sid!2sid!4v1652680174693!5m2!1sid!2sid" frameborder="0" style="border:0; width: 100%; height: 384px;" allowfullscreen></iframe>
                        </div>
                    </div>
                    </div>
                    </div> 
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>
      
      <div class="modal fade" id="uptModal5">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Profil UPT BMKG Kalbar</h5>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
              <!-- Content Row -->
                    <div class="row">

                    <!-- Content Column -->
                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Stasiun Meteorologi Kelas III Pangsuma - Kapuas Hulu</div>
                            <img src="img/upt/putussibau.jpg" style="width: 100%;" alt="">
                    
                        </div>
                    </div>
                    </div>
                    
                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Kontak Kami:</div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-building fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a>Jl. Adi Sucipto, Kompleks Bandara Pangsuma Putussibau, Kab. Kapuas Hulu, Kalimantan Barat</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-thumbtack fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a>00° 50' 21" LU dan 112° 56' 03" BT</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-water fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> 42.5 meter dpl</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-phone fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> (0567) 2020-263</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-whatsapp fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="https://api.whatsapp.com/send?phone=6285787308413"> 085787308413</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-envelope fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="mailto:stamet.putussibau@bmkg.go.id">stamet.putussibau@bmkg.go.id</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-link fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="http://stamet-pangsuma.kalbar.bmkg.go.id/" target="blank">http://stamet-pangsuma.kalbar.bmkg.go.id</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-clock fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> 24 Jam</a>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    </div>
                    
                    

                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Cek Lokasi Kami:</div>
                            <iframe class="mb-4 mb-lg-0" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.390604331094!2d112.9348174!3d0.8389628000000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3201eb9f86a9a1eb%3A0xa20c479266fef86c!2sBMKG%20Stasiun%20Meteorologi%20Kelas%20III%20Putussibau!5e0!3m2!1sid!2sid!4v1652681431004!5m2!1sid!2sid" frameborder="0" style="border:0; width: 100%; height: 384px;" allowfullscreen></iframe>
                        </div>
                    </div>
                    </div>
                    </div> 
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>
      
      <div class="modal fade" id="uptModal6">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Profil UPT BMKG Kalbar</h5>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
              <!-- Content Row -->
                    <div class="row">

                    <!-- Content Column -->
                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Stasiun Meteorologi Kelas III Paloh - Sambas</div>
                            <img src="img/upt/paloh.jpg" style="width: 100%;" alt="">
                            
                        </div>
                    </div>
                    </div>
                    
                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Kontak Kami:</div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-building fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a>Jl. Bandar Udara Liku, Kec. Paloh, Kab. Sambas, Kalimantan Barat</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-thumbtack fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a>01° 44' 4" LU 109° 19' 5" BT</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-water fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> 15 meter dpl</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-phone fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> (0562) 439-5087</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-whatsapp fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="https://api.whatsapp.com/send?phone=6281156511000"> 081156511000</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-envelope fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="mailto:stamet.paloh@bmkg.go.id">stamet.paloh@bmkg.go.id</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-link fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="https://bmkgpalohsambas.com/" target="blank">https://bmkgpalohsambas.com</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-clock fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> 24 Jam</a>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    </div>
                    
                    

                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Cek Lokasi Kami:</div>
                            <iframe class="mb-4 mb-lg-0" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3987.9839059332153!2d109.31989!3d1.7375065!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31e5277a7c367d45%3A0xb9afaa47e51a3e6d!2sBMKG%20Paloh%20-%20Sambas!5e0!3m2!1sid!2sid!4v1652681600929!5m2!1sid!2sid" frameborder="0" style="border:0; width: 100%; height: 384px;" allowfullscreen></iframe>
                        </div>
                    </div>
                    </div>
                    </div> 
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>
      
      <div class="modal fade" id="uptModal7">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Profil UPT BMKG Kalbar</h5>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
              <!-- Content Row -->
                    <div class="row">

                    <!-- Content Column -->
                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Stasiun Meteorologi Kelas III Nanga Pinoh - Melawi</div>
                            <img src="img/upt/pinoh.jpg" style="width: 100%;" alt="">
                            
                        </div>
                    </div>
                    </div>
                    
                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Kontak Kami:</div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-building fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a>Jl. Juang km 2,5 Kompleks Bandara Nanga Pinoh, Kec. Nanga Pinoh, Kab. Melawi, Kalimantan Barat</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-thumbtack fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a>111.75° BT 0.35° LS</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-water fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> 37 meter dpl</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-phone fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> (0568) 21330</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-whatsapp fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="https://api.whatsapp.com/send?phone=628115666675"> 08115666675</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-envelope fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="mailto:stametnangapinoh@yahoo.com">stametnangapinoh@yahoo.com</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-link fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="#" target="blank">-</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-clock fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> 15 Jam</a>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    </div>
                    
                    

                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Cek Lokasi Kami:</div>
                            <iframe class="mb-4 mb-lg-0" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d127671.86122106791!2d111.70399263401885!3d-0.345780909606003!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e01b715b38c9d41%3A0xdf2fc495720f73d!2sStasiun%20Meteorologi%20Melawi!5e0!3m2!1sid!2sid!4v1652680861914!5m2!1sid!2sid" frameborder="0" style="border:0; width: 100%; height: 384px;" allowfullscreen></iframe>
                        </div>
                    </div>
                    </div>
                    </div> 
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>
      
      <div class="modal fade" id="uptModal8">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Profil UPT BMKG Kalbar</h5>
              <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
              <!-- Content Row -->
                    <div class="row">

                    <!-- Content Column -->
                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Stasiun Meteorologi Kelas IV Maritim Pontianak</div>
                            <img src="img/upt/stamar.jpg" style="width: 100%;" alt="">
                        </div>
                    </div>
                    </div>
                    
                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Kontak Kami:</div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-building fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a>Jl. Pelabuhan (kompleks pelabuhan Dwikora) Kota Pontianak, Kalimantan Barat</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-thumbtack fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a>0°01'13.3"LS 109°20'16.0"BT</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-water fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> 1.5 meter dpl</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-phone fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> (0561) 769-906</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-whatsapp fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="https://api.whatsapp.com/send?phone=628989111213"> 08989111213</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-envelope fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="mailto:stamar.pontianak@bmkg.go.id">stamar.pontianak@bmkg.go.id / maritimpontianak@gmail.com</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-link fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a href="https://stamar-kalbar.bmkg.go.id/" target="blank">https://stamar-kalbar.bmkg.go.id</a>
                                </div>
                            </div>
                            <div class="row mt-3 no-gutters align-items-center">
                                <div class="col-auto">
                                    <i class="fas fa-clock fa-2x text-blue-300"></i>
                                </div>
                                <div class="col ml-3">
                                    <a> 24 Jam</a>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    </div>
                    
                    

                    <div class="col-lg-4 mb-4">
                    <div class="card shadow mb-4 py-3 h-100 border-left-primary">
                        <div class="card-body">
                            <div class="h5 mb-4 font-weight-bold text-gray-800">Cek Lokasi Kami:</div>
                            <iframe class="mb-4 mb-lg-0" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.8180654097014!2d109.3377969!3d-0.020482099999999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e1d585c3bd4d803%3A0x5d8b7eeede166639!2sStasiun%20Meteorologi%20Maritim%20Pontianak!5e0!3m2!1sid!2sid!4v1652680524136!5m2!1sid!2sid" frameborder="0" style="border:0; width: 100%; height: 384px;" allowfullscreen></iframe>
                        </div>
                    </div>
                    </div>
                    </div> 
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>
	
	<!-- script footer -->
    	<!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>
	<!-- end script footer -->
		<script>
	Highcharts.chart('container', {
    chart: {
        type: 'column'
    },
    title: {
        text: 'Total Permohonan Data Tahun 2023'
    },
    subtitle: {
        text: 'PTSP BMKG KALBAR'
    },
    xAxis: {
        categories: [
            'Jan',
            'Feb',
            'Mar',
            'Apr',
            'May',
            'Jun',
            'Jul',
            'Aug',
            'Sep',
            'Oct',
            'Nov',
            'Dec'
        ],
        crosshair: true
    },
    yAxis: {
        min: 0,
        title: {
            text: 'Jumlah Permohonan'
        }
    },
    tooltip: {
        headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
        pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
            '<td style="padding:0"><b>{point.y:.1f} pemohon</b></td></tr>',
        footerFormat: '</table>',
        shared: true,
        useHTML: true
    },
    plotOptions: {
        column: {
            pointPadding: 0.2,
            borderWidth: 0
        }
    },
    series: [{
        name: 'Permohonan Data',
        data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]

    //}, {
        //name: 'NON PNBP',
       // data: [8, 7, 9, 9, 1, 8, 1, 1, 9, 8, 1, 9]

    }]
});
	</script>
<!-- ----------script tambahan------------ -->	
	
    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>
    <script src="js/demo/chart-bar-demo.js"></script>
	
	<script type="text/javascript" src="assets/vendor/nivo-slider/scripts/jquery-1.9.0.min.js"></script>
    <script type="text/javascript" src="assets/vendor/nivo-slider/jquery.nivo.slider.js"></script>
    <script type="text/javascript">
    $(window).load(function() {
        $('#slider').nivoSlider();
    });
    </script>
    
    <!--<script src="js/jquery.min.js"></script>-->
    <script src="js/owl.carousel.js"></script>
    <script>
      $(document).ready(function() {
        var owl = $('.owl-carousel');
        owl.owlCarousel({
          margin: 10,
          dots:false,
          nav: true,
          loop: true,
          autoplay:true,   
          smartSpeed: 2000, 
          autoplayTimeout:3000,
          responsive: {
            0: {
              items: 1
            },
            600: {
              items: 2
            },
            800: {
              items: 3
            },
            1000: {
              items: 4
            }
          }
        })
      })
    </script>
	
	<!-- Vendor JS Files -->
  
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
 

<!-- --------end script tambahan------------ -->

</body>



</html>