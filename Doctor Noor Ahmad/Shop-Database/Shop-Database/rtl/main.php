   <?php 
  session_start();
  include('header.php');
  include('main-slider.php');
  include('right-slider.php');

  if(!isset($_SESSION['username']))
  {
     ?>
     <script>
        location="index.php";
     </script>
     <?php
  }
   
   ?>


    <div id="main-content">
        <div class="block-header">
            <div class="row clearfix">
                <div class="col-md-6 col-sm-12">
                    <h2>Dashboard</h2>
                </div>            
                <div class="col-md-6 col-sm-12 text-right">
                    <!-- <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html"><i class="icon-home"></i></a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ul> -->
                    <!-- <a href="javascript:void(0);" class="btn btn-sm btn-primary" title="">Create New</a> -->
                </div>
            </div>
        </div>

        <div class="container-fluid">

          <div class="cards">

           <a href="dailyHesab.php" class="cardAnchor"><div class="Displaycard">
              <h2>ورځني حسابونه</h2>
           </div></a>

           <a href="weeklyHesab.php" class="cardAnchor"><div class="Displaycard">
              <h2>هفته وار حسابونه</h2>
           </div></a>

           <a href="monthlyHesab.php" class="cardAnchor"><div class="Displaycard">
              <h2>میاشتني حسابونه</h2>
           </div></a>

           <a href="yearlyHesab.php" class="cardAnchor"><div class="Displaycard">
              <h2>کلني حسابونه</h2>
           </div></a>

           <a href="dailyNotes.php" class="cardAnchor"><div class="Displaycard">
              <h2>ورځني یاداښتونه</h2>
           </div></a>

          </div>

        </div>
    </div>
    
</div>

<!-- Javascript -->
<script src="assets/bundles/libscripts.bundle.js"></script>    
<script src="assets/bundles/vendorscripts.bundle.js"></script>

<script src="assets/bundles/chartist.bundle.js"></script>
<script src="../assets/vendor/toastr/toastr.js"></script>
<script src="assets/bundles/morrisscripts.bundle.js"></script><!-- Morris Plugin Js -->

<script src="assets/bundles/mainscripts.bundle.js"></script>
<script src="assets/js/index.js"></script>
</body>
</html>
